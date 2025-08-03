<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WorkoutController;
use App\Http\Controllers\CoachController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/workout', [WorkoutController::class, 'showForm'])->name('workout.form');
Route::post('/workout', [WorkoutController::class, 'generate'])->name('generate.workout');

Route::get('/coach', [CoachController::class, 'showForm'])->name('coach.form');
Route::post('/coach', [CoachController::class, 'generate'])->name('generate.coach');