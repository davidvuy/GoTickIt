<?php

use Illuminate\Support\Facades\Route;

// Startscherm van de app (tab "Vandaag").
Route::view('/', 'home')->name('home');

// De andere tabs uit de onderbalk. De echte schermen bouwen we later,
// voorlopig tonen ze gewoon een "komt later"-pagina.
// Hou de namen (voorraad, scan, ...) zo: de layout linkt ernaar via route('...'),
// dus als je later een controller koppelt, moet je verder niets aanpassen.
Route::view('/voorraad', 'coming-soon', ['title' => 'Voorraad'])->name('voorraad');
Route::view('/scan', 'coming-soon', ['title' => 'Scan'])->name('scan');
Route::view('/koken', 'coming-soon', ['title' => 'Koken'])->name('koken');

// Het profielrondje rechtsboven brengt je hier.
Route::view('/instellingen', 'coming-soon', ['title' => 'Instellingen'])->name('instellingen');
