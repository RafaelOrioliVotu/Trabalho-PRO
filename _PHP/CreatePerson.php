<?php
$username = $_POST['username'];
$server = $_POST['servidor'];
$desc = $_POST['descricao'];
$sexo = $_POST['sexo'];
$spawn = $_POST['spawn'];


$linhas = " | " . $username . " | " . $server . " | " . $desc . " | " . $sexo . " | " . $spawn;
file_put_contents('../Dados.txt',$linhas, FILE_APPEND);

header('location: ../_HTML/PersonDetail.html');
exit();
?>