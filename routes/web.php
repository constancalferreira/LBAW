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
use App\Http\Controllers\AdminController;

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

// Show user profile + their auctions
Route::get('/users/{user}', [App\Http\Controllers\UserController::class, 'show'])->name('users.show');


// Auctions (public view + authenticated actions)
Route::controller(AuctionController::class)->group(function () {
    Route::get('/auctions/create', 'create')->name('auctions.create')->middleware('auth'); 
    Route::get('/auctions', 'index')->name('auctions.index');
    Route::get('/auctions/{auction}', 'show')->name('auctions.show');
});

//Post method for bidding
Route::middleware('auth')->controller(AuctionController::class)->group(function () {
    Route::post('/auctions', 'store')->name('auctions.store');
    Route::pattern('auction', '[0-9]+');
    Route::get('/auctions/{auction}/edit', 'edit')->name('auctions.edit');
    Route::patch('/auctions/{auction}', 'update')->name('auctions.update');
    Route::post('/auctions/{auction}/bid', 'placeBid')->name('auctions.bid');
    Route::patch('/auctions/{auction}/change', 'change')->name('auctions.change');
});

Route::get('/auctions/{auction}', [AuctionController::class, 'show'])
    ->where('auction', '[0-9]+')
    ->name('auctions.show');
    

Route::middleware(['auth'])->group(function () {
    Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
});


Route::get('login/google', [OAuthController::class, 'redirectToGoogle'])->name('login.google');
Route::get('login/google/callback', [OAuthController::class, 'handleGoogleCallback']);

Route::middleware('auth:admin')->group(function () {
    Route::get('/admin/panel', [AdminController::class, 'showPanel'])->name('admin.panel');
    Route::get('/admin/users/create', [AdminController::class, 'createUserForm'])->name('admin.users.create');
    Route::post('/admin/users', [AdminController::class, 'storeNewUser'])->name('admin.users.store');
    Route::patch('/admin/users/{user}/block', [AdminController::class, 'block'])->name('admin.users.block');
    Route::patch('/admin/users/{user}/unblock', [AdminController::class, 'unblock'])->name('admin.users.unblock');
    Route::delete('/admin/users/{user}/delete', [AdminController::class, 'delete'])->name('admin.users.delete');
    Route::get('/admin/{admin}', [AdminController::class, 'show'])->name('admin.show');
});