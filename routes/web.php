<?php

use App\Http\Controllers\LaravelPracticeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LaravelPracticeController::class, 'index']);
