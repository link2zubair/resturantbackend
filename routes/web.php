<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\FranchiseController;
use APP\Http\Controllers\OwnersController;

Route::get('/', [App\Http\Controllers\WelcomeController::class, 'index'])->name('index');

Auth::routes();
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('owners', [App\Http\Controllers\OwnersController::class, 'index'])->name('owners');
Route::get('owners/create', [App\Http\Controllers\OwnersController::class, 'create'])->name('owners.create');
Route::post('owners/create', [App\Http\Controllers\OwnersController::class, 'store'])->name('owners.update');

Route::get('owners/{id}/edit', [App\Http\Controllers\OwnersController::class, 'edit'])->name('owners.edit');
Route::put('owners/{id}/edit', [App\Http\Controllers\OwnersController::class, 'updatenow'])->name('owners.updatenow');
Route::delete('owners/delete/{id}', [App\Http\Controllers\OwnersController::class, 'delete'])->name('owners.delete');

//store routes
Route::get('stores', [App\Http\Controllers\StoresController::class, 'index'])->name('stores');
Route::get('stores/create', [App\Http\Controllers\StoresController::class, 'create'])->name('stores.create');
Route::post('stores/create', [App\Http\Controllers\StoresController::class, 'store'])->name('stores.store');
Route::get('stores/{id}/edit', [App\Http\Controllers\StoresController::class, 'edit'])->name('stores.edit');
Route::put('stores/{id}/edit', [App\Http\Controllers\StoresController::class, 'updatenow'])->name('stores.updatenow');
Route::delete('stores/delete/{id}', [App\Http\Controllers\StoresController::class, 'delete'])->name('stores.delete');   

//transactions routes
Route::get('transactions', [App\Http\Controllers\TransactionsController::class, 'index'])->name('transactions');
Route::get('transactions/create', [App\Http\Controllers\TransactionsController::class, 'create'])->name('transactions.create');
Route::post('transactions/create', [App\Http\Controllers\TransactionsController::class, 'store'])->name('transactions.store');
Route::get('transactions/{id}/edit', [App\Http\Controllers\TransactionsController::class, 'edit'])->name('transactions.edit');
Route::put('transactions/{id}/edit', [App\Http\Controllers\TransactionsController::class, 'updatenow'])->name('transactions.updatenow');
Route::delete('transactions/delete/{id}', [App\Http\Controllers\TransactionsController::class, 'delete'])->name('transactions.delete');

// Google OAuth Routes
Route::get('google-signin', [GoogleController::class, 'redirectToGoogle'])->name('google.signin');
Route::get('auth/google/callback', [GoogleController::class, 'handleGoogleCallback']);

// Profile Routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');
    Route::post('/profile/avatar', [ProfileController::class, 'updateAvatar'])->name('profile.avatar.update');
    Route::delete('/profile/avatar', [ProfileController::class, 'removeAvatar'])->name('profile.avatar.remove');
});
