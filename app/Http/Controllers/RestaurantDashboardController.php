<?php

namespace App\Http\Controllers;

use App\Models\FoodRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

class RestaurantDashboardController extends Controller
{
    public function show()
    {
        $this->ensureRestaurant();
        $restaurant = Auth::user()?->load('restaurantProfile');

        return view('restaurant-dashboard', compact('restaurant'));
    }

    public function profile()
    {
        $this->ensureRestaurant();
        $restaurant = Auth::user()?->load('restaurantProfile');
        $totalFoodSupplied = $restaurant->surplusFoods()
            ->where('status', 'collected')
            ->get(['portions'])
            ->sum(fn ($surplusFood): int => (int) $surplusFood->portions);

        return view('restaurant-profile', compact('restaurant', 'totalFoodSupplied'));
    }

    public function verify(Request $request)
    {
        $this->ensureRestaurant();
        $request->validate([
            'restaurant_name' => ['required', 'string', 'max:255'],
            'gstin' => ['required', 'string', 'max:32'],
            'certificate_number' => ['required', 'string', 'max:64'],
            'certificate_expiry' => ['required', 'date', 'after_or_equal:today'],
            'safi_certificate' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ]);

        $restaurant = Auth::user()?->load('restaurantProfile');
        if (! $restaurant) {
            return back()->with('error', 'No restaurant found to update.');
        }

        $path = Storage::disk('public')->putFile('certificates', $request->file('safi_certificate'));

        if ($path === false) {
            throw new \RuntimeException('Unable to store the restaurant certificate.');
        }

        $restaurant->restaurantProfile()->updateOrCreate([], [
            'restaurant_name' => $request->input('restaurant_name'),
            'gstin' => $request->input('gstin'),
            'safi_certificate_path' => $path,
            'certificate_number' => $request->input('certificate_number'),
            'certificate_expiry' => $request->input('certificate_expiry'),
            'approval_status' => 'pending',
            'approval_rejection_reason' => null,
            'approval_requested_at' => now(),
        ]);

        return back()->with('success', 'Verification request submitted. Waiting for admin approval.');
    }

    public function foodPortal()
    {
        $this->ensureRestaurant();
        $restaurant = Auth::user()?->load('restaurantProfile');

        if (! $restaurant) {
            return redirect()->route('restaurant.dashboard')->with('error', 'No restaurant found.');
        }

        if ($restaurant->restaurantProfile?->approval_status !== 'approved') {
            return redirect()->route('restaurant.dashboard')->with('error', 'Your restaurant must be approved by admin before uploading food details.');
        }

        return view('restaurant-food-portal', compact('restaurant'));
    }

    public function surplus(Request $request)
    {
        $this->ensureRestaurant();
        $restaurant = Auth::user()?->load('restaurantProfile');
        if (! $restaurant) {
            return back()->with('error', 'No restaurant found.');
        }

        if ($restaurant->restaurantProfile?->approval_status !== 'approved') {
            return back()->with('error', 'Your restaurant must be approved by admin before submitting surplus.');
        }

        $request->validate([
            'photos' => ['required', 'array', 'min:1'],
            'photos.*' => ['required', 'file', 'mimes:jpg,jpeg,png', 'max:5120'],
            'food_item' => ['required', 'string', 'max:128'],
            'quantity' => ['required', 'string', 'max:64'],
            'portions' => ['required', 'string', 'max:64'],
            'available_until' => ['required', 'date', 'after:now'],
            'pickup_location' => ['required', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:500'],
        ], [
            'available_until.required' => 'Please select when the food will be available until.',
            'available_until.date' => 'Please enter a valid date and time.',
            'available_until.after' => 'The available until time must be after now.',
        ]);

        $storage = Storage::disk('public');
        $photoPaths = [];

        try {
            foreach ($request->file('photos') as $photo) {
                $path = $storage->putFile('surplus', $photo);

                if ($path === false) {
                    throw new RuntimeException('Unable to store a surplus food photo.');
                }

                $photoPaths[] = $path;
            }

            DB::transaction(function () use ($restaurant, $request, $photoPaths): void {
                $surplusFood = $restaurant->surplusFoods()->create([
                    'food_item' => $request->input('food_item'),
                    'quantity' => $request->input('quantity'),
                    'portions' => $request->input('portions'),
                    'available_until' => $request->input('available_until'),
                    'pickup_location' => $request->input('pickup_location'),
                    'notes' => $request->input('notes'),
                    'photo_path' => $photoPaths[0] ?? null,
                ]);

                $surplusFood->photos()->createMany(array_map(
                    fn (string $path): array => ['path' => $path],
                    $photoPaths,
                ));
            });
        } catch (Throwable $exception) {
            $storage->delete($photoPaths);

            throw $exception;
        }

        return back()->with('success', 'Surplus request submitted to the NGO network.');
    }

    public function requests()
    {
        $this->ensureRestaurant();
        $requests = FoodRequest::with(['organization.ngoProfile', 'surplusFood'])
            ->whereHas('surplusFood', fn ($query) => $query->where('restaurant_id', Auth::id()))
            ->latest()
            ->get();

        return view('restaurant-requests', compact('requests'));
    }

    public function approveRequest(FoodRequest $foodRequest)
    {
        $this->ensureRestaurant();

        DB::transaction(function () use ($foodRequest): void {
            $foodRequest->load('surplusFood');
            abort_unless($foodRequest->surplusFood?->restaurant_id === Auth::id(), 403);
            abort_unless($foodRequest->status === 'pending' && $foodRequest->surplusFood->status === 'available', 422, 'This request is no longer available.');

            $foodRequest->update([
                'status' => 'approved',
                'delivery_status' => 'accepted',
                'delivery_company' => 'Demo Delivery Partner',
                'delivery_person' => 'Alex Morgan',
                'estimated_delivery_at' => now()->addMinutes(30),
            ]);
            $foodRequest->surplusFood->update(['status' => 'claimed']);
            FoodRequest::where('surplus_food_id', $foodRequest->surplus_food_id)
                ->whereKeyNot($foodRequest->id)
                ->where('status', 'pending')
                ->update(['status' => 'rejected']);
        });

        return back()->with('success', 'Food request approved.');
    }

    public function updateDeliveryStatus(Request $request, FoodRequest $foodRequest)
    {
        $this->ensureRestaurant();
        $foodRequest->load('surplusFood');
        abort_unless($foodRequest->surplusFood?->restaurant_id === Auth::id(), 403);
        abort_unless($foodRequest->status === 'approved', 422, 'Only active approved orders can be tracked.');

        $validated = $request->validate([
            'delivery_status' => [
                'required',
                Rule::in(['packed', 'left', 'on_the_way', 'near_you', 'arrived']),
            ],
        ]);

        $stages = ['accepted', 'packed', 'left', 'on_the_way', 'near_you', 'arrived'];
        $currentStage = array_search($foodRequest->delivery_status ?? 'accepted', $stages, true);
        $nextStage = array_search($validated['delivery_status'], $stages, true);

        abort_unless($currentStage !== false && $nextStage === $currentStage + 1, 422, 'Delivery must move to the next tracking stage.');

        $foodRequest->update([
            'delivery_status' => $validated['delivery_status'],
            'delivery_company' => $foodRequest->delivery_company ?? 'Demo Delivery Partner',
            'delivery_person' => $foodRequest->delivery_person ?? 'Alex Morgan',
            'estimated_delivery_at' => $foodRequest->estimated_delivery_at ?? now()->addMinutes(30),
        ]);

        return back()->with('success', 'Order delivery status updated.');
    }

    public function rejectRequest(FoodRequest $foodRequest)
    {
        $this->ensureRestaurant();
        $foodRequest->load('surplusFood');
        abort_unless($foodRequest->surplusFood?->restaurant_id === Auth::id(), 403);
        abort_unless($foodRequest->status === 'pending', 422, 'This request is no longer pending.');
        $foodRequest->update(['status' => 'rejected']);

        return back()->with('success', 'Food request rejected.');
    }

    private function ensureRestaurant(): void
    {
        abort_unless(Auth::user()?->user_type === 'restaurant', 403);
    }
}
