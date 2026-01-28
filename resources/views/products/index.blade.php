@extends('layouts.app')

@section('title', 'Produits')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold text-[#1b1b18]">Produits</h1>
            <p class="mt-1 text-sm text-[#706f6c]">Gerez vos produits et services.</p>
        </div>
        <a href="{{ route('products.create') }}" class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-white bg-[#F53003] rounded-lg hover:bg-[#F53003]/90 transition-colors shadow-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Nouveau produit
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 rounded-lg p-4">
            <span class="text-green-800">{{ session('success') }}</span>
        </div>
    @endif

    <!-- Search -->
    <div class="bg-white rounded-xl border border-[#e3e3e0] p-4 shadow-sm">
        <form method="GET" action="{{ route('products.index') }}" class="flex flex-col sm:flex-row gap-4">
            <div class="flex-1 relative">
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Rechercher un produit..."
                    class="w-full pl-4 pr-4 py-2 rounded-lg border border-[#e3e3e0] focus:border-[#F53003] focus:ring-1 focus:ring-[#F53003]">
            </div>
            <button type="submit" class="px-4 py-2 bg-[#1b1b18] text-white text-sm font-medium rounded-lg hover:bg-[#1b1b18]/90 transition-colors">
                Rechercher
            </button>
        </form>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-xl border border-[#e3e3e0] shadow-sm overflow-hidden">
        @if($products->count() > 0)
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-[#f5f5f3]">
                        <th class="text-left text-xs font-medium text-[#706f6c] uppercase tracking-wider px-6 py-3">Produit</th>
                        <th class="text-right text-xs font-medium text-[#706f6c] uppercase tracking-wider px-6 py-3">Prix HT</th>
                        <th class="text-right text-xs font-medium text-[#706f6c] uppercase tracking-wider px-6 py-3">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#e3e3e0]">
                    @foreach($products as $product)
                    <tr class="hover:bg-[#f5f5f3]/50 transition-colors">
                        <td class="px-6 py-4">
                            <div>
                                <p class="text-sm font-medium text-[#1b1b18]">{{ $product->name }}</p>
                                @if($product->description)
                                <p class="text-xs text-[#706f6c] truncate max-w-xs">{{ $product->description }}</p>
                                @endif
                            </div>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <span class="text-sm font-medium text-[#1b1b18]">{{ number_format($product->unit_price, 0, ',', ' ') }} FCFA</span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('products.edit', $product) }}" class="p-1.5 rounded-lg hover:bg-[#f5f5f3] transition-colors" title="Modifier">
                                    <svg class="w-4 h-4 text-[#706f6c]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                    </svg>
                                </a>
                                <form action="{{ route('products.destroy', $product) }}" method="POST" class="inline" onsubmit="return confirm('Supprimer ce produit ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1.5 rounded-lg hover:bg-red-50 transition-colors" title="Supprimer">
                                        <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-[#e3e3e0]">
            {{ $products->links() }}
        </div>
        @else
        <div class="p-12 text-center">
            <h3 class="text-lg font-medium text-[#1b1b18]">Aucun produit</h3>
            <p class="mt-2 text-sm text-[#706f6c]">Commencez par ajouter votre premier produit.</p>
            <div class="mt-6">
                <a href="{{ route('products.create') }}" class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-white bg-[#F53003] rounded-lg hover:bg-[#F53003]/90 transition-colors">
                    Ajouter un produit
                </a>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
