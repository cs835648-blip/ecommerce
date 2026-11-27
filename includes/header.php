<?php
require_once __DIR__ . '/../config/helpers.php';
$titulo = $titulo ?? 'Doce Aroma';
$cats   = db()->query('SELECT id, nome FROM categorias ORDER BY nome')->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($titulo) ?> | Doce Aroma</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500&family=Jost:wght@300;400;500&display=swap" rel="stylesheet">
  <link href="<?= url('assets/css/style.css') ?>" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-da sticky-top">
  <div class="container">
    <a class="brand" href="<?= url('index.php') ?>">Doce <span>Aroma</span></a>
    <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
      <i class="bi bi-list text-white fs-2"></i>
    </button>
    <div class="collapse navbar-collapse" id="menu">
      <ul class="navbar-nav me-auto ms-lg-4">
        <li class="nav-item"><a class="nav-link" href="<?= url('index.php') ?>">Início</a></li>
        <?php foreach ($cats as $c): ?>
          <li class="nav-item"><a class="nav-link" href="<?= url('index.php?cat=' . $c['id'] . '#catalogo') ?>"><?= e($c['nome']) ?></a></li>
        <?php endforeach; ?>
      </ul>
      <form class="d-flex me-lg-3 my-2 my-lg-0" action="<?= url('index.php#catalogo') ?>" method="get">
        <input class="form-control form-control-sm" type="search" name="q" placeholder="Buscar aroma..." value="<?= e($_GET['q'] ?? '') ?>">
        <button class="btn btn-sm btn-outline-light ms-1 rounded-0"><i class="bi bi-search"></i></button>
      </form>
      <ul class="navbar-nav align-items-lg-center">
        <?php if (usuario()): ?>
          <?php if (eh_admin()): ?><li class="nav-item"><a class="nav-link" href="<?= url('admin/index.php') ?>"><i class="bi bi-gear"></i> Admin</a></li><?php endif; ?>
          <li class="nav-item"><span class="nav-link">Olá, <?= e(explode(' ', usuario()['nome'])[0]) ?></span></li>
          <li class="nav-item"><a class="nav-link" href="<?= url('logout.php') ?>">Sair</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="<?= url('login.php') ?>">Entrar</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= url('cadastro.php') ?>">Cadastrar</a></li>
        <?php endif; ?>
        <li class="nav-item"><a class="nav-link" href="<?= url('carrinho.php') ?>"><i class="bi bi-bag"></i> <span class="badge badge-cart rounded-0"><?= carrinho_qtd_total() ?></span></a></li>
      </ul>
    </div>
  </div>
</nav>
<main>
<div class="container mt-3">
  <?php foreach (pegar_flash() as [$tipo, $msg]): ?>
    <div class="alert alert-<?= e($tipo) ?> alert-auto rounded-0"><?= e($msg) ?></div>
  <?php endforeach; ?>
</div>
