<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\FeeController;
use App\Http\Controllers\FeeCategoryController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Route;

// Welcome page
Route::get('/', function () {
    return view('welcome');
});

// Custom login routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Password reset routes (Breeze)
Route::get('/forgot-password', function () {
    return view('auth.forgot-password');
})->middleware('guest')->name('password.request');

// Password reset email
Route::post('/forgot-password', function () {
    // Placeholder for password reset
    return back()->with('status', 'Password reset link sent!');
})->middleware('guest')->name('password.email');

// Authenticated routes
Route::middleware(['auth', 'account.lock'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Students (search must be BEFORE resource route to avoid conflict with show)
    Route::get('/students/search/ajax', [StudentController::class, 'search'])->name('students.search');
    Route::resource('students', StudentController::class);

    // Fees (by-class must be BEFORE resource route to avoid conflict with show)
    Route::get('/fees/by-class/{class}', [FeeController::class, 'byClass'])->name('fees.by-class');
    Route::resource('fees', FeeController::class);

    // Fee Categories
    Route::resource('fee-categories', FeeCategoryController::class);

    // Payments
    Route::resource('payments', PaymentController::class);
    Route::get('/payments/{payment}/receipt', [PaymentController::class, 'receipt'])->name('payments.receipt');
    Route::get('/receipt/verify', [PaymentController::class, 'verify'])->name('payments.verify');

    // Reports
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/financial', [ReportController::class, 'financial'])->name('reports.financial');
    Route::get('/reports/financial/pdf', [ReportController::class, 'financialPdf'])->name('reports.financial.pdf');
    Route::get('/reports/students', [ReportController::class, 'students'])->name('reports.students');
    Route::get('/reports/students/pdf', [ReportController::class, 'studentsPdf'])->name('reports.students.pdf');
    Route::get('/reports/class-performance', [ReportController::class, 'classPerformance'])->name('reports.class-performance');

    // Notifications
    Route::resource('notifications', NotificationController::class)->except(['edit', 'update']);
    Route::post('/notifications/{notification}/mark-read', [NotificationController::class, 'markAsRead'])->name('notifications.mark-read');
    Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllRead'])->name('notifications.mark-all-read');
    Route::get('/notifications/unread/count', [NotificationController::class, 'unreadCount'])->name('notifications.unread-count');
    Route::get('/notifications/latest/json', [NotificationController::class, 'latest'])->name('notifications.latest');

    // Settings
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::get('/settings/users', [SettingsController::class, 'users'])->name('settings.users');
    Route::get('/settings/users/create', [SettingsController::class, 'createUser'])->name('settings.users.create');
    Route::post('/settings/users', [SettingsController::class, 'storeUser'])->name('settings.users.store');
    Route::get('/settings/users/{user}/edit', [SettingsController::class, 'editUser'])->name('settings.users.edit');
    Route::put('/settings/users/{user}', [SettingsController::class, 'updateUser'])->name('settings.users.update');
    Route::delete('/settings/users/{user}', [SettingsController::class, 'destroyUser'])->name('settings.users.destroy');
    Route::get('/settings/backup', [SettingsController::class, 'backup'])->name('settings.backup');
    Route::post('/settings/backup/run', [SettingsController::class, 'runBackup'])->name('settings.backup.run');
    Route::post('/settings/restore', function() { return back()->with('error', 'Restore functionality requires database CLI tools.'); })->name('settings.restore');
    Route::get('/settings/school-profile', [SettingsController::class, 'schoolProfile'])->name('settings.school-profile');
    Route::post('/settings/school-profile', [SettingsController::class, 'updateSchoolProfile'])->name('settings.school-profile.update');

    // Settings - Update
    Route::put('/settings', [SettingsController::class, 'update'])->name('settings.update');
    Route::put('/settings/users/{user}/unlock', [SettingsController::class, 'unlockUser'])->name('settings.users.unlock');
    Route::post('/settings/users/{user}/unlock-alt', [SettingsController::class, 'unlockUser'])->name('settings.users.unlock.alt');

    // Activity Logs
    Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index');
    Route::delete('/activity-logs', [ActivityLogController::class, 'clear'])->name('activity-logs.clear');

    // Profile routes (from Breeze)
    Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [App\Http\Controllers\ProfileController::class, 'destroy'])->name('profile.destroy');
});
