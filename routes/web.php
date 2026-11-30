<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\ExperienceController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TechnologyController;
use App\Http\Controllers\VersionController;
use App\Http\Controllers\WelcomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [WelcomeController::class, 'index'])->name('welcome');

Route::get('/projets', [ProjectController::class, 'index'])->name('projets');
Route::get('/technologie', [TechnologyController::class, 'index'])->name('technologie');
Route::get('/experience', [ExperienceController::class, 'index'])->name('experience');
Route::get('/contact', [ContactController::class, 'show'])->name('contact');
Route::post('/contact', [ContactController::class, 'submit'])->name('contact.submit');

Route::get('/versions', [VersionController::class, 'index'])->name('versions.index');
Route::get('/versions/{slug}', [VersionController::class, 'show'])->name('versions.show');
