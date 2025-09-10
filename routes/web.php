<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/secondpage', function(){
    return view('secondpage');
})->name('secondpage');


Route::get('/thirdpage', function(){
    return view('thirdpage');
})->name('thirdpage');

