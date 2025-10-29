<?php

use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FrontController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/index', function () {
    // misalnya mau bawa data
    $nama = 'Jeongwoo';
    $jurusan = 'TRKJ';
    $asal = 'Payakumbuh';
    // ini buat nampilin view yang mana yang mau dikeluarin
    return view('index', compact('nama','jurusan','asal'));
});

Route::get('/table', function () {
    return view('table');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::prefix('admin')->middleware(['auth','iniAdmin'])->group(function(){
Route::controller(FrontController::class)->group(function(){
    Route::get('/dashboard','IndexFront')->name('dashboard.admin');
    });
Route::controller(CategoryController::class)->group(function(){
    Route::get('/category','IndexCategory')->name('index.category');
    Route::post('/create-category','createCategory')->name('create.category');
    Route::put('/update-category','updateCategory')->name('update.category');
    Route::delete('/delete-category','deleteCategory')->name('delete.category');
    });
    Route::controller(UserController::class)->group(function(){
    Route::get('/user','IndexUser')->name('user.admin');
    Route::post('/user-create','createUser')->name('user.create');
    });
});
