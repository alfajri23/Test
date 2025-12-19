<?php

use App\Livewire\Home;
use Illuminate\Support\Facades\Route;

Route::get('/home', Home::class);

Route::get('/', function () {
    return view('welcome');
});
