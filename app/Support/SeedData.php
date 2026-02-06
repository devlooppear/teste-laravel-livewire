<?php

namespace App\Support;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redis;

final class SeedData
{
    private const CATEGORIES_KEY = 'seed:categories';
    private const CATEGORIES_FILE = 'data/categories_pt_BR.csv';
    private const PRODUCTS_BY_CATEGORY_FILE = 'data/products_by_category_pt_BR.csv';

    /** @var array<string, array<int, string>>|null */
    private static ?array $productsByCategory = null;

    /**
     * Retorna a lista de nomes de categorias (pt-BR).
     * Usa Redis se estiver populado; senão lê do CSV e opcionalmente grava no Redis.
     *
     * @return array<int, string>
     */
    public static function getCategoryNames(): array
    {
        $fromRedis = null;
        try {
            $cached = Redis::get(self::CATEGORIES_KEY);
            if ($cached !== null && $cached !== '') {
                $decoded = json_decode($cached, true);
                if (is_array($decoded)) {
                    $fromRedis = array_values($decoded);
                }
            }
        } catch (\Throwable $e) {
            Log::warning('SeedData: Redis indisponível ao ler categorias, usando CSV.', [
                'exception' => $e->getMessage(),
            ]);
        }
        if ($fromRedis !== null) {
            return $fromRedis;
        }

        $path = database_path(self::CATEGORIES_FILE);
        if (!is_file($path)) {
            Log::warning('SeedData: Arquivo de categorias não encontrado, usando fallback.', ['path' => $path]);
            return self::categoryNamesFallback();
        }
        $names = self::readCategoriesCsv($path);
        try {
            if ($names !== []) {
                Redis::set(self::CATEGORIES_KEY, json_encode($names));
            }
        } catch (\Throwable $e) {
            Log::warning('SeedData: Falha ao gravar categorias no Redis.', [
                'exception' => $e->getMessage(),
            ]);
        }
        if ($names === []) {
            Log::warning('SeedData: CSV de categorias vazio ou inválido, usando fallback.', ['path' => $path]);
        }
        return $names !== [] ? $names : self::categoryNamesFallback();
    }

    /**
     * Popula o Redis com as categorias lendo do CSV (fonte de verdade).
     */
    public static function refreshCategoriesInRedis(): bool
    {
        $success = false;
        $path = database_path(self::CATEGORIES_FILE);
        if (!is_file($path)) {
            Log::warning('SeedData: Arquivo de categorias não encontrado ao atualizar Redis.', ['path' => $path]);
            return false;
        }
        $names = self::readCategoriesCsv($path);
        if ($names === []) {
            Log::warning('SeedData: CSV de categorias vazio ou inválido.', ['path' => $path]);
            return false;
        }
        try {
            Redis::set(self::CATEGORIES_KEY, json_encode($names));
            $success = true;
        } catch (\Throwable $e) {
            Log::error('SeedData: Falha ao gravar categorias no Redis.', [
                'exception' => $e->getMessage(),
                'path' => $path,
            ]);
        }
        return $success;
    }

    /**
     * Retorna tipos de produto que fazem sentido para a categoria (pt-BR).
     * Produto e categoria ficam coerentes (ex.: Notebook em Eletrônicos).
     *
     * @return array<int, string>
     */
    public static function getProductTypesForCategory(string $categoryName): array
    {
        if (self::$productsByCategory === null) {
            $path = database_path(self::PRODUCTS_BY_CATEGORY_FILE);
            if (!is_file($path)) {
                Log::warning('SeedData: Arquivo de produtos por categoria não encontrado.', ['path' => $path]);
                self::$productsByCategory = [];
            } else {
                self::$productsByCategory = self::readProductsByCategoryCsv($path);
            }
        }
        $types = self::$productsByCategory[$categoryName] ?? null;
        if (is_array($types) && $types !== []) {
            return array_values(array_filter($types, 'is_string'));
        }
        Log::warning('SeedData: Nenhum tipo de produto para categoria, usando fallback.', ['category' => $categoryName]);
        return self::productTypesFallback();
    }

    /**
     * @return array<int, string>
     */
    private static function readCategoriesCsv(string $path): array
    {
        $names = [];
        $handle = fopen($path, 'r');
        if ($handle === false) {
            Log::error('SeedData: Falha ao abrir CSV de categorias.', ['path' => $path]);
            return [];
        }
        fgetcsv($handle, 0, ',');
        while (($row = fgetcsv($handle, 0, ',')) !== false) {
            $name = trim($row[0] ?? '');
            if ($name !== '') {
                $names[] = $name;
            }
        }
        fclose($handle);
        return $names;
    }

    /**
     * @return array<string, array<int, string>>
     */
    private static function readProductsByCategoryCsv(string $path): array
    {
        $byCategory = [];
        $handle = fopen($path, 'r');
        if ($handle === false) {
            Log::error('SeedData: Falha ao abrir CSV de produtos por categoria.', ['path' => $path]);
            return [];
        }
        fgetcsv($handle, 0, ',');
        while (($row = fgetcsv($handle, 0, ',')) !== false) {
            $categoria = trim($row[0] ?? '');
            $produto = trim($row[1] ?? '');
            if ($categoria !== '' && $produto !== '') {
                $byCategory[$categoria][] = $produto;
            }
        }
        fclose($handle);
        return $byCategory;
    }

    /**
     * @return array<int, string>
     */
    private static function categoryNamesFallback(): array
    {
        return [
            'Eletrônicos',
            'Moda',
            'Casa e Cozinha',
            'Alimentos',
            'Esportes',
            'Beleza',
            'Livros',
            'Brinquedos',
            'Móveis',
            'Ferramentas',
        ];
    }

    /**
     * @return array<int, string>
     */
    private static function productTypesFallback(): array
    {
        return [
            'Produto genérico',
            'Item básico',
            'Produto padrão',
        ];
    }
}
