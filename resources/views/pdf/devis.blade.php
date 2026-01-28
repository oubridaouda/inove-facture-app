@extends('pdf.layout')

@section('title', 'Devis ' . $document->document_number)

@section('content')
<!-- Date et lieu -->
<div class="date-location">
    OUAGADOUGOU LE {{ strtoupper($document->document_date->translatedFormat('d/m/Y')) }}
</div>

<!-- Titre du document -->
<div class="document-title">
    DEVIS N°{{ $document->document_number }}
</div>

<!-- Objet -->
@if($document->notes)
<div class="info-line">
    <strong>Objet : {{ $document->notes }}</strong>
</div>
@endif

<!-- Client -->
<div class="client-info">
    <strong>Doit : {{ $client->name }}</strong>
</div>

<!-- Tableau des articles -->
@include('pdf._table')

<!-- Montant en lettres -->
<div class="amount-words">
    Arrêté le présent devis à la somme de : <strong>{{ $document->total_in_words }} ({{ number_format($document->total, 0, ',', ' ') }}) F CFA.</strong>
</div>

<!-- Section signature -->
<div class="signature-section">
    <div class="signature-title">Le responsable de développement</div>
    <div class="signature-name">{{ $company->manager_name ?? 'OUBRI DAOUDA' }}</div>
</div>
@endsection
