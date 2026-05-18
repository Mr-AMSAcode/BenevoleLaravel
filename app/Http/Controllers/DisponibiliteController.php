<?php

namespace App\Http\Controllers;

use App\Models\Disponibilite;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DisponibiliteController extends Controller
{
    public function index(Request $request): View
    {
        $benevole = $request->user()->benevole;

        abort_unless($benevole, 404);

        return view('disponibilites.index', [
            'benevole' => $benevole,
            'disponibilites' => $benevole->disponibilites()
                ->orderBy('starts_at')
                ->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $benevole = $request->user()->benevole;

        abort_unless($benevole, 404);

        $validated = $request->validate([
            'starts_at' => ['required', 'date'],
            'ends_at' => ['required', 'date', 'after:starts_at'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $benevole->disponibilites()->create($validated);

        return redirect()->route('disponibilites.index')->with('status', 'Disponibilite ajoutee.');
    }

    public function destroy(Request $request, Disponibilite $disponibilite): RedirectResponse
    {
        $benevole = $request->user()->benevole;

        abort_unless($benevole && $disponibilite->benevole_id === $benevole->id, 403);

        $disponibilite->delete();

        return redirect()->route('disponibilites.index')->with('status', 'Disponibilite retiree.');
    }
}
