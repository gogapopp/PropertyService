<?php

use App\Http\Controllers\Api\Property\ChangeStatusController;
use App\Http\Controllers\Api\Property\CreateController;
use App\Http\Controllers\Api\Property\SearchController;
use App\Http\Controllers\Api\Property\ShowController;
use App\Http\Controllers\Api\Property\UpdateController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});