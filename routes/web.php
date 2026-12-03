<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::view('/about', 'guests.about.index')->name('about.index');

Route::view('/check-plagiarism', 'guests.plagiarism.index')->name('check-plagiarism');
