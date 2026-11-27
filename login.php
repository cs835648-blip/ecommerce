<?php
require_once __DIR__ . '/config/helpers.php';
if (usuario()) { redirecionar('index.php'); }

// Só aceita redirecionamento para páginas locais simples (ex.: checkout.php)
$voltar = preg_match('/^[a-z_]+\.php$/', $_GET['voltar'] ?? $_POST['voltar'] ?? '') ? ($_GET['voltar'] ?? $_POST['voltar']) : 'index.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_validar();
    $st = db()->prepare('SELECT id, nome, email, senha_hash, perfil FROM usuarios WHERE email = ?');
    $st->execute([trim($_POST['email'] ?? '')]);
    $u = $st->fetch();
    if ($u && password_verify($_POST['senha'] ?? '', $u['senha_hash'])) {
        session_regenerate_id(true);
        unset($u['senha_hash']);
        $_SESSION['usuario'] = $u;
        flash('success', 'Bem-vindo(a), ' . $u['nome'] . '!');
        redirecionar($u['perfil'] === 'admin' && $voltar === 'index.php' ? 'admin/index.php' : $voltar);
    }
    flash('danger', 'E-mail ou senha incorretos.');
}
$titulo = 'Entrar';
require __DIR__ . '/includes/header.php';
?>
<div class="container py-5" style="max-width:460px">
  <div class="box">
    <h2 class="text-center mb-4">Entrar</h2>
    <form method="post"><?= csrf_field() ?>
      <input type="hidden" name="voltar" value="<?= e($voltar) ?>">
      <div class="mb-3"><label class="form-label">E-mail</label><input type="email" name="email" class="form-control" required></div>
      <div class="mb-3"><label class="form-label">Senha</label><input type="password" name="senha" class="form-control" required></div>
      <button class="btn btn-da w-100">Entrar</button>
    </form>
    <p class="text-center mt-3 mb-0 small">Ainda não tem conta? <a href="<?= url('cadastro.php') ?>">Cadastre-se</a></p>
  </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
