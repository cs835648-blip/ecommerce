<?php
$titulo = 'Painel administrativo';
require __DIR__ . '/_topo.php';
$pdo = db();
$nProd   = $pdo->query('SELECT COUNT(*) FROM produtos WHERE ativo = 1')->fetchColumn();
$nPed    = $pdo->query('SELECT COUNT(*) FROM pedidos')->fetchColumn();
$fatur   = $pdo->query('SELECT COALESCE(SUM(total),0) FROM pedidos')->fetchColumn();
$baixo   = $pdo->query('SELECT id, nome, estoque FROM produtos WHERE ativo = 1 AND estoque <= 5 ORDER BY estoque')->fetchAll();
?>
<div class="container py-5">
  <h1 class="mb-4">Painel administrativo</h1>
  <div class="row g-4 mb-4">
    <div class="col-md-4"><div class="box text-center"><div class="text-muted">Produtos ativos</div><div class="display-5"><?= (int)$nProd ?></div></div></div>
    <div class="col-md-4"><div class="box text-center"><div class="text-muted">Pedidos</div><div class="display-5"><?= (int)$nPed ?></div></div></div>
    <div class="col-md-4"><div class="box text-center"><div class="text-muted">Faturamento</div><div class="display-5"><?= money($fatur) ?></div></div></div>
  </div>
  <div class="box">
    <h4>Estoque baixo (5 ou menos)</h4>
    <?php if (!$baixo): ?><p class="mb-0 text-muted">Nenhum produto com estoque baixo.</p><?php endif; ?>
    <ul class="mb-0">
      <?php foreach ($baixo as $b): ?>
        <li><a href="<?= url('admin/produto_form.php?id=' . $b['id']) ?>"><?= e($b['nome']) ?></a> — <strong><?= (int)$b['estoque'] ?></strong> un.</li>
      <?php endforeach; ?>
    </ul>
  </div>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
