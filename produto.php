<?php
require 'includes/init.php';
$st = $pdo->prepare('SELECT p.*, c.nome AS categoria FROM produtos p JOIN categorias c ON c.id = p.categoria_id WHERE p.id = ? AND p.ativo = 1');
$st->execute([(int)($_GET['id'] ?? 0)]); $p = $st->fetch();
if (!$p) { http_response_code(404); exit('Produto não encontrado.'); }
topo($p['nome']); ?>
<div class="row"><div class="col-md-5"><?= img($p['imagem']) ?></div>
<div class="col-md-7">
  <small class="text-muted"><?= e($p['categoria']) ?> · Cód. <?= $p['id'] ?></small>
  <h2><?= e($p['nome']) ?></h2>
  <h3><?= money($p['preco']) ?></h3>
  <p><?= nl2br(e($p['descricao'])) ?></p>
  <?php if ($p['estoque'] > 0): ?>
    <p class="text-success"><?= $p['estoque'] ?> unidades disponíveis</p>
    <form method="post" action="carrinho.php" class="d-flex gap-2">
      <input type="hidden" name="acao" value="add"><input type="hidden" name="id" value="<?= $p['id'] ?>">
      <input type="number" name="qtd" value="1" min="1" max="<?= $p['estoque'] ?>" class="form-control" style="width:90px">
      <button class="btn btn-success">Adicionar ao carrinho</button>
    </form>
  <?php else: ?><p class="text-danger fw-bold">Esgotado</p><?php endif; ?>
</div></div>
<?php rodape();
