<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\CustomerController;
use App\Http\Controllers\Api\SaleController;
use App\Http\Controllers\Api\UserController;

// Auth
Route::post('login', [UserController::class, 'login']);

// Categories
Route::apiResource('categories', CategoryController::class);

// Products
Route::apiResource('products', ProductController::class);

// Customers
Route::apiResource('customers', CustomerController::class);

// Sales
Route::apiResource('sales', SaleController::class)
    ->only(['index', 'store', 'show', 'destroy']);
