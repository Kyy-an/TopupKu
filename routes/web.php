<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\GameController;

Route::prefix('{locale}-id')
    ->where(['locale' => 'id|en'])
    ->middleware('web')
    ->group(function () {
        Route::get('/', [HomeController::class, 'index'])
            ->name('page.home');
        Route::get('/category/{slug}', [GameController::class, 'category'])
            ->name('games.category');
        Route::get('/{slug}', [GameController::class, 'show'])
            ->name('games.show');
        Route::post('/{slug}/account', [GameController::class, 'submitAccount'])
            ->name('games.account.submit');
    });
