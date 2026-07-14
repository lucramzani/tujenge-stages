<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h2 class="text-xl font-semibold leading-tight text-gray-900">
                    Demande {{ $demandeStage->reference }}
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Detail de la demande de stage.
                </p>
            </div>
            <a href="{{ route('stagiaire.demandes.index') }}" class="text-sm font-semibold text-slate-600 hover:text-slate-900">
                Retour a la liste
            </a>
        </div>
    </x-slot>

    <div class="bg-slate-50 py-10">
        <div class="mx-auto max-w-6xl space-y-6 px-4 sm:px-6 lg:px-8">
            <div class="grid gap-4 md:grid-cols-3">
                <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <p class="text-sm font-medium text-slate-500">Reference</p>
                    <p class="mt-3 text-lg font-semibold text-slate-900">{{ $demandeStage->reference }}</p>
                </div>
                <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <p class="text-sm font-medium text-slate-500">Statut</p>
                    <span class="mt-3 inline-flex rounded-full px-3 py-1 text-xs font-semibold uppercase tracking-wide ring-1 {{ $demandeStage->statusBadgeClass() }}">
                        {{ $demandeStage->statusLabel() }}
                    </span>
                </div>
                <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <p class="text-sm font-medium text-slate-500">Date creation</p>
                    <p class="mt-3 text-lg font-semibold text-slate-900">{{ $demandeStage->created_at->format('d/m/Y H:i') }}</p>
                </div>
            </div>

            <div class="grid gap-6 lg:grid-cols-2">
                <section class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <h3 class="text-base font-semibold text-slate-900">Informations du stage</h3>
                    <dl class="mt-4 space-y-4 text-sm">
                        <div>
                            <dt class="font-medium text-slate-500">Objet</dt>
                            <dd class="mt-1 text-slate-900">{{ $demandeStage->objet }}</dd>
                        </div>
                            <div class="grid gap-4 sm:grid-cols-2">
                                <div>
                                    <dt class="font-medium text-slate-500">Date debut</dt>
                                    <dd class="mt-1 text-slate-900">{{ $demandeStage->date_debut->format('d/m/Y') }}</dd>
                                </div>
                                <div>
                                    <dt class="font-medium text-slate-500">Date fin</dt>
                                    <dd class="mt-1 text-slate-900">{{ $demandeStage->date_fin->format('d/m/Y') }}</dd>
                                </div>
                            </div>
                            @if ($demandeStage->date_debut_stage)
                                <div>
                                    <dt class="font-medium text-slate-500">Date debut validée</dt>
                                    <dd class="mt-1 text-slate-900">{{ $demandeStage->date_debut_stage->format('d/m/Y') }}</dd>
                                </div>
                            @endif
                            @if ($demandeStage->motif)
                                <div>
                                    <dt class="font-medium text-slate-500">Motif</dt>
                                    <dd class="mt-1 text-slate-900">{{ $demandeStage->motif }}</dd>
                                </div>
                        @endif
                    </dl>
                </section>

                <section class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <h3 class="text-base font-semibold text-slate-900">Documents</h3>
                    <div class="mt-4 space-y-3">
                        @forelse ($demandeStage->documents as $document)
                            <div class="flex items-center justify-between gap-4 rounded-xl border border-slate-200 px-4 py-3">
                                <div>
                                    <p class="text-sm font-semibold text-slate-900">{{ str_replace('_', ' ', ucfirst($document->type_document)) }}</p>
                                    <p class="text-xs text-slate-500">{{ $document->nom_original }} - {{ number_format($document->taille / 1024, 0) }} KB</p>
                                </div>
                                <a href="{{ route('documents.download', $document) }}"
                                   target="_blank"
                                   class="text-sm font-semibold text-slate-900 hover:text-slate-700">
                                    Ouvrir
                                </a>
                            </div>
                        @empty
                            <p class="text-sm text-slate-500">Aucun document associe a cette demande.</p>
                        @endforelse
                    </div>
                </section>
            </div>
        </div>
    </div>
</x-app-layout>
