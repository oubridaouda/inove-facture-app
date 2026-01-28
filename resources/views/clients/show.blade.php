@extends('layouts.app')

@section('title', $client->name)

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold text-[#1b1b18]">{{ $client->name }}</h1>
            <p class="mt-1 text-sm text-[#706f6c]">{{ $client->email }}</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('clients.edit', $client) }}" class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-[#706f6c] bg-white border border-[#e3e3e0] rounded-lg hover:bg-[#f5f5f3] transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                </svg>
                Modifier
            </a>
            <a href="{{ route('documents.create', ['client_id' => $client->id]) }}" class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-white bg-[#F53003] rounded-lg hover:bg-[#F53003]/90 transition-colors shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Nouvelle facture
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 rounded-lg p-4">
            <span class="text-green-800">{{ session('success') }}</span>
        </div>
    @endif

    <!-- Stats -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-xl border border-[#e3e3e0] p-6 shadow-sm">
            <p class="text-sm font-medium text-[#706f6c]">Factures payees</p>
            <p class="mt-1 text-2xl font-semibold text-green-600">{{ $paidCount }}</p>
        </div>
        <div class="bg-white rounded-xl border border-[#e3e3e0] p-6 shadow-sm">
            <p class="text-sm font-medium text-[#706f6c]">En attente</p>
            <p class="mt-1 text-2xl font-semibold text-amber-600">{{ $pendingCount }}</p>
        </div>
        <div class="bg-white rounded-xl border border-[#e3e3e0] p-6 shadow-sm">
            <p class="text-sm font-medium text-[#706f6c]">Chiffre d'affaires</p>
            <p class="mt-1 text-2xl font-semibold text-[#1b1b18]">{{ number_format($totalRevenue, 0, ',', ' ') }} FCFA</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Info Client -->
        <div class="bg-white rounded-xl border border-[#e3e3e0] p-6 shadow-sm">
            <h2 class="text-lg font-semibold text-[#1b1b18] mb-4">Informations</h2>
            <dl class="space-y-3">
                @if($client->contact_name)
                <div>
                    <dt class="text-xs text-[#706f6c]">Contact</dt>
                    <dd class="text-sm text-[#1b1b18]">{{ $client->contact_name }}</dd>
                </div>
                @endif
                @if($client->phone)
                <div>
                    <dt class="text-xs text-[#706f6c]">Telephone</dt>
                    <dd class="text-sm text-[#1b1b18]">{{ $client->phone }}</dd>
                </div>
                @endif
                @if($client->address)
                <div>
                    <dt class="text-xs text-[#706f6c]">Adresse</dt>
                    <dd class="text-sm text-[#1b1b18]">
                        {{ $client->address }}<br>
                        {{ $client->postal_code }} {{ $client->city }}
                        @if($client->country)<br>{{ $client->country }}@endif
                    </dd>
                </div>
                @endif
                @if($client->siret)
                <div>
                    <dt class="text-xs text-[#706f6c]">SIRET</dt>
                    <dd class="text-sm text-[#1b1b18]">{{ $client->siret }}</dd>
                </div>
                @endif
                @if($client->tva_number)
                <div>
                    <dt class="text-xs text-[#706f6c]">TVA</dt>
                    <dd class="text-sm text-[#1b1b18]">{{ $client->tva_number }}</dd>
                </div>
                @endif
            </dl>
        </div>

        <!-- Documents recents -->
        <div class="lg:col-span-2 bg-white rounded-xl border border-[#e3e3e0] shadow-sm overflow-hidden">
            <div class="p-6 border-b border-[#e3e3e0]">
                <h2 class="text-lg font-semibold text-[#1b1b18]">Documents recents</h2>
            </div>
            @if($client->documents->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="bg-[#f5f5f3]">
                            <th class="text-left text-xs font-medium text-[#706f6c] uppercase px-6 py-3">Document</th>
                            <th class="text-left text-xs font-medium text-[#706f6c] uppercase px-6 py-3">Date</th>
                            <th class="text-left text-xs font-medium text-[#706f6c] uppercase px-6 py-3">Montant</th>
                            <th class="text-left text-xs font-medium text-[#706f6c] uppercase px-6 py-3">Statut</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#e3e3e0]">
                        @foreach($client->documents as $doc)
                        <tr class="hover:bg-[#f5f5f3]/50">
                            <td class="px-6 py-4">
                                <a href="{{ route('documents.show', $doc) }}" class="text-sm font-medium text-[#F53003] hover:underline">
                                    {{ $doc->document_number }}
                                </a>
                            </td>
                            <td class="px-6 py-4 text-sm text-[#706f6c]">{{ $doc->document_date->format('d/m/Y') }}</td>
                            <td class="px-6 py-4 text-sm font-medium text-[#1b1b18]">{{ $doc->formatted_total }}</td>
                            <td class="px-6 py-4">
                                <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium
                                    @if($doc->status === 'paid') bg-green-100 text-green-800
                                    @elseif($doc->status === 'sent') bg-blue-100 text-blue-800
                                    @else bg-gray-100 text-gray-800
                                    @endif">
                                    {{ $doc->status_label }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="p-8 text-center text-[#706f6c]">
                <p>Aucun document pour ce client.</p>
            </div>
            @endif
        </div>
    </div>

    <!-- Bouton retour -->
    <div>
        <a href="{{ route('clients.index') }}" class="inline-flex items-center gap-2 text-sm text-[#706f6c] hover:text-[#1b1b18]">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Retour a la liste
        </a>
    </div>
</div>
@endsection
