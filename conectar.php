<?php

$host = "localhost";
$user = "root";
$pass = "aluno";
$banco = "sistema_login_basico";

$conn = new mysqli($host, $user, $pass, $banco);

if ($conn->connect_error) {
    die("Falha na conexão:" . $conn->connect_error);
}
 

?>