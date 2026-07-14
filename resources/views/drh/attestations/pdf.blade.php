<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <style>
        @page { margin: 28px; }
        body { font-family: DejaVu Sans, sans-serif; color: #0f172a; line-height: 1.55; }
        .header { text-align: center; border-bottom: 2px solid #0f172a; padding-bottom: 14px; margin-bottom: 20px; }
        .logo { font-size: 20px; font-weight: 700; letter-spacing: 0.12em; }
        .subtitle { color: #64748b; font-size: 11px; }
        .title { text-align: center; margin: 28px 0 22px; font-size: 18px; font-weight: 700; text-transform: uppercase; }
        .content { font-size: 13px; text-align: justify; }
        .box { margin-top: 18px; padding: 14px; border: 1px solid #e2e8f0; border-radius: 12px; }
        .signature { margin-top: 48px; text-align: right; }
        .muted { color: #64748b; }
    </style>
</head>
<body>
@php
    $affectation = $attestation->affectation;
    $demande = $affectation?->demandeStage;
    $stagiaire = $demande?->user?->stagiaire;
@endphp

<div class="header">
    <div class="logo">IMF TUJENGE</div>
    <div class="subtitle">Institution de Microfinance</div>
</div>

<div class="title">Attestation de Stage</div>

<div class="content">
    Nous soussignés, IMF Tujenge, attestons que <strong>{{ $demande?->user?->name }}</strong>, étudiant(e) à
    <strong>{{ $stagiaire?->universite }}</strong>, a effectué un stage au sein du service
    <strong>{{ $affectation?->service?->nom }}</strong> sous l'encadrement de
    <strong>{{ $affectation?->encadreur?->user?->name }}</strong>.
</div>

<div class="box">
    <div><strong>Numéro d'attestation :</strong> {{ $attestation->numero }}</div>
    <div><strong>Université :</strong> {{ $stagiaire?->universite }}</div>
    <div><strong>Faculté :</strong> {{ $stagiaire?->faculte }}</div>
    <div><strong>Filière :</strong> {{ $stagiaire?->filiere }}</div>
    <div><strong>Période du stage :</strong> {{ $demande?->date_debut?->format('d/m/Y') }} au {{ $demande?->date_fin?->format('d/m/Y') }}</div>
    <div><strong>Service :</strong> {{ $affectation?->service?->nom }}</div>
    <div><strong>Encadreur :</strong> {{ $affectation?->encadreur?->user?->name }}</div>
    <div><strong>Date d'émission :</strong> {{ $attestation->date_emission->format('d/m/Y') }}</div>
</div>

<div class="content" style="margin-top: 18px;">
    La présente attestation est délivrée pour servir et valoir ce que de droit.
</div>

<div class="signature">
    <div class="muted">Fait à {{ config('app.name') }}, le {{ $attestation->date_emission->format('d/m/Y') }}</div>
    <div style="margin-top: 42px; font-weight: 700;">Le DRH</div>
    <div style="margin-top: 10px;">{{ $attestation->creePar?->name }}</div>
</div>
</body>
</html>
