<?php

use App\Http\Controllers\RestaurantController;
use Illuminate\Support\Facades\Route;

// API Routes
Route::get('/call-api', [RestaurantController::class , 'callApi']);
Route::get('/insert-menu-item', [RestaurantController::class , 'insertMenuItems']);
Route::get('/filter-item', [RestaurantController::class , 'filterMenuItems']);

// Basic Webpage Routes
Route::get('/home' , []);
