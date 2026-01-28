<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDocumentRequest;
use App\Http\Requests\UpdateDocumentRequest;
use App\Models\Client;
use App\Models\Company;
use App\Models\Document;
use App\Models\DocumentItem;
use App\Models\Product;
use App\Services\DocumentNumberGenerator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DocumentController extends Controller
{
    protected DocumentNumberGenerator $numberGenerator;

    public function __construct(DocumentNumberGenerator $numberGenerator)
    {
        $this->numberGenerator = $numberGenerator;
    }

    /**
     * Display a listing of documents.
     */
    public function index(Request $request)
    {
        $query = Document::with('client');

        // Filtre par type
        if ($request->filled('type')) {
            $query->where('document_type', $request->type);
        }

        // Filtre par statut
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Recherche
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('document_number', 'like', "%{$search}%")
                    ->orWhereHas('client', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%");
                    });
            });
        }

        $documents = $query->orderBy('document_date', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('documents.index', compact('documents'));
    }

    /**
     * Show the form for creating a new document.
     */
    public function create(Request $request)
    {
        $clients = Client::orderBy('name')->get();
        $products = Product::orderBy('name')->get();

        // Pre-selection si parametres passes
        $selectedClientId = $request->get('client_id');
        $selectedType = $request->get('type', 'proforma');

        return view('documents.create', compact('clients', 'products', 'selectedClientId', 'selectedType'));
    }

    /**
     * Store a newly created document.
     */
    public function store(StoreDocumentRequest $request)
    {
        $validated = $request->validated();

        DB::beginTransaction();

        try {
            // Generer le numero de document
            $documentNumber = $this->numberGenerator->generate(
                $validated['document_type'],
                $validated['document_date']
            );

            // Recuperer l'entreprise (premiere par defaut)
            $company = Company::first();
            if (!$company) {
                throw new \Exception('Aucune entreprise configuree.');
            }

            // Creer le document
            $document = Document::create([
                'document_type' => $validated['document_type'],
                'document_number' => $documentNumber,
                'document_date' => $validated['document_date'],
                'client_id' => $validated['client_id'],
                'company_id' => $company->id,
                'subtotal' => $validated['subtotal'] ?? 0,
                'tax' => $validated['tax'] ?? 0,
                'total' => $validated['total'] ?? 0,
                'notes' => $validated['notes'] ?? null,
                'columns' => $validated['columns'] ?? null,
                'status' => $validated['status'] ?? 'draft',
                'created_by' => auth()->id(),
            ]);

            // Creer les items
            if (!empty($validated['items'])) {
                foreach ($validated['items'] as $item) {
                    DocumentItem::create([
                        'document_id' => $document->id,
                        'product_id' => $item['product_id'] ?? null,
                        'description' => $item['description'],
                        'quantity' => $item['quantity'],
                        'unit_price' => $item['unit_price'],
                        'total' => $item['total'] ?? ($item['quantity'] * $item['unit_price']),
                    ]);
                }
            }

            // Recalculer les totaux
            $document->calculateTotals();

            DB::commit();

            return redirect()
                ->route('documents.show', $document)
                ->with('success', 'Document cree avec succes.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()
                ->withInput()
                ->with('error', 'Erreur lors de la creation: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified document.
     */
    public function show(Document $document)
    {
        $document->load(['client', 'company', 'items.product', 'creator']);

        return view('documents.show', compact('document'));
    }

    /**
     * Show the form for editing the specified document.
     */
    public function edit(Document $document)
    {
        $document->load('items');
        $clients = Client::orderBy('name')->get();
        $products = Product::orderBy('name')->get();

        return view('documents.edit', compact('document', 'clients', 'products'));
    }

    /**
     * Update the specified document.
     */
    public function update(UpdateDocumentRequest $request, Document $document)
    {
        $validated = $request->validated();

        DB::beginTransaction();

        try {
            // Mettre a jour le document
            $document->update([
                'document_date' => $validated['document_date'],
                'client_id' => $validated['client_id'],
                'subtotal' => $validated['subtotal'] ?? 0,
                'tax' => $validated['tax'] ?? 0,
                'total' => $validated['total'] ?? 0,
                'notes' => $validated['notes'] ?? null,
                'columns' => $validated['columns'] ?? $document->columns,
                'status' => $validated['status'] ?? $document->status,
            ]);

            // Supprimer les anciens items
            $document->items()->delete();

            // Creer les nouveaux items
            if (!empty($validated['items'])) {
                foreach ($validated['items'] as $item) {
                    DocumentItem::create([
                        'document_id' => $document->id,
                        'product_id' => $item['product_id'] ?? null,
                        'description' => $item['description'],
                        'quantity' => $item['quantity'],
                        'unit_price' => $item['unit_price'],
                        'total' => $item['total'] ?? ($item['quantity'] * $item['unit_price']),
                    ]);
                }
            }

            // Recalculer les totaux
            $document->calculateTotals();

            DB::commit();

            return redirect()
                ->route('documents.show', $document)
                ->with('success', 'Document mis a jour avec succes.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()
                ->withInput()
                ->with('error', 'Erreur lors de la mise a jour: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified document.
     */
    public function destroy(Document $document)
    {
        $document->items()->delete();
        $document->delete();

        return redirect()
            ->route('documents.index')
            ->with('success', 'Document supprime avec succes.');
    }

    /**
     * Update document status.
     */
    public function updateStatus(Request $request, Document $document)
    {
        $request->validate([
            'status' => 'required|in:draft,sent,paid,cancelled',
        ]);

        $document->update(['status' => $request->status]);

        return back()->with('success', 'Statut mis a jour avec succes.');
    }

    /**
     * Convert proforma to definitive invoice.
     */
    public function convert(Document $document)
    {
        if ($document->document_type !== 'proforma') {
            return back()->with('error', 'Seules les factures proforma peuvent etre converties.');
        }

        DB::beginTransaction();

        try {
            // Generer le nouveau numero
            $documentNumber = $this->numberGenerator->generate('definitive', now()->toDateString());

            // Creer la facture definitive
            $definitive = Document::create([
                'document_type' => 'definitive',
                'document_number' => $documentNumber,
                'document_date' => now(),
                'client_id' => $document->client_id,
                'company_id' => $document->company_id,
                'subtotal' => $document->subtotal,
                'tax' => $document->tax,
                'total' => $document->total,
                'notes' => $document->notes,
                'columns' => $document->columns,
                'status' => 'draft',
                'related_document_id' => $document->id,
                'created_by' => auth()->id(),
            ]);

            // Copier les items
            foreach ($document->items as $item) {
                DocumentItem::create([
                    'document_id' => $definitive->id,
                    'product_id' => $item->product_id,
                    'description' => $item->description,
                    'quantity' => $item->quantity,
                    'unit_price' => $item->unit_price,
                    'total' => $item->total,
                ]);
            }

            // Marquer la proforma comme convertie
            $document->update(['status' => 'paid']);

            DB::commit();

            return redirect()
                ->route('documents.show', $definitive)
                ->with('success', 'Facture definitive creee avec succes.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Erreur lors de la conversion: ' . $e->getMessage());
        }
    }

    /**
     * Duplicate a document.
     */
    public function duplicate(Document $document)
    {
        DB::beginTransaction();

        try {
            // Generer le nouveau numero
            $documentNumber = $this->numberGenerator->generate(
                $document->document_type,
                now()->toDateString()
            );

            // Creer le nouveau document
            $newDocument = Document::create([
                'document_type' => $document->document_type,
                'document_number' => $documentNumber,
                'document_date' => now(),
                'client_id' => $document->client_id,
                'company_id' => $document->company_id,
                'subtotal' => $document->subtotal,
                'tax' => $document->tax,
                'total' => $document->total,
                'notes' => $document->notes,
                'columns' => $document->columns,
                'status' => 'draft',
                'created_by' => auth()->id(),
            ]);

            // Copier les items
            foreach ($document->items as $item) {
                DocumentItem::create([
                    'document_id' => $newDocument->id,
                    'product_id' => $item->product_id,
                    'description' => $item->description,
                    'quantity' => $item->quantity,
                    'unit_price' => $item->unit_price,
                    'total' => $item->total,
                ]);
            }

            DB::commit();

            return redirect()
                ->route('documents.edit', $newDocument)
                ->with('success', 'Document duplique avec succes.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Erreur lors de la duplication: ' . $e->getMessage());
        }
    }
}
