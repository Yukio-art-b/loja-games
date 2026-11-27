<?php
require '../includes/init.php';
exigeAdmin();
$ps = $pdo->query('SELECT p.*, u.nome AS cliente FROM pedidos p JOIN usuarios u ON u.id = p.usuario_id ORDER BY p.id DESC')->fetchAll();
// agrupa os itens pela 1ª coluna (pedido_id)
$itens = $pdo->query('SELECT i.pedido_id, pr.nome, i.quantidade, i.preco_unitario FROM itens_pedido i JOIN produtos pr ON pr.id = i.produto_id')->fetchAll(PDO::FETCH_GROUP);
topo('Pedidos'); ?>
<div class="d-flex justify-content-between mb-3"><h2>Pedidos</h2><a class="btn btn-secondary" href="index.php">Voltar</a></div>
<?php foreach ($ps as $p): ?>
<div class="card mb-3"><div class="card-header d-flex justify-content-between">
  <span>Pedido #<?= $p['id'] ?> · <?= e($p['cliente']) ?> · <?= date('d/m/Y H:i', strtotime($p['data_pedido'])) ?> · <?= e(strtoupper($p['forma_pagamento'])) ?></span>
  <strong><?= money($p['total']) ?></strong></div>
  <ul class="list-group list-group-flush">
  <?php foreach ($itens[$p['id']] ?? [] as $i): ?>
    <li class="list-group-item"><?= e($i['nome']) ?> × <?= $i['quantidade'] ?> (<?= money($i['preco_unitario']) ?> cada)</li>
  <?php endforeach; ?></ul></div>
<?php endforeach; if (!$ps) echo '<p>Nenhum pedido ainda.</p>'; ?>
<?php rodape();
