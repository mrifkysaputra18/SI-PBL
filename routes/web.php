<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GroupController;
use App\Http\Controllers\CriterionController;
use App\Http\Controllers\GroupScoreController;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('groups', GroupController::class);
Route::resource('criteria', CriterionController::class)->parameters(['criteria' => 'criterion']);

Route::get('scores/create', [GroupScoreController::class, 'create'])->name('scores.create');
Route::post('scores', [GroupScoreController::class, 'store'])->name('scores.store');
Route::get('scores/{group}', [GroupScoreController::class, 'show'])->name('scores.show');
