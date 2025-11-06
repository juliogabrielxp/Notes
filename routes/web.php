<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MainController;
use App\Http\Middleware\CheckIfLogged;
use App\Http\Middleware\CheckIfNotLogged;
use Illuminate\Support\Facades\Route;

// Apenas usuários não autenticados (visitantes) podem acessar login
Route::middleware([CheckIfNotLogged::class])->group(function() {

    Route::get('/login', [AuthController::class, 'login'])->name('login');

    Route::post('/loginSubmit', [AuthController::class, 'loginSubmit'])->name('loginSubmit');

});

// Apenas usuários logados podem acessar home e afins
Route::middleware([CheckIfLogged::class])->group(function() {

    Route::get('/', [MainController::class, 'index'])->name('home');

    Route::get('/newNotes', [MainController::class, 'newNotes'])->name('new');

    Route::post('/newNoteSubmit', [MainController::class, 'newNoteSubmit'])->name('newNoteSubmit');

    Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

    //edit note
    Route::get('/editNote/{id}', [MainController::class, 'editNote'])->name('edit');

    Route::post('/editNoteSubmit', [MainController::class, 'editNoteSubmit'])->name('editNoteSubmit');

    //delete note
     Route::get('/deleteNote/{id}', [MainController::class, 'deleteNote'])->name('delete');

     Route::get('/deleteConfirm/{id}', [MainController::class, 'deleteNoteConfirm'])->name('deleteConfirm');

});


