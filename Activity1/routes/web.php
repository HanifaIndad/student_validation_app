<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CrudsController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/insert', function () {
    return view('create');
});

Route::post('/user/store', [CrudsController::class, 'store'])->name('users.store');

Route::get('/show', [CrudsController::class,'index'])->name('users.index');

Route::get('/edit/{id}', [CrudsController::class,'edit'])->name('users.edit'); 

Route::patch('/update/{id}', [CrudsController::class,'update'])->name('users.update');

Route::delete('/users/delete/{id}', [CrudsController::class, 'destroy'])->name('user.destroy');


