<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ArticleController;

// Page d'accueil
Route::get('/', function () {
    return view('home');
})->name('home');

// Authentification
Route::post('/login', [UserController::class, 'login'])->name('login');
Route::post('/logout', [UserController::class, 'logout'])->name('logout');

// Dashboard (utilisateur connecté)
Route::get('/dashboard', [UserController::class, 'dashboard'])->name('dashboard');

// Articles
Route::get('/articles/create', [ArticleController::class, 'create'])->name('articles.create');
Route::post('/articles', [ArticleController::class, 'store'])->name('articles.store');