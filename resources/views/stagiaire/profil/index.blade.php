<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h2 class="text-xl font-semibold leading-tight text-gray-900">
                    Mon profil stagiaire
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Consulte et complete les informations de ton dossier.
                </p>
            </div>
            @if ($stagiaire)
                <a href="{{ route('stagiaire.profil.edit') }}" class="inline-flex items-center rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-800">
                    Modifier le profil
                </a>
            @else
                <a href="{{ route('stagiaire.profil.create') }}" class="inline-flex items-center rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-800">
                    Creer le profil
                </a>
            @endif
        </div>
    </x-slot>

    <div class="bg-slate-50 py-10">
        <div class="mx-auto max-w-6xl space-y-6 px-4 sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                    {{ session('status') }}
                </div>
            @endif

            @if (session('warning'))
                <div class="rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">
                    {{ session('warning') }}
                </div>
            @endif

            @if (! $stagiaire)
                <div class="rounded-2xl bg-white p-8 text-center shadow-sm ring-1 ring-slate-200">
                    <h3 class="text-lg font-semibold text-slate-900">Profil incomplet</h3>
                    <p class="mt-2 text-sm text-slate-500">Tu dois creer ton profil stagiaire avant de soumettre une demande de stage.</p>
                    <div class="mt-6">
                        <a href="{{ route('stagiaire.profil.create') }}" class="inline-flex items-center rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-800">
                            Creer mon profil
                        </a>
                    </div>
                </div>
            @else
                @php
                    $photo = $stagiaire->photo ? asset('storage/'.$stagiaire->photo) : null;
                    $badgeClass = $stagiaire->isComplete()
                        ? 'bg-emerald-50 text-emerald-700 ring-emerald-200'
                        : 'bg-amber-50 text-amber-700 ring-amber-200';
                @endphp

                <div class="grid gap-6 lg:grid-cols-[320px,1fr]">
                    <aside class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                        <div class="flex flex-col items-center text-center">
                            <div class="h-32 w-32 overflow-hidden rounded-2xl bg-slate-100 ring-1 ring-slate-200">
                                @if ($photo)
                                    <img src="{{ $photo }}" alt="Photo de profil" class="h-full w-full object-cover">
                                @else
                                    <div class="flex h-full items-center justify-center text-sm font-semibold uppercase tracking-wide text-slate-400">
                                        Photo
                                    </div>
                                @endif
                            </div>
                            <h3 class="mt-4 text-lg font-semibold text-slate-900">{{ $stagiaire->user->name }}</h3>
                            <p class="mt-1 text-sm text-slate-500">{{ $stagiaire->user->email }}</p>
                            <span class="mt-4 inline-flex rounded-full px-3 py-1 text-xs font-semibold uppercase tracking-wide ring-1 {{ $badgeClass }}">
                                {{ $stagiaire->isComplete() ? 'Profil complet' : 'Profil incomplet' }}
                            </span>
                        </div>
                    </aside>

                    <section class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                        <h3 class="text-base font-semibold text-slate-900">Informations du profil</h3>
                        <dl class="mt-6 grid gap-6 md:grid-cols-2">
                            <div>
                                <dt class="text-sm font-medium text-slate-500">Telephone</dt>
                                <dd class="mt-1 text-sm text-slate-900">{{ $stagiaire->telephone }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-slate-500">Date de naissance</dt>
                                <dd class="mt-1 text-sm text-slate-900">{{ $stagiaire->date_naissance->format('d/m/Y') }}</dd>
                            </div>
                            <div class="md:col-span-2">
                                <dt class="text-sm font-medium text-slate-500">Adresse</dt>
                                <dd class="mt-1 text-sm text-slate-900">{{ $stagiaire->adresse }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-slate-500">Universite</dt>
                                <dd class="mt-1 text-sm text-slate-900">{{ $stagiaire->universite }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-slate-500">Faculte</dt>
                                <dd class="mt-1 text-sm text-slate-900">{{ $stagiaire->faculte }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-slate-500">Filiere</dt>
                                <dd class="mt-1 text-sm text-slate-900">{{ $stagiaire->filiere }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-slate-500">Promotion</dt>
                                <dd class="mt-1 text-sm text-slate-900">{{ $stagiaire->promotion }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-slate-500">Sexe</dt>
                                <dd class="mt-1 text-sm text-slate-900">{{ ucfirst($stagiaire->sexe) }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-slate-500">Photo</dt>
                                <dd class="mt-1 text-sm text-slate-900">{{ $stagiaire->photo ? 'Ajoutee' : 'Aucune photo' }}</dd>
                            </div>
                        </dl>
                    </section>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
