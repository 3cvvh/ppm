<?php

use App\Http\Controllers\loginController;
use App\Http\Controllers\pengaduanController;
use App\Http\Controllers\registerController;
use App\Models\pengaduan;
use Illuminate\Auth\Events\Logout;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function(){
Route::get('/', function () {
    return view('public.dashboard_public',[
        'judul' => 'dashboard|public',
        'pengaduan' => pengaduan::latest()->paginate(5),
    ]);
});
Route::get('/login',[loginController::class,'login'])->name('login');
Route::post('/login',[loginController::class,'store'])->name('login');
Route::get('/register',[registerController::class,'register'])->name('register');
Route::post('/register',[registerController::class,'store'])->name('register');
});
Route::middleware('auth')->group(function () {
    Route::get('/dashboard/pelapor',function(){
        return view('dashbaord_pelapor.dashboard',[
            'judul' => 'dashboard|pelapor'
        ]);
    });
    Route::get('/dashboard/petugas',function(){
        return view('dashbaord_pelapor.dashboard',[
            'judul' => 'dashboard|petugas'
        ]);
    });
    Route::get('/dashboard/admin',function(){
        return view('dashbaord_pelapor.dashboard',[
            'judul' => 'dashboard|admin'
        ]);
    });
    Route::post('/logout',[loginController::class,'logout'])->name('logout');
    Route::resource('/dashboard/pelapor/pengaduan', pengaduanController::class)->except(['edit','update']);
});