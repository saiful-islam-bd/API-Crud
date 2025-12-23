<?php

use App\Http\Controllers\API\StudentApiController;
use App\Http\Controllers\API\TestApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

// First api route
Route::get(uri: '/test', action: [TestApiController::class, 'test'])->name(name: 'test-api');

// students api route
Route::apiResource('/students', StudentApiController::class);
