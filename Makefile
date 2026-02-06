.PHONY: help up down shell migrate fresh fresh-seed seed cache-categories setup install npm build test test-feature reset env key

help:
	@echo "Comandos disponíveis:"
	@echo "  make env       - Copia .env.example para .env (se não existir)"
	@echo "  make key       - Gera APP_KEY"
	@echo "  make install   - composer install"
	@echo "  make npm       - npm install"
	@echo "  make build     - npm run build"
	@echo "  make up        - Sobe containers Sail (Docker)"
	@echo "  make down      - Para containers Sail"
	@echo "  make shell     - Shell no container do app"
	@echo "  make migrate   - Executa migrations"
	@echo "  make fresh     - migrate:fresh (recria tabelas)"
	@echo "  make fresh-seed - migrate:fresh --seed (recria e popula)"
	@echo "  make seed      - Executa seeders (carga inicial)"
	@echo "  make cache-categories - Carrega categorias do JSON para o Redis"
	@echo "  make setup     - Setup completo: install, env, key, up, migrate, seed"
	@echo "  make test      - Roda todos os testes"
	@echo "  make test-feature - Roda apenas testes Feature/Livewire"
	@echo "  make reset     - Para containers e remove volumes"

env:
	@test -f .env || (cp .env.example .env && echo "Criado .env a partir de .env.example")

key: env
	@php artisan key:generate --force

install:
	composer install

npm:
	npm install

build:
	npm run build

up:
	./vendor/bin/sail up -d

down:
	./vendor/bin/sail down

shell:
	./vendor/bin/sail shell

migrate:
	./vendor/bin/sail artisan migrate --force

fresh:
	./vendor/bin/sail artisan migrate:fresh --force

fresh-seed:
	./vendor/bin/sail artisan migrate:fresh --seed --force

seed: migrate
	./vendor/bin/sail artisan db:seed --force

cache-categories:
	./vendor/bin/sail artisan seed:cache-categories

setup: install env key
	@echo "Subindo containers..."
	./vendor/bin/sail up -d
	@echo "Aguardando serviços..."
	@sleep 5
	./vendor/bin/sail artisan migrate --force
	./vendor/bin/sail artisan db:seed --force
	@echo "Setup concluído. Acesse: http://localhost (ou APP_PORT do .env)"

test:
	./vendor/bin/sail artisan test

test-feature:
	./vendor/bin/sail artisan test tests/Feature/ProductSearchLivewireTest.php

reset:
	./vendor/bin/sail down -v
