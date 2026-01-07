<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\RevisorController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ArticleController::class, 'welcome'])->name('welcome');
Route::get('/category/{category}', [ArticleController::class, 'byCategory'])->name('byCategory');

Route::get('/articles/create', [ArticleController::class, 'create'])->name('articles.create')->middleware('auth');
Route::resource('articles', ArticleController::class)->except('create');
//Rotta Revisore

Route::get('/revisor/index', [RevisorController::class, 'index'])->name('revisor.index')->middleware('auth');