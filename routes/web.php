<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\disfrazesController;


Route::resource('disfrazes', disfrazesController::class);


Route::get('/', function () {
    return redirect()->route('disfrazes.index');
});