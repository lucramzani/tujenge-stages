<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <style>
        @page { margin: 30px; }
        body { font-family: DejaVu Sans, sans-serif; color: #0f172a; font-size: 12px; }
        .header { text-align: center; margin-bottom: 20px; }
        .brand { font-size: 22px; font-weight: 700; letter-spacing: 0.08em; }
        .muted { color: #64748b; }
        .section { margin-top: 18px; }
        .card { border: 1px solid #e2e8f0; border-radius: 12px; padding: 14px; margin-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #e2e8f0; padding: 8px; text-align: left; }
        th { background: #f8fafc; }
        .grid { display: table; width: 100%; }
        .grid .cell { display: table-cell; width: 50%; vertical-align: top; padding-right: 8px; }
    </style>
</head>
<body>
@php
    $filters = $report['filters'];
    $kpis = $report['kpis'];
@endphp

<div class="header">
    <div class="brand">IMF TUJENGE</div>
    <div class="muted">Rapport statistique global</div>
</div>

<div class="card">
    <strong>Périmètre</strong><br>
    Année: {{ $filters['year'] }}<br>
    Mois: {{ $filters['month'] ?? 'Tous' }}<br>
    Service: {{ collect($report['services'])->firstWhere('id', $filters['service_id'])?->nom ?? 'Tous' }}<br>
    Université: {{ $filters['universite'] ?? 'Toutes' }}
</div>

<div class="grid section">
    <div class="cell">
        <div class="card"><strong>Total demandes:</strong> {{ $kpis['total_demandes'] }}</div>
        <div class="card"><strong>Acceptées:</strong> {{ $kpis['acceptes'] }}</div>
        <div class="card"><strong>Refusées:</strong> {{ $kpis['refusees'] }}</div>
        <div class="card"><strong>En attente DRH:</strong> {{ $kpis['en_attente_drh'] }}</div>
    </div>
    <div class="cell">
        <div class="card"><strong>Stages en cours:</strong> {{ $kpis['stages_en_cours'] }}</div>
        <div class="card"><strong>Stages terminés:</strong> {{ $kpis['stages_termines'] }}</div>
        <div class="card"><strong>Stagiaires:</strong> {{ $kpis['stagiaires'] }}</div>
        <div class="card"><strong>Encadreurs:</strong> {{ $kpis['encadreurs'] }}</div>
        <div class="card"><strong>En attente DRH:</strong> {{ $kpis['en_attente_drh'] }}</div>
        <div class="card"><strong>Annulées DRH:</strong> {{ $kpis['annulees_drh'] }}</div>
    </div>
</div>

<div class="section">
    <div class="card">
        <strong>Durée moyenne des stages:</strong> {{ $kpis['duree_moyenne'] }} jours
    </div>
</div>

<div class="section">
    <h3>Demandes par université</h3>
    <table>
        <thead>
            <tr><th>Université</th><th>Total</th></tr>
        </thead>
        <tbody>
            @foreach ($report['by_university'] as $item)
                <tr><td>{{ $item['label'] }}</td><td>{{ $item['total'] }}</td></tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="section">
    <h3>Demandes par filière</h3>
    <table>
        <thead>
            <tr><th>Filière</th><th>Total</th></tr>
        </thead>
        <tbody>
            @foreach ($report['by_filiere'] as $item)
                <tr><td>{{ $item['label'] }}</td><td>{{ $item['total'] }}</td></tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="section">
    <h3>Stages par service</h3>
    <table>
        <thead>
            <tr><th>Service</th><th>Total</th></tr>
        </thead>
        <tbody>
            @foreach ($report['by_service'] as $item)
                <tr><td>{{ $item['label'] }}</td><td>{{ $item['total'] }}</td></tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="section">
    <h3>Répartition par statut</h3>
    <table>
        <thead>
            <tr><th>Statut</th><th>Total</th></tr>
        </thead>
        <tbody>
            @foreach ($report['by_status'] as $item)
                <tr><td>{{ $item['label'] }}</td><td>{{ $item['total'] }}</td></tr>
            @endforeach
        </tbody>
    </table>
</div>
</body>
</html>
