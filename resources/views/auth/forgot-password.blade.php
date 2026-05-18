<x-guest-layout>
    <div>
        <p class="section-kicker">Recuperation</p>
        <h2 class="section-title mt-2">Reinitialiser le mot de passe</h2>
        <p class="mt-2 text-sm text-slate-600">
            Indique l’adresse email du compte. Un lien de reinitialisation te sera envoye.
        </p>
    </div>

    <x-auth-session-status class="mt-6" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="mt-6 space-y-5">
        @csrf

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="mt-1 block w-full" type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="flex justify-end">
            <x-primary-button>
                {{ __('Email Password Reset Link') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
