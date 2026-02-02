<?php

use App\Http\Controllers\AtividadeController;

Route::get('/', [AtividadeController::class, 'index']);

use Illuminate\Http\Request;

Route::post('/atividades', [AtividadeController::class, 'store'])->name('atividades.store');

Route::delete('/atividades/{id}', [AtividadeController::class, 'destroy'])->name('atividades.destroy');

Route::patch('/atividades/{id}/check', [AtividadeController::class, 'check'])->name('atividades.check');

require __DIR__.'/auth.php';
