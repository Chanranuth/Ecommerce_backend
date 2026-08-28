<?php

use App\Http\Controllers\APIController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');


Route::post('/login', [APIController::class, 'userLogin']);
Route::post('/register', [APIController::class, 'store']);
Route::get('/test', [APIController::class, 'testRoute']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/UploadUsersImage', [APIController::class, 'uploadUsersImage']);
    Route::post('/count_hold_sale', [APIController::class, 'countHoldSale']);
    Route::post('/comfirm_sale', [APIController::class, 'confirmSale']);
    Route::post('/update_qty', [APIController::class, 'updateQty']);
    Route::post('/get_hold_product', [APIController::class, 'getHoldProduct']);
    Route::post('/hold_insert', [APIController::class, 'holdInsert']);
    Route::post('/get_category', [APIController::class, 'getCategory']);
    Route::post('/get_all_product', [APIController::class, 'getAllProducts']);
    Route::post('/get_user_info', [APIController::class, 'getUserInfo']);
    Route::post('/get_module_v2', [APIController::class, 'getModule']);
    Route::get('/get_module', [APIController::class, 'getModule']);
});