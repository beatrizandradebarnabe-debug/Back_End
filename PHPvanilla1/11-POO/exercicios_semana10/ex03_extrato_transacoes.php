<?php
declare(strict_types=1);

require_once 'classes.php';

// Criando o titular.
$titular = new Titular(
    "12345678900",
    "Maria Oliveira",
    "maria@email.com",
    "19999999999"
);

// Criando uma conta.
$conta = new class($titular, 1000) extends ContaBancaria {};

// Realizando movimentações.
$conta->depositar(500);
$conta->sacar(200);
$conta->sacar(300);
$conta->sacar(5000);

// Recuperando o extrato.
$extrato = $conta->getExtrato();

// Exibindo o relatório.
echo "========== EXTRATO BANCÁRIO ==========\n";

foreach ($extrato as $transacao) {
    echo "Tipo: " . $transacao->tipo . "\n";
    echo "Valor: R$ " . number_format(
        $transacao->valor,
        2,
        ',',
        '.'
    ) . "\n";

    echo "Data: " . $transacao->dataHora . "\n";

    echo "Status: " . (
        $transacao->sucesso ? "Sucesso" : "Falhou"
    ) . "\n";

    echo "-------------------------------------\n";
}

// Exibindo saldo consolidado.
echo "Saldo final: R$ " . number_format(
    $conta->getSaldo(),
    2,
    ',',
    '.'
);
