<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\contr;
use Illuminate\Support\Facades\Auth;

Route::get('/srch', function () {
    return view('search');
});

Route::get('/', [contr::class, 'index']);
Route::get('/home', [contr::class, 'index'])->name('goback');

Route::get('/view/{id}', [contr::class, 'show']);

Route::get('/login', [contr::class, 'showLoginForm'])->name('login');
Route::post('/login', [contr::class, 'login']);

Route::delete('/items/{id}', [contr::class, 'destroy'])->name('items.destroy');

Route::post('/logout', function () {
    Auth::logout();
    return redirect('/login');
})->name('logout');

Route::get('/view/{id}/edit', [contr::class, 'edit'])->name('items.edit');
Route::put('/items/{id}', [contr::class, 'update'])->name('items.update');

Route::get('/add', [contr::class, 'add']);
Route::post('/items', [contr::class, 'store'])->name('items.store');
