<?php
declare(strict_types=1);

require_once 'classes.php';

// Notificação por e-mail.
class NotificadorEmail implements NotificadorInterface
{
    public function notificar(
        Titular $titular,
        string $mensagem
    ): bool {
        echo "E-mail enviado para {$titular->email}: $mensagem\n";
        return true;
    }
}

// Notificação por SMS.
class NotificadorSMS implements NotificadorInterface
{
    public function notificar(
        Titular $titular,
        string $mensagem
    ): bool {
        echo "SMS enviado para {$titular->telefone}: $mensagem\n";
        return true;
    }
}

// Notificação por WhatsApp.
class NotificadorWhatsApp implements NotificadorInterface
{
    public function notificar(
        Titular $titular,
        string $mensagem
    ): bool {
        echo "WhatsApp enviado para {$titular->telefone}: $mensagem\n";
        return true;
    }
}

// Criando titular e conta.
$titular = new Titular(
    "12345678900",
    "Carlos Silva",
    "carlos@email.com",
    "19988887777"
);

$conta = new class($titular, 1000) extends ContaBancaria {};

// Cadastrando os canais de notificação.
$conta->adicionarNotificador(new NotificadorEmail());
$conta->adicionarNotificador(new NotificadorSMS());
$conta->adicionarNotificador(new NotificadorWhatsApp());

// Testando depósitos e saques.
$conta->depositar(200);
$conta->sacar(100);

echo "\nSaldo atual: R$ " . $conta->getSaldo();
