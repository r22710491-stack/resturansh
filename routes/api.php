<?php

use App\Http\Controllers\HavapeymaController;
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
Route::post('food/store',[\App\Http\Controllers\FoodController::class,'store']);
Route::get('food/{food}/show',[\App\Http\Controllers\FoodController::class,'show']);
Route::put('food/{food}/update',[\App\Http\Controllers\FoodController::class,'update']);
Route::delete('food/{food}/delete',[\App\Http\Controllers\FoodController::class,'delete']);
Route::post('userfood/store',[\App\Http\Controllers\UserfoodsController::class,'store']);
Route::get('userfood/{userfood}/show',[\App\Http\Controllers\UserfoodsController::class,'show']);
Route::put('userfood/{userfood}/update',[\App\Http\Controllers\UserfoodsController::class,'update']);
Route::delete('userfood/{userfood}/delete',[\App\Http\Controllers\UserfoodsController::class,'delete']);
Route::get('userfood/{userfood}/token',[\App\Http\Controllers\UserfoodsController::class,'token']);

Route::post('orderfoods/store',[\App\Http\Controllers\OrderfoodsController::class,'store']);
Route::get('orderfoods/{orderfoods}/show',[\App\Http\Controllers\OrderfoodsController::class,'show']);
Route::put('orderfoods/{orderfoods}/update',[\App\Http\Controllers\OrderfoodsController::class,'update']);
Route::delete('orderfoods/{orderfoods}/delete',[\App\Http\Controllers\OrderfoodsController::class,'delete']);

