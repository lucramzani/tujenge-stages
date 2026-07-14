<x-app-layout>
    @php
        $filters = $report['filters'];
        $kpis = $report['kpis'];
        $routeBase = $routePrefix.'.reports.';
        $universities = $report['universities'];
        $services = $report['services'];
    @endphp

    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h2 class="text-xl font-semibold leading-tight text-gray-900">
                    Rapports et statistiques
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Tableau de bord analytique pour le pilotage des demandes, stages et encadreurs.
                </p>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route($routeBase.'export.pdf', request()->query()) }}" class="inline-flex items-center rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">
                    Export PDF
                </a>
            </div>
        </div>
    </x-slot>

    <div class="bg-slate-50 py-10">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            <section class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                <form method="GET" class="grid gap-4 md:grid-cols-2 xl:grid-cols-5">
                    <div>
                        <label class="mb-1 block text-sm font-medium text-slate-700">Année</label>
                        <input type="number" name="year" value="{{ $filters['year'] }}" class="w-full rounded-md border-slate-300 shadow-sm focus:border-slate-900 focus:ring-slate-900">
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-medium text-slate-700">Mois</label>
                        <select name="month" class="w-full rounded-md border-slate-300 shadow-sm focus:border-slate-900 focus:ring-slate-900">
                            <option value="">Tous</option>
                            @foreach (range(1, 12) as $month)
                                <option value="{{ $month }}" @selected((string) $filters['month'] === (string) $month)>
                                    {{ \Illuminate\Support\Carbon::create()->month($month)->locale('fr')->translatedFormat('F') }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-medium text-slate-700">Service</label>
                        <select name="service_id" class="w-full rounded-md border-slate-300 shadow-sm focus:border-slate-900 focus:ring-slate-900">
                            <option value="">Tous</option>
                            @foreach ($services as $service)
                                <option value="{{ $service->id }}" @selected((string) $filters['service_id'] === (string) $service->id)>{{ $service->nom }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-medium text-slate-700">Université</label>
                        <select name="universite" class="w-full rounded-md border-slate-300 shadow-sm focus:border-slate-900 focus:ring-slate-900">
                            <option value="">Toutes</option>
                            @foreach ($universities as $universite)
                                <option value="{{ $universite }}" @selected((string) $filters['universite'] === (string) $universite)>{{ $universite }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex items-end gap-3">
                        <button type="submit" class="inline-flex w-full items-center justify-center rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">
                            Filtrer
                        </button>
                    </div>
                </form>
            </section>

            <section class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
                @foreach ([
                    ['label' => 'Total demandes', 'value' => $kpis['total_demandes'], 'color' => 'text-slate-900'],
                    ['label' => 'Acceptées', 'value' => $kpis['acceptes'], 'color' => 'text-emerald-700'],
                    ['label' => 'Refusées', 'value' => $kpis['refusees'], 'color' => 'text-rose-700'],
                    ['label' => 'En attente DRH', 'value' => $kpis['en_attente_drh'], 'color' => 'text-violet-700'],
                    ['label' => 'Annulées DRH', 'value' => $kpis['annulees_drh'], 'color' => 'text-slate-700'],
                    ['label' => 'Stages en cours', 'value' => $kpis['stages_en_cours'], 'color' => 'text-blue-700'],
                    ['label' => 'Stages terminés', 'value' => $kpis['stages_termines'], 'color' => 'text-indigo-700'],
                    ['label' => 'Stagiaires', 'value' => $kpis['stagiaires'], 'color' => 'text-slate-900'],
                    ['label' => 'Encadreurs', 'value' => $kpis['encadreurs'], 'color' => 'text-slate-900'],
                ] as $item)
                    <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                        <p class="text-sm font-medium text-slate-500">{{ $item['label'] }}</p>
                        <p class="mt-3 text-3xl font-semibold {{ $item['color'] }}">{{ $item['value'] }}</p>
                    </div>
                @endforeach
            </section>

            <section class="grid gap-6 xl:grid-cols-[1.2fr,0.8fr]">
                <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-base font-semibold text-slate-900">Évolution mensuelle des demandes</h3>
                            <p class="mt-1 text-sm text-slate-500">Nombre de demandes déposées par mois sur l'année sélectionnée.</p>
                        </div>
                    </div>
                    <div class="mt-6">
                        <canvas id="monthlyChart" height="120"></canvas>
                    </div>
                </div>

                <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <h3 class="text-base font-semibold text-slate-900">Répartition des statuts</h3>
                    <div class="mt-6">
                        <canvas id="statusChart" height="220"></canvas>
                    </div>
                </div>
            </section>

            <section class="grid gap-6 lg:grid-cols-2">
                <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <h3 class="text-base font-semibold text-slate-900">Demandes par université</h3>
                    <div class="mt-6">
                        <canvas id="universityChart" height="220"></canvas>
                    </div>
                </div>

                <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <h3 class="text-base font-semibold text-slate-900">Stages par service</h3>
                    <div class="mt-6">
                        <canvas id="serviceChart" height="220"></canvas>
                    </div>
                </div>
            </section>

            <section class="grid gap-6 lg:grid-cols-[0.95fr,1.05fr]">
                <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <h3 class="text-base font-semibold text-slate-900">Charge des encadreurs</h3>
                    <p class="mt-1 text-sm text-slate-500">Nombre de stagiaires affectés par encadreur.</p>

                    <div class="mt-6 space-y-4">
                        @forelse ($report['encadreurs_load'] as $encadreur)
                            <div class="rounded-2xl border border-slate-200 p-4">
                                <div class="flex items-start justify-between gap-4">
                                    <div>
                                        <p class="text-sm font-semibold text-slate-900">{{ $encadreur['name'] }}</p>
                                        <p class="mt-1 text-xs text-slate-500">{{ $encadreur['service'] }}</p>
                                        <p class="mt-1 text-xs text-slate-500">{{ $encadreur['specialite'] }}</p>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-sm font-semibold text-slate-900">{{ $encadreur['affectations_count'] }} / {{ $encadreur['capacite_max'] }}</p>
                                        <p class="text-xs text-slate-500">{{ $encadreur['taux'] }}%</p>
                                    </div>
                                </div>
                                <div class="mt-3 h-2 rounded-full bg-slate-100">
                                    <div class="h-2 rounded-full bg-slate-900" style="width: {{ min(100, $encadreur['taux']) }}%"></div>
                                </div>
                            </div>
                        @empty
                            <p class="text-sm text-slate-500">Aucune donnée disponible.</p>
                        @endforelse
                    </div>
                </div>

                <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <h3 class="text-base font-semibold text-slate-900">Indicateurs avancés</h3>
                    <div class="mt-6 grid gap-4 md:grid-cols-2">
                        <div class="rounded-2xl bg-slate-50 p-4">
                            <p class="text-sm text-slate-500">Durée moyenne des stages</p>
                            <p class="mt-2 text-2xl font-semibold text-slate-900">{{ $kpis['duree_moyenne'] }} jours</p>
                        </div>
                        <div class="rounded-2xl bg-slate-50 p-4">
                            <p class="text-sm text-slate-500">Périmètre</p>
                            <p class="mt-2 text-sm font-semibold text-slate-900">Année {{ $filters['year'] }}</p>
                            <p class="mt-1 text-xs text-slate-500">
                                @if ($filters['month'])
                                    Mois sélectionné: {{ \Illuminate\Support\Carbon::create()->month($filters['month'])->locale('fr')->translatedFormat('F') }}
                                @else
                                    Tous les mois
                                @endif
                            </p>
                        </div>
                    </div>

                    <div class="mt-6 overflow-hidden rounded-2xl border border-slate-200">
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-slate-200">
                                <thead class="bg-slate-50">
                                    <tr>
                                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Statut</th>
                                        <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">Total</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 bg-white">
                                    @foreach ($report['by_status'] as $item)
                                        <tr>
                                            <td class="px-4 py-3 text-sm text-slate-700">{{ $item['label'] }}</td>
                                            <td class="px-4 py-3 text-right text-sm font-semibold text-slate-900">{{ $item['total'] }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            const monthlyData = @json($report['monthly_evolution']);
            const universityData = @json($report['by_university']);
            const serviceData = @json($report['by_service']);
            const statusData = @json($report['by_status']);

            const palette = ['#0f172a', '#2563eb', '#7c3aed', '#10b981', '#f59e0b', '#ef4444', '#14b8a6', '#64748b'];

            new Chart(document.getElementById('monthlyChart'), {
                type: 'line',
                data: {
                    labels: monthlyData.labels,
                    datasets: [{
                        label: 'Demandes',
                        data: monthlyData.totals,
                        borderColor: '#0f172a',
                        backgroundColor: 'rgba(15, 23, 42, 0.08)',
                        tension: 0.35,
                        fill: true,
                    }],
                },
                options: { responsive: true, plugins: { legend: { display: false } } }
            });

            new Chart(document.getElementById('statusChart'), {
                type: 'doughnut',
                data: {
                    labels: statusData.map(item => item.label),
                    datasets: [{
                        data: statusData.map(item => item.total),
                        backgroundColor: palette,
                    }],
                },
                options: { responsive: true }
            });

            new Chart(document.getElementById('universityChart'), {
                type: 'bar',
                data: {
                    labels: universityData.map(item => item.label),
                    datasets: [{
                        label: 'Demandes',
                        data: universityData.map(item => item.total),
                        backgroundColor: '#2563eb',
                    }],
                },
                options: {
                    responsive: true,
                    indexAxis: 'y',
                    plugins: { legend: { display: false } },
                }
            });

            new Chart(document.getElementById('serviceChart'), {
                type: 'bar',
                data: {
                    labels: serviceData.map(item => item.label),
                    datasets: [{
                        label: 'Stages',
                        data: serviceData.map(item => item.total),
                        backgroundColor: '#0f172a',
                    }],
                },
                options: {
                    responsive: true,
                    plugins: { legend: { display: false } },
                }
            });
        </script>
    @endpush
</x-app-layout>
