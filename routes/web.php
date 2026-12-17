<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// "/" e as demais telas públicas ficam em routes/triumphus.php.
// /dashboard (rota padrão do Breeze) nunca mais mostra tela vazia: redireciona ao painel certo.
Route::get('/dashboard', function () {
    return redirect()->route(auth()->user()->isAdmin() ? 'admin.dashboard' : 'account.dashboard');
})->middleware('auth')->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
