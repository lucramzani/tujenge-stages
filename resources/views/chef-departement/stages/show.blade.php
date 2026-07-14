<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h2 class="text-xl font-semibold leading-tight text-gray-900">
                    Désignation de l’encadreur
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Sélectionne un encadreur appartenant au même département que ce stage.
                </p>
            </div>
            <a href="{{ route('chef-departement.stages.index') }}" class="text-sm font-semibold text-slate-600 hover:text-slate-900">
                Retour à la liste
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

            <div class="grid gap-6 lg:grid-cols-[1.05fr,0.95fr]">
                <section class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <h3 class="text-base font-semibold text-slate-900">Informations du stage</h3>

                    <div class="mt-6 grid gap-4 md:grid-cols-2">
                        <div>
                            <p class="text-sm font-medium text-slate-500">Référence</p>
                            <p class="mt-1 text-sm text-slate-900">{{ $stage->demandeStage?->reference }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-slate-500">Département</p>
                            <p class="mt-1 text-sm text-slate-900">{{ $stage->service?->nom }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-slate-500">Stagiaire</p>
                            <p class="mt-1 text-sm text-slate-900">{{ $stage->demandeStage?->user?->name }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-slate-500">Statut</p>
                            <span class="mt-1 inline-flex rounded-full px-3 py-1 text-xs font-semibold uppercase tracking-wide ring-1 {{ $stage->statusBadgeClass() }}">
                                {{ $stage->statusLabel() }}
                            </span>
                        </div>
                    </div>

                    <div class="mt-8 border-t border-slate-200 pt-6">
                        <h3 class="text-base font-semibold text-slate-900">Encadreur disponible</h3>
                        <div class="mt-4 space-y-3">
                            @forelse ($encadreurs as $encadreur)
                                <div class="rounded-2xl border border-slate-200 p-4">
                                    <div class="flex items-start justify-between gap-4">
                                        <div>
                                            <p class="text-sm font-semibold text-slate-900">{{ $encadreur['nom'] }}</p>
                                            <p class="mt-1 text-xs text-slate-500">{{ $encadreur['service_nom'] }}</p>
                                        </div>
                                        <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold uppercase tracking-wide ring-1 {{ $encadreur['complet'] ? 'bg-rose-50 text-rose-700 ring-rose-200' : 'bg-emerald-50 text-emerald-700 ring-emerald-200' }}">
                                            {{ $encadreur['complet'] ? 'Complet' : $encadreur['reste'].' places' }}
                                        </span>
                                    </div>
                                </div>
                            @empty
                                <p class="text-sm text-slate-500">Aucun encadreur disponible dans ce département.</p>
                            @endforelse
                        </div>
                    </div>
                </section>

                <aside class="space-y-6">
                    <section class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                        @if ($stage->needsSupervisor())
                            <h3 class="text-base font-semibold text-slate-900">Affecter l’encadreur</h3>
                            <p class="mt-1 text-sm text-slate-500">Choisis un encadreur du même département.</p>

                            <form method="POST" action="{{ route('chef-departement.stages.supervisor.store', $stage) }}" class="mt-6 space-y-6">
                                @csrf

                                <div>
                                    <label for="encadreur_id" class="block text-sm font-medium text-slate-700">Encadreur</label>
                                    <select id="encadreur_id" name="encadreur_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-slate-900 focus:ring-slate-900">
                                        <option value="">Sélectionner un encadreur</option>
                                        @foreach ($encadreurs as $encadreur)
                                            <option value="{{ $encadreur['id'] }}" @selected(old('encadreur_id') == $encadreur['id']) @disabled($encadreur['complet'])>
                                                {{ $encadreur['nom'] }} ({{ $encadreur['affectations_count'] }}/{{ $encadreur['capacite_max'] }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('encadreur_id')
                                        <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="flex items-center justify-between gap-4">
                                    <a href="{{ route('chef-departement.stages.index') }}" class="text-sm font-semibold text-slate-600 hover:text-slate-900">
                                        Annuler
                                    </a>
                                    <x-primary-button>
                                        Désigner l’encadreur
                                    </x-primary-button>
                                </div>
                            </form>
                        @else
                            <h3 class="text-base font-semibold text-slate-900">Encadreur déjà désigné</h3>
                            <p class="mt-2 text-sm text-slate-500">
                                Ce stage a déjà un encadreur. Tu peux consulter les informations ci-dessous.
                            </p>

                            <div class="mt-6 rounded-2xl border border-slate-200 bg-slate-50 p-4">
                                <p class="text-sm font-medium text-slate-500">Encadreur</p>
                                <p class="mt-1 text-sm text-slate-900">{{ $stage->encadreur?->user?->name ?? 'Non renseigné' }}</p>
                            </div>
                        @endif
                    </section>
                </aside>
            </div>
        </div>
    </div>
</x-app-layout>
