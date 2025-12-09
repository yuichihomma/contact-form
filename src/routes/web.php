<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\AdminController;

Route::get('/', [ContactController::class, 'index'])->name('index');
Route::post('/confirm', [ContactController::class, 'confirm'])->name('confirm');
Route::post('/contacts', [ContactController::class,'store'])->name('store');
Route::get('/thanks',[ContactController::class,'thanks'])->name('thanks');

Route::get('/register', [AdminUserController::class, 'create'])->name('register');
Route::post('/register', [AdminUserController::class,'store'])->name('admin.user.store');

Route::get('/login', [AdminController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AdminController::class, 'login'])->name('login.execute');


Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');

Route::get('/admin/api/{id}', [AdminController::class, 'apiShow']);
Route::delete('/admin/delete/{id}', [AdminController::class, 'destroy'])->name('admin.delete');
Route::get('/admin/export', [AdminController::class, 'export'])->name('admin.export');

Route::post('/logout', function () {
    auth()->logout();
    return redirect('/login');
})->name('logout');




