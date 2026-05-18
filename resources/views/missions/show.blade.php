<x-app-layout>
    <x-slot name="header">
        <div class="page-frame">
            <div class="surface-panel flex flex-col gap-5 lg:flex-row lg:items-start lg:justify-between">
                <div>
                    <span class="pill {{ in_array($mission->status, ['open', 'full'], true) ? 'pill-info' : 'pill-muted' }}">{{ $mission->status }}</span>
                    <h2 class="section-title mt-3">{{ $mission->title }}</h2>
                    <p class="mt-2 max-w-2xl text-sm text-slate-600">
                        Fiche de pilotage complete avec prerequis, equipe affectee et point de vigilance avant mobilisation.
                    </p>
                </div>
                @if (auth()->user()->canManageOperations())
                    <a href="{{ route('missions.edit', $mission) }}" class="app-button-secondary">Modifier</a>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="page-frame grid gap-6 lg:grid-cols-[2fr,1fr]">
            <div class="space-y-6">
                @if (session('status'))
                    <div class="status-banner status-success">
                        {{ session('status') }}
                    </div>
                @endif

                <div class="surface-panel">
                    <dl class="grid gap-6 md:grid-cols-2">
                        <div>
                            <dt class="text-sm font-medium text-slate-500">Lieu</dt>
                            <dd class="mt-1 text-base font-semibold text-slate-950">{{ $mission->location }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-slate-500">Equipe requise</dt>
                            <dd class="mt-1 text-base font-semibold text-slate-950">{{ $mission->affectations->count() }}/{{ $mission->required_volunteers }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-slate-500">Debut</dt>
                            <dd class="mt-1 text-base font-semibold text-slate-950">{{ $mission->starts_at->format('d/m/Y H:i') }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-slate-500">Fin</dt>
                            <dd class="mt-1 text-base font-semibold text-slate-950">{{ $mission->ends_at->format('d/m/Y H:i') }}</dd>
                        </div>
                    </dl>

                    <div class="mt-6">
                        <h3 class="text-sm font-medium text-slate-500">Description</h3>
                        <p class="mt-2 whitespace-pre-line text-slate-700">{{ $mission->description ?: 'Aucune description renseignee.' }}</p>
                    </div>

                    <div class="mt-6">
                        <h3 class="text-sm font-medium text-slate-500">Competences requises</h3>
                        <div class="mt-3 flex flex-wrap gap-2">
                            @forelse ($mission->competences as $competence)
                                <span class="pill pill-muted">{{ $competence->name }}</span>
                            @empty
                                <span class="pill pill-muted">Aucune competence requise</span>
                            @endforelse
                        </div>
                    </div>
                </div>

                <div class="surface-panel">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-slate-950">Affectations</h3>
                        <span class="pill pill-info">{{ $mission->affectations->count() }} benevole(s)</span>
                    </div>

                    <div class="mt-4 space-y-3">
                        @forelse ($mission->affectations as $affectation)
                            <div class="flex items-center justify-between rounded-2xl border border-slate-200/80 bg-slate-50/70 px-4 py-3">
                                <div>
                                    <p class="font-semibold text-slate-950">{{ $affectation->benevole->user->name }}</p>
                                    <p class="text-sm text-slate-500">{{ $affectation->benevole->user->email }} @if($affectation->benevole->city) - {{ $affectation->benevole->city }} @endif</p>
                                </div>
                                @if (auth()->user()->canManageOperations())
                                    <form method="POST" action="{{ route('missions.affectations.destroy', [$mission, $affectation]) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-sm font-semibold text-rose-600 transition hover:text-rose-700">Retirer</button>
                                    </form>
                                @endif
                            </div>
                        @empty
                            <div class="empty-state">Aucun benevole affecte a cette mission.</div>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                @if (auth()->user()->canManageOperations())
                    <div class="surface-panel">
                        <h3 class="text-lg font-semibold text-slate-950">Ajouter un benevole</h3>
                        <form method="POST" action="{{ route('missions.affectations.store', $mission) }}" class="mt-4 space-y-4">
                            @csrf
                            <div>
                                <x-input-label for="benevole_id" value="Benevole actif" />
                                <select id="benevole_id" name="benevole_id" class="app-select mt-1 block w-full">
                                    <option value="">Selectionner...</option>
                                    @foreach ($availableBenevoles as $benevole)
                                        <option value="{{ $benevole->id }}" @selected(old('benevole_id') == $benevole->id)>
                                            {{ $benevole->user->name }} - {{ $benevole->city ?: 'Ville non renseignee' }} - {{ $benevole->competences->pluck('name')->join(', ') ?: 'Sans competence renseignee' }}
                                        </option>
                                    @endforeach
                                </select>
                                <x-input-error class="mt-2" :messages="$errors->get('benevole_id')" />
                                <p class="mt-2 text-xs text-slate-500">Le benevole doit couvrir l integralite du creneau, ne pas etre deja pris ailleurs et posseder les competences requises.</p>
                            </div>

                            <div>
                                <x-input-label for="notes" value="Notes d'affectation" />
                                <textarea id="notes" name="notes" rows="3" class="app-textarea mt-1 block w-full">{{ old('notes') }}</textarea>
                                <x-input-error class="mt-2" :messages="$errors->get('notes')" />
                            </div>

                            <x-primary-button>Affecter</x-primary-button>
                        </form>
                    </div>
                @endif

                <div class="hero-card">
                    <h3 class="text-lg font-semibold text-slate-950">Point de vigilance</h3>
                    <p class="mt-2 text-sm text-slate-600">
                        Cette version controle deja les disponibilites, les conflits d horaires et les competences requises avant chaque affectation.
                    </p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
