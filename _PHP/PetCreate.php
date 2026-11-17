<?php
$petname = $_POST['petname'];
$server = $_POST['especie'];
$desc = $_POST['corp'];
$sexo = $_POST['cors'];
$spawn = $_POST['utilidade'];
$nada = "...";

$linhas = date('d/m/Y H:i:s') . " | " . " PETCREATE " . " | " . $petname . " | " . $server . " | " . $desc . " | " . $sexo . " | " . $spawn . " | " . $nada . PHP_EOL;
file_put_contents('../Dados.txt',$linhas, FILE_APPEND);

header('location: ../_HTML/Login.html');
exit();
?>