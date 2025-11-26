<?php
require 'config.php';
require 'auth.php';
requireLogin();

$user_id = $_SESSION['user_id'];

$sql = "SELECT l.*, c.nome AS categoria
        FROM favoritos f
        JOIN livros l ON l.id = f.livro_id
        JOIN categorias c ON c.id = l.categoria_id
        WHERE f.user_id = ?
        ORDER BY f.created_at DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $user_id);
$stmt->execute();
$livros = $stmt->get_result();

include 'header.php';
?>
<h1>Meus Favoritos</h1>

<div class="lista-livros">
    <?php while ($l = $livros->fetch_assoc()): ?>
        <div class="card-livro">
            <?php if (!empty($l['capa_url'])): ?>
                <img src="<?php echo htmlspecialchars($l['capa_url']); ?>" alt="Capa do livro" class="capa-livro">
            <?php endif; ?>
            <h3><?php echo htmlspecialchars($l['titulo']); ?></h3>
            <p><?php echo htmlspecialchars($l['autor']); ?></p>
            <p><strong>Categoria:</strong> <?php echo htmlspecialchars($l['categoria']); ?></p>
            <a class="btn btn-primary" href="livro.php?id=<?php echo $l['id']; ?>">Ver detalhes</a>
        </div>
    <?php endwhile; ?>
</div>

<?php include 'footer.php'; ?>
