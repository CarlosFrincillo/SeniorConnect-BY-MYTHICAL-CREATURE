<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SeniorConnectController;
use App\Http\Controllers\AuthSimulationController;
use App\Http\Controllers\ServiceRequestController;
use App\Http\Controllers\AdminRequestController;
use App\Http\Middleware\CheckSimulationLogin;
use App\Http\Middleware\CheckRole;

Route::get('/', [SeniorConnectController::class, 'home'])->name('home');
Route::get('/services', [SeniorConnectController::class, 'services'])->name('services');

Route::get('/login', [AuthSimulationController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthSimulationController::class, 'login'])->name('login.submit');
Route::get('/register', [AuthSimulationController::class, 'registrationForm'])->name('register');
Route::post('/register', [AuthSimulationController::class, 'register'])->name('register.submit');
Route::post('/logout', [AuthSimulationController::class, 'logout'])->name('logout');

Route::middleware([CheckSimulationLogin::class])->group(function () {
    Route::get('/dashboard', [AuthSimulationController::class, 'dashboard'])->name('dashboard');
    Route::get('/profile', [AuthSimulationController::class, 'profile'])->name('profile');
    Route::put('/profile', [AuthSimulationController::class, 'updateProfile'])->name('profile.update');
    Route::resource('requests', ServiceRequestController::class)->except(['show']);
});

Route::middleware([CheckSimulationLogin::class, CheckRole::class . ':admin'])->group(function () {
    Route::get('/admin/requests', [AdminRequestController::class, 'index'])->name('admin.requests.index');
    Route::put('/admin/requests/{id}/status', [AdminRequestController::class, 'updateStatus'])->name('admin.requests.updateStatus');
    Route::post('/admin/announcements', [AdminRequestController::class, 'storeAnnouncement'])->name('admin.announcements.store');
});