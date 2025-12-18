<?php

use App\Enum\RoleEnum;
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


    // Role Anggota
    Route::middleware(['role:' . RoleEnum::ANGGOTA->value])->group(function () {
        // Endpoint role anggota taruh sini 
    });

    // Role Pengurus
    Route::middleware(['role:' . RoleEnum::PENGURUS->value])->group(function () {
        // Endpoint role pengurus taruh sini 
    });

    // Role Pembina
    Route::middleware(['role:' . RoleEnum::PEMBINA->value])->group(function () {
        // Endpoint role pembina taruh sini 
    });

