<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
                <div>
                    <h2 class="text-xl font-semibold leading-tight text-gray-900">
                    Nouvelle affectation
                    </h2>
                    <p class="mt-1 text-sm text-gray-500">
                    Choisis une demande validée et un département.
                    </p>
                </div>
            <a href="{{ route('drh.affectations.index') }}" class="text-sm font-semibold text-slate-600 hover:text-slate-900">
                Retour a la liste
            </a>
        </div>
    </x-slot>

    <div class="bg-slate-50 py-10">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                    {{ session('status') }}
                </div>
            @endif

            @if ($demandes->total() === 0)
                <div class="rounded-2xl bg-white p-8 text-center shadow-sm ring-1 ring-slate-200">
                    <h3 class="text-lg font-semibold text-slate-900">Aucune demande a affecter</h3>
                    <p class="mt-2 text-sm text-slate-500">
                        Il n'y a pour le moment aucune demande acceptee non affectee.
                    </p>
                </div>
            @else
                <div class="grid gap-6 lg:grid-cols-[1.05fr,0.95fr]">
                    <section class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200"
                             x-data="{ selectedService: '{{ old('service_id', $services->first()?->id ?? '') }}' }">
                        <h3 class="text-base font-semibold text-slate-900">Formulaire d'affectation</h3>
                        <p class="mt-1 text-sm text-slate-500">Le chef de département désignera ensuite un encadreur pour ce dossier.</p>

                        <form method="POST" action="{{ route('drh.affectations.store') }}" class="mt-6 space-y-6">
                            @csrf

                            <div>
                                <label for="demande_stage_id" class="block text-sm font-medium text-slate-700">Demande de stage</label>
                                <select id="demande_stage_id" name="demande_stage_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-slate-900 focus:ring-slate-900">
                                    <option value="">Selectionner une demande</option>
                                    @foreach ($demandes as $demande)
                                        <option value="{{ $demande->id }}" @selected((string) old('demande_stage_id', optional($selectedDemande)->id) === (string) $demande->id)>
                                            {{ $demande->reference }} - {{ $demande->user?->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('demande_stage_id')
                                    <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="service_id" class="block text-sm font-medium text-slate-700">Département</label>
                                <select id="service_id" name="service_id" x-model="selectedService" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-slate-900 focus:ring-slate-900">
                                    <option value="">Sélectionner un département</option>
                                    @foreach ($services as $service)
                                        <option value="{{ $service->id }}" @selected((string) old('service_id', $services->first()?->id ?? '') === (string) $service->id)>
                                            {{ $service->nom }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('service_id')
                                    <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="flex items-center justify-between gap-4">
                                <a href="{{ route('drh.affectations.index') }}" class="text-sm font-semibold text-slate-600 hover:text-slate-900">
                                    Annuler
                                </a>
                                <x-primary-button>
                                    Créer l'affectation
                                </x-primary-button>
                            </div>
                        </form>
                    </section>

                    <aside class="space-y-6">
                        @if ($selectedDemande)
                            <section class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                                <h3 class="text-base font-semibold text-slate-900">Demande selectionnee</h3>
                                <div class="mt-4 space-y-3 text-sm text-slate-700">
                                    <p><span class="font-medium text-slate-500">Reference:</span> {{ $selectedDemande->reference }}</p>
                                    <p><span class="font-medium text-slate-500">Stagiaire:</span> {{ $selectedDemande->user?->name }}</p>
                                    <p><span class="font-medium text-slate-500">Objet:</span> {{ $selectedDemande->objet }}</p>
                                    <p><span class="font-medium text-slate-500">Periode:</span> {{ $selectedDemande->date_debut->format('d/m/Y') }} - {{ $selectedDemande->date_fin->format('d/m/Y') }}</p>
                                </div>
                            </section>
                        @endif

                        <section class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                            <h3 class="text-base font-semibold text-slate-900">Étape suivante</h3>
                            <p class="mt-2 text-sm text-slate-500">
                                Une fois le département enregistré, le chef de département pourra affecter l’encadreur.
                            </p>
                        </section>
                    </aside>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
