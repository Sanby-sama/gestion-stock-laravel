<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProduitController;
use App\Http\Controllers\FournisseurController;
use App\Http\Controllers\ApprovisionnementController;
use App\Http\Controllers\AuditController;
use App\Models\Produit;
use App\Models\Fournisseur;
use App\Models\Approvisionnement;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', function () {

    return view('dashboard', [
        'produits' => Produit::count(),
        'fournisseurs' => Fournisseur::count(),
        'approvisionnements' => Approvisionnement::count(),
    ]);

})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::resource('produits', ProduitController::class);
    Route::resource('fournisseurs', FournisseurController::class);
    Route::resource('approvisionnements', ApprovisionnementController::class);
});

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/audits', [AuditController::class, 'index'])
        ->name('audits.index');
});

require __DIR__.'/auth.php';
