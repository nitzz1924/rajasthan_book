<?php

use App\Livewire\Admin\Home as AdminHome;
use App\Livewire\Home;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });
Route::get('/', [Home::class, 'home'])->name('home');
Route::get('/register', [Home::class, 'userRegistration'])->name('register');
Route::post('/register', [Home::class, 'register'])->name('web.register.post');
Route::post('/verify-otp', [Home::class, 'verifyOtp'])->name('verify.otp');
Route::post('/login', [Home::class, 'login'])->name('login');
Route::get('/logout', [Home::class, 'logout'])->name('logout');
Route::get('/get/number/{usernumber}', [Home::class, 'getnumber'])->name('getnumberdb');

// admin auth
Route::get('/admin/register', function () {
    if (Auth::guard('web')->check()) {
        return redirect('/admin/');
    }
    return view('auth.register');
})->name('admin.register');

Route::post('/admin/register', [AdminHome::class, 'adminRegister'])->name('admin.register.post');

Route::get('/admin/login', function () {
    if (Auth::guard('web')->check()) {
        return redirect('/admin/');
    }
    return view('auth.login');
})->name('admin.login');

Route::post('/admin/login', [AdminHome::class, 'adminLogin'])->name('admin.login.post');
Route::post('/admin/logout', [AdminHome::class, 'logout'])->name('admin.logout');
Route::get('admin/', [AdminHome::class, 'adminDashboard'])->name('dashboard');
Route::get('admin/users', [AdminHome::class, 'users'])->name('admin.users');
Route::get('admin/users/status/{status}/{id}', [AdminHome::class, 'changeUserStatus'])->name('admin.users.status');
Route::get('admin/addgames', [AdminHome::class, 'addGames'])->name('admin.addgames');
Route::post('admin/addgames', [AdminHome::class, 'storeGame'])->name('admin.addgames.post');
Route::get('admin/games', [AdminHome::class, 'games'])->name('admin.gamelist');
Route::get('admin/games/status/{status}/{id}', [AdminHome::class, 'changeGameStatus'])->name('admin.games.status');
Route::delete('admin/games/delete/{id}', [AdminHome::class, 'deleteGame'])->name('admin.games.delete');
Route::get('admin/games/edit/{id}', [AdminHome::class, 'editGame'])->name('admin.games.edit');
Route::post('admin/games/edit/{id}', [AdminHome::class, 'updateGame'])->name('admin.games.edit.post');
Route::post('admin/gamepredict', [AdminHome::class, 'gamepredict'])->name('gamepredict');
Route::get('admin/dateget/{id}',[AdminHome::class , 'pannadata'])->name('pannadate');