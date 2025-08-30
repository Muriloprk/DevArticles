# DevArticles

## Sobre DevArticles
O DevArticles é um sistema web desenvolvido em Laravel para cadastro de artigos e desenvolvedores.
Usuários logados podem criar, editar e gerenciar artigos e desenvolvedores, sendo que a relação entre ambos é muitos-para-muitos.
 
## Sobre DevArticles
- Autenticação de usuários (login e cadastro via Jetstream + Livewire).

- CRUD de desenvolvedores (criar, listar, atualizar e deletar).

- CRUD de artigos (criar, listar, atualizar e deletar).

- Relação N:N entre desenvolvedores e artigos.

- Relação 1:N entre usuários e desenvolvedores, e usuários e artigos

## Tecnologias utilizadas

- Frontend: HTML, CSS, Bootstrap

- Backend: PHP 8.2+, Laravel, Livewire, Jetstream

- Gerenciadores: Composer (PHP), Node.js + NPM

- Banco de dados: MySQL (via XAMPP ou outro servidor)

## Pré-requisitos

- PHP 8.2 ou superior

- Composer versão 2.x

- Node.js 20.19+ ou 22.12+

- NPM compatível com a versão do Node

- MySQL rodando localmente (via XAMPP ou outro servidor)

## Instalação e execução  
```bash
# 1. Clonar o repositório
git clone <url-do-repositorio>

# 2. Entrar na pasta do projeto
cd devarticles

# 3. Instalar dependências do PHP
composer install

# 4. Criar o arquivo .env
cp .env.example .env   # ou renomear manualmente

# 5. Gerar a chave da aplicação
php artisan key:generate

# 6. Configurar as credenciais do banco no .env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nome_do_banco
DB_USERNAME=root
DB_PASSWORD=

# 7. Criar banco de dados e rodar as migrations + seeders
php artisan migrate
php artisan db:seed

# 8. Instalar dependências do front-end
npm install

# 9. Compilar os assets visuais
npm run dev

# 10. Subir o servidor local
php artisan serve
```

## Principais pastas e suas funções
DevArticles/<br>
│── app/              # Lógica da aplicação<br>
│── database/         # Migrations, seeders e factories<br>
│── public/           # Arquivos públicos (css, js, imagens)<br>
│── resources/        # Views Blade + componentes Livewire<br>
│── routes/           # Rotas da aplicação<br>
│── .env.example      # Exemplo de configuração<br>
│── composer.json     # Dependências PHP<br>
│── package.json      # Dependências JS

## Credenciais
Após o migrate das tabelas e seeds dos dados, um usuário irá ser cadastrado de forma autimática

- usuario@site.com

- 12345678

## Autor

Murilo Ferreira Muniz.

---