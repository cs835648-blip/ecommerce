<?php
require_once __DIR__ . '/config/helpers.php';
exigir_login();   // compra restrita a usuários autenticados

$itens = carrinho_itens();
if (!$itens) { flash('warning', 'Seu carrinho está vazio.'); redirecionar('carrinho.php'); }
$total = carrinho_total($itens);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_validar();
    $forma = $_POST['forma_pagamento'] ?? '';
    if (!in_array($forma, ['PIX', 'Boleto', 'Cartao'], true)) {
        flash('danger', 'Selecione uma forma de pagamento.');
        redirecionar('checkout.php');
    }

    $pdo = db();
    try {
        $pdo->beginTransaction();
        $pedido_total = 0;
        $linhas = [];
        // Trava as linhas e confere o estoque real no momento da compra
        $sel = $pdo->prepare('SELECT id, nome, preco, estoque FROM produtos WHERE id = ? AND ativo = 1 FOR UPDATE');
        foreach ($_SESSION['carrinho'] as $id => $qtd) {
            $sel->execute([(int)$id]);
            $p = $sel->fetch();
            if (!$p || $p['estoque'] < $qtd) {
                throw new RuntimeException('Estoque insuficiente para "' . ($p['nome'] ?? 'produto indisponível') . '". Ajuste o carrinho.');
            }
            $linhas[] = [$p, (int)$qtd];
            $pedido_total += $p['preco'] * $qtd;
        }
        $pdo->prepare('INSERT INTO pedidos (usuario_id, forma_pagamento, total, status) VALUES (?, ?, ?, ?)')
            ->execute([usuario()['id'], $forma, $pedido_total, 'Pago']);
        $pedido_id = (int)$pdo->lastInsertId();

        $insItem = $pdo->prepare('INSERT INTO itens_pedido (pedido_id, produto_id, quantidade, preco_unitario) VALUES (?, ?, ?, ?)');
        $baixa   = $pdo->prepare('UPDATE produtos SET estoque = estoque - ? WHERE id = ? AND estoque >= ?');
        foreach ($linhas as [$p, $qtd]) {
            $insItem->execute([$pedido_id, $p['id'], $qtd, $p['preco']]);   // preço congelado
            $baixa->execute([$qtd, $p['id'], $qtd]);                          // baixa de estoque
        }
        $pdo->commit();
        unset($_SESSION['carrinho']);                                         // limpa o carrinho
        redirecionar('pedido_sucesso.php?id=' . $pedido_id);
    } catch (RuntimeException $ex) {
        $pdo->rollBack();
        flash('danger', $ex->getMessage());
        redirecionar('carrinho.php');
    } catch (Throwable $ex) {
        if ($pdo->inTransaction()) { $pdo->rollBack(); }
        flash('danger', 'Não foi possível finalizar o pedido. Tente novamente.');
        redirecionar('checkout.php');
    }
}

$titulo = 'Finalizar compra';
require __DIR__ . '/includes/header.php';
?>
<div class="container py-5">
  <h1 class="mb-4">Finalizar compra</h1>
  <form method="post" class="row g-4"><?= csrf_field() ?>
    <div class="col-lg-7">
      <div class="box">
        <h4 class="mb-3">Forma de pagamento <small class="text-muted fs-6">(simulação)</small></h4>
        <label class="pay-opt mb-2"><input type="radio" class="form-check-input me-2" name="forma_pagamento" value="PIX" required><i class="bi bi-qr-code"></i> PIX</label>
        <label class="pay-opt mb-2"><input type="radio" class="form-check-input me-2" name="forma_pagamento" value="Boleto"><i class="bi bi-upc-scan"></i> Boleto bancário</label>
        <label class="pay-opt mb-3"><input type="radio" class="form-check-input me-2" name="forma_pagamento" value="Cartao"><i class="bi bi-credit-card"></i> Cartão de crédito</label>
        <div id="info-PIX" class="pay-info d-none alert alert-light border">Um código PIX fictício será gerado e o pagamento confirmado na hora.</div>
        <div id="info-Boleto" class="pay-info d-none alert alert-light border">Um boleto fictício será gerado e confirmado imediatamente.</div>
        <div id="info-Cartao" class="pay-info d-none alert alert-light border">Pagamento em cartão simulado: nenhum dado real é necessário.</div>
      </div>
    </div>
    <div class="col-lg-5">
      <div class="box">
        <h4>Seu pedido</h4><hr>
        <?php foreach ($itens as $i): ?>
          <div class="d-flex justify-content-between small mb-2"><span><?= $i['qtd'] ?>× <?= e($i['nome']) ?></span><span><?= money($i['subtotal']) ?></span></div>
        <?php endforeach; ?>
        <hr><div class="d-flex justify-content-between fs-5"><strong>Total</strong><strong class="preco"><?= money($total) ?></strong></div>
        <button class="btn btn-da w-100 mt-4">Confirmar pagamento</button>
      </div>
    </div>
  </form>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
