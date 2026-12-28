<?php

use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ProjectController::class, 'portfolio'])->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');

    Route::middleware('portfolio.owner')->group(function () {
        Route::get('manage-projects', [ProjectController::class, 'index'])
            ->name('projects.manage')
            ->middleware('portfolio.signed');
        Route::post('projects', [ProjectController::class, 'store'])
            ->name('projects.store');
        Route::put('projects/{project}', [ProjectController::class, 'update'])
            ->name('projects.update');
        Route::delete('projects/{project}', [ProjectController::class, 'destroy'])
            ->name('projects.destroy');
    });
});

require __DIR__.'/settings.php';
