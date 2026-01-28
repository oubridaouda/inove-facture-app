@extends('pdf.layout')

@section('title', 'Facture Definitive ' . $document->document_number)

@section('content')
<!-- Date et lieu -->
<div class="date-location">
    OUAGADOUGOU LE {{ strtoupper($document->document_date->translatedFormat('d/m/Y')) }}
</div>

<!-- Titre du document -->
<div class="document-title">
    FACTURE DEFINITIVE N°{{ $document->document_number }}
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

<!-- Tableau des produits -->
@include('pdf._table')

<!-- Montant en lettres -->
<p class="amount-words">
    Arrêté la présente facture définitive à la somme de : <strong>{{ $document->total_in_words }} ({{ number_format($document->total, 0, ',', ' ') }}) F CFA.</strong>
</p>

<!-- Signature -->
<div class="signature-section">
    <p class="signature-title">Le responsable de développement</p>
    <p class="signature-name">{{ $company->manager_name ?? 'OUBRI DAOUDA' }}</p>
</div>
@endsection
