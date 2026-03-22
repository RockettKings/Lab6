<?php
  $number = readline("Enter a number: ");

  echo "\t";
  for ($i = 1; $i <= $number; $i++) {
    echo $i . "\t";
  }
  echo "\n";

  echo "\t";
  for ($i = 1; $i <= $number; $i++) {
    echo "----\t";
  }
  echo "\n";

  for ($i = 1; $i <= $number; $i++) {
    echo $i . " |\t";
    for ($j = 1; $j <= $number; $j++) {
      echo ($i * $j) . "\t";
    }
    echo "\n";
  }
?>