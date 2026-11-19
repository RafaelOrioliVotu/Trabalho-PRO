<?php
$petname = $_POST['petname'];
$server = $_POST['especie'];
$desc = $_POST['corp'];
$sexo = $_POST['cors'];
$spawn = $_POST['utilidade'];


$linhas =" | " . $petname . " | " . $server . " | " . $desc . " | " . $sexo . " | " . $spawn . PHP_EOL;
file_put_contents('../Dados.txt',$linhas, FILE_APPEND);

header('location: ../_HTML/Login.html');
exit();
?>