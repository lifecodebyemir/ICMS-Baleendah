<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Route::prefix('admin')->group(function () {
//     Route::get('/dashboard', function () {
//         return view('admin.dashboard');
//     });
//     Route::get('/students', function () {
//         return view('admin.students');
//     });
//     Route::get('/kas', function () {
//         return view('admin.kas');
//     });
//     Route::get('/proker-mumdes', function () {
//         return view('admin.proker');
//     });
// });
