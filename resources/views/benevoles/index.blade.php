<x-app-layout>
    @php
        $sortLink = function (string $column) use ($filters) {
            $direction = $filters['sort'] === $column && $filters['direction'] === 'asc' ? 'desc' : 'asc';
            return route('benevoles.index', array_merge(request()->query(), ['sort' => $column, 'direction' => $direction]));
        };

        $sortIndicator = function (string $column) use ($filters) {
            if ($filters['sort'] !== $column) {
                return null;
            }

            return $filters['direction'] === 'asc' ? '?' : '?';
        };
    @endphp

    <x-slot name="header">
        <div class="page-frame">
            <div class="surface-panel flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <p class="section-kicker">Effectif</p>
                    <h2 class="section-title mt-2">Benevoles</h2>
                    <p class="mt-2 max-w-2xl text-sm text-slate-600">
                        Suis ton vivier, verifie les profils actifs et garde un oeil sur les competences mobilisables rapidement.
                    </p>
                </div>
                <a href="{{ route('benevoles.create') }}" class="app-button-primary">Nouveau benevole</a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="page-frame">
            @if (session('status'))
                <div class="status-banner status-success mb-6">
                    {{ session('status') }}
                </div>
            @endif

            <div class="surface-panel mb-6">
                <form method="GET" action="{{ route('benevoles.index') }}" class="grid gap-4 lg:grid-cols-[2fr,1fr,1fr,1fr,1.2fr_auto]">
                    <div>
                        <x-input-label for="search" value="Recherche" />
                        <x-text-input id="search" name="search" type="text" class="mt-1 block w-full" :value="$filters['search']" placeholder="Nom, email, telephone, ville" />
                    </div>
                    <div>
                        <x-input-label for="role_filter" value="Role" />
                        <select id="role_filter" name="role" class="app-select mt-1 block w-full">
                            <option value="">Tous</option>
                            @foreach ($roles as $role)
                                <option value="{{ $role }}" @selected($filters['role'] === $role)>{{ ucfirst($role) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <x-input-label for="city_filter" value="Ville" />
                        <x-text-input id="city_filter" name="city" type="text" class="mt-1 block w-full" :value="$filters['city']" placeholder="Paris, Lyon..." />
                    </div>
                    <div>
                        <x-input-label for="active_filter" value="Statut" />
                        <select id="active_filter" name="active" class="app-select mt-1 block w-full">
                            <option value="">Tous</option>
                            <option value="1" @selected($filters['active'] === '1')>Actifs</option>
                            <option value="0" @selected($filters['active'] === '0')>Inactifs</option>
                        </select>
                    </div>
                    <div>
                        <x-input-label for="competence_filter" value="Competence" />
                        <select id="competence_filter" name="competence_id" class="app-select mt-1 block w-full">
                            <option value="">Toutes</option>
                            @foreach ($competences as $competence)
                                <option value="{{ $competence->id }}" @selected($filters['competence_id'] === $competence->id)>{{ $competence->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex items-end gap-3">
                        <button type="submit" class="app-button-primary">Filtrer</button>
                        <a href="{{ route('benevoles.index') }}" class="app-button-secondary">Reinitialiser</a>
                    </div>
                </form>
            </div>

            <div class="surface-panel overflow-hidden">
                <div class="mb-6 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                    <div class="grid gap-4 lg:grid-cols-3 lg:flex-1">
                        <div class="metric-card">
                            <p class="metric-label">Profils affiches</p>
                            <p class="metric-value">{{ $benevoles->total() }}</p>
                        </div>
                        <div class="metric-card">
                            <p class="metric-label">Sur cette page</p>
                            <p class="metric-value">{{ $benevoles->count() }}</p>
                        </div>
                        <div class="metric-card">
                            <p class="metric-label">Villes couvertes</p>
                            <p class="metric-value">{{ $benevoles->pluck('city')->filter()->unique()->count() }}</p>
                        </div>
                    </div>
                    <div class="text-sm text-slate-500">
                        Tri actuel : <span class="font-semibold text-slate-700">{{ $filters['sort'] }}</span> · {{ $filters['direction'] }}
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="app-table min-w-full text-sm">
                        <thead>
                            <tr>
                                <th class="px-6 py-3 text-left"><a href="{{ $sortLink('name') }}" class="inline-flex items-center gap-2">Nom <span>{{ $sortIndicator('name') }}</span></a></th>
                                <th class="px-6 py-3 text-left"><a href="{{ $sortLink('role') }}" class="inline-flex items-center gap-2">Role <span>{{ $sortIndicator('role') }}</span></a></th>
                                <th class="px-6 py-3 text-left"><a href="{{ $sortLink('city') }}" class="inline-flex items-center gap-2">Ville <span>{{ $sortIndicator('city') }}</span></a></th>
                                <th class="px-6 py-3 text-left">Telephone</th>
                                <th class="px-6 py-3 text-left">Competences</th>
                                <th class="px-6 py-3 text-left">Statut</th>
                                <th class="px-6 py-3 text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($benevoles as $benevole)
                                <tr>
                                    <td class="px-6 py-4">
                                        <div class="font-semibold text-slate-950">{{ $benevole->user->name }}</div>
                                        <div class="text-slate-500">{{ $benevole->user->email }}</div>
                                    </td>
                                    <td class="px-6 py-4 text-slate-700">{{ ucfirst($benevole->user->role) }}</td>
                                    <td class="px-6 py-4 text-slate-700">{{ $benevole->city ?: 'Non renseignee' }}</td>
                                    <td class="px-6 py-4 text-slate-700">{{ $benevole->phone ?: 'Non renseigne' }}</td>
                                    <td class="px-6 py-4 text-slate-700">
                                        @if ($benevole->competences->isNotEmpty())
                                            <div class="flex flex-wrap gap-2">
                                                @foreach ($benevole->competences as $competence)
                                                    <span class="pill pill-muted">{{ $competence->name }}</span>
                                                @endforeach
                                            </div>
                                        @else
                                            <span class="text-slate-500">Aucune</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="pill {{ $benevole->is_active ? 'pill-success' : 'pill-muted' }}">
                                            {{ $benevole->is_active ? 'Actif' : 'Inactif' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <a href="{{ route('benevoles.edit', $benevole) }}" class="app-link">Modifier</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-10">
                                        <div class="empty-state">Aucun benevole ne correspond aux filtres en cours.</div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-6">
                    {{ $benevoles->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
