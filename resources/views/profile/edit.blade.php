<x-app-layout>
    <x-slot name="header">
        <div class="page-frame">
            <div class="surface-panel">
                <p class="section-kicker">Compte utilisateur</p>
                <h2 class="section-title mt-2">Profil</h2>
                <p class="mt-2 max-w-2xl text-sm text-slate-600">
                    Gere tes informations personnelles, la securite de connexion et les actions sensibles liees au compte.
                </p>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="page-frame space-y-6">
            <div class="surface-panel">
                <div class="max-w-2xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="surface-panel">
                <div class="max-w-2xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="surface-panel">
                <div class="max-w-2xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
