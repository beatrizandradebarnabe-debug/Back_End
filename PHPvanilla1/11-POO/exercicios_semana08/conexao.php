<?php

declare(strict_types=1);

// Classe responsável pela conexão com o PostgreSQL
class ConexaoBanco
{
    private static ?PDO $conexao = null;

    // Impede criar objetos diretamente
    private function __construct() {}

    // Impede clonar o objeto
    private function __clone() {}

    // Impede desserializar o objeto
    public function __wakeup(): void
    {
        throw new LogicException("Operação não permitida.");
    }

    // Obtém a conexão com o banco
    public static function obterConexao(string $arquivo): PDO
    {
        if (self::$conexao === null) {
            self::$conexao = self::criarConexao($arquivo);
        }

        return self::$conexao;
    }

    // Cria a conexão com o PostgreSQL
    private static function criarConexao(string $arquivo): PDO
    {
        $dados = parse_ini_file($arquivo, true);

        if ($dados === false || !isset($dados['development'])) {
            throw new RuntimeException("Configuração não encontrada.");
        }

        $config = $dados['development'];

        $dsn = "pgsql:host={$config['db_host']};";
        $dsn .= "port={$config['db_port']};";
        $dsn .= "dbname={$config['db_name']}";

        return new PDO(
            $dsn,
            $config['db_user'],
            $config['db_pass'],
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
            ]
        );
    }
}
