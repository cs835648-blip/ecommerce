# Doce Aroma 🌿 — E-commerce de perfumes de casa e velas aromáticas

Projeto final do 4º bimestre. Stack: **HTML5, CSS3, Bootstrap 5, JavaScript, PHP (PDO) e MySQL/MariaDB**, rodando no **XAMPP**.

## Como rodar
1. Instale e abra o **XAMPP**; inicie **Apache** e **MySQL**.
2. Coloque esta pasta em `C:\xampp\htdocs\doce-aroma` (o nome da pasta deve ser `doce-aroma`).
3. Abra `http://localhost/phpmyadmin` → aba **Importar** → escolha `database/schema.sql` → **Importar**
   (cria o banco `Doce.aroma_db`, as tabelas e 10 produtos de teste).
4. Copie `.env.example` para `.env` (já existe um `.env` padrão do XAMPP: usuário `root`, senha vazia).
5. Acesse `http://localhost/doce-aroma/`.

## Conectar o XAMPP ao VS Code
- Abra a pasta `C:\xampp\htdocs\doce-aroma` no VS Code (*File → Open Folder*). Como o projeto já está dentro do `htdocs`, o Apache serve os arquivos direto: salvou no VS Code, é só atualizar o navegador.
- Extensões úteis: **PHP Intelephense**, **Live Server** (opcional), **GitLens**.
- Dica: no terminal do VS Code (`Ctrl+'`) rode os comandos do Git abaixo.

## Logins de teste
| Perfil  | E-mail               | Senha      |
|---------|----------------------|------------|
| Admin   | admin@docearoma.com  | admin123   |
| Cliente | cliente@teste.com    | cliente123 |

Painel admin: `http://localhost/doce-aroma/admin/` (CRUD de produtos + pedidos). Para alterar os 10 produtos: **Admin → Produtos → ícone de lápis**.

## Requisitos do desafio → onde está
| Requisito | Arquivo |
|---|---|
| Variáveis de ambiente / sem credenciais no código | `config/env.php`, `config/db.php`, `.env`, `.env.example` |
| PDO + Prepared Statements | todo o projeto (nenhuma query concatena variáveis) |
| `password_hash` / `password_verify` | `cadastro.php`, `login.php` |
| Controle de acesso admin (sessão no servidor) | `exigir_admin()` em `config/helpers.php`, `admin/_topo.php` |
| Vitrine, filtro por categoria e busca | `index.php` |
| Página do produto + indicador de estoque | `produto.php` |
| Carrinho em `$_SESSION` (add, alterar, remover, total) | `carrinho.php` |
| Checkout autenticado, pagamento simulado, baixa de estoque (transação) | `checkout.php` |
| CRUD de produtos e listagem de pedidos | `admin/` |
| Modelagem do banco + carga inicial | `database/schema.sql` |
| Segurança extra | CSRF token, `session_regenerate_id`, upload validado, `htmlspecialchars` |

## Versionamento (Git) — histórico com vários commits
```bash
git init
git branch -M main
git add .gitignore .env.example README.md
git commit -m "chore: estrutura inicial, .gitignore e .env.example"
git add database/
git commit -m "feat: modelagem do banco e schema.sql com carga inicial"
git add config/
git commit -m "feat: configuração via .env e conexão PDO"
git add includes/ assets/ index.php produto.php
git commit -m "feat: vitrine, filtros, busca e página de produto"
git add carrinho.php
git commit -m "feat: carrinho de compras na sessão"
git add login.php cadastro.php logout.php
git commit -m "feat: cadastro e login com password_hash"
git add checkout.php pedido_sucesso.php
git commit -m "feat: checkout com pagamento simulado e baixa de estoque"
git add admin/
git commit -m "feat: painel administrativo (CRUD de produtos e pedidos)"
git remote add origin https://github.com/SEU_USUARIO/doce-aroma.git
git push -u origin main
```
> Importante: faça os commits ao longo do desenvolvimento (e, se for em equipe, cada integrante com os seus). O `.env` real **não** vai para o GitHub (está no `.gitignore`).
