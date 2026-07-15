<?php

namespace ContaBanco\Model;

enum TipoConta: string
{
    case Corrente = 'corrente';
    case Poupanca = 'poupanca';
    case Investimento = 'investimento';
    case Universitaria = 'universitaria';

    public function taxa()
    {
        return match ($this) {
            TipoConta::Corrente => 0.05,
            TipoConta::Investimento => 0.5,
            default => 0
        };
    }

    public function mensagemTaxa()
    {
        return match ($this) {
            TipoConta::Corrente,
            TipoConta::Investimento => 'Essa conta possui taxa de saque de R$' . number_format($this->taxa(), 2, ',', '.') . '!',
            default => ''
        };
    }
}
