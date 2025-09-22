<?php

$numeros = [];

for ($i = 1; $i <= 10; $i++) {
    $numeros[] = (int) readline("Digite o $i º número: ");
}

echo "\nPares:\n";
foreach ($numeros as $num) {
    if ($num % 2 == 0) echo "$num _ ";
}

echo "\nÍmpares:\n";
foreach ($numeros as $num) {
    if ($num % 2 != 0) echo "$num _ ";
}

echo "\n";

?>