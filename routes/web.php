<?php

use App\Http\Controllers\Admin\BookingApprovalController;
use App\Http\Controllers\Admin\BuildingController;
use App\Http\Controllers\Admin\FacilityController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\RoomController;
use App\Http\Controllers\Admin\RoomUnavailabilityController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\TimeSlotController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoomCatalogController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.attempt');
});

Route::middleware(['auth', 'active'])->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // Dashboard (Role-dispatched)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile Settings
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    // Room Catalog & Availability
    Route::get('/rooms', [RoomCatalogController::class, 'index'])->name('rooms.catalog');
    Route::get('/rooms/{room}', [RoomCatalogController::class, 'show'])->name('rooms.show');
    Route::get('/rooms/{room}/availability', [RoomCatalogController::class, 'availability'])->name('rooms.availability');

    // User Booking Workflow & History
    Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/create', [BookingController::class, 'create'])->name('bookings.create');
    Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');
    Route::get('/bookings/{booking}', [BookingController::class, 'show'])->name('bookings.show');
    Route::post('/bookings/{booking}/cancel', [BookingController::class, 'cancel'])->name('bookings.cancel');

    // Booking Calendar
    Route::get('/calendar', [CalendarController::class, 'index'])->name('calendar.index');

    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');

    // Admin Routes
    Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function () {
        // Buildings
        Route::resource('buildings', BuildingController::class)->except(['show']);

        // Rooms & Facilities
        Route::resource('rooms', RoomController::class)->except(['show']);
        Route::get('/facilities', [FacilityController::class, 'index'])->name('facilities.index');
        Route::post('/facilities', [FacilityController::class, 'store'])->name('facilities.store');
        Route::put('/facilities/{facility}', [FacilityController::class, 'update'])->name('facilities.update');
        Route::delete('/facilities/{facility}', [FacilityController::class, 'destroy'])->name('facilities.destroy');

        // Time Slots
        Route::get('/time-slots', [TimeSlotController::class, 'index'])->name('time-slots.index');
        Route::post('/time-slots', [TimeSlotController::class, 'store'])->name('time-slots.store');
        Route::put('/time-slots/{time_slot}', [TimeSlotController::class, 'update'])->name('time-slots.update');
        Route::post('/time-slots/{time_slot}/toggle', [TimeSlotController::class, 'toggle'])->name('time-slots.toggle');
        Route::delete('/time-slots/{time_slot}', [TimeSlotController::class, 'destroy'])->name('time-slots.destroy');

        // Maintenance & Unavailability
        Route::get('/unavailabilities', [RoomUnavailabilityController::class, 'index'])->name('unavailabilities.index');
        Route::post('/unavailabilities', [RoomUnavailabilityController::class, 'store'])->name('unavailabilities.store');
        Route::put('/unavailabilities/{unavailability}', [RoomUnavailabilityController::class, 'update'])->name('unavailabilities.update');
        Route::delete('/unavailabilities/{unavailability}', [RoomUnavailabilityController::class, 'destroy'])->name('unavailabilities.destroy');

        // Booking Approval Management
        Route::get('/bookings', [BookingApprovalController::class, 'index'])->name('bookings.index');
        Route::get('/bookings/{booking}', [BookingApprovalController::class, 'show'])->name('bookings.show');
        Route::post('/bookings/{booking}/approve', [BookingApprovalController::class, 'approve'])->name('bookings.approve');
        Route::post('/bookings/{booking}/reject', [BookingApprovalController::class, 'reject'])->name('bookings.reject');
        Route::post('/bookings/{booking}/cancel', [BookingApprovalController::class, 'cancel'])->name('bookings.cancel');

        // Users
        Route::resource('users', UserController::class)->except(['show']);
        Route::post('/users/{user}/toggle', [UserController::class, 'toggle'])->name('users.toggle');

        // Reports
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/pdf', [ReportController::class, 'exportPdf'])->name('reports.pdf');
        Route::get('/reports/excel', [ReportController::class, 'exportExcel'])->name('reports.excel');

        // Settings & Reminders
        Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
        Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');
        Route::post('/settings/reminders', [SettingController::class, 'sendReminders'])->name('settings.reminders');
    });
});
