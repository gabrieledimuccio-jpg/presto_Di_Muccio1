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
Route::get('/revisor/index', [RevisorController::class, 'index'])->middleware('isRevisor')->name('revisor.index');

// ROUTE RICHIESTA PER DIVENTARE REVISORI
Route::get('/revisor/request', [RevisorController::class, 'becomeRevisor'])->middleware('auth')->name('become.revisor');
Route::get('/make/revisor/{user}', [RevisorController::class, 'makeRevisor'])->name('make.revisor');

// ROUTE ACCETTAZIONE ANNUNCIO
Route::patch('/accept/{article}', [RevisorController::class, 'accept'])->name('accept');

// ROUTE NEGAZIONE ANNUNCIO
Route::patch('/reject/{article}', [RevisorController::class, 'reject'])->name('reject');

// ROUTE RICWRCA ANNUNCIO
Route::get('/search/article', [PublicController::class, 'searchArticles'])->name('article.search');

// ROUTE CAMBIO LINGUA
Route::post('/lingua/{lang}', [PublicController::class, 'setLanguage'])->name('setLocale');

