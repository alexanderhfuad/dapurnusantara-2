<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::post('/contact', [PageController::class, 'contact'])->name('contact.submit');
Route::get('/lang/{lang}', [PageController::class, 'setLanguage'])->name('set-language');
