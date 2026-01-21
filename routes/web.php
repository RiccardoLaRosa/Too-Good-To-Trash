<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\RevisorController;
use App\Http\Controllers\AssistanceController;

Route::get('/', [ArticleController::class, 'welcome'])->name('welcome');
Route::get('/category/{category}', [ArticleController::class, 'byCategory'])->name('byCategory');

Route::get('/articles/create', [ArticleController::class, 'create'])->name('articles.create')->middleware('auth');
Route::resource('articles', ArticleController::class)->except('create');


// Rotta dashoboard utente
Route::get('/user/dashboard', [PublicController::class, 'dashboard'])->name('user.dashboard')->middleware('auth');

//Rotta Revisore
Route::get('/revisor/index', [RevisorController::class, 'index'])->name('revisor.index')->middleware(['isRevisor']);
Route::get('/revisor/show/{article}', [RevisorController::class, 'show'])->name('revisor.show')->middleware(['isRevisor']);

//Rotta accettazione articoli
Route::patch('/accept/{article}', [RevisorController::class,'accept'])->name('accept')->middleware(['isRevisor']);
Route::patch('/reject/{article}', [RevisorController::class,'reject'])->name('reject')->middleware(['isRevisor']);
Route::patch('/restore/{article}', [RevisorController::class,'restore'])->name('restore')->middleware(['isRevisor']);


Route::get('/contact/revisor', [RevisorController::class,'becomeRevisor'])->name('contact.revisor')->middleware('auth');


//Rotta per la ricerca full text degli articoli
Route::get('/search/article', [ArticleController::class,'searchArticles'])->name('article.searched');

//Rotta per assistenza
Route::get('/contacts', [AssistanceController::class,'contacts'])->name('assistance');
Route::post('/contacts/send', [AssistanceController::class, 'sendMail'])->name('contacts.send');

//Rotta per Comando automatizzato is_revisor
Route::get('/make/revisor/{user}', [RevisorController::class,'makeRevisor'])->name('make.revisor');

//Rotta per cambio della lingua
Route::post('/lingua/{lang}', [PublicController::class, 'setLanguage'])->name('setLocale');