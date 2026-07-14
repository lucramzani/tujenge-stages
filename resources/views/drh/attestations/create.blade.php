<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h2 class="text-xl font-semibold leading-tight text-gray-900">
                    Générer une attestation
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Sélectionne un stage terminé pour produire l'attestation PDF.
                </p>
            </div>
            <a href="{{ route('drh.attestations.index') }}" class="text-sm font-semibold text-slate-600 hover:text-slate-900">
                Retour à la liste
            </a>
        </div>
    </x-slot>

    <div class="bg-slate-50 py-10">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            @if ($errors->any())
                <div class="mb-6 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                    Vérifie les informations saisies avant de poursuivre.
                </div>
            @endif

            <div class="grid gap-6 lg:grid-cols-[1.05fr,0.95fr]">
                <section class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <h3 class="text-base font-semibold text-slate-900">Création de l'attestation</h3>
                    <p class="mt-1 text-sm text-slate-500">Le PDF sera enregistré et téléchargeable immédiatement après génération.</p>

                    <form
                        method="POST"
                        action="{{ route('drh.attestations.store') }}"
                        class="mt-6 space-y-6"
                        onsubmit="return confirm('Confirmer la génération de l&apos;attestation ?')"
                    >
                        @csrf

                        <div>
                            <label for="affectation_id" class="block text-sm font-medium text-slate-700">Stage terminé</label>
                            <select id="affectation_id" name="affectation_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-slate-900 focus:ring-slate-900">
                                <option value="">Sélectionner un stage</option>
                                @foreach ($affectations as $affectation)
                                    <option value="{{ $affectation->id }}" @selected((string) old('affectation_id', optional($selectedAffectation)->id) === (string) $affectation->id)>
                                        {{ $affectation->demandeStage?->reference }} - {{ $affectation->demandeStage?->user?->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('affectation_id')
                                <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="rounded-2xl bg-slate-50 p-4 text-sm text-slate-600">
                            <p class="font-semibold text-slate-900">Contrôles automatiques</p>
                            <ul class="mt-2 list-disc space-y-1 ps-5">
                                <li>Une seule attestation par affectation.</li>
                                <li>Les stages doivent être marqués TERMINE.</li>
                                <li>Le numéro suit le format ATT-TJG-YYYY-XXXXX.</li>
                            </ul>
                        </div>

                        <div class="flex items-center justify-between gap-4">
                            <a href="{{ route('drh.attestations.index') }}" class="text-sm font-semibold text-slate-600 hover:text-slate-900">
                                Annuler
                            </a>
                            <x-primary-button type="submit">
                                Générer l'attestation
                            </x-primary-button>
                        </div>
                    </form>
                </section>

                <aside class="space-y-6">
                    @if ($selectedAffectation)
                        <section class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                            <h3 class="text-base font-semibold text-slate-900">Aperçu avant génération</h3>
                            <div class="mt-4 space-y-3 text-sm text-slate-700">
                                <p><span class="font-medium text-slate-500">Référence:</span> {{ $selectedAffectation->demandeStage?->reference }}</p>
                                <p><span class="font-medium text-slate-500">Stagiaire:</span> {{ $selectedAffectation->demandeStage?->user?->name }}</p>
                                <p><span class="font-medium text-slate-500">Université:</span> {{ $selectedAffectation->demandeStage?->user?->stagiaire?->universite }}</p>
                                <p><span class="font-medium text-slate-500">Filière:</span> {{ $selectedAffectation->demandeStage?->user?->stagiaire?->filiere }}</p>
                                <p><span class="font-medium text-slate-500">Service:</span> {{ $selectedAffectation->service?->nom }}</p>
                                <p><span class="font-medium text-slate-500">Encadreur:</span> {{ $selectedAffectation->encadreur?->user?->name }}</p>
                                <p><span class="font-medium text-slate-500">Période:</span> {{ $selectedAffectation->demandeStage?->date_debut?->format('d/m/Y') }} - {{ $selectedAffectation->demandeStage?->date_fin?->format('d/m/Y') }}</p>
                            </div>
                        </section>
                    @endif

                    <section class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                        <h3 class="text-base font-semibold text-slate-900">Règles métier</h3>
                        <p class="mt-1 text-sm text-slate-500">La génération est réservée au DRH et s'appuie sur le statut TERMINE.</p>
                    </section>
                </aside>
            </div>
        </div>
    </div>
</x-app-layout>
