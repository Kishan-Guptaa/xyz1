<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PlanController;
use App\Http\Controllers\CalculatorController;
use App\Http\Controllers\PolicyController;
Route::get('/', function () {
    return view('welcome');
});

Route::get('/policy-assistant', function () {
    return view('policy_assistant');
})->name('policy-assistant');

Route::get('/vr-claim', function () {
    return view('vr_claim');
})->name('vr-claim');

Route::get('/vr-house', function () {
    return view('vr_house');
})->name('vr-house');

Route::get('/vr-office', function () {
    return view('vr_office');
})->name('vr-office');

require __DIR__.'/auth.php';
