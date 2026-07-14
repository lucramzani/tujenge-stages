<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h2 class="text-xl font-semibold leading-tight text-gray-900">
                    Stages sans encadreur
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Liste des stages validés et affectés à ton département, en attente de désignation d’un encadreur.
                </p>
            </div>
        </div>
    </x-slot>

    <div class="bg-slate-50 py-10">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                    {{ session('status') }}
                </div>
            @endif

            <div class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-200">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Référence</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Stagiaire</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Département</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Statut</th>
                                <th class="px-6 py-4 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @forelse ($stages as $stage)
                                <tr class="hover:bg-slate-50/70">
                                    <td class="px-6 py-4 text-sm font-semibold text-slate-900">{{ $stage->demandeStage?->reference }}</td>
                                    <td class="px-6 py-4 text-sm text-slate-700">{{ $stage->demandeStage?->user?->name }}</td>
                                    <td class="px-6 py-4 text-sm text-slate-700">{{ $stage->service?->nom }}</td>
                                    <td class="px-6 py-4">
                                        <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold uppercase tracking-wide ring-1 {{ $stage->statusBadgeClass() }}">
                                            {{ $stage->statusLabel() }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <a href="{{ route('chef-departement.stages.show', $stage) }}" class="text-sm font-semibold text-slate-900 hover:text-slate-700">
                                            Désigner un encadreur
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-16 text-center">
                                        <p class="text-sm font-medium text-slate-900">Aucun stage en attente d’encadreur.</p>
                                        <p class="mt-1 text-sm text-slate-500">Tous les stages de ton département ont déjà un encadreur.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div>
                {{ $stages->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
