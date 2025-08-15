<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\CustomerController;

Route::get('/', fn() => redirect()->route('customers.index'));
Route::resource('customers', CustomerController::class);

