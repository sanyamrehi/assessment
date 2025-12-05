<?php

use App\Http\Controllers\FormSubmissionController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
| API routes for form submission + CRUD operations
|--------------------------------------------------------------------------
*/

// Public form submission endpoint
Route::post('/submit', [FormSubmissionController::class, 'store']);

// API Versioning
Route::prefix('v1')->group(function () {
    // REST API CRUD (Resource Controller)
    Route::apiResource('submissions', FormSubmissionController::class)->except([
        'create', 'edit'
    ]);

    // Extra APIs (Bonus Points)
    Route::prefix('submissions')->group(function () {

        // Export single submission (Optional)
        Route::get('{submission}/export', [FormSubmissionController::class, 'export']);

        // Bulk Insert
        Route::post('bulk', [FormSubmissionController::class, 'bulkStore']);

        // Bulk Delete (expects array of IDs)
        Route::delete('bulk', [FormSubmissionController::class, 'bulkDestroy']);
    });
});

// ---------------------------
// Fallback for unknown routes
// ---------------------------
Route::fallback(function () {
    return response()->json([
        'status'  => 'error',
        'message' => 'API endpoint not found.',
        'code'    => 404,
    ], 404);
});
