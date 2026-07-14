<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h2 class="text-xl font-semibold leading-tight text-gray-900">
                    Tableau de bord Encadreur
                </h2>
                <p class="mt-1 text-sm text-gray-500">Suivi pédagogique des stagiaires affectés.</p>
            </div>
            <span class="rounded-full bg-emerald-600 px-3 py-1 text-xs font-semibold uppercase tracking-wide text-white">
                Encadreur
            </span>
        </div>
    </x-slot>

    <div class="bg-slate-50 py-10">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            <div class="grid gap-4 md:grid-cols-4">
                <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <p class="text-sm font-medium text-slate-500">Stagiaires suivis</p>
                    <p class="mt-3 text-3xl font-semibold text-slate-900">{{ $stats['total'] }}</p>
                </div>
                <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <p class="text-sm font-medium text-slate-500">À démarrer</p>
                    <p class="mt-3 text-3xl font-semibold text-cyan-700">{{ $stats['a_demarrer'] }}</p>
                </div>
                <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <p class="text-sm font-medium text-slate-500">En cours</p>
                    <p class="mt-3 text-3xl font-semibold text-blue-700">{{ $stats['en_cours'] }}</p>
                </div>
                <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <p class="text-sm font-medium text-slate-500">Terminés</p>
                    <p class="mt-3 text-3xl font-semibold text-emerald-700">{{ $stats['termines'] }}</p>
                </div>
            </div>

            <div class="grid gap-6 lg:grid-cols-2">
                <section class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <h3 class="text-base font-semibold text-slate-900">Accès rapide</h3>
                    <div class="mt-4 flex flex-wrap gap-3">
                        <a href="{{ route('encadreur.stagiaires.index') }}" class="inline-flex items-center rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">
                            Mes stages
                        </a>
                    </div>
                    <ul class="mt-4 space-y-3 text-sm text-slate-600">
                        <li>Consulter les stages affectés.</li>
                        <li>Démarrer le stage lorsque tout est prêt.</li>
                        <li>Ajouter des observations et clôturer le stage.</li>
                    </ul>
                </section>
                <section class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <h3 class="text-base font-semibold text-slate-900">Derniers stages</h3>
                    <div class="mt-6 space-y-3">
                        @forelse ($affectations as $affectation)
                            <div class="rounded-2xl border border-slate-200 p-4">
                                <p class="text-sm font-semibold text-slate-900">{{ $affectation->demandeStage?->user?->name }}</p>
                                <p class="mt-1 text-sm text-slate-600">{{ $affectation->demandeStage?->reference }} - {{ $affectation->service?->nom }}</p>
                                <p class="mt-1 text-xs text-slate-500">
                                    Démarrage: {{ $affectation->started_at?->format('d/m/Y H:i') ?? 'Non démarré' }}
                                </p>
                                <span class="mt-3 inline-flex rounded-full px-3 py-1 text-xs font-semibold uppercase tracking-wide ring-1 {{ $affectation->statusBadgeClass() }}">
                                    {{ $affectation->statusLabel() }}
                                </span>
                            </div>
                        @empty
                            <p class="text-sm text-slate-500">Aucun stage affecté pour le moment.</p>
                        @endforelse
                    </div>
                </section>
            </div>
        </div>
    </div>
</x-app-layout>
