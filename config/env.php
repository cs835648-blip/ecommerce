<?php
// Carrega variáveis do arquivo .env (sem bibliotecas externas)
function carregar_env(string $arquivo): void
{
    if (!is_readable($arquivo)) {
        return;
    }
    foreach (file($arquivo, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $linha) {
        $linha = trim($linha);
        if ($linha === '' || $linha[0] === '#' || strpos($linha, '=') === false) {
            continue;
        }
        [$chave, $valor] = explode('=', $linha, 2);
        $_ENV[trim($chave)] = trim($valor, " \t\"'");
    }
}

function env(string $chave, $padrao = null)
{
    return $_ENV[$chave] ?? $padrao;
}

carregar_env(__DIR__ . '/../.env');
