<x-app-layout>
    @php
        $sortLink = function (string $column) use ($filters) {
            $direction = $filters['sort'] === $column && $filters['direction'] === 'asc' ? 'desc' : 'asc';
            return route('missions.index', array_merge(request()->query(), ['sort' => $column, 'direction' => $direction]));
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
                    <p class="section-kicker">Planning terrain</p>
                    <h2 class="section-title mt-2">Missions</h2>
                    <p class="mt-2 max-w-2xl text-sm text-slate-600">
                        Visualise les interventions ouvertes, les besoins restants et les prerequis avant affectation.
                    </p>
                </div>
                @if (auth()->user()->canManageOperations())
                    <a href="{{ route('missions.create') }}" class="app-button-primary">Nouvelle mission</a>
                @endif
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
                <form method="GET" action="{{ route('missions.index') }}" class="grid gap-4 lg:grid-cols-[2fr,1fr,1.2fr,1.2fr_auto]">
                    <div>
                        <x-input-label for="search" value="Recherche" />
                        <x-text-input id="search" name="search" type="text" class="mt-1 block w-full" :value="$filters['search']" placeholder="Titre, description, lieu" />
                    </div>
                    <div>
                        <x-input-label for="status_filter" value="Statut" />
                        <select id="status_filter" name="status" class="app-select mt-1 block w-full">
                            <option value="">Tous</option>
                            @foreach ($statuses as $status)
                                <option value="{{ $status }}" @selected($filters['status'] === $status)>{{ ucfirst($status) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <x-input-label for="location_filter" value="Lieu" />
                        <x-text-input id="location_filter" name="location" type="text" class="mt-1 block w-full" :value="$filters['location']" placeholder="Ville, secteur..." />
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
                        <a href="{{ route('missions.index') }}" class="app-button-secondary">Reinitialiser</a>
                    </div>
                </form>
            </div>

            <div class="mb-6 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                <div class="grid gap-4 lg:grid-cols-4 lg:flex-1">
                    <div class="metric-card">
                        <p class="metric-label">Missions affichees</p>
                        <p class="metric-value">{{ $missions->total() }}</p>
                    </div>
                    <div class="metric-card">
                        <p class="metric-label">Sur cette page</p>
                        <p class="metric-value">{{ $missions->count() }}</p>
                    </div>
                    <div class="metric-card">
                        <p class="metric-label">Ouvertes</p>
                        <p class="metric-value">{{ $missions->getCollection()->where('status', 'open')->count() }}</p>
                    </div>
                    <div class="metric-card">
                        <p class="metric-label">Completes</p>
                        <p class="metric-value">{{ $missions->getCollection()->where('status', 'full')->count() }}</p>
                    </div>
                </div>
                <div class="text-sm text-slate-500">
                    Tri actuel : <span class="font-semibold text-slate-700">{{ $filters['sort'] }}</span> · {{ $filters['direction'] }}
                </div>
            </div>

            <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                @forelse ($missions as $mission)
                    <a href="{{ route('missions.show', $mission) }}" class="surface-card block transition hover:-translate-y-0.5 hover:shadow-xl">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <span class="pill {{ in_array($mission->status, ['open', 'full'], true) ? 'pill-info' : 'pill-muted' }}">{{ $mission->status }}</span>
                                <h3 class="mt-3 text-lg font-semibold text-slate-950">{{ $mission->title }}</h3>
                            </div>
                            <span class="pill pill-muted">
                                {{ $mission->affectations_count }}/{{ $mission->required_volunteers }}
                            </span>
                        </div>
                        <div class="mt-5 space-y-2 text-sm text-slate-600">
                            <p>{{ $mission->location }}</p>
                            <p>{{ $mission->starts_at->format('d/m/Y H:i') }} - {{ $mission->ends_at->format('H:i') }}</p>
                        </div>
                        <div class="mt-4 flex flex-wrap gap-2">
                            @forelse ($mission->competences as $competence)
                                <span class="pill pill-muted">{{ $competence->name }}</span>
                            @empty
                                <span class="pill pill-muted">Aucune competence requise</span>
                            @endforelse
                        </div>
                    </a>
                @empty
                    <div class="md:col-span-2 xl:col-span-3">
                        <div class="empty-state">Aucune mission ne correspond aux filtres en cours.</div>
                    </div>
                @endforelse
            </div>

            <div class="mt-6 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                <div class="flex flex-wrap gap-3 text-sm text-slate-500">
                    <a href="{{ $sortLink('starts_at') }}" class="app-link">Date <span>{{ $sortIndicator('starts_at') }}</span></a>
                    <a href="{{ $sortLink('title') }}" class="app-link">Titre <span>{{ $sortIndicator('title') }}</span></a>
                    <a href="{{ $sortLink('location') }}" class="app-link">Lieu <span>{{ $sortIndicator('location') }}</span></a>
                    <a href="{{ $sortLink('status') }}" class="app-link">Statut <span>{{ $sortIndicator('status') }}</span></a>
                    <a href="{{ $sortLink('required_volunteers') }}" class="app-link">Effectif requis <span>{{ $sortIndicator('required_volunteers') }}</span></a>
                </div>
                {{ $missions->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
