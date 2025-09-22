<?php

function lerMatriz($nome, $n = 3) {
    echo "\n$nome:\n\n";
    $matriz = [];
    for ($i = 0; $i < $n; $i++) {
        for ($j = 0; $j < $n; $j++) {
            $matriz[$i][$j] = (int) readline("Digite o número da posição ($i , $j): ");
        }
    }
    return $matriz;
}

$matrizA = lerMatriz("Matriz 1");
$matrizB = lerMatriz("Matriz 2");

$matrizSoma = [];
for ($i = 0; $i < 3; $i++) {
    for ($j = 0; $j < 3; $j++) {
        $matrizSoma[$i][$j] = $matrizA[$i][$j] + $matrizB[$i][$j];
    }
}

echo "\nSoma das matrizes\n";
foreach ($matrizSoma as $linha) {
    echo implode(" ", $linha) . "\n";
}

?>