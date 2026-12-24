<?php

use App\Http\Controllers\IdeaController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RegisterUserController;
use App\Http\Controllers\SessionsController;
use App\Http\Controllers\StepController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/ideas');
Route::get('/ideas', [IdeaController::class, 'index'])->name('idea.index')->middleware('auth');
Route::get('/ideas/create', [IdeaController::class, 'create'])->name('idea.create')->middleware('auth');
Route::post('/ideas', [IdeaController::class, 'store'])->name('idea.store')->middleware('auth');
Route::get('/ideas/{idea}', [IdeaController::class, 'show'])->name('idea.show')->middleware('auth');
Route::get('/ideas/{idea}/edit', [IdeaController::class, 'edit'])->name('idea.edit')->middleware('auth');
Route::patch('/ideas/{idea}/edit', [IdeaController::class, 'update'])->name('idea.update')->middleware('auth');
Route::delete('/ideas/{idea}', [IdeaController::class, 'destroy'])->name('idea.destroy')->middleware('auth');

Route::patch('/steps/{step}', [StepController::class, "update"])->name('step.update')->middleware('auth');

Route::get('/register', [RegisterUserController::class, 'create'])->name('register')->middleware('guest');
Route::post('/register', [RegisterUserController::class, 'store'])->middleware('guest');

Route::get('/login', [SessionsController::class, 'create'])->name('login')->middleware('guest');
Route::post('/login', [SessionsController::class, 'store'])->middleware('guest');

Route::get('profile', [ProfileController::class, 'edit'])->name('profile.edit')->middleware('auth');
Route::patch('profile', [ProfileController::class, 'update'])->name('profile.update')->middleware('auth');

Route::post('/logout', [SessionsController::class, 'destroy'])->middleware('auth');
