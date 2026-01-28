@extends('layouts.app')

@section('title', 'Clients')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold text-[#1b1b18]">Clients</h1>
            <p class="mt-1 text-sm text-[#706f6c]">Gerez vos clients et leurs informations.</p>
        </div>
        <a href="{{ route('clients.create') }}" class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-white bg-[#F53003] rounded-lg hover:bg-[#F53003]/90 transition-colors shadow-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Nouveau client
        </a>
    </div>

    <!-- Messages -->
    @if(session('success'))
        <div class="bg-green-50 border border-green-200 rounded-lg p-4">
            <div class="flex items-center">
                <svg class="w-5 h-5 text-green-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span class="text-green-800">{{ session('success') }}</span>
            </div>
        </div>
    @endif

    <!-- Search -->
    <div class="bg-white rounded-xl border border-[#e3e3e0] p-4 shadow-sm">
        <form method="GET" action="{{ route('clients.index') }}" class="flex flex-col sm:flex-row gap-4">
            <div class="flex-1 relative">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-[#706f6c]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Rechercher un client..."
                    class="w-full pl-10 pr-4 py-2 rounded-lg border border-[#e3e3e0] focus:border-[#F53003] focus:ring-1 focus:ring-[#F53003] transition-colors">
            </div>
            <button type="submit" class="px-4 py-2 bg-[#1b1b18] text-white text-sm font-medium rounded-lg hover:bg-[#1b1b18]/90 transition-colors">
                Rechercher
            </button>
            @if(request('search'))
                <a href="{{ route('clients.index') }}" class="px-4 py-2 text-[#706f6c] text-sm font-medium rounded-lg border border-[#e3e3e0] hover:bg-[#f5f5f3] transition-colors">
                    Effacer
                </a>
            @endif
        </form>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-xl border border-[#e3e3e0] shadow-sm overflow-hidden">
        @if($clients->count() > 0)
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-[#f5f5f3]">
                        <th class="text-left text-xs font-medium text-[#706f6c] uppercase tracking-wider px-6 py-3">Client</th>
                        <th class="text-left text-xs font-medium text-[#706f6c] uppercase tracking-wider px-6 py-3">Contact</th>
                        <th class="text-left text-xs font-medium text-[#706f6c] uppercase tracking-wider px-6 py-3">Telephone</th>
                        <th class="text-left text-xs font-medium text-[#706f6c] uppercase tracking-wider px-6 py-3">Ville</th>
                        <th class="text-right text-xs font-medium text-[#706f6c] uppercase tracking-wider px-6 py-3">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#e3e3e0]">
                    @foreach($clients as $client)
                    <tr class="hover:bg-[#f5f5f3]/50 transition-colors">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-purple-500/10 rounded-full flex items-center justify-center">
                                    <span class="text-sm font-medium text-purple-600">{{ substr($client->name, 0, 2) }}</span>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-[#1b1b18]">{{ $client->name }}</p>
                                    <p class="text-xs text-[#706f6c]">{{ $client->email }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-sm text-[#1b1b18]">{{ $client->contact_name ?? '-' }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-sm text-[#706f6c]">{{ $client->phone ?? '-' }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-sm text-[#706f6c]">{{ $client->city ?? '-' }}</span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('clients.show', $client) }}" class="p-1.5 rounded-lg hover:bg-[#f5f5f3] transition-colors" title="Voir">
                                    <svg class="w-4 h-4 text-[#706f6c]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                    </svg>
                                </a>
                                <a href="{{ route('clients.edit', $client) }}" class="p-1.5 rounded-lg hover:bg-[#f5f5f3] transition-colors" title="Modifier">
                                    <svg class="w-4 h-4 text-[#706f6c]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                    </svg>
                                </a>
                                <form action="{{ route('clients.destroy', $client) }}" method="POST" class="inline" onsubmit="return confirm('Supprimer ce client ?')">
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
            {{ $clients->links() }}
        </div>
        @else
        <div class="p-12 text-center">
            <svg class="mx-auto h-12 w-12 text-[#706f6c]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path>
            </svg>
            <h3 class="mt-4 text-lg font-medium text-[#1b1b18]">Aucun client</h3>
            <p class="mt-2 text-sm text-[#706f6c]">Commencez par ajouter votre premier client.</p>
            <div class="mt-6">
                <a href="{{ route('clients.create') }}" class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-white bg-[#F53003] rounded-lg hover:bg-[#F53003]/90 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Ajouter un client
                </a>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
