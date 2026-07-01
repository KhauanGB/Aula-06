<?php

include "recuperar.php";
include "cabecalho-lista.html";

?>

<a href="cadastrar.php">Cadastrar Livro</a>

<br><br>

<table border="1">

    <tr>
        <th>ID</th>
        <th>Título</th>
        <th>Autor</th>
        <th>Status</th>
        <th>Ações</th>
    </tr>

    <?php

    while($linha = $resultado->fetch_assoc()){

        echo "<tr>";

        echo "<td>".$linha["id"]."</td>";
        echo "<td>".$linha["titulo"]."</td>";
        echo "<td>".$linha["autor"]."</td>";
        echo "<td>".$linha["status"]."</td>";

        echo "<td>";
        echo "<a href='editar.php?id=".$linha["id"]."'>Editar</a> | ";
        echo "<a href='excluir.php?id=".$linha["id"]."'>Excluir</a>";
        echo "</td>";

        echo "</tr>";

    }

    ?>

</table>