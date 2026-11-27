<?php
// Inicialização comum: sessão, conexão PDO e funções auxiliares.
session_start();
require_once __DIR__ . '/../config/database.php';
define('BASE', '/loja-games'); // nome da pasta dentro do htdocs
$pdo = conectar();

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function money($v) { return 'R$ ' . number_format((float)$v, 2, ',', '.'); }
function logado() { return isset($_SESSION['user']); }
function exigeLogin() {
    if (!logado()) { header('Location: ' . BASE . '/login.php?next=' . urlencode($_SERVER['REQUEST_URI'])); exit; }
}
// Controle de acesso: valida a sessão NO SERVIDOR antes de liberar o /admin
function exigeAdmin() {
    if (!logado() || $_SESSION['user']['perfil'] !== 'admin') { http_response_code(403); exit('Acesso restrito a administradores.'); }
}
function img($f) {
    return '<img class="card-img-top" style="object-fit:cover;height:180px" src="' . e(BASE . '/' . $f) . '" onerror="this.onerror=null;this.src=\'https://placehold.co/400x300?text=Sem+imagem\'">';
}
function topo($t = 'Loja Games') {
    $n = array_sum($_SESSION['carrinho'] ?? []);
    echo '<!doctype html><html lang="pt-br"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>' . e($t) . '</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head><body><nav class="navbar navbar-dark bg-dark mb-4"><div class="container"><a class="navbar-brand" href="' . BASE . '/index.php">🎮 Loja Games</a><div class="d-flex gap-2 align-items-center text-white">';
    if (logado()) {
        echo 'Olá, ' . e($_SESSION['user']['nome']);
        if ($_SESSION['user']['perfil'] === 'admin') echo '<a class="btn btn-warning btn-sm" href="' . BASE . '/admin/index.php">Admin</a>';
        echo '<a class="btn btn-outline-light btn-sm" href="' . BASE . '/logout.php">Sair</a>';
    } else {
        echo '<a class="btn btn-outline-light btn-sm" href="' . BASE . '/login.php">Entrar</a><a class="btn btn-light btn-sm" href="' . BASE . '/cadastro.php">Cadastrar</a>';
    }
    echo '<a class="btn btn-success btn-sm" href="' . BASE . '/carrinho.php">Carrinho (' . $n . ')</a></div></div></nav><main class="container mb-5">';
}
function rodape() { echo '</main></body></html>'; }
