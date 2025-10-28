<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\BienController;


Route::get('/', [PageController::class, 'accueil'])->name('accueil');

Route::get('/voyage', [PageController::class, 'voyage'])->name('voyage');
Route::get('/voyage/reserver', [PageController::class, 'reservationVoyage'])->name('reservation.voyage');

Route::get('/immobilier', [PageController::class, 'immobilier'])->name('immobilier');
Route::get('/innovation', [PageController::class, 'innovation'])->name('innovation');
Route::get('/partenariats', [PageController::class, 'partenariats'])->name('partenariats');
Route::get('/apropos', [PageController::class, 'apropos'])->name('apropos');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/confier-bien', [BienController::class, 'store'])->name('confier.bien');

