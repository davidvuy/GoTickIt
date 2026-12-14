<?php

use Illuminate\Support\Facades\Route;

// Startscherm van de app (tab "Vandaag").
Route::view('/', 'home')->name('home');
