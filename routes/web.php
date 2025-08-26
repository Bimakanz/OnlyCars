<?php

use App\Http\Controllers\CreateController;
use App\Http\Controllers\CarsController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\WelcomeController;
use Illuminate\Support\Facades\Route;


Route::resource(name: 'home', controller: WelcomeController::class);
Route::resource(name: 'event', controller: EventController::class);
Route::resource(name: 'cars', controller: CarsController::class);
Route::resource(name:'create', controller: CreateController::class);
