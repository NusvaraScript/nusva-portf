<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AboutController;

Route::view('/', 'pages.home.index')->name('home');

Route::get('/about', AboutController::class)->name('about');

Route::view('/projects', 'pages.projects.index')->name('projects');
Route::view('/blog', 'pages.blog.index')->name('blog');
Route::view('/guestbook', 'pages.guestbook.index')->name('guestbook');
Route::view('/contact', 'pages.contact.index')->name('contact');