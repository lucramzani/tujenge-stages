<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold leading-tight text-gray-900">
                Creer mon profil stagiaire
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Complete ton dossier avant de pouvoir soumettre une demande de stage.
            </p>
        </div>
    </x-slot>

    <div class="bg-slate-50 py-10">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            @include('stagiaire.profil._form', [
                'action' => route('stagiaire.profil.store'),
                'method' => 'POST',
                'stagiaire' => null,
                'submitLabel' => 'Creer le profil',
            ])
        </div>
    </div>
</x-app-layout>
