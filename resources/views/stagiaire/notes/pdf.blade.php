<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Notes du stagiaire</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #111827; font-size: 12px; }
        h1 { font-size: 18px; margin-bottom: 8px; }
        .meta { margin-bottom: 16px; color: #4b5563; }
        .note { border: 1px solid #e5e7eb; border-radius: 6px; padding: 10px; margin-bottom: 10px; }
        .note-date { font-size: 11px; color: #6b7280; margin-bottom: 6px; }
        .empty { color: #6b7280; font-style: italic; }
    </style>
</head>
<body>
    <h1>Notes de stage</h1>
    <div class="meta">
        <div><strong>Stagiaire :</strong> {{ $affectation->demandeStage?->user?->name ?? 'N/A' }}</div>
        <div><strong>Référence :</strong> {{ $affectation->demandeStage?->reference ?? 'N/A' }}</div>
        <div><strong>Service :</strong> {{ $affectation->service?->nom ?? 'N/A' }}</div>
        <div><strong>Encadreur :</strong> {{ $affectation->encadreur?->user?->name ?? 'N/A' }}</div>
        <div><strong>Généré le :</strong> {{ $generatedAt->format('d/m/Y H:i') }}</div>
    </div>

    @forelse ($notes as $note)
        <div class="note">
            <div class="note-date">{{ $note->created_at?->format('d/m/Y H:i') }}</div>
            <div>{{ $note->contenu }}</div>
        </div>
    @empty
        <p class="empty">Aucune note n’a encore été enregistrée.</p>
    @endforelse
</body>
</html>
