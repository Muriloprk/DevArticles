<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArticlesController;
use App\Http\Controllers\DevsController;

Route::get('/', [ArticlesController::class, 'index']);
 
Route::get('devs/create',[DevsController::class, 'create'])->middleware('auth');
Route::post('/devs', [DevsController::class, 'store'])->middleware('auth');
Route::get('devs/dashboard-devs',[DevsController::class, 'dashboard'])->middleware('auth');
Route::delete('/devs/{id}', [DevsController::class, 'destroy'])->middleware('auth');
Route::get('devs/edit/{id}', [DevsController::class, 'edit'])->middleware('auth');
Route::put('devs/update/{id}',[DevsController::class, 'update'])->middleware('auth');

Route::get('articles/create',[ArticlesController::class, 'create'])->middleware('auth');
Route::post('/articles',[ArticlesController::class, 'store'])->middleware('auth');
Route::get('articles/dashboard-articles', [ArticlesController::class, 'dashboard'])->middleware('auth');
Route::get('articles/{slug}',[ArticlesController::class, 'show']);
Route::delete('/articles/{id}', [ArticlesController::class, 'destroy'])->middleware('auth');
Route::get('articles/edit/{id}', [ArticlesController::class, 'edit'])->middleware('auth');
Route::put('articles/update/{id}',[ArticlesController::class, 'update'])->middleware('auth');


