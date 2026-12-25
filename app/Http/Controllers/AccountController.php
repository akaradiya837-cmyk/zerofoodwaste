<?php

namespace App\Http\Controllers;

use App\Models\SurplusFood;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class AccountController extends Controller
{
    public function destroy(Request $request): RedirectResponse
    {
        $user = $request->user();
        abort_unless(in_array($user->user_type, ['restaurant', 'organization'], true), 403);

        $request->validate([
            'password' => ['required', 'current_password'],
        ]);

        auth()->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        $filePaths = DB::transaction(function () use ($user): array {
            $filePaths = [];

            if ($user->user_type === 'restaurant') {
                $user->load('restaurantProfile', 'surplusFoods.photos');

                $filePaths = collect([$user->restaurantProfile?->safi_certificate_path])
                    ->merge($user->surplusFoods->flatMap(function (SurplusFood $surplusFood): array {
                        return array_merge(
                            [$surplusFood->photo_path],
                            $surplusFood->photos->pluck('path')->all(),
                        );
                    }))
                    ->filter()
                    ->unique()
                    ->values()
                    ->all();
            }

            $user->delete();

            return $filePaths;
        });

        if ($filePaths !== [] && ! Storage::disk('public')->delete($filePaths)) {
            throw new RuntimeException('The account was deleted, but associated uploaded files could not be removed.');
        }

        return redirect()->route('home')->with('success', 'Your account and related data have been permanently deleted.');
    }
}
