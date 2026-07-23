<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Cookie;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\VaultPassController;
use App\Http\Controllers\SecureShareController;
use App\Http\Controllers\VaultCheckController;
use App\Http\Controllers\PhishGuardController;
use App\Http\Controllers\PassGuardController;
use App\Http\Controllers\PrivacyCleanerController;
use App\Http\Controllers\ShortenerController;
use App\Http\Controllers\ScannerController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AIController;
use App\Http\Controllers\GoogleAuthController;
use App\Http\Controllers\InteractionController;
use App\Http\Controllers\FeedbackController;

// ========== Auth Routes (Breeze) ==========
require __DIR__.'/auth.php';

// ========== Dashboard ==========
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// ========== Profile Routes ==========
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ========== Google Login ==========
Route::get('/auth/google/redirect', [GoogleAuthController::class, 'redirect'])->name('auth.google.redirect');
Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])->name('auth.google.callback');

// ========== VaultPass ==========
Route::prefix('vaultpass')->middleware(['auth', App\Http\Middleware\CheckSectionActive::class . ':VaultPass'])->group(function () {
    Route::get('/', [VaultPassController::class, 'index'])->name('vaultpass.index');
    Route::get('/create', [VaultPassController::class, 'create'])->name('vaultpass.create');
    Route::post('/store', [VaultPassController::class, 'store'])->name('vaultpass.store');
    Route::get('/export', [VaultPassController::class, 'exportCSV'])->name('vaultpass.export');
    Route::post('/generate-password', [VaultPassController::class, 'generatePassword'])->name('vaultpass.generate');
    Route::get('/{id}', [VaultPassController::class, 'show'])->name('vaultpass.show');
    Route::delete('/{id}', [VaultPassController::class, 'destroy'])->name('vaultpass.destroy');
});

// ========== SecureShare ==========
Route::prefix('secureshare')->middleware(['auth', App\Http\Middleware\CheckSectionActive::class . ':SecureShare'])->group(function () {
    Route::get('/', [SecureShareController::class, 'index'])->name('secureshare.index');
    Route::get('/upload', [SecureShareController::class, 'create'])->name('secureshare.create');
    Route::post('/upload', [SecureShareController::class, 'store'])->name('secureshare.store');
    Route::match(['get', 'post'], '/download/{token}', [SecureShareController::class, 'download'])->name('secureshare.download');
    Route::get('/preview/{token}', [SecureShareController::class, 'preview'])->name('secureshare.preview');
    Route::delete('/{id}', [SecureShareController::class, 'destroy'])->name('secureshare.destroy');
});

// ========== VaultCheck ==========
Route::prefix('vaultcheck')->middleware(['auth', App\Http\Middleware\CheckSectionActive::class . ':VaultCheck'])->group(function () {
    Route::get('/', [VaultCheckController::class, 'index'])->name('vaultcheck.index');
    Route::post('/check', [VaultCheckController::class, 'check'])->name('vaultcheck.check');
    Route::get('/history', [VaultCheckController::class, 'history'])->name('vaultcheck.history');
});

// ========== PhishGuard ==========
Route::prefix('phishguard')->middleware(['auth', App\Http\Middleware\CheckSectionActive::class . ':PhishGuard'])->group(function () {
    Route::get('/', [PhishGuardController::class, 'index'])->name('phishguard.index');
    Route::post('/analyze', [PhishGuardController::class, 'analyze'])->name('phishguard.analyze');
});

// ========== Shortener ==========
Route::prefix('shortener')->middleware(['auth', App\Http\Middleware\CheckSectionActive::class . ':Shortener'])->group(function () {
    Route::get('/', [ShortenerController::class, 'index'])->name('shortener.index');
    Route::post('/shorten', [ShortenerController::class, 'shorten'])->name('shortener.shorten');
    Route::get('/{code}', [ShortenerController::class, 'redirect'])->name('shortener.redirect');
    Route::delete('/{id}', [ShortenerController::class, 'destroy'])->name('shortener.destroy');
});

// ========== PassGuard ==========
Route::prefix('passguard')->middleware(['auth', App\Http\Middleware\CheckSectionActive::class . ':PassGuard'])->group(function () {
    Route::get('/', [PassGuardController::class, 'index'])->name('passguard.index');
    Route::post('/check', [PassGuardController::class, 'check'])->name('passguard.check');
});

// ========== PrivacyCleaner ==========
Route::prefix('privacy')->middleware(['auth', App\Http\Middleware\CheckSectionActive::class . ':PrivacyCleaner'])->group(function () {
    Route::get('/', [PrivacyCleanerController::class, 'index'])->name('privacy.index');
    Route::post('/request-deletion', [PrivacyCleanerController::class, 'store'])->name('privacy.store');
    Route::get('/guide/{platform}', [PrivacyCleanerController::class, 'guide'])->name('privacy.guide');
});

// ========== Scanner ==========
Route::prefix('scanner')->middleware(['auth', App\Http\Middleware\CheckSectionActive::class . ':Scanner'])->group(function () {
    Route::get('/', [App\Http\Controllers\ScannerController::class, 'index'])->name('scanner.index');
    Route::post('/scan', [App\Http\Controllers\ScannerController::class, 'scan'])->name('scanner.scan');
});

// ========== AI Assistant ==========
Route::prefix('ai')->middleware(['auth', App\Http\Middleware\CheckSectionActive::class . ':AI Assistant'])->group(function () {
    Route::get('/', [AIController::class, 'index'])->name('ai.index');
    Route::post('/generate-password', [AIController::class, 'generatePassword'])->name('ai.generate-password');
    Route::post('/analyze-link', [AIController::class, 'analyzeLink'])->name('ai.analyze-link');
    Route::post('/security-advice', [AIController::class, 'securityAdvice'])->name('ai.security-advice');
    Route::post('/evaluate-password', [AIController::class, 'evaluatePassword'])->name('ai.evaluate-password');
});

// ==========================================
// Admin Routes
// ==========================================
Route::prefix('admin')->middleware(['auth'])->group(function () {
    Route::get('/', function() { return redirect()->route('admin.dashboard'); });
    Route::get('/dashboard', [App\Http\Controllers\Admin\AdminDashboardController::class, 'index'])->name('admin.dashboard');

    Route::resource('users', App\Http\Controllers\Admin\UserController::class)->names([
        'index' => 'admin.users.index',
        'create' => 'admin.users.create',
        'store' => 'admin.users.store',
        'show' => 'admin.users.show',
        'edit' => 'admin.users.edit',
        'update' => 'admin.users.update',
        'destroy' => 'admin.users.destroy',
    ]);
    Route::post('users/{id}/ban', [App\Http\Controllers\Admin\UserController::class, 'ban'])->name('admin.users.ban');
    Route::post('users/{id}/unban', [App\Http\Controllers\Admin\UserController::class, 'unban'])->name('admin.users.unban');

    Route::resource('roles', App\Http\Controllers\Admin\RoleController::class)->names([
        'index' => 'admin.roles.index',
        'create' => 'admin.roles.create',
        'store' => 'admin.roles.store',
        'show' => 'admin.roles.show',
        'edit' => 'admin.roles.edit',
        'update' => 'admin.roles.update',
        'destroy' => 'admin.roles.destroy',
    ]);

    Route::get('/sections', [App\Http\Controllers\Admin\SectionController::class, 'index'])->name('admin.sections');
    Route::patch('/sections/{id}/toggle', [App\Http\Controllers\Admin\SectionController::class, 'toggle'])->name('admin.sections.toggle');
    Route::post('/sections/order', [App\Http\Controllers\Admin\SectionController::class, 'updateOrder'])->name('admin.sections.order');

    Route::get('/settings', [App\Http\Controllers\Admin\SettingsController::class, 'index'])->name('admin.settings');
    Route::post('/settings', [App\Http\Controllers\Admin\SettingsController::class, 'update'])->name('admin.settings.update');

    Route::get('/notifications', [App\Http\Controllers\Admin\NotificationController::class, 'index'])->name('admin.notifications');
    Route::post('/notifications/{id}/mark-read', [App\Http\Controllers\Admin\NotificationController::class, 'markRead'])->name('admin.notifications.mark-read');
    Route::delete('/notifications/{id}', [App\Http\Controllers\Admin\NotificationController::class, 'destroy'])->name('admin.notifications.delete');

    // ===== Email Routes =====
    Route::get('/email', [App\Http\Controllers\Admin\EmailController::class, 'index'])->name('admin.email.index');
    Route::post('/email/send', [App\Http\Controllers\Admin\EmailController::class, 'send'])->name('admin.email.send');

    Route::prefix('api')->group(function () {
        Route::get('/stats', [App\Http\Controllers\Admin\AdminDashboardController::class, 'getLiveStats'])->name('admin.api.stats');
        Route::get('/chart-data', [App\Http\Controllers\Admin\AdminDashboardController::class, 'getChartData'])->name('admin.api.chart');
    });

    Route::get('/export/pdf', [App\Http\Controllers\Admin\AdminDashboardController::class, 'exportPDF'])->name('admin.export.pdf');

    Route::get('/feedback', [FeedbackController::class, 'adminStats'])->name('admin.feedback');
});

// ==========================================
// Interaction Routes
// ==========================================
Route::middleware('auth')->group(function () {
    Route::post('/support', [InteractionController::class, 'support'])->name('interaction.support');
    Route::post('/like', [InteractionController::class, 'like'])->name('interaction.like');
    Route::post('/rate', [InteractionController::class, 'rate'])->name('interaction.rate');
    Route::get('/supporters', [InteractionController::class, 'supporters'])->name('interaction.supporters');
    Route::get('/interaction/stats/{service}', [InteractionController::class, 'getStats'])->name('interaction.stats');
});

// ==========================================
// Feedback Routes
// ==========================================
Route::middleware('auth')->group(function () {
    Route::post('/feedback', [FeedbackController::class, 'store'])->name('feedback.store');
    Route::get('/feedback/stats', [FeedbackController::class, 'stats'])->name('feedback.stats');
    Route::get('/feedback/user', [FeedbackController::class, 'userFeedback'])->name('feedback.user');
});

// ==========================================
// Feedback Testimonials
// ==========================================
Route::get('/testimonials', [FeedbackController::class, 'testimonials'])->name('feedback.testimonials');
