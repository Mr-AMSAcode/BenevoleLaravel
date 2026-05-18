<x-app-layout>
    <x-slot name="header">
        <div class="page-frame">
            <div class="surface-panel flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <p class="section-kicker">Mission en cours</p>
                    <h2 class="section-title mt-2">Modifier {{ $mission->title }}</h2>
                    <p class="mt-2 max-w-2xl text-sm text-slate-600">
                        Ajuste les horaires, le statut et les prerequis sans perdre la lisibilite operationnelle.
                    </p>
                </div>
                <a href="{{ route('missions.show', $mission) }}" class="app-button-secondary">Retour a la fiche</a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="page-frame max-w-5xl">
            <div class="surface-panel">
                <form method="POST" action="{{ route('missions.update', $mission) }}">
                    @method('PUT')
                    @include('missions._form', ['submitLabel' => 'Enregistrer'])
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
