<nav x-data="{ open: false }" class="page-frame pt-6">
    <div class="surface-panel px-5 py-4 sm:px-6">
        <div class="flex items-center justify-between gap-6">
            <div class="flex items-center gap-4">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                    <x-application-logo class="shrink-0" />
                    <div>
                        <p class="text-sm font-semibold tracking-[0.24em] text-sky-700">BENEVOLES PRO</p>
                        <p class="text-sm text-slate-500">Coordination terrain et missions</p>
                    </div>
                </a>

                <div class="hidden items-center gap-2 rounded-2xl bg-slate-100 p-1 lg:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="rounded-xl px-4 py-2 text-sm font-semibold text-slate-600 transition hover:text-slate-900">
                        Dashboard
                    </x-nav-link>
                    <x-nav-link :href="route('missions.index')" :active="request()->routeIs('missions.*')" class="rounded-xl px-4 py-2 text-sm font-semibold text-slate-600 transition hover:text-slate-900">
                        Missions
                    </x-nav-link>
                    <x-nav-link :href="route('disponibilites.index')" :active="request()->routeIs('disponibilites.*')" class="rounded-xl px-4 py-2 text-sm font-semibold text-slate-600 transition hover:text-slate-900">
                        Disponibilites
                    </x-nav-link>
                    @if (auth()->user()->canManageOperations())
                        <x-nav-link :href="route('benevoles.index')" :active="request()->routeIs('benevoles.*')" class="rounded-xl px-4 py-2 text-sm font-semibold text-slate-600 transition hover:text-slate-900">
                            Benevoles
                        </x-nav-link>
                    @endif
                </div>
            </div>

            <div class="hidden items-center gap-3 lg:flex">
                <div class="rounded-2xl border border-slate-200 bg-white px-4 py-2 text-right">
                    <p class="text-sm font-semibold text-slate-900">{{ Auth::user()->name }}</p>
                    <p class="text-xs text-slate-500">{{ Auth::user()->email }}</p>
                </div>

                <a href="{{ route('profile.edit') }}" class="app-button-secondary">
                    Profil
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="app-button-primary bg-slate-900 hover:bg-slate-800 focus:ring-slate-400">
                        Deconnexion
                    </button>
                </form>
            </div>

            <button @click="open = ! open" class="inline-flex items-center justify-center rounded-2xl border border-slate-200 bg-white p-3 text-slate-600 shadow-sm transition hover:bg-slate-50 lg:hidden">
                <svg class="h-5 w-5" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                    <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 6h16M4 12h16M4 18h16" />
                    <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <div x-cloak :class="{'block': open, 'hidden': ! open}" class="hidden pt-4 lg:hidden">
            <div class="space-y-2 rounded-2xl border border-slate-200 bg-slate-50 p-3">
                <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="block rounded-xl px-4 py-3 text-sm font-semibold text-slate-700">
                    Dashboard
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('missions.index')" :active="request()->routeIs('missions.*')" class="block rounded-xl px-4 py-3 text-sm font-semibold text-slate-700">
                    Missions
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('disponibilites.index')" :active="request()->routeIs('disponibilites.*')" class="block rounded-xl px-4 py-3 text-sm font-semibold text-slate-700">
                    Disponibilites
                </x-responsive-nav-link>
                @if (auth()->user()->canManageOperations())
                    <x-responsive-nav-link :href="route('benevoles.index')" :active="request()->routeIs('benevoles.*')" class="block rounded-xl px-4 py-3 text-sm font-semibold text-slate-700">
                        Benevoles
                    </x-responsive-nav-link>
                @endif
            </div>

            <div class="mt-4 flex flex-col gap-3 rounded-2xl border border-slate-200 bg-white p-4">
                <div>
                    <p class="text-sm font-semibold text-slate-900">{{ Auth::user()->name }}</p>
                    <p class="text-xs text-slate-500">{{ Auth::user()->email }}</p>
                </div>

                <a href="{{ route('profile.edit') }}" class="app-button-secondary">
                    Profil
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="app-button-primary w-full bg-slate-900 hover:bg-slate-800 focus:ring-slate-400">
                        Deconnexion
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>
