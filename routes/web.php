<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('pages.home');
});

Route::get('/about', function () {
    return view('pages.about');
});

Route::get('/roster', function () {
    return view('pages.roster');
});

Route::get('/events', function () {
    return view('pages.event');
});

Route::get('/achievements', function () {
    return view('pages.achievement');
});

Route::get('/contact', function () {
    return view('pages.contact');
});

Route::get('/gallery', function () {
    return view('pages.gallery');
});
