<x-app-layout>
    <x-slot name="header">
        <div class="page-frame">
            <div class="surface-panel flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <p class="section-kicker">Disponibilites</p>
                    <h2 class="section-title mt-2">Mes disponibilites</h2>
                    <p class="mt-2 max-w-2xl text-sm text-slate-600">
                        Maintiens un planning clair pour fluidifier les affectations et limiter les arbitrages de derniere minute.
                    </p>
                </div>
                <span class="pill pill-info">{{ $disponibilites->count() }} creneau(x)</span>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="page-frame grid gap-6 lg:grid-cols-[1.1fr,0.9fr]">
            <div class="surface-panel">
                @if (session('status'))
                    <div class="status-banner status-success mb-6">
                        {{ session('status') }}
                    </div>
                @endif

                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-semibold text-slate-950">{{ $benevole->user->name }}</h3>
                        <p class="text-sm text-slate-500">Definis ici tes creneaux disponibles pour etre affecte aux missions.</p>
                    </div>
                    <span class="pill pill-muted">{{ $benevole->city ?: 'Ville non renseignee' }}</span>
                </div>

                <div class="mt-6 space-y-3">
                    @forelse ($disponibilites as $disponibilite)
                        <div class="flex items-start justify-between rounded-2xl border border-slate-200/80 bg-slate-50/70 px-4 py-3">
                            <div>
                                <p class="font-semibold text-slate-950">
                                    {{ $disponibilite->starts_at->format('d/m/Y H:i') }} - {{ $disponibilite->ends_at->format('d/m/Y H:i') }}
                                </p>
                                <p class="mt-1 text-sm text-slate-500">{{ $disponibilite->notes ?: 'Aucune note.' }}</p>
                            </div>
                            <form method="POST" action="{{ route('disponibilites.destroy', $disponibilite) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-sm font-semibold text-rose-600 transition hover:text-rose-700">Retirer</button>
                            </form>
                        </div>
                    @empty
                        <div class="empty-state">Aucune disponibilite enregistree pour le moment.</div>
                    @endforelse
                </div>
            </div>

            <div class="surface-panel">
                <h3 class="text-lg font-semibold text-slate-950">Ajouter un creneau</h3>
                <form method="POST" action="{{ route('disponibilites.store') }}" class="mt-4 space-y-4">
                    @csrf
                    <div>
                        <x-input-label for="starts_at" value="Debut" />
                        <x-text-input id="starts_at" name="starts_at" type="datetime-local" class="mt-1 block w-full" :value="old('starts_at')" required />
                        <x-input-error class="mt-2" :messages="$errors->get('starts_at')" />
                    </div>

                    <div>
                        <x-input-label for="ends_at" value="Fin" />
                        <x-text-input id="ends_at" name="ends_at" type="datetime-local" class="mt-1 block w-full" :value="old('ends_at')" required />
                        <x-input-error class="mt-2" :messages="$errors->get('ends_at')" />
                    </div>

                    <div>
                        <x-input-label for="notes" value="Notes" />
                        <textarea id="notes" name="notes" rows="4" class="app-textarea mt-1 block w-full">{{ old('notes') }}</textarea>
                        <x-input-error class="mt-2" :messages="$errors->get('notes')" />
                    </div>

                    <x-primary-button>Ajouter ce creneau</x-primary-button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
