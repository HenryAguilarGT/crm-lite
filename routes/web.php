<?php

use App\Http\Controllers\ActivityController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VisaCuotasController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/settings', [SettingController::class, 'edit'])->name('settings.edit');
    Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');

    Route::middleware('admin')->group(function () {
        Route::resource('users', UserController::class);
        Route::get('users/{user}/toggleActive', [UserController::class, 'toggleActive'])->name('users.toggleActive');
    });

    Route::resource('companies', CompanyController::class);
    Route::resource('contacts', ContactController::class);
    Route::resource('leads', LeadController::class);
    Route::resource('activities', ActivityController::class);
    Route::resource('visacuotas', VisaCuotasController::class);
    Route::get('activities/{activity}/toggleComplete', [ActivityController::class, 'toggleComplete'])->name('activities.toggleComplete');
    Route::get('activities/files/{file}/delete', [ActivityController::class, 'deleteFile'])->name('activities.files.delete');
    Route::get('activities/files/{file}/download', [ActivityController::class, 'downloadFile'])->name('activities.files.download');
});

require __DIR__.'/auth.php';
