<?php

use App\Http\Controllers\User\CareerController;
use App\Http\Controllers\User\DashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', [AuthController::class, 'login'])->name("login");
Route::post('/login', [AuthController::class, 'authenticate'])->name("authenticate");
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::group(['prefix' => 'user', 'middleware' => 'auth'], function (){
    Route::get('/careers', [CareerController::class, 'index'] )->name('user.careers.index');
    
    Route::get('/careers/create', [CareerController::class, 'create'] )->name('user.careers.create');
    Route::post('/careers', [CareerController::class, 'store'] )->name('user.careers.store');
    
    Route::get('/careers/{id}', [CareerController::class, 'detail'] )->name('user.careers.detail');
    Route::delete('/careers/{id}', [CareerController::class, 'destroy'])->name('user.careers.destroy');
    
    Route::get('/careers/{id}/edit', [CareerController::class, 'edit'] )->name('user.careers.edit');
    Route::post('/careers/{id}', [CareerController::class, 'update'] )->name('user.careers.update');
    


    Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('user.dashboard');
});