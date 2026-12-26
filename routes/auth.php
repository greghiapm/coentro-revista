<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Middleware\BlockInDemo;
use Illuminate\Support\Facades\Route;

// Não há cadastro público: quem escreve entra por convite da administração.
Route::middleware('guest')->group(function () {
    Route::get('entrar', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('entrar', [AuthenticatedSessionController::class, 'store']);

    Route::get('esqueci-a-senha', [PasswordResetLinkController::class, 'create'])->name('password.request');
    Route::post('esqueci-a-senha', [PasswordResetLinkController::class, 'store'])->middleware([BlockInDemo::class, 'throttle:6,1'])->name('password.email');

    Route::get('nova-senha/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('nova-senha', [NewPasswordController::class, 'store'])->middleware(BlockInDemo::class)->name('password.store');
});

Route::post('sair', [AuthenticatedSessionController::class, 'destroy'])->middleware('auth')->name('logout');
