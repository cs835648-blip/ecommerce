<?php
require_once __DIR__ . '/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_start();
}

/* ---------- Utilidades ---------- */
function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function money($v): string { return 'R$ ' . number_format((float)$v, 2, ',', '.'); }
function url(string $path = ''): string { return rtrim(env('APP_URL', ''), '/') . '/' . ltrim($path, '/'); }
function redirecionar(string $path): void { header('Location: ' . url($path)); exit; }

function flash(string $tipo, string $msg): void { $_SESSION['flash'][] = [$tipo, $msg]; }
function pegar_flash(): array { $f = $_SESSION['flash'] ?? []; unset($_SESSION['flash']); return $f; }

function imagem_produto(?string $img): string
{
    return url('assets/img/produtos/' . ($img ?: 'sem-imagem.svg'));
}

/* ---------- CSRF ---------- */
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) { $_SESSION['csrf'] = bin2hex(random_bytes(32)); }
    return $_SESSION['csrf'];
}
function csrf_field(): string { return '<input type="hidden" name="csrf" value="' . csrf_token() . '">'; }
function csrf_validar(): void
{
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(419);
        exit('Sessão expirada. Volte e tente novamente.');
    }
}

/* ---------- Autenticação e controle de acesso ---------- */
function usuario(): ?array { return $_SESSION['usuario'] ?? null; }
function eh_admin(): bool { return (usuario()['perfil'] ?? '') === 'admin'; }

function exigir_login(): void
{
    if (!usuario()) {
        flash('warning', 'Faça login para continuar.');
        redirecionar('login.php?voltar=' . urlencode(basename($_SERVER['SCRIPT_NAME'])));
    }
}
function exigir_admin(): void
{
    if (!usuario() || !eh_admin()) {
        http_response_code(403);
        flash('danger', 'Acesso restrito a administradores.');
        redirecionar('login.php');
    }
}

/* ---------- Carrinho ($_SESSION['carrinho'] = [produto_id => quantidade]) ---------- */
function carrinho_qtd_total(): int { return array_sum($_SESSION['carrinho'] ?? []); }

function carrinho_itens(): array
{
    $carrinho = $_SESSION['carrinho'] ?? [];
    if (!$carrinho) { return []; }
    $ids = array_keys($carrinho);
    $in  = implode(',', array_fill(0, count($ids), '?'));
    $st  = db()->prepare("SELECT * FROM produtos WHERE ativo = 1 AND id IN ($in)");
    $st->execute($ids);
    $itens = [];
    foreach ($st->fetchAll() as $p) {
        $p['qtd']      = (int)$carrinho[$p['id']];
        $p['subtotal'] = $p['qtd'] * $p['preco'];
        $itens[]       = $p;
    }
    return $itens;
}
function carrinho_total(array $itens): float { return array_sum(array_column($itens, 'subtotal')); }
