<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('intro'))->name('home');
Route::get('/produtos', [ProductController::class, 'index'])->name('produtos.index');

Route::get('/teste-toast', fn () => redirect()->route('home')->with('success', 'Toast de sucesso funcionando!'))->name('teste-toast');
