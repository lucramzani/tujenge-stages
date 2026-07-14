<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ __('Détails de l\'utilisateur') }}
                </h2>
                <p class="mt-1 text-sm text-gray-500">{{ $user->name }}</p>
            </div>

            <div class="flex flex-wrap gap-2">
                <a href="{{ route('admin.users.edit', $user) }}" class="inline-flex items-center rounded-md bg-gray-800 px-4 py-2 text-xs font-semibold uppercase tracking-widest text-white transition hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                    Modifier
                </a>
                <a href="{{ route('admin.users.index') }}" class="inline-flex items-center rounded-md bg-gray-200 px-4 py-2 text-xs font-semibold uppercase tracking-widest text-gray-700 transition hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                    Retour
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-6xl sm:px-6 lg:px-8 space-y-6">
            @if (session('success'))
                <div class="rounded-md border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    <ul class="list-disc space-y-1 ps-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="grid gap-6 lg:grid-cols-3">
                <div class="overflow-hidden rounded-lg bg-white p-6 shadow-sm lg:col-span-2">
                    <div class="flex items-start gap-4">
                        <x-user-avatar :user="$user" size="h-16 w-16" textSize="text-lg" />

                        <div class="flex-1">
                            <div class="flex flex-wrap items-center gap-3">
                                <h3 class="text-2xl font-semibold text-gray-900">{{ $user->name }}</h3>
                                <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $user->isActive() ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $user->isActive() ? 'Actif' : 'Inactif' }}
                                </span>
                            </div>
                            <p class="mt-1 text-sm text-gray-500">{{ $user->email }}</p>
                            <p class="mt-1 text-sm text-gray-500">Rôle : {{ $user->roleLabel() }}</p>
                        </div>
                    </div>

                    <div class="mt-6 grid gap-4 sm:grid-cols-2">
                        <div class="rounded-lg border border-gray-200 p-4">
                            <p class="text-xs font-semibold uppercase tracking-widest text-gray-400">Compte créé le</p>
                            <p class="mt-2 text-sm font-medium text-gray-900">{{ $user->created_at?->format('d/m/Y à H:i') }}</p>
                        </div>

                        <div class="rounded-lg border border-gray-200 p-4">
                            <p class="text-xs font-semibold uppercase tracking-widest text-gray-400">Dernière mise à jour</p>
                            <p class="mt-2 text-sm font-medium text-gray-900">{{ $user->updated_at?->format('d/m/Y à H:i') }}</p>
                        </div>

                        <div class="rounded-lg border border-gray-200 p-4">
                            <p class="text-xs font-semibold uppercase tracking-widest text-gray-400">Email vérifié</p>
                            <p class="mt-2 text-sm font-medium text-gray-900">
                                {{ $user->email_verified_at ? $user->email_verified_at->format('d/m/Y à H:i') : 'Non vérifié' }}
                            </p>
                        </div>

                        <div class="rounded-lg border border-gray-200 p-4">
                            <p class="text-xs font-semibold uppercase tracking-widest text-gray-400">Statut du compte</p>
                            <p class="mt-2 text-sm font-medium text-gray-900">
                                {{ $user->is_active ? 'Compte actif' : 'Compte désactivé' }}
                            </p>
                        </div>
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="overflow-hidden rounded-lg bg-white p-6 shadow-sm">
                        <h3 class="text-lg font-semibold text-gray-900">Actions rapides</h3>
                        <div class="mt-4 space-y-3">
                            @if ($user->isActive())
                                <form action="{{ route('admin.users.desactiver', $user) }}" method="POST" onsubmit="return confirm('Voulez-vous vraiment désactiver cet utilisateur ?');">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="inline-flex w-full items-center justify-center rounded-md bg-red-600 px-4 py-2 text-xs font-semibold uppercase tracking-widest text-white transition hover:bg-red-500 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">
                                        Désactiver le compte
                                    </button>
                                </form>
                            @else
                                <form action="{{ route('admin.users.activer', $user) }}" method="POST" onsubmit="return confirm('Voulez-vous vraiment activer cet utilisateur ?');">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="inline-flex w-full items-center justify-center rounded-md bg-green-600 px-4 py-2 text-xs font-semibold uppercase tracking-widest text-white transition hover:bg-green-500 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2">
                                        Activer le compte
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>

                    <div class="overflow-hidden rounded-lg bg-white p-6 shadow-sm">
                        <h3 class="text-lg font-semibold text-gray-900">Réinitialiser le mot de passe</h3>
                        <p class="mt-1 text-sm text-gray-500">
                            Définissez un nouveau mot de passe temporaire pour cet utilisateur.
                        </p>

                        <form method="POST" action="{{ route('admin.users.reset-password', $user) }}" class="mt-4 space-y-4">
                            @csrf
                            @method('PATCH')

                            <div>
                                <x-input-label for="password" :value="__('Nouveau mot de passe')" />
                                <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required />
                                <x-input-error :messages="$errors->get('password')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="password_confirmation" :value="__('Confirmer le mot de passe')" />
                                <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" required />
                                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                            </div>

                            <button type="submit" class="inline-flex w-full items-center justify-center rounded-md bg-gray-800 px-4 py-2 text-xs font-semibold uppercase tracking-widest text-white transition hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2" onclick="return confirm('Réinitialiser le mot de passe de cet utilisateur ?');">
                                Réinitialiser
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
