<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WebController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\StudentController;


Route::get('/', [WebController::class, 'home'])->name('web.home');
Route::get('/about', [WebController::class, 'about'])->name('web.about');
Route::get('/services', [WebController::class, 'services'])->name('web.services');
Route::get('/contact', [WebController::class, 'contact'])->name('web.contact');

// Authentication Routes
Route::get('/login', [AuthController::class, 'login'])->name('auth.login');
Route::get('/signup', [AuthController::class, 'signup'])->name('auth.signup');

Route::get('/students/create', [StudentController::class, 'create'])->name('student.create');
Route::post('/students', [StudentController::class, 'store'])->name('student.store');