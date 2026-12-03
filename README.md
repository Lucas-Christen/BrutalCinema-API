# BrutalCinema API

API REST (Web Service) do **BrutalCinema**, sistema de gestão de cinema, desenvolvida em **Laravel** para a disciplina de Programação Web da UTFPR (Trabalho 3).

É a continuação dos Trabalhos 1 e 2 ([BrutalCinema](https://github.com/Lucas-Christen/BrutalCinema)): o mesmo domínio de filmes, salas, sessões e ingressos, agora exposto como API para que empresas terceiras se conectem ao cinema. Todas as respostas são em JSON, e a autenticação usa tokens do **Laravel Sanctum**.

## Integrante

| Nome | RA |
|------|----|
| Lucas Fernandes Christen | 2343045 |

Trabalho individual. Todas as atividades foram realizadas pelo integrante acima: modelagem e migrations, models e relacionamentos, autenticação com Sanctum, controllers e validações, regras de negócio, padrão de resposta JSON, coleção de testes e documentação.

## Sumário

1. [Funcionalidades](#funcionalidades)
2. [Requisitos](#requisitos)
3. [Instalação](#instalação)
4. [Configuração](#configuração)
5. [Usuários de teste](#usuários-de-teste)
6. [Autenticação](#autenticação)
7. [Rotas](#rotas)
8. [Padrão de resposta](#padrão-de-resposta)
9. [Testes com Postman](#testes-com-postman)
10. [Arquitetura](#arquitetura)
11. [Regras de negócio e validações](#regras-de-negócio-e-validações)
12. [Particularidades e limitações](#particularidades-e-limitações)

## Funcionalidades

| Recurso | Consulta (`GET`) | Criação (`POST`) | Atualização (`PUT`) | Remoção (`DELETE`) |
|---|:-:|:-:|:-:|:-:|
| Filmes | todos os logados | admin | admin | admin |
| Salas | todos os logados | admin | admin | admin |
| Sessões | todos os logados | admin | admin | admin |
| Ingressos | cliente vê os seus; admin e funcionário veem todos | todos os logados | - | admin e funcionário |

Perfis: `admin`, `funcionario` e `cliente`. O cadastro público (`/api/register`) sempre cria um `cliente`.

## Requisitos

- PHP 8.3 ou superior, com as extensões `pdo_mysql`, `mbstring`, `xml`, `curl` e `zip`
- [Composer](https://getcomposer.org/) 2
- MariaDB 10.4+ ou MySQL 8+
- Um cliente HTTP para os testes: [Postman](https://www.postman.com/) (recomendado) ou [Insomnia](https://insomnia.rest/)

## Instalação

### Linux

1. Instale as dependências do sistema:

   ```bash
   sudo apt update && sudo apt install -y php php-cli php-mysql php-mbstring php-xml php-curl php-zip mariadb-server composer unzip
   ```

2. Clone o repositório e instale as dependências PHP:

   ```bash
   git clone https://github.com/Lucas-Christen/BrutalCinema-API.git
   cd BrutalCinema-API
   composer install
   ```

3. Crie o arquivo de configuração e a chave da aplicação:

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. Crie o banco de dados e o usuário:

   ```bash
   sudo mariadb -e "CREATE DATABASE brutalcinema_api CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
                    CREATE USER IF NOT EXISTS 'brutal'@'localhost' IDENTIFIED BY 'brutal123';
                    GRANT ALL PRIVILEGES ON brutalcinema_api.* TO 'brutal'@'localhost';
                    FLUSH PRIVILEGES;"
   ```

5. Crie as tabelas (migrations) e carregue os dados de exemplo (seeders):

   ```bash
   php artisan migrate --seed
   ```

6. Inicie o servidor:

   ```bash
   php artisan serve
   ```

   A API fica disponível em `http://localhost:8000/api`.

### Windows (XAMPP)

1. Instale o [XAMPP](https://www.apachefriends.org/) com PHP 8.3+ e o [Composer](https://getcomposer.org/download/). Inicie o **MySQL** no painel do XAMPP.
2. Na pasta do projeto, rode `composer install`, `copy .env.example .env` e `php artisan key:generate`.
3. No phpMyAdmin (`http://localhost/phpmyadmin`), crie o banco `brutalcinema_api` com collation `utf8mb4_unicode_ci`. Se usar o usuário `root` sem senha, ajuste o `.env` com `DB_USERNAME=root` e `DB_PASSWORD=` vazio.
4. Rode `php artisan migrate --seed` e `php artisan serve`.

Para recriar o banco do zero com os dados de exemplo, use `php artisan migrate:fresh --seed`. **Esse comando apaga todos os dados.**

## Configuração

A configuração fica no arquivo `.env`, criado a partir de `.env.example`:

| Variável | Padrão | Descrição |
|---|---|---|
| `APP_URL` | `http://localhost:8000` | Endereço da aplicação |
| `APP_DEBUG` | `true` | Mostra o detalhe dos erros 500. Use `false` em produção |
| `APP_LOCALE` | `pt_BR` | Idioma das mensagens de validação |
| `DB_CONNECTION` | `mariadb` | Driver do banco (`mysql` também funciona) |
| `DB_HOST` / `DB_PORT` | `127.0.0.1` / `3306` | Servidor do banco |
| `DB_DATABASE` | `brutalcinema_api` | Nome do banco |
| `DB_USERNAME` / `DB_PASSWORD` | `brutal` / `brutal123` | Credenciais do banco |
| `DB_TIMEZONE` | `-03:00` | Fuso da conexão, igual ao da aplicação (`America/Sao_Paulo`) |

## Usuários de teste

Criados pelo seeder. Senha de todos: **`123456`**.

| Perfil | E-mail |
|---|---|
| admin | `admin@brutalcinema.com` |
| funcionario | `func@brutalcinema.com` |
| cliente | `diego@brutalcinema.com` |

O seeder também cria 3 filmes, 3 salas e 3 sessões futuras, a partir do dia seguinte à instalação.

## Autenticação

1. Faça login para receber o token:

   ```bash
   curl -X POST http://localhost:8000/api/login \
        -H "Accept: application/json" -H "Content-Type: application/json" \
        -d '{"email": "admin@brutalcinema.com", "password": "123456"}'
   ```

2. Envie o token no cabeçalho de todas as rotas protegidas:

   ```
   Authorization: Bearer <token>
   ```

3. `POST /api/logout` revoga o token atual.

Sempre envie `Accept: application/json`.

## Rotas

Todas têm o prefixo `/api`. A lista completa pode ser vista com `php artisan route:list --path=api`.

| Método | Rota | Acesso | Descrição |
|---|---|---|---|
| `POST` | `/register` | público | Cria conta de cliente e retorna token |
| `POST` | `/login` | público | Retorna token (limite de 10 tentativas por minuto) |
| `POST` | `/logout` | logado | Revoga o token atual |
| `GET` | `/me` | logado | Dados do usuário autenticado |
| `GET` | `/filmes` | logado | Lista filmes (filtro opcional `?ativo=1`) |
| `GET` | `/filmes/{id}` | logado | Consulta um filme |
| `POST` | `/filmes` | admin | Cadastra filme |
| `PUT` | `/filmes/{id}` | admin | Atualiza filme |
| `DELETE` | `/filmes/{id}` | admin | Remove filme sem sessões |
| `GET` | `/salas`, `/salas/{id}` | logado | Lista e consulta salas |
| `POST` / `PUT` / `DELETE` | `/salas`, `/salas/{id}` | admin | Cadastra, atualiza e remove salas |
| `GET` | `/sessoes` | logado | Lista sessões (filtros `?futuras=1`, `?filme_id=`, `?sala_id=`) |
| `GET` | `/sessoes/{id}` | logado | Consulta uma sessão |
| `GET` | `/sessoes/{id}/assentos` | logado | Mapa de assentos livres e ocupados |
| `POST` / `PUT` / `DELETE` | `/sessoes`, `/sessoes/{id}` | admin | Cadastra, atualiza e remove sessões |
| `GET` | `/ingressos` | logado | Lista ingressos (filtro `?sessao_id=`) |
| `GET` | `/ingressos/{id}` | logado | Consulta um ingresso |
| `POST` | `/ingressos` | logado | Compra ou venda de 1 a 10 assentos |
| `DELETE` | `/ingressos/{id}` | admin, funcionário | Cancela o ingresso e libera o assento |

### Exemplos de corpo

**Filme** (`POST` e `PUT /api/filmes`):

```json
{ "titulo": "Interestelar", "sinopse": "Exploradores atravessam um buraco de minhoca.", "duracao_min": 169,
  "classificacao": "10", "genero": "Ficção Científica", "ano_lancamento": 2014 }
```

**Sala** (`POST` e `PUT /api/salas`):

```json
{ "nome": "Sala 4", "fileiras": 5, "assentos_por_fileira": 8, "tipo": "IMAX" }
```

**Sessão** (`POST` e `PUT /api/sessoes`):

```json
{ "filme_id": 1, "sala_id": 1, "inicio": "2026-12-20 19:00", "preco": 30.00, "idioma": "legendado" }
```

**Ingresso** (`POST /api/ingressos`). No balcão, admin e funcionário informam `nome_cliente`; para o cliente, o nome vem da conta:

```json
{ "sessao_id": 1, "assentos": ["A-1", "A-2"], "tipo": "meia", "cpf_cliente": "123.456.789-01", "nome_cliente": "Carlos" }
```

## Padrão de resposta

Sucesso:

```json
{ "status": "success", "message": "Filme cadastrado.", "data": { "id": 4, "titulo": "Interestelar" } }
```

Erro:

```json
{ "status": "error", "message": "Dados inválidos.", "errors": { "titulo": ["O campo título é obrigatório."] } }
```

| Código | Quando |
|---|---|
| `200` / `201` | Consulta, atualização ou remoção / criação |
| `401` | Sem token, token inválido ou login incorreto |
| `403` | Perfil sem permissão ou conta desativada |
| `404` | Recurso ou rota inexistente |
| `405` | Método HTTP não permitido |
| `409` | Conflito de horário, assento ocupado, sessão indisponível ou remoção bloqueada |
| `422` | Erro de validação, com os erros por campo |
| `429` | Excesso de tentativas de login |

## Testes com Postman

Os testes estão em `docs/postman/`:

| Arquivo | Conteúdo |
|---|---|
| `BrutalCinema-API.postman_collection.json` | 46 requisições em 6 pastas, com dados de teste e verificações automáticas |
| `BrutalCinema-API.postman_environment.json` | Ambiente local, com `base_url = http://localhost:8000` |

### Como importar e rodar no Postman

1. Com a API rodando, recrie os dados de exemplo: `php artisan migrate:fresh --seed`.
2. No Postman, clique em **Import** e selecione os dois arquivos de `docs/postman/`.
3. No canto superior direito, selecione o ambiente **BrutalCinema API - Local**.
4. Clique com o botão direito na coleção **BrutalCinema API**, escolha **Run collection** e depois **Run**.

Rode a coleção inteira, na ordem: os logins guardam os tokens em variáveis da coleção, e os cadastros guardam os IDs usados nas requisições seguintes. Cada requisição confere o código HTTP esperado e o padrão da resposta. A coleção pode ser executada de novo, porque os nomes de sala usam um sufixo com a data e hora.

O Insomnia também importa a coleção, em **Import → From File**. Nele, as verificações automáticas não são executadas, e os tokens devem ser copiados manualmente para as variáveis.

### O que a coleção testa

| Pasta | Casos |
|---|---|
| 1. Autenticação | Login dos 3 perfis, senha errada (401), cadastro (201), cadastro inválido (422), `me`, acesso sem token (401) |
| 2. Filmes | Listar, cadastrar, validação (422), cliente sem permissão (403), consultar, atualizar, inexistente (404), remover |
| 3. Salas | Listar, cadastrar, nome repetido (422), consultar, atualizar, remover |
| 4. Sessões | Cadastrar com término calculado, conflito de horário (409), data passada (422), listar, consultar, atualizar, mapa de assentos |
| 5. Ingressos | Compra com meia-entrada, assento ocupado (409), fora da sala (422), venda no balcão, listagem por perfil, cancelamento, remoções bloqueadas (409) |
| 6. Logout | Logout e uso do token revogado (401) |

## Arquitetura

O projeto usa o MVC do Laravel, sem views: os controllers retornam apenas JSON.

```
app/
├── Http/
│   ├── Controllers/      AuthController, FilmeController, SalaController, SessaoController, IngressoController
│   ├── Middleware/       ExigePerfil (perfil:admin,...) e ExigeContaAtiva
│   └── Requests/         Form Requests com as validações de gravação e atualização
├── Models/               User, Filme, Sala, Sessao, Ingresso (com relacionamentos)
└── Support/RespostaApi.php   padrão único de resposta JSON
bootstrap/app.php         middlewares e tratamento de erros em JSON
database/
├── migrations/           users, filmes, salas, sessoes, ingressos e tokens do Sanctum
└── seeders/              usuários, filmes, salas e sessões de exemplo
lang/pt_BR/validation.php mensagens de validação em português
routes/api.php            rotas exclusivas da API
docs/postman/             coleção e ambiente de testes
```

### Modelo de dados e relacionamentos

- `User` 1:N `Ingresso`
- `Filme` 1:N `Sessao`
- `Sala` 1:N `Sessao`
- `Sessao` N:1 `Filme`, N:1 `Sala`, 1:N `Ingresso`
- `Ingresso` N:1 `Sessao`, N:1 `User`

A senha e o `remember_token` ficam em `#[Hidden]` no model `User` e nunca aparecem nas respostas. A senha é gravada com hash (Bcrypt). As chaves estrangeiras usam `restrictOnDelete`, para não apagar histórico em cascata.

## Regras de negócio e validações

**Filmes**: título 2–150 caracteres; duração 1–600 min; classificação L/10/12/14/16/18; gênero 2–50; ano entre 1888 e o ano atual + 2. Não pode ser desativado com sessão futura, nem removido com sessões. Ao mudar a duração, o término das sessões futuras é recalculado, e a alteração é bloqueada se gerar conflito de horário.

**Salas**: nome único (2–50); 1–26 fileiras (A–Z); 1–50 assentos por fileira; tipo 2D/3D/IMAX. A capacidade é calculada. Não pode ser reduzida abaixo de um assento vendido em sessão futura, nem desativada com sessão futura, nem removida com sessões.

**Sessões**: filme e sala devem existir e estar ativos; início no futuro, no formato `AAAA-MM-DD HH:MM`; preço de 0,01 a 999.999,99; idioma dublado/legendado. O término é calculado: início + duração do filme + 15 min de limpeza. Não pode haver sobreposição de horário na mesma sala. Sessão encerrada ou cancelada não pode ser alterada; com ingressos, não pode trocar de sala nem ser removida.

**Ingressos**: de 1 a 10 assentos no formato `A-5`, sem repetição, dentro dos limites da sala e livres; CPF com 11 dígitos (a máscara é aceita); tipo inteira/meia. O valor é calculado no servidor (meia = 50%). A venda roda em **transação**, e o banco tem `UNIQUE (sessao_id, fileira, numero)`: em compras simultâneas, só uma é gravada, e as demais recebem `409`. Só é possível cancelar antes do início da sessão.

**Usuários**: login com mensagem genérica (não revela se o e-mail existe). Conta desativada não faz login e perde o acesso na hora, mesmo com token já emitido.

## Particularidades e limitações

- Não há rotas para administrar usuários (alterar perfil ou desativar). Contas de funcionário e admin são criadas pelo seeder; a desativação é feita direto no banco (`ativo = 0`).
- Não há rota de atualização (`PUT`) para ingressos: um ingresso é cancelado e vendido de novo.
- Cancelar um ingresso remove o registro, liberando o assento; não há histórico de cancelados.
- Não há testes automatizados em PHP; os testes são feitos pela coleção do Postman.
- As mensagens de validação estão em português apenas para as regras usadas pela API.

Nenhum bug conhecido no momento da entrega.

## Licença

MIT.
