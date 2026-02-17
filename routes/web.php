<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::view('/', 'home');
Route::view('/tasklist', 'tasklist');
Route::view('/pets', 'pets');
Route::view('/calendar', 'calendar');
