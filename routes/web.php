<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Api\CustomerController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\Api\ServiceController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
return 'Selamat Datang di ERP Starter';
});

Route::get('/dashboard', function () {
return view('dashboard');
});

Route::get('/products', [ProductController::class, 'index']);

Route::get('/dashboard', [DashboardController::class, 'index']);

Route::get('/customers', [CustomerController::class, 'index']);

Route::get('/transactions', [TransactionController::class, 'index']);

Route::get('/dashboard', [TransactionController::class, 'dashboard']);

Route::apiResource("services", ServiceController::class);
Route::patch("services/{service}/activate", [
    ServiceController::class,
    "activate",
]);

Route::patch("services/{service}/deactivate", [
    ServiceController::class,
    "deactivate",
]);