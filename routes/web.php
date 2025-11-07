<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GameController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/



Route::get('/', [GameController::class, 'index'])->name('home');
Route::get('/category/{slug}', [GameController::class, 'category']);
Route::post('/earn-coins', [GameController::class, 'earnCoins'])->name('earn.coins');
Route::post('/play-game/{id}', [GameController::class, 'playGame'])->name('play.game');

