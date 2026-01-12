<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;

// Redirect the home page to the tasks list
Route::redirect('/', '/tasks');

// Task routes
Route::resource('tasks', TaskController::class);

// Additional task routes
Route::patch('/tasks/{task}/complete', [TaskController::class, 'markAsComplete'])->name('tasks.mark-complete');
Route::get('/tasks/filter/{status}', [TaskController::class, 'filterByStatus'])->name('tasks.filter');

// Authentication routes (would normally be in auth.php)
Auth::routes();

// Home route after login
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');