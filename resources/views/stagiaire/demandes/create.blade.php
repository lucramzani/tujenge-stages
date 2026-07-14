<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold leading-tight text-gray-900">
                Nouvelle demande
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Remplis les informations du stage et ajoute la lettre de recommandation au format PDF.
            </p>
        </div>
    </x-slot>

    <div class="bg-slate-50 py-10">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
            @if ($errors->has('demande'))
                <div class="mb-6 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                    {{ $errors->first('demande') }}
                </div>
            @endif

            @if (! $canSubmit)
                <div class="mb-6 rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">
                    Tu as déjà une demande active. Tu pourras soumettre une nouvelle demande seulement après la clôture réelle de la demande en cours.
                </div>
            @endif

            <form method="POST" action="{{ route('stagiaire.demandes.store') }}" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <h3 class="text-base font-semibold text-slate-900">Informations du stage</h3>
                    <div class="mt-6 grid gap-6 md:grid-cols-3">
                        <div class="md:col-span-3">
                            <x-input-label for="objet" :value="'Objet'" />
                            <x-text-input id="objet" type="text" class="mt-1 block w-full bg-slate-100" value="demande de stage" readonly />
                            <p class="mt-2 text-sm text-slate-500">L’objet est fixé par défaut et ne peut pas être modifié.</p>
                        </div>

                        <div>
                            <x-input-label for="date_debut" :value="'Date début'" />
                            <x-text-input id="date_debut" name="date_debut" type="date" class="mt-1 block w-full" :value="old('date_debut')" required />
                            <x-input-error class="mt-2" :messages="$errors->get('date_debut')" />
                        </div>

                        <div>
                            <x-input-label for="date_fin" :value="'Date fin'" />
                            <x-text-input id="date_fin" name="date_fin" type="date" class="mt-1 block w-full" :value="old('date_fin')" required />
                            <x-input-error class="mt-2" :messages="$errors->get('date_fin')" />
                        </div>
                    </div>
                    <p class="mt-4 text-sm text-slate-500">La date de début doit être aujourd’hui ou une date ultérieure.</p>
                </div>

                <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <h3 class="text-base font-semibold text-slate-900">Documents</h3>
                    <p class="mt-1 text-sm text-slate-500">La lettre de recommandation est obligatoire, au format PDF, et ne doit pas dépasser 5 Mo.</p>

                    <div class="mt-6 grid gap-6">
                        <div class="rounded-2xl border border-dashed border-slate-300 p-4">
                            <x-input-label for="lettre" :value="'Lettre de recommandation (PDF)'" />
                            <input id="lettre" name="lettre" type="file" accept="application/pdf,.pdf" class="mt-2 block w-full text-sm text-slate-600 file:mr-4 file:rounded-md file:border-0 file:bg-slate-900 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white hover:file:bg-slate-800" required>
                            <x-input-error class="mt-2" :messages="$errors->get('lettre')" />
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-between gap-4">
                    <a href="{{ route('stagiaire.demandes.index') }}" class="text-sm font-semibold text-slate-600 hover:text-slate-900">
                        Retour
                    </a>

                    <button
                        type="submit"
                        class="inline-flex items-center rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800 disabled:cursor-not-allowed disabled:bg-slate-400"
                        {{ $canSubmit ? '' : 'disabled' }}
                    >
                        Soumettre la demande
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
