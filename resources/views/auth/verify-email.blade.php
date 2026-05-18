<x-guest-layout>
    <div>
        <p class="section-kicker">Validation du compte</p>
        <h2 class="section-title mt-2">Verifier l’adresse email</h2>
        <p class="mt-2 text-sm text-slate-600">
            Avant de continuer, confirme l’adresse email associee au compte via le lien envoye automatiquement.
        </p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="status-banner status-success mt-6">
            {{ __('A new verification link has been sent to the email address you provided during registration.') }}
        </div>
    @endif

    <div class="mt-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <x-primary-button>
                {{ __('Resend Verification Email') }}
            </x-primary-button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="app-link text-sm">
                {{ __('Log Out') }}
            </button>
        </form>
    </div>
</x-guest-layout>
