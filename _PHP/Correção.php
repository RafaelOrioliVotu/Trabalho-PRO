<?php
 $linhas = file("../Dados.txt", FILE_IGNORE_NEW_LINES);
?>

<table border="1">
    <tr>
        <th>DATA/HORA</th>
        <th>TIPO</th>
        <th>DADO-1</th>
        <th>DADO-2</th>
        <th>DADO-3</th>
        <th>DADO-4</th>
        <th>DADO-5</th>
        <th>DADO-6</th>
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
    </tr>

    <?php } ?>

</table>