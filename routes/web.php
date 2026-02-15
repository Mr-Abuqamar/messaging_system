<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MessageController;


Route::get('/', function () {
    return redirect()-> route('login');
});
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);


Route::middleware(['auth'])->group(function (){

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    Route::middleware(['role:user'])->group(function (){
        Route::get('/home', [MessageController::class, 'userHome'])->name('home');
        Route::post('/send/message', [MessageController::class, 'sendMessage'])->name('messages.send');
    });

    Route::middleware(['role:admin'])->group(function (){
        Route::get('/admin', [MessageController::class, 'adminHome'])->name('admin');
        Route::post('/send/reply/{message}', [MessageController::class, 'replyToMessage'])->name('admin.reply');
    });
    


});

