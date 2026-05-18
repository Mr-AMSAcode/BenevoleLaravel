<?php

namespace App\Http\Controllers;

use App\Models\Affectation;
use App\Models\Benevole;
use App\Models\Mission;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();
        $benevole = $user->benevole;

        $upcomingMissions = Mission::query()
            ->withCount('affectations')
            ->where('starts_at', '>=', now())
            ->orderBy('starts_at')
            ->limit(5)
            ->get();

        $assignedMissions = $benevole
            ? $benevole->missions()
                ->where('starts_at', '>=', now())
                ->orderBy('starts_at')
                ->limit(5)
                ->get()
            : collect();

        $availabilityCount = $benevole?->disponibilites()->count() ?? 0;

        return view('dashboard', [
            'stats' => [
                'benevoles' => Benevole::query()->where('is_active', true)->count(),
                'missions' => Mission::query()->count(),
                'missions_open' => Mission::query()->where('status', 'open')->count(),
                'assignments' => Affectation::query()->count(),
            ],
            'upcomingMissions' => $upcomingMissions,
            'assignedMissions' => $assignedMissions,
            'canManage' => $user->canManageOperations(),
            'availabilityCount' => $availabilityCount,
        ]);
    }
}
