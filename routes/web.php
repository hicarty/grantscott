<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ModelPortfolioController;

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

Route::get('/', [PageController::class, 'show'])->name('home');
Route::get('/{page}', [PageController::class, 'show'])->where('page', 'about|contact|projects|people|places-and-spaces|films');

// Model portfolio, migrated from havel-model.vercel.app
Route::prefix('model')->name('model.')->group(function () {
    Route::get('/', [ModelPortfolioController::class, 'home'])->name('home');
    Route::get('/clients', [ModelPortfolioController::class, 'clients'])->name('clients');
    Route::get('/clients/{client}', [ModelPortfolioController::class, 'client'])->name('client');
    Route::get('/about', [ModelPortfolioController::class, 'about'])->name('about');
    Route::get('/contact', [ModelPortfolioController::class, 'contact'])->name('contact');
    Route::get('/{category}', [ModelPortfolioController::class, 'category'])
        ->where('category', implode('|', array_map('preg_quote', array_keys(config('portfolio.categories')))))
        ->name('category');
});
