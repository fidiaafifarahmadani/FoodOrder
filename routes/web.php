<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\OrderDetailController;
use App\Http\Controllers\PaymentController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('categories', CategoryController::class)->except('show');
Route::resource('menus', MenuController::class)->except('show');
Route::resource('customers', CustomerController::class)->except('show');
Route::resource('orders', OrderController::class)->except('show');

Route::resource('order-details', OrderDetailController::class)
    ->only(['index', 'create', 'store', 'destroy']);

Route::resource('payments', PaymentController::class)->except('show');