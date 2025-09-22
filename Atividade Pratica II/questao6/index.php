<?php

function quadrado($lado) {
    return $lado ** 2;
}
function retangulo($base, $altura) {
    return $base * $altura;
}
function circulo($raio) {
    return 3.1415 * ($raio ** 2);
}

function decisao($opcao) {
    switch ($opcao) {
        case 1:
            $x = readline("Digite o lado do quadrado: ");
            return "A área do quadrado é = " . quadrado($x);

        case 2:
            $x = readline("Digite a base do retângulo: ");
            $y = readline("Digite a altura do retângulo: ");
            return "A área do retângulo é = " . retangulo($x, $y);

        case 3:
            $x = readline("Digite o raio do círculo: ");
            return "A área do círculo é = " . circulo($x);

        case 0:
            exit("\nSaindo...\n");

        default:
            exit("\nOpção inválida.\n");
    }
}

echo "\nCalculo de Áreas\n";
echo "[1] Quadrado\n";
echo "[2] Retângulo\n";
echo "[3] Círculo\n";
echo "[0] Sair\n\n";
$opcao = readline("Resposta: ");
echo "\n" . decisao($opcao) . "\n";

?>