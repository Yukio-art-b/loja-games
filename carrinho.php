<?php
require 'includes/init.php';
$c = &$_SESSION['carrinho']; $c = $c ?? []; // carrinho: [id_produto => quantidade]
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0); $a = $_POST['acao'] ?? '';
    $st = $pdo->prepare('SELECT estoque FROM produtos WHERE id = ? AND ativo = 1'); $st->execute([$id]);
    $est = $st->fetchColumn();
    if ($est === false || $a === 'del') { unset($c[$id]); }
    else {
        $q = (int)($_POST['qtd'] ?? 1);
        $novo = ($a === 'add') ? ($c[$id] ?? 0) + max(1, $q) : $q;
        $c[$id] = min($novo, (int)$est); // nunca passa do estoque
        if ($c[$id] <= 0) unset($c[$id]);
    }
    header('Location: ' . BASE . '/carrinho.php'); exit;
}
$rows = [];
if ($c) {
    $in = implode(',', array_fill(0, count($c), '?'));
    $st = $pdo->prepare("SELECT * FROM produtos WHERE id IN ($in)"); $st->execute(array_keys($c)); $rows = $st->fetchAll();
}
$total = 0;
topo('Carrinho'); ?>
<h2>Seu carrinho</h2>
<?php if (!$rows): ?><p>Carrinho vazio. <a href="index.php">Ver produtos</a></p><?php else: ?>
<table class="table align-middle"><thead><tr><th>Produto</th><th>Preço</th><th>Qtd</th><th>Subtotal</th><th></th></tr></thead><tbody>
<?php foreach ($rows as $p): $q = $c[$p['id']]; $sub = $p['preco'] * $q; $total += $sub; ?>
<tr><td><?= e($p['nome']) ?></td><td><?= money($p['preco']) ?></td>
<td><form method="post" class="d-flex gap-1"><input type="hidden" name="acao" value="upd"><input type="hidden" name="id" value="<?= $p['id'] ?>">
  <input type="number" name="qtd" value="<?= $q ?>" min="1" max="<?= $p['estoque'] ?>" class="form-control form-control-sm" style="width:80px">
  <button class="btn btn-sm btn-outline-primary">Atualizar</button></form></td>
<td><?= money($sub) ?></td>
<td><form method="post"><input type="hidden" name="acao" value="del"><input type="hidden" name="id" value="<?= $p['id'] ?>"><button class="btn btn-sm btn-outline-danger">Remover</button></form></td></tr>
<?php endforeach; ?></tbody></table>
<h4>Total: <?= money($total) ?></h4>
<a class="btn btn-secondary" href="index.php">Continuar comprando</a>
<a class="btn btn-success" href="checkout.php">Finalizar compra</a>
<?php endif; rodape();
