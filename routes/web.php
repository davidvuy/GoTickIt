<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');
Route::view('/voorraad', 'voorraad')->name('voorraad');

Route::view('/scan', 'coming-soon', [
    'title' => 'Producten toevoegen',
    'message' => 'In deze versie kan je nog geen ticket scannen of een foto kiezen.',
])->name('scan');

Route::view('/instellingen', 'coming-soon', [
    'title' => 'Instellingen',
    'message' => 'Je kan je instellingen nog niet aanpassen.',
])->name('instellingen');
