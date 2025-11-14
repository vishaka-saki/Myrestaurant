<?php

use App\Http\Controllers\NameController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/home', [NameController::class, 'loadRestaurantData'])->name('restaurants');
Route::get('/menu/{id}', [NameController::class, 'menu'])->name('menu');