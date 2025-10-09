<?php

use App\Livewire\Home;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::post('/gamehistory', [Home::class , 'apidata'])->name('api.test');