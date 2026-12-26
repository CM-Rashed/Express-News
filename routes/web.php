<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;
Route::view('/', 'web.home');
Route::view('/news/demo', 'web.posts.show');
Route::view('/admin/register','admin.auth.register');
// Route::post('/admin/register',[AuthController::class,'register'] );