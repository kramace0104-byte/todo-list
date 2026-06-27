<?php

use App\Http\Controllers\PageController;

Route::get('/', [PageController::class, 'index']);
Route::post('/todos', [PageController::class, 'store']);

Route::get('/todos/{todo}/edit', [PageController::class, 'edit'])->name('todos.edit');
Route::put('/todos/{todo}', [PageController::class, 'update'])->name('todos.update');

Route::delete('/todos/{todo}', [PageController::class, 'destroy']);