<?php

use App\Http\Controllers\BuilderController;
use Illuminate\Support\Facades\Route;

Route::controller(BuilderController::class)->group(function () {
    Route::get('/', 'index')->name('builder');
});
