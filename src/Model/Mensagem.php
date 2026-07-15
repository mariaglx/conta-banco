<?php

namespace ContaBanco\Model;

class Mensagem
{
    const string CAMINHO_JSON = __DIR__ . '/../../public/mensagens.json';

    public function gravarMensagem(array $mensagem)
    {
        $jsonMensagem = json_encode($mensagem);
        file_put_contents(self::CAMINHO_JSON, $jsonMensagem);
    }

    public static function buscarMensagem()
    {
        $textoMensagem = file_get_contents(self::CAMINHO_JSON);
        $mensagem = json_decode($textoMensagem, true);

        file_put_contents(self::CAMINHO_JSON, '{}');

        return $mensagem;
    }
}
