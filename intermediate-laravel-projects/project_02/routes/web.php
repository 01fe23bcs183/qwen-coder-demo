<?php

use App\Controllers\TaskController;
use App\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;

// Public route
Route::get('/', function() {
    if (auth()->check()) {
        return redirect()->route('tasks.index');
    } else {
        return view('welcome');
    }
})->name('home');

// Authenticated routes
Route::middleware(['auth'])->group(function () {
    Route::get('/tasks', [TaskController::class, 'index'])->name('tasks.index');
    Route::get('/tasks/create', [TaskController::class, 'create'])->name('tasks.create');
    Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');
    Route::get('/tasks/{id}', [TaskController::class, 'show'])->name('tasks.show');
    Route::get('/tasks/{id}/edit', [TaskController::class, 'edit'])->name('tasks.edit');
    Route::put('/tasks/{id}', [TaskController::class, 'update'])->name('tasks.update');
    Route::delete('/tasks/{id}', [TaskController::class, 'destroy'])->name('tasks.destroy');
    
    Route::resource('projects', ProjectController::class);
});

// Authentication routes (simplified)
Route::get('/login', function() {
    return view('auth.login');
})->name('login');

Route::get('/register', function() {
    return view('auth.register');
})->name('register');