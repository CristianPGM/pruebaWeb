<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\ExternalApiController;

Route::post('/login', [AuthController::class,'login']);
Route::post('/logout', [AuthController::class,'logout']);

Route::get('/productos/outlet', [ProductController::class, 'index']);
Route::delete('/productos/outlet/{id}', [ProductController::class, 'destroy']);
Route::put('/productos/outlet/{id}', [ProductController::class, 'update']);

