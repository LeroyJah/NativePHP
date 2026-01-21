<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ScanController;
use App\Livewire\ActivateScannerButton;
// use Livewire\livewire;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/scannerView', function () {
    return view('scanner');
});

// Route::get('/scannerView', ActivateScannerButton::class);

// Route::get('/scannerButton2', ActivateScannerButton::class,'scan');
