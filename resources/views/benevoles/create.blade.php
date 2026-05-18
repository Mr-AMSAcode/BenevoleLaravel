<x-app-layout>
    <x-slot name="header">
        <div class="page-frame">
            <div class="surface-panel flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <p class="section-kicker">Ressources humaines</p>
                    <h2 class="section-title mt-2">Creer un benevole</h2>
                    <p class="mt-2 max-w-2xl text-sm text-slate-600">
                        Ouvre une fiche propre avec le bon role, les coordonnees et les competences utiles aux futures affectations.
                    </p>
                </div>
                <a href="{{ route('benevoles.index') }}" class="app-button-secondary">Retour a la liste</a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="page-frame max-w-5xl">
            <div class="surface-panel">
                <form method="POST" action="{{ route('benevoles.store') }}">
                    @include('benevoles._form', ['submitLabel' => 'Creer le benevole'])
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
