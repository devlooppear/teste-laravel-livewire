<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class ProductController extends Controller
{
    /**
     * Exibe a página de busca de produtos (Livewire).
     */
    public function index(): View
    {
        return view('products.index');
    }
}
