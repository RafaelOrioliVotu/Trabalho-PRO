<?php
$raca = $_POST['raca'];
$tamanho = $_POST['tamanho'];
$olho = $_POST['corolho'];
$pele = $_POST['pele'];
$cabelo = $_POST['corcabelo'];
$class = $_POST['classe'];

$linhas =" | " . $raca . " | " . $tamanho . " | " . $olho . " | " . $pele . " | " . $cabelo . " | " . $class;
file_put_contents('../Dados.txt',$linhas, FILE_APPEND);

header('location: ../_HTML/PetCreate.html');
exit();
?>