<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Counter;

//welcome
Route::get('/', function () {
    return view('welcome');
})->name('welcome');

//counter
Route::get('/counter', Counter::class);