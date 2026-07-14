<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h2 class="text-xl font-semibold leading-tight text-gray-900">
                    Mes stages
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Suivi des stages qui te sont affectés.
                </p>
            </div>
        </div>
    </x-slot>

    <div class="bg-slate-50 py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-200">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Référence</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Stagiaire</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Service</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Démarrage</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Statut</th>
                                <th class="px-6 py-4 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @forelse ($affectations as $affectation)
                                <tr class="hover:bg-slate-50/70">
                                    <td class="px-6 py-4 text-sm font-semibold text-slate-900">{{ $affectation->demandeStage?->reference }}</td>
                                    <td class="px-6 py-4 text-sm text-slate-700">{{ $affectation->demandeStage?->user?->name }}</td>
                                    <td class="px-6 py-4 text-sm text-slate-700">{{ $affectation->service?->nom }}</td>
                                    <td class="px-6 py-4 text-sm text-slate-700">
                                        {{ $affectation->started_at?->format('d/m/Y H:i') ?? 'Non démarré' }}
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold uppercase tracking-wide ring-1 {{ $affectation->statusBadgeClass() }}">
                                            {{ $affectation->statusLabel() }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <a href="{{ route('encadreur.stagiaires.show', $affectation) }}" class="text-sm font-semibold text-slate-900 hover:text-slate-700">
                                            Consulter
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-16 text-center">
                                        <p class="text-sm font-medium text-slate-900">Aucun stage affecté.</p>
                                        <p class="mt-1 text-sm text-slate-500">Les affectations apparaîtront ici.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-6">
                {{ $affectations->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
