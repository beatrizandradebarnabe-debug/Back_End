<?php
declare(strict_types=1);

require_once 'classes.php';

class ContaInvestimento extends ContaBancaria
{
    private float $totalAplicado;
    private DateTime $dataAplicacao;

    public function __construct(
        Titular $titular,
        float $saldoInicial = 0
    ) {
        parent::__construct($titular, $saldoInicial);
        $this->totalAplicado = $saldoInicial;
        $this->dataAplicacao = new DateTime();
    }

    // Define a taxa de administração pelo saldo.
    public function calcularTaxaAdministracao(): float
    {
        $saldo = $this->getSaldo();

        if ($saldo <= 1000) {
            return 0.01;
        }

        if ($saldo <= 5000) {
            return 0.0075;
        }

        return 0.005;
    }

    // Registra novos valores aplicados.
    public function depositar(
        float $valor,
        ?string $cnpjOrigem = null
    ): bool {
        $resultado = parent::depositar($valor, $cnpjOrigem);

        if ($resultado) {
            $this->totalAplicado += $valor;
        }

        return $resultado;
    }

    // Calcula a quantidade de dias da aplicação.
    private function calcularDias(): int
    {
        return (int) $this->dataAplicacao
            ->diff(new DateTime())->days;
    }

    // Calcula a alíquota regressiva do imposto de renda.
    private function calcularIR(): float
    {
        $dias = $this->calcularDias();

        if ($dias <= 180) {
            return 0.225;
        }

        if ($dias <= 360) {
            return 0.20;
        }

        if ($dias <= 720) {
            return 0.175;
        }

        return 0.15;
    }

    // Calcula os impostos sobre o rendimento resgatado.
    private function calcularImpostos(float $rendimento): float
    {
        $dias = $this->calcularDias();
        $iof = $dias < 30 ? (30 - $dias) / 30 : 0;
        $valorIOF = $rendimento * $iof;
        $baseIR = $rendimento - $valorIOF;

        return $valorIOF + ($baseIR * $this->calcularIR());
    }

    // Resgata o investimento e envia o valor líquido.
    public function resgatar(
        float $valor,
        ContaBancaria $corrente
    ): bool {
        if ($valor <= 0 || $valor > $this->getSaldo()) {
            return false;
        }

        if ($this->getTitular()->cpf !== $corrente->getTitular()->cpf) {
            return false;
        }

        $proporcao = $valor / $this->getSaldo();
        $principal = $this->totalAplicado * $proporcao;
        $rendimento = max(0, $valor - $principal);
        $impostos = $this->calcularImpostos($rendimento);
        $liquido = $valor - $impostos;

        if (!parent::sacar($valor)) {
            return false;
        }

        $this->totalAplicado -= $principal;
        $corrente->depositar($liquido);

        echo "Valor bruto: R$ " . number_format($valor, 2, ',', '.') . "\n";
        echo "Impostos: R$ " . number_format($impostos, 2, ',', '.') . "\n";
        echo "Valor líquido: R$ " . number_format($liquido, 2, ',', '.') . "\n";

        return true;
    }
}

// Criando o titular.
$titular = new Titular(
    "12345678900",
    "Pedro Santos",
    "pedro@email.com",
    "19999999999"
);

// Criando as contas.
$investimento = new ContaInvestimento($titular, 2000);

$corrente = new class($titular, 500) extends ContaBancaria {};

// Exibindo a taxa de administração.
$taxa = $investimento->calcularTaxaAdministracao();

echo "Taxa de administração: " . ($taxa * 100) . "%\n\n";

// Realizando o resgate.
$investimento->resgatar(500, $corrente);

// Exibindo os saldos.
echo "\nSaldo do investimento: R$ " . $investimento->getSaldo();
echo "\nSaldo da conta corrente: R$ " . $corrente->getSaldo();
