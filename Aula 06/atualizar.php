<?php

include "conexao.php";

$id = $_POST["id"];
$titulo = $_POST["titulo"];
$autor = $_POST["autor"];

$sql = $conn->prepare("UPDATE livros SET titulo=?, autor=? WHERE id=?");

$sql->bind_param("ssi",$titulo,$autor,$id);

$sql->execute();

$sql->close();

header("Location: index.php");

?>