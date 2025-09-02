<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;

// Route::get('/', function () {
//     return redirect()->route('projects.index');
// });

// Auth
Route::get('register', [AuthController::class, 'showRegister'])->name('register');
Route::post('register', [AuthController::class, 'register']);
Route::get('login', [AuthController::class, 'showLogin'])->name('login');
Route::post('login', [AuthController::class, 'login']);
Route::post('logout', [AuthController::class, 'logout'])->name('logout');

// Protected routes (custom middleware)
Route::middleware('auth.custom')->group(function () {
    Route::resource('projects', ProjectController::class);
    Route::get('projects/{project_id}/tasks', [TaskController::class, 'index'])->name('tasks.index');
    Route::get('projects/{project_id}/tasks/create', [TaskController::class, 'create'])->name('tasks.create');
    Route::post('projects/{project_id}/tasks', [TaskController::class, 'store'])->name('tasks.store');
    Route::get('projects/{project_id}/tasks/{id}/edit', [TaskController::class, 'edit'])->name('tasks.edit');
    Route::put('projects/{project_id}/tasks/{id}', [TaskController::class, 'update'])->name('tasks.update');
    Route::delete('projects/{project_id}/tasks/{id}', [TaskController::class, 'destroy'])->name('tasks.destroy');

    // ajax status update
    Route::post('projects/{project_id}/tasks/{id}/status', [TaskController::class, 'updateStatus'])->name('tasks.updateStatus');
});
