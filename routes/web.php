<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminContentController;
use App\Http\Controllers\AdminSettingsController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ExperienceController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TechnologyController;
use App\Http\Controllers\VersionController;
use App\Http\Controllers\WelcomeController;
use App\Http\Middleware\EnsureAdmin;
use App\Support\ContentSections;
use Illuminate\Support\Facades\Route;

Route::get('/', [WelcomeController::class, 'index'])->name('welcome');

Route::get('/projets', [ProjectController::class, 'index'])->name('projets');
Route::get('/technologie', [TechnologyController::class, 'index'])->name('technologie');
Route::get('/experience', [ExperienceController::class, 'index'])->name('experience');
Route::get('/contact', [ContactController::class, 'show'])->name('contact');
Route::post('/contact', [ContactController::class, 'submit'])->name('contact.submit');

Route::get('/versions', [VersionController::class, 'index'])->name('versions.index');
Route::get('/versions/{slug}', [VersionController::class, 'show'])->name('versions.show');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'show'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->middleware('throttle:5,1')->name('login.submit');

    Route::middleware(EnsureAdmin::class)->group(function () {
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
        Route::get('/', [AdminContentController::class, 'index'])->name('index');
        Route::get('/parametres', [AdminSettingsController::class, 'edit'])->name('settings');
        Route::put('/parametres', [AdminSettingsController::class, 'update'])->middleware('throttle:5,1')->name('settings.update');

        Route::whereIn('section', array_keys(ContentSections::all()))->group(function () {
            Route::get('/{section}', [AdminContentController::class, 'edit'])->name('edit');
            Route::put('/{section}', [AdminContentController::class, 'update'])->name('update');
            Route::delete('/{section}', [AdminContentController::class, 'reset'])->name('reset');
        });
    });
});
