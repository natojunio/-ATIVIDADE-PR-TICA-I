<?php

$cliente = readline("Informe o nome do cliente: ");
while (trim($cliente) == "") {
    $cliente = readline("Nome invalido. Digite novamente: ");
}

echo "\n==== CARDAPIO ===\n";
echo "1 - x-burguer - 18\n";
echo "2 - x-salada - 20\n";
echo "3 - batata frita - 15\n";
echo "4 - refrigerante - 8\n";
echo "5 - suco natural - 10\n";

$codigo = readline("Digite o codigo do produto: ");

while ($codigo < 1 || $codigo > 5) {
    $codigo = readline("codigo invalido. digite novamente: ");
}

$quantidade = readline("digite a quantidade: ");

while ($quantidade <= 0) {
    $quantidade = readline("quantidade invalida. digite novamente: ");
}

if ($codigo == 1) {
    $produto = "x-burguer";
    $preco = 18;
} elseif ($codigo == 2) {
    $produto = "x-salada";
    $preco = 20;
} elseif ($codigo == 3) {
    $produto = "batata frita";
    $preco = 15;
} elseif ($codigo == 4) {
    $produto = "refrigerante";
    $preco = 8;
} else {
    $produto = "suco natural";
    $preco = 10;
}

$total = $preco * $quantidade;

$valorPago = readline("informe o valor pago: ");

while ($valorPago < $total) {
    $valorPago = readline("valor insuficiente. Digite novamente: ");
}

$troco = $valorPago - $total;

echo "\n==== RESUMO DO PEDIDO =====\n";
echo "cliente: $cliente\n";
echo "produto: $produto\n";
echo "quantidade: $quantidade\n";
echo "total: R$ $total\n";
echo "valor pago: R$ $valorPago\n";
echo "troco: R$ $troco\n";

?>