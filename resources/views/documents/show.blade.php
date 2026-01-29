@extends('layouts.app')

@section('title', $document->document_number)

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold text-[#1b1b18]">{{ $document->type_label }}</h1>
            <p class="mt-1 text-sm text-[#706f6c]">{{ $document->document_number }}</p>
        </div>
        <div class="flex items-center gap-2">
            <button type="button" onclick="document.getElementById('pdf-preview-section').classList.toggle('hidden')"
                class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                </svg>
                Visualiser
            </button>
            <a href="{{ route('documents.pdf.download', $document) }}"
                class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-lg hover:bg-red-700 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                Telecharger PDF
            </a>
            <a href="{{ route('documents.docx.download', $document) }}"
                class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-900 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                Telecharger DOCX
            </a>
            @if($document->document_type === 'proforma' && $document->status !== 'cancelled')
                <form action="{{ route('documents.convert', $document) }}" method="POST" class="inline"
                    onsubmit="return confirm('Convertir en facture definitive ?');">
                    @csrf
                    <button type="submit"
                        class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-white bg-amber-600 rounded-lg hover:bg-amber-700 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Convertir en definitive
                    </button>
                </form>
            @endif
            <a href="{{ route('documents.edit', $document) }}"
                class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-white bg-[#F53003] rounded-lg hover:bg-[#F53003]/90 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                </svg>
                Modifier
            </a>
            <a href="{{ route('documents.index') }}"
                class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-[#1b1b18] bg-white border border-[#e3e3e0] rounded-lg hover:bg-[#f5f5f3] transition-colors">
                Retour
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 rounded-lg p-4">
            <span class="text-green-800">{{ session('success') }}</span>
        </div>
    @endif

    <!-- Apercu PDF -->
    <div id="pdf-preview-section" class="hidden">
        <div class="bg-white rounded-xl border border-[#e3e3e0] shadow-sm overflow-hidden">
            <div class="flex items-center justify-between p-4 border-b border-[#e3e3e0] bg-[#f5f5f3]">
                <h3 class="text-sm font-medium text-[#1b1b18]">Apercu du document</h3>
                <div class="flex items-center gap-2">
                    <a href="{{ route('documents.pdf.preview', $document) }}" target="_blank"
                        class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-medium text-[#706f6c] bg-white border border-[#e3e3e0] rounded-lg hover:bg-[#f5f5f3] transition-colors">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                        </svg>
                        Ouvrir dans un nouvel onglet
                    </a>
                    <button type="button" onclick="document.getElementById('pdf-preview-section').classList.add('hidden')"
                        class="p-1.5 text-[#706f6c] hover:text-[#1b1b18] rounded-lg hover:bg-white transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
            </div>
            <iframe src="{{ route('documents.pdf.preview', $document) }}" class="w-full border-0" style="height: 80vh;"></iframe>
        </div>
    </div>

    <!-- Document -->
    <div class="bg-white rounded-xl border border-[#e3e3e0] shadow-sm overflow-hidden">
        <!-- En-tete document -->
        <div class="p-6 border-b border-[#e3e3e0]">
            <div class="flex justify-between items-start">
                <div>
                    @php
                        $typeColors = [
                            'proforma' => 'bg-blue-100 text-blue-800',
                            'definitive' => 'bg-green-100 text-green-800',
                            'devis' => 'bg-purple-100 text-purple-800',
                            'bordereau' => 'bg-orange-100 text-orange-800',
                        ];
                    @endphp
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $typeColors[$document->document_type] ?? 'bg-gray-100 text-gray-800' }}">
                        {{ $document->type_label }}
                    </span>
                    <h3 class="mt-2 text-2xl font-bold text-[#1b1b18]">{{ $document->document_number }}</h3>
                    <p class="text-[#706f6c]">Date: {{ $document->document_date_formatted }}</p>
                </div>
                <div class="text-right">
                    @php
                        $statusColors = [
                            'draft' => 'bg-gray-100 text-gray-800',
                            'sent' => 'bg-blue-100 text-blue-800',
                            'paid' => 'bg-green-100 text-green-800',
                            'cancelled' => 'bg-red-100 text-red-800',
                        ];
                    @endphp
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $statusColors[$document->status] ?? 'bg-gray-100 text-gray-800' }}">
                        {{ $document->status_label }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Infos client -->
        <div class="p-6 border-b border-[#e3e3e0] bg-[#f5f5f3]">
            <h4 class="text-xs font-medium text-[#706f6c] uppercase tracking-wider mb-2">Client</h4>
            <p class="text-lg font-semibold text-[#1b1b18]">{{ $document->client->name }}</p>
            @if($document->client->email)
                <p class="text-[#706f6c]">{{ $document->client->email }}</p>
            @endif
            @if($document->client->phone)
                <p class="text-[#706f6c]">{{ $document->client->phone }}</p>
            @endif
            @if($document->client->address)
                <p class="text-[#706f6c]">{{ $document->client->address }}</p>
            @endif
        </div>

        <!-- Articles -->
        <div class="p-6">
            <h4 class="text-xs font-medium text-[#706f6c] uppercase tracking-wider mb-4">Articles</h4>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-[#e3e3e0]">
                    <thead class="bg-[#f5f5f3]">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-[#706f6c] uppercase">N</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-[#706f6c] uppercase">Designation</th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-[#706f6c] uppercase">Qte</th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-[#706f6c] uppercase">Prix unit.</th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-[#706f6c] uppercase">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#e3e3e0]">
                        @foreach($document->items as $index => $item)
                            <tr>
                                <td class="px-4 py-3 text-sm text-[#706f6c]">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</td>
                                <td class="px-4 py-3 text-sm text-[#1b1b18]">{{ $item->description }}</td>
                                <td class="px-4 py-3 text-sm text-[#1b1b18] text-right">{{ $item->quantity }}</td>
                                <td class="px-4 py-3 text-sm text-[#1b1b18] text-right">{{ number_format($item->unit_price, 0, ',', ' ') }} FCFA</td>
                                <td class="px-4 py-3 text-sm font-medium text-[#1b1b18] text-right">{{ number_format($item->total, 0, ',', ' ') }} FCFA</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Totaux -->
            <div class="mt-6 flex justify-end">
                <div class="w-64 space-y-2">
                    <div class="flex justify-between text-sm">
                        <span class="text-[#706f6c]">Sous-total</span>
                        <span class="text-[#1b1b18]">{{ number_format($document->subtotal, 0, ',', ' ') }} FCFA</span>
                    </div>
                    @if($document->tax > 0)
                        <div class="flex justify-between text-sm">
                            <span class="text-[#706f6c]">TVA</span>
                            <span class="text-[#1b1b18]">{{ number_format($document->tax, 0, ',', ' ') }} FCFA</span>
                        </div>
                    @endif
                    <div class="flex justify-between text-lg font-bold pt-2 border-t border-[#e3e3e0]">
                        <span class="text-[#1b1b18]">Total</span>
                        <span class="text-[#F53003]">{{ number_format($document->total, 0, ',', ' ') }} FCFA</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Notes -->
        @if($document->notes)
            <div class="p-6 border-t border-[#e3e3e0] bg-[#f5f5f3]">
                <h4 class="text-xs font-medium text-[#706f6c] uppercase tracking-wider mb-2">Notes</h4>
                <p class="text-[#1b1b18] whitespace-pre-line">{{ $document->notes }}</p>
            </div>
        @endif

        <!-- Actions -->
        <div class="p-6 border-t border-[#e3e3e0] flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div class="text-sm text-[#706f6c]">
                Cree le {{ $document->created_at->format('d/m/Y H:i') }}
                @if($document->creator)
                    par {{ $document->creator->name }}
                @endif
            </div>
            <div class="flex gap-2">
                @if($document->document_type === 'proforma' && $document->status !== 'cancelled')
                    <form action="{{ route('documents.convert', $document) }}" method="POST"
                        onsubmit="return confirm('Convertir en facture definitive ?');">
                        @csrf
                        <button type="submit"
                            class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-white bg-green-600 rounded-lg hover:bg-green-700 transition-colors">
                            Convertir en definitive
                        </button>
                    </form>
                @endif
                <form action="{{ route('documents.duplicate', $document) }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-[#1b1b18] bg-white border border-[#e3e3e0] rounded-lg hover:bg-[#f5f5f3] transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                        </svg>
                        Dupliquer
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
