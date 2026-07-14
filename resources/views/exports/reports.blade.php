@php
    $filters = $report['filters'];
    $kpis = $report['kpis'];
@endphp
<table>
    <tr>
        <td colspan="4"><strong>Rapport statistique Tujenge Stages</strong></td>
    </tr>
    <tr>
        <td>Année</td>
        <td>{{ $filters['year'] }}</td>
        <td>Mois</td>
        <td>{{ $filters['month'] ?? 'Tous' }}</td>
    </tr>
    <tr>
        <td>Service</td>
        <td>{{ collect($report['services'])->firstWhere('id', $filters['service_id'])?->nom ?? 'Tous' }}</td>
        <td>Université</td>
        <td>{{ $filters['universite'] ?? 'Toutes' }}</td>
    </tr>
</table>

<br>

<table>
    <tr>
        <td>Total demandes</td>
        <td>{{ $kpis['total_demandes'] }}</td>
        <td>Acceptées</td>
        <td>{{ $kpis['acceptes'] }}</td>
    </tr>
    <tr>
        <td>Refusées</td>
        <td>{{ $kpis['refusees'] }}</td>
        <td>En attente DRH</td>
        <td>{{ $kpis['en_attente_drh'] }}</td>
    </tr>
    <tr>
        <td>En attente DRH</td>
        <td>{{ $kpis['en_attente_drh'] }}</td>
        <td>Annulées DRH</td>
        <td>{{ $kpis['annulees_drh'] }}</td>
    </tr>
    <tr>
        <td>Stages en cours</td>
        <td>{{ $kpis['stages_en_cours'] }}</td>
        <td>Stages terminés</td>
        <td>{{ $kpis['stages_termines'] }}</td>
    </tr>
    <tr>
        <td>Stagiaires</td>
        <td>{{ $kpis['stagiaires'] }}</td>
        <td>Encadreurs</td>
        <td>{{ $kpis['encadreurs'] }}</td>
    </tr>
    <tr>
        <td>Durée moyenne</td>
        <td colspan="3">{{ $kpis['duree_moyenne'] }} jours</td>
    </tr>
</table>

<br>

<table>
    <thead>
        <tr>
            <th>Universite</th>
            <th>Total</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($report['by_university'] as $item)
            <tr>
                <td>{{ $item['label'] }}</td>
                <td>{{ $item['total'] }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

<br>

<table>
    <thead>
        <tr>
            <th>Filiere</th>
            <th>Total</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($report['by_filiere'] as $item)
            <tr>
                <td>{{ $item['label'] }}</td>
                <td>{{ $item['total'] }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

<br>

<table>
    <thead>
        <tr>
            <th>Service</th>
            <th>Total</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($report['by_service'] as $item)
            <tr>
                <td>{{ $item['label'] }}</td>
                <td>{{ $item['total'] }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

<br>

<table>
    <thead>
        <tr>
            <th>Statut</th>
            <th>Total</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($report['by_status'] as $item)
            <tr>
                <td>{{ $item['label'] }}</td>
                <td>{{ $item['total'] }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
