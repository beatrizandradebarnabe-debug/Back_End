<?php
declare(strict_types=1);

require_once 'conexao.php';

// Registra mensagens no arquivo de log
function registrarLog(string $nivel, string $mensagem): void
{
    $niveis = ['INFO', 'WARNING', 'ERROR'];

    if (!in_array($nivel, $niveis, true)) {
        throw new InvalidArgumentException("Nível inválido.");
    }

    $pasta = __DIR__ . '/logs';

    if (!is_dir($pasta)) {
        mkdir($pasta, 0750, true);
    }

    $data = date('Y-m-d H:i:s');
    $linha = "[$data] [$nivel] $mensagem" . PHP_EOL;

    file_put_contents(
        $pasta . '/sistema.log',
        $linha,
        FILE_APPEND | LOCK_EX
    );
}

try {
    // Tenta realizar a conexão
    $pdo = ConexaoBanco::obterConexao(
        __DIR__ . '/database.ini'
    );

    registrarLog('INFO', 'Conexão realizada com sucesso.');

    echo "Conexão realizada e registrada no log.";

} catch (PDOException $e) {

    // Registra o erro sem expor detalhes ao usuário
    registrarLog('ERROR', 'Falha na conexão com o PostgreSQL.');

    echo "Não foi possível conectar ao banco de dados.";
}
