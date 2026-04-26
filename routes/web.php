<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $informazioni = "Informazioni su Laravel";
    return view('home', compact("informazioni"));
})->name("home");

Route::get("/carrello", function(){
    return view("carrello");
})->name("carrello");

Route::get("/profilo", function(){
    return view("profilo");
})->name("profilo");