@csrf

<div class="grid gap-6 md:grid-cols-2">
    <div class="md:col-span-2">
        <x-input-label for="title" value="Titre" />
        <x-text-input id="title" name="title" type="text" class="mt-1 block w-full" :value="old('title', $mission->title ?? '')" required />
        <x-input-error class="mt-2" :messages="$errors->get('title')" />
    </div>

    <div class="md:col-span-2">
        <x-input-label for="description" value="Description" />
        <textarea id="description" name="description" rows="5" class="app-textarea mt-1 block w-full">{{ old('description', $mission->description ?? '') }}</textarea>
        <x-input-error class="mt-2" :messages="$errors->get('description')" />
    </div>

    <div>
        <x-input-label for="location" value="Lieu" />
        <x-text-input id="location" name="location" type="text" class="mt-1 block w-full" :value="old('location', $mission->location ?? '')" required />
        <x-input-error class="mt-2" :messages="$errors->get('location')" />
    </div>

    <div>
        <x-input-label for="required_volunteers" value="Benevoles requis" />
        <x-text-input id="required_volunteers" name="required_volunteers" type="number" min="1" class="mt-1 block w-full" :value="old('required_volunteers', $mission->required_volunteers ?? 1)" required />
        <x-input-error class="mt-2" :messages="$errors->get('required_volunteers')" />
    </div>

    <div>
        <x-input-label for="starts_at" value="Debut" />
        <x-text-input id="starts_at" name="starts_at" type="datetime-local" class="mt-1 block w-full" :value="old('starts_at', isset($mission) ? $mission->starts_at->format('Y-m-d\TH:i') : '')" required />
        <x-input-error class="mt-2" :messages="$errors->get('starts_at')" />
    </div>

    <div>
        <x-input-label for="ends_at" value="Fin" />
        <x-text-input id="ends_at" name="ends_at" type="datetime-local" class="mt-1 block w-full" :value="old('ends_at', isset($mission) ? $mission->ends_at->format('Y-m-d\TH:i') : '')" required />
        <x-input-error class="mt-2" :messages="$errors->get('ends_at')" />
    </div>

    <div>
        <x-input-label for="status" value="Statut" />
        @php($selectedStatus = old('status', $mission->status ?? 'draft'))
        <select id="status" name="status" class="app-select mt-1 block w-full">
            <option value="draft" @selected($selectedStatus === 'draft')>Brouillon</option>
            <option value="open" @selected($selectedStatus === 'open')>Ouverte</option>
            <option value="full" @selected($selectedStatus === 'full')>Complete</option>
            <option value="completed" @selected($selectedStatus === 'completed')>Terminee</option>
            <option value="cancelled" @selected($selectedStatus === 'cancelled')>Annulee</option>
        </select>
        <x-input-error class="mt-2" :messages="$errors->get('status')" />
    </div>
</div>

<div class="mt-6">
    <x-input-label for="competence_ids" value="Competences requises" />
    @php($selectedCompetenceIds = collect(old('competence_ids', isset($mission) ? $mission->competences->pluck('id')->all() : []))->map(fn($id) => (int) $id)->all())
    <select id="competence_ids" name="competence_ids[]" multiple class="app-select mt-1 block min-h-40 w-full">
        @foreach ($competences as $competence)
            <option value="{{ $competence->id }}" @selected(in_array($competence->id, $selectedCompetenceIds, true))>
                {{ $competence->name }}
            </option>
        @endforeach
    </select>
    <x-input-error class="mt-2" :messages="$errors->get('competence_ids')" />
    <p class="mt-2 text-xs text-slate-500">Laisse vide si la mission n impose pas de competence particuliere.</p>
</div>

<div class="mt-6 flex items-center gap-4">
    <x-primary-button>{{ $submitLabel }}</x-primary-button>
    <a href="{{ route('missions.index') }}" class="app-button-secondary">Retour</a>
</div>
