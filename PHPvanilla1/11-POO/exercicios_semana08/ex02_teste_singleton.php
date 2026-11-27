<?php
declare(strict_types=1);

require_once 'conexao.php';

define('ARQUIVO_CONFIG', __DIR__ . '/database.ini');

try {
    // Solicita duas vezes a mesma conexão
    $conexao1 = ConexaoBanco::obterConexao(ARQUIVO_CONFIG);
    $conexao2 = ConexaoBanco::obterConexao(ARQUIVO_CONFIG);

    // Verifica se os objetos são idênticos
    if ($conexao1 === $conexao2) {
        echo "As conexões são iguais!\n";
    } else {
        echo "As conexões são diferentes!\n";
    }

    // Mostra os identificadores dos objetos
    echo "ID 1: " . spl_object_id($conexao1) . "\n";
    echo "ID 2: " . spl_object_id($conexao2) . "\n";

} catch (PDOException $e) {

    echo "Erro ao testar as conexões.\n";
}
