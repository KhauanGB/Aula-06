<?php

include "conexao.php";

$id = $_GET["id"];

$sql = $conn->prepare("DELETE FROM livros WHERE id=?");

$sql->bind_param("i",$id);

$sql->execute();

$sql->close();

header("Location: index.php");

?>