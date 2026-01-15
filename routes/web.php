<?php

use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('pages.home');
});

Route::get('/projets', function() {
    return view('pages.projets');
});

Route::get('/apropos', function () {
    return view('pages.apropos');
});

Route::get('/services', function () {
    return view('pages.services');
});
Route::get('/equipe', function () {
    return view('pages.equipe');
});

Route::get('/contact', function () {
    return view('pages.contact');
});
Route::get('/capacite', function () {
    return view('pages.capacite');
});



