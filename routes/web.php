<?php

use App\Http\Controllers\ChamadoController;

// 1. Rota para a PÁGINA INICIAL (Visualização de Chamados)
Route::get('/', [ChamadoController::class, 'index'])->name('chamados.index');

// 2. Rota para MOSTRAR O FORMULÁRIO de criação
Route::get('/chamados/criar', [ChamadoController::class, 'create'])->name('chamados.create');

// 3. Rota para SALVAR o novo chamado no banco
Route::post('/chamados', [ChamadoController::class, 'store'])->name('chamados.store');
// ROTAS NOVAS PARA EDIÇÃO
Route::get('/chamados/{chamado}/editar', [ChamadoController::class, 'edit'])->name('chamados.edit');
Route::put('/chamados/{chamado}', [ChamadoController::class, 'update'])->name('chamados.update');
Route::delete('/chamados/{chamado}', [ChamadoController::class, 'destroy'])->name('chamados.destroy');