<?php
require 'includes/init.php';
exigeLogin(); // compra só para usuários autenticados
$c = $_SESSION['carrinho'] ?? [];
if (!$c) { header('Location: ' . BASE . '/carrinho.php'); exit; }
$erro = ''; $feito = false; $pid = 0; $total = 0; $metodo = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $metodo = $_POST['metodo'] ?? '';
    if (!in_array($metodo, ['pix', 'boleto', 'cartao'], true)) { $erro = 'Escolha a forma de pagamento.'; }
    else try {
        $pdo->beginTransaction(); // tudo ou nada
        $sel = $pdo->prepare('SELECT * FROM produtos WHERE id = ? AND ativo = 1 FOR UPDATE');
        $linhas = [];
        foreach ($c as $id => $q) {
            $sel->execute([$id]); $p = $sel->fetch();
            if (!$p || $p['estoque'] < $q) throw new Exception('Estoque insuficiente para um item. Revise o carrinho.');
            $total += $p['preco'] * $q; $linhas[] = [$id, $q, $p['preco']];
        }
        $pdo->prepare('INSERT INTO pedidos (usuario_id, forma_pagamento, total) VALUES (?, ?, ?)')
            ->execute([$_SESSION['user']['id'], $metodo, $total]);
        $pid = $pdo->lastInsertId();
        $ins = $pdo->prepare('INSERT INTO itens_pedido (pedido_id, produto_id, quantidade, preco_unitario) VALUES (?, ?, ?, ?)');
        $upd = $pdo->prepare('UPDATE produtos SET estoque = estoque - ? WHERE id = ?');
        foreach ($linhas as [$id, $q, $preco]) { $ins->execute([$pid, $id, $q, $preco]); $upd->execute([$q, $id]); }
        $pdo->commit();
        unset($_SESSION['carrinho']); $feito = true;
    } catch (Exception $ex) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        $erro = $ex instanceof PDOException ? 'Erro ao finalizar o pedido.' : $ex->getMessage();
    }
}
topo('Checkout');
if ($feito): ?>
  <div class="alert alert-success"><h4>Pagamento confirmado! 🎉</h4>
  Pedido #<?= $pid ?> · <?= money($total) ?> · <?= e(strtoupper($metodo)) ?></div>
  <a href="index.php" class="btn btn-primary">Voltar à loja</a>
<?php else:
  $in = implode(',', array_fill(0, count($c), '?'));
  $st = $pdo->prepare("SELECT * FROM produtos WHERE id IN ($in)"); $st->execute(array_keys($c)); $rows = $st->fetchAll(); $soma = 0; ?>
  <h2>Checkout</h2>
  <?php if ($erro): ?><div class="alert alert-danger"><?= e($erro) ?></div><?php endif; ?>
  <ul class="list-group mb-3">
  <?php foreach ($rows as $p): $s = $p['preco'] * $c[$p['id']]; $soma += $s; ?>
    <li class="list-group-item d-flex justify-content-between"><span><?= e($p['nome']) ?> × <?= $c[$p['id']] ?></span><span><?= money($s) ?></span></li>
  <?php endforeach; ?>
    <li class="list-group-item d-flex justify-content-between fw-bold"><span>Total</span><span><?= money($soma) ?></span></li>
  </ul>
  <form method="post">
    <p class="mb-1">Forma de pagamento (simulação):</p>
    <?php foreach (['pix' => 'PIX', 'boleto' => 'Boleto', 'cartao' => 'Cartão'] as $k => $v): ?>
      <div class="form-check"><input class="form-check-input" type="radio" name="metodo" value="<?= $k ?>" id="m<?= $k ?>"><label class="form-check-label" for="m<?= $k ?>"><?= $v ?></label></div>
    <?php endforeach; ?>
    <button class="btn btn-success mt-3">Confirmar pagamento</button>
  </form>
<?php endif; rodape();
