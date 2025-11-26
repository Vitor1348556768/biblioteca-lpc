<?php
require '../config.php';
require '../auth.php';
requireAdmin();

// Contagens para dashboard
$totalLivros = $conn->query("SELECT COUNT(*) AS total FROM livros")->fetch_assoc()['total'] ?? 0;
$totalUsers  = $conn->query("SELECT COUNT(*) AS total FROM users")->fetch_assoc()['total'] ?? 0;
$totalFav    = $conn->query("SELECT COUNT(*) AS total FROM favoritos")->fetch_assoc()['total'] ?? 0;

include '../header.php';
?>
<h1>Painel de Administração</h1>
<p>Bem-vindo ao painel da Ler para Crescer. Aqui você gerencia livros, categorias e usuários.</p>

<div class="admin-dashboard">
    <div class="card-admin">
        <h2>Livros cadastrados</h2>
        <p><strong><?php echo (int)$totalLivros; ?></strong> livros no sistema.</p>
        <a class="btn btn-primary" href="livros.php">Gerenciar livros</a>
    </div>
    <div class="card-admin">
        <h2>Usuários</h2>
        <p><strong><?php echo (int)$totalUsers; ?></strong> usuários registrados.</p>
    </div>
    <div class="card-admin">
        <h2>Favoritos</h2>
        <p><strong><?php echo (int)$totalFav; ?></strong> marcações de favoritos.</p>
    </div>
</div>

<?php include '../footer.php'; ?>
