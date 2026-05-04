<?php

use Illuminate\Support\Facades\Route;

// ─────────────────────────────────────────────
//  AUTHENTICATION ROUTES
// ─────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login', [\App\Http\Controllers\Auth\LoginController::class, 'showLoginForm'])
        ->name('login');

    Route::post('/login', [\App\Http\Controllers\Auth\LoginController::class, 'login'])
        ->name('login.submit')
        ->middleware('throttle:10,1'); // rate limit: 10 attempts per minute
});

Route::post('/logout', [\App\Http\Controllers\Auth\LogoutController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');

// ─────────────────────────────────────────────
//  ADMIN ROUTES (protected)
// ─────────────────────────────────────────────
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'admin'])
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])
            ->name('dashboard');

        // Profile
        Route::get('/profile', [\App\Http\Controllers\Admin\ProfileController::class, 'index'])
            ->name('profile.index');
        Route::post('/profile', [\App\Http\Controllers\Admin\ProfileController::class, 'update'])
            ->name('profile.update');

        // Hero
        Route::resource('hero', \App\Http\Controllers\Admin\HeroController::class);

        // Projects
        Route::resource('projects', \App\Http\Controllers\Admin\ProjectController::class);

        // Skills
        Route::resource('skills', \App\Http\Controllers\Admin\SkillController::class);

        // Services
        Route::resource('services', \App\Http\Controllers\Admin\ServiceController::class);

        // Messages
        Route::get('/messages', [\App\Http\Controllers\Admin\MessageController::class, 'index'])
            ->name('messages.index');
        Route::get('/messages/{message}', [\App\Http\Controllers\Admin\MessageController::class, 'show'])
            ->name('messages.show');
        Route::delete('/messages/{message}', [\App\Http\Controllers\Admin\MessageController::class, 'destroy'])
            ->name('messages.destroy');

        // Mail / Reply
        Route::post('/messages/{message}/reply', [\App\Http\Controllers\Admin\MailController::class, 'reply'])
            ->name('messages.reply');

        // Site Settings
        Route::get('/settings', [\App\Http\Controllers\Admin\SettingController::class, 'index'])
            ->name('settings.index');
        Route::post('/settings', [\App\Http\Controllers\Admin\SettingController::class, 'update'])
            ->name('settings.update');

        // File Uploads
        Route::post('/upload', [\App\Http\Controllers\Admin\UploadController::class, 'store'])
            ->name('upload.store');
        Route::delete('/upload', [\App\Http\Controllers\Admin\UploadController::class, 'destroy'])
            ->name('upload.destroy');
    });

// ─────────────────────────────────────────────
//  FRONTEND ROUTES
// ─────────────────────────────────────────────
Route::get('/', [\App\Http\Controllers\Frontend\HomeController::class, 'index'])
    ->name('home');

Route::get('/about', [\App\Http\Controllers\Frontend\AboutController::class, 'index'])
    ->name('about');

Route::get('/projects', [\App\Http\Controllers\Frontend\ProjectController::class, 'index'])
    ->name('projects');

Route::get('/contact', [\App\Http\Controllers\Frontend\ContactController::class, 'index'])
    ->name('contact');

Route::post('/contact', [\App\Http\Controllers\Frontend\ContactController::class, 'send'])
    ->name('contact.send')
    ->middleware('throttle:5,1'); // rate limit: 5 per minute

// Redirect root admin to dashboard
Route::get('/admin', function () {
    return redirect()->route('admin.dashboard');
})->middleware(['auth', 'admin']);
