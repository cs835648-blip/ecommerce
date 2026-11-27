<?php
require_once __DIR__ . '/config/helpers.php';
exigir_login();
$st = db()->prepare('SELECT * FROM pedidos WHERE id = ? AND usuario_id = ?');
$st->execute([(int)($_GET['id'] ?? 0), usuario()['id']]);
$pedido = $st->fetch();
if (!$pedido) { redirecionar('index.php'); }
$it = db()->prepare('SELECT i.*, p.nome FROM itens_pedido i JOIN produtos p ON p.id = i.produto_id WHERE i.pedido_id = ?');
$it->execute([$pedido['id']]);
$itens = $it->fetchAll();
$titulo = 'Pedido confirmado';
require __DIR__ . '/includes/header.php';
?>
<div class="container py-5" style="max-width:640px">
  <div class="box text-center">
    <i class="bi bi-check-circle" style="font-size:3.5rem;color:var(--verde-600)"></i>
    <h1 class="mt-2">Pedido confirmado!</h1>
    <p>Obrigada pela compra. Pedido <strong>#<?= (int)$pedido['id'] ?></strong> pago via <strong><?= e($pedido['forma_pagamento'] === 'Cartao' ? 'Cartão' : $pedido['forma_pagamento']) ?></strong>.</p>
    <table class="table text-start">
      <thead><tr><th>Item</th><th>Qtd.</th><th>Unit.</th><th>Subtotal</th></tr></thead>
      <tbody>
      <?php foreach ($itens as $i): ?>
        <tr><td><?= e($i['nome']) ?></td><td><?= $i['quantidade'] ?></td><td><?= money($i['preco_unitario']) ?></td><td><?= money($i['quantidade'] * $i['preco_unitario']) ?></td></tr>
      <?php endforeach; ?>
      </tbody>
      <tfoot><tr><th colspan="3" class="text-end">Total</th><th><?= money($pedido['total']) ?></th></tr></tfoot>
    </table>
    <a href="<?= url('index.php') ?>" class="btn btn-da">Voltar à loja</a>
  </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
