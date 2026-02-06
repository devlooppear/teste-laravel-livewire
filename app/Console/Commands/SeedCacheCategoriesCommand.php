<?php

namespace App\Console\Commands;

use App\Support\SeedData;
use Illuminate\Console\Command;

class SeedCacheCategoriesCommand extends Command
{
    protected $signature = 'seed:cache-categories';

    protected $description = 'Carrega categorias do arquivo JSON e grava no Redis (fonte para seed/factories)';

    public function handle(): int
    {
        if (SeedData::refreshCategoriesInRedis()) {
            $this->info('Categorias gravadas no Redis com sucesso.');
            return self::SUCCESS;
        }
        $this->warn('Arquivo de categorias não encontrado ou Redis indisponível.');
        return self::FAILURE;
    }
}
