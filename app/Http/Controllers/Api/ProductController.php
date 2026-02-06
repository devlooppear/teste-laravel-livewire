<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ProductSearchService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function __construct(
        private ProductSearchService $productSearchService
    ) {}

    /**
     * Lista produtos com filtros opcionais (nome, categorias, marcas).
     */
    public function index(Request $request): JsonResponse
    {
        return response()->json(
            $this->productSearchService->searchForApi($request->query())
        );
    }
}
