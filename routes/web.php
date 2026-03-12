<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CalculatorController;
use App\Http\Controllers\BMICalculatorController;
use App\Http\Controllers\HomeController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Calculator routes
Route::get('/', [CalculatorController::class, 'index'])->name('calculator');
Route::post('/result', [CalculatorController::class, 'result'])->name('result');

// BMI Calculator routes
Route::get('/bmi', [BMICalculatorController::class, 'index'])->name('bmi.form');
Route::post('/bmi/calculate', [BMICalculatorController::class, 'calculate'])->name('bmi.calculate');

// Auth routes (Laravel's built-in authentication)
Auth::routes();

// Home route after login
Route::get('/home', [HomeController::class, 'index'])->name('home');
