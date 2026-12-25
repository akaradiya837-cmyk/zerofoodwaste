<?php

namespace App\Http\Controllers;

use App\Models\FoodRequest;
use App\Models\SurplusFood;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OrganizationDashboardController extends Controller
{
    /**
     * Show the organization dashboard.
     */
    public function show(Request $request)
    {
        $this->ensureOrganization();
        $organization = auth()->user()->load('ngoProfile');
        $collectedRequests = $organization->foodRequests()
            ->where('status', 'collected')
            ->with('surplusFood')
            ->get();

        $stats = [
            'available_listings' => SurplusFood::where('status', 'available')->where('available_until', '>', now())->count(),
            'active_requests' => $organization->foodRequests()->whereIn('status', ['pending', 'approved'])->count(),
            'collected_meals' => $collectedRequests->sum(fn (FoodRequest $foodRequest): int => (int) $foodRequest->surplusFood?->portions),
            'partner_restaurants' => $organization->foodRequests()
                ->whereIn('status', ['approved', 'collected'])
                ->with('surplusFood')
                ->get()
                ->pluck('surplusFood.restaurant_id')
                ->filter()
                ->unique()
                ->count(),
        ];

        return view('organization-dashboard', compact('organization', 'stats'));
    }

    /**
     * Show available surplus food listings.
     */
    public function availableSurplus(Request $request)
    {
        $this->ensureOrganization();
        $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
        ]);

        $surplus_foods = SurplusFood::with(['restaurant.restaurantProfile', 'photos'])
            ->where('status', 'available')
            ->where('available_until', '>', now())
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search')->toString();

                $query->where(function ($query) use ($search) {
                    $query->where('food_item', 'like', "%{$search}%")
                        ->orWhere('pickup_location', 'like', "%{$search}%")
                        ->orWhereHas('restaurant', function ($query) use ($search) {
                            $query->where('name', 'like', "%{$search}%")
                                ->orWhereHas('restaurantProfile', fn ($profileQuery) => $profileQuery->where('restaurant_name', 'like', "%{$search}%"));
                        });
                });
            })
            ->latest()
            ->get();

        return view('organization-surplus-listing', compact('surplus_foods'));
    }

    /**
     * Show food requests.
     */
    public function requests(Request $request)
    {
        $this->ensureOrganization();
        $requests = auth()->user()->foodRequests()->with('surplusFood.restaurant.restaurantProfile')->latest()->get();

        return view('organization-requests', compact('requests'));
    }

    /**
     * Show organization profile.
     */
    public function profile(Request $request)
    {
        $this->ensureOrganization();
        $organization = auth()->user()->load('ngoProfile');
        $collectedRequests = $organization->foodRequests()
            ->where('status', 'collected')
            ->with('surplusFood')
            ->get();
        $totalMealsCollected = $collectedRequests->sum(fn (FoodRequest $foodRequest): int => (int) $foodRequest->surplusFood?->portions);
        $partnerRestaurants = $organization->foodRequests()
            ->with('surplusFood')
            ->get()
            ->pluck('surplusFood.restaurant_id')
            ->filter()
            ->unique()
            ->count();

        return view('organization-profile', compact('organization', 'totalMealsCollected', 'partnerRestaurants'));
    }

    /**
     * Update organization profile.
     */
    public function updateProfile(Request $request)
    {
        $this->ensureOrganization();
        $validated = $request->validate([
            'organization_name' => 'required|string|max:255',
            'organization_type' => 'required|in:ngo,food_bank,charity,shelter,community_center',
            'registration_number' => ['nullable', 'string', 'max:100', Rule::unique('ngos', 'registration_number')->ignore(auth()->user()->ngoProfile?->id)],
            'organization_description' => 'required|string|max:1000',
            'organization_address' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'pincode' => 'required|string|max:10',
            'contact_person' => 'required|string|max:255',
            'phone_number' => 'required|string|max:20',
        ]);

        auth()->user()->ngoProfile()->updateOrCreate([], $validated);

        return redirect()->route('organization.profile')->with('success', 'Organization profile updated successfully');
    }

    /**
     * Show statistics and reports.
     */
    public function statistics(Request $request)
    {
        $this->ensureOrganization();
        $organization = auth()->user()->load('ngoProfile');
        $allRequests = $organization->foodRequests()->with('surplusFood')->get();
        $collectedRequests = $allRequests->where('status', 'collected');
        $requests = $collectedRequests->sortByDesc('collected_at')->take(10);
        $stats = [
            'total_requests' => $allRequests->count(),
            'completed_collections' => $collectedRequests->count(),
            'total_meals_collected' => $collectedRequests->sum(fn (FoodRequest $foodRequest): int => (int) $foodRequest->surplusFood?->portions),
            'active_partnerships' => $allRequests
                ->whereIn('status', ['approved', 'collected'])
                ->pluck('surplusFood.restaurant_id')
                ->filter()
                ->unique()
                ->count(),
        ];
        $monthlyActivity = collect(range(5, 0))->map(function (int $monthsAgo) use ($collectedRequests): array {
            $month = now()->subMonths($monthsAgo);
            $monthStart = $month->copy()->startOfMonth();
            $monthEnd = $month->copy()->endOfMonth();
            $meals = $collectedRequests
                ->filter(fn (FoodRequest $foodRequest): bool => $foodRequest->collected_at?->betweenIncluded($monthStart, $monthEnd) ?? false)
                ->sum(fn (FoodRequest $foodRequest): int => (int) $foodRequest->surplusFood?->portions);

            return [
                'label' => $month->format('M'),
                'meals' => $meals,
            ];
        });
        $maxMonthlyMeals = max(1, $monthlyActivity->max('meals'));

        return view('organization-statistics', compact('organization', 'stats', 'monthlyActivity', 'maxMonthlyMeals', 'requests'));
    }

    public function requestFood(SurplusFood $surplusFood)
    {
        $this->ensureOrganization();
        abort_unless($surplusFood->status === 'available' && $surplusFood->available_until->isFuture(), 422, 'This food listing is no longer available.');

        FoodRequest::firstOrCreate([
            'surplus_food_id' => $surplusFood->id,
            'organization_id' => auth()->id(),
        ]);

        return redirect()->route('organization.requests')->with('success', 'Food request submitted successfully.');
    }

    public function markCollected(FoodRequest $foodRequest)
    {
        $this->ensureOrganization();
        abort_unless($foodRequest->organization_id === auth()->id(), 403);
        abort_unless($foodRequest->status === 'approved', 422, 'Only approved requests can be marked as collected.');

        $foodRequest->update([
            'status' => 'collected',
            'delivery_status' => 'delivered',
            'collected_at' => now(),
        ]);
        $foodRequest->surplusFood()->update(['status' => 'collected']);

        return back()->with('success', 'Food collection marked as complete.');
    }

    private function ensureOrganization(): void
    {
        abort_unless(auth()->user()?->user_type === 'organization', 403);
    }
}
