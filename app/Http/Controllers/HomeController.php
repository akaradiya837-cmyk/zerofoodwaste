<?php

namespace App\Http\Controllers;

use App\Models\SurplusFood;
use App\Models\Ngo;
use App\Models\Restaurant;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $stats = $this->impactStats();
        $availableListings = SurplusFood::query()
            ->where('status', 'available')
            ->where('available_until', '>', now())
            ->count();

        return view('home', compact('stats', 'availableListings'));
    }

    public function stats(): View
    {
        $stats = $this->impactStats();

        return view('stats', compact('stats'));
    }

    /**
     * @return array{meals: int, ngos: int, donors: int}
     */
    private function impactStats(): array
    {
        $collectedPortions = SurplusFood::query()
            ->where('status', 'collected')
            ->pluck('portions')
            ->sum(fn (string $portions): int => (int) $portions);

        return [
            'meals' => $collectedPortions,
            'ngos' => Ngo::query()->count(),
            'donors' => Restaurant::query()->where('approval_status', 'approved')->count(),
        ];
    }
}
