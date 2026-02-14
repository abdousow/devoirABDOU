<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\CategoryController;
use Illuminate\Support\Facades\Route;

// Blog public
Route::get('/', [BlogController::class, 'index'])->name('blog.index');
Route::get('/article/{slug}', [BlogController::class, 'show'])->name('blog.show');
Route::get('/categorie/{category:slug}', [BlogController::class, 'category'])->name('blog.category');

// Gestion des catégories
Route::resource('categories', CategoryController::class)->except(['show']);

// Gestion des articles (sans show, l'affichage public est dans BlogController)
Route::resource('articles', ArticleController::class)->except(['show']);
