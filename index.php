<?php
require 'includes/init.php';
$q = trim($_GET['q'] ?? ''); $cat = (int)($_GET['cat'] ?? 0);
$sql = 'SELECT * FROM produtos WHERE ativo = 1'; $par = [];
if ($q !== '') { $sql .= ' AND nome LIKE ?'; $par[] = "%$q%"; }
if ($cat) { $sql .= ' AND categoria_id = ?'; $par[] = $cat; }
$st = $pdo->prepare($sql . ' ORDER BY nome'); $st->execute($par); $prods = $st->fetchAll();
$cats = $pdo->query('SELECT * FROM categorias ORDER BY nome')->fetchAll();
topo(); ?>
<form class="row g-2 mb-4">
  <div class="col-md-3"><select name="cat" class="form-select"><option value="0">Todas as categorias</option>
    <?php foreach ($cats as $c): ?><option value="<?= $c['id'] ?>" <?= $cat == $c['id'] ? 'selected' : '' ?>><?= e($c['nome']) ?></option><?php endforeach; ?>
  </select></div>
  <div class="col-md-6"><input name="q" class="form-control" placeholder="Buscar produto" value="<?= e($q) ?>"></div>
  <div class="col-md-3"><button class="btn btn-primary w-100">Filtrar</button></div>
</form>
<div class="row g-3">
<?php foreach ($prods as $p): ?>
  <div class="col-6 col-md-3"><div class="card h-100"><?= img($p['imagem']) ?>
    <div class="card-body d-flex flex-column"><h6><?= e($p['nome']) ?></h6>
      <p class="fw-bold mb-1"><?= money($p['preco']) ?></p>
      <small class="mb-2 <?= $p['estoque'] > 0 ? 'text-success' : 'text-danger' ?>"><?= $p['estoque'] > 0 ? 'Em estoque' : 'Esgotado' ?></small>
      <a class="btn btn-outline-primary btn-sm mt-auto" href="produto.php?id=<?= $p['id'] ?>">Ver detalhes</a>
    </div></div></div>
<?php endforeach; if (!$prods) echo '<p>Nenhum produto encontrado.</p>'; ?>
</div>
<?php rodape();
