<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'Tujenge Stages') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-[#f7f6f2] text-slate-900 antialiased">
        <div class="relative isolate overflow-hidden">
            <div class="absolute inset-0 -z-10 bg-[radial-gradient(circle_at_top_left,_rgba(22,163,74,0.10),_transparent_30%),radial-gradient(circle_at_80%_15%,_rgba(15,23,42,0.05),_transparent_28%),linear-gradient(180deg,_#ffffff_0%,_#f7f6f2_55%,_#eef5ee_100%)]"></div>

            <header class="mx-auto flex max-w-7xl items-center justify-between px-4 py-6 sm:px-6 lg:px-8">
                <a href="{{ route('home') }}" class="flex items-center gap-4">
                    <x-application-logo class="h-12 w-auto" />
                </a>

                <div class="flex items-center gap-3">
                    @auth
                        <a href="{{ route('dashboard') }}" class="rounded-full border border-emerald-900/10 bg-white px-4 py-2 text-sm font-semibold text-emerald-950 shadow-sm transition hover:border-emerald-900/20 hover:bg-emerald-50">
                            Mon espace
                        </a>
                    @endauth
                </div>
            </header>

            <main class="mx-auto max-w-7xl px-4 pb-16 pt-8 sm:px-6 lg:px-8 lg:pt-14">
                <section class="grid items-center gap-10 lg:grid-cols-[1.05fr,0.95fr]">
                    <div class="max-w-2xl">
                        <span class="inline-flex rounded-full border border-emerald-700/15 bg-emerald-700/10 px-4 py-1 text-xs font-semibold uppercase tracking-[0.32em] text-emerald-800">
                            Portail stage
                        </span>

                        <h1 class="mt-6 text-4xl font-black tracking-tight text-slate-950 sm:text-5xl lg:text-7xl">
                            Une demande de stage, simple et claire
                        </h1>

                        <p class="mt-6 max-w-xl text-lg leading-8 text-slate-600 sm:text-xl">
                            Le stagiaire crée son compte une seule fois, complète son dossier et suit une seule demande active à la fois.
                            Le DRH centralise la suite du traitement.
                        </p>

                        <div class="mt-8 flex flex-wrap gap-3">
                            @auth
                                <a href="{{ route('dashboard') }}" class="rounded-full bg-emerald-700 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-600">
                                    Ouvrir mon espace
                                </a>
                            @else
                                <a href="{{ route('register') }}" class="rounded-full bg-emerald-700 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-600">
                                    Commencer
                                </a>
                                <a href="{{ route('login') }}" class="rounded-full border border-slate-300 bg-white px-6 py-3 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-slate-400 hover:bg-slate-50">
                                    Se connecter
                                </a>
                            @endauth
                        </div>

                        <div class="mt-10 grid gap-3 sm:grid-cols-3">
                            <div class="rounded-2xl border border-slate-200 bg-white/90 p-5 shadow-sm">
                                <p class="text-sm font-semibold text-slate-950">Compte unique</p>
                                <p class="mt-2 text-sm leading-6 text-slate-600">Inscription et accès depuis un espace personnel.</p>
                            </div>
                            <div class="rounded-2xl border border-slate-200 bg-white/90 p-5 shadow-sm">
                                <p class="text-sm font-semibold text-slate-950">Une demande active</p>
                                <p class="mt-2 text-sm leading-6 text-slate-600">Pas de seconde demande avant la clôture réelle.</p>
                            </div>
                            <div class="rounded-2xl border border-slate-200 bg-white/90 p-5 shadow-sm">
                                <p class="text-sm font-semibold text-slate-950">Date à venir</p>
                                <p class="mt-2 text-sm leading-6 text-slate-600">La date de début doit être aujourd’hui ou plus tard.</p>
                            </div>
                        </div>
                    </div>

                    <div class="relative">
                        <div class="absolute -left-8 top-8 h-40 w-40 rounded-full bg-emerald-300/30 blur-3xl"></div>
                        <div class="absolute -right-8 bottom-8 h-40 w-40 rounded-full bg-stone-300/40 blur-3xl"></div>

                        <div class="relative overflow-hidden rounded-[2rem] border border-white/80 bg-white shadow-[0_24px_80px_-40px_rgba(15,23,42,0.35)]">
                            <div class="border-b border-slate-100 bg-[#f7faf7] px-6 py-5">
                                <div class="flex items-center justify-between gap-4">
                                    <div>
                                        <p class="text-xs font-semibold uppercase tracking-[0.28em] text-emerald-700">Contexte du portail</p>
                                        <p class="mt-2 text-xl font-bold text-slate-950">IMF Tujenge</p>
                                    </div>
                                    <span class="rounded-full bg-emerald-700 px-3 py-1 text-xs font-semibold text-white">
                                        DRH
                                    </span>
                                </div>
                            </div>

                            <div class="grid gap-0 md:grid-cols-[1.1fr,0.9fr]">
                                <div class="relative min-h-[320px] bg-[linear-gradient(145deg,_rgba(22,163,74,0.10),_rgba(255,255,255,0.92)),radial-gradient(circle_at_top_right,_rgba(15,23,42,0.08),_transparent_35%)] p-6">
                                    <div class="flex h-full items-center justify-center">
                                        <div class="w-full max-w-sm rounded-[1.75rem] border border-white/70 bg-white/90 p-6 shadow-lg">
                                            <img src="{{ asset('branding/tujenge-pamoja-logo.svg') }}" alt="Logo Tujenge" class="mx-auto h-36 w-auto object-contain">

                                            <div class="mt-6 space-y-3">
                                                <div class="rounded-2xl bg-slate-50 px-4 py-3">
                                                    <p class="text-sm font-semibold text-slate-950">Dossier stagiaire</p>
                                                    <p class="mt-1 text-sm text-slate-600">Compte, profil et demande unique.</p>
                                                </div>
                                                <div class="rounded-2xl bg-emerald-50 px-4 py-3">
                                                    <p class="text-sm font-semibold text-emerald-950">Traitement centralisé</p>
                                                    <p class="mt-1 text-sm text-emerald-900/80">Le DRH prend la suite du suivi.</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="border-t border-slate-100 bg-white p-6 md:border-l md:border-t-0">
                                    <div class="space-y-4">
                                        <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                                            <p class="text-sm font-semibold text-slate-950">Règles utiles</p>
                                            <ul class="mt-3 space-y-2 text-sm leading-6 text-slate-600">
                                                <li>• Une seule demande active par stagiaire.</li>
                                                <li>• La demande suivante arrive après clôture.</li>
                                                <li>• La date de début ne peut pas être passée.</li>
                                            </ul>
                                        </div>

                                        <div class="rounded-2xl border border-emerald-200 bg-emerald-50 p-4">
                                            <p class="text-sm font-semibold text-emerald-950">Traitement DRH</p>
                                            <p class="mt-2 text-sm leading-6 text-emerald-900/80">
                                                Le dossier reste simple côté stagiaire et le suivi administratif est centralisé.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </main>
        </div>
    </body>
</html>
