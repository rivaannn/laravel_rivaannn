<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HospitalController;
use App\Http\Controllers\PatientController;

Route::get('/', function () {
    return redirect()->route('login');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// Routes untuk Hospital CRUD
Route::resource('hospitals', HospitalController::class)->middleware('auth');

// Routes untuk Patient CRUD
Route::resource('patients', PatientController::class)->middleware('auth');
