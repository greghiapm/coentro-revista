# Coentro

Revista de gastronomia com vários autores, feita em Laravel. Receitas, restaurantes e reportagens passam por revisão antes de ir ao ar.

Projeto de demonstração. A equipe e os restaurantes são fictícios, e as ilustrações foram geradas para este site por [`tools/pratos.py`](tools/pratos.py).

## O que tem

**Site**
- Receitas com porções ajustáveis, lista de ingredientes para marcar e opção de manter a tela acesa
- Ficha de restaurante com preço, horário e o que pedir
- Páginas de autor, categoria e assunto, e busca que ignora acentos
- Comentários moderados e newsletter com confirmação por e-mail
- SEO: títulos e descrições editáveis, Open Graph, dados estruturados de receita, `sitemap.xml` e RSS

**Painel**
- Fluxo rascunho, revisão, ajustes e publicação, com recados e histórico
- Três funções: autoria, edição e administração
- Publicação agendada no horário de Brasília
- Moderação de comentários, categorias, equipe e lista de inscritos em CSV

## Tecnologia

PHP 8.3, Laravel 13, MySQL 8, Blade, Tailwind CSS, Alpine.js e autenticação baseada no Laravel Breeze. A demonstração on-line usa SQLite, e os testes rodam em SQLite e em MySQL.

## Rodar no computador

```bash
composer install
npm install && npm run build
cp .env.example .env
php artisan key:generate
# crie o banco "coentro" no MySQL e ajuste DB_USERNAME e DB_PASSWORD no .env
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Entre em `/entrar` com `helena@coentro.example` (edição), `jandira@coentro.example` (autoria) ou `rosa@coentro.example` (administração). A senha de exemplo é `coentro-demo`. Troque todas antes de usar em produção.

Os e-mails saem por fila: em produção, mantenha `php artisan queue:work` ativo.

## Testes

```bash
php artisan test
```

## Modo demonstração

Com `DEMO_MODE=true`, o painel abre sem senha, uploads e e-mails ficam desligados, as contas não podem ser alteradas e, na imagem Docker com SQLite, o conteúdo volta ao original a cada hora.

## Publicar

O [`Dockerfile`](Dockerfile) serve em qualquer hospedagem de contêineres. Variáveis mínimas: `APP_KEY`, `APP_URL`, `APP_ENV=production`, `APP_DEBUG=false` e as de banco.
