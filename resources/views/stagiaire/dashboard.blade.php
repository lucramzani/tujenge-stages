<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <x-user-avatar :user="auth()->user()" size="h-12 w-12" textSize="text-sm" />
                <div>
                    <h2 class="text-xl font-semibold leading-tight text-gray-900">
                        Tableau de bord Stagiaire
                    </h2>
                    <p class="mt-1 text-sm text-gray-500">
                        Suivi de ta candidature et de ton stage.
                    </p>
                </div>
            </div>
            <span class="rounded-full bg-amber-500 px-3 py-1 text-xs font-semibold uppercase tracking-wide text-white">
                Stagiaire
            </span>
        </div>
    </x-slot>

    <div class="bg-slate-50 py-10">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            <div class="grid gap-4 md:grid-cols-4">
                <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <p class="text-sm font-medium text-slate-500">Demandes soumises</p>
                    <p class="mt-3 text-3xl font-semibold text-slate-900">{{ $stats['total'] }}</p>
                    <p class="mt-2 text-sm text-slate-500">Toutes tes demandes enregistrées.</p>
                </div>
                <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <p class="text-sm font-medium text-slate-500">En attente</p>
                    <p class="mt-3 text-3xl font-semibold text-amber-700">{{ $stats['soumises'] }}</p>
                    <p class="mt-2 text-sm text-slate-500">Demandes en cours d’examen.</p>
                </div>
                <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <p class="text-sm font-medium text-slate-500">Acceptées</p>
                    <p class="mt-3 text-3xl font-semibold text-emerald-700">{{ $stats['acceptees'] }}</p>
                    <p class="mt-2 text-sm text-slate-500">Demandes validées par le DRH.</p>
                </div>
                <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <p class="text-sm font-medium text-slate-500">Profil</p>
                    <p class="mt-3 text-3xl font-semibold {{ $stats['profil_complete'] ? 'text-emerald-700' : 'text-rose-700' }}">
                        {{ $stats['profil_complete'] ? 'Complet' : 'Incomplet' }}
                    </p>
                    <p class="mt-2 text-sm text-slate-500">Complète ton profil pour continuer.</p>
                </div>
            </div>

            <div class="grid gap-6 lg:grid-cols-[1.15fr,0.85fr]">
                <section class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <h3 class="text-base font-semibold text-slate-900">Mon stage actuel</h3>
                            <p class="mt-1 text-sm text-slate-500">Les informations officielles de ton affectation.</p>
                        </div>
                        <a href="{{ route('stagiaire.demandes.index') }}" class="text-sm font-semibold text-slate-900 hover:text-slate-700">
                            Voir mes demandes
                        </a>
                    </div>

                    <div class="mt-6 grid gap-4 md:grid-cols-2">
                        <div class="rounded-2xl bg-slate-50 p-4">
                            <p class="text-sm font-medium text-slate-500">Référence</p>
                            <p class="mt-2 text-lg font-semibold text-slate-900">
                                {{ $stageActif?->demandeStage?->reference ?? $derniereDemande?->reference ?? 'Aucune demande' }}
                            </p>
                        </div>
                        <div class="rounded-2xl bg-slate-50 p-4">
                            <p class="text-sm font-medium text-slate-500">Statut</p>
                            @if ($stageActif)
                                <span class="mt-2 inline-flex rounded-full px-3 py-1 text-xs font-semibold uppercase tracking-wide ring-1 {{ $stageActif->statusBadgeClass() }}">
                                    {{ $stageActif->statusLabel() }}
                                </span>
                            @else
                                <p class="mt-2 text-lg font-semibold text-slate-900">{{ $derniereDemande?->statusLabel() ?? 'Aucun stage' }}</p>
                            @endif
                        </div>
                        <div class="rounded-2xl bg-slate-50 p-4">
                            <p class="text-sm font-medium text-slate-500">Service</p>
                            <p class="mt-2 text-lg font-semibold text-slate-900">
                                {{ $stageActif?->service?->nom ?? $derniereDemande?->affectation?->service?->nom ?? 'Non attribué' }}
                            </p>
                        </div>
                        <div class="rounded-2xl bg-slate-50 p-4">
                            <p class="text-sm font-medium text-slate-500">Encadreur</p>
                            <p class="mt-2 text-lg font-semibold text-slate-900">
                                {{ $stageActif?->encadreur?->user?->name ?? $derniereDemande?->affectation?->encadreur?->user?->name ?? 'Non attribué' }}
                            </p>
                        </div>
                        <div class="rounded-2xl bg-slate-50 p-4">
                            <p class="text-sm font-medium text-slate-500">Date de début</p>
                            <p class="mt-2 text-lg font-semibold text-slate-900">
                                {{ $stageActif?->demandeStage?->date_debut_stage?->format('d/m/Y') ?? $derniereDemande?->date_debut_stage?->format('d/m/Y') ?? 'À préciser' }}
                            </p>
                        </div>
                        <div class="rounded-2xl bg-slate-50 p-4">
                            <p class="text-sm font-medium text-slate-500">Documents déposés</p>
                            <p class="mt-2 text-lg font-semibold text-slate-900">{{ $derniereDemande?->documents?->count() ?? 0 }}</p>
                        </div>
                    </div>

                    @if (! $stageActif && ! $derniereDemande)
                        <div class="mt-6 rounded-2xl border border-dashed border-slate-300 p-6 text-sm text-slate-600">
                            Tu n’as encore soumis aucune demande. Commence par créer ton profil puis envoie ta première demande de stage.
                        </div>
                    @endif

                    @if ($stageActif)
                        <div class="mt-6 rounded-2xl border border-slate-200 bg-slate-50 p-4">
                            <div class="flex items-center justify-between gap-3">
                                <div>
                                    <h4 class="text-sm font-semibold text-slate-900">Note du jour</h4>
                                    <p class="mt-1 text-sm text-slate-600">Rédige une note quotidienne visible par ton encadreur et en attente d’approbation.</p>
                                </div>
                            </div>

                            <form method="POST" action="{{ route('stagiaire.notes.store', $stageActif) }}" class="mt-4 space-y-3">
                                @csrf
                                <textarea name="contenu" rows="4" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-slate-900 focus:ring-slate-900" placeholder="Décris tes tâches, progrès et difficultés du jour...">{{ old('contenu') }}</textarea>
                                @error('contenu')
                                    <p class="mt-1 text-sm text-rose-600">{{ $message }}</p>
                                @enderror
                                <div class="flex flex-wrap items-center gap-3">
                                    <x-primary-button>Envoyer la note</x-primary-button>
                                    <a href="{{ route('stagiaire.notes.export-pdf', $stageActif) }}" class="inline-flex items-center rounded-md bg-white px-4 py-2 text-sm font-semibold text-slate-900 ring-1 ring-slate-200 hover:bg-slate-50">
                                        Télécharger mes notes (PDF)
                                    </a>
                                </div>
                            </form>
                        </div>
                    @endif
                </section>

                <section class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <h3 class="text-base font-semibold text-slate-900">Complétude du dossier</h3>
                    <div class="mt-4 space-y-3 text-sm text-slate-600">
                        <div class="flex items-center justify-between rounded-xl bg-slate-50 px-4 py-3">
                            <span>Profil stagiaire</span>
                            <span class="font-semibold {{ $stats['profil_complete'] ? 'text-emerald-700' : 'text-rose-700' }}">
                                {{ $stats['profil_complete'] ? 'Complet' : 'À compléter' }}
                            </span>
                        </div>
                        <div class="flex items-center justify-between rounded-xl bg-slate-50 px-4 py-3">
                            <span>Dernière demande</span>
                            <span class="font-semibold text-slate-900">{{ $derniereDemande?->statut ?? 'Aucune' }}</span>
                        </div>
                        <div class="flex items-center justify-between rounded-xl bg-slate-50 px-4 py-3">
                            <span>Date de fin</span>
                            <span class="font-semibold text-slate-900">{{ $derniereDemande?->date_fin?->format('d/m/Y') ?? 'Non définie' }}</span>
                        </div>
                    </div>

                    <div class="mt-6 flex flex-wrap gap-3">
                        <a href="{{ route('stagiaire.profil.index') }}" class="inline-flex items-center rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">
                            Mon profil
                        </a>
                        <a href="{{ route('stagiaire.demandes.index') }}" class="inline-flex items-center rounded-md bg-white px-4 py-2 text-sm font-semibold text-slate-900 ring-1 ring-slate-200 hover:bg-slate-50">
                            Mes demandes
                        </a>
                    </div>
                </section>
            </div>

            <div class="grid gap-6 lg:grid-cols-2">
                <section class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <h3 class="text-base font-semibold text-slate-900">Dernières demandes</h3>
                    <div class="mt-6 overflow-hidden rounded-xl border border-slate-200">
                        <table class="min-w-full divide-y divide-slate-200">
                            <thead class="bg-slate-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Référence</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Objet</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Statut</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 bg-white">
                                @forelse ($demandes as $demande)
                                    <tr>
                                        <td class="px-4 py-3 text-sm font-semibold text-slate-900">{{ $demande->reference }}</td>
                                        <td class="px-4 py-3 text-sm text-slate-700">{{ $demande->objet }}</td>
                                        <td class="px-4 py-3">
                                            <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold uppercase tracking-wide ring-1 {{ $demande->statusBadgeClass() }}">
                                                {{ $demande->statut }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="px-4 py-10 text-center text-sm text-slate-500">Aucune demande à afficher.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>

                <section class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <h3 class="text-base font-semibold text-slate-900">Actions utiles</h3>
                    <ul class="mt-4 space-y-3 text-sm text-slate-600">
                        <li>Complète ton profil stagiaire si ce n’est pas encore fait.</li>
                        <li>Dépose une nouvelle demande de stage depuis l’espace “Mes demandes”.</li>
                        <li>Consulte le service et l’encadreur dès qu’une affectation est créée.</li>
                        <li>Vérifie la date de début validée par le DRH.</li>
                    </ul>
                </section>
            </div>

            <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <h3 class="text-base font-semibold text-slate-900">Timeline du stage</h3>
                        <p class="mt-1 text-sm text-slate-500">Chronologie des événements liés à ta dernière demande.</p>
                    </div>
                </div>

                <div class="mt-6 space-y-4">
                    @forelse ($timeline as $event)
                        <div class="flex gap-4 rounded-2xl border border-slate-200 p-4">
                            <div class="mt-1 h-3 w-3 rounded-full
                                {{ $event['level'] === 'success' ? 'bg-emerald-500' : ($event['level'] === 'warning' ? 'bg-amber-500' : ($event['level'] === 'danger' ? 'bg-rose-500' : 'bg-sky-500')) }}">
                            </div>
                            <div class="flex-1">
                                <div class="flex flex-col gap-1 md:flex-row md:items-center md:justify-between">
                                    <p class="text-sm font-semibold text-slate-900">{{ $event['title'] }}</p>
                                    <p class="text-xs text-slate-500">{{ $event['date']?->format('d/m/Y H:i') }}</p>
                                </div>
                                <p class="mt-2 text-sm leading-6 text-slate-700">{{ $event['description'] }}</p>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-slate-500">Aucun événement à afficher pour le moment.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
