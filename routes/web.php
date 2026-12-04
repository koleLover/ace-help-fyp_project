<?php

use App\Http\Controllers\JourneyController;
use Illuminate\Support\Facades\Route;

Route::get('/', [JourneyController::class, 'home'])->name('home');

Route::get('/general-info', [JourneyController::class, 'general'])->name('general');

Route::get('/roles/{slug}', [JourneyController::class, 'role'])
    ->where('slug', 'firm|cosec|assistant|director')
    ->name('role');

Route::get("/videos", [JourneyController::class, "videos"])->name("videos");
Route::get('/modules', [JourneyController::class, 'modulesIndex'])->name('modules.all');
Route::get('/modules/{slug}', [JourneyController::class, 'modules'])->name('modules');
Route::get('/roles', [JourneyController::class, 'roles'])->name('roles');
