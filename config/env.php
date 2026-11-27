<?php
// Carrega as variáveis do arquivo .env para getenv()/$_ENV.
// Lê linhas no formato CHAVE=valor e ignora comentários (#) e linhas vazias.

function carregarEnv(string $caminho): void
{
    if (!is_readable($caminho)) {
        http_response_code(500);
        exit('Arquivo .env não encontrado. Copie o .env.example para .env e configure.');
    }

    $linhas = file($caminho, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($linhas as $linha) {
        $linha = trim($linha);
        if ($linha === '' || $linha[0] === '#' || !str_contains($linha, '=')) {
            continue;
        }
        [$chave, $valor] = explode('=', $linha, 2);
        $chave = trim($chave);
        $valor = trim($valor, " \t\"'");
        $_ENV[$chave] = $valor;
        putenv("$chave=$valor");
    }
}

function env(string $chave, ?string $padrao = null): ?string
{
    $valor = $_ENV[$chave] ?? getenv($chave);
    return ($valor === false || $valor === null) ? $padrao : $valor;
}
