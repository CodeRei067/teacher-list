<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GuruController;

Route::get('/', function () {
    return view('welcome');
});


Route::resource('/guru', GuruController::class);

Route::get('/guruDelete/{id}', [GuruController::class, 'guruDelete']) ->name ('guru.delete');

Route::get('/editData/{id}', [GuruController::class, 'editData']) ->name ('guru.edit');

Route::post('/updateData/{id}', [GuruController::class, 'updateData']) ->name ('guru.update');