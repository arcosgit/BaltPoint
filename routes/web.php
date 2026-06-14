<?php

use Illuminate\Support\Facades\Route;

Route::get('/', [App\Http\Controllers\ProductController::class, 'index'])->name('index');
Route::post('/', [App\Http\Controllers\ProductController::class, 'store'])->name('product.store');
