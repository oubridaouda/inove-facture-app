@extends('layouts.app')

@section('title', 'Modifier ' . $client->name)

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-semibold text-[#1b1b18]">Modifier le client</h1>
            <p class="mt-1 text-sm text-[#706f6c]">{{ $client->name }}</p>
        </div>
        <a href="{{ route('clients.show', $client) }}" class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-[#706f6c] bg-white border border-[#e3e3e0] rounded-lg hover:bg-[#f5f5f3] transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Retour
        </a>
    </div>

    <!-- Form -->
    <div class="bg-white rounded-xl border border-[#e3e3e0] shadow-sm">
        <form action="{{ route('clients.update', $client) }}" method="POST" class="p-6 space-y-6">
            @csrf
            @method('PUT')

            <!-- Informations principales -->
            <div>
                <h3 class="text-lg font-medium text-[#1b1b18] mb-4 pb-2 border-b border-[#e3e3e0]">Informations principales</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="name" class="block text-sm font-medium text-[#1b1b18] mb-1">Nom / Raison sociale *</label>
                        <input type="text" name="name" id="name" value="{{ old('name', $client->name) }}" required
                            class="w-full px-3 py-2 rounded-lg border border-[#e3e3e0] focus:border-[#F53003] focus:ring-1 focus:ring-[#F53003] @error('name') border-red-500 @enderror">
                        @error('name')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="contact_name" class="block text-sm font-medium text-[#1b1b18] mb-1">Nom du contact</label>
                        <input type="text" name="contact_name" id="contact_name" value="{{ old('contact_name', $client->contact_name) }}"
                            class="w-full px-3 py-2 rounded-lg border border-[#e3e3e0] focus:border-[#F53003] focus:ring-1 focus:ring-[#F53003]">
                    </div>
                    <div>
                        <label for="email" class="block text-sm font-medium text-[#1b1b18] mb-1">Email</label>
                        <input type="email" name="email" id="email" value="{{ old('email', $client->email) }}"
                            class="w-full px-3 py-2 rounded-lg border border-[#e3e3e0] focus:border-[#F53003] focus:ring-1 focus:ring-[#F53003] @error('email') border-red-500 @enderror">
                        @error('email')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="phone" class="block text-sm font-medium text-[#1b1b18] mb-1">Telephone</label>
                        <input type="text" name="phone" id="phone" value="{{ old('phone', $client->phone) }}"
                            class="w-full px-3 py-2 rounded-lg border border-[#e3e3e0] focus:border-[#F53003] focus:ring-1 focus:ring-[#F53003]">
                    </div>
                </div>
            </div>

            <!-- Adresse -->
            <div>
                <h3 class="text-lg font-medium text-[#1b1b18] mb-4 pb-2 border-b border-[#e3e3e0]">Adresse</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="md:col-span-2">
                        <label for="address" class="block text-sm font-medium text-[#1b1b18] mb-1">Adresse</label>
                        <input type="text" name="address" id="address" value="{{ old('address', $client->address) }}"
                            class="w-full px-3 py-2 rounded-lg border border-[#e3e3e0] focus:border-[#F53003] focus:ring-1 focus:ring-[#F53003]">
                    </div>
                    <div>
                        <label for="postal_code" class="block text-sm font-medium text-[#1b1b18] mb-1">Code postal</label>
                        <input type="text" name="postal_code" id="postal_code" value="{{ old('postal_code', $client->postal_code) }}"
                            class="w-full px-3 py-2 rounded-lg border border-[#e3e3e0] focus:border-[#F53003] focus:ring-1 focus:ring-[#F53003]">
                    </div>
                    <div>
                        <label for="city" class="block text-sm font-medium text-[#1b1b18] mb-1">Ville</label>
                        <input type="text" name="city" id="city" value="{{ old('city', $client->city) }}"
                            class="w-full px-3 py-2 rounded-lg border border-[#e3e3e0] focus:border-[#F53003] focus:ring-1 focus:ring-[#F53003]">
                    </div>
                    <div>
                        <label for="country" class="block text-sm font-medium text-[#1b1b18] mb-1">Pays</label>
                        <input type="text" name="country" id="country" value="{{ old('country', $client->country) }}"
                            class="w-full px-3 py-2 rounded-lg border border-[#e3e3e0] focus:border-[#F53003] focus:ring-1 focus:ring-[#F53003]">
                    </div>
                </div>
            </div>

            <!-- Informations fiscales -->
            <div>
                <h3 class="text-lg font-medium text-[#1b1b18] mb-4 pb-2 border-b border-[#e3e3e0]">Informations fiscales</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="siret" class="block text-sm font-medium text-[#1b1b18] mb-1">SIRET</label>
                        <input type="text" name="siret" id="siret" value="{{ old('siret', $client->siret) }}"
                            class="w-full px-3 py-2 rounded-lg border border-[#e3e3e0] focus:border-[#F53003] focus:ring-1 focus:ring-[#F53003]">
                    </div>
                    <div>
                        <label for="tva_number" class="block text-sm font-medium text-[#1b1b18] mb-1">Numero de TVA</label>
                        <input type="text" name="tva_number" id="tva_number" value="{{ old('tva_number', $client->tva_number) }}"
                            class="w-full px-3 py-2 rounded-lg border border-[#e3e3e0] focus:border-[#F53003] focus:ring-1 focus:ring-[#F53003]">
                    </div>
                </div>
            </div>

            <!-- Notes -->
            <div>
                <label for="notes" class="block text-sm font-medium text-[#1b1b18] mb-1">Notes</label>
                <textarea name="notes" id="notes" rows="3"
                    class="w-full px-3 py-2 rounded-lg border border-[#e3e3e0] focus:border-[#F53003] focus:ring-1 focus:ring-[#F53003]">{{ old('notes', $client->notes) }}</textarea>
            </div>

            <!-- Actions -->
            <div class="flex items-center justify-end gap-3 pt-4 border-t border-[#e3e3e0]">
                <a href="{{ route('clients.show', $client) }}" class="px-4 py-2 text-sm font-medium text-[#706f6c] hover:text-[#1b1b18] transition-colors">
                    Annuler
                </a>
                <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-[#F53003] rounded-lg hover:bg-[#F53003]/90 transition-colors">
                    Enregistrer les modifications
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
