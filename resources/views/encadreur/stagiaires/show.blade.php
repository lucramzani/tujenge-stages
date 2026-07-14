<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h2 class="text-xl font-semibold leading-tight text-gray-900">
                    {{ $affectation->demandeStage?->user?->name }}
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Fiche de suivi du stage et journal des observations.
                </p>
            </div>
            <a href="{{ route('encadreur.stagiaires.index') }}" class="text-sm font-semibold text-slate-600 hover:text-slate-900">
                Retour
            </a>
        </div>
    </x-slot>

    <div class="bg-slate-50 py-10">
        <div class="mx-auto max-w-6xl space-y-6 px-4 sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                    {{ session('status') }}
                </div>
            @endif

            <div class="grid gap-4 md:grid-cols-4">
                <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <p class="text-sm font-medium text-slate-500">Référence</p>
                    <p class="mt-3 text-lg font-semibold text-slate-900">{{ $affectation->demandeStage?->reference }}</p>
                </div>
                <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <p class="text-sm font-medium text-slate-500">Service</p>
                    <p class="mt-3 text-lg font-semibold text-slate-900">{{ $affectation->service?->nom }}</p>
                </div>
                <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <p class="text-sm font-medium text-slate-500">Statut</p>
                    <span class="mt-3 inline-flex rounded-full px-3 py-1 text-xs font-semibold uppercase tracking-wide ring-1 {{ $affectation->statusBadgeClass() }}">
                        {{ $affectation->statusLabel() }}
                    </span>
                </div>
                <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <p class="text-sm font-medium text-slate-500">Démarré le</p>
                    <p class="mt-3 text-lg font-semibold text-slate-900">
                        {{ $affectation->started_at?->format('d/m/Y H:i') ?? 'Non démarré' }}
                    </p>
                </div>
            </div>

            <div class="grid gap-6 lg:grid-cols-[1fr,0.95fr]">
                <section class="space-y-6">
                    <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                        <h3 class="text-base font-semibold text-slate-900">Informations du stagiaire</h3>
                        <div class="mt-4 grid gap-4 md:grid-cols-2 text-sm text-slate-700">
                            <div><span class="font-medium text-slate-500">Nom:</span> {{ $affectation->demandeStage?->user?->name }}</div>
                            <div><span class="font-medium text-slate-500">Email:</span> {{ $affectation->demandeStage?->user?->email }}</div>
                            <div><span class="font-medium text-slate-500">Université:</span> {{ $affectation->demandeStage?->user?->stagiaire?->universite }}</div>
                            <div><span class="font-medium text-slate-500">Filière:</span> {{ $affectation->demandeStage?->user?->stagiaire?->filiere }}</div>
                            <div><span class="font-medium text-slate-500">Département:</span> {{ $affectation->service?->nom }}</div>
                            <div><span class="font-medium text-slate-500">Encadreur:</span> {{ $affectation->encadreur?->user?->name ?? 'Non désigné' }}</div>
                        </div>
                    </div>

                    <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                        <h3 class="text-base font-semibold text-slate-900">Détails du stage</h3>
                        <div class="mt-4 grid gap-4 md:grid-cols-2 text-sm text-slate-700">
                            <div><span class="font-medium text-slate-500">Objet:</span> {{ $affectation->demandeStage?->objet }}</div>
                            <div><span class="font-medium text-slate-500">Date de début souhaitée:</span> {{ $affectation->demandeStage?->date_debut?->format('d/m/Y') }}</div>
                            <div><span class="font-medium text-slate-500">Date de fin souhaitée:</span> {{ $affectation->demandeStage?->date_fin?->format('d/m/Y') }}</div>
                            <div><span class="font-medium text-slate-500">Date de clôture:</span> {{ $affectation->termine_at?->format('d/m/Y H:i') ?? 'Non renseignée' }}</div>
                        </div>

                        @if ($affectation->motif_fin)
                            <div class="mt-4 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700">
                                <span class="font-medium text-slate-500">Motif de clôture :</span> {{ $affectation->motif_fin }}
                            </div>
                        @endif
                    </div>

                    <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                        <h3 class="text-base font-semibold text-slate-900">Journal des observations</h3>

                        <div class="mt-4 space-y-4">
                            @forelse ($affectation->observations->sortByDesc('created_at') as $observation)
                                <div class="rounded-2xl border border-slate-200 p-4">
                                    <div class="flex items-center justify-between gap-4">
                                        <div>
                                            <p class="text-sm font-semibold text-slate-900">{{ $observation->user?->name }}</p>
                                            <p class="text-xs text-slate-500">{{ $observation->created_at->format('d/m/Y H:i') }}</p>
                                        </div>
                                        @if ((string) ($observation->source ?? 'encadreur') === 'stagiaire')
                                            <span class="rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold uppercase tracking-wide text-amber-700 ring-1 ring-amber-200">
                                                {{ $observation->is_approved ? 'Approuvée' : 'À valider' }}
                                            </span>
                                        @endif
                                    </div>
                                    <p class="mt-3 text-sm leading-6 text-slate-700">{{ $observation->contenu }}</p>
                                    @if ((string) ($observation->source ?? 'encadreur') === 'stagiaire' && ! $observation->is_approved)
                                        <form method="POST" action="{{ route('encadreur.notes.approve', ['affectation' => $affectation, 'observation' => $observation]) }}" class="mt-4">
                                            @csrf
                                            @method('PATCH')
                                            <x-primary-button>Approuver</x-primary-button>
                                        </form>
                                    @endif
                                </div>
                            @empty
                                <p class="text-sm text-slate-500">Aucune observation n’a encore été ajoutée.</p>
                            @endforelse
                        </div>
                    </div>
                </section>

                <aside class="space-y-6">
                    <section class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                        <h3 class="text-base font-semibold text-slate-900">Actions rapides</h3>

                        @if ($affectation->statut === \App\Models\Affectation::STATUT_EN_ATTENTE_DEBUT)
                            <p class="mt-2 text-sm text-slate-500">
                                Le stage est prêt à démarrer. L’encadreur peut lancer le suivi officiel.
                            </p>

                            <form method="POST" action="{{ route('encadreur.stagiaires.start', $affectation) }}" class="mt-6">
                                @csrf
                                <x-primary-button>
                                    Démarrer le stage
                                </x-primary-button>
                            </form>
                        @elseif ($affectation->statut === \App\Models\Affectation::STATUT_EN_COURS)
                            <p class="mt-2 text-sm text-slate-500">
                                Le stage est en cours. Tu peux ajouter une observation, le terminer ou déclarer un abandon.
                            </p>

                            <form method="POST" action="{{ route('encadreur.stagiaires.observations.store', $affectation) }}" class="mt-6 space-y-4">
                                @csrf
                                <div>
                                    <label for="contenu" class="block text-sm font-medium text-slate-700">Nouvelle observation</label>
                                    <textarea id="contenu" name="contenu" rows="4" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-slate-900 focus:ring-slate-900" placeholder="Décris l'évolution du stage">{{ old('contenu') }}</textarea>
                                    @error('contenu')
                                        <p class="mt-1 text-sm text-rose-600">{{ $message }}</p>
                                    @enderror
                                </div>
                                <x-primary-button>
                                    Ajouter l’observation
                                </x-primary-button>
                            </form>

                            <div class="mt-6 grid gap-3">
                                <form method="POST" action="{{ route('encadreur.stagiaires.complete', $affectation) }}" onsubmit="return confirm('Confirmer la clôture du stage ?')">
                                    @csrf
                                    @method('PATCH')
                                    <x-primary-button>
                                        Terminer le stage
                                    </x-primary-button>
                                </form>

                                <form method="POST" action="{{ route('encadreur.stagiaires.abandon', $affectation) }}" class="space-y-4" onsubmit="return confirm('Confirmer la déclaration d’abandon ?')">
                                    @csrf
                                    @method('PATCH')

                                    <div>
                                        <label for="motif_fin" class="block text-sm font-medium text-slate-700">Motif d’abandon</label>
                                        <textarea id="motif_fin" name="motif_fin" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-slate-900 focus:ring-slate-900" placeholder="Explique la raison de l'abandon">{{ old('motif_fin') }}</textarea>
                                        @error('motif_fin')
                                            <p class="mt-1 text-sm text-rose-600">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <x-danger-button>
                                        Déclarer l’abandon
                                    </x-danger-button>
                                </form>
                            </div>
                        @else
                            <p class="mt-2 text-sm text-slate-500">
                                Le stage est déjà clôturé. Les actions de suivi ne sont plus disponibles.
                            </p>
                        @endif
                    </section>

                    <section class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                        <h3 class="text-base font-semibold text-slate-900">Documents de la demande</h3>
                        <div class="mt-4 space-y-3">
                            @forelse ($affectation->demandeStage?->documents ?? [] as $document)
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
                                <p class="text-sm text-slate-500">Aucun document disponible.</p>
                            @endforelse
                        </div>
                    </section>
                </aside>
            </div>
        </div>
    </div>
</x-app-layout>
