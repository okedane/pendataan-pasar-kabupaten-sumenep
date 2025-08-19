<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PasarController;
use Illuminate\Support\Facades\Route;




Route::middleware(['guest'])->group(function () {
    Route::get('/', [AuthController::class, 'login'])->name('login');
    Route::post('login-proses', [AuthController::class, 'login_proses'])->name('login-proses');
});

Route::middleware(['auth'])->group(function () {

    Route::get('logout', [AuthController::class, 'logout'])->name('logout');


    Route::get('/home', function () {
        return redirect()->route('dashboard');
    });



    Route::get('/dashboard', function () {
        return view('welcome');
    })->name('dashboard');


    Route::get('logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('pasar', [PasarController::class, 'index'])->name('pasar.index');
    Route::post('pasarStore', [PasarController::class, 'post'])->name('pasar.post');
    Route::put('pasar/{id}', [PasarController::class, 'put'])->name('pasar.put');
    Route::delete('delete/{id}', [PasarController::class, 'delete'])->name('pasar.delete');
});
