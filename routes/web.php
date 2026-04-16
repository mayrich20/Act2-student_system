<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/', [StudentController::class, 'index']);
Route::post('/add', [StudentController::class, 'store']);
Route::get('/view/{id}', [StudentController::class, 'show']);
Route::get('/edit/{id}', [StudentController::class, 'edit']);
Route::post('/update/{id}', [StudentController::class, 'update']);
Route::get('/delete/{id}', [StudentController::class, 'destroy']);
