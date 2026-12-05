<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Auth routes
Route::get('/login',   [AuthController::class, 'showLogin'])->name('login');
Route::post('/login',  [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Home — public
Route::get('/', [HomeController::class, 'index'])->name('home');

// Protected routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile
    Route::get('/profile',                  [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit',             [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile/edit',            [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/profile/password',         [ProfileController::class, 'changePasswordForm'])->name('profile.password');
    Route::post('/profile/password',        [ProfileController::class, 'changePassword'])->name('profile.changePassword');

    // Tasks CRUD — auth for all, role:pm for create/store/destroy
    Route::get('/tasks',           [TaskController::class, 'index'])->name('tasks.index');
    Route::get('/tasks/create',    [TaskController::class, 'create'])->name('tasks.create')->middleware('role:pm');
    Route::post('/tasks',          [TaskController::class, 'store'])->name('tasks.store')->middleware('role:pm');
    Route::get('/tasks/{id}',      [TaskController::class, 'show'])->name('tasks.show');
    Route::get('/tasks/{id}/edit', [TaskController::class, 'edit'])->name('tasks.edit');
    Route::post('/tasks/{id}',     [TaskController::class, 'update'])->name('tasks.update');
    Route::post('/tasks/{id}/delete', [TaskController::class, 'destroy'])->name('tasks.destroy')->middleware('role:pm');

    // PM-only CRUD
    Route::middleware('role:pm')->group(function () {
        // Users CRUD
        Route::get('/users',             [UserController::class, 'index'])->name('users.index');
        Route::get('/users/create',      [UserController::class, 'create'])->name('users.create');
        Route::post('/users',            [UserController::class, 'store'])->name('users.store');
        Route::get('/users/{id}',        [UserController::class, 'show'])->name('users.show');
        Route::get('/users/{id}/edit',   [UserController::class, 'edit'])->name('users.edit');
        Route::post('/users/{id}',       [UserController::class, 'update'])->name('users.update');
        Route::post('/users/{id}/delete',[UserController::class, 'destroy'])->name('users.destroy');

        // Projects CRUD
        Route::get('/projects',             [ProjectController::class, 'index'])->name('projects.index');
        Route::get('/projects/create',      [ProjectController::class, 'create'])->name('projects.create');
        Route::post('/projects',            [ProjectController::class, 'store'])->name('projects.store');
        Route::get('/projects/{id}',        [ProjectController::class, 'show'])->name('projects.show');
        Route::get('/projects/{id}/edit',   [ProjectController::class, 'edit'])->name('projects.edit');
        Route::post('/projects/{id}',       [ProjectController::class, 'update'])->name('projects.update');
        Route::post('/projects/{id}/delete',[ProjectController::class, 'destroy'])->name('projects.destroy');
    });
});

// Public routes
Route::get('/about',   [AboutController::class, 'index'])->name('about');
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
