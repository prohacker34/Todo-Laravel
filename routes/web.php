<?php
use App\Http\Controllers\TodoController;

Route::get('/', [TodoController::class, 'index'])->name('todos.index');

Route::post('/todo', [TodoController::class, 'store'])->name('todos.store');

Route::get('/todo/complete/{id}', [TodoController::class, 'complete'])->name('todos.complete');

Route::get('/todo/delete/{id}', [TodoController::class, 'destroy'])->name('todos.delete');
