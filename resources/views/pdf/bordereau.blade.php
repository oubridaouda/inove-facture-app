@extends('pdf.layout')

@section('title', 'Bordereau de Livraison ' . $document->document_number)

@section('content')
<!-- Date et lieu -->
<div class="date-location">
    OUAGADOUGOU LE {{ strtoupper($document->document_date->translatedFormat('d/m/Y')) }}
</div>

<!-- Titre du document -->
<div class="document-title">
    BORDEREAU DE LIVRAISON
</div>

<!-- Client -->
<div class="client-info">
    <strong>Doit : {{ $client->name }}</strong>
</div>

<!-- Tableau des articles -->
@include('pdf._table')

<!-- Section signatures (double) -->
<table class="signature-double">
    <tr>
        <td class="left" style="text-decoration: underline;">Reception</td>
        <td class="right" style="text-decoration: underline;">Fournisseur</td>
    </tr>
</table>
@endsection
