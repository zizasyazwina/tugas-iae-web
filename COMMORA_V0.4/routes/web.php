<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CommunityController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\HomeController;


// Routes untuk guest (belum login)
Route::middleware('guest')->group(function () {
    // Registrasi
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    // Login
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    // Google OAuth
    Route::get('/auth/google', [AuthController::class, 'redirectToGoogle'])->name('google.redirect');
    Route::get('/auth-google-callback', [AuthController::class, 'handleGoogleCallback'])->name('google.callback');
});

Route::middleware('auth')->group(function () {
    // Home
    Route::get('/', [HomeController::class, 'index'])->name('home');
    // tampilkan komunitas yang user ikuti
Route::get('/komunitas/saya', [App\Http\Controllers\CommunityController::class, 'myCommunities'])
    ->middleware('auth')
    ->name('communities.my');

    
    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Post Routes
    Route::get('/posts/create', [PostController::class, 'create'])->name('posts.create');
    Route::post('/posts', [PostController::class, 'store'])->name('posts.store');
    Route::get('/posts/{post}', [PostController::class, 'show'])->name('posts.show');
    Route::get('/posts/{post}/edit', [PostController::class, 'edit'])->name('posts.edit');
    Route::put('/posts/{post}', [PostController::class, 'update'])->name('posts.update');
    Route::delete('/posts/{post}', [PostController::class, 'destroy'])->name('posts.destroy');

    Route::post('/listings', [PostController::class, 'storeListing'])->name('listings.store');

    // Community Routes - PENTING: Urutan harus tepat!
    Route::get('/communities', [CommunityController::class, 'index'])->name('communities.index');
    Route::get('/communities/create', [CommunityController::class, 'create'])->name('communities.create');
    Route::post('/communities', [CommunityController::class, 'store'])->name('communities.store');
    Route::get('/list-community', [CommunityController::class, 'listCommunity'])->name('communities.joined');
    Route::get('/my-communities', [CommunityController::class, 'listCommunity'])->name('communities.joined'); // komunitas yang telah diikuti
    
    // Dynamic routes harus di bawah static routes
    Route::get('/communities/{community}', [CommunityController::class, 'show'])->name('communities.show');
    Route::get('/communities/{community}/edit', [CommunityController::class, 'edit'])->name('communities.edit');
    Route::put('/communities/{community}', [CommunityController::class, 'update'])->name('communities.update');
    Route::delete('/communities/{community}', [CommunityController::class, 'destroy'])->name('communities.destroy');
    
    // Join/Leave routes - HAPUS :slug biar otomatis pake slug dari model
    Route::post('/communities/{community}/join', [CommunityController::class, 'join'])->name('communities.join');
    Route::post('/communities/{community}/leave', [CommunityController::class, 'leave'])->name('communities.leave');

    // Cart
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    
    // Profile
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');
    Route::get('/profile/{username}', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Halaman samping
    Route::get('/messages', function () { 
        return view('messages.index'); 
    })->name('messages');
});