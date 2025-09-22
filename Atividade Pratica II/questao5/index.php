<?php

echo "Qual conversão deseja realizar?\n";
echo "[1] Celsius → Fahrenheit \n";
echo "[2] Fahrenheit → Celsius \n";
echo "[0] Sair\n\n";
$opcao = readline("Digite: ");
echo "\n";
switch ($opcao) {
    case 1:
        $t = readline("Digite a temperatura em °C: ");
        echo "\n$t °C = " . (($t * 1.8) + 32) . " °F\n\n";
        break;

    case 2:
        $t = readline("Digite a temperatura em °F: ");
        echo "\n$t °F = " . (($t - 32) / 1.8) . " °C\n\n";
        break;

    case 0:
        echo "\nSaindo...\n\n";
        exit;

    default:
        echo "\nOpção inválida.\n\n";
        exit;
}