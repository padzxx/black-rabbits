<?php

use App\Http\Controllers\PublicSiteController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicSiteController::class, 'home'])->name('site.home');

Route::get('/black-rabbits/story', [PublicSiteController::class, 'story'])->name('site.story');

Route::get('/corporations', [PublicSiteController::class, 'corporations'])->name('site.corporations');
Route::get('/killboard', [PublicSiteController::class, 'killboard'])->name('site.killboard');
Route::get('/killboard/feed', [PublicSiteController::class, 'killboardFeed'])->name('site.killboard.feed');

Route::get('/propaganda', [PublicSiteController::class, 'propaganda'])->name('site.propaganda');
Route::get('/cells', [PublicSiteController::class, 'cells'])->name('site.cells');







