<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductesController;

/*
|--------------------------------------------------------------------------
| Rutes Web de l'aplicació de Gestió de Productes
|--------------------------------------------------------------------------
*/

// Ruta principal: redirigeix directament al llistat de productes
Route::get('/', function () {
    return redirect()->route('productes.index');
});

// Ruta per mostrar el llistat de tots els productes (Pas 3)
Route::get('/productes', [ProductesController::class, 'index'])->name('productes.index');

// Ruta per mostrar el formulari de creació d'un nou producte (Pas 3 i 4)
Route::get('/productes/crear', [ProductesController::class, 'create'])->name('productes.create');

// Ruta per processar i desar el nou producte a la base de dades (Pas 3 i 4)
Route::post('/productes', [ProductesController::class, 'store'])->name('productes.store');

// Ruta per veure el detall d'un producte concret pel seu ID (Pas 3)
Route::get('/productes/{id}', [ProductesController::class, 'show'])->name('productes.show');

// Rutes per incrementar o disminuir l'estoc d'un producte (Pas 5)
Route::patch('/productes/{id}/estoc/incrementar', [ProductesController::class, 'incrementarEstoc'])->name('productes.incrementar');
Route::patch('/productes/{id}/estoc/disminuir', [ProductesController::class, 'disminuirEstoc'])->name('productes.disminuir');
