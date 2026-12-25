<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'pages.home.index')->name('home');
Route::view('/about', 'pages.about.index')->name('about');
Route::view('/projects', 'pages.projects.index')->name('projects');
Route::view('/blog', 'pages.blog.index')->name('blog');
Route::view('/guestbook', 'pages.guestbook.index')->name('guestbook');
Route::view('/contact', 'pages.contact.index')->name('contact');