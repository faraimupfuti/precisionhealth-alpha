<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DiagnosisController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [DiagnosisController::class, 'index'])->name('diagnosis.index');
Route::post('/analyze', [DiagnosisController::class, 'analyze'])->name('diagnosis.analyze');
Route::get('/report', [DiagnosisController::class, 'report'])->name('diagnosis.report');
