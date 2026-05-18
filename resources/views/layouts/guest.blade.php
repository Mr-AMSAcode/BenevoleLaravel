<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Benevoles Pro') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=manrope:400,500,600,700,800&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-['Manrope'] antialiased">
        <div class="relative min-h-screen overflow-hidden bg-[radial-gradient(circle_at_top,#fef3c7_0%,#f8fafc_32%,#e2e8f0_100%)]">
            <div class="absolute inset-x-0 top-0 h-72 bg-[linear-gradient(135deg,rgba(15,23,42,0.96),rgba(30,41,59,0.88),rgba(148,163,184,0.52))]"></div>
            <div class="absolute -left-20 top-24 h-72 w-72 rounded-full bg-amber-300/30 blur-3xl"></div>
            <div class="absolute right-0 top-16 h-80 w-80 rounded-full bg-sky-200/30 blur-3xl"></div>

            <div class="relative mx-auto flex min-h-screen max-w-7xl flex-col justify-center px-6 py-10 lg:px-10">
                <div class="grid items-center gap-10 lg:grid-cols-[1.05fr,0.95fr]">
                    <div class="text-white">
                        <a href="{{ url('/') }}" class="inline-flex items-center gap-4">
                            <x-application-logo class="h-14 w-14" />
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-[0.35em] text-amber-200/80">Benevoles Pro</p>
                                <p class="mt-1 text-lg font-semibold">Coordination claire. Engagement fiable.</p>
                            </div>
                        </a>

                        <div class="mt-10 max-w-2xl">
                            <p class="section-kicker text-amber-200/90">Pilotage associatif</p>
                            <h1 class="mt-4 text-4xl font-extrabold leading-tight text-white lg:text-5xl">
                                Un espace net pour organiser les equipes, les missions et les disponibilites.
                            </h1>
                            <p class="mt-5 text-base leading-7 text-slate-200">
                                Connecte-toi pour suivre les affectations, maintenir un planning propre et garder une vision professionnelle des operations terrain.
                            </p>
                        </div>

                        <div class="mt-8 grid gap-4 sm:grid-cols-3">
                            <div class="rounded-3xl border border-white/10 bg-white/8 px-4 py-4 backdrop-blur">
                                <p class="text-xs uppercase tracking-[0.25em] text-slate-300">Missions</p>
                                <p class="mt-2 text-2xl font-bold">Suivies</p>
                            </div>
                            <div class="rounded-3xl border border-white/10 bg-white/8 px-4 py-4 backdrop-blur">
                                <p class="text-xs uppercase tracking-[0.25em] text-slate-300">Equipes</p>
                                <p class="mt-2 text-2xl font-bold">Disponibles</p>
                            </div>
                            <div class="rounded-3xl border border-white/10 bg-white/8 px-4 py-4 backdrop-blur">
                                <p class="text-xs uppercase tracking-[0.25em] text-slate-300">Decisions</p>
                                <p class="mt-2 text-2xl font-bold">Rapides</p>
                            </div>
                        </div>
                    </div>

                    <div class="surface-panel mx-auto w-full max-w-xl">
                        {{ $slot }}
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>
