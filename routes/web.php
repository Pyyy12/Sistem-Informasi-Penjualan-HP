<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SaleController;

Auth::routes();

Route::get('/', function () {
    return redirect('/products');
});

Route::middleware('auth')->group(function () {

    Route::resource('products', ProductController::class);

    Route::resource('sales', SaleController::class);

});