<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SeniorConnectController;
use App\Http\Controllers\AuthSimulationController;
use App\Http\Controllers\ServiceRequestController;
use App\Http\Controllers\AdminRequestController;
use App\Http\Middleware\CheckSimulationLogin;
use App\Http\Middleware\CheckRole;

// Public routes
Route::get('/', [SeniorConnectController::class, 'home'])->name('home');
Route::get('/services', [SeniorConnectController::class, 'services'])->name('services');

Route::get('/register', [AuthSimulationController::class, 'registrationForm'])
    ->name('register');
Route::post('/register', [AuthSimulationController::class, 'register'])
    ->name('register.submit');

Route::get('/login', [AuthSimulationController::class, 'loginForm'])
    ->name('login');
Route::post('/login', [AuthSimulationController::class, 'login'])
    ->name('login.submit');

// Logged-in users (both senior and admin)
Route::middleware([CheckSimulationLogin::class])->group(function () {
    Route::get('/dashboard', [AuthSimulationController::class, 'dashboard'])
        ->name('dashboard');
    Route::get('/announcements', [AuthSimulationController::class, 'announcements'])
        ->name('announcements.index');
    Route::get('/profile', [AuthSimulationController::class, 'profile'])
        ->name('profile');
    Route::put('/profile', [AuthSimulationController::class, 'updateProfile'])
        ->name('profile.update');
    Route::post('/logout', [AuthSimulationController::class, 'logout'])
        ->name('logout');
});

// Senior-only request routes (equivalent to ":student" in your guide)
Route::middleware([CheckSimulationLogin::class, CheckRole::class . ':senior'])->group(function () {
    Route::get('/requests', [ServiceRequestController::class, 'index'])
        ->name('requests.index');
    Route::get('/requests/create', [ServiceRequestController::class, 'create'])
        ->name('requests.create');
    Route::post('/requests', [ServiceRequestController::class, 'store'])
        ->name('requests.store');
    Route::get('/requests/{id}/edit', [ServiceRequestController::class, 'edit'])
        ->name('requests.edit');
    Route::put('/requests/{id}', [ServiceRequestController::class, 'update'])
        ->name('requests.update');
    Route::delete('/requests/{id}', [ServiceRequestController::class, 'destroy'])
        ->name('requests.destroy');
});

// Admin-only routes
Route::middleware([CheckSimulationLogin::class, CheckRole::class . ':admin'])->group(function () {
    Route::get('/admin/requests', [AdminRequestController::class, 'index'])
        ->name('admin.requests.index');
    Route::put('/admin/requests/{id}/status', [AdminRequestController::class, 'updateStatus'])
        ->name('admin.requests.updateStatus');
    Route::get('/admin/announcements', [AdminRequestController::class, 'announcements'])
        ->name('admin.announcements.index');
    Route::post('/admin/announcements', [AdminRequestController::class, 'storeAnnouncement'])
        ->name('admin.announcements.store');
    Route::delete('/admin/announcements/{index}', [AdminRequestController::class, 'destroyAnnouncement'])
        ->name('admin.announcements.destroy');
    Route::get('/admin/users', [AdminRequestController::class, 'users'])
        ->name('admin.users.index');
});
