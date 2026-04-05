<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\api\v1\admin\AdminPackageController;
use App\Http\Controllers\api\v1\admin\CurrencyController;
use App\Http\Controllers\api\v1\admin\OrderController;

use App\Http\Controllers\api\v1\user\PackageController;

use App\Http\Controllers\api\v1\auth\LoginController;

Route::post("login", [LoginController::class, "login"]);

// ___________________________ Admin ___________________________
Route::middleware(['auth:sanctum', 'IsAdmin'])
->prefix("admin")->group(function(){
    Route::resource("package", AdminPackageController::class);
    Route::resource("currency", CurrencyController::class);

    Route::controller(OrderController::class)
    ->prefix('orders')->group(function(){
        Route::get('/', 'view');
        Route::put('/status/{id}', 'status');
    });
});

// ____________________________ User ____________________________
Route::middleware(['auth:sanctum', 'IsUser'])
->prefix("user")->group(function(){
    Route::controller(PackageController::class)
    ->prefix('packages')->group(function(){
        Route::get('/lists', 'lists');
        Route::get('/', 'view');
        Route::post('/make_order', 'make_order');
    });
    Route::controller(PackageController::class)
    ->prefix('orders')->group(function(){
        Route::get('/history', 'order_history');
    });
});
