<?php

use App\Http\Controllers\FormController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'pages.index')->name('home');
Route::view('/services', 'pages.service')->name('service');
Route::view('/a-propos', 'pages.about')->name('about');
Route::view('/gouvernance', 'pages.governance')->name('governance');
Route::view('/contact', 'pages.contact')->name('contact');
Route::post('/contact', [FormController::class, 'submit'])
    ->middleware('throttle:10,1')
    ->name('form.process');
