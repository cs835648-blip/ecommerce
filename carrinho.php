<?php
require_once __DIR__ . '/config/helpers.php';

// ---- Ações do carrinho (POST) ----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_validar();
    $acao = $_POST['acao'] ?? '';
    $id   = (int)($_POST['id'] ?? 0);
    $qtd  = max(1, (int)($_POST['qtd'] ?? 1));

    $st = db()->prepare('SELECT id, nome, estoque FROM produtos WHERE id = ? AND ativo = 1');
    $st->execute([$id]);
    $p = $st->fetch();

    if ($acao === 'remover') {
        unset($_SESSION['carrinho'][$id]);
        flash('success', 'Item removido do carrinho.');
    } elseif ($p && in_array($acao, ['adicionar', 'atualizar'], true)) {
        $novaQtd = $acao === 'adicionar' ? ($_SESSION['carrinho'][$id] ?? 0) + $qtd : $qtd;
        if ($novaQtd > (int)$p['estoque']) {
            $novaQtd = (int)$p['estoque'];
            flash('warning', 'Quantidade ajustada ao estoque disponível (' . $p['estoque'] . ').');
        } elseif ($acao === 'adicionar') {
            flash('success', $p['nome'] . ' adicionado ao carrinho.');
        }
        if ($novaQtd > 0) { $_SESSION['carrinho'][$id] = $novaQtd; } else { unset($_SESSION['carrinho'][$id]); }
    }
    redirecionar('carrinho.php');
}

$titulo = 'Carrinho';
require __DIR__ . '/includes/header.php';
$itens = carrinho_itens();
$total = carrinho_total($itens);
?>
<div class="container py-5">
  <h1 class="mb-4">Seu carrinho</h1>
  <?php if (!$itens): ?>
    <div class="box text-center py-5"><p class="mb-3">Seu carrinho está vazio.</p><a href="<?= url('index.php') ?>" class="btn btn-da">Explorar aromas</a></div>
  <?php else: ?>
  <div class="row g-4">
    <div class="col-lg-8">
      <div class="box p-0 table-responsive">
        <table class="table align-middle mb-0">
          <thead><tr><th>Produto</th><th>Preço</th><th style="width:150px">Qtd.</th><th>Subtotal</th><th></th></tr></thead>
          <tbody>
          <?php foreach ($itens as $i): ?>
            <tr>
              <td><div class="d-flex align-items-center gap-3"><img src="<?= imagem_produto($i['imagem']) ?>" width="64" alt=""><a href="<?= url('produto.php?id=' . $i['id']) ?>"><?= e($i['nome']) ?></a></div></td>
              <td><?= money($i['preco']) ?></td>
              <td>
                <form method="post" class="d-flex gap-1"><?= csrf_field() ?>
                  <input type="hidden" name="acao" value="atualizar"><input type="hidden" name="id" value="<?= (int)$i['id'] ?>">
                  <input type="number" name="qtd" value="<?= $i['qtd'] ?>" min="1" max="<?= (int)$i['estoque'] ?>" class="form-control form-control-sm">
                  <button class="btn btn-sm btn-outline-da" title="Atualizar"><i class="bi bi-arrow-repeat"></i></button>
                </form>
                <small class="text-muted">máx. <?= (int)$i['estoque'] ?></small>
              </td>
              <td><strong><?= money($i['subtotal']) ?></strong></td>
              <td>
                <form method="post"><?= csrf_field() ?><input type="hidden" name="acao" value="remover"><input type="hidden" name="id" value="<?= (int)$i['id'] ?>">
                  <button class="btn btn-sm text-danger" title="Remover"><i class="bi bi-trash"></i></button></form>
              </td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
    <div class="col-lg-4">
      <div class="box">
        <h4>Resumo</h4><hr>
        <div class="d-flex justify-content-between"><span>Itens</span><span><?= carrinho_qtd_total() ?></span></div>
        <div class="d-flex justify-content-between fs-5 mt-2"><strong>Total</strong><strong class="preco"><?= money($total) ?></strong></div>
        <a href="<?= url('checkout.php') ?>" class="btn btn-da w-100 mt-4">Finalizar compra</a>
        <a href="<?= url('index.php') ?>" class="btn btn-outline-da w-100 mt-2">Continuar comprando</a>
      </div>
    </div>
  </div>
  <?php endif; ?>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
