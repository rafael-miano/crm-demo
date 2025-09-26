<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ConsentController;
use App\Http\Controllers\AustralianAddressController;

Route::get('/consent/{token}', [ConsentController::class, 'agree'])->name('consent.agree');

// Australian Address API routes
Route::get('/api/au-addresses/search', [AustralianAddressController::class, 'search'])->name('au-addresses.search');
Route::get('/api/au-addresses/get', [AustralianAddressController::class, 'getById'])->name('au-addresses.get');

Route::get('/', function () {
    return view('welcome');
});
