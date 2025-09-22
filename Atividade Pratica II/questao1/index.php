<?php 
  echo"Digite 5 frutas.\n";
  for ($i = 0; $i < 5; $i++) {
    $frutas[] = readline("Digite uma fruta: ");
  }
  
  echo("\nFrutas Digitadas: \n");
  sort($frutas);
  foreach($frutas as $fruta) {
    echo("* $fruta\n");
  }
  ?>
