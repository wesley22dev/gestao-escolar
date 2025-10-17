<?php

use App\Http\Controllers\AlunoController;
use App\Http\Controllers\ProfessorController;
use Illuminate\Support\Facades\Route;
//WM Esteve aqui

Route::prefix('v1')->group(function () {
    // Rotas de Alunos
    Route::prefix('alunos')->group(function () {
        Route::get('/', [AlunoController::class, 'index']);
        Route::get('/total', [AlunoController::class, 'total']);
        Route::post('/', [AlunoController::class, 'store']);
        Route::get('/{matricula}', [AlunoController::class, 'show']);
        Route::put('/{matricula}', [AlunoController::class, 'update']);
        Route::patch('/{matricula}', [AlunoController::class, 'partialUpdate']);
        Route::delete('/{matricula}', [AlunoController::class, 'destroy']);
    });

    // Rotas de Professores
    Route::prefix('professores')->group(function () {
        Route::get('/', [ProfessorController::class, 'index']);
        Route::get('/total', [ProfessorController::class, 'total']);
        Route::post('/', [ProfessorController::class, 'store']);
        Route::get('/{idProfessor}', [ProfessorController::class, 'show']);
        Route::put('/{idProfessor}', [ProfessorController::class, 'update']);
        Route::patch('/{idProfessor}', [ProfessorController::class, 'partialUpdate']);
        Route::delete('/{idProfessor}', [ProfessorController::class, 'destroy']);
    });
});
