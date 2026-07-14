<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h2 class="text-xl font-semibold leading-tight text-gray-900">
                    Tableau de bord Chef de Département
                </h2>
                <p class="mt-1 text-sm text-gray-500">Affectation et suivi des stages du département.</p>
            </div>
            <span class="rounded-full bg-indigo-600 px-3 py-1 text-xs font-semibold uppercase tracking-wide text-white">
                Chef de Département
            </span>
        </div>
    </x-slot>

    <div class="bg-slate-50 py-10">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            <div class="grid gap-4 md:grid-cols-4">
                <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <p class="text-sm font-medium text-slate-500">À encadrer</p>
                    <p class="mt-3 text-3xl font-semibold text-cyan-700">{{ $stats['stages_a_affecter'] }}</p>
                </div>
                <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <p class="text-sm font-medium text-slate-500">À démarrer</p>
                    <p class="mt-3 text-3xl font-semibold text-blue-700">{{ $stats['stages_a_demarrer'] }}</p>
                </div>
                <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <p class="text-sm font-medium text-slate-500">En cours</p>
                    <p class="mt-3 text-3xl font-semibold text-emerald-700">{{ $stats['stages_en_cours'] }}</p>
                </div>
                <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <p class="text-sm font-medium text-slate-500">Terminés</p>
                    <p class="mt-3 text-3xl font-semibold text-slate-900">{{ $stats['stages_termines'] }}</p>
                </div>
            </div>

            <div class="mt-4 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                <p class="text-sm font-medium text-slate-500">Encadreurs disponibles</p>
                <p class="mt-3 text-3xl font-semibold text-slate-900">{{ $stats['encadreurs'] }}</p>
            </div>

            <div class="grid gap-6 lg:grid-cols-[1.1fr,0.9fr]">
                <section class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <h3 class="text-base font-semibold text-slate-900">Stages à encadrer</h3>
                            <p class="mt-1 text-sm text-slate-500">Derniers dossiers en attente d’affectation d’un encadreur.</p>
                        </div>
                        <a href="{{ route('chef-departement.stages.index') }}" class="text-sm font-semibold text-slate-900 hover:text-slate-700">
                            Voir les stages à encadrer
                        </a>
                    </div>

                    <div class="mt-6 space-y-3">
                        @forelse ($stages as $stage)
                            <a href="{{ route('chef-departement.stages.show', $stage) }}" class="block rounded-2xl border border-slate-200 p-4 hover:bg-slate-50">
                                <div class="flex flex-col gap-2 md:flex-row md:items-center md:justify-between">
                                    <div>
                                        <p class="text-sm font-semibold text-slate-900">{{ $stage->demandeStage?->reference }}</p>
                                        <p class="text-sm text-slate-600">
                                            {{ $stage->demandeStage?->user?->name }} - {{ $stage->service?->nom }}
                                        </p>
                                    </div>
                                    <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold uppercase tracking-wide ring-1 {{ $stage->statusBadgeClass() }}">
                                        {{ $stage->statusLabel() }}
                                    </span>
                                </div>
                            </a>
                        @empty
                            <p class="text-sm text-slate-500">Aucun stage récent à afficher.</p>
                        @endforelse
                    </div>
                </section>

                <section class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <h3 class="text-base font-semibold text-slate-900">Accès rapides</h3>
                    <div class="mt-4 flex flex-wrap gap-3">
                        <a href="{{ route('chef-departement.stages.index') }}" class="inline-flex items-center rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">
                            Gérer les encadreurs
                        </a>
                    </div>
                    <ul class="mt-4 space-y-3 text-sm text-slate-600">
                        <li>Attribuer un encadreur disponible à chaque stage.</li>
                        <li>Vérifier les stages en attente de démarrage.</li>
                        <li>Suivre les dossiers déjà ouverts dans le département.</li>
                    </ul>
                </section>
            </div>
        </div>
    </div>
</x-app-layout>
