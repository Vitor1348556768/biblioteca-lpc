<?php
require 'config.php';
require 'auth.php';
include 'header.php';

$sql = "SELECT l.*, c.nome AS categoria 
        FROM livros l 
        JOIN categorias c ON c.id = l.categoria_id
        ORDER BY l.created_at DESC
        LIMIT 12";
$result = $conn->query($sql);
?>
<h1>Bem-vindo à Ler para Crescer</h1>
<p>Descubra histórias incríveis, conhecimento e aventuras sem limites — tudo em um só lugar.</p>

<h2>Livros adicionados recentemente</h2>
<div class="lista-livros">
    <?php while ($row = $result->fetch_assoc()): ?>
        <div class="card-livro">
            <?php if (!empty($row['capa_url'])): ?>
                <img src="<?php echo htmlspecialchars($row['capa_url']); ?>" alt="Capa do livro" class="capa-livro">
            <?php endif; ?>
            <h3><?php echo htmlspecialchars($row['titulo']); ?></h3>
            <p><strong>Autor:</strong> <?php echo htmlspecialchars($row['autor']); ?></p>
            <p><strong>Categoria:</strong> <?php echo htmlspecialchars($row['categoria']); ?></p>
            <a class="btn btn-primary" href="livro.php?id=<?php echo $row['id']; ?>">Ver detalhes</a>
        </div>
    <?php endwhile; ?>
</div>
<?php include 'footer.php'; ?>
