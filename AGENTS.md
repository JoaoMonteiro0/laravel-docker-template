# Instruções de desenvolvimento

## Ambiente

Este projeto utiliza:

- Laravel 13
- PHP 8.5
- MySQL 8.4
- Docker e Laravel Sail
- Bootstrap 5
- Blade
- Vite

## Regras de desenvolvimento

- Executar comandos PHP, Artisan e Composer através do Laravel Sail.
- Executar comandos NPM através do Laravel Sail.
- Não exigir instalações locais de PHP, Composer ou MySQL.
- Utilizar Blade Components para layouts e componentes reutilizáveis.
- Utilizar Bootstrap 5 para os estilos e componentes visuais.
- Manter o código organizado e seguir as convenções do Laravel.
- Não adicionar dependências sem necessidade.
- Não modificar ficheiros de configuração Docker sem necessidade justificada.

## Comandos

```bash
./vendor/bin/sail up -d
./vendor/bin/sail artisan migrate
./vendor/bin/sail composer install
./vendor/bin/sail npm install
./vendor/bin/sail npm run dev
./vendor/bin/sail artisan test
```

## Base de dados

A aplicação comunica com o MySQL através do serviço Docker `mysql`, utilizando a porta interna `3306`.

Não utilizar `localhost` como `DB_HOST` dentro dos containers.