<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\BookController;
use App\Http\Controllers\Api\StudentController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Route bawaan (opsional, biarin aja)
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Route API Buku (Latihan tadi)
Route::apiResource('books', BookController::class);

// Route API Student (Tugas dari Dosen)
Route::apiResource('students', StudentController::class);
