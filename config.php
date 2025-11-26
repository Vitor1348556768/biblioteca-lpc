<?php
$host = 'localhost';
$db   = 'biblioteca';
$user = 'root';      // ajuste se tiver senha no MySQL
$pass = '';          // padrão XAMPP é vazio

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die('Erro na conexão: ' . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
?>
