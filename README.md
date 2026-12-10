# Laravel Template

Template reutilizável para iniciar aplicações Laravel com um ambiente de desenvolvimento baseado em Docker.

O objetivo é evitar configurações repetitivas e ter uma base preparada para desenvolver aplicações web com Laravel, Blade, Bootstrap e MySQL.

## Tecnologias

| Tecnologia | Versão / Utilização |
|---|---|
| Laravel | 13 |
| PHP | 8.5 |
| MySQL | 8.4 |
| Docker | Docker Desktop + WSL2 |
| Laravel Sail | Ambiente Docker |
| Bootstrap | 5 |
| Blade | Templates e componentes |
| Vite | Gestão de CSS e JavaScript |
| Node.js / NPM | Dependências frontend |

## Pré-requisitos

Antes de começar, é necessário ter:

- Windows 11 com WSL2 e Ubuntu.
- Docker Desktop instalado e com integração WSL2 ativa.
- Git.
- VS Code com a extensão WSL.

Os comandos seguintes devem ser executados no terminal Ubuntu do WSL.

## Instalação

### 1. Clonar o repositório

```bash
git clone <URL_DO_REPOSITORIO>
cd laravel-template
```

### 2. Instalar as dependências PHP

Como o projeto utiliza Docker, não é necessário instalar PHP e Composer diretamente no Windows ou Ubuntu.

Executar:

```bash
docker run --rm \
  -u "$(id -u):$(id -g)" \
  -v "$PWD:/app" \
  -w /app \
  laravelsail/php85-composer:latest \
  composer install
```

### 3. Configurar o ambiente

Criar o ficheiro `.env` a partir do exemplo:

```bash
cp .env.example .env
```

### 4. Iniciar os containers

```bash
./vendor/bin/sail up -d --build
```

Este comando constrói e inicia os containers da aplicação e da base de dados.

### 5. Gerar a chave da aplicação

```bash
./vendor/bin/sail artisan key:generate
```

### 6. Instalar as dependências frontend

```bash
./vendor/bin/sail npm install
```

### 7. Executar as migrações

```bash
./vendor/bin/sail artisan migrate
```

### 8. Iniciar o Vite

```bash
./vendor/bin/sail npm run dev
```

A aplicação ficará disponível em:

**http://localhost**

## Configuração da base de dados

A aplicação utiliza MySQL através do serviço Docker `mysql`.

Configuração principal:

| Variável | Valor |
|---|---|
| DB_CONNECTION | mysql |
| DB_HOST | mysql |
| DB_PORT | 3306 |
| DB_DATABASE | laravel |
| DB_USERNAME | sail |
| DB_PASSWORD | password |

O endereço `mysql` corresponde ao nome do serviço na rede interna do Docker.

A porta `3306` é utilizada na comunicação entre os containers. Para aceder ao MySQL a partir do Windows, a porta encaminhada por omissão é `3307`.

Se a porta `3307` já estiver ocupada, pode ser alterada através da variável `FORWARD_DB_PORT` no ficheiro `.env`.

## Comandos úteis

### Docker / Sail

Iniciar os containers:

```bash
./vendor/bin/sail up -d
```

Parar os containers:

```bash
./vendor/bin/sail down
```

Consultar os containers em execução:

```bash
docker compose ps
```

Consultar os logs:

```bash
./vendor/bin/sail logs
```

### Laravel

Executar comandos Artisan:

```bash
./vendor/bin/sail artisan
```

Limpar as caches:

```bash
./vendor/bin/sail artisan optimize:clear
```

Executar testes:

```bash
./vendor/bin/sail artisan test
```

### Composer

Instalar dependências:

```bash
./vendor/bin/sail composer install
```

Adicionar uma dependência:

```bash
./vendor/bin/sail composer require nome-do-pacote
```

### NPM / Vite

Iniciar o ambiente de desenvolvimento:

```bash
./vendor/bin/sail npm run dev
```

Gerar os ficheiros para produção:

```bash
./vendor/bin/sail npm run build
```

## Estrutura principal

```text
laravel-template/
├── app/
├── bootstrap/
├── config/
├── database/
├── public/
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
│       ├── components/
│       │   └── layouts/
│       │       └── app.blade.php
│       └── welcome.blade.php
├── routes/
├── tests/
├── compose.yaml
├── composer.json
├── package.json
└── README.md
```

## Persistência dos dados

A base de dados MySQL utiliza um volume Docker persistente.

Ao executar:

```bash
./vendor/bin/sail down
```

os containers são parados e removidos, mas os dados da base de dados são preservados.

**Atenção:** não utilizar `docker compose down -v` sem intenção de eliminar também os volumes e os dados persistidos.

## Licença

Este projeto utiliza Laravel e as respetivas dependências, mantendo as licenças definidas pelos seus autores.