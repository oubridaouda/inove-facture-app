<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Display the dashboard.
     */
    public function index()
    {
        // Statistiques generales
        $stats = [
            'total_revenue' => Document::where('status', 'paid')->sum('total'),
            'monthly_invoices' => Document::whereMonth('document_date', now()->month)
                ->whereYear('document_date', now()->year)
                ->count(),
            'new_clients' => Client::whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->count(),
            'pending_amount' => Document::whereIn('status', ['draft', 'sent'])->sum('total'),
        ];

        // Statistiques par statut
        $statusStats = Document::select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        // Evolution mensuelle du CA (12 derniers mois)
        $monthlyRevenue = Document::where('status', 'paid')
            ->where('document_date', '>=', now()->subMonths(12))
            ->select(
                DB::raw('MONTH(document_date) as month'),
                DB::raw('YEAR(document_date) as year'),
                DB::raw('SUM(total) as total')
            )
            ->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->get();

        // Dernieres factures
        $recentDocuments = Document::with('client')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('dashboard.index', compact(
            'stats',
            'statusStats',
            'monthlyRevenue',
            'recentDocuments'
        ));
    }
}
