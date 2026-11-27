<?php
require '../includes/init.php';
exigeAdmin();
$id = (int)($_GET['id'] ?? 0);
$p = ['nome' => '', 'descricao' => '', 'preco' => '', 'estoque' => 0, 'imagem' => 'img/', 'categoria_id' => 0];
if ($id) { $st = $pdo->prepare('SELECT * FROM produtos WHERE id = ?'); $st->execute([$id]); $p = $st->fetch() ?: exit('Produto não encontrado.'); }
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $d = [(int)$_POST['categoria_id'], trim($_POST['nome']), trim($_POST['descricao']), max(0, (float)str_replace(',', '.', $_POST['preco'])), max(0, (int)$_POST['estoque']), trim($_POST['imagem'])];
    if ($id) $pdo->prepare('UPDATE produtos SET categoria_id=?, nome=?, descricao=?, preco=?, estoque=?, imagem=? WHERE id=?')->execute([...$d, $id]);
    else $pdo->prepare('INSERT INTO produtos (categoria_id, nome, descricao, preco, estoque, imagem) VALUES (?, ?, ?, ?, ?, ?)')->execute($d);
    header('Location: index.php'); exit;
}
$cats = $pdo->query('SELECT * FROM categorias ORDER BY nome')->fetchAll();
topo($id ? 'Editar produto' : 'Novo produto'); ?>
<h2><?= $id ? 'Editar' : 'Novo' ?> produto</h2>
<form method="post" class="col-md-6">
  <select name="categoria_id" class="form-select mb-2" required>
    <?php foreach ($cats as $c): ?><option value="<?= $c['id'] ?>" <?= $p['categoria_id'] == $c['id'] ? 'selected' : '' ?>><?= e($c['nome']) ?></option><?php endforeach; ?>
  </select>
  <input name="nome" class="form-control mb-2" placeholder="Nome" value="<?= e($p['nome']) ?>" required>
  <textarea name="descricao" class="form-control mb-2" placeholder="Descrição"><?= e($p['descricao']) ?></textarea>
  <input name="preco" class="form-control mb-2" placeholder="Preço (ex: 49,90)" value="<?= e($p['preco']) ?>" required>
  <input name="estoque" type="number" min="0" class="form-control mb-2" placeholder="Estoque" value="<?= e($p['estoque']) ?>" required>
  <input name="imagem" class="form-control mb-2" placeholder="Caminho da imagem (ex: img/mouse.jpg)" value="<?= e($p['imagem']) ?>">
  <button class="btn btn-primary">Salvar</button> <a class="btn btn-secondary" href="index.php">Cancelar</a>
</form>
<?php rodape();
