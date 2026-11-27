@echo off
REM Cria o repositorio e faz um commit por etapa do projeto.
REM Rode UMA vez, dentro da pasta loja-games (duplo clique ou no terminal do VS Code).
git init
git branch -M main
git add .gitignore .env.example config database
git commit -m "Estrutura inicial: banco de dados, conexao PDO e .env.example"
git add includes cadastro.php login.php logout.php
git commit -m "Autenticacao: cadastro, login e logout com password_hash"
git add index.php produto.php img
git commit -m "Vitrine com busca/filtro e pagina do produto"
git add carrinho.php
git commit -m "Carrinho de compras em sessao"
git add checkout.php
git commit -m "Checkout com baixa de estoque"
git add admin
git commit -m "Painel administrativo: CRUD de produtos e pedidos"
pause
