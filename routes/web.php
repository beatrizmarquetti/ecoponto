<?php

use App\Http\Controllers\DescarteController;
use App\Http\Controllers\PontoColetaController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PontoColetaController::class, 'index'])->name('pontos.index');
Route::post('/pontos', [PontoColetaController::class, 'store'])->name('pontos.store');
Route::post('/pontos/{ponto}/descartes', [DescarteController::class, 'store'])->name('pontos.descartes.store');