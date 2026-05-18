@csrf

<div class="grid gap-6 md:grid-cols-2">
    <div>
        <x-input-label for="name" value="Nom" />
        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $benevole->user->name ?? '')" required />
        <x-input-error class="mt-2" :messages="$errors->get('name')" />
    </div>

    <div>
        <x-input-label for="email" value="Email" />
        <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $benevole->user->email ?? '')" required />
        <x-input-error class="mt-2" :messages="$errors->get('email')" />
    </div>

    <div>
        <x-input-label for="password" :value="isset($benevole) ? 'Mot de passe (laisser vide pour conserver)' : 'Mot de passe'" />
        <x-text-input id="password" name="password" type="password" class="mt-1 block w-full" />
        <x-input-error class="mt-2" :messages="$errors->get('password')" />
    </div>

    <div>
        <x-input-label for="role" value="Role" />
        <select id="role" name="role" class="app-select mt-1 block w-full">
            @php($selectedRole = old('role', $benevole->user->role ?? 'benevole'))
            <option value="benevole" @selected($selectedRole === 'benevole')>Benevole</option>
            <option value="coordinateur" @selected($selectedRole === 'coordinateur')>Coordinateur</option>
            <option value="admin" @selected($selectedRole === 'admin')>Admin</option>
        </select>
        <x-input-error class="mt-2" :messages="$errors->get('role')" />
    </div>

    <div>
        <x-input-label for="phone" value="Telephone" />
        <x-text-input id="phone" name="phone" type="text" class="mt-1 block w-full" :value="old('phone', $benevole->phone ?? '')" />
        <x-input-error class="mt-2" :messages="$errors->get('phone')" />
    </div>

    <div>
        <x-input-label for="city" value="Ville" />
        <x-text-input id="city" name="city" type="text" class="mt-1 block w-full" :value="old('city', $benevole->city ?? '')" />
        <x-input-error class="mt-2" :messages="$errors->get('city')" />
    </div>
</div>

<div class="mt-6">
    <x-input-label for="availability_notes" value="Notes de disponibilite" />
    <textarea id="availability_notes" name="availability_notes" rows="4" class="app-textarea mt-1 block w-full">{{ old('availability_notes', $benevole->availability_notes ?? '') }}</textarea>
    <x-input-error class="mt-2" :messages="$errors->get('availability_notes')" />
</div>

<div class="mt-6">
    <x-input-label for="competence_ids" value="Competences" />
    @php($selectedCompetenceIds = collect(old('competence_ids', isset($benevole) ? $benevole->competences->pluck('id')->all() : []))->map(fn($id) => (int) $id)->all())
    <select id="competence_ids" name="competence_ids[]" multiple class="app-select mt-1 block min-h-40 w-full">
        @foreach ($competences as $competence)
            <option value="{{ $competence->id }}" @selected(in_array($competence->id, $selectedCompetenceIds, true))>
                {{ $competence->name }}
            </option>
        @endforeach
    </select>
    <x-input-error class="mt-2" :messages="$errors->get('competence_ids')" />
    <p class="mt-2 text-xs text-slate-500">Utilise Ctrl ou Cmd pour selectionner plusieurs competences.</p>
</div>

<label class="mt-6 flex items-center gap-3 rounded-2xl border border-slate-200/80 bg-slate-50/80 px-4 py-3 text-sm font-medium text-slate-700">
    <input type="checkbox" name="is_active" value="1" class="rounded border-slate-300 text-slate-900 shadow-sm focus:ring-slate-400" @checked(old('is_active', $benevole->is_active ?? true))>
    <span>Benevole actif</span>
</label>

<div class="mt-6 flex items-center gap-4">
    <x-primary-button>{{ $submitLabel }}</x-primary-button>
    <a href="{{ route('benevoles.index') }}" class="app-button-secondary">Retour</a>
</div>
