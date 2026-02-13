<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Route::get('/scannerView', function () {
//     return view('scanner');
// });

Route::get('/scannerView', function () {
    return view('scanner');
});

// Route::get('/pdf', function () {
//     return view('pdf');
// });
