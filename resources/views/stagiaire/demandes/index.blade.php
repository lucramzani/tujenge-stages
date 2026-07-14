<x-app-layout>
    <x-slot name="header">
            <div class="flex items-center justify-between gap-4">
                <div>
                    <h2 class="text-xl font-semibold leading-tight text-gray-900">
                        Mes demandes
                    </h2>
                    <p class="mt-1 text-sm text-gray-500">
                        Consulter et suivre tes demandes de stage.
                    </p>
                </div>
                @if ($canSubmit)
                    <a href="{{ route('stagiaire.demandes.create') }}"
                       class="inline-flex items-center rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-800">
                        Nouvelle demande
                    </a>
                @else
                    <span class="inline-flex items-center rounded-md bg-amber-100 px-4 py-2 text-sm font-semibold text-amber-800">
                        Demande active en cours
                    </span>
                @endif
        </div>
    </x-slot>

    <div class="bg-slate-50 py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                    {{ session('status') }}
                </div>
            @endif

            <div class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-200">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Reference</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Objet</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Date creation</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Statut</th>
                                <th class="px-6 py-4 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @forelse ($demandes as $demande)
                                <tr class="hover:bg-slate-50/70">
                                    <td class="px-6 py-4 text-sm font-semibold text-slate-900">{{ $demande->reference }}</td>
                                    <td class="px-6 py-4 text-sm text-slate-700">{{ $demande->objet }}</td>
                                    <td class="px-6 py-4 text-sm text-slate-600">{{ $demande->created_at->format('d/m/Y H:i') }}</td>
                                    <td class="px-6 py-4">
                                        <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold uppercase tracking-wide ring-1 {{ $demande->statusBadgeClass() }}">
                                            {{ $demande->statusLabel() }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <a href="{{ route('stagiaire.demandes.show', $demande) }}"
                                           class="text-sm font-semibold text-slate-900 hover:text-slate-700">
                                            Voir detail
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-16 text-center">
                                        <p class="text-sm font-medium text-slate-900">Aucune demande pour le moment.</p>
                                        <p class="mt-1 text-sm text-slate-500">Crée ta premiere demande de stage pour commencer.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-6">
                {{ $demandes->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
