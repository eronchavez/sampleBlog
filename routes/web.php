<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;


Route::get('/', function () {
    return view('welcome');
});


Route::get('/post',[PostController::class , 'index']);



Route::get('/post/{id}', [PostController::class, 'show']);

Route::get('/post/latest', [PostController::class, 'latestID']);
