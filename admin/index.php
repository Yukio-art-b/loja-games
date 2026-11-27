<?php
require '../includes/init.php';
exigeAdmin();
if ($_SERVER['REQUEST_METHOD'] === 'POST') { // ativar/desativar produto
    $pdo->prepare('UPDATE produtos SET ativo = 1 - ativo WHERE id = ?')->execute([(int)$_POST['id']]);
    header('Location: index.php'); exit;
}
$ps = $pdo->query('SELECT p.*, c.nome AS cat FROM produtos p JOIN categorias c ON c.id = p.categoria_id ORDER BY p.id DESC')->fetchAll();
topo('Admin'); ?>
<div class="d-flex justify-content-between mb-3"><h2>Produtos</h2>
  <div><a class="btn btn-secondary" href="pedidos.php">Ver pedidos</a> <a class="btn btn-primary" href="produto.php">+ Novo produto</a></div></div>
<table class="table table-sm align-middle"><thead><tr><th>ID</th><th>Nome</th><th>Categoria</th><th>Preço</th><th>Estoque</th><th>Status</th><th></th></tr></thead><tbody>
<?php foreach ($ps as $p): ?>
<tr><td><?= $p['id'] ?></td><td><?= e($p['nome']) ?></td><td><?= e($p['cat']) ?></td><td><?= money($p['preco']) ?></td><td><?= $p['estoque'] ?></td>
<td><?= $p['ativo'] ? 'Ativo' : 'Desativado' ?></td>
<td class="d-flex gap-1"><a class="btn btn-sm btn-outline-primary" href="produto.php?id=<?= $p['id'] ?>">Editar</a>
<form method="post"><input type="hidden" name="id" value="<?= $p['id'] ?>"><button class="btn btn-sm btn-outline-danger"><?= $p['ativo'] ? 'Desativar' : 'Reativar' ?></button></form></td></tr>
<?php endforeach; ?></tbody></table>
<?php rodape();
