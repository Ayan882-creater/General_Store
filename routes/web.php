<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthContoller;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/register', [AuthContoller::class, 'showregister']);
Route::post('/register', [AuthContoller::class, 'register']);

Route::get('/login' , [AuthContoller::class, 'viewlogin']);
Route::post('/login' , [AuthContoller::class, 'login']);