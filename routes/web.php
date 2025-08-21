<?php

use App\Http\Controllers\AccueilController;
use App\Http\Controllers\AProposController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\BoutiqueController;
use App\Http\Controllers\ContactsController;
use App\Http\Controllers\ServicesController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AccueilController::class, 'index'])->name('accueil.index');
Route::get('/contact', [ContactsController::class, 'index'])->name('contact.index');
Route::get('/a-propos', [AProposController::class, 'index'])->name('apropos.index');
Route::get('/services', [ServicesController::class, 'index'])->name('services.index');
Route::get('/imprimerie', [ServicesController::class, 'imprimerie'])->name('imprimerie.index');
Route::get('/infographie', [ServicesController::class, 'infographie'])->name('infographie.index');
Route::get('/informatique', [ServicesController::class, 'informatique'])->name('informatique.index');
Route::get('/photos-videos', [ServicesController::class, 'photosvideos'])->name('photosvideos.index');
Route::get('/boutique', [BoutiqueController::class, 'index'])->name('boutique.index');
Route::get('/boutique-panier', [BoutiqueController::class, 'panier'])->name('boutique.panier');
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog-details', [BlogController::class, 'details'])->name('blog.details');
