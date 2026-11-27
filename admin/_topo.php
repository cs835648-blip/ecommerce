<?php
// Incluído no início de TODA página do admin: bloqueia quem não for administrador
require_once __DIR__ . '/../config/helpers.php';
exigir_admin();
require __DIR__ . '/../includes/header.php';
$pagina = basename($_SERVER['SCRIPT_NAME']);
?>
<div class="subnav-admin">
  <div class="container">
    <a class="<?= $pagina === 'index.php' ? 'ativo' : '' ?>" href="<?= url('admin/index.php') ?>"><i class="bi bi-speedometer2"></i> Painel</a>
    <a class="<?= in_array($pagina, ['produtos.php', 'produto_form.php']) ? 'ativo' : '' ?>" href="<?= url('admin/produtos.php') ?>"><i class="bi bi-box-seam"></i> Produtos</a>
    <a class="<?= $pagina === 'pedidos.php' ? 'ativo' : '' ?>" href="<?= url('admin/pedidos.php') ?>"><i class="bi bi-receipt"></i> Pedidos</a>
  </div>
</div>
