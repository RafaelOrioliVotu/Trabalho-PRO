<?php
 $linhas = file("../Dados.txt", FILE_IGNORE_NEW_LINES);
?>

<table border="1">
    <tr>
        <th>DATA/HORA</th>
        <th>NOME</th>
        <th>SOBRENOME</th>
        <th>SENHA</th>
        <th>V SENHA</th>
        <th>EMAIL</th>
        <th>V EMAIL</th>
        <th>USERNAME</th>
        <th>SERVER</th>
        <th>DESCRIÇÃO</th>
        <th>SEXO</th>
        <th>SPAWN</th>
        <th>RAÇA</th>
        <th>TAMANHO</th>
        <th>OLHO</th>
        <th>PELE</th>
        <th>CABELO</th>
        <th>CLASSE</th>
        <th>NOME PET</th>
        <th>ESPÉCIE</th>
        <th>COR 1</th>
        <th>COR 2</th>
        <th>UTILIDADE</th>
    </tr>

    <?php foreach ($linhas as $linha) {

        $partes = explode("|", $linha);
    ?>

    <tr>
        <td><?=$partes[0]?></td>
        <td><?=$partes[1]?></td>
        <td><?=$partes[2]?></td>
        <td><?=$partes[3]?></td>
        <td><?=$partes[4]?></td>
        <td><?=$partes[5]?></td>
        <td><?=$partes[6]?></td>
        <td><?=$partes[7]?></td>
        <td><?=$partes[8]?></td>
        <td><?=$partes[9]?></td>
        <td><?=$partes[10]?></td>
        <td><?=$partes[11]?></td>
        <td><?=$partes[12]?></td>
        <td><?=$partes[13]?></td>
        <td><?=$partes[14]?></td>
        <td><?=$partes[15]?></td>
        <td><?=$partes[16]?></td>
        <td><?=$partes[17]?></td>
        <td><?=$partes[18]?></td>
        <td><?=$partes[19]?></td>
        <td><?=$partes[20]?></td>
        <td><?=$partes[21]?></td>
        <td><?=$partes[22]?></td>

    </tr>

    <?php } ?>

</table>