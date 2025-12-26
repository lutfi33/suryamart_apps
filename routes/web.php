<?php

use App\Livewire\Counter;
use App\Livewire\Transaction;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome');
Route::get('/counter', Counter::class);
Route::get('/transaction', Transaction::class);
Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

require __DIR__.'/auth.php';
