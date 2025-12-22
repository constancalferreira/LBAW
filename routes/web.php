<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ImageController;

use App\Http\Controllers\CardController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\AuctionController;
use App\Http\Controllers\ReviewController;

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LogoutController;

use App\Http\Controllers\Auth\OAuthController;

use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\CategoryController;

use App\Http\Controllers\MailController;
use App\Http\Controllers\ContactController;
use Illuminate\Http\Request;

use App\Models\User;

use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Hash;

// Home
Route::get('/', [AuctionController::class, 'index'])->name('home');

Route::get('/pages/about', function (): \Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View {
    return view('/pages/about');
})->name('about');

Route::get('/pages/contacts', function (): \Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View {
    return view('/pages/contacts');
})->name('contacts');

Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'submit'])->name('contact.submit');

Route::get('/features', function (): \Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View {
    return view('pages.features');
})->name('features');


Route::middleware('auth')->controller(AuctionController::class)->group(function (): void {
    Route::get('/auction', 'index')->name('auction.index');
});


// Authentication
Route::controller(LoginController::class)->group(function (): void {
    Route::get('/login', 'showLoginForm')->name('login');
    Route::post('/login', 'authenticate');
});

Route::controller(LogoutController::class)->group(function (): void {
    Route::get('/logout', 'logout')->name('logout');
});

Route::controller(RegisterController::class)->group(function (): void {
    Route::get('/register', 'showRegistrationForm')->name('register');
    Route::post('/register', 'register');
});

// Show user profile + their auctions
Route::get('/users/{user}', [App\Http\Controllers\UserController::class, 'show'])->name('users.show');


// Auctions (public view + authenticated actions)
Route::controller(AuctionController::class)->group(function (): void {
    Route::get('/auctions/create', 'create')->name('auctions.create')->middleware('auth'); 
    Route::get('/auctions/search', 'search')->name('auctions.search');
    Route::get('/auctions', 'index')->name('auctions.index');
    Route::get('/auctions/{auction}', 'show')->name('auctions.show');
});

Route::middleware('auth')->controller(AuctionController::class)->group(function (): void {
    Route::post('/auctions', 'store')->name('auctions.store');
    Route::pattern('auction', '[0-9]+');
    Route::get('/auctions/{auction}/edit', 'edit')->name('auctions.edit');
    Route::patch('/auctions/{auction}', 'update')->name('auctions.update');
    Route::post('/auctions/{auction}/bid', 'placeBid')->name('auctions.bid');
    Route::patch('/auctions/{auction}/change', 'change')->name('auctions.change');
    Route::delete('/auctions/{auction}', 'destroy')->name('auctions.destroy');
    Route::post('/auctions/{auction}/follow', 'follow')->name('auctions.follow');
    Route::delete('/auctions/{auction}/unfollow', 'unfollow')->name('auctions.unfollow');
    Route::post('auctions/{auction}/autobid', 'autoBid')->name('auctions.autoBid');
});

Route::middleware('auth')->post('/auctions/{auction}/report', [ReportController::class, 'store'])->name('reports.store');

Route::get('/auctions/{auction}', [AuctionController::class, 'show'])
    ->where('auction', '[0-9]+')
    ->name('auctions.show');
    

Route::middleware('auth')->group(function (): void {
    Route::post('/reviews/{auction}/create', [ReviewController::class, 'store'])->name('reviews.store');
    Route::patch('/reviews/{review}/edit', [ReviewController::class, 'update'])->name('reviews.update');
    Route::delete('/reviews/{review}/delete', [ReviewController::class, 'destroy'])->name('reviews.destroy');
});

Route::middleware(['auth'])->group(function (): void {
    Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::get('/users/{user}/bids', [UserController::class, 'showBiddingHistory'])->name('users.bids');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    Route::get('/users/{user}/password', [UserController::class, 'editPassword'])->name('users.password.edit');
    Route::put('/users/{user}/password', [UserController::class, 'updatePassword'])->name('users.password.update');
    Route::get('/users/{user}/credit', [UserController::class, 'showCreditPage'])->name('users.credit.show');
    Route::post('/users/{user}/credit', [UserController::class, 'addCredit'])->name('users.credit.add');
});


Route::get('login/google', [OAuthController::class, 'redirectToGoogle'])->name('login.google');
Route::get('login/google/callback', [OAuthController::class, 'handleGoogleCallback']);




// Notifications page for user
Route::get('/users/{user}/notifications', [App\Http\Controllers\UserController::class, 'notifications'])->name('users.notifications');
Route::post('/notifications/{notification}/mark-read', [App\Http\Controllers\UserController::class, 'markNotificationRead'])->name('notifications.markRead');
Route::get('/notifications/past', [UserController::class, 'pastNotifications'])->name('notifications.past');
Route::post('/notifications/{notification}/mark-unread', [UserController::class, 'markNotificationUnread'])->name('notifications.markUnread');


// Admin routes
Route::middleware('auth:admin')->prefix('admin')->group(function (): void {
    Route::get('panel', [AdminController::class, 'showPanel'])->name('admin.panel');
    Route::get('users/create', [AdminController::class, 'createUserForm'])->name('admin.users.create');
    Route::post('users', [AdminController::class, 'storeNewUser'])->name('admin.users.store');
    Route::get('users/{user}/edit', [UserController::class, 'edit'])->name('admin.users.edit');
    Route::put('users/{user}', [UserController::class, 'update'])->name('admin.users.update');
    Route::patch('users/{user}/block', [AdminController::class, 'block'])->name('admin.users.block');
    Route::patch('users/{user}/unblock', [AdminController::class, 'unblock'])->name('admin.users.unblock');
    Route::delete('users/{user}/delete', [AdminController::class, 'delete'])->name('admin.users.delete');
    
    Route::get('dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    Route::get('auctions', [AuctionController::class, 'adminIndex'])->name('admin.auctions.index');
    Route::get('auctions/{auction}/edit', [AuctionController::class, 'edit'])->name('admin.auctions.edit');
    Route::patch('auctions/{auction}', [AuctionController::class, 'update'])->name('admin.auctions.update');
    Route::patch('auctions/{auction}/change', [AuctionController::class, 'change'])->name('admin.auctions.change');
    Route::delete('auctions/{auction}', [AuctionController::class, 'destroy'])->name('admin.auctions.destroy');
    
    Route::get('reports', [ReportController::class, 'index'])->name('admin.reports.index');
    Route::get('reports/{report}', [ReportController::class, 'show'])->name('admin.reports.show');
    Route::patch('reports/{report}/status', [ReportController::class, 'updateStatus'])->name('admin.reports.updateStatus');
    Route::delete('reports/{report}', [ReportController::class, 'destroy'])->name('admin.reports.destroy');
    
    Route::get('categories', [CategoryController::class, 'index'])->name('admin.categories.index');
    Route::get('categories/create', [CategoryController::class, 'create'])->name('admin.categories.create');
    Route::post('categories', [CategoryController::class, 'store'])->name('admin.categories.store');
    Route::get('categories/{category}/edit', [CategoryController::class, 'edit'])->name('admin.categories.edit');
    Route::put('categories/{category}', [CategoryController::class, 'update'])->name('admin.categories.update');
    Route::delete('categories/{category}', [CategoryController::class, 'destroy'])->name('admin.categories.destroy');
    
    Route::get('manage-admins', [AdminController::class, 'manageAdmins'])->name('admin.manage');
    Route::get('admins/create', [AdminController::class, 'createAdmin'])->name('admin.create');
    Route::post('admins', [AdminController::class, 'storeAdmin'])->name('admin.store');
    Route::get('admins/{admin}/edit', [AdminController::class, 'editAdmin'])->name('admin.edit');
    Route::put('admins/{admin}', [AdminController::class, 'updateAdmin'])->name('admin.update');
    Route::delete('admins/{admin}', [AdminController::class, 'deleteAdmin'])->name('admin.delete');
    
    Route::get('{admin}', [AdminController::class, 'show'])->whereNumber('admin')->name('admin.show');
});


Route::get('/forgot-password', function (): \Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View {
    return view('pages.recover.recover'); 
})->middleware('guest')->name('password.request');

Route::post('/send', [MailController::class, 'send'])->name('mail.send');
Route::post('/forgot-password', function (Request $request) {
    $request->validate(['email' => 'required|email']);

    $status = Password::sendResetLink($request->only('email'));

    return $status === Password::ResetLinkSent
        ? back()->with(['status' => __($status)])
        : back()->withErrors(['email' => __($status)]);
})->middleware('guest')->name('password.email');

Route::get('/reset-password/{token}', function (string $token): \Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View {
    return view('pages.recover.reset', ['token' => $token]);
})->middleware('guest')->name('password.reset');

Route::post('/reset-password', function (Request $request) {
    $request->validate([
        'token' => 'required',
        'email' => 'required|email',
        'password' => 'required|min:8|confirmed',
    ]);

    /** @var string $status */
    $status = Password::reset(
        $request->only('email', 'password', 'password_confirmation', 'token'),
        function (User $user, string $password): void {
            $user->forceFill([
                'password' => Hash::make($password)
            ]);
            $user->save();
        }
    );

    return $status === Password::PasswordReset
        ? redirect()->route('login')->with('status', __($status))
        : back()->withErrors(['email' => [__($status)]]);
})->middleware('guest')->name('password.update');
