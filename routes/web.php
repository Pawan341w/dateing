<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Agora\AgoraController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
// Route::get('/agora/token', [AgoraController::class, 'getToken']);
Route::get('/', function () {
    return view('admin.layouts.app');
});
Route::get('dashboard', function () {
    return view('admin.pages.dashboard');
});

// Route::get('online-users', function () {
//     return view('users');
// });

// Route::get('login', function () {
//     return view('test.login');
// });

Route::get('users', function () {

    return view('test.users');
});

Route::get('call', function () {
    return view('test.call');
});


