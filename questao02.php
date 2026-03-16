<?php

$alunos = [];

for ($i = 0; $i < 3; $i++) {

    $nome = readline("Nome do aluno: ");
    $n1 = readline("nota 1: ");
    $n2 = readline("nota 2: ");
    $n3 = readline("nota 3: ");

    $media = ($n1 + $n2 + $n3) / 3;

    $alunos[$nome] = $media;
}

$maior = max($alunos);
$menor = min($alunos);

$alunoMaior = array_search($maior, $alunos);
$alunoMenor = array_search($menor, $alunos);

echo "\nmaior media: $alunoMaior ($maior)\n";
echo "menor media: $alunoMenor ($menor)\n";

?>