<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminContentController;
use App\Http\Controllers\AdminSettingsController;
use App\Http\Controllers\AdminSiteController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ExperienceController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TechnologyController;
use App\Http\Controllers\WelcomeController;
use App\Http\Middleware\EnsureAdmin;
use App\Support\ContentSections;
use Illuminate\Support\Facades\Route;

foreach (['fr' => '', 'en' => 'en', 'ja' => 'ja'] as $locale => $prefix) {
    Route::prefix($prefix)
        ->name($locale === 'fr' ? '' : "{$locale}.")
        ->middleware("locale:{$locale}")
        ->group(function () {
            Route::get('/', [WelcomeController::class, 'index'])->name('welcome');
            Route::get('/projets', [ProjectController::class, 'index'])->name('projets');
            Route::get('/technologie', [TechnologyController::class, 'index'])->name('technologie');
            Route::get('/experience', [ExperienceController::class, 'index'])->name('experience');
            Route::get('/contact', [ContactController::class, 'show'])->name('contact');
            Route::post('/contact', [ContactController::class, 'submit'])->name('contact.submit');
            Route::get('/apps', [PageController::class, 'apps'])->name('apps');
            Route::get('/conditions', [PageController::class, 'conditions'])->name('conditions');
            Route::get('/confidentialite', [PageController::class, 'privacy'])->name('confidentialite');
            Route::get('/tokushoho', [PageController::class, 'tokushoho'])->name('tokushoho');
        });
}

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'show'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->middleware('throttle:5,1')->name('login.submit');

    Route::middleware(EnsureAdmin::class)->group(function () {
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
        Route::get('/', [AdminContentController::class, 'index'])->name('index');
        Route::get('/parametres', [AdminSettingsController::class, 'edit'])->name('settings');
        Route::put('/parametres', [AdminSettingsController::class, 'update'])->middleware('throttle:5,1')->name('settings.update');
        Route::get('/coordonnees', [AdminSiteController::class, 'site'])->name('site');
        Route::put('/coordonnees', [AdminSiteController::class, 'updateSite'])->name('site.update');
        Route::delete('/coordonnees', [AdminSiteController::class, 'resetSite'])->name('site.reset');
        Route::get('/textes', [AdminSiteController::class, 'texts'])->name('texts');
        Route::put('/textes', [AdminSiteController::class, 'updateTexts'])->name('texts.update');
        Route::delete('/textes', [AdminSiteController::class, 'resetTexts'])->name('texts.reset');

        Route::whereIn('section', array_keys(ContentSections::all()))->group(function () {
            Route::get('/{section}', [AdminContentController::class, 'edit'])->name('edit');
            Route::put('/{section}', [AdminContentController::class, 'update'])->name('update');
            Route::delete('/{section}', [AdminContentController::class, 'reset'])->name('reset');
        });
    });
});
