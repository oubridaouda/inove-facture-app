<?php

use App\Http\Controllers\ClientController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\PDFController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Public route
Route::get('/', function () {
    return view('welcome');
});

// Authenticated routes
Route::middleware(['auth', 'verified'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Clients
    Route::resource('clients', ClientController::class);

    // Products
    Route::resource('products', ProductController::class);

    // Documents (factures, devis, etc.)
    Route::resource('documents', DocumentController::class);

    // PDF Generation
    Route::prefix('documents/{document}')->name('documents.')->group(function () {
        Route::get('/pdf/download', [PDFController::class, 'download'])->name('pdf.download');
        Route::get('/pdf/preview', [PDFController::class, 'preview'])->name('pdf.preview');
        Route::get('/docx/download', [PDFController::class, 'downloadDocx'])->name('docx.download');
    });

    // Document status actions
    Route::patch('/documents/{document}/status', [DocumentController::class, 'updateStatus'])->name('documents.status');
    Route::post('/documents/{document}/duplicate', [DocumentController::class, 'duplicate'])->name('documents.duplicate');
    Route::post('/documents/{document}/convert', [DocumentController::class, 'convert'])->name('documents.convert');
});

// Profile routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
