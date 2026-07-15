<?php

use ContaBanco\Model\Conta;

require_once __DIR__ . '/../autoload.php';

$conta = Conta::criarConta();

if (isset($_POST['valorDeposito'])) {
    $valorDeposito = (float) $_POST['valorDeposito'];
    $conta->deposito($valorDeposito);

    header('Location: menu.php');
    exit;
}

if (isset($_POST['valorSaque'])) {
    $valorSaque = (float) $_POST['valorSaque'];
    $conta->saque($valorSaque);

    header(
        'Location: menu.php'
    );
    exit;
}
