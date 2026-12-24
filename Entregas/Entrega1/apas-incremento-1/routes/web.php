<?php

use App\Http\Controllers\AnimalController;
use Illuminate\Support\Facades\Route;

// Primeiro incremento: cadastro e divulgação de animais (RF01, RF02 e RF04).
Route::redirect('/', '/animais');

Route::get('/animais', [AnimalController::class, 'index'])->name('animais.index');
Route::get('/animais/novo', [AnimalController::class, 'create'])->name('animais.create');
Route::post('/animais', [AnimalController::class, 'store'])->name('animais.store');
Route::get('/animais/{animal}', [AnimalController::class, 'show'])->name('animais.show');
