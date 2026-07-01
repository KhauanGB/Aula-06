<?php
include "recuperar.php";
include "cabecalho-lista.html";
?>

<table border="1">

<tr>
    <th>ID</th>
    <th>Título</th>
    <th>Autor</th>
    <th>Status</th>
</tr>

<?php

while($linha = $resultado->fetch_assoc()){

    echo "<tr>";

    echo "<td>".$linha["id"]."</td>";
    echo "<td>".$linha["titulo"]."</td>";
    echo "<td>".$linha["autor"]."</td>";
    echo "<td>".$linha["status"]."</td>";

    echo "</tr>";

}

?>

</table>