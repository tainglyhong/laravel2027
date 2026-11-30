<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\PagesController;
use Illuminate\Support\Facades\Route;



Route::get('/', [PagesController::class, 'landing']);

Route::get('/about', [PagesController::class, 'about']);

Route::get('/contact-us', [PagesController::class, 'contact']);

Route::post('/contact-form', [ContactController::class, 'store']);

