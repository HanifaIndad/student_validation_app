<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentInfoController;

Route::get('/', function () {
    return redirect()->route('studentinfos.index');
});

Route::resource('studentinfos', StudentInfoController::class);