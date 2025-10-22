<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SmartfloodController;
use App\Http\Controllers\SensorController;

Route::get('/home', [SmartfloodController::class, 'home']);
Route::post('/tentang', [SmartfloodController::class, 'tentang']);

Route::get('/sensor', [SensorController::class, 'sensor']);
Route::post('/hasilsensor', [SensorController::class, 'hasilsensor']);

Route::get('/', function () {
    return view('welcome');
});
