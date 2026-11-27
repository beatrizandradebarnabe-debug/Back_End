<?php
declare(strict_types=1);

require_once 'classes.php';

// Criando o titular.
$titular = new Titular(
    "12345678900",
    "João Silva",
    "joao@email.com",
    "19999999999"
);

// Criando uma conta para os testes.
$conta = new class($titular, 500) extends ContaBancaria {};

// Contabilizando os testes.
$violacoes = 0;
$totalTestes = 3;

echo "===== TESTE DE ENCAPSULAMENTO =====\n\n";

// Teste 1: Tentativa de alterar atributo privado.
try {
    $conta->saldo = 999999;

    echo "Falha: saldo alterado diretamente.\n";
} catch (Throwable $erro) {
    $violacoes++;
    echo "Bloqueado: atributo privado protegido.\n";
}

// Teste 2: Tentativa de instanciar classe abstrata.
try {
    $reflexao = new ReflectionClass(ContaBancaria::class);
    $novaConta = $reflexao->newInstance($titular);

    echo "Falha: classe abstrata instanciada.\n";
} catch (Throwable $erro) {
    $violacoes++;
    echo "Bloqueado: classe abstrata não pode ser instanciada.\n";
}


// Teste 3: Tentativa de depósito negativo.
try {
    $conta->depositar(-100);

    echo "Falha: depósito negativo permitido.\n";
} catch (ValorInvalidoException $erro) {
    $violacoes++;
    echo "Bloqueado: valor negativo não permitido.\n";
}

// Calculando a proteção.
$porcentagem = ($violacoes / $totalTestes) * 100;

// Exibindo o relatório.
echo "\n===== RELATÓRIO DE SEGURANÇA =====\n";
echo "Testes realizados: $totalTestes\n";
echo "Violações bloqueadas: $violacoes\n";
echo "Proteção: " . number_format($porcentagem, 2) . "%\n";

if ($violacoes === $totalTestes) {
    echo "RESULTADO: TODOS OS TESTES PASSARAM!\n";
}
