<?php
$username = $_POST['username'];
$server = $_POST['servidor'];
$desc = $_POST['descricao'];
$sexo = $_POST['sexo'];
$spawn = $_POST['spawn'];
$nada = "...";

$linhas = date('d/m/Y H:i:s'). " | " . " CREATEPERSON " . " | " . $username . " | " . $server . " | " . $desc . " | " . $sexo . " | " . $spawn . " | " . $nada . PHP_EOL;
file_put_contents('../Dados.txt',$linhas, FILE_APPEND);

header('location: ../_HTML/PersonDetail.html');
exit();
?>