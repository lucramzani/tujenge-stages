<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h2 class="text-xl font-semibold leading-tight text-gray-900">
                    Attestation {{ $attestation->numero }}
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Détails et téléchargement de l'attestation générée.
                </p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('drh.attestations.download', $attestation) }}" class="inline-flex items-center rounded-md bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-500">
                    Télécharger PDF
                </a>
                <a href="{{ route('drh.attestations.index') }}" class="text-sm font-semibold text-slate-600 hover:text-slate-900">
                    Retour
                </a>
            </div>
        </div>
    </x-slot>

    <div class="bg-slate-50 py-10">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                    {{ session('status') }}
                </div>
            @endif

            <div class="grid gap-6 lg:grid-cols-[1fr,0.85fr]">
                <section class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <h3 class="text-base font-semibold text-slate-900">Informations de l'attestation</h3>
                    <div class="mt-4 grid gap-4 sm:grid-cols-2 text-sm text-slate-700">
                        <div><span class="font-medium text-slate-500">Numéro:</span> {{ $attestation->numero }}</div>
                        <div><span class="font-medium text-slate-500">Date émission:</span> {{ $attestation->date_emission->format('d/m/Y') }}</div>
                        <div><span class="font-medium text-slate-500">Générée par:</span> {{ $attestation->creePar?->name }}</div>
                        <div><span class="font-medium text-slate-500">Référence:</span> {{ $attestation->affectation?->demandeStage?->reference }}</div>
                        <div><span class="font-medium text-slate-500">Stagiaire:</span> {{ $attestation->affectation?->demandeStage?->user?->name }}</div>
                        <div><span class="font-medium text-slate-500">Service:</span> {{ $attestation->affectation?->service?->nom }}</div>
                        <div><span class="font-medium text-slate-500">Encadreur:</span> {{ $attestation->affectation?->encadreur?->user?->name }}</div>
                        <div><span class="font-medium text-slate-500">Université:</span> {{ $attestation->affectation?->demandeStage?->user?->stagiaire?->universite }}</div>
                    </div>
                </section>

                <aside class="space-y-6">
                    <section class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                        <h3 class="text-base font-semibold text-slate-900">Aperçu rapide</h3>
                        <p class="mt-2 text-sm text-slate-500">Le fichier PDF est déjà enregistré sur le serveur et prêt à être téléchargé.</p>
                        <div class="mt-4 rounded-2xl bg-slate-50 p-4 text-sm text-slate-600">
                            <p><span class="font-medium text-slate-500">Fichier:</span> {{ basename($attestation->chemin_pdf) }}</p>
                            <p class="mt-1"><span class="font-medium text-slate-500">Création:</span> {{ $attestation->created_at->format('d/m/Y H:i') }}</p>
                        </div>
                    </section>
                </aside>
            </div>
        </div>
    </div>
</x-app-layout>
