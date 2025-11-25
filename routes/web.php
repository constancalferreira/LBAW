<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ImageController;

use App\Http\Controllers\CardController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\AuctionController;

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LogoutController;

use App\Http\Controllers\Auth\OAuthController;

use App\Http\Controllers\UserController;

// Home
Route::get('/', [AuctionController::class, 'index'])->name('home');

// Cards (authentication required)
Route::middleware('auth')->controller(CardController::class)->group(function () {
    Route::get('/cards', 'index')->name('cards.index');
    Route::get('/cards/{card}', 'show')->name('cards.show');
});

Route::middleware('auth')->controller(AuctionController::class)->group(function () {
    Route::get('/auction', 'index')->name('auction.index');
});



// API (authentication required)
Route::middleware('auth')->controller(CardController::class)->group(function () {
    Route::post('/api/cards', 'store');              // create card
    Route::delete('/api/cards/{card}', 'destroy');   // delete card
});

Route::middleware('auth')->controller(ItemController::class)->group(function () {
    Route::post('/api/cards/{card}/items', 'store'); // add item to card
    Route::patch('/api/items/{item}', 'update');     // update item
    Route::delete('/api/items/{item}', 'destroy');   // delete item
});


// Authentication
Route::controller(LoginController::class)->group(function () {
    Route::get('/login', 'showLoginForm')->name('login');
    Route::post('/login', 'authenticate');
});

Route::controller(LogoutController::class)->group(function () {
    Route::get('/logout', 'logout')->name('logout');
});

Route::controller(RegisterController::class)->group(function () {
    Route::get('/register', 'showRegistrationForm')->name('register');
    Route::post('/register', 'register');
});



// Auctions (public view + authenticated actions)
Route::controller(AuctionController::class)->group(function () {
    Route::get('/auctions', 'index')->name('auctions.index'); // list auctions
    Route::get('/auctions/{auction}', 'show')->name('auctions.show'); // view auction
});



// Show user profile + their auctions
Route::get('/users/{user}', [App\Http\Controllers\UserController::class, 'show'])->name('users.show');


//Post method for bidding

Route::middleware('auth')->controller(AuctionController::class)->group(function () {
    Route::get('/auctions/{auction}/edit', 'edit')->name('auctions.edit'); //see edit form;
    Route::patch('/auctions/{auction}', 'update')->name('auctions.update'); //update the auction
    Route::post('/auctions/{auction}/bid', 'placeBid')->name('auctions.bid'); //make a bid
    Route::delete('/auctions/{auction}','destroy')->name('auctions.destroy');
});
Route::middleware(['auth'])->group(function () {
    Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
});


Route::get('login/google', [OAuthController::class, 'redirectToGoogle'])->name('login.google');
Route::get('login/google/callback', [OAuthController::class, 'handleGoogleCallback']);

