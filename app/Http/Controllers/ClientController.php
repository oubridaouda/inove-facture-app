<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreClientRequest;
use App\Http\Requests\UpdateClientRequest;
use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    /**
     * Display a listing of clients.
     */
    public function index(Request $request)
    {
        $query = Client::withCount('documents');

        // Recherche
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $clients = $query->orderBy('created_at', 'desc')->paginate(15);

        // Statistiques
        $activeClients = Client::whereHas('documents', function ($q) {
            $q->where('created_at', '>=', now()->subMonths(3));
        })->count();

        $newThisMonth = Client::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        return view('clients.index', compact('clients', 'activeClients', 'newThisMonth'));
    }

    /**
     * Show the form for creating a new client.
     */
    public function create()
    {
        return view('clients.create');
    }

    /**
     * Store a newly created client.
     */
    public function store(StoreClientRequest $request)
    {
        $client = Client::create($request->validated());

        return redirect()
            ->route('clients.show', $client)
            ->with('success', 'Client cree avec succes.');
    }

    /**
     * Display the specified client.
     */
    public function show(Client $client)
    {
        $client->load(['documents' => function ($query) {
            $query->orderBy('document_date', 'desc')->limit(10);
        }]);

        // Statistiques du client
        $paidCount = $client->documents()->where('status', 'paid')->count();
        $pendingCount = $client->documents()->whereIn('status', ['draft', 'sent'])->count();
        $totalRevenue = $client->documents()->where('status', 'paid')->sum('total');

        return view('clients.show', compact('client', 'paidCount', 'pendingCount', 'totalRevenue'));
    }

    /**
     * Show the form for editing the specified client.
     */
    public function edit(Client $client)
    {
        return view('clients.edit', compact('client'));
    }

    /**
     * Update the specified client.
     */
    public function update(UpdateClientRequest $request, Client $client)
    {
        $client->update($request->validated());

        return redirect()
            ->route('clients.show', $client)
            ->with('success', 'Client mis a jour avec succes.');
    }

    /**
     * Remove the specified client.
     */
    public function destroy(Client $client)
    {
        // Verifier s'il a des documents
        if ($client->documents()->exists()) {
            return back()->with('error', 'Impossible de supprimer ce client car il possede des documents.');
        }

        $client->delete();

        return redirect()
            ->route('clients.index')
            ->with('success', 'Client supprime avec succes.');
    }
}
