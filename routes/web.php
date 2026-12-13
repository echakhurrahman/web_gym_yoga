<?php

use App\Http\Controllers\Admin\GymClassController;
use App\Http\Controllers\Admin\MemberController;
use App\Http\Controllers\Admin\ScheduleController;
use App\Http\Controllers\Admin\TrainerController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::resource('classes', GymClassController::class)->except('show')->parameters(['classes' => 'class']);
        Route::resource('schedules', ScheduleController::class)->except('show');
        Route::resource('trainers', TrainerController::class)->except('show');
        Route::get('members', [MemberController::class, 'index'])->name('members.index');
        Route::patch('members/{member}', [MemberController::class, 'update'])->name('members.update');
    });

    Route::middleware('role:trainer')->prefix('trainer')->name('trainer.')->group(function () {
        Route::get('schedule', [DashboardController::class, '__invoke'])->name('schedule');
    });

    Route::middleware('role:member')->prefix('member')->name('member.')->group(function () {
        Route::get('schedule', [BookingController::class, 'index'])->name('schedule');
        Route::post('schedule/{schedule}/book', [BookingController::class, 'store'])->name('book');
        Route::get('history', [BookingController::class, 'history'])->name('history');
        Route::patch('bookings/{booking}/cancel', [BookingController::class, 'destroy'])->name('bookings.cancel');
    });

    Route::middleware('role:member')->get('/schedules', [BookingController::class, 'index'])->name('schedules.index');
});
