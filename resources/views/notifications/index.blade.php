<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h2 class="text-xl font-semibold leading-tight text-gray-900">
                    Notifications
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Consulte les dernières alertes liées à ton espace Tujenge Stages.
                </p>
            </div>
            <form method="POST" action="{{ route('notifications.read-all') }}">
                @csrf
                @method('PATCH')
                <x-secondary-button type="submit">
                    Tout marquer comme lu
                </x-secondary-button>
            </form>
        </div>
    </x-slot>

    <div class="bg-slate-50 py-10">
        <div class="mx-auto max-w-4xl space-y-4 px-4 sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                    {{ session('status') }}
                </div>
            @endif

            <div class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-200">
                <div class="divide-y divide-slate-100">
                    @forelse ($notifications as $notification)
                        @php
                            $level = data_get($notification->data, 'level', 'info');
                            $levelStyles = match ($level) {
                                'success' => 'bg-emerald-100 text-emerald-800',
                                'warning' => 'bg-amber-100 text-amber-800',
                                'danger' => 'bg-rose-100 text-rose-800',
                                default => 'bg-sky-100 text-sky-800',
                            };
                        @endphp
                        <a href="{{ route('notifications.read', $notification) }}" class="block p-5 hover:bg-slate-50">
                            <div class="flex items-start gap-4">
                                <div class="mt-1 h-3 w-3 rounded-full {{ $notification->read_at ? 'bg-slate-300' : 'bg-cyan-500' }}"></div>
                                <div class="min-w-0 flex-1">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <h3 class="text-sm font-semibold text-slate-900">
                                            {{ data_get($notification->data, 'title') }}
                                        </h3>
                                        <span class="rounded-full px-2.5 py-0.5 text-[11px] font-semibold uppercase tracking-wide {{ $levelStyles }}">
                                            {{ $level }}
                                        </span>
                                    </div>
                                    <p class="mt-2 text-sm text-slate-600">
                                        {{ data_get($notification->data, 'message') }}
                                    </p>
                                    <p class="mt-2 text-xs text-slate-400">
                                        {{ $notification->created_at->format('d/m/Y H:i') }}
                                    </p>
                                </div>
                            </div>
                        </a>
                    @empty
                        <div class="p-8 text-center text-sm text-slate-500">
                            Aucune notification pour le moment.
                        </div>
                    @endforelse
                </div>
            </div>

            <div>
                {{ $notifications->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
