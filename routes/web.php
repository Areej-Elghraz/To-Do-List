<?php

use App\Http\Controllers\Auth\ChangePasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\SignupController;
use App\Http\Controllers\Auth\UpdateProfileController;
use App\Http\Controllers\TodoController;
use Illuminate\Support\Facades\Route;

Route::middleware(['guest'])->group(function () {
    Route::view('/login', 'auth.login')->name('login');
    Route::post('login', LoginController::class)->name('auth.login.post');

    Route::view('/signup', 'auth.signup')->name('signup');
    Route::post('signup', SignupController::class)->name('auth.signup.post');
});

Route::middleware(['auth'])->group(function () {
    Route::controller(TodoController::class)->group(function () {
        Route::get('/', 'index')->name('todos.index');

        Route::post('store', 'store')->name('todos.store');
        Route::put('update/{todo}', 'update')->name('todos.update');
        Route::delete('destroy/{todo}', 'destroy')->name('todos.destroy');

        Route::get('/bin', 'indexTrashed')->name('todos.index-trashed');
        Route::put('restore/{id}', 'restore')->name('todos.restore');
        Route::delete('force-delete/{id}', 'forceDelete')->name('todos.force-delete');
        Route::delete('delete-all', 'deleteAll')->name('todos.delete-all');
    });

    Route::view('/update-profile', 'auth.update-profile')->name('update-profile');
    Route::put('update-profile', UpdateProfileController::class)->name('auth.update-profile');

    Route::view('/change-password', 'auth.change-password')->name('change-password');
    Route::put('change-password', ChangePasswordController::class)->name('auth.change-password');

    Route::post('logout', LogoutController::class)->name('auth.logout');
});

// Route::view('/404', 'errors.404');
// Route::view('/403', 'errors.403');
// Route::view('/general', 'errors.general');
// Route::get('/test-error', function () {
//     throw new Exception('Testing error handling!');
// });

Route::fallback(fn() => abort(404));
