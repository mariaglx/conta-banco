<?php

namespace ContaBanco\Calculos;

use ContaBanco\Model\Mensagem;
use ContaBanco\Model\TipoConta;

class Operacoes
{
    public function depositar(array $conta, float $valorDeposito)
    {
        $saldoAtual = $conta['saldo'];
        $mensagemOpe = new Mensagem();
        if ($valorDeposito > 0) {
            $conta['saldo'] += $valorDeposito;
        }
        if ($saldoAtual != $conta['saldo']) {
            $mensagem = [
                'texto' => 'Deposito de R$' . number_format($valorDeposito, 2, ',', '.') . ' realizado com sucesso!',
                'tipo' => 'sucesso'
            ];
            $mensagemOpe->gravarMensagem($mensagem);
        }
        return $conta;
    }

    public function sacar(array $conta, float $valorSaque)
    {
        $tipoConta = $conta['tipoConta'];
        $tipo = TipoConta::from($tipoConta);
        $taxa = $tipo->taxa();
        $saldoAtual = $conta['saldo'];
        $mensagemOpe = new Mensagem();

        $custoTotal = $valorSaque + $taxa;

        if ($conta['saldo'] >= $custoTotal) {
            $conta['saldo'] -= $custoTotal;
        }

        if ($saldoAtual != $conta['saldo']) {
            $mensagem = [
                'texto' => 'Saque de R$' . number_format($valorSaque, 2, ',', '.') . ' realizado com sucesso!'
            ];
        } else {
            $mensagem = [
                'texto' => 'Saque não realizado, saldo insuficiente!'
            ];
        }
        $mensagemOpe->gravarMensagem($mensagem);
        return $conta;
    }
}
