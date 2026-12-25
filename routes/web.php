<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');
Route::view('/scan', 'page', ['title' => 'Producten toevoegen'])->name('scan');
Route::view('/voorraad', 'voorraad')->name('voorraad');
Route::view('/instellingen', 'page', ['title' => 'Instellingen'])->name('instellingen');
