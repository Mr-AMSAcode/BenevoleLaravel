<?php

namespace App\Http\Controllers;

use App\Models\Benevole;
use App\Models\Competence;
use App\Models\Mission;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MissionController extends Controller
{
    public function index(Request $request): View
    {
        $allowedSorts = ['starts_at', 'title', 'location', 'status', 'required_volunteers'];

        $filters = [
            'search' => trim((string) $request->string('search')),
            'status' => (string) $request->string('status'),
            'location' => trim((string) $request->string('location')),
            'competence_id' => $request->integer('competence_id') ?: null,
            'sort' => in_array((string) $request->string('sort'), $allowedSorts, true) ? (string) $request->string('sort') : 'starts_at',
            'direction' => $request->string('direction')->lower()->value() === 'asc' ? 'asc' : 'desc',
        ];

        $missions = Mission::query()
            ->withCount('affectations')
            ->with('competences')
            ->when($filters['search'] !== '', function ($query) use ($filters) {
                $query->where(function ($innerQuery) use ($filters) {
                    $innerQuery
                        ->where('title', 'like', '%' . $filters['search'] . '%')
                        ->orWhere('description', 'like', '%' . $filters['search'] . '%')
                        ->orWhere('location', 'like', '%' . $filters['search'] . '%');
                });
            })
            ->when($filters['status'] !== '', fn ($query) => $query->where('status', $filters['status']))
            ->when($filters['location'] !== '', fn ($query) => $query->where('location', 'like', '%' . $filters['location'] . '%'))
            ->when($filters['competence_id'], fn ($query, $competenceId) => $query->whereHas('competences', fn ($competenceQuery) => $competenceQuery->whereKey($competenceId)))
            ->orderBy($filters['sort'], $filters['direction'])
            ->paginate(9)
            ->withQueryString();

        return view('missions.index', [
            'missions' => $missions,
            'filters' => $filters,
            'competences' => Competence::query()->orderBy('name')->get(),
            'statuses' => ['draft', 'open', 'full', 'completed', 'cancelled'],
        ]);
    }

    public function show(Mission $mission): View
    {
        $mission->load(['affectations.benevole.user', 'competences']);

        return view('missions.show', [
            'mission' => $mission,
            'availableBenevoles' => Benevole::query()
                ->with(['user', 'competences'])
                ->where('is_active', true)
                ->whereDoesntHave('missions', fn ($query) => $query->whereKey($mission->id))
                ->orderBy('user_id')
                ->get(),
        ]);
    }

    public function create(): View
    {
        return view('missions.create', [
            'competences' => Competence::query()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateMission($request);

        $mission = Mission::query()->create($validated);
        $mission->competences()->sync($validated['competence_ids'] ?? []);

        return redirect()->route('missions.show', $mission)->with('status', 'Mission creee avec succes.');
    }

    public function edit(Mission $mission): View
    {
        return view('missions.edit', [
            'mission' => $mission,
            'competences' => Competence::query()->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Mission $mission): RedirectResponse
    {
        $validated = $this->validateMission($request);

        $mission->update($validated);
        $mission->competences()->sync($validated['competence_ids'] ?? []);

        return redirect()->route('missions.show', $mission)->with('status', 'Mission mise a jour.');
    }

    /**
     * @return array<string, mixed>
     */
    protected function validateMission(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'location' => ['required', 'string', 'max:255'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['required', 'date', 'after:starts_at'],
            'required_volunteers' => ['required', 'integer', 'min:1', 'max:500'],
            'status' => ['required', Rule::in(['draft', 'open', 'full', 'completed', 'cancelled'])],
            'competence_ids' => ['nullable', 'array'],
            'competence_ids.*' => ['integer', 'exists:competences,id'],
        ]);
    }
}
