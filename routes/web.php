<?php

use App\Http\Controllers\TodoController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/todos');


Route::patch('/todos/{todo}/toggle', [TodoController::class, 'toggle'])->name('todos.toggle');

Route::delete('/todos/completed', [TodoController::class, 'clearCompleted'])->name('todos.clear-completed');

Route::resource('todos', TodoController::class)->except(['create', 'show']);

