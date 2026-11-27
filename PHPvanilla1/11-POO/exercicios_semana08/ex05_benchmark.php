<?php
declare(strict_types=1);

require_once 'conexao.php';

$arquivo = __DIR__ . '/database.ini';
$config = parse_ini_file($arquivo, true)['development'];

// Monta a string de conexão
$dsn = "pgsql:host={$config['db_host']};";
$dsn .= "port={$config['db_port']};";
$dsn .= "dbname={$config['db_name']}";

// Teste 1: conexões independentes
$inicio = microtime(true);
$memoriaInicial = memory_get_usage();

for ($i = 0; $i < 50; $i++) {
    $pdo = new PDO(
        $dsn,
        $config['db_user'],
        $config['db_pass']
    );

    $pdo = null;
}

$tempoNovo = microtime(true) - $inicio;
$memoriaNova = memory_get_peak_usage() - $memoriaInicial;

// Teste 2: reutilização pelo Singleton
$inicio = microtime(true);
$memoriaInicial = memory_get_usage();

for ($i = 0; $i < 50; $i++) {
    $pdo = ConexaoBanco::obterConexao($arquivo);
}

$tempoSingleton = microtime(true) - $inicio;
$memoriaSingleton = memory_get_peak_usage() - $memoriaInicial;

// Exibe os resultados
echo "<h2>Benchmark de Conexões PDO</h2>";

echo "<table border='1' cellpadding='8'>";

echo "<tr>
        <th>Teste</th>
        <th>Tempo (segundos)</th>
        <th>Memória (bytes)</th>
      </tr>";

echo "<tr>
        <td>50 conexões novas</td>
        <td>" . number_format($tempoNovo, 6) . "</td>
        <td>$memoriaNova</td>
      </tr>";

echo "<tr>
        <td>50 chamadas Singleton</td>
        <td>" . number_format($tempoSingleton, 6) . "</td>
        <td>$memoriaSingleton</td>
      </tr>";

echo "</table>";
