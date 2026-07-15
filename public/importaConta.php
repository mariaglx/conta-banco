<?php

namespace ContaBanco\Model;

require_once __DIR__ . '/../autoload.php';

use ContaBanco\Model\TipoConta;
use ContaBanco\Model\Conta;

$nomeTitular = $_POST['nome'];
$tipo = $_POST['tipo_conta'];
$tipoConta = TipoConta::from($tipo);

$novaConta = new Conta($nomeTitular, $tipoConta);

file_put_contents('contas.json', json_encode($novaConta));

header('Location: /menu.php?conta=' . $novaConta->nomeTitular);
