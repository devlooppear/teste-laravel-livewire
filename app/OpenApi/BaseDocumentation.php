<?php

namespace App\OpenApi;

use OpenApi\Attributes\Get;
use OpenApi\Attributes\Info;
use OpenApi\Attributes\Items;
use OpenApi\Attributes\OpenApi;
use OpenApi\Attributes\PathItem;
use OpenApi\Attributes\QueryParameter;
use OpenApi\Attributes\Response;
use OpenApi\Attributes\Schema;
use OpenApi\Attributes\Server;

#[OpenApi(
    info: new Info(
        title: 'Busca de Produtos API',
        version: '1.0.0',
        description: 'Documentação da API do projeto Busca de Produtos (Laravel + Livewire).'
    ),
    servers: [
        new Server(url: '/', description: 'Servidor local'),
    ],
    paths: [
        new PathItem(
            path: '/api/produtos',
            get: new Get(
                summary: 'Lista produtos com filtros opcionais',
                description: 'Retorna produtos paginados. Aceita filtros por nome, categorias e marcas.',
                parameters: [
                    new QueryParameter(name: 'product_name', description: 'Filtro por nome do produto', required: false, schema: new Schema(type: 'string')),
                    new QueryParameter(name: 'category_ids', description: 'IDs das categorias (pode repetir)', required: false, schema: new Schema(type: 'array', items: new Items(type: 'integer'))),
                    new QueryParameter(name: 'brand_ids', description: 'IDs das marcas (pode repetir)', required: false, schema: new Schema(type: 'array', items: new Items(type: 'integer'))),
                    new QueryParameter(name: 'per_page', description: 'Itens por página (1-100)', required: false, schema: new Schema(type: 'integer', default: 15)),
                ],
                responses: [
                    new Response(response: 200, description: 'Lista de produtos'),
                ]
            )
        ),
    ]
)]
class BaseDocumentation
{
}
