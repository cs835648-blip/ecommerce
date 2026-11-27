<?php
$titulo = 'Aromas para o seu lar';
require __DIR__ . '/includes/header.php';

$busca = trim($_GET['q'] ?? '');
$cat   = (int)($_GET['cat'] ?? 0);

// Filtro dinâmico com prepared statements
$sql    = 'SELECT p.*, c.nome AS categoria FROM produtos p JOIN categorias c ON c.id = p.categoria_id WHERE p.ativo = 1';
$params = [];
if ($cat > 0)       { $sql .= ' AND p.categoria_id = ?'; $params[] = $cat; }
if ($busca !== '')  { $sql .= ' AND (p.nome LIKE ? OR p.descricao LIKE ?)'; $params[] = "%$busca%"; $params[] = "%$busca%"; }
$sql .= ' ORDER BY p.id DESC';
$st = db()->prepare($sql);
$st->execute($params);
$produtos = $st->fetchAll();
?>
<?php if (!$busca && !$cat): ?>
<section class="hero">
  <div class="container position-relative">
    <div class="eyebrow mb-3">Perfumaria de ambientes</div>
    <h1 class="mb-3">O cheirinho de casa que abraça</h1>
    <p class="mb-4">Perfumes de casa, velas aromáticas e difusores com notas de folhas, ervas e flores, para transformar cada cômodo em um refúgio verde.</p>
    <a href="#catalogo" class="btn btn-light rounded-0 px-4 py-2 text-uppercase" style="letter-spacing:.08em;font-size:.85rem;">Conhecer coleção</a>
  </div>
</section>
<?php endif; ?>

<section class="container py-5" id="catalogo">
  <div class="secao-titulo"><h2>Nossa coleção</h2><div class="linha"></div></div>
  <div class="text-center mb-4">
    <a class="pill <?= !$cat ? 'ativo' : '' ?>" href="<?= url('index.php#catalogo') ?>">Todos</a>
    <?php foreach ($cats as $c): ?>
      <a class="pill <?= $cat === (int)$c['id'] ? 'ativo' : '' ?>" href="<?= url('index.php?cat=' . $c['id'] . '#catalogo') ?>"><?= e($c['nome']) ?></a>
    <?php endforeach; ?>
  </div>
  <?php if ($busca): ?><p class="text-center text-muted">Resultados para "<strong><?= e($busca) ?></strong>" — <?= count($produtos) ?> encontrado(s)</p><?php endif; ?>

  <?php if (!$produtos): ?>
    <p class="text-center py-5">Nenhum produto encontrado. <a href="<?= url('index.php') ?>">Ver todos</a></p>
  <?php endif; ?>
  <div class="row g-4">
    <?php foreach ($produtos as $p): ?>
    <div class="col-6 col-md-4 col-lg-3">
      <div class="card card-prod position-relative">
        <?php if ($p['estoque'] < 1): ?><span class="tag-esgotado">Esgotado</span><?php endif; ?>
        <a href="<?= url('produto.php?id=' . $p['id']) ?>"><img src="<?= imagem_produto($p['imagem']) ?>" alt="<?= e($p['nome']) ?>"></a>
        <div class="card-body text-center">
          <div class="cat mb-1"><?= e($p['categoria']) ?></div>
          <a class="nome" href="<?= url('produto.php?id=' . $p['id']) ?>"><?= e($p['nome']) ?></a>
          <div class="preco my-2"><?= money($p['preco']) ?></div>
          <a href="<?= url('produto.php?id=' . $p['id']) ?>" class="btn btn-outline-da btn-sm">Ver detalhes</a>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
