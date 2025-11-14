<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TodoController;
use App\Http\Controllers\TodolistController;


Route::get('/', function () {
    return view('welcome');
});

Route::post('/logout',[AuthController::class, 'Logout'])->name('logout');


Route::middleware('guest')->controller(AuthController::class)->group(function () { 
    Route::get('/login',[AuthController::class, 'showLogin'])->name('show.login');
    Route::post('/login',[AuthController::class, 'login'])->name('login');
    Route::get('/register',[AuthController::class, 'showRegister'])->name('show.register');
    Route::post('/register',[AuthController::class, 'register'])->name('register');
});

Route::middleware('auth')->controller(TodolistController::class)->group(function () { 
    Route::get('/todolists',  'index')->name('todolist.index');
    Route::get('/todolists/create', 'create')->name('todolist.create');
    Route::post('/todolists/store', 'store')->name('todolist.store');
    Route::get('/todolists/{todolist}/edit','edit')->name('todolist.edit');
    Route::put('/todolists/{todolist}/update','update')->name('todolist.update');
    Route::delete('/todolists/{todolist}/destroy','destroy')->name('todolist.destroy');
});