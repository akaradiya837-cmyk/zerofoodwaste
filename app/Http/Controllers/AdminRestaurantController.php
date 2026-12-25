<?php

namespace App\Http\Controllers;

use App\Models\Restaurant;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AdminRestaurantController extends Controller
{
    public function index()
    {
        $this->ensureAdmin();
        $restaurants = Restaurant::with('user')->whereNotNull('gstin')->orderBy('approval_status')->get();

        return view('admin.restaurants', compact('restaurants'));
    }

    public function approve(User $user)
    {
        $this->ensureAdmin();
        abort_unless($user->user_type === 'restaurant', 404);
        $restaurant = $user->restaurantProfile;
        abort_unless($restaurant, 404);
        $restaurant->update([
            'approval_status' => 'approved',
            'approved_at' => now(),
            'approval_rejection_reason' => null,
        ]);

        return back()->with('success', 'Restaurant approved successfully.');
    }

    public function reject(Request $request, User $user): RedirectResponse
    {
        $this->ensureAdmin();
        abort_unless($user->user_type === 'restaurant', 404);
        $validated = $request->validate([
            'rejection_reason' => ['required', 'string', 'max:1000'],
        ]);

        $restaurant = $user->restaurantProfile;
        abort_unless($restaurant, 404);
        $restaurant->update([
            'approval_status' => 'rejected',
            'approval_rejection_reason' => $validated['rejection_reason'],
        ]);

        return back()->with('success', 'Restaurant rejected and the reason is now available on their dashboard.');
    }

    private function ensureAdmin(): void
    {
        abort_unless(auth()->user()?->user_type === 'admin', 403);
    }
}
