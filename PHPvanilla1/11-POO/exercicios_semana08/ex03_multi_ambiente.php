<?php
declare(strict_types=1);

require_once 'conexao.php';

define('ARQUIVO_CONFIG', __DIR__ . '/database.ini');

// Carrega as configurações do ambiente escolhido
function carregarAmbiente(string $ambiente): array
{
    $dados = parse_ini_file(ARQUIVO_CONFIG, true);

    if ($dados === false || !isset($dados[$ambiente])) {
        throw new RuntimeException("Ambiente não encontrado.");
    }

    return $dados[$ambiente];
}

try {
    // Escolhe o ambiente
    $ambiente = 'development';

    // Carrega os dados da configuração
    $config = carregarAmbiente($ambiente);

    // Obtém a conexão correspondente
    $pdo = ConexaoBanco::obterConexao(ARQUIVO_CONFIG, $ambiente);

    echo "Ambiente: " . $ambiente . "\n";
    echo "Banco: " . $config['db_name'] . "\n";
    echo "Conexão realizada com sucesso!";

} catch (PDOException $e) {

    echo "Erro ao conectar com o banco.";

} catch (Throwable $e) {

    echo $e->getMessage();
}
