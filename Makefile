# Makefile para facilitar comandos do ambiente Laravel Sail

# Sobe o ambiente com Sail (em background)
up:
	./vendor/bin/sail up -d

# Para os containers do Sail
down:
	./vendor/bin/sail down

# Acessa o container do app
shell:
	./vendor/bin/sail shell

# Executa migrations
migrate:
	./vendor/bin/sail artisan migrate

# Roda o servidor embutido do Laravel (fora do Docker, se preferir)
serve:
	php artisan serve

# Instala dependências do PHP
install:
	composer install

# Instala dependências do Node.js
npm:
	npm install

# Compila assets frontend
build:
	npm run build

# Roda o ambiente completo (composer, npm, sail up)
setup:
	composer install
	npm install
	./vendor/bin/sail up -d

# Para tudo e limpa containers
reset:
	./vendor/bin/sail down -v
