<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Student\ProfileController;
use App\Http\Controllers\Admin\StudentController as AdminStudentController;

// ==================== ADMIN ROUTES ====================
Route::middleware(['auth:admin'])->prefix('admin')->name('admin.')->group(function () {
    // Profile routes
    Route::get('/profile', [App\Http\Controllers\Admin\AdminController::class, 'showProfile'])->name('profile');
    Route::post('/profile', [App\Http\Controllers\Admin\AdminController::class, 'updateProfile'])->name('profile.update');
    
    // ===== NOTIFICATIONS ROUTES (FIXED) =====
    Route::get('/notifications', [App\Http\Controllers\Admin\NotificationController::class, 'index'])->name('notifications');
    Route::post('/notifications/{id}/approve', [App\Http\Controllers\Admin\NotificationController::class, 'approve'])->name('notifications.approve');
    Route::post('/notifications/{id}/reject', [App\Http\Controllers\Admin\NotificationController::class, 'reject'])->name('notifications.reject');
    Route::delete('/notifications/{id}', [App\Http\Controllers\Admin\NotificationController::class, 'destroy'])->name('notifications.delete');
    Route::delete('/notifications/delete-old', [App\Http\Controllers\Admin\NotificationController::class, 'destroyOld'])->name('notifications.delete-old');
    
    // Help and contact routes
    Route::get('/help', function () {
        return view('admin.help');
    })->name('help');
    Route::get('/contact-support', function () {
        return view('admin.contact');
    })->name('contact');
});

// ==================== STUDENT ROUTES ====================
Route::middleware(['auth:student'])->prefix('student')->name('student.')->group(function () {
    // Document request routes
    Route::get('/request-document', [ProfileController::class, 'showRequestDocument'])->name('request_document');
    Route::post('/profile/request-document', [ProfileController::class, 'requestDocument'])->name('profile.request_document');
    
    // Profile routes
    Route::get('/profile', [ProfileController::class, 'showProfile'])->name('profile');
    Route::post('/profile', [ProfileController::class, 'updateProfile'])->name('profile.update');
    Route::post('/profile/request-edit', [ProfileController::class, 'requestProfileEdit'])->name('profile.request_edit');
    
    // Notifications routes
    Route::get('/notifications', [ProfileController::class, 'notifications'])->name('notifications');
    Route::delete('/notifications/{id}', [ProfileController::class, 'deleteNotification'])->name('notifications.delete');
    Route::delete('/notifications/delete-read', [ProfileController::class, 'deleteReadNotifications'])->name('notifications.delete-read');
    Route::delete('/notifications/delete-old', [ProfileController::class, 'deleteOldNotifications'])->name('notifications.delete-old');
    
    // Help and contact routes
    Route::get('/help', function () {
        return view('student.help');
    })->name('help');
    Route::get('/contact-support', function () {
        return view('student.contact');
    })->name('contact');
});