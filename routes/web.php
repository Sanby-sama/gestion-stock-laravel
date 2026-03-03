<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProduitController;
use App\Http\Controllers\FournisseurController;
use App\Http\Controllers\ApprovisionnementController;
use App\Http\Controllers\AuditController;

Route::get('/', function () {
    return view('welcome');
});


Route::resource('produits', ProduitController::class);
Route::resource('fournisseurs', FournisseurController::class);
Route::resource('approvisionnements', ApprovisionnementController::class);
Route::get('audits', [AuditController::class,'index'])->name('audits.index');