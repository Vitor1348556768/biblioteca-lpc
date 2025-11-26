<?php
require 'config.php';
require 'auth.php';
requireLogin();

$livro_id = (int) ($_POST['livro_id'] ?? 0);
$user_id = $_SESSION['user_id'];

if ($livro_id > 0) {
    $stmt = $conn->prepare("SELECT id FROM favoritos WHERE user_id = ? AND livro_id = ?");
    $stmt->bind_param('ii', $user_id, $livro_id);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($fav = $res->fetch_assoc()) {
        $del = $conn->prepare("DELETE FROM favoritos WHERE id = ?");
        $del->bind_param('i', $fav['id']);
        $del->execute();
    } else {
        $ins = $conn->prepare("INSERT INTO favoritos (user_id, livro_id) VALUES (?,?)");
        $ins->bind_param('ii', $user_id, $livro_id);
        $ins->execute();
    }
}

header('Location: livro.php?id=' . $livro_id);
exit;
