<?php
require 'config.php';
require 'auth.php';

$q = $_GET['q'] ?? '';

$result = null;
if ($q !== '') {
    $like = '%' . $q . '%';
    $stmt = $conn->prepare("SELECT l.*, c.nome AS categoria
                            FROM livros l
                            JOIN categorias c ON c.id = l.categoria_id
                            WHERE l.titulo LIKE ? OR l.autor LIKE ?
                            ORDER BY l.titulo");
    $stmt->bind_param('ss', $like, $like);
    $stmt->execute();
    $result = $stmt->get_result();
}

include 'header.php';
?>
<h1>Buscar livros</h1>
<form method="get" class="form-busca">
    <input type="text" name="q" placeholder="Título ou autor" value="<?php echo htmlspecialchars($q); ?>">
    <button class="btn btn-primary" type="submit">Buscar</button>
</form>

<?php if ($q !== ''): ?>
    <h2>Resultados para "<?php echo htmlspecialchars($q); ?>"</h2>
    <div class="lista-livros">
        <?php if ($result && $result->num_rows): ?>
            <?php while ($l = $result->fetch_assoc()): ?>
                <div class="card-livro">
                    <?php if (!empty($l['capa_url'])): ?>
                        <img src="<?php echo htmlspecialchars($l['capa_url']); ?>" alt="Capa do livro" class="capa-livro">
                    <?php endif; ?>
                    <h3><?php echo htmlspecialchars($l['titulo']); ?></h3>
                    <p><strong>Autor:</strong> <?php echo htmlspecialchars($l['autor']); ?></p>
                    <p><strong>Categoria:</strong> <?php echo htmlspecialchars($l['categoria']); ?></p>
                    <a class="btn btn-primary" href="livro.php?id=<?php echo $l['id']; ?>">Ver detalhes</a>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>Nenhum livro encontrado.</p>
        <?php endif; ?>
    </div>
<?php endif; ?>

<?php include 'footer.php'; ?>
