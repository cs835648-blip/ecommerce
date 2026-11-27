<?php
$titulo = 'Produtos';
require __DIR__ . '/_topo.php';
$prods = db()->query('SELECT p.*, c.nome AS categoria FROM produtos p JOIN categorias c ON c.id = p.categoria_id ORDER BY p.id DESC')->fetchAll();
?>
<div class="container py-5">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="mb-0">Produtos</h1>
    <a href="<?= url('admin/produto_form.php') ?>" class="btn btn-da"><i class="bi bi-plus-lg"></i> Novo produto</a>
  </div>
  <div class="box p-0 table-responsive">
    <table class="table align-middle mb-0">
      <thead><tr><th></th><th>Nome</th><th>Categoria</th><th>Preço</th><th>Estoque</th><th>Status</th><th class="text-end">Ações</th></tr></thead>
      <tbody>
      <?php foreach ($prods as $p): ?>
        <tr class="<?= $p['ativo'] ? '' : 'text-muted' ?>">
          <td><img src="<?= imagem_produto($p['imagem']) ?>" width="48" alt=""></td>
          <td><?= e($p['nome']) ?></td>
          <td><?= e($p['categoria']) ?></td>
          <td><?= money($p['preco']) ?></td>
          <td><?= (int)$p['estoque'] ?></td>
          <td><?= $p['ativo'] ? '<span class="badge bg-success rounded-0">Ativo</span>' : '<span class="badge bg-secondary rounded-0">Inativo</span>' ?></td>
          <td class="text-end text-nowrap">
            <a class="btn btn-sm btn-outline-da" href="<?= url('admin/produto_form.php?id=' . $p['id']) ?>"><i class="bi bi-pencil"></i></a>
            <form method="post" action="<?= url('admin/produto_acao.php') ?>" class="d-inline"><?= csrf_field() ?>
              <input type="hidden" name="id" value="<?= (int)$p['id'] ?>"><input type="hidden" name="acao" value="alternar">
              <button class="btn btn-sm btn-outline-secondary" title="<?= $p['ativo'] ? 'Desativar' : 'Ativar' ?>"><i class="bi bi-<?= $p['ativo'] ? 'eye-slash' : 'eye' ?>"></i></button>
            </form>
            <form method="post" action="<?= url('admin/produto_acao.php') ?>" class="d-inline" data-confirma="Excluir este produto definitivamente?"><?= csrf_field() ?>
              <input type="hidden" name="id" value="<?= (int)$p['id'] ?>"><input type="hidden" name="acao" value="excluir">
              <button class="btn btn-sm btn-outline-danger" title="Excluir"><i class="bi bi-trash"></i></button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
