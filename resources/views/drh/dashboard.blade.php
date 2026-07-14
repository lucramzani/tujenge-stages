<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h2 class="text-xl font-semibold leading-tight text-gray-900">
                    Tableau de bord DRH
                </h2>
                <p class="mt-1 text-sm text-gray-500">Pilotage des demandes et des affectations.</p>
            </div>
            <span class="rounded-full bg-indigo-600 px-3 py-1 text-xs font-semibold uppercase tracking-wide text-white">
                DRH
            </span>
        </div>
    </x-slot>

    <div class="bg-slate-50 py-10">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            <div class="grid gap-4 md:grid-cols-6">
                <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <p class="text-sm font-medium text-slate-500">Total demandes</p>
                    <p class="mt-3 text-3xl font-semibold text-slate-900">{{ $stats['total'] }}</p>
                </div>
                <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <p class="text-sm font-medium text-slate-500">Soumises</p>
                    <p class="mt-3 text-3xl font-semibold text-blue-700">{{ $stats['soumise'] }}</p>
                </div>
                <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <p class="text-sm font-medium text-slate-500">À traiter</p>
                    <p class="mt-3 text-3xl font-semibold text-amber-700">{{ $stats['a_traiter'] }}</p>
                </div>
                <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <p class="text-sm font-medium text-slate-500">En attente DRH</p>
                    <p class="mt-3 text-3xl font-semibold text-violet-700">{{ $stats['en_attente_drh'] }}</p>
                </div>
                <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <p class="text-sm font-medium text-slate-500">Annulées DRH</p>
                    <p class="mt-3 text-3xl font-semibold text-slate-700">{{ $stats['annulee_drh'] }}</p>
                </div>
                <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <p class="text-sm font-medium text-slate-500">Traitees</p>
                    <p class="mt-3 text-3xl font-semibold text-emerald-700">{{ $stats['acceptee'] + $stats['refusee'] }}</p>
                </div>
                <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <p class="text-sm font-medium text-slate-500">A affecter</p>
                    <p class="mt-3 text-3xl font-semibold text-violet-700">{{ $stats['a_affecter'] }}</p>
                </div>
                <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <p class="text-sm font-medium text-slate-500">Affectees</p>
                    <p class="mt-3 text-3xl font-semibold text-slate-900">{{ $stats['affectees'] }}</p>
                </div>
            </div>

            <div class="grid gap-6 lg:grid-cols-[1.1fr,0.9fr]">
                <section class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <h3 class="text-base font-semibold text-slate-900">Dernieres demandes</h3>
                            <p class="mt-1 text-sm text-slate-500">Acces rapide aux dossiers recents.</p>
                        </div>
                        <a href="{{ route('drh.demandes.index') }}" class="text-sm font-semibold text-slate-900 hover:text-slate-700">
                            Voir tout
                        </a>
                    </div>

                    <div class="mt-6 space-y-3">
                        @forelse ($recentes as $demande)
                            <a href="{{ route('drh.demandes.show', $demande) }}" class="block rounded-2xl border border-slate-200 p-4 hover:bg-slate-50">
                                <div class="flex flex-col gap-2 md:flex-row md:items-center md:justify-between">
                                    <div>
                                        <p class="text-sm font-semibold text-slate-900">{{ $demande->reference }}</p>
                                        <p class="text-sm text-slate-600">{{ $demande->user?->name }} - {{ $demande->objet }}</p>
                                    </div>
                                    <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold uppercase tracking-wide ring-1 {{ $demande->statusBadgeClass() }}">
                                        {{ $demande->statusLabel() }}
                                    </span>
                                </div>
                            </a>
                        @empty
                            <p class="text-sm text-slate-500">Aucune demande pour le moment.</p>
                        @endforelse
                    </div>
                </section>

                <section class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <h3 class="text-base font-semibold text-slate-900">Rappel de traitement</h3>
                    <ul class="mt-4 space-y-3 text-sm text-slate-600">
                        <li>Verifier le dossier stagiaire avant toute decision.</li>
                        <li>Enregistrer chaque decision dans l'historique.</li>
                        <li>Ajouter un motif pour les statuts EN_ATTENTE_DRH, REFUSEE et ANNULEE_DRH.</li>
                        <li>Utiliser Affectations pour attribuer un encadreur et un service.</li>
                    </ul>
                    <div class="mt-6 flex flex-wrap gap-3">
                        <a href="{{ route('drh.reports.index') }}" class="inline-flex items-center rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">
                            Rapports
                        </a>
                        <a href="{{ route('drh.attestations.index') }}" class="inline-flex items-center rounded-md bg-white px-4 py-2 text-sm font-semibold text-slate-900 ring-1 ring-slate-200 hover:bg-slate-50">
                            Attestations
                        </a>
                    </div>
                </section>
            </div>

            <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <h3 class="text-base font-semibold text-slate-900">Affectations recentes</h3>
                        <p class="mt-1 text-sm text-slate-500">Suivi des derniers dossiers affectes.</p>
                    </div>
                    <a href="{{ route('drh.affectations.index') }}" class="text-sm font-semibold text-slate-900 hover:text-slate-700">
                        Gerer les affectations
                    </a>
                </div>

                <div class="mt-6 space-y-3">
                    @forelse ($affectationsRecentes as $affectation)
                        <div class="rounded-2xl border border-slate-200 p-4">
                            <div class="flex flex-col gap-2 md:flex-row md:items-center md:justify-between">
                                <div>
                                    <p class="text-sm font-semibold text-slate-900">{{ $affectation->demandeStage?->reference }}</p>
                                    <p class="text-sm text-slate-600">
                                        {{ $affectation->service?->nom }} - {{ $affectation->encadreur?->user?->name }}
                                    </p>
                                </div>
                                <span class="text-xs text-slate-500">{{ $affectation->created_at->format('d/m/Y H:i') }}</span>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-slate-500">Aucune affectation enregistree pour le moment.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
