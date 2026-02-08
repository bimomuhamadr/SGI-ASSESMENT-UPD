<?php

use Illuminate\Support\Facades\Route;


use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\MahasiswaController;

Route::get('/', [DashboardController::class,'index'])->name('home')->middleware('auth');
Route::get('home', [DashboardController::class,'index'])->name('home')->middleware('auth');

Route::get('login', [LoginController::class,'login'])->name('login');
Route::post('actionlogin', [LoginController::class, 'actionlogin'])->name('actionlogin');
Route::get('actionlogout', [LoginController::class,'actionlogout'])->name('actionlogout');

Route::get('signup', [LoginController::class,'signup'])->name('signup');
Route::post('/', [LoginController::class, 'store'])->name('signup.store'); 

Route::prefix("user")->group( function () {
    Route::get('/', [UserController::class,'index'])->name('user')->middleware('auth');
    Route::get('create', [UserController::class,'create'])->name('user.create');
    Route::post('/', [UserController::class, 'store'])->name('user.store');    
    Route::get('{id}/edit', [UserController::class,'edit'])->name('user.edit');
    Route::get('{id}/delete', [UserController::class, 'destroy'])->name('user.destroy');
});

Route::prefix("mahasiswa")->group( function () {
    Route::get('/', [MahasiswaController::class,'index'])->name('mahasiswa')->middleware('auth');
    Route::get('create', [MahasiswaController::class,'create'])->name('mahasiswa.create');
    Route::post('/', [MahasiswaController::class, 'store'])->name('mahasiswa.store');    
    Route::get('{id}/edit', [MahasiswaController::class,'edit'])->name('mahasiswa.edit');
    Route::get('{id}/delete', [MahasiswaController::class, 'destroy'])->name('mahasiswa.destroy');
});