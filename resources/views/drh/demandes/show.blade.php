<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h2 class="text-xl font-semibold leading-tight text-gray-900">
                    Demande {{ $demandeStage->reference }}
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Consultation detaillee et traitement DRH.
                </p>
            </div>
            <a href="{{ route('drh.demandes.index') }}" class="text-sm font-semibold text-slate-600 hover:text-slate-900">
                Retour a la liste
            </a>
        </div>
    </x-slot>

    <div class="bg-slate-50 py-10">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                    {{ session('status') }}
                </div>
            @endif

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
                    <p class="text-sm font-medium text-slate-500">Derniere mise a jour</p>
                    <p class="mt-3 text-lg font-semibold text-slate-900">{{ $demandeStage->updated_at->format('d/m/Y H:i') }}</p>
                </div>
            </div>

            <div class="grid gap-6 lg:grid-cols-[1.1fr,0.9fr]">
                <section class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <h3 class="text-base font-semibold text-slate-900">Informations du stagiaire</h3>
                    <div class="mt-6 grid gap-4 md:grid-cols-2">
                        <div>
                            <p class="text-sm font-medium text-slate-500">Nom</p>
                            <p class="mt-1 text-sm text-slate-900">{{ $demandeStage->user->name }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-slate-500">Email</p>
                            <p class="mt-1 text-sm text-slate-900">{{ $demandeStage->user->email }}</p>
                        </div>
                        <div class="md:col-span-2">
                            <p class="text-sm font-medium text-slate-500">Profil</p>
                            <p class="mt-1 text-sm text-slate-900">
                                {{ $demandeStage->user->stagiaire?->universite ?? 'Profil incomplet' }}
                            </p>
                        </div>
                    </div>

                    <div class="mt-8 border-t border-slate-200 pt-6">
                        <h3 class="text-base font-semibold text-slate-900">Informations de la demande</h3>
                        <dl class="mt-4 grid gap-4 md:grid-cols-2">
                            <div class="md:col-span-2">
                                <dt class="text-sm font-medium text-slate-500">Objet</dt>
                                <dd class="mt-1 text-sm text-slate-900">{{ $demandeStage->objet }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-slate-500">Date debut</dt>
                                <dd class="mt-1 text-sm text-slate-900">{{ $demandeStage->date_debut->format('d/m/Y') }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-slate-500">Date fin</dt>
                                <dd class="mt-1 text-sm text-slate-900">{{ $demandeStage->date_fin->format('d/m/Y') }}</dd>
                            </div>
                            @if ($demandeStage->date_debut_stage)
                                <div>
                                    <dt class="text-sm font-medium text-slate-500">Date debut validée</dt>
                                    <dd class="mt-1 text-sm text-slate-900">{{ $demandeStage->date_debut_stage->format('d/m/Y') }}</dd>
                                </div>
                            @endif
                            @if ($demandeStage->motif)
                                <div class="md:col-span-2">
                                    <dt class="text-sm font-medium text-slate-500">Motif</dt>
                                    <dd class="mt-1 text-sm text-slate-900">{{ $demandeStage->motif }}</dd>
                                </div>
                            @endif
                        </dl>
                    </div>
                </section>

                <section class="space-y-6">
                    <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                        <h3 class="text-base font-semibold text-slate-900">Actions DRH</h3>
                        <p class="mt-1 text-sm text-slate-500">Le DRH peut valider, mettre en attente, refuser ou annuler la demande. Toute action est historisée.</p>

                        <div class="mt-6 grid gap-3">
                            @if (in_array($demandeStage->statut, ['SOUMISE', 'EN_ATTENTE_DRH'], true))
                                <form method="POST" action="{{ route('drh.demandes.valider', $demandeStage) }}" class="space-y-3">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="w-full rounded-md bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-500" onclick="return confirm('Valider cette demande ?');">
                                        Valider la demande
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('drh.demandes.attente', $demandeStage) }}" class="space-y-3">
                                    @csrf
                                    @method('PATCH')
                                    <div>
                                        <label for="motif_attente" class="block text-sm font-medium text-slate-700">Motif de mise en attente</label>
                                        <textarea id="motif_attente" name="motif" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-slate-900 focus:ring-slate-900" placeholder="Expliquez pourquoi la demande est mise en attente.">{{ old('motif') }}</textarea>
                                        @error('motif')
                                            <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <button type="submit" class="w-full rounded-md bg-violet-600 px-4 py-2 text-sm font-semibold text-white hover:bg-violet-500" onclick="return confirm('Mettre cette demande en attente ?');">
                                        Mettre en attente
                                    </button>
                                </form>

                                <form method="POST" action="{{ route('drh.demandes.refuser', $demandeStage) }}" class="space-y-3">
                                    @csrf
                                    @method('PATCH')
                                    <div>
                                        <label for="motif_refus" class="block text-sm font-medium text-slate-700">Motif de refus</label>
                                        <textarea id="motif_refus" name="motif" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-slate-900 focus:ring-slate-900" placeholder="Expliquez pourquoi la demande est refusée.">{{ old('motif') }}</textarea>
                                        @error('motif')
                                            <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <button type="submit" class="w-full rounded-md bg-rose-600 px-4 py-2 text-sm font-semibold text-white hover:bg-rose-500" onclick="return confirm('Refuser définitivement cette demande ?');">
                                        Refuser la demande
                                    </button>
                                </form>

                                <form method="POST" action="{{ route('drh.demandes.annuler', $demandeStage) }}" class="space-y-3">
                                    @csrf
                                    @method('PATCH')
                                    <div>
                                        <label for="motif_annulation" class="block text-sm font-medium text-slate-700">Motif d'annulation</label>
                                        <textarea id="motif_annulation" name="motif" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-slate-900 focus:ring-slate-900" placeholder="Indiquez pourquoi la demande est annulée.">{{ old('motif') }}</textarea>
                                        @error('motif')
                                            <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <button type="submit" class="w-full rounded-md bg-rose-600 px-4 py-2 text-sm font-semibold text-white hover:bg-rose-500" onclick="return confirm('Annuler définitivement cette demande ?');">
                                        Annuler la demande
                                    </button>
                                </form>
                            @else
                                <div class="rounded-xl border border-slate-200 bg-slate-50 p-4 text-sm text-slate-600">
                                    Cette demande n'est plus traitable par le DRH.
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                        <h3 class="text-base font-semibold text-slate-900">Documents joints</h3>
                        <div class="mt-4 space-y-3">
                            @forelse ($demandeStage->documents as $document)
                                <div class="flex items-center justify-between gap-4 rounded-xl border border-slate-200 px-4 py-3">
                                    <div>
                                        <p class="text-sm font-semibold text-slate-900">{{ str_replace('_', ' ', ucfirst($document->type_document)) }}</p>
                                        <p class="text-xs text-slate-500">{{ $document->nom_original }}</p>
                                    </div>
                                    <a href="{{ route('documents.download', $document) }}" target="_blank" class="text-sm font-semibold text-slate-900 hover:text-slate-700">
                                        Ouvrir
                                    </a>
                                </div>
                            @empty
                                <p class="text-sm text-slate-500">Aucun document joint.</p>
                            @endforelse
                        </div>
                    </div>
                </section>
            </div>

            <section class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                <h3 class="text-base font-semibold text-slate-900">Historique des decisions</h3>
                <div class="mt-6 space-y-4">
                        @forelse ($demandeStage->historiques->sortByDesc('created_at') as $historique)
                            @php
                                $timelineClass = match (strtoupper($historique->statut_apres)) {
                                'EN_ATTENTE_DRH' => 'border-violet-300 bg-violet-50',
                                'ANNULEE_DRH' => 'border-slate-300 bg-slate-50',
                                'ACCEPTEE' => 'border-emerald-300 bg-emerald-50',
                                'REFUSEE' => 'border-rose-300 bg-rose-50',
                                default => 'border-slate-200 bg-slate-50',
                            };
                        @endphp
                        <div class="rounded-2xl border p-4 {{ $timelineClass }}">
                            <div class="flex flex-col gap-2 md:flex-row md:items-center md:justify-between">
                                <div>
                                    <p class="text-sm font-semibold text-slate-900">
                                        {{ strtoupper($historique->statut_avant) }} -> {{ strtoupper($historique->statut_apres) }}
                                    </p>
                                    <p class="text-xs text-slate-500">
                                        Par {{ $historique->user?->name }} le {{ $historique->created_at->format('d/m/Y H:i') }}
                                    </p>
                                </div>
                                <span class="inline-flex rounded-full bg-white px-3 py-1 text-xs font-semibold uppercase tracking-wide text-slate-700 ring-1 ring-slate-200">
                                    {{ $historique->created_at->diffForHumans() }}
                                </span>
                            </div>
                            @if ($historique->motif)
                                <p class="mt-3 text-sm text-slate-700">{{ $historique->motif }}</p>
                            @endif
                        </div>
                    @empty
                        <p class="text-sm text-slate-500">Aucune decision enregistree pour le moment.</p>
                    @endforelse
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
