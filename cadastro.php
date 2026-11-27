<?php
require_once __DIR__ . '/config/helpers.php';
if (usuario()) { redirecionar('index.php'); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_validar();
    $nome  = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';
    if ($nome === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($senha) < 6) {
        flash('danger', 'Preencha nome, um e-mail válido e senha com no mínimo 6 caracteres.');
    } else {
        $st = db()->prepare('SELECT id FROM usuarios WHERE email = ?');
        $st->execute([$email]);
        if ($st->fetch()) {
            flash('danger', 'Este e-mail já está cadastrado.');
        } else {
            // Perfil SEMPRE "cliente" no cadastro público; senha com password_hash
            $ins = db()->prepare("INSERT INTO usuarios (nome, email, senha_hash, perfil) VALUES (?, ?, ?, 'cliente')");
            $ins->execute([$nome, $email, password_hash($senha, PASSWORD_DEFAULT)]);
            flash('success', 'Conta criada! Faça login para continuar.');
            redirecionar('login.php');
        }
    }
}
$titulo = 'Cadastro';
require __DIR__ . '/includes/header.php';
?>
<div class="container py-5" style="max-width:460px">
  <div class="box">
    <h2 class="text-center mb-4">Criar conta</h2>
    <form method="post"><?= csrf_field() ?>
      <div class="mb-3"><label class="form-label">Nome completo</label><input name="nome" class="form-control" required value="<?= e($_POST['nome'] ?? '') ?>"></div>
      <div class="mb-3"><label class="form-label">E-mail</label><input type="email" name="email" class="form-control" required value="<?= e($_POST['email'] ?? '') ?>"></div>
      <div class="mb-3"><label class="form-label">Senha (mín. 6 caracteres)</label><input type="password" name="senha" class="form-control" minlength="6" required></div>
      <button class="btn btn-da w-100">Cadastrar</button>
    </form>
    <p class="text-center mt-3 mb-0 small">Já tem conta? <a href="<?= url('login.php') ?>">Entrar</a></p>
  </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
