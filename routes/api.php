<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});


Route::get('/rekomendasi', [App\Http\Controllers\API\RekomendasiController::class, 'index']);
Route::get('/wisata', [App\Http\Controllers\API\WisataController::class, 'getWisata']);
Route::get('/wisata/{idWisata}/rute', [App\Http\Controllers\API\WisataController::class, 'getRute']);
Route::get('/hotel', [App\Http\Controllers\API\HotelController::class, 'getHotel']);
// Route::get('/rekomendasi/{latUser}/{lngUser}/{budget}/{durasi}', [App\Http\Controllers\API\RekomendasiController::class, 'rekomendasi']);
// Route::get('/rekomendasi/rute/{latUser}/{lngUser}/{idObjek}', [App\Http\Controllers\API\RekomendasiController::class, 'generateOptimalRoute']);
