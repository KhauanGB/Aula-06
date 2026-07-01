<?php

$conn = new mysqli("localhost","root","","biblioteca");

if($conn->connect_error){
    die("Erro na conexão.");
}

?>