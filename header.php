<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Ler para Crescer</title>
    <link rel="stylesheet" href="/biblioteca/style.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
<header>
    <div class="logo">📚 Ler para Crescer</div>
    <nav>
        <a href="/biblioteca/index.php">Início</a>
        <a href="/biblioteca/todos_livros.php">Todos os livros</a>
        <a href="/biblioteca/categorias.php">Categorias</a>
        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="/biblioteca/favoritos.php">Favoritos</a>
        <?php endif; ?>
        <a href="/biblioteca/search.php">Buscar</a>
        <?php if (isset($_SESSION['user_id'])): ?>
            <?php if ($_SESSION['role'] === 'admin'): ?>
                <a href="/biblioteca/admin/index.php">Admin</a>
            <?php endif; ?>
            <a href="/biblioteca/logout.php">Sair (<?php echo htmlspecialchars($_SESSION['nome']); ?>)</a>
        <?php else: ?>
            <a href="/biblioteca/login.php">Login</a>
            <a href="/biblioteca/register.php">Registrar</a>
        <?php endif; ?>
        <a class="whats" target="_blank"
           href="https://wa.me/5519992946702?text=Ol%C3%A1,%20preciso%20de%20ajuda%20na%20Ler%20para%20Crescer.">
           Suporte WhatsApp
        </a>
    </nav>
    <button class="menu-toggle" onclick="document.body.classList.toggle('nav-open')">☰</button>
</header>
<main>