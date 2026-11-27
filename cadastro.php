<?php
require 'includes/init.php';
$erro = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $n = trim($_POST['nome'] ?? ''); $em = trim($_POST['email'] ?? ''); $s = $_POST['senha'] ?? '';
    if ($n === '' || !filter_var($em, FILTER_VALIDATE_EMAIL) || strlen($s) < 6) {
        $erro = 'Informe nome, e-mail válido e senha com no mínimo 6 caracteres.';
    } else {
        $st = $pdo->prepare('SELECT id FROM usuarios WHERE email = ?'); $st->execute([$em]);
        if ($st->fetch()) { $erro = 'Este e-mail já está cadastrado.'; }
        else {
            // senha nunca é guardada em texto puro
            $pdo->prepare('INSERT INTO usuarios (nome, email, senha_hash) VALUES (?, ?, ?)')
                ->execute([$n, $em, password_hash($s, PASSWORD_DEFAULT)]);
            header('Location: ' . BASE . '/login.php?ok=1'); exit;
        }
    }
}
topo('Cadastro'); ?>
<h2>Criar conta</h2>
<?php if ($erro): ?><div class="alert alert-danger"><?= e($erro) ?></div><?php endif; ?>
<form method="post" class="col-md-5">
  <input name="nome" class="form-control mb-2" placeholder="Nome" required>
  <input name="email" type="email" class="form-control mb-2" placeholder="E-mail" required>
  <input name="senha" type="password" class="form-control mb-2" placeholder="Senha (mín. 6)" required>
  <button class="btn btn-primary">Cadastrar</button>
</form>
<?php rodape();
