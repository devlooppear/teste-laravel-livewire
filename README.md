# Busca de Produtos

[![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?logo=php&logoColor=white)](https://php.net)
[![Laravel](https://img.shields.io/badge/Laravel-12-FF2D20?logo=laravel&logoColor=white)](https://laravel.com)
[![Livewire](https://img.shields.io/badge/Livewire-4-4E56A6?logo=livewire&logoColor=white)](https://livewire.laravel.com)
[![Docker](https://img.shields.io/badge/Docker-Sail-2496ED?logo=docker&logoColor=white)](https://laravel.com/docs/sail)
[![Tailwind](https://img.shields.io/badge/Tailwind-4-38B2AC?logo=tailwind-css&logoColor=white)](https://tailwindcss.com)

Busca de produtos com filtros (nome, categoria, marca) em Laravel + Livewire. Ambiente via Laravel Sail (Docker).

## Requisitos

- Docker e Docker Compose
- Composer
- Node.js/npm (build de assets)

## Quick start

```bash
git clone <url> teste-laravel-livewire && cd teste-laravel-livewire
make setup
```

Acesse **http://localhost:8095** (ou `APP_PORT` no `.env`).

## Comandos (Makefile)

| Comando | Descrição |
|---------|------------|
| `make setup` | Install, env, key, up, migrate, seed |
| `make up` | Sobe containers Sail |
| `make down` | Para containers |
| `make shell` | Shell no container do app |
| `make migrate` | Executa migrations |
| `make fresh` | migrate:fresh |
| `make fresh-seed` | migrate:fresh --seed |
| `make seed` | Executa seeders |
| `make cache-categories` | Carrega categorias do CSV para Redis |
| `make build` | npm run build |
| `make test` | php artisan test |
| `make test-feature` | Testes Feature/Livewire |
| `make reset` | down + remove volumes |

## Estrutura

| Camada | Arquivos |
|--------|----------|
| Data | `ProductSearchFilters`, `ProductSearchApiRequest` |
| Repository | `ProductRepository` |
| Service | `ProductSearchService` |
| Controllers | `ProductController` (web), `Api\ProductController` |
| Livewire | `ProductSearch` (filtros + query string) |
| Seed data | `database/data/categories_pt_BR.csv`, `products_by_category_pt_BR.csv` |
| API | GET `/api/produtos`, Swagger em `/api/documentation` |

## Filtros

- **Nome**: texto (contém, case-insensitive)
- **Categoria(s)** e **Marca(s)**: múltipla escolha (OR dentro de cada; AND entre critérios)
- Filtros na URL (query string) e botão "Limpar filtros"

## Testes

```bash
make test
make test-feature
```

Cobertura: renderização, listagem, filtros (nome/categoria/marca), combinações, limpar filtros, query string, estado vazio.

## Stack

Laravel 12 · Livewire 4 · Sail (PHP, PostgreSQL, Redis, RabbitMQ, Mailpit) · Tailwind CSS 4 · Vite · L5-Swagger
