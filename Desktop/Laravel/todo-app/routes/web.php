<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TodoController;

Route::get('/', function () {
    return redirect()->route('todos.create');
});

// Route to display all todos (READ)
Route::get('/', [TodoController::class, 'index'])->name('todos.index');

// Routes for our todo CRUD (just create for now)
Route::get('/todos/create', [TodoController::class, 'create'])->name('todos.create');
Route::post('/todos', [TodoController::class, 'store'])->name('todos.store');

// Routes for updating todos
Route::get('/todos/{todo}/edit', [TodoController::class, 'edit'])->name('todos.edit');
Route::put('/todos/{todo}', [TodoController::class, 'update'])->name('todos.update');

// Route for deleting todos
Route::delete('/todos/{todo}', [TodoController::class, 'destroy'])->name('todos.destroy');