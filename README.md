# PHP BioLinks

Projeto desenvolvido durante a **Formação PHP** da [Rocketseat](https://rocketseat.com.br), como parte prática do curso.

Uma aplicação de bio links (estilo Linktree) onde cada usuário tem uma página pública com seus links, foto e descrição — acessível via `/{handler}`.

---

## Tecnologias

- **PHP 8.2+**
- **Laravel 12**
- **MySQL**
- **Tailwind CSS v4** + **DaisyUI v5**
- **Vite**

---

## Requisitos

- PHP >= 8.2
- Composer
- Node.js >= 18
- MySQL

> Alternativamente, você pode usar o [Laravel Herd](https://herd.laravel.com) para rodar o projeto sem configurar servidor manualmente.

---

## Instalação

**1. Clone o repositório**

```bash
git clone <url-do-repositório>
cd php-biolinks
```

**2. Instale as dependências PHP**

```bash
composer install
```

**3. Instale as dependências JavaScript**

```bash
npm install
```

**4. Configure o ambiente**

```bash
cp .env.example .env
php artisan key:generate
```

Edite o arquivo `.env` com as credenciais do seu banco de dados:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=biolinks
DB_USERNAME=seu_usuario
DB_PASSWORD=sua_senha
```

**5. Execute as migrations**

```bash
php artisan migrate
```

**6. Crie o link de storage**

```bash
php artisan storage:link
```

---

## Rodando o projeto

Você pode iniciar todos os serviços de uma vez com:

```bash
composer run dev
```

Isso sobe em paralelo:
- Servidor PHP (`php artisan serve`)
- Vite para assets (`npm run dev`)
- Queue worker
- Log watcher (Pail)

Ou, se preferir iniciar separadamente:

```bash
php artisan serve
npm run dev
```

Acesse em: [http://localhost:8000](http://localhost:8000)

---

## Usando com Laravel Herd

Se estiver usando o [Herd](https://herd.laravel.com), basta colocar o projeto na pasta de sites configurada (ex: `~/Herd`) e rodar apenas:

```bash
npm run dev
```

O projeto ficará disponível em `http://php-biolinks.test`.

---

## Funcionalidades

- Cadastro e login de usuários
- Página de perfil com foto, nome e bio
- Criação, edição, remoção e reordenação de links
- Página pública acessível por `/{handler}` (ex: `/@mrstzz`)

---

## Licença

MIT
