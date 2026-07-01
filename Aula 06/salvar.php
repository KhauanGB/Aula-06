<?php

include "conexao.php";

$titulo = $_POST["titulo"];
$autor = $_POST["autor"];

$sql = $conn->prepare("INSERT INTO livros(titulo,autor,status) VALUES(?,?,1)");

$sql->bind_param("ss",$titulo,$autor);

$sql->execute();

$sql->close();

header("Location: index.php");

?>