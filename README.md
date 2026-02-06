# Makefile: comandos rápidos para o ambiente

Este projeto possui um Makefile para facilitar o setup e uso do ambiente Laravel Sail. Basta rodar os comandos abaixo conforme a necessidade:

```sh
# Sobe o ambiente Docker (Sail)
make up

# Para os containers
make down

# Acessa o shell do app
make shell

# Executa migrations
make migrate

# Instala dependências PHP
make install

# Instala dependências Node.js
make npm

# Compila assets frontend
make build

# Setup completo (composer, npm, sail up)
make setup

# Para tudo e limpa containers
make reset
```

Assim, qualquer pessoa pode iniciar o ambiente rapidamente!

TESTE
Implementar mecanismo de busca com filtros combinados utilizando LARAVEL
LIVEWIRE. O ambiente deve ser baseado em Docker e o README deve conter
descrição necessária para executar o projeto. Sua fundação deve ter: Migrations,
factorys e seeder (para carga inicial).
Critérios
-Código limpo
-Legibilidade
-Organização
-Estrutura de commits
Filtros de pesquisa
-Nome do produto
-Categoria
-Marca
Requisitos
-O filtro pode ser composto por Nome do produto (E) Categoria (E) Marca.
-Deve ser possível selecionar mais de uma Categoria ou Marca. Neste caso
deve-se pesquisar em todas as Marcas e/ou Categorias selecionadas.
-
Os parâmetros de pesquisa devem ser persistentes, em caso de refresh da
página.
-
Deve ser possível limpar os filtros de pesquisa.
Testes automatizados
É necessário implementar os seguintes testes de feature usando Livewire.
*** Enviar link do projeto no github ***