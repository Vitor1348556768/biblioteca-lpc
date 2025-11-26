<?php
require 'config.php';

$nome  = 'Administrador';
$email = 'admin@biblioteca.com';
$senha = 'admin123';
$role  = 'admin';

$hash = password_hash($senha, PASSWORD_DEFAULT);

$stmt = $conn->prepare("INSERT INTO users (nome, email, senha, role) VALUES (?,?,?,?)");
$stmt->bind_param('ssss', $nome, $email, $hash, $role);

if ($stmt->execute()) {
    echo "Admin criado com sucesso!<br>";
    echo "Login: " . htmlspecialchars($email) . "<br>";
    echo "Senha: " . htmlspecialchars($senha) . "<br>";
} else {
    echo "Erro ao criar admin (talvez o e-mail já exista).";
}
?>
