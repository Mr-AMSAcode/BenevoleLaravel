<x-app-layout>
    <x-slot name="header">
        <div class="page-frame">
            <div class="surface-panel flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <p class="section-kicker">Operations</p>
                    <h2 class="section-title mt-2">Creer une mission</h2>
                    <p class="mt-2 max-w-2xl text-sm text-slate-600">
                        Structure le besoin terrain avec un cadre clair, un effectif cible et les competences attendues.
                    </p>
                </div>
                <a href="{{ route('missions.index') }}" class="app-button-secondary">Retour aux missions</a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="page-frame max-w-5xl">
            <div class="surface-panel">
                <form method="POST" action="{{ route('missions.store') }}">
                    @include('missions._form', ['submitLabel' => 'Creer la mission'])
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
