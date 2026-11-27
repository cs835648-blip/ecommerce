<?php
require_once __DIR__ . '/config/helpers.php';
$st = db()->prepare('SELECT p.*, c.nome AS categoria FROM produtos p JOIN categorias c ON c.id = p.categoria_id WHERE p.id = ? AND p.ativo = 1');
$st->execute([(int)($_GET['id'] ?? 0)]);
$p = $st->fetch();
if (!$p) { http_response_code(404); flash('warning', 'Produto não encontrado.'); redirecionar('index.php'); }

$titulo = $p['nome'];
require __DIR__ . '/includes/header.php';
$estoque = (int)$p['estoque'];
?>
<div class="container py-5">
  <nav class="mb-4 small"><a href="<?= url('index.php') ?>">Início</a> / <?= e($p['categoria']) ?> / <?= e($p['nome']) ?></nav>
  <div class="row g-5 align-items-center">
    <div class="col-md-6"><img class="img-fluid shadow-sm" src="<?= imagem_produto($p['imagem']) ?>" alt="<?= e($p['nome']) ?>"></div>
    <div class="col-md-6">
      <div class="text-uppercase small" style="letter-spacing:.2em;color:var(--dourado)"><?= e($p['categoria']) ?></div>
      <h1 class="display-5 mb-1"><?= e($p['nome']) ?></h1>
      <small class="text-muted">Código #<?= (int)$p['id'] ?></small>
      <div class="preco fs-3 my-3"><?= money($p['preco']) ?> <small class="text-muted fs-6">/ unidade</small></div>
      <p class="mb-4"><?= nl2br(e($p['descricao'])) ?></p>

      <?php if ($estoque > 0): ?>
        <p><span class="badge bg-success rounded-0"><i class="bi bi-check-circle"></i> Em estoque</span>
           <small class="text-muted ms-2"><?= $estoque <= 5 ? "Apenas $estoque unidades!" : "$estoque unidades disponíveis" ?></small></p>
        <form action="<?= url('carrinho.php') ?>" method="post" class="d-flex gap-2" style="max-width:340px">
          <?= csrf_field() ?>
          <input type="hidden" name="acao" value="adicionar">
          <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
          <input type="number" name="qtd" value="1" min="1" max="<?= $estoque ?>" class="form-control" style="width:90px">
          <button class="btn btn-da flex-grow-1"><i class="bi bi-bag-plus"></i> Adicionar</button>
        </form>
      <?php else: ?>
        <p><span class="badge bg-secondary rounded-0">Indisponível</span> Produto esgotado no momento.</p>
      <?php endif; ?>
    </div>
  </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
