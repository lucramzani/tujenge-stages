@php
    $isEdit = isset($stagiaire) && $stagiaire;
    $submitLabel = $submitLabel ?? ($isEdit ? 'Mettre a jour le profil' : 'Creer le profil');
@endphp

<form method="POST"
      action="{{ $action }}"
      enctype="multipart/form-data"
      class="space-y-6">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div class="grid gap-6 lg:grid-cols-2">
        <section class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200 lg:col-span-2">
            <h3 class="text-base font-semibold text-slate-900">Informations personnelles</h3>
            <p class="mt-1 text-sm text-slate-500">Renseigne des informations exactes pour un suivi administratif fiable.</p>

            <div class="mt-6 grid gap-6 md:grid-cols-2">
                <div>
                    <x-input-label for="telephone" :value="'Telephone'" />
                    <x-text-input id="telephone" name="telephone" type="text" class="mt-1 block w-full" :value="old('telephone', $stagiaire?->telephone ?? '')" required />
                    <x-input-error class="mt-2" :messages="$errors->get('telephone')" />
                </div>

                <div>
                    <x-input-label for="date_naissance" :value="'Date de naissance'" />
                    <x-text-input id="date_naissance" name="date_naissance" type="date" class="mt-1 block w-full" :value="old('date_naissance', $stagiaire?->date_naissance?->format('Y-m-d') ?? '')" required />
                    <x-input-error class="mt-2" :messages="$errors->get('date_naissance')" />
                </div>

                <div>
                    <x-input-label for="sexe" :value="'Sexe'" />
                    <select id="sexe" name="sexe" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-slate-900 focus:ring-slate-900" required>
                        <option value="">Selectionner</option>
                        <option value="homme" @selected(old('sexe', $stagiaire?->sexe ?? '') === 'homme')>Homme</option>
                        <option value="femme" @selected(old('sexe', $stagiaire?->sexe ?? '') === 'femme')>Femme</option>
                        <option value="autre" @selected(old('sexe', $stagiaire?->sexe ?? '') === 'autre')>Autre</option>
                    </select>
                    <x-input-error class="mt-2" :messages="$errors->get('sexe')" />
                </div>

                <div>
                    <x-input-label for="promotion" :value="'Promotion'" />
                    <x-text-input id="promotion" name="promotion" type="text" class="mt-1 block w-full" :value="old('promotion', $stagiaire?->promotion ?? '')" required />
                    <x-input-error class="mt-2" :messages="$errors->get('promotion')" />
                </div>

                <div>
                    <x-input-label for="universite" :value="'Universite'" />
                    <x-text-input id="universite" name="universite" type="text" class="mt-1 block w-full" :value="old('universite', $stagiaire?->universite ?? '')" required />
                    <x-input-error class="mt-2" :messages="$errors->get('universite')" />
                </div>

                <div>
                    <x-input-label for="faculte" :value="'Faculte'" />
                    <x-text-input id="faculte" name="faculte" type="text" class="mt-1 block w-full" :value="old('faculte', $stagiaire?->faculte ?? '')" required />
                    <x-input-error class="mt-2" :messages="$errors->get('faculte')" />
                </div>

                <div>
                    <x-input-label for="filiere" :value="'Filiere'" />
                    <x-text-input id="filiere" name="filiere" type="text" class="mt-1 block w-full" :value="old('filiere', $stagiaire?->filiere ?? '')" required />
                    <x-input-error class="mt-2" :messages="$errors->get('filiere')" />
                </div>

                <div class="md:col-span-2">
                    <x-input-label for="adresse" :value="'Adresse'" />
                    <textarea id="adresse"
                              name="adresse"
                              rows="4"
                              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-slate-900 focus:ring-slate-900"
                              required>{{ old('adresse', $stagiaire->adresse ?? '') }}</textarea>
                    <x-input-error class="mt-2" :messages="$errors->get('adresse')" />
                </div>
            </div>
        </section>

        <section class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200 lg:col-span-2">
            <h3 class="text-base font-semibold text-slate-900">Photo de profil</h3>
            <p class="mt-1 text-sm text-slate-500">Image JPEG, PNG ou WebP, maximum 5 MB.</p>

            <div class="mt-6 flex flex-col gap-6 md:flex-row md:items-center">
                <div class="flex h-28 w-28 items-center justify-center overflow-hidden rounded-2xl bg-slate-100 ring-1 ring-slate-200">
                    @if (! empty($stagiaire?->photo))
                        <img src="{{ asset('storage/'.$stagiaire->photo) }}" alt="Photo de profil" class="h-full w-full object-cover">
                    @else
                        <span class="text-sm font-semibold uppercase tracking-wide text-slate-400">Photo</span>
                    @endif
                </div>

                <div class="flex-1">
                    <x-input-label for="photo" :value="'Photo'" />
                    <input id="photo" name="photo" type="file" accept=".jpg,.jpeg,.png,.webp" class="mt-1 block w-full text-sm text-slate-600 file:mr-4 file:rounded-md file:border-0 file:bg-slate-900 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white hover:file:bg-slate-800">
                    <x-input-error class="mt-2" :messages="$errors->get('photo')" />
                    <p class="mt-2 text-sm text-slate-500">
                        {{ $isEdit ? 'Laisse vide pour conserver la photo actuelle.' : 'Ajoute une photo pour completer ton profil.' }}
                    </p>
                </div>
            </div>
        </section>
    </div>

    <div class="flex items-center justify-between gap-4">
        <a href="{{ route('stagiaire.profil.index') }}" class="text-sm font-semibold text-slate-600 hover:text-slate-900">
            Retour
        </a>

        <x-primary-button>
            {{ $submitLabel }}
        </x-primary-button>
    </div>
</form>
