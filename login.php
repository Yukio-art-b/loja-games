<?php
require 'includes/init.php';
$erro = '';
$next = $_GET['next'] ?? $_POST['next'] ?? '';
if (!preg_match('#^/loja-games/[^/]#', $next)) $next = BASE . '/index.php'; // evita redirecionar para outro site
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $st = $pdo->prepare('SELECT * FROM usuarios WHERE email = ?');
    $st->execute([trim($_POST['email'] ?? '')]);
    $u = $st->fetch();
    if ($u && password_verify($_POST['senha'] ?? '', $u['senha_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = ['id' => $u['id'], 'nome' => $u['nome'], 'perfil' => $u['perfil']];
        header('Location: ' . $next); exit;
    }
    $erro = 'E-mail ou senha inválidos.';
}
topo('Entrar'); ?>
<h2>Entrar</h2>
<?php if (isset($_GET['ok'])): ?><div class="alert alert-success">Conta criada! Faça login.</div><?php endif; ?>
<?php if ($erro): ?><div class="alert alert-danger"><?= e($erro) ?></div><?php endif; ?>
<form method="post" class="col-md-5">
  <input type="hidden" name="next" value="<?= e($next) ?>">
  <input name="email" type="email" class="form-control mb-2" placeholder="E-mail" required>
  <input name="senha" type="password" class="form-control mb-2" placeholder="Senha" required>
  <button class="btn btn-primary">Entrar</button>
</form>
<?php rodape();
