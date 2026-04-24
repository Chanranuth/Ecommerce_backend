<?php

use App\Http\Controllers\APIController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post("/comfirm_sale", [APIController::class,"ComfirmSale"]);
Route::post("/update_qty", [APIController::class,"UpdateQty"]);
Route::post("/get_hold_product", [APIController::class,"getHoldProduct"]);
Route::post("/hold_insert", [APIController::class,"getHoldInsert"]);
Route::post("/get_category", [APIController::class,"getCategory"]);
Route::post("/get_all_product", [APIController::class,"getAllProducts"]);
Route::post("/get_user_info", [APIController::class,"getUserInfo"]);
Route::get("/test", [APIController::class,"testRoute"]);
Route::post("/get_module_v2", [APIController::class,"getModule"]);
Route::get("/get_module", [APIController::class,"getModule"]);
Route::post("/user_login", [APIController::class,"userLogin"]);