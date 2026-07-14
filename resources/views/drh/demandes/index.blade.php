<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h2 class="text-xl font-semibold leading-tight text-gray-900">
                    Gestion des demandes de stage
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Filtrer, consulter et traiter les demandes transmises par les stagiaires.
                </p>
            </div>
        </div>
    </x-slot>

    <div class="bg-slate-50 py-10">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            <div class="grid gap-4 md:grid-cols-5">
                <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <p class="text-sm font-medium text-slate-500">Total</p>
                    <p class="mt-3 text-3xl font-semibold text-slate-900">{{ $stats['total'] }}</p>
                </div>
                <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <p class="text-sm font-medium text-slate-500">Soumises</p>
                    <p class="mt-3 text-3xl font-semibold text-blue-700">{{ $stats['soumise'] }}</p>
                </div>
                <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <p class="text-sm font-medium text-slate-500">En attente DRH</p>
                    <p class="mt-3 text-3xl font-semibold text-violet-700">{{ $stats['en_attente_drh'] }}</p>
                </div>
                <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <p class="text-sm font-medium text-slate-500">Annulées</p>
                    <p class="mt-3 text-3xl font-semibold text-slate-700">{{ $stats['annulee_drh'] }}</p>
                </div>
                <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <p class="text-sm font-medium text-slate-500">Acceptées</p>
                    <p class="mt-3 text-3xl font-semibold text-emerald-700">{{ $stats['acceptee'] }}</p>
                </div>
                <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <p class="text-sm font-medium text-slate-500">Refusées</p>
                    <p class="mt-3 text-3xl font-semibold text-rose-700">{{ $stats['refusee'] }}</p>
                </div>
            </div>

            <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                <form method="GET" action="{{ route('drh.demandes.index') }}" class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
                    <div>
                        <label for="statut" class="block text-sm font-medium text-slate-700">Filtrer par statut</label>
                        <select id="statut" name="statut" class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-slate-900 focus:ring-slate-900 md:w-72">
                            <option value="">Tous les statuts</option>
                            <option value="SOUMISE" @selected($statut === 'SOUMISE')>SOUMISE</option>
                            <option value="EN_ATTENTE_DRH" @selected($statut === 'EN_ATTENTE_DRH')>EN_ATTENTE_DRH</option>
                            <option value="ANNULEE_DRH" @selected($statut === 'ANNULEE_DRH')>ANNULEE_DRH</option>
                            <option value="ACCEPTEE" @selected($statut === 'ACCEPTEE')>ACCEPTEE</option>
                            <option value="REFUSEE" @selected($statut === 'REFUSEE')>REFUSEE</option>
                        </select>
                    </div>
                    <div class="flex gap-3">
                        <a href="{{ route('drh.demandes.index') }}" class="inline-flex items-center rounded-md border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                            Reinitialiser
                        </a>
                        <x-primary-button>
                            Filtrer
                        </x-primary-button>
                    </div>
                </form>
            </div>

            <div class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-200">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Reference</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Stagiaire</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Objet</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Statut</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Documents</th>
                                <th class="px-6 py-4 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @forelse ($demandes as $demande)
                                <tr class="hover:bg-slate-50/70">
                                    <td class="px-6 py-4 text-sm font-semibold text-slate-900">{{ $demande->reference }}</td>
                                    <td class="px-6 py-4 text-sm text-slate-700">
                                        {{ $demande->user?->name }}
                                        @if ($demande->user?->stagiaire?->promotion)
                                            <div class="text-xs text-slate-500">{{ $demande->user->stagiaire->promotion }}</div>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-sm text-slate-700">{{ $demande->objet }}</td>
                                    <td class="px-6 py-4">
                                        <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold uppercase tracking-wide ring-1 {{ $demande->statusBadgeClass() }}">
                                            {{ $demande->statusLabel() }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-slate-700">{{ $demande->documents_count ?? $demande->documents->count() }}</td>
                                    <td class="px-6 py-4 text-right">
                                        <a href="{{ route('drh.demandes.show', $demande) }}" class="text-sm font-semibold text-slate-900 hover:text-slate-700">
                                            Voir detail
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-16 text-center">
                                        <p class="text-sm font-medium text-slate-900">Aucune demande disponible.</p>
                                        <p class="mt-1 text-sm text-slate-500">Les demandes des stagiaires apparaitront ici.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div>
                {{ $demandes->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
