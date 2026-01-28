@extends('layouts.app')

@section('title', 'Nouveau produit')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-semibold text-[#1b1b18]">Nouveau produit</h1>
            <p class="mt-1 text-sm text-[#706f6c]">Ajoutez un produit ou service.</p>
        </div>
        <a href="{{ route('products.index') }}" class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-[#706f6c] bg-white border border-[#e3e3e0] rounded-lg hover:bg-[#f5f5f3] transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Retour
        </a>
    </div>

    <div class="bg-white rounded-xl border border-[#e3e3e0] shadow-sm">
        <form action="{{ route('products.store') }}" method="POST" class="p-6 space-y-6">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="name" class="block text-sm font-medium text-[#1b1b18] mb-1">Nom *</label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" required
                        class="w-full px-3 py-2 rounded-lg border border-[#e3e3e0] focus:border-[#F53003] focus:ring-1 focus:ring-[#F53003] @error('name') border-red-500 @enderror">
                    @error('name')<p class="mt-1 text-sm text-red-500">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="unit_price" class="block text-sm font-medium text-[#1b1b18] mb-1">Prix HT (FCFA) *</label>
                    <input type="number" step="1" name="unit_price" id="unit_price" value="{{ old('unit_price') }}" required min="0"
                        class="w-full px-3 py-2 rounded-lg border border-[#e3e3e0] focus:border-[#F53003] focus:ring-1 focus:ring-[#F53003] @error('unit_price') border-red-500 @enderror">
                    @error('unit_price')<p class="mt-1 text-sm text-red-500">{{ $message }}</p>@enderror
                </div>
                <div class="md:col-span-2">
                    <label for="description" class="block text-sm font-medium text-[#1b1b18] mb-1">Description</label>
                    <textarea name="description" id="description" rows="3"
                        class="w-full px-3 py-2 rounded-lg border border-[#e3e3e0] focus:border-[#F53003] focus:ring-1 focus:ring-[#F53003]">{{ old('description') }}</textarea>
                </div>
            </div>
            <div class="flex items-center justify-end gap-3 pt-4 border-t border-[#e3e3e0]">
                <a href="{{ route('products.index') }}" class="px-4 py-2 text-sm font-medium text-[#706f6c]">Annuler</a>
                <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-[#F53003] rounded-lg hover:bg-[#F53003]/90">
                    Enregistrer
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
