<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\AttachmentController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ServiceRequestController;
use App\Http\Controllers\SupportChatController;
use Illuminate\Support\Facades\Route;

/*
| Route NAMES are used by the Blade views (route('...')), so keep them as-is.
*/

// ---------------------------------------------------------------- Public
Route::view('/', 'welcome')->name('home');

// ------------------------------------------------------------ Guest only
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:20,1');

    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])->middleware('throttle:10,1');

    Route::get('/forgot-password', [PasswordResetController::class, 'request'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'email'])->middleware('throttle:6,1')->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'reset'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'update'])->middleware('throttle:6,1')->name('password.update');
});

Route::post('/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

// -------------------------------------------------------------- Customer
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::get('/requests', [ServiceRequestController::class, 'index'])->name('requests.index');
    Route::get('/requests/create', [ServiceRequestController::class, 'create'])->name('requests.create');
    Route::post('/requests', [ServiceRequestController::class, 'store'])->name('requests.store');
    Route::get('/requests/track', [ServiceRequestController::class, 'track'])->name('requests.track');
    Route::get('/requests/{id}', [ServiceRequestController::class, 'show'])->whereNumber('id')->name('requests.show');

    Route::get('/appointments', [AppointmentController::class, 'index'])->name('appointments.index');
    Route::post('/appointments/{id}/rating', [AppointmentController::class, 'rate'])->whereNumber('id')->name('appointments.rate');

    // Uploaded photos / PDFs (private disk). Owner or admin only.
    Route::get('/attachments/{id}', [AttachmentController::class, 'show'])->whereNumber('id')->name('attachments.show');

    // Customer-service chat
    Route::get('/support', [SupportChatController::class, 'index'])->name('support.index');
    Route::get('/support/messages', [SupportChatController::class, 'messages'])->name('support.messages');
    Route::post('/support/messages', [SupportChatController::class, 'store'])->middleware('throttle:30,1')->name('support.store');
});

// ----------------------------------------------------------------- Admin
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::redirect('/', '/admin/dashboard');

    Route::get('/dashboard', Admin\DashboardController::class)->name('dashboard');

    Route::get('/requests', [Admin\RequestController::class, 'index'])->name('requests.index');
    Route::get('/requests/{id}', [Admin\RequestController::class, 'show'])->whereNumber('id')->name('requests.show');
    Route::patch('/requests/{id}/confirm', [Admin\RequestController::class, 'confirm'])->whereNumber('id')->name('requests.confirm');
    Route::patch('/requests/{id}/decline', [Admin\RequestController::class, 'decline'])->whereNumber('id')->name('requests.decline');
    Route::patch('/requests/{id}/status', [Admin\RequestController::class, 'updateStatus'])->whereNumber('id')->name('requests.status');
    Route::patch('/requests/{id}/assign', [Admin\RequestController::class, 'assign'])->whereNumber('id')->name('requests.assign');

    Route::get('/technicians', [Admin\TechnicianController::class, 'index'])->name('technicians.index');
    Route::get('/technicians/create', [Admin\TechnicianController::class, 'create'])->name('technicians.create');
    Route::post('/technicians', [Admin\TechnicianController::class, 'store'])->name('technicians.store');
    Route::get('/technicians/{id}/edit', [Admin\TechnicianController::class, 'edit'])->whereNumber('id')->name('technicians.edit');
    Route::put('/technicians/{id}', [Admin\TechnicianController::class, 'update'])->whereNumber('id')->name('technicians.update');
    Route::delete('/technicians/{id}', [Admin\TechnicianController::class, 'destroy'])->whereNumber('id')->name('technicians.destroy');

    Route::get('/appointments', [Admin\AppointmentController::class, 'index'])->name('appointments.index');
    Route::get('/users', [Admin\UserController::class, 'index'])->name('users.index');

    Route::get('/support', [Admin\SupportController::class, 'index'])->name('support.index');
    Route::get('/support/{customer}', [Admin\SupportController::class, 'show'])->whereNumber('customer')->name('support.show');
    Route::get('/support/{customer}/messages', [Admin\SupportController::class, 'messages'])->whereNumber('customer')->name('support.messages');
    Route::post('/support/{customer}/messages', [Admin\SupportController::class, 'store'])->whereNumber('customer')->middleware('throttle:60,1')->name('support.store');
});
