<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\PagesController;
use App\Http\Controllers\StudentsController;
use Illuminate\Support\Facades\Route;



Route::get('/', [PagesController::class, 'landing']);

Route::get('/about', [PagesController::class, 'about']);

Route::get('/contact-us', [PagesController::class, 'contact']);

Route::post('/contact-form', [ContactController::class, 'store']);

// Students Route

Route::get('/students', [StudentsController::class, 'index']);

Route::get('/students/create', [StudentsController::class, 'create']);

Route::post('/students', [StudentsController::class, 'store']);

Route::get('/students/{student}', [StudentsController::class, 'show']);

Route::get('/students/{student}/edit', [StudentsController::class, 'edit']);

Route::put('/students/{student}', [StudentsController::class, 'update']);

Route::delete('/students/{student}', [StudentsController::class, 'destroy']);

Route::resource('students', StudentsController::class);