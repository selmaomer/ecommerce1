<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;

Route::get('/',  [HomeController::class,'index']);
  
Route::get('/products', [ProductController::class,'index']) ;
Route::get('/products/{id}', [ProductController::class,'show']) ;
   
Route::get('/contact', [HomeController::class,'contact']) ;
Route::post('/send-message', [HomeController::class,'sendMessage']) ;