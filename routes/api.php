<?php

use App\Http\Controllers\Api\AlatMedisController;

Route::apiResource('alat', AlatMedisController::class);

use Illuminate\Support\Facades\Route;

Route::get('/cek', function () {
    return response()->json([
        'status' => 'API OK'
    ]);
});
Route::apiResource('alat', AlatMedisApiController::class);