<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// user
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

// admin dashboard
Route::get('/login', function () {
    return Inertia::render('Dashboard/Login');
});

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard/Main');
});

Route::get('/dashboard/mailbox', function () {
    return Inertia::render('Dashboard/Mailbox');
});

Route::get('/dashboard/laporanaktif', function () {
    return Inertia::render('Dashboard/LaporanAktif');
});

Route::get('/dashboard/riwayatrekap', function () {
    return Inertia::render('Dashboard/RiwayatRekap');
});

Route::get('/dashboard/divisi', function () {
    return Inertia::render('Dashboard/Divisi');
});