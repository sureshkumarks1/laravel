<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FrontEndController;
use App\Http\Controllers\LoginController;

Route::get('/', [FrontEndController::class,'index'])->name('home');
Route::get('/create', [FrontEndController::class,'create'])->name('user.create');
Route::post('/save', [FrontEndController::class,'save'])->name('user.save');
Route::post('/doLogin', [LoginController::class,'doLogin'])->name('user.dologin');
Route::get('/login', [LoginController::class,'login'])->name('user.login');
Route::get('/register', [FrontEndController::class,'register'])->name('user.register');
Route::post('/usersave', [LoginController::class,'save'])->name('register.save');
