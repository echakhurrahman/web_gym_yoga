<?php

use App\Http\Controllers\Admin\GymClassController;
use App\Http\Controllers\Admin\MemberController;
use App\Http\Controllers\Admin\ScheduleController;
use App\Http\Controllers\Admin\TrainerController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TrainerProfileController;
use App\Http\Controllers\Trainer\ScheduleController as TrainerScheduleController;
use App\Http\Controllers\Admin\MembershipPlanController;
use App\Http\Controllers\Admin\MembershipSubscriptionController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MemberSubscriptionController;

Route::view('/', 'welcome')->name('home');
Route::get('/trainers', [TrainerProfileController::class, 'index'])->name('trainers.index');
Route::get('/trainers/{trainer}', [TrainerProfileController::class, 'show'])->name('trainers.show');
Route::get('/users/{user}/avatar', [ProfileController::class, 'avatar'])->name('profile.avatar');
Route::get('/membership-plans', [MemberSubscriptionController::class, 'catalog'])->name('plans.index');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware(['auth', 'active'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/profile/certificate', [ProfileController::class, 'certificate'])->name('profile.certificate');
    Route::middleware('role:member')->post('/trainers/{trainer}/reviews', [TrainerProfileController::class, 'review'])->name('trainers.reviews.store');

    Route::middleware('role:admin,trainer,member')->prefix('chat')->name('chat.')->group(function () {
        Route::get('/', [ChatController::class, 'index'])->name('index');
        Route::get('/{user}', [ChatController::class, 'index'])->whereNumber('user')->name('conversation');
        Route::get('/{user}/messages', [ChatController::class, 'messages'])->whereNumber('user')->name('messages.index');
        Route::post('/{user}/messages', [ChatController::class, 'store'])->whereNumber('user')->name('messages.store');
    });

    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::resource('classes', GymClassController::class)->except('show')->parameters(['classes' => 'class']);
        Route::resource('schedules', ScheduleController::class)->except('show');
        Route::resource('trainers', TrainerController::class)->except('show');
        Route::get('members', [MemberController::class, 'index'])->name('members.index');
        Route::patch('members/{member}', [MemberController::class, 'update'])->name('members.update');
        Route::resource('plans', MembershipPlanController::class)->except('show');
        Route::get('subscriptions', [MembershipSubscriptionController::class, 'index'])->name('subscriptions.index');
        Route::patch('subscriptions/{subscription}/status', [MembershipSubscriptionController::class, 'updateStatus'])->name('subscriptions.status');
    });

    Route::middleware('role:trainer')->prefix('trainer')->name('trainer.')->group(function () {
        Route::get('schedule', [DashboardController::class, '__invoke'])->name('schedule');
        Route::patch('schedule/{schedule}/attendees/{booking}', [TrainerScheduleController::class, 'attendance'])->name('schedule.attendance');
        Route::put('schedule/{schedule}/notes', [TrainerScheduleController::class, 'updateNotes'])->name('schedule.notes');
        Route::get('profile', [TrainerProfileController::class, 'edit'])->name('profile.edit');
        Route::put('profile', [TrainerProfileController::class, 'update'])->name('profile.update');
    });

    Route::middleware('role:member')->prefix('member')->name('member.')->group(function () {
        Route::get('subscriptions', [MemberSubscriptionController::class, 'index'])->name('subscriptions.index');
        Route::post('plans/{plan}/subscribe', [MemberSubscriptionController::class, 'apply'])->name('subscriptions.apply');
        Route::get('schedule', [BookingController::class, 'index'])->name('schedule');
        Route::post('schedule/{schedule}/book', [BookingController::class, 'store'])->name('book');
        Route::get('history', [BookingController::class, 'history'])->name('history');
        Route::patch('bookings/{booking}/cancel', [BookingController::class, 'destroy'])->name('bookings.cancel');
    });

    Route::middleware('role:member')->get('/schedules', [BookingController::class, 'index'])->name('schedules.index');
});
