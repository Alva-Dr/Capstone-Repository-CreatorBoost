<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\KeywordController;
use App\Http\Controllers\VideoAnalysisController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/demo-login', [AuthController::class, 'demoLogin'])->name('demo.login');
    Route::post('/demo-login/admin', [AuthController::class, 'demoAdminLogin'])->name('demo.admin.login');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Super Admin Routes
    Route::post('/admin/users/{user}/update', [\App\Http\Controllers\AdminController::class, 'updateUser'])->name('admin.users.update');
    Route::post('/admin/users/{user}/delete', [\App\Http\Controllers\AdminController::class, 'deleteUser'])->name('admin.users.delete');

    // Keyword library
    Route::post('/keywords', [KeywordController::class, 'store'])->name('keywords.store');
    Route::get('/keywords/recommended', [KeywordController::class, 'recommended'])->name('keywords.recommended');

    // Read an uploaded video and turn it into keyword, tag, and description drafts.
    Route::post('/video-analysis', [VideoAnalysisController::class, 'store'])->name('video-analysis.store');
    Route::get('/video-analysis/{analysis}', [VideoAnalysisController::class, 'show'])->name('video-analysis.show');
});
