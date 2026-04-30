<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\AIController;
use App\Http\Controllers\PeminjamanController;

Route::get('/test', function () {
    return response()->json([
        'message' => 'API jalan'
    ]);
});
Route::apiResource('books', BookController::class);
Route::post('/ai/recommend-book', [AIController::class, 'recommend']);
Route::post('/ai/chat', [AIController::class, 'chat']);

Route::get('peminjaman', [PeminjamanController::class, 'index']);
Route::post('peminjaman', [PeminjamanController::class, 'store']);
Route::put('peminjaman/{id}/kembali', [PeminjamanController::class, 'kembali']);
Route::delete('peminjaman/{id}', [PeminjamanController::class, 'destroy']);
