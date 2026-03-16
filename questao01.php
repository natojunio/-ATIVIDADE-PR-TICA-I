<?php
echo "nome do aluno: ";
$nome = trim(fgets(STDIN));

$notas = [];
for ($i = 0; $i < 3; $i++) {
    echo "nota " . ($i + 1) . ": ";
    $notas[] = (float)fgets(STDIN);
}


$media = array_sum($notas) / 3;

echo "\naluno: $nome | media: $media\n";

if ($media >= 7) {
    echo "Status: parabens voce foi aprovado!\n";
} elseif ($media >= 5) {
    echo "Status: recuperacao, ver se estuda mais.\n";
} else {
    echo "Status: reprovado, perdeu playboy\n";
}