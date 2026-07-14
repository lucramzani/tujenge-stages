<nav x-data="{ open: false }" class="border-b border-gray-100 bg-white">
    <!-- Primary Navigation Menu -->
    @php
        $user = Auth::user();
        $unreadCount = $user?->unreadNotifications()->count() ?? 0;
        $latestNotifications = $user?->notifications()->latest()->take(5)->get() ?? collect();
        $dashboardRoute = match ($user?->role) {
            'admin' => route('admin.dashboard'),
            'drh' => route('drh.dashboard'),
            'chef_departement' => route('chef-departement.dashboard'),
            'encadreur' => route('encadreur.dashboard'),
            default => route('stagiaire.dashboard'),
        };

        $mainLinkRoute = $user?->role === 'stagiaire'
            ? route('stagiaire.demandes.index')
            : $dashboardRoute;

        $profileRoute = $user?->role === 'stagiaire'
            ? route('stagiaire.profil.index')
            : route('profile.edit');

        $roleLabel = match ($user?->role) {
            'admin' => 'Administrateur',
            'drh' => 'DRH',
            'chef_departement' => 'Chef de Département',
            'encadreur' => 'Encadreur',
            default => 'Stagiaire',
        };
    @endphp
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ $dashboardRoute }}">
                        <x-application-logo class="block h-9 w-auto" />
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="$dashboardRoute" :active="request()->routeIs('admin.*', 'drh.*', 'encadreur.*', 'stagiaire.*', 'dashboard')">
                        {{ __('Dashboard') }}
                    </x-nav-link>
                    @if ($user?->role === 'stagiaire')
                        <x-nav-link :href="$mainLinkRoute" :active="request()->routeIs('stagiaire.demandes.*')">
                            {{ __('Mes demandes') }}
                        </x-nav-link>
                        <x-nav-link :href="$profileRoute" :active="request()->routeIs('stagiaire.profil.*')">
                            {{ __('Mon profil') }}
                        </x-nav-link>
            @elseif ($user?->role === 'drh')
                <x-nav-link :href="route('drh.demandes.index')" :active="request()->routeIs('drh.demandes.*')">
                    {{ __('Demandes de stage') }}
                </x-nav-link>
                <x-nav-link :href="route('drh.affectations.index')" :active="request()->routeIs('drh.affectations.*')">
                    {{ __('Affectations') }}
                </x-nav-link>
                <x-nav-link :href="route('drh.attestations.index')" :active="request()->routeIs('drh.attestations.*')">
                    {{ __('Attestations') }}
                </x-nav-link>
                <x-nav-link :href="route('drh.reports.index')" :active="request()->routeIs('drh.reports.*')">
                    {{ __('Rapports') }}
                </x-nav-link>
            @elseif ($user?->role === 'chef_departement')
                <x-nav-link :href="route('chef-departement.dashboard')" :active="request()->routeIs('chef-departement.*')">
                    {{ __('Tableau de bord') }}
                </x-nav-link>
                <x-nav-link :href="route('chef-departement.stages.index')" :active="request()->routeIs('chef-departement.stages.*')">
                    {{ __('Stages à encadrer') }}
                </x-nav-link>
            @elseif ($user?->role === 'admin')
                <x-nav-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.*')">
                    {{ __('Utilisateurs') }}
                </x-nav-link>
                        <x-nav-link :href="route('admin.services.index')" :active="request()->routeIs('admin.services.*')">
                            {{ __('Services') }}
                        </x-nav-link>
                        <x-nav-link :href="route('admin.encadreurs.index')" :active="request()->routeIs('admin.encadreurs.*')">
                            {{ __('Encadreurs') }}
                        </x-nav-link>
                        <x-nav-link :href="route('admin.logs.index')" :active="request()->routeIs('admin.logs.*')">
                            {{ __('Journal') }}
                        </x-nav-link>
                        <x-nav-link :href="route('admin.reports.index')" :active="request()->routeIs('admin.reports.*')">
                            {{ __('Rapports') }}
                        </x-nav-link>
                    @elseif ($user?->role === 'encadreur')
                        <x-nav-link :href="route('encadreur.stagiaires.index')" :active="request()->routeIs('encadreur.stagiaires.*')">
                            {{ __('Mes stagiaires') }}
                        </x-nav-link>
                    @endif
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6 gap-2">
                <x-dropdown align="right" width="96" contentClasses="py-2 bg-white">
                    <x-slot name="trigger">
                        <button class="relative inline-flex items-center justify-center rounded-md border border-gray-200 bg-white px-3 py-2 text-sm text-gray-600 transition-colors hover:bg-gray-50">
                            <span class="sr-only">Notifications</span>
                            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path d="M10 18a2 2 0 002-2H8a2 2 0 002 2zm6-6V9a6 6 0 10-12 0v3l-2 2v1h16v-1l-2-2z"/>
                            </svg>
                            @if ($unreadCount > 0)
                                <span class="absolute -right-1 -top-1 inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-rose-500 px-1 text-[10px] font-bold text-white">{{ $unreadCount }}</span>
                            @endif
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div class="flex items-center justify-between px-4 py-2">
                            <span class="text-xs font-semibold uppercase tracking-wide text-gray-400">Notifications</span>
                            <a href="{{ route('notifications.index') }}" class="text-xs font-semibold text-slate-900 hover:text-slate-700">
                                Voir tout
                            </a>
                        </div>

                        @forelse ($latestNotifications as $notification)
                            <a href="{{ route('notifications.read', $notification) }}" class="block px-4 py-3 hover:bg-gray-50">
                                <div class="flex items-start gap-3">
                                    <span class="mt-1 h-2.5 w-2.5 rounded-full {{ $notification->read_at ? 'bg-slate-300' : 'bg-cyan-500' }}"></span>
                                    <div class="min-w-0">
                                        <p class="text-sm font-semibold text-slate-900">{{ data_get($notification->data, 'title') }}</p>
                                        <p class="mt-1 text-xs text-slate-500">{{ data_get($notification->data, 'message') }}</p>
                                        <p class="mt-1 text-[11px] text-slate-400">{{ $notification->created_at->diffForHumans() }}</p>
                                    </div>
                                </div>
                            </a>
                        @empty
                            <div class="px-4 py-6 text-sm text-slate-500">
                                Aucune notification.
                            </div>
                        @endforelse
                    </x-slot>
                </x-dropdown>

                <x-dropdown align="right" width="48" contentClasses="py-1 bg-white">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center gap-3 rounded-md border border-transparent px-3 py-2 text-sm font-medium leading-4 text-gray-500 transition-colors duration-150 hover:text-gray-700 focus:outline-none">
                            <x-user-avatar :user="$user" size="h-8 w-8" textSize="text-xs" />
                            <div class="text-left">
                                <div class="font-semibold text-slate-700">{{ Auth::user()->name }}</div>
                                <div class="text-xs uppercase tracking-wide text-slate-400">{{ $roleLabel }}</div>
                            </div>

                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div class="px-4 py-2 text-xs uppercase tracking-wide text-gray-400">
                            {{ $roleLabel }}
                        </div>

                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center rounded-md p-2 text-gray-400 transition-colors duration-150 hover:bg-gray-100 hover:text-gray-500 focus:bg-gray-100 focus:text-gray-500 focus:outline-none">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden border-t border-gray-100 bg-white sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="$dashboardRoute" :active="request()->routeIs('admin.*', 'drh.*', 'encadreur.*', 'stagiaire.*', 'dashboard')">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>
            @if ($user?->role === 'stagiaire')
                <x-responsive-nav-link :href="$mainLinkRoute" :active="request()->routeIs('stagiaire.demandes.*')">
                    {{ __('Mes demandes') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="$profileRoute" :active="request()->routeIs('stagiaire.profil.*')">
                    {{ __('Mon profil') }}
                </x-responsive-nav-link>
            @elseif ($user?->role === 'drh')
                <x-responsive-nav-link :href="route('drh.demandes.index')" :active="request()->routeIs('drh.demandes.*')">
                    {{ __('Demandes de stage') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('drh.affectations.index')" :active="request()->routeIs('drh.affectations.*')">
                    {{ __('Affectations') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('drh.attestations.index')" :active="request()->routeIs('drh.attestations.*')">
                    {{ __('Attestations') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('drh.reports.index')" :active="request()->routeIs('drh.reports.*')">
                    {{ __('Rapports') }}
                </x-responsive-nav-link>
            @elseif ($user?->role === 'chef_departement')
                <x-responsive-nav-link :href="route('chef-departement.dashboard')" :active="request()->routeIs('chef-departement.*')">
                    {{ __('Tableau de bord') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('chef-departement.stages.index')" :active="request()->routeIs('chef-departement.stages.*')">
                    {{ __('Stages à encadrer') }}
                </x-responsive-nav-link>
            @elseif ($user?->role === 'admin')
                <x-responsive-nav-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.*')">
                    {{ __('Utilisateurs') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.services.index')" :active="request()->routeIs('admin.services.*')">
                    {{ __('Services') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.encadreurs.index')" :active="request()->routeIs('admin.encadreurs.*')">
                    {{ __('Encadreurs') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.logs.index')" :active="request()->routeIs('admin.logs.*')">
                    {{ __('Journal') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.reports.index')" :active="request()->routeIs('admin.reports.*')">
                    {{ __('Rapports') }}
                </x-responsive-nav-link>
            @elseif ($user?->role === 'encadreur')
                <x-responsive-nav-link :href="route('encadreur.stagiaires.index')" :active="request()->routeIs('encadreur.stagiaires.*')">
                    {{ __('Mes stagiaires') }}
                </x-responsive-nav-link>
            @endif
            <x-responsive-nav-link :href="route('notifications.index')" :active="request()->routeIs('notifications.*')">
                {{ __('Notifications') }}
            </x-responsive-nav-link>
        </div>

        <!-- Responsive Settings Options -->
            <div class="border-t border-gray-200 pt-4 pb-1">
                <div class="px-4">
                <div class="flex items-center gap-3">
                    <x-user-avatar :user="$user" size="h-10 w-10" textSize="text-sm" />
                    <div>
                        <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                        <div class="mt-1 text-xs uppercase tracking-wide text-gray-400">{{ $roleLabel }}</div>
                    </div>
                </div>
                <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
                </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('notifications.index')">
                    {{ __('Notifications') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
