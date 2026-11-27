<?php
declare(strict_types=1);

// Classe que representa o titular.
class Titular
{
    public function __construct(
        public readonly string $cpf,
        public string $nome,
        public string $email,
        public string $telefone
    ) {}
}

// Exceção para valores inválidos.
class ValorInvalidoException extends Exception {}

// Interface de notificações.
interface NotificadorInterface
{
    public function notificar(
        Titular $titular,
        string $mensagem
    ): bool;
}

// Classe que representa uma transação.
class Transacao
{
    public function __construct(
        public readonly string $tipo,
        public readonly float $valor,
        public readonly string $dataHora,
        public readonly bool $sucesso
    ) {}
}

// Classe abstrata das contas bancárias.
abstract class ContaBancaria
{
    private float $saldo = 0;
    protected array $historico = [];
    protected array $notificadores = [];

    // Construtor da conta.
    public function __construct(
        private Titular $titular,
        float $saldoInicial = 0
    ) {
        if ($saldoInicial < 0) {
            throw new ValorInvalidoException("Saldo inválido.");
        }

        $this->saldo = $saldoInicial;
    }

    // Impede alterações em propriedades inacessíveis.
    public function __set(string $nome, mixed $valor): void
    {
        throw new Error("Propriedade protegida: " . $nome);
    }

    // Retorna o saldo.
    public function getSaldo(): float
    {
        return $this->saldo;
    }

    // Retorna o titular.
    public function getTitular(): Titular
    {
        return $this->titular;
    }

    // Adiciona um notificador.
    public function adicionarNotificador(
        NotificadorInterface $notificador
    ): void {
        $this->notificadores[] = $notificador;
    }

    // Registra uma transação.
    protected function registrarTransacao(
        string $tipo,
        float $valor,
        bool $sucesso
    ): void {
        $this->historico[] = new Transacao(
            $tipo,
            $valor,
            date('d/m/Y H:i:s'),
            $sucesso
        );
    }

    // Envia notificações.
    protected function enviarNotificacoes(string $mensagem): void
    {
        foreach ($this->notificadores as $notificador) {
            $notificador->notificar($this->titular, $mensagem);
        }
    }

    // Realiza depósitos.
    public function depositar(
        float $valor,
        ?string $cnpjOrigem = null
    ): bool {
        if ($valor <= 0) {
            throw new ValorInvalidoException("Valor inválido.");
        }

        $this->saldo += $valor;
        $this->registrarTransacao("Depósito", $valor, true);
        $this->enviarNotificacoes("Depósito de R$ " . $valor);

        return true;
    }

    // Realiza saques.
    public function sacar(float $valor): bool
    {
        if ($valor <= 0) {
            throw new ValorInvalidoException("Valor inválido.");
        }

        if ($valor > $this->saldo) {
            $this->registrarTransacao("Saque", $valor, false);
            return false;
        }

        $this->saldo -= $valor;
        $this->registrarTransacao("Saque", $valor, true);
        $this->enviarNotificacoes("Saque de R$ " . $valor);

        return true;
    }

    // Transfere para outra conta do mesmo titular.
    public function transferir(
        ContaBancaria $destino,
        float $valor
    ): bool {
        if ($this->titular->cpf !== $destino->getTitular()->cpf) {
            return false;
        }

        if (!$this->sacar($valor)) {
            return false;
        }

        return $destino->depositar($valor);
    }

    // Retorna o extrato.
    public function getExtrato(): array
    {
        return $this->historico;
    }
}
