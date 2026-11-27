<?php
declare(strict_types=1);

require_once 'classes.php';

class ContaSalario extends ContaBancaria
{
    public readonly string $cnpjEmpregador;
    private int $saquesMes = 0;
    private string $mesAtual;

    public function __construct(
        Titular $titular,
        string $cnpjEmpregador,
        float $saldoInicial = 0
    ) {
        parent::__construct($titular, $saldoInicial);
        $this->cnpjEmpregador = $cnpjEmpregador;
        $this->mesAtual = date('Y-m');
    }

    // Atualiza a contagem quando começa outro mês.
    private function verificarMes(): void
    {
        $mes = date('Y-m');

        if ($mes !== $this->mesAtual) {
            $this->saquesMes = 0;
            $this->mesAtual = $mes;
        }
    }

    // Aceita depósitos apenas do empregador.
    public function depositar(
        float $valor,
        ?string $cnpjOrigem = null
    ): bool {
        if ($cnpjOrigem !== $this->cnpjEmpregador) {
            throw new Exception("Empregador não autorizado.");
        }

        return parent::depositar($valor, $cnpjOrigem);
    }

    // Cobra taxa de R$ 4,00 a partir do terceiro saque.
    public function sacar(float $valor): bool
    {
        $this->verificarMes();

        $taxa = $this->saquesMes >= 2 ? 4.00 : 0.00;
        $resultado = parent::sacar($valor + $taxa);

        if ($resultado) {
            $this->saquesMes++;
        }

        return $resultado;
    }
}

// Testando o exercício.
$titular = new Titular(
    "12345678900",
    "Ana Souza",
    "ana@email.com",
    "19999999999"
);

$conta = new ContaSalario($titular, "12345678000199", 500);

$conta->depositar(1500, "12345678000199");

$conta->sacar(100);
$conta->sacar(100);
$conta->sacar(100);

echo "Saldo final: R$ " . $conta->getSaldo();
