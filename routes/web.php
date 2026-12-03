<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\RevisorController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicController::class, 'homepage'])->name('homepage');

Route::get('/article/create', [ArticleController::class, 'create'])->name('article.create');

Route::get('/article/index', [ArticleController::class, 'index'])->name('article.index');

Route::get('/article/show/{article}', [ArticleController::class, 'show'])->name('article.show');

// ROUTE CATEGORIE
Route::get('/category/{category}', [ArticleController::class, 'byCategory'])->name('byCategory');

// ROUTE INDEX REVISORI
Route::get('/revisor/index', [RevisorController::class, 'index'])->name('revisor.index');
