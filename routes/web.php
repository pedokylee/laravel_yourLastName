<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})-> name('welcome');

Route::get('/home', function () {
    return view('home');
})-> name('home');

Route::get('/load', function () {
    return view('load');
})-> name('load');

Route::get('/record', function () {
    return view('record');
})-> name('record');
