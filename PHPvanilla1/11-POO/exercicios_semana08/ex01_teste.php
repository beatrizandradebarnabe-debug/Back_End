<?php

declare(strict_types=1);

require_once 'conexao.php';

// Caminho do arquivo de configuração
define('ARQUIVO_CONFIG', __DIR__ . '/database.ini');

try {
    // Tenta estabelecer a conexão
    $pdo = ConexaoBanco::obterConexao(ARQUIVO_CONFIG);

    // Consulta a versão do PostgreSQL
    $versao = $pdo->query("SELECT version()")->fetchColumn();

    echo "Conexão realizada com sucesso!\n";
    echo "Porta 5432 acessível!\n";
    echo "Banco de dados acessível!\n";
    echo "Versão: " . $versao . "\n";

} catch (PDOException $e) {

    // Exibe uma mensagem limpa no terminal
    echo "Erro ao conectar com o PostgreSQL.\n";
    echo "Verifique a porta, o banco e as credenciais.\n";

} catch (Throwable $e) {

    echo "Erro na configuração: " . $e->getMessage() . "\n";
}
