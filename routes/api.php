<?php

use App\Http\Controllers\Api\Property\ChangeStatusController;
use App\Http\Controllers\Api\Property\CreateController;
use App\Http\Controllers\Api\Property\SearchController;
use App\Http\Controllers\Api\Property\ShowController;
use App\Http\Controllers\Api\Property\UpdateController;
use Illuminate\Support\Facades\Route;

Route::prefix('property')->group(function () {
    Route::get('/', ShowController::class);
    Route::post('/', CreateController::class);
    Route::post('/{id}', UpdateController::class);
    Route::get('/search', SearchController::class);
    Route::patch('/status/{id}', ChangeStatusController::class);
});