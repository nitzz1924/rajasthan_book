<?php

use App\Livewire\Admin\Home as AdminHome;
use App\Livewire\Home;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });
Route::get('/', [Home::class, 'home'])->name('home');
Route::get('/register', [Home::class, 'userRegistration'])->name('web.register');
Route::post('/register', [Home::class, 'register'])->name('web.register.post');
Route::post('/verify-otp', [Home::class, 'verifyOtp'])->name('verify.otp');
Route::post('/login', [Home::class, 'login'])->name('login');
Route::get('/logout', [Home::class, 'logout'])->name('logout');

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
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
});
Route::get('admin/', [AdminHome::class, 'adminDashboard'])->name('dashboard');
