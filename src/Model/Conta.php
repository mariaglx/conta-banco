<?php

namespace ContaBanco\Model;

use ContaBanco\Calculos\Operacoes;
use ContaBanco\Model\TipoConta;
use JsonSerializable;
use Override;

class Conta implements JsonSerializable
{
    protected float $saldo;
    const string CAMINHO_JSON = __DIR__ . '/../../public/contas.json';

    public function __construct(
        public readonly string $nomeTitular,
        public readonly TipoConta $tipoConta
    ) {
        $this->saldo = 0.00;
    }

    public static function criarConta(): self
    {
        $conteudoConta = file_get_contents(self::CAMINHO_JSON);
        $dados = json_decode($conteudoConta, true);
        $conta = new self(
            $dados['nomeTitular'],
            TipoConta::from($dados['tipoConta'])
        );
        $saldo = $conta->saldo = (float) $dados['saldo'];
        return $conta;
    }

    public function buscarConta(): array
    {
        $conteudoConta = file_get_contents(self::CAMINHO_JSON);
        $conta = json_decode($conteudoConta, true);

        return $conta;
    }

    public function salvarConta(array $conta): void
    {
        $jsonConta = json_encode($conta);
        file_put_contents(self::CAMINHO_JSON, $jsonConta);
    }

    public function getSaldo()
    {
        $saldo = $this->saldo;

        return number_format($saldo, 2, ',', '.');
    }

    #[Override]
    public function jsonSerialize(): array
    {
        return [
            'nomeTitular' => $this->nomeTitular,
            'tipoConta' => $this->tipoConta->value,
            'saldo' => $this->saldo
        ];
    }

    public function deposito(float $valorDeposito)
    {
        $conta = $this->buscarConta();
        $operacoes = new Operacoes();
        $conta = $operacoes->depositar($conta, $valorDeposito);

        $this->salvarConta($conta);
    }

    public function saque(float $valorSaque)
    {
        $conta = $this->buscarConta();
        $operacoes = new Operacoes();

        $conta = $operacoes->sacar($conta, $valorSaque);
        $this->salvarConta($conta);
    }
}
