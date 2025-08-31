<?php

use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
  return view('welcome');
});
Route::get('/herencia', function () {
  return view('welcomeHerencia');
});


Route::resource('posts', PostController::class);
