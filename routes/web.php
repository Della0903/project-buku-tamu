<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TamuController;
use App\Http\Controllers\DashboardController;


Route::get('/', function () {
    return view('welcome');
})->name('welcome');


Route::get('/form-tamu', [TamuController::class, 'create'])->name('form.tamu');
Route::post('/form-tamu', [TamuController::class, 'store'])->name('form.tamu.store');

Route::middleware('isLogin')->group(function(){
    //login
    Route::get('login', [AuthController::class, 'login'])->name('login');
    Route::post('login', [AuthController::class, 'loginProses'])->name('loginProses');
});


//logout
Route::get('logout',[AuthController::class,'logout'])->name('logout');


Route::middleware('checkLogin')->group(function(){
//dashboard
Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

Route::get('tamu', [TamuController::class, 'index'])->name('tamu');
Route::get('tamu/excel', [TamuController::class, 'excel'])->name('tamuExcel');
Route::get('tamu/pdf', [TamuController::class, 'pdf'])->name('tamuPdf');
Route::get('/download-surat/{id}', [TamuController::class, 'downloadSurat'])->name('download.surat');


Route::middleware('isAdmin')->group(function(){

//user
Route::get('user', [UserController::class, 'index'])->name('user');
Route::get('user/create', [UserController::class, 'create'])->name('userCreate');
Route::post('user/store', [UserController::class, 'store'])->name('userStore');
Route::get('user/edit/{id}', [UserController::class, 'edit'])->name('userEdit');
Route::post('user/update/{id}', [UserController::class, 'update'])->name('userUpdate');
Route::delete('user/destroy/{id}', [UserController::class, 'destroy'])->name('userDestroy');
Route::get('user/excel', [UserController::class, 'excel'])->name('userExcel');
Route::get('user/pdf', [UserController::class, 'pdf'])->name('userPdf');


//tamu
Route::delete('tamu/destroy/{id}', [TamuController::class, 'destroy'])->name('tamuDestroy');

});

});