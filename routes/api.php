<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\ServiceController;

Route::post(
    '/login',
    [AuthController::class,'login']
);

Route::get(
    '/services',
    [ServiceController::class,'index']
);

Route::get(
    '/services/{service}',
    [ServiceController::class,'show']
);

Route::middleware([
    'auth:sanctum'
])->group(function () {

    Route::post(
        '/logout',
        [AuthController::class,'logout']
    );

    Route::post(
        '/orders',
        [OrderController::class,'store']
    );

});

use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\LocationController;

Route::get(
    '/categories',
    [CategoryController::class,'index']
);

Route::get(
    '/locations/governorates',
    [LocationController::class,'governorates']
);

Route::get(
    '/locations/governorates/{id}/districts',
    [LocationController::class,'districts']
);
