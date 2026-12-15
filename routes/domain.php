<?php

use App\Http\Controllers\Domain\PledgeController;
use App\Http\Controllers\Domain\ProgressController;
use App\Http\Controllers\Domain\ReadingLogController;
use App\Http\Controllers\Domain\SponsorController;
use App\Http\Controllers\Domain\StudentController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('progress', ProgressController::class)->name('progress');
    Route::resource('students', StudentController::class);
    Route::resource('sponsors', SponsorController::class);
    Route::resource('pledges', PledgeController::class)->except(['index', 'show']);
    Route::resource('reading-logs', ReadingLogController::class)->except(['index', 'show']);
});
