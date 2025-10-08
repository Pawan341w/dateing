<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\GeneralSettingController;

Route::prefix('admin')->name('admin.')->group(function () {
    // Login

     Route::get('/settings', [GeneralSettingController::class, 'index'])->name('settings.index');
    Route::post('/settings/store', [GeneralSettingController::class, 'store'])->name('settings.store');
    Route::post('/settings/{setting}/update', [GeneralSettingController::class, 'update'])->name('settings.update');
    Route::get('profile',function()

    {
        return view('admin.users.show');
    });
    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login']);
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');

    // Protected routes
    Route::middleware('auth:admin')->group(function () {
        Route::get('dashboard', function() { return view('admin.dashboard'); })->name('dashboard');

        Route::prefix('users')->name('users.')->group(function() {
            Route::get('/', [UserController::class,'index'])->name('index');
              Route::post('/', [UserController::class, 'store'])->name('store');
            Route::post('/{user}/updatewallet', [UserController::class,'addWallet'])->name('wallet');
            Route::post('/{user}/status', [UserController::class,'toggleStatus'])->name('status');
            Route::get('/{user}', [UserController::class,'show'])->name('show');
            Route::get('/{user}/reels', [UserController::class,'reels'])->name('reels');
            Route::get('/{user}/reels/{reel}', [UserController::class,'viewReel'])->name('reels.view');
            Route::get('/{user}/posts', [UserController::class,'posts'])->name('posts');
            Route::get('/{user}/posts/{post}', [UserController::class,'viewPost'])->name('posts.view');
        });
    });

});
