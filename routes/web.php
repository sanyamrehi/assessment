<?php

use App\Http\Controllers\FormSubmissionController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Landing Page Route
Route::get('/', function () {
    return view('landing');
})->name('home');

// Form Submission Routes
Route::post('/submit', [FormSubmissionController::class, 'store'])->name('submit.form');

// Dashboard Routes
Route::prefix('submissions')->group(function () {
    Route::get('/', [FormSubmissionController::class, 'index'])->name('submissions.index');
    Route::get('/create', [FormSubmissionController::class, 'create'])->name('submissions.create');
    Route::post('/', [FormSubmissionController::class, 'store'])->name('submissions.store');
    Route::get('/{submission}', [FormSubmissionController::class, 'show'])->name('submissions.show');
    Route::get('/{submission}/edit', [FormSubmissionController::class, 'edit'])->name('submissions.edit');
    Route::put('/{submission}', [FormSubmissionController::class, 'update'])->name('submissions.update');
    Route::delete('/{submission}', [FormSubmissionController::class, 'destroy'])->name('submissions.destroy');
});
