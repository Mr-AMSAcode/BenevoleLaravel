<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
            <div class="max-w-2xl">
                <p class="section-kicker">Centre de pilotage</p>
                <h2 class="mt-3 text-3xl font-semibold tracking-tight text-slate-950">Tableau de bord operations benevoles</h2>
                <p class="mt-3 text-sm leading-6 text-slate-600">
                    Suis la couverture des missions, la disponibilite de l'equipe et les affectations en cours depuis un espace clair et exploitable.
                </p>
            </div>

            <div class="flex flex-wrap gap-3">
                <a href="{{ route('missions.index') }}" class="app-button-primary">
                    Voir les missions
                </a>
                @if ($canManage)
                    <a href="{{ route('benevoles.index') }}" class="app-button-secondary">
                        Gerer les benevoles
                    </a>
                @else
                    <a href="{{ route('disponibilites.index') }}" class="app-button-secondary">
                        Mettre a jour mes disponibilites
                    </a>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="page-frame py-8">
        <div class="space-y-6">
            <div class="hero-card px-7 py-8 sm:px-9">
                <div class="grid gap-8 lg:grid-cols-[1.4fr,0.8fr]">
                    <div>
                        <p class="section-kicker text-sky-300">Vue d ensemble</p>
                        <h3 class="mt-3 text-2xl font-semibold tracking-tight">Une vue fiable sur le terrain, les besoins et la capacite de l equipe.</h3>
                        <p class="mt-4 max-w-2xl text-sm leading-6 text-slate-300">
                            Ce tableau de bord centralise les indicateurs les plus utiles pour prendre des decisions rapides, affecter les bonnes personnes et garder une execution fluide.
                        </p>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="rounded-2xl border border-white/10 bg-white/5 p-4">
                            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-sky-200">Missions ouvertes</p>
                            <p class="mt-3 text-3xl font-semibold">{{ $stats['missions_open'] }}</p>
                        </div>
                        <div class="rounded-2xl border border-white/10 bg-white/5 p-4">
                            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-sky-200">Affectations</p>
                            <p class="mt-3 text-3xl font-semibold">{{ $stats['assignments'] }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
                <div class="metric-card">
                    <p class="metric-label">Benevoles actifs</p>
                    <p class="metric-value">{{ $stats['benevoles'] }}</p>
                </div>
                <div class="metric-card">
                    <p class="metric-label">Missions</p>
                    <p class="metric-value">{{ $stats['missions'] }}</p>
                </div>
                <div class="metric-card">
                    <p class="metric-label">Missions ouvertes</p>
                    <p class="metric-value">{{ $stats['missions_open'] }}</p>
                </div>
                <div class="metric-card">
                    <p class="metric-label">Affectations</p>
                    <p class="metric-value">{{ $stats['assignments'] }}</p>
                </div>
            </div>

            <div class="grid gap-6 lg:grid-cols-[1.15fr,0.85fr]">
                <div class="surface-panel p-6 sm:p-7">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="section-kicker">Calendrier proche</p>
                            <h3 class="mt-2 section-title">Prochaines missions</h3>
                        </div>
                        <a href="{{ route('missions.index') }}" class="app-link">Voir tout</a>
                    </div>

                    <div class="mt-6 space-y-4">
                        @forelse ($upcomingMissions as $mission)
                            <a href="{{ route('missions.show', $mission) }}" class="block rounded-2xl border border-slate-200 bg-white px-5 py-4 transition hover:-translate-y-0.5 hover:border-sky-200 hover:shadow-sm">
                                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                                    <div>
                                        <div class="flex flex-wrap items-center gap-2">
                                            <span class="pill-info">{{ strtoupper($mission->status) }}</span>
                                            <span class="pill-muted">{{ $mission->affectations_count }}/{{ $mission->required_volunteers }} affectes</span>
                                        </div>
                                        <p class="mt-3 text-lg font-semibold text-slate-950">{{ $mission->title }}</p>
                                        <p class="mt-1 text-sm text-slate-500">{{ $mission->location }}</p>
                                    </div>

                                    <div class="text-sm font-medium text-slate-500">
                                        {{ $mission->starts_at->format('d/m/Y') }}<br>
                                        {{ $mission->starts_at->format('H:i') }} - {{ $mission->ends_at->format('H:i') }}
                                    </div>
                                </div>
                            </a>
                        @empty
                            <div class="empty-state">Aucune mission a venir pour le moment.</div>
                        @endforelse
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="surface-panel p-6 sm:p-7">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="section-kicker">Lecture rapide</p>
                                <h3 class="mt-2 section-title">{{ $canManage ? 'Pilotage' : 'Mes missions' }}</h3>
                            </div>
                            @if ($canManage)
                                <a href="{{ route('benevoles.index') }}" class="app-link">Ouvrir le registre</a>
                            @endif
                        </div>

                        <div class="mt-6 space-y-4">
                            @if ($canManage)
                                <div class="rounded-2xl border border-sky-100 bg-sky-50 px-5 py-4 text-sm leading-6 text-sky-900">
                                    Utilise cet espace pour completer les equipes, corriger les disponibilites manquantes et prioriser les missions ouvertes.
                                </div>
                            @endif

                            @forelse ($assignedMissions as $mission)
                                <a href="{{ route('missions.show', $mission) }}" class="block rounded-2xl border border-slate-200 bg-white px-5 py-4 transition hover:-translate-y-0.5 hover:border-sky-200 hover:shadow-sm">
                                    <p class="text-base font-semibold text-slate-950">{{ $mission->title }}</p>
                                    <p class="mt-1 text-sm text-slate-500">{{ $mission->starts_at->format('d/m/Y H:i') }} - {{ $mission->location }}</p>
                                </a>
                            @empty
                                <div class="empty-state">
                                    {{ $canManage ? "Aucune affectation personnelle a afficher." : "Tu n es affecte a aucune mission a venir pour le moment." }}
                                </div>
                            @endforelse

                            @if (! $canManage)
                                <div class="rounded-2xl border border-slate-200 bg-slate-50 px-5 py-4 text-sm text-slate-700">
                                    Disponibilites enregistrees : <strong>{{ $availabilityCount }}</strong>
                                    <a href="{{ route('disponibilites.index') }}" class="ml-2 app-link">Mettre a jour</a>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="surface-panel p-6 sm:p-7">
                        <p class="section-kicker">Discipline terrain</p>
                        <h3 class="mt-2 section-title">Regles de fiabilite deja actives</h3>
                        <ul class="mt-5 space-y-3 text-sm leading-6 text-slate-600">
                            <li>Disponibilites obligatoires pour couvrir la plage de mission.</li>
                            <li>Blocage automatique des chevauchements horaires.</li>
                            <li>Verification des competences requises avant affectation.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
