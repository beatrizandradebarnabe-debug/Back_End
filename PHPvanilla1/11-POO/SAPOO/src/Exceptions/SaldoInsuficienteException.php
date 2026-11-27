<?php
declare(strict_types=1);

//subclasse de ContaException
final class SaldoInsuficienteException extends ContaException{
    public function __construct(float $saldoDisponivel, float $valorTentado)
    {
        $message = sprintf(
            "Saldo insuficiente. Disponível: R$ %.2f | Tentativa com encargos: R$ %.2f",
            $saldoDisponivel,
            $valorTentado
        );
        parent::__construct($message);
    }
}