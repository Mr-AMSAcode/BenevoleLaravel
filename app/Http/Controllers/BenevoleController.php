<?php

namespace App\Http\Controllers;

use App\Models\Benevole;
use App\Models\Competence;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BenevoleController extends Controller
{
    public function index(Request $request): View
    {
        $allowedSorts = ['name', 'role', 'city', 'created_at'];

        $filters = [
            'search' => trim((string) $request->string('search')),
            'role' => (string) $request->string('role'),
            'city' => trim((string) $request->string('city')),
            'active' => (string) $request->string('active'),
            'competence_id' => $request->integer('competence_id') ?: null,
            'sort' => in_array((string) $request->string('sort'), $allowedSorts, true) ? (string) $request->string('sort') : 'created_at',
            'direction' => $request->string('direction')->lower()->value() === 'asc' ? 'asc' : 'desc',
        ];

        $benevoles = Benevole::query()
            ->with(['user', 'competences'])
            ->join('users', 'users.id', '=', 'benevoles.user_id')
            ->select('benevoles.*')
            ->when($filters['search'] !== '', function ($query) use ($filters) {
                $query->where(function ($innerQuery) use ($filters) {
                    $innerQuery
                        ->where('users.name', 'like', '%' . $filters['search'] . '%')
                        ->orWhere('users.email', 'like', '%' . $filters['search'] . '%')
                        ->orWhere('benevoles.phone', 'like', '%' . $filters['search'] . '%')
                        ->orWhere('benevoles.city', 'like', '%' . $filters['search'] . '%');
                });
            })
            ->when($filters['role'] !== '', fn ($query) => $query->where('users.role', $filters['role']))
            ->when($filters['city'] !== '', fn ($query) => $query->where('benevoles.city', 'like', '%' . $filters['city'] . '%'))
            ->when($filters['active'] !== '', fn ($query) => $query->where('benevoles.is_active', $filters['active'] === '1'))
            ->when($filters['competence_id'], fn ($query, $competenceId) => $query->whereHas('competences', fn ($competenceQuery) => $competenceQuery->whereKey($competenceId)))
            ->when($filters['sort'] === 'name', fn ($query) => $query->orderBy('users.name', $filters['direction']))
            ->when($filters['sort'] === 'role', fn ($query) => $query->orderBy('users.role', $filters['direction']))
            ->when($filters['sort'] === 'city', fn ($query) => $query->orderBy('benevoles.city', $filters['direction']))
            ->when($filters['sort'] === 'created_at', fn ($query) => $query->orderBy('benevoles.created_at', $filters['direction']))
            ->orderByDesc('benevoles.is_active')
            ->paginate(10)
            ->withQueryString();

        return view('benevoles.index', [
            'benevoles' => $benevoles,
            'filters' => $filters,
            'competences' => Competence::query()->orderBy('name')->get(),
            'roles' => ['benevole', 'coordinateur', 'admin'],
        ]);
    }

    public function create(): View
    {
        return view('benevoles.create', [
            'competences' => Competence::query()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'role' => ['required', Rule::in(['benevole', 'coordinateur', 'admin'])],
            'phone' => ['nullable', 'string', 'max:30'],
            'city' => ['nullable', 'string', 'max:255'],
            'availability_notes' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['nullable', 'boolean'],
            'competence_ids' => ['nullable', 'array'],
            'competence_ids.*' => ['integer', 'exists:competences,id'],
        ]);

        DB::transaction(function () use ($validated): void {
            $user = User::query()->create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => $validated['role'],
            ]);

            $benevole = $user->benevole()->create([
                'phone' => $validated['phone'] ?? null,
                'city' => $validated['city'] ?? null,
                'availability_notes' => $validated['availability_notes'] ?? null,
                'is_active' => (bool) ($validated['is_active'] ?? false),
            ]);

            $benevole->competences()->sync($validated['competence_ids'] ?? []);
        });

        return redirect()->route('benevoles.index')->with('status', 'Benevole cree avec succes.');
    }

    public function edit(Benevole $benevole): View
    {
        $benevole->load(['user', 'competences']);

        return view('benevoles.edit', [
            'benevole' => $benevole,
            'competences' => Competence::query()->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Benevole $benevole): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($benevole->user_id),
            ],
            'password' => ['nullable', 'string', 'min:8'],
            'role' => ['required', Rule::in(['benevole', 'coordinateur', 'admin'])],
            'phone' => ['nullable', 'string', 'max:30'],
            'city' => ['nullable', 'string', 'max:255'],
            'availability_notes' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['nullable', 'boolean'],
            'competence_ids' => ['nullable', 'array'],
            'competence_ids.*' => ['integer', 'exists:competences,id'],
        ]);

        DB::transaction(function () use ($validated, $benevole): void {
            $benevole->user->update([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'role' => $validated['role'],
            ]);

            if (! empty($validated['password'])) {
                $benevole->user->update([
                    'password' => Hash::make($validated['password']),
                ]);
            }

            $benevole->update([
                'phone' => $validated['phone'] ?? null,
                'city' => $validated['city'] ?? null,
                'availability_notes' => $validated['availability_notes'] ?? null,
                'is_active' => (bool) ($validated['is_active'] ?? false),
            ]);

            $benevole->competences()->sync($validated['competence_ids'] ?? []);
        });

        return redirect()->route('benevoles.index')->with('status', 'Benevole mis a jour.');
    }
}
