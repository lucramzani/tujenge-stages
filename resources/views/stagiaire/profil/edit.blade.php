<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold leading-tight text-gray-900">
                Modifier mon profil stagiaire
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Mets a jour tes informations personnelles et ta photo.
            </p>
        </div>
    </x-slot>

    <div class="bg-slate-50 py-10">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                    {{ session('status') }}
                </div>
            @endif

            @include('stagiaire.profil._form', [
                'action' => route('stagiaire.profil.update'),
                'method' => 'PATCH',
                'stagiaire' => $stagiaire,
                'submitLabel' => 'Mettre a jour le profil',
            ])
        </div>
    </div>
</x-app-layout>
