<?php
require_once __DIR__ . '/../config/helpers.php';
exigir_admin();
$pdo = db();
$id  = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$p   = ['nome' => '', 'descricao' => '', 'preco' => '', 'estoque' => 0, 'categoria_id' => '', 'imagem' => null, 'ativo' => 1];

if ($id) {
    $st = $pdo->prepare('SELECT * FROM produtos WHERE id = ?');
    $st->execute([$id]);
    $p = $st->fetch() ?: null;
    if (!$p) { flash('danger', 'Produto não encontrado.'); redirecionar('admin/produtos.php'); }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_validar();
    $nome    = trim($_POST['nome'] ?? '');
    $desc    = trim($_POST['descricao'] ?? '');
    $preco   = (float)str_replace(',', '.', $_POST['preco'] ?? '0');
    $estoque = max(0, (int)($_POST['estoque'] ?? 0));
    $cat     = (int)($_POST['categoria_id'] ?? 0);
    $ativo   = isset($_POST['ativo']) ? 1 : 0;
    $imagem  = $p['imagem'];
    $erro    = '';

    if ($nome === '' || $desc === '' || $preco <= 0 || !$cat) { $erro = 'Preencha nome, descrição, categoria e um preço maior que zero.'; }

    // Upload opcional de imagem (jpg/png/webp até 2 MB, validado pelo conteúdo real)
    if (!$erro && !empty($_FILES['imagem']['name'])) {
        $f = $_FILES['imagem'];
        $ext = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'][mime_content_type($f['tmp_name'])] ?? null;
        if ($f['error'] !== UPLOAD_ERR_OK || !$ext || $f['size'] > 2 * 1024 * 1024) {
            $erro = 'Imagem inválida. Use JPG, PNG ou WEBP de até 2 MB.';
        } else {
            $imagem = 'up_' . bin2hex(random_bytes(8)) . '.' . $ext;
            move_uploaded_file($f['tmp_name'], __DIR__ . '/../assets/img/produtos/' . $imagem);
        }
    }

    if ($erro) {
        flash('danger', $erro);
        $p = array_merge($p, ['nome' => $nome, 'descricao' => $desc, 'preco' => $_POST['preco'], 'estoque' => $estoque, 'categoria_id' => $cat, 'ativo' => $ativo]);
    } else {
        if ($id) {
            $pdo->prepare('UPDATE produtos SET categoria_id=?, nome=?, descricao=?, preco=?, estoque=?, imagem=?, ativo=? WHERE id=?')
                ->execute([$cat, $nome, $desc, $preco, $estoque, $imagem, $ativo, $id]);
            flash('success', 'Produto atualizado.');
        } else {
            $pdo->prepare('INSERT INTO produtos (categoria_id, nome, descricao, preco, estoque, imagem, ativo) VALUES (?,?,?,?,?,?,?)')
                ->execute([$cat, $nome, $desc, $preco, $estoque, $imagem, $ativo]);
            flash('success', 'Produto cadastrado.');
        }
        redirecionar('admin/produtos.php');
    }
}

$titulo = $id ? 'Editar produto' : 'Novo produto';
require __DIR__ . '/_topo.php';
?>
<div class="container py-5" style="max-width:760px">
  <h1 class="mb-4"><?= e($titulo) ?></h1>
  <form method="post" enctype="multipart/form-data" class="box"><?= csrf_field() ?>
    <input type="hidden" name="id" value="<?= $id ?>">
    <div class="row g-3">
      <div class="col-md-8"><label class="form-label">Nome</label><input name="nome" class="form-control" required value="<?= e($p['nome']) ?>"></div>
      <div class="col-md-4"><label class="form-label">Categoria</label>
        <select name="categoria_id" class="form-select" required>
          <option value="">Selecione...</option>
          <?php foreach ($cats as $c): ?><option value="<?= $c['id'] ?>" <?= (int)$p['categoria_id'] === (int)$c['id'] ? 'selected' : '' ?>><?= e($c['nome']) ?></option><?php endforeach; ?>
        </select></div>
      <div class="col-12"><label class="form-label">Descrição</label><textarea name="descricao" rows="4" class="form-control" required><?= e($p['descricao']) ?></textarea></div>
      <div class="col-md-4"><label class="form-label">Preço (R$)</label><input name="preco" class="form-control" required value="<?= e($p['preco']) ?>" placeholder="59,90"></div>
      <div class="col-md-4"><label class="form-label">Estoque</label><input type="number" min="0" name="estoque" class="form-control" required value="<?= (int)$p['estoque'] ?>"></div>
      <div class="col-md-4 d-flex align-items-end"><div class="form-check"><input type="checkbox" class="form-check-input" name="ativo" id="ativo" <?= $p['ativo'] ? 'checked' : '' ?>><label class="form-check-label" for="ativo">Produto ativo na loja</label></div></div>
      <div class="col-12"><label class="form-label">Imagem (JPG, PNG ou WEBP)</label>
        <?php if ($p['imagem']): ?><div class="mb-2"><img src="<?= imagem_produto($p['imagem']) ?>" width="90" alt=""> <small class="text-muted">Envie outra para trocar.</small></div><?php endif; ?>
        <input type="file" name="imagem" accept=".jpg,.jpeg,.png,.webp" class="form-control"></div>
    </div>
    <div class="mt-4 d-flex gap-2"><button class="btn btn-da">Salvar</button><a href="<?= url('admin/produtos.php') ?>" class="btn btn-outline-da">Cancelar</a></div>
  </form>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
