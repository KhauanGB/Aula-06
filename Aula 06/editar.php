<?php

include "conexao.php";

$id = $_GET["id"];

$sql = "SELECT * FROM livros WHERE id=$id";

$resultado = $conn->query($sql);

$livro = $resultado->fetch_assoc();

?>

<form action="atualizar.php" method="POST">

ID:<br>
<input type="text" name="id" value="<?php echo $livro["id"]; ?>" readonly><br><br>

Título:<br>
<input type="text" name="titulo" value="<?php echo $livro["titulo"]; ?>"><br><br>

Autor:<br>
<input type="text" name="autor" value="<?php echo $livro["autor"]; ?>"><br><br>

<input type="submit" value="Atualizar">

</form>