<?php
$titulo = 'Pedidos';
require __DIR__ . '/_topo.php';
$pedidos = db()->query('SELECT pe.*, u.nome, u.email FROM pedidos pe JOIN usuarios u ON u.id = pe.usuario_id ORDER BY pe.id DESC')->fetchAll();
$itSt = db()->prepare('SELECT i.*, p.nome FROM itens_pedido i JOIN produtos p ON p.id = i.produto_id WHERE i.pedido_id = ?');
?>
<div class="container py-5">
  <h1 class="mb-4">Pedidos realizados</h1>
  <?php if (!$pedidos): ?><div class="box">Nenhum pedido ainda.</div><?php endif; ?>
  <div class="accordion" id="acc">
  <?php foreach ($pedidos as $pe): $itSt->execute([$pe['id']]); $itens = $itSt->fetchAll(); ?>
    <div class="accordion-item rounded-0">
      <h2 class="accordion-header">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#p<?= $pe['id'] ?>">
          <span class="me-3"><strong>#<?= $pe['id'] ?></strong></span>
          <span class="me-3"><?= e($pe['nome']) ?></span>
          <span class="me-3 text-muted small"><?= date('d/m/Y H:i', strtotime($pe['data_pedido'])) ?></span>
          <span class="me-3 badge bg-success rounded-0"><?= e($pe['forma_pagamento'] === 'Cartao' ? 'Cartão' : $pe['forma_pagamento']) ?></span>
          <strong class="ms-auto me-3"><?= money($pe['total']) ?></strong>
        </button>
      </h2>
      <div id="p<?= $pe['id'] ?>" class="accordion-collapse collapse" data-bs-parent="#acc">
        <div class="accordion-body">
          <p class="small text-muted mb-2">Cliente: <?= e($pe['nome']) ?> (<?= e($pe['email']) ?>) — Status: <?= e($pe['status']) ?></p>
          <table class="table table-sm mb-0">
            <thead><tr><th>Produto</th><th>Qtd.</th><th>Preço unit.</th><th>Subtotal</th></tr></thead>
            <tbody><?php foreach ($itens as $i): ?>
              <tr><td><?= e($i['nome']) ?></td><td><?= $i['quantidade'] ?></td><td><?= money($i['preco_unitario']) ?></td><td><?= money($i['quantidade'] * $i['preco_unitario']) ?></td></tr>
            <?php endforeach; ?></tbody>
          </table>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
  </div>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
