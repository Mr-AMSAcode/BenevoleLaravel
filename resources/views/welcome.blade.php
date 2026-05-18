<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Benevoles Pro') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=manrope:400,500,600,700,800&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-['Manrope'] bg-slate-950 text-slate-100 antialiased">
        <div class="relative overflow-hidden">
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_left,rgba(251,191,36,0.18),transparent_28%),radial-gradient(circle_at_80%_10%,rgba(125,211,252,0.16),transparent_24%),linear-gradient(160deg,#020617_0%,#0f172a_52%,#111827_100%)]"></div>
            <div class="absolute inset-x-0 top-0 h-px bg-white/10"></div>

            <div class="relative mx-auto min-h-screen max-w-7xl px-6 py-8 lg:px-10">
                <header class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-4">
                        <x-application-logo class="h-14 w-14" />
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-[0.35em] text-amber-200/80">Benevoles Pro</p>
                            <p class="mt-1 text-sm text-slate-300">Coordination terrain, planning et affectations</p>
                        </div>
                    </a>

                    <nav class="flex flex-wrap items-center gap-3 text-sm">
                        <a href="#fonctionnalites" class="text-slate-300 transition hover:text-white">Fonctionnalites</a>
                        <a href="#pilotage" class="text-slate-300 transition hover:text-white">Pilotage</a>
                        <a href="#resultat" class="text-slate-300 transition hover:text-white">Resultat</a>
                        @auth
                            <a href="{{ route('dashboard') }}" class="app-button-primary">Ouvrir le tableau de bord</a>
                        @else
                            <a href="{{ route('login') }}" class="app-button-secondary border-white/15 bg-white/5 text-white hover:bg-white/10">Se connecter</a>
                        @endauth
                    </nav>
                </header>

                <main class="mt-16 lg:mt-24">
                    <section class="grid items-center gap-10 lg:grid-cols-[1.05fr,0.95fr]">
                        <div>
                            <p class="section-kicker text-amber-200/90">Plateforme de coordination associative</p>
                            <h1 class="mt-4 max-w-4xl text-4xl font-extrabold leading-tight text-white lg:text-6xl">
                                Gere les benevoles, les missions et les disponibilites avec une vraie posture professionnelle.
                            </h1>
                            <p class="mt-6 max-w-2xl text-lg leading-8 text-slate-300">
                                Benevoles Pro centralise le pilotage des equipes, reduit les erreurs d’affectation et apporte une lecture claire des besoins terrain, meme quand les operations montent en charge.
                            </p>

                            <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                                @auth
                                    <a href="{{ route('dashboard') }}" class="app-button-primary">Acceder au pilotage</a>
                                    <a href="{{ route('missions.index') }}" class="app-button-secondary border-white/15 bg-white/5 text-white hover:bg-white/10">Voir les missions</a>
                                @else
                                    <a href="{{ route('login') }}" class="app-button-primary">Demarrer</a>
                                    @if (Route::has('register'))
                                        <a href="{{ route('register') }}" class="app-button-secondary border-white/15 bg-white/5 text-white hover:bg-white/10">Creer un acces</a>
                                    @endif
                                @endauth
                            </div>

                            <div class="mt-10 grid gap-4 sm:grid-cols-3">
                                <div class="rounded-3xl border border-white/10 bg-white/5 px-5 py-5 backdrop-blur-sm">
                                    <p class="text-xs uppercase tracking-[0.28em] text-slate-400">Disponibilites</p>
                                    <p class="mt-2 text-3xl font-bold text-white">Claires</p>
                                    <p class="mt-2 text-sm text-slate-300">Les creneaux sont visibles avant chaque affectation.</p>
                                </div>
                                <div class="rounded-3xl border border-white/10 bg-white/5 px-5 py-5 backdrop-blur-sm">
                                    <p class="text-xs uppercase tracking-[0.28em] text-slate-400">Missions</p>
                                    <p class="mt-2 text-3xl font-bold text-white">Cadencees</p>
                                    <p class="mt-2 text-sm text-slate-300">Chaque intervention garde son effectif cible et ses prerequis.</p>
                                </div>
                                <div class="rounded-3xl border border-white/10 bg-white/5 px-5 py-5 backdrop-blur-sm">
                                    <p class="text-xs uppercase tracking-[0.28em] text-slate-400">Coordination</p>
                                    <p class="mt-2 text-3xl font-bold text-white">Fiable</p>
                                    <p class="mt-2 text-sm text-slate-300">Les conflits, indisponibilites et ecarts de competences sont bloques.</p>
                                </div>
                            </div>
                        </div>

                        <div class="relative">
                            <div class="absolute -inset-6 rounded-[2rem] bg-amber-300/10 blur-3xl"></div>
                            <div class="relative overflow-hidden rounded-[2rem] border border-white/10 bg-white/8 p-6 shadow-2xl backdrop-blur-sm">
                                <div class="grid gap-4 md:grid-cols-2">
                                    <div class="surface-card border-white/10 bg-slate-950/45 text-white shadow-none">
                                        <p class="text-xs uppercase tracking-[0.28em] text-slate-400">Mission a couvrir</p>
                                        <h2 class="mt-3 text-xl font-bold text-white">Collecte alimentaire centre-ville</h2>
                                        <p class="mt-3 text-sm text-slate-300">Equipe requise : 6 benevoles</p>
                                        <p class="mt-1 text-sm text-slate-300">Competences : accueil, logistique</p>
                                        <div class="mt-4 flex flex-wrap gap-2">
                                            <span class="pill pill-info">3 affectes</span>
                                            <span class="pill bg-amber-300/20 text-amber-100 ring-amber-200/20">3 restants</span>
                                        </div>
                                    </div>
                                    <div class="surface-card border-white/10 bg-white text-slate-950 shadow-none">
                                        <p class="text-xs uppercase tracking-[0.28em] text-slate-400">Controle automatique</p>
                                        <ul class="mt-4 space-y-3 text-sm text-slate-600">
                                            <li>Disponibilite couverte sur tout le creneau</li>
                                            <li>Aucun chevauchement avec une autre mission</li>
                                            <li>Competences verifiees avant affectation</li>
                                        </ul>
                                    </div>
                                </div>

                                <div class="mt-4 rounded-3xl border border-white/10 bg-slate-900/70 p-5">
                                    <p class="text-xs uppercase tracking-[0.28em] text-slate-400">Lecture management</p>
                                    <div class="mt-4 grid gap-4 sm:grid-cols-3">
                                        <div>
                                            <p class="text-3xl font-bold text-white">24</p>
                                            <p class="mt-1 text-sm text-slate-400">benevoles actifs</p>
                                        </div>
                                        <div>
                                            <p class="text-3xl font-bold text-white">8</p>
                                            <p class="mt-1 text-sm text-slate-400">missions ouvertes</p>
                                        </div>
                                        <div>
                                            <p class="text-3xl font-bold text-white">0</p>
                                            <p class="mt-1 text-sm text-slate-400">conflit valide</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                    <section id="fonctionnalites" class="mt-24 grid gap-6 lg:grid-cols-3">
                        <article class="surface-panel border-white/10 bg-white/6 text-white">
                            <p class="section-kicker text-amber-200/90">Viviers</p>
                            <h3 class="mt-3 text-2xl font-bold">Profils benevoles exploitables</h3>
                            <p class="mt-3 text-sm leading-7 text-slate-300">
                                Coordonnees, roles, villes, competences et statut actif sont regroupes dans une seule fiche utilisable en operation.
                            </p>
                        </article>
                        <article class="surface-panel border-white/10 bg-white/6 text-white">
                            <p class="section-kicker text-amber-200/90">Affectations</p>
                            <h3 class="mt-3 text-2xl font-bold">Decisions plus sures</h3>
                            <p class="mt-3 text-sm leading-7 text-slate-300">
                                La plateforme bloque automatiquement les affectations incoherentes avant qu’elles ne deviennent un probleme terrain.
                            </p>
                        </article>
                        <article class="surface-panel border-white/10 bg-white/6 text-white">
                            <p class="section-kicker text-amber-200/90">Pilotage</p>
                            <h3 class="mt-3 text-2xl font-bold">Lecture immediate des besoins</h3>
                            <p class="mt-3 text-sm leading-7 text-slate-300">
                                Les coordinateurs voient en un coup d’oeil les missions ouvertes, les effectifs couverts et les zones de tension.
                            </p>
                        </article>
                    </section>

                    <section id="pilotage" class="mt-24 grid gap-8 lg:grid-cols-[0.9fr,1.1fr] lg:items-center">
                        <div>
                            <p class="section-kicker text-amber-200/90">Pourquoi cela change tout</p>
                            <h2 class="mt-3 text-3xl font-bold text-white lg:text-4xl">Moins de coordination artisanale, plus de decisions lisibles.</h2>
                            <p class="mt-4 max-w-2xl text-base leading-8 text-slate-300">
                                L’objectif n’est pas seulement d’avoir des fiches et des boutons. L’idée est de fournir un cadre net pour arbitrer rapidement, mobiliser les bonnes personnes et garder une execution sereine jusque sur le terrain.
                            </p>
                        </div>

                        <div class="grid gap-4 md:grid-cols-2">
                            <div class="rounded-3xl border border-white/10 bg-white/5 px-5 py-5">
                                <p class="text-sm font-semibold text-white">Avant</p>
                                <p class="mt-2 text-sm leading-7 text-slate-300">Informations eparses, affectations manuelles, manque de visibilite sur les disponibilites et les competences.</p>
                            </div>
                            <div class="rounded-3xl border border-emerald-300/20 bg-emerald-400/10 px-5 py-5">
                                <p class="text-sm font-semibold text-white">Avec Benevoles Pro</p>
                                <p class="mt-2 text-sm leading-7 text-slate-200">Un pilotage centralise, des controles automatiques et une presentation credible pour une vraie organisation.</p>
                            </div>
                            <div class="rounded-3xl border border-white/10 bg-white/5 px-5 py-5 md:col-span-2">
                                <p class="text-sm font-semibold text-white">Ce que la version actuelle sait deja faire</p>
                                <div class="mt-3 flex flex-wrap gap-2">
                                    <span class="pill bg-white/10 text-slate-100 ring-white/10">authentification</span>
                                    <span class="pill bg-white/10 text-slate-100 ring-white/10">gestion des benevoles</span>
                                    <span class="pill bg-white/10 text-slate-100 ring-white/10">missions</span>
                                    <span class="pill bg-white/10 text-slate-100 ring-white/10">disponibilites</span>
                                    <span class="pill bg-white/10 text-slate-100 ring-white/10">competences</span>
                                    <span class="pill bg-white/10 text-slate-100 ring-white/10">controle des conflits</span>
                                </div>
                            </div>
                        </div>
                    </section>

                    <section id="resultat" class="mt-24 rounded-[2rem] border border-white/10 bg-white/6 px-6 py-8 backdrop-blur-sm lg:px-10 lg:py-10">
                        <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
                            <div>
                                <p class="section-kicker text-amber-200/90">Passer a l’action</p>
                                <h2 class="mt-3 text-3xl font-bold text-white">La plateforme est prete a etre prise en main.</h2>
                                <p class="mt-3 max-w-2xl text-sm leading-7 text-slate-300">
                                    Tu peux entrer directement dans l’espace de gestion pour creer des profils, definir des missions et tester les regles d’affectation deja en place.
                                </p>
                            </div>
                            <div class="flex flex-col gap-3 sm:flex-row">
                                @auth
                                    <a href="{{ route('dashboard') }}" class="app-button-primary">Ouvrir l’espace</a>
                                @else
                                    <a href="{{ route('login') }}" class="app-button-primary">Se connecter</a>
                                    @if (Route::has('register'))
                                        <a href="{{ route('register') }}" class="app-button-secondary border-white/15 bg-white/5 text-white hover:bg-white/10">Creer un compte</a>
                                    @endif
                                @endauth
                            </div>
                        </div>
                    </section>
                </main>
            </div>
        </div>
    </body>
</html>
