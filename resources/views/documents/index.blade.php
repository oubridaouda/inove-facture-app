@extends('layouts.app')

@section('title', 'Documents')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold text-[#1b1b18]">Documents</h1>
            <p class="mt-1 text-sm text-[#706f6c]">Factures, devis et bordereaux.</p>
        </div>
        <a href="{{ route('documents.create') }}" class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-white bg-[#F53003] rounded-lg hover:bg-[#F53003]/90 transition-colors shadow-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Nouveau document
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 rounded-lg p-4">
            <span class="text-green-800">{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-50 border border-red-200 rounded-lg p-4">
            <span class="text-red-800">{{ session('error') }}</span>
        </div>
    @endif

    <!-- Filters -->
    <div class="bg-white rounded-xl border border-[#e3e3e0] p-4 shadow-sm">
        <form method="GET" action="{{ route('documents.index') }}" class="flex flex-col sm:flex-row gap-4">
            <div class="flex-1">
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Rechercher..."
                    class="w-full px-4 py-2 rounded-lg border border-[#e3e3e0] focus:border-[#F53003] focus:ring-1 focus:ring-[#F53003]">
            </div>
            <select name="type" class="px-4 py-2 rounded-lg border border-[#e3e3e0] focus:border-[#F53003] focus:ring-1 focus:ring-[#F53003]">
                <option value="">Tous les types</option>
                <option value="proforma" {{ request('type') == 'proforma' ? 'selected' : '' }}>Proforma</option>
                <option value="definitive" {{ request('type') == 'definitive' ? 'selected' : '' }}>Definitive</option>
                <option value="devis" {{ request('type') == 'devis' ? 'selected' : '' }}>Devis</option>
                <option value="bordereau" {{ request('type') == 'bordereau' ? 'selected' : '' }}>Bordereau</option>
            </select>
            <select name="status" class="px-4 py-2 rounded-lg border border-[#e3e3e0] focus:border-[#F53003] focus:ring-1 focus:ring-[#F53003]">
                <option value="">Tous les statuts</option>
                <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Brouillon</option>
                <option value="sent" {{ request('status') == 'sent' ? 'selected' : '' }}>Envoye</option>
                <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>Paye</option>
                <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Annule</option>
            </select>
            <button type="submit" class="px-4 py-2 bg-[#1b1b18] text-white text-sm font-medium rounded-lg hover:bg-[#1b1b18]/90 transition-colors">
                Filtrer
            </button>
        </form>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-xl border border-[#e3e3e0] shadow-sm overflow-hidden">
        @if($documents->count() > 0)
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-[#f5f5f3]">
                        <th class="text-left text-xs font-medium text-[#706f6c] uppercase tracking-wider px-6 py-3">Document</th>
                        <th class="text-left text-xs font-medium text-[#706f6c] uppercase tracking-wider px-6 py-3">Client</th>
                        <th class="text-left text-xs font-medium text-[#706f6c] uppercase tracking-wider px-6 py-3">Date</th>
                        <th class="text-right text-xs font-medium text-[#706f6c] uppercase tracking-wider px-6 py-3">Montant</th>
                        <th class="text-left text-xs font-medium text-[#706f6c] uppercase tracking-wider px-6 py-3">Statut</th>
                        <th class="text-right text-xs font-medium text-[#706f6c] uppercase tracking-wider px-6 py-3">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#e3e3e0]">
                    @foreach($documents as $document)
                    <tr class="hover:bg-[#f5f5f3]/50 transition-colors">
                        <td class="px-6 py-4">
                            <div>
                                <a href="{{ route('documents.show', $document) }}" class="text-sm font-medium text-[#F53003] hover:underline">
                                    {{ $document->document_number }}
                                </a>
                                <p class="text-xs text-[#706f6c]">{{ $document->type_label }}</p>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-sm text-[#1b1b18]">{{ $document->client->name ?? '-' }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-sm text-[#706f6c]">{{ $document->document_date->format('d/m/Y') }}</span>
                        </td>
                        <td class="px-6 py-4 text-right">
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
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $statusColors[$document->status] ?? 'bg-gray-100' }}">
                                {{ $document->status_label }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end gap-1">
                                <a href="{{ route('documents.show', $document) }}" class="p-1.5 rounded-lg hover:bg-[#f5f5f3]" title="Voir">
                                    <svg class="w-4 h-4 text-[#706f6c]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                    </svg>
                                </a>
                                <a href="{{ route('documents.pdf.preview', $document) }}" target="_blank" class="p-1.5 rounded-lg hover:bg-[#f5f5f3]" title="PDF">
                                    <svg class="w-4 h-4 text-[#706f6c]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                                    </svg>
                                </a>
                                <a href="{{ route('documents.edit', $document) }}" class="p-1.5 rounded-lg hover:bg-[#f5f5f3]" title="Modifier">
                                    <svg class="w-4 h-4 text-[#706f6c]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                    </svg>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-[#e3e3e0]">
            {{ $documents->links() }}
        </div>
        @else
        <div class="p-12 text-center">
            <h3 class="text-lg font-medium text-[#1b1b18]">Aucun document</h3>
            <p class="mt-2 text-sm text-[#706f6c]">Commencez par creer votre premier document.</p>
            <div class="mt-6">
                <a href="{{ route('documents.create') }}" class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-white bg-[#F53003] rounded-lg hover:bg-[#F53003]/90 transition-colors">
                    Creer un document
                </a>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
