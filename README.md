# ContaBanco — simulador de conta bancária em PHP

Simulador de conta bancária feito em PHP orientado a objetos. A pessoa cria uma conta escolhendo o tipo e depois faz depósitos e saques. Cada tipo de conta tem a sua taxa de saque.

> Projeto desenvolvido em julho de 2026.

| Criar conta | Menu de operações |
| --- | --- |
| ![Tela de criação de conta](docs/criar-conta.png) | ![Menu com depósito e saque](docs/menu.png) |

## Funcionalidades

- Criação de conta com nome do titular e tipo: corrente, poupança, investimento ou universitária.
- Depósito, que só aceita valores positivos.
- Saque com taxa por tipo de conta, que só acontece se o saldo cobrir o valor mais a taxa.
- Aviso da taxa do tipo de conta e mensagens de sucesso ou erro depois de cada operação.
- Dados salvos em arquivos JSON, sem precisar de banco.

## Tecnologias

- **PHP 8.3**: enum com valor (`TipoConta`) e `match`, propriedades `readonly`, constantes de classe tipadas, atributo `#[Override]` e `JsonSerializable`.
- Namespaces com autoload próprio usando `spl_autoload_register`.
- **Bootstrap 5** nas telas.

```
public/        páginas, formulários e arquivos JSON
src/
  Model/       Conta, TipoConta e Mensagem
  Calculos/    regras de depósito e saque
autoload.php   carregamento automático das classes
```

## Como rodar

Requisito: PHP 8.3 ou mais novo.

```bash
php -S localhost:8080 -t public
```

Depois acesse `http://localhost:8080`.

## O que pratiquei

- Reescrever um script procedural como código orientado a objetos.
- Usar enum para concentrar as regras de cada tipo de conta num lugar só.
- Separar as regras de depósito e saque (`Calculos`) dos modelos e organizar tudo em namespaces.
