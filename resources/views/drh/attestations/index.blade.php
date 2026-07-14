<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h2 class="text-xl font-semibold leading-tight text-gray-900">
                    Attestations de stage
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Générer les attestations uniquement pour les stages terminés.
                </p>
            </div>
            <a href="{{ route('drh.attestations.create') }}" class="inline-flex items-center rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">
                Nouvelle attestation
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

            <section class="grid gap-6 lg:grid-cols-[1.15fr,0.85fr]">
                <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <h3 class="text-base font-semibold text-slate-900">Stages terminés sans attestation</h3>
                            <p class="mt-1 text-sm text-slate-500">Sélectionne un dossier pour générer le PDF officiel.</p>
                        </div>
                        <span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold uppercase tracking-wide text-amber-700 ring-1 ring-amber-200">
                            {{ $affectations->count() }} dossiers
                        </span>
                    </div>

                    <div class="mt-6 overflow-hidden rounded-2xl border border-slate-200">
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-slate-200">
                                <thead class="bg-slate-50">
                                    <tr>
                                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Référence</th>
                                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Stagiaire</th>
                                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Service</th>
                                        <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 bg-white">
                                    @forelse ($affectations as $affectation)
                                        <tr class="hover:bg-slate-50/70">
                                            <td class="px-4 py-4 text-sm font-semibold text-slate-900">{{ $affectation->demandeStage?->reference }}</td>
                                            <td class="px-4 py-4 text-sm text-slate-700">{{ $affectation->demandeStage?->user?->name }}</td>
                                            <td class="px-4 py-4 text-sm text-slate-700">{{ $affectation->service?->nom }}</td>
                                            <td class="px-4 py-4 text-right">
                                                <a href="{{ route('drh.attestations.create', ['affectation_id' => $affectation->id]) }}" class="text-sm font-semibold text-slate-900 hover:text-slate-700">
                                                    Générer
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="px-4 py-12 text-center">
                                                <p class="text-sm font-medium text-slate-900">Aucun stage terminé sans attestation.</p>
                                                <p class="mt-1 text-sm text-slate-500">Tout a déjà été traité ou aucun stage n'est encore terminé.</p>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <h3 class="text-base font-semibold text-slate-900">Dernières attestations</h3>
                    <p class="mt-1 text-sm text-slate-500">Historique des attestations générées récemment.</p>

                    <div class="mt-6 space-y-3">
                        @forelse ($attestations as $attestation)
                            <a href="{{ route('drh.attestations.show', $attestation) }}" class="block rounded-2xl border border-slate-200 p-4 hover:bg-slate-50">
                                <div class="flex items-start justify-between gap-4">
                                    <div>
                                        <p class="text-sm font-semibold text-slate-900">{{ $attestation->numero }}</p>
                                        <p class="mt-1 text-sm text-slate-600">{{ $attestation->affectation?->demandeStage?->reference }}</p>
                                        <p class="mt-1 text-xs text-slate-500">{{ $attestation->affectation?->demandeStage?->user?->name }}</p>
                                    </div>
                                    <span class="text-xs text-slate-500">{{ $attestation->date_emission->format('d/m/Y') }}</span>
                                </div>
                            </a>
                        @empty
                            <p class="text-sm text-slate-500">Aucune attestation générée pour le moment.</p>
                        @endforelse
                    </div>
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
