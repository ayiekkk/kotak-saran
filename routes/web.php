<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('User/Welcome');
});

Route::get('/tutorial', function () {
    return Inertia::render('User/Tutorial');
});

Route::get('/form', function () {
    return Inertia::render('User/Form');
});

Route::get('/sent', function () {
    return Inertia::render('User/Sent');
});