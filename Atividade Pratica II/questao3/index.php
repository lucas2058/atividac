<?php

$produtos = [
  ["nome" => "mouse",  "quantidade" => 9, "preco" => 39],
  ["nome" => "teclado",  "quantidade" => 5, "preco" => 80],
  ["nome" => "monitor", "quantidade" => 2, "preco" => 339.90],
  ["nome" => "fone",  "quantidade" => 4, "preco" => 29.50],
];
echo "____________________________________________\n";
echo "Produto / Quantidade / Preço Unid / Total\n";
echo "____________________________________________\n";
foreach ($produtos as $p) {
  $total = $p['quantidade'] * $p['preco'];
  echo $p['nome'] . " / " . $p['quantidade'] . " / R$ " . $p['preco'] . " / R$ " . $total . "\n";
}


?>