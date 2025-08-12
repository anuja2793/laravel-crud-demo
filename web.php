<?php

use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;


Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
    Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');
});

require __DIR__.'/auth.php';





use App\Http\Controllers\UserController;

Route::controller(UserController::class)->group(function () {
    // Home page
    Route::get('/', function () {
        return view('home'); // resources/views/home.blade.php
    })->name('Home');

    // Show all users
    Route::get('/users', 'showUsers')->name('showUsers');

    // View single user
    Route::get('/user/{id}', 'singleUser')->name('view.user');

    // Update user
    Route::post('/update/{id}', 'updateUser')->name('update.user');
    Route::get('/updatepage/{id}', 'updatePage')->name('update.page');

    // Delete user
    Route::get('/delet/{id}', 'deleteUser')->name('delet.user');

    // Add user form (GET)
    Route::view('/newuser', 'adduser')->name('addUserForm');

    // Store new user (POST)
    Route::post('/add', 'addUser')->name('addUser');
});
