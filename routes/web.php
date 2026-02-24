<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AspirasiController;
use App\Http\Controllers\ResponseController;
use App\Http\Controllers\UserController;

Route::get('/login', [AuthController::class,
'showLoginForm'])->name('login');
Route::post('/postLogin', [AuthController::class,
'login'])->name('postLogin');

Route::post('/aspirasi/{aspirasi}/response',
[ResponseController::class, 'store'])->name('response.store');

 Route::middleware(['auth'])->group(function () {
    Route::post('logout', [AuthController::class,
    'logout'])->name('logout');
    Route::resource('aspirasi', AspirasiController::class);

    Route::middleware(['CekRole:admin'])->group(function (){
        Route::post('/aspirasi/{aspirasi}/update-status',
        [AspirasiController::class, 'updateStatus'])->name('aspirasi.updateStatus');
        Route::get('admin/users/create', [UserController::class, 'create'])->name('admin.users.create');
        Route::get('admin/users/index', [UserController::class, 'index'])->name('admin.users.index');
        Route::get('admin/users/edit/ {id}', [UserController::class, 'edit'])->name('admin.users.edit');
        Route::put('admin/users/ {id}', [UserController::class, 'update'])->name('admin.users.update');
        Route::delete('admin/users/ {id}', [UserController::class, 'destroy'])->name('admin.users.destroy');
        Route::post('admin/users', [UserController::class, 'store'])->name('admin.users.store');
    });

 });
  

