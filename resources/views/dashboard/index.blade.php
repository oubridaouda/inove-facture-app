@extends('layouts.app')

@section('title', 'Tableau de bord')

@section('content')
<div class="space-y-6">
    <!-- Page header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold text-[#1b1b18]">Tableau de bord</h1>
            <p class="mt-1 text-sm text-[#706f6c]">Bienvenue ! Voici un apercu de votre activite.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('documents.create', ['type' => 'proforma']) }}" class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-white bg-[#F53003] rounded-lg hover:bg-[#F53003]/90 transition-colors shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Nouvelle facture
            </a>
        </div>
    </div>

    <!-- Stats cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-6">
        <!-- Total Revenue -->
        <div class="bg-white rounded-xl border border-[#e3e3e0] p-6 shadow-sm">
            <div class="flex items-center justify-between">
                <div class="w-12 h-12 bg-[#F53003]/10 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-[#F53003]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
            <div class="mt-4">
                <p class="text-sm font-medium text-[#706f6c]">Chiffre d'affaires</p>
                <p class="mt-1 text-2xl font-semibold text-[#1b1b18]">{{ number_format($stats['total_revenue'] ?? 0, 0, ',', ' ') }} FCFA</p>
            </div>
        </div>

        <!-- Invoices -->
        <div class="bg-white rounded-xl border border-[#e3e3e0] p-6 shadow-sm">
            <div class="flex items-center justify-between">
                <div class="w-12 h-12 bg-blue-500/10 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                </div>
            </div>
            <div class="mt-4">
                <p class="text-sm font-medium text-[#706f6c]">Documents ce mois</p>
                <p class="mt-1 text-2xl font-semibold text-[#1b1b18]">{{ $stats['monthly_invoices'] ?? 0 }}</p>
            </div>
        </div>

        <!-- Clients -->
        <div class="bg-white rounded-xl border border-[#e3e3e0] p-6 shadow-sm">
            <div class="flex items-center justify-between">
                <div class="w-12 h-12 bg-purple-500/10 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                </div>
            </div>
            <div class="mt-4">
                <p class="text-sm font-medium text-[#706f6c]">Nouveaux clients</p>
                <p class="mt-1 text-2xl font-semibold text-[#1b1b18]">{{ $stats['new_clients'] ?? 0 }}</p>
            </div>
        </div>

        <!-- Pending -->
        <div class="bg-white rounded-xl border border-[#e3e3e0] p-6 shadow-sm">
            <div class="flex items-center justify-between">
                <div class="w-12 h-12 bg-amber-500/10 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
            <div class="mt-4">
                <p class="text-sm font-medium text-[#706f6c]">En attente</p>
                <p class="mt-1 text-2xl font-semibold text-[#1b1b18]">{{ number_format($stats['pending_amount'] ?? 0, 0, ',', ' ') }} FCFA</p>
            </div>
        </div>
    </div>

    <!-- Invoice Status -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white rounded-xl border border-[#e3e3e0] p-6 shadow-sm">
            <h2 class="text-lg font-semibold text-[#1b1b18] mb-6">Statut des documents</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <!-- Draft -->
                <div class="text-center p-4 bg-gray-50 rounded-lg">
                    <div class="text-2xl font-bold text-gray-600">{{ $statusStats['draft'] ?? 0 }}</div>
                    <div class="text-sm text-[#706f6c]">Brouillons</div>
                </div>
                <!-- Sent -->
                <div class="text-center p-4 bg-blue-50 rounded-lg">
                    <div class="text-2xl font-bold text-blue-600">{{ $statusStats['sent'] ?? 0 }}</div>
                    <div class="text-sm text-[#706f6c]">Envoyes</div>
                </div>
                <!-- Paid -->
                <div class="text-center p-4 bg-green-50 rounded-lg">
                    <div class="text-2xl font-bold text-green-600">{{ $statusStats['paid'] ?? 0 }}</div>
                    <div class="text-sm text-[#706f6c]">Payes</div>
                </div>
                <!-- Cancelled -->
                <div class="text-center p-4 bg-red-50 rounded-lg">
                    <div class="text-2xl font-bold text-red-600">{{ $statusStats['cancelled'] ?? 0 }}</div>
                    <div class="text-sm text-[#706f6c]">Annules</div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="bg-white rounded-xl border border-[#e3e3e0] p-6 shadow-sm">
            <h2 class="text-lg font-semibold text-[#1b1b18] mb-4">Actions rapides</h2>
            <div class="space-y-3">
                <a href="{{ route('documents.create', ['type' => 'proforma']) }}" class="flex items-center gap-3 p-3 rounded-lg border border-[#e3e3e0] hover:border-[#F53003]/50 hover:bg-[#F53003]/5 transition-colors">
                    <div class="w-10 h-10 bg-[#F53003]/10 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-[#F53003]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-[#1b1b18]">Facture Proforma</p>
                        <p class="text-xs text-[#706f6c]">Creer une nouvelle proforma</p>
                    </div>
                </a>

                <a href="{{ route('documents.create', ['type' => 'devis']) }}" class="flex items-center gap-3 p-3 rounded-lg border border-[#e3e3e0] hover:border-blue-500/50 hover:bg-blue-50 transition-colors">
                    <div class="w-10 h-10 bg-blue-500/10 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-[#1b1b18]">Devis</p>
                        <p class="text-xs text-[#706f6c]">Creer un nouveau devis</p>
                    </div>
                </a>

                <a href="{{ route('clients.create') }}" class="flex items-center gap-3 p-3 rounded-lg border border-[#e3e3e0] hover:border-purple-500/50 hover:bg-purple-50 transition-colors">
                    <div class="w-10 h-10 bg-purple-500/10 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-[#1b1b18]">Nouveau client</p>
                        <p class="text-xs text-[#706f6c]">Ajouter un client</p>
                    </div>
                </a>
            </div>
        </div>
    </div>

    <!-- Recent Documents Table -->
    <div class="bg-white rounded-xl border border-[#e3e3e0] shadow-sm overflow-hidden">
        <div class="flex items-center justify-between p-6 border-b border-[#e3e3e0]">
            <div>
                <h2 class="text-lg font-semibold text-[#1b1b18]">Documents recents</h2>
                <p class="text-sm text-[#706f6c]">Les 5 derniers documents</p>
            </div>
            <a href="{{ route('documents.index') }}" class="text-sm font-medium text-[#F53003] hover:text-[#F53003]/80 transition-colors">
                Voir tout
            </a>
        </div>

        @if($recentDocuments->count() > 0)
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-[#f5f5f3]">
                        <th class="text-left text-xs font-medium text-[#706f6c] uppercase tracking-wider px-6 py-3">Document</th>
                        <th class="text-left text-xs font-medium text-[#706f6c] uppercase tracking-wider px-6 py-3">Client</th>
                        <th class="text-left text-xs font-medium text-[#706f6c] uppercase tracking-wider px-6 py-3">Date</th>
                        <th class="text-left text-xs font-medium text-[#706f6c] uppercase tracking-wider px-6 py-3">Montant</th>
                        <th class="text-left text-xs font-medium text-[#706f6c] uppercase tracking-wider px-6 py-3">Statut</th>
                        <th class="text-right text-xs font-medium text-[#706f6c] uppercase tracking-wider px-6 py-3">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#e3e3e0]">
                    @foreach($recentDocuments as $document)
                    <tr class="hover:bg-[#f5f5f3]/50 transition-colors">
                        <td class="px-6 py-4">
                            <div>
                                <span class="text-sm font-medium text-[#1b1b18]">{{ $document->document_number }}</span>
                                <p class="text-xs text-[#706f6c]">{{ $document->type_label }}</p>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-sm text-[#1b1b18]">{{ $document->client->name ?? 'N/A' }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-sm text-[#706f6c]">{{ $document->document_date->format('d/m/Y') }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-sm font-medium text-[#1b1b18]">{{ $document->formatted_total }}</span>
                        </td>
                        <td class="px-6 py-4">
                            @php
                                $statusColors = [
                                    'draft' => 'bg-gray-100 text-gray-800',
                                    'sent' => 'bg-blue-100 text-blue-800',
                                    'paid' => 'bg-green-100 text-green-800',
                                    'cancelled' => 'bg-red-100 text-red-800',
                                ];
                            @endphp
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $statusColors[$document->status] ?? 'bg-gray-100 text-gray-800' }}">
                                {{ $document->status_label }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('documents.show', $document) }}" class="p-1.5 rounded-lg hover:bg-[#f5f5f3] transition-colors" title="Voir">
                                    <svg class="w-4 h-4 text-[#706f6c]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                    </svg>
                                </a>
                                <a href="{{ route('documents.pdf.preview', $document) }}" target="_blank" class="p-1.5 rounded-lg hover:bg-[#f5f5f3] transition-colors" title="PDF">
                                    <svg class="w-4 h-4 text-[#706f6c]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                                    </svg>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="p-12 text-center">
            <svg class="mx-auto h-12 w-12 text-[#706f6c]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
            </svg>
            <h3 class="mt-4 text-lg font-medium text-[#1b1b18]">Aucun document</h3>
            <p class="mt-2 text-sm text-[#706f6c]">Commencez par creer votre premiere facture.</p>
            <div class="mt-6">
                <a href="{{ route('documents.create') }}" class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-white bg-[#F53003] rounded-lg hover:bg-[#F53003]/90 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Creer un document
                </a>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
