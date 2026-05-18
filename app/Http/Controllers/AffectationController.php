<?php

namespace App\Http\Controllers;

use App\Models\Affectation;
use App\Models\Benevole;
use App\Models\Mission;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AffectationController extends Controller
{
    public function store(Request $request, Mission $mission): RedirectResponse
    {
        $validated = $request->validate([
            'benevole_id' => ['required', 'exists:benevoles,id'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $benevole = Benevole::query()->findOrFail($validated['benevole_id']);

        if (! $benevole->isAvailableFor($mission)) {
            return redirect()
                ->route('missions.show', $mission)
                ->withErrors([
                    'benevole_id' => 'Ce benevole ne dispose pas d un creneau couvrant cette mission.',
                ])
                ->withInput();
        }

        if ($benevole->hasMissionConflictFor($mission)) {
            return redirect()
                ->route('missions.show', $mission)
                ->withErrors([
                    'benevole_id' => 'Ce benevole est deja affecte a une autre mission sur un creneau qui se chevauche.',
                ])
                ->withInput();
        }

        if (! $benevole->hasRequiredCompetencesFor($mission)) {
            return redirect()
                ->route('missions.show', $mission)
                ->withErrors([
                    'benevole_id' => 'Ce benevole ne possede pas toutes les competences requises pour cette mission.',
                ])
                ->withInput();
        }

        Affectation::query()->firstOrCreate(
            [
                'mission_id' => $mission->id,
                'benevole_id' => $benevole->id,
            ],
            [
                'status' => 'assigned',
                'notes' => $validated['notes'] ?? null,
            ]
        );

        if ($mission->fresh()->affectations()->count() >= $mission->required_volunteers) {
            $mission->update(['status' => 'full']);
        }

        return redirect()->route('missions.show', $mission)->with('status', 'Affectation enregistree.');
    }

    public function destroy(Mission $mission, Affectation $affectation): RedirectResponse
    {
        abort_unless($affectation->mission_id === $mission->id, 404);

        $affectation->delete();

        if ($mission->status === 'full' && $mission->affectations()->count() < $mission->required_volunteers) {
            $mission->update(['status' => 'open']);
        }

        return redirect()->route('missions.show', $mission)->with('status', 'Affectation retiree.');
    }
}
