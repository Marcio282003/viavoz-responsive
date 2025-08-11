<?php
echo 'DOCUMENT_ROOT: ' . $_SERVER['DOCUMENT_ROOT'] . "<br>";
echo 'APP PATH: ' . __DIR__ . "<br>";

$tests = [
  'Imagens/marcin.png',
  'Imagens/arthur.png',
  'Imagens/membro3.jpg',
];
foreach ($tests as $t) {
  $p = __DIR__ . '/' . $t;
  echo $t . ' => ' . (file_exists($p) ? 'OK (encontrou)' : 'NÃO ENCONTROU') . ' — ' . $p . "<br>";
}
