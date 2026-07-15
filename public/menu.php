<?php

require_once __DIR__ . '/../autoload.php';

use ContaBanco\Model\Conta;
use ContaBanco\Model\Mensagem;

$conta = Conta::criarConta();

$mensagem = Mensagem::buscarMensagem();

?>

<!DOCTYPE HTML>
<HTML lang="pt-br">

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Menu Banco</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous" />
</head>

<body>
    <div class="container">
        <div class="row d-flex justify-content-center align-items-center min-vh-100">
            <div class="col-12 col-md-8 col-lg-6 col-xl-5">
                <div class="card text-center m-4">
                    <h3 class=card-header>Menu de Operações</h4>
                        <h5 class="fs-5 mt-2">Olá, <?php echo $conta->nomeTitular; ?></h5>
                        <p>Saldo em conta R$ <?php echo $conta->getSaldo(); ?></p>
                        <div class="card-body border-1">
                            <h5 class="card-title">Deseja realizar que operação?</h5>
                            <div class="accordion" id="accordionExample">
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                            data-bs-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne">
                                            Depósito
                                        </button>
                                    </h2>
                                    <div
                                        id="collapseOne"
                                        class="accordion-collapse collapse show"
                                        data-bs-parent="#accordionExample">
                                        <div class="accordion-body">
                                            <form action="processaOperacao.php" method="POST">
                                                <p>Digite o valor do depósito</p>
                                                <input class="form-control" type="number" name="valorDeposito" step="0.01" min="0" placeholder="R$ 0,00" />
                                                <input type="hidden" name="tipo_operacao" value="deposito">
                                                <button type="submit" class="btn btn-primary my-2">Depositar</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button
                                            class="accordion-button collapsed"
                                            type="button"
                                            data-bs-toggle="collapse"
                                            data-bs-target="#collapseTwo"
                                            aria-expanded="false"
                                            aria-controls="collapseTwo">
                                            Saque
                                        </button>
                                    </h2>
                                    <div
                                        id="collapseTwo"
                                        class="accordion-collapse collapse"
                                        data-bs-parent="#accordionExample">
                                        <div class="accordion-body">
                                            <?php $textoTaxa = $conta->tipoConta->mensagemTaxa();
                                            if (!empty($textoTaxa)) { ?>
                                                <p class="m-0 fw-bold"><?php echo $textoTaxa; ?></p>
                                            <?php } ?>
                                            <form action="processaOperacao.php" method="POST">
                                                <p>Digite o valor do saque</p>
                                                <input class="form-control" type="number" name="valorSaque" step="0.01" min="0" placeholder="R$ 0,00" />
                                                <input type="hidden" name="tipo_operacao" value="saque">
                                                <button type="submit" class="btn btn-primary my-2">Sacar</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                <?php if (!empty($mensagem)) { ?>
                                    <div class="alert alert-primary mt-2" role="alert">
                                        <?php echo $mensagem['texto']; ?>
                                    </div>
                                <?php } ?>
                            </div>
                            <a href="index.html" class="btn btn-secondary mt-2">Sair</a>
                        </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        crossorigin="anonymous"></script>
</body>

</HTML>