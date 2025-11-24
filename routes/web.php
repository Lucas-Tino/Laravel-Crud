<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FilmeController;
use App\Http\Controllers\LoginController;
use App\Http\Middleware\AuthMiddleware;

Route::get('/', [FilmeController::class, 'index'])->name('site.filme');

Route::get('/login/{erro?}',  [LoginController::class, 'index'])->name('site.login');
Route::post('/login', [LoginController::class, 'autenticar'])->name('site.autenticar');
Route::get('/sair', [LoginController::class, 'sair'])->name('site.sair');

Route::middleware([AuthMiddleware::class])->prefix('/site')->group(function() {
    Route::get('/filme', [FilmeController::class, 'index'])->name('site.filme');
    Route::post('/filme/listar', [FilmeController::class, 'listar'])->name('site.filme.listar');
    Route::get('/filme/listar', [FilmeController::class, 'listar'])->name('site.filme.listar');
    Route::get('/filme/adicionar', [FilmeController::class, 'adicionar'])->name('site.filme.adicionar');
    Route::post('/filme/adicionar', [FilmeController::class, 'adicionar'])->name('site.filme.adicionar');
    Route::get('/filme/editar/{id}/{msg?}', [FilmeController::class, 'editar'])->name('site.filme.editar');
    Route::get('/filme/excluir/{id}', [FilmeController::class, 'excluir'])->name('site.filme.excluir');
});

Route::get('/teste/{p1}/{p2}', 'TesteController@teste')->name('site.teste');

Route::fallback(function() {
    echo 'A rota acessada não existe. <a href="'.route('site.filme').'">clique aqui</a> para ir para página inicial';
});
