<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
                <div>
                    <h2 class="text-xl font-semibold leading-tight text-gray-900">
                        Détail de la demande {{ $selectedDemande->reference }}
                    </h2>
                    <p class="mt-1 text-sm text-gray-500">
                        Vérifie le dossier avant de procéder à l’affectation du département.
                    </p>
                </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('drh.affectations.index') }}" class="text-sm font-semibold text-slate-600 hover:text-slate-900">
                    Retour à la liste
                </a>
                <a href="{{ route('drh.affectations.create', ['demande_stage_id' => $selectedDemande->id]) }}" class="inline-flex items-center rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">
                    Affecter ce dossier
                </a>
            </div>
        </div>
    </x-slot>

    <div class="bg-slate-50 py-10">
        <div class="mx-auto max-w-6xl space-y-6 px-4 sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                    {{ session('status') }}
                </div>
            @endif

            <div class="grid gap-4 md:grid-cols-3">
                <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <p class="text-sm font-medium text-slate-500">Référence</p>
                    <p class="mt-3 text-lg font-semibold text-slate-900">{{ $selectedDemande->reference }}</p>
                </div>
                <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <p class="text-sm font-medium text-slate-500">Statut</p>
                    <span class="mt-3 inline-flex rounded-full px-3 py-1 text-xs font-semibold uppercase tracking-wide ring-1 {{ $selectedDemande->statusBadgeClass() }}">
                        {{ $selectedDemande->statusLabel() }}
                    </span>
                </div>
                <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <p class="text-sm font-medium text-slate-500">Dernière mise à jour</p>
                    <p class="mt-3 text-lg font-semibold text-slate-900">{{ $selectedDemande->updated_at->format('d/m/Y H:i') }}</p>
                </div>
            </div>

            <div class="grid gap-6 lg:grid-cols-[1.05fr,0.95fr]">
                <section class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <h3 class="text-base font-semibold text-slate-900">Informations de la demande</h3>

                    <div class="mt-6 grid gap-4 md:grid-cols-2">
                        <div>
                            <p class="text-sm font-medium text-slate-500">Stagiaire</p>
                            <p class="mt-1 text-sm text-slate-900">{{ $selectedDemande->user?->name }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-slate-500">Email</p>
                            <p class="mt-1 text-sm text-slate-900">{{ $selectedDemande->user?->email }}</p>
                        </div>
                        <div class="md:col-span-2">
                            <p class="text-sm font-medium text-slate-500">Objet</p>
                            <p class="mt-1 text-sm text-slate-900">{{ $selectedDemande->objet }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-slate-500">Date de début</p>
                            <p class="mt-1 text-sm text-slate-900">{{ $selectedDemande->date_debut->format('d/m/Y') }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-slate-500">Date de fin</p>
                            <p class="mt-1 text-sm text-slate-900">{{ $selectedDemande->date_fin->format('d/m/Y') }}</p>
                        </div>
                        @if ($selectedDemande->documents->isNotEmpty())
                            <div class="md:col-span-2">
                                <p class="text-sm font-medium text-slate-500">Documents joints</p>
                                <ul class="mt-2 space-y-2 text-sm text-slate-700">
                                    @foreach ($selectedDemande->documents as $document)
                                        <li class="rounded-xl border border-slate-200 px-4 py-3">
                                            {{ $document->nom_original }} ({{ strtoupper($document->extension) }})
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </div>
                </section>

                <aside class="space-y-6">
                    <section class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                        <h3 class="text-base font-semibold text-slate-900">Action suivante</h3>
                        <p class="mt-2 text-sm text-slate-500">
                            Si le dossier est complet, tu peux passer à l’affectation du département et de l’encadreur.
                        </p>

                        <div class="mt-6">
                            <a href="{{ route('drh.affectations.create', ['demande_stage_id' => $selectedDemande->id]) }}" class="inline-flex w-full items-center justify-center rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">
                                Ouvrir le formulaire d'affectation
                            </a>
                        </div>
                    </section>
                </aside>
            </div>
        </div>
    </div>
</x-app-layout>
