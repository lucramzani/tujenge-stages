<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
                <div>
                    <h2 class="text-xl font-semibold leading-tight text-gray-900">
                        Affectation des stagiaires
                    </h2>
                    <p class="mt-1 text-sm text-gray-500">
                    Selectionne une demande validée non affectée, puis choisis un département.
                    </p>
                </div>
            <a href="{{ route('drh.affectations.create') }}" class="inline-flex items-center rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">
                Nouvelle affectation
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

            <div class="grid gap-6 lg:grid-cols-[1.2fr,0.8fr]">
                <section class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <h3 class="text-base font-semibold text-slate-900">Demandes a affecter</h3>
                            <p class="mt-1 text-sm text-slate-500">Demandes validées sans affectation.</p>
                        </div>
                            <span class="rounded-full bg-violet-50 px-3 py-1 text-xs font-semibold uppercase tracking-wide text-violet-700 ring-1 ring-violet-200">
                            {{ $demandes->total() }} dossiers
                        </span>
                    </div>

                    <div class="mt-6 overflow-hidden rounded-2xl border border-slate-200">
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-slate-200">
                                <thead class="bg-slate-50">
                                    <tr>
                                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Reference</th>
                                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Stagiaire</th>
                                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Objet</th>
                                        <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 bg-white">
                                    @forelse ($demandes as $demande)
                                        <tr class="hover:bg-slate-50/70">
                                            <td class="px-4 py-4 text-sm font-semibold text-slate-900">{{ $demande->reference }}</td>
                                            <td class="px-4 py-4 text-sm text-slate-700">
                                                {{ $demande->user?->name }}
                                                @if ($demande->user?->stagiaire?->promotion)
                                                    <div class="text-xs text-slate-500">{{ $demande->user->stagiaire->promotion }}</div>
                                                @endif
                                            </td>
                                            <td class="px-4 py-4 text-sm text-slate-700">{{ $demande->objet }}</td>
                                            <td class="px-4 py-4 text-right">
                                                <a href="{{ route('drh.affectations.show', $demande) }}" class="text-sm font-semibold text-slate-900 hover:text-slate-700">
                                                    Voir détail
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="px-4 py-12 text-center">
                                                <p class="text-sm font-medium text-slate-900">Aucune demande a affecter.</p>
                                                <p class="mt-1 text-sm text-slate-500">Toutes les demandes acceptees ont deja ete traitees.</p>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>

                <section class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <h3 class="text-base font-semibold text-slate-900">Affectations recentes</h3>
                    <p class="mt-1 text-sm text-slate-500">Dernieres attributions effectuees.</p>

                    <div class="mt-6 space-y-3">
                        @forelse ($affectations as $affectation)
                            <div class="rounded-2xl border border-slate-200 p-4">
                                <div class="flex items-start justify-between gap-4">
                                    <div>
                                        <p class="text-sm font-semibold text-slate-900">{{ $affectation->demandeStage?->reference }}</p>
                                        <p class="mt-1 text-sm text-slate-600">{{ $affectation->service?->nom }}</p>
                                        <p class="mt-1 text-sm text-slate-600">{{ $affectation->encadreur?->user?->name ?? 'Non attribué' }}</p>
                                    </div>
                                    <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold uppercase tracking-wide ring-1 {{ $affectation->statusBadgeClass() }}">
                                        {{ $affectation->statusLabel() }}
                                    </span>
                                </div>
                                <div class="mt-3 flex flex-wrap gap-3">
                                    @if ($affectation->attestation)
                                        <a href="{{ route('drh.attestations.show', $affectation->attestation) }}" class="text-sm font-semibold text-slate-900 hover:text-slate-700">
                                            Voir l'attestation
                                        </a>
                                    @elseif ($affectation->statut === \App\Models\Affectation::STATUT_TERMINE)
                                        <a href="{{ route('drh.attestations.create', ['affectation_id' => $affectation->id]) }}" class="text-sm font-semibold text-emerald-700 hover:text-emerald-600">
                                            Générer l'attestation
                                        </a>
                                    @endif
                                    @if ($affectation->statut === \App\Models\Affectation::STATUT_ABANDONNE || $affectation->statut === \App\Models\Affectation::STATUT_AUTRE)
                                        <span class="text-sm text-rose-700">
                                            Stage clôturé par l'encadreur
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <p class="text-sm text-slate-500">Aucune affectation enregistree pour le moment.</p>
                        @endforelse
                    </div>
                </section>
            </div>

            <div>
                {{ $demandes->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
