<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::view('/auth-test', 'auth-test');
Route::view('/catalog-test', 'catalog-test');
Route::view('/order-test', 'order-test');
