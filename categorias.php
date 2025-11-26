<?php
require 'config.php';
require 'auth.php';
include 'header.php';

$cats = $conn->query("SELECT * FROM categorias ORDER BY nome");
?>
<h1>Categorias</h1>
<ul class="lista-categorias">
    <?php while ($c = $cats->fetch_assoc()): ?>
        <li>
            <a href="categorias.php?cat=<?php echo $c['id']; ?>">
                <?php echo htmlspecialchars($c['nome']); ?>
            </a>
        </li>
    <?php endwhile; ?>
</ul>

<?php
if (isset($_GET['cat'])):
    $cat_id = (int) $_GET['cat'];
    $stmt = $conn->prepare("SELECT l.*, c.nome AS categoria FROM livros l JOIN categorias c ON c.id = l.categoria_id WHERE l.categoria_id = ?");
    $stmt->bind_param('i', $cat_id);
    $stmt->execute();
    $livros = $stmt->get_result();
?>
    <h2>Livros da categoria selecionada</h2>
    <div class="lista-livros">
        <?php while ($l = $livros->fetch_assoc()): ?>
            <div class="card-livro">
                <?php if (!empty($l['capa_url'])): ?>
                    <img src="<?php echo htmlspecialchars($l['capa_url']); ?>" alt="Capa do livro" class="capa-livro">
                <?php endif; ?>
                <h3><?php echo htmlspecialchars($l['titulo']); ?></h3>
                <p><?php echo htmlspecialchars($l['autor']); ?></p>
                <a class="btn btn-primary" href="livro.php?id=<?php echo $l['id']; ?>">Ver detalhes</a>
            </div>
        <?php endwhile; ?>
    </div>
<?php endif; ?>

<?php include 'footer.php'; ?>
