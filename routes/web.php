<?php

use App\Http\Controllers\GameController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [GameController::class, 'showGame'])->name('home');
Route::post('/hra/nova', [GameController::class, 'startGame'])->name('game.start')->block();
Route::post('/hra/tip', [GameController::class, 'submitGuess'])->name('game.guess')->block();
Route::get('/katalog', [PageController::class, 'showCatalog'])->name('catalog');
Route::get('/postava/{id}', [PageController::class, 'showChampion'])->whereNumber('id')->name('champion.show');
