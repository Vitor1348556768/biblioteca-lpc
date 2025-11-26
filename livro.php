<?php
require 'config.php';
require 'auth.php';

if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit;
}
$id = (int) $_GET['id'];

$stmt = $conn->prepare("SELECT l.*, c.nome AS categoria 
                        FROM livros l 
                        JOIN categorias c ON c.id = l.categoria_id
                        WHERE l.id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$livro = $stmt->get_result()->fetch_assoc();

if (!$livro) {
    die('Livro não encontrado.');
}

$isFav = false;
if (isLogged()) {
    $stmtFav = $conn->prepare("SELECT id FROM favoritos WHERE user_id = ? AND livro_id = ?");
    $stmtFav->bind_param('ii', $_SESSION['user_id'], $id);
    $stmtFav->execute();
    $resFav = $stmtFav->get_result();
    $isFav = $resFav->num_rows > 0;
}

// Verificar se possui conteúdo para leitura
$temConteudo = !empty($livro['arquivo_pdf']) || !empty($livro['arquivo_txt']) || !empty($livro['conteudo_html']);

include 'header.php';
?>
<h1><?php echo htmlspecialchars($livro['titulo']); ?></h1>

<div class="lista-livros" style="grid-template-columns: 1.2fr 2fr;">
    <div class="card-livro">
        <?php if (!empty($livro['capa_url'])): ?>
            <img src="<?php echo htmlspecialchars($livro['capa_url']); ?>" alt="Capa do livro" class="capa-livro">
        <?php endif; ?>
        <?php if (isLogged()): ?>
            <form method="post" action="toggle_favorito.php">
                <input type="hidden" name="livro_id" value="<?php echo $livro['id']; ?>">
                <button class="btn btn-primary" type="submit">
                    <?php echo $isFav ? 'Remover dos Favoritos' : 'Adicionar aos Favoritos'; ?>
                </button>
            </form>
        <?php else: ?>
            <p><a href="login.php">Faça login</a> para adicionar aos favoritos.</p>
        <?php endif; ?>
        <?php if ($temConteudo): ?>
            <a class="btn btn-sec" href="ler.php?id=<?php echo $livro['id']; ?>">Ler online</a>
        <?php endif; ?>
    </div>

    <div class="card-livro">
        <p><strong>Autor:</strong> <?php echo htmlspecialchars($livro['autor']); ?></p>
        <p><strong>Categoria:</strong> <?php echo htmlspecialchars($livro['categoria']); ?></p>
        <?php if ($livro['ano']): ?>
            <p><strong>Ano:</strong> <?php echo $livro['ano']; ?></p>
        <?php endif; ?>
        <?php if ($livro['idioma']): ?>
            <p><strong>Idioma:</strong> Português</p>
        <?php endif; ?>
        <?php if ($livro['descricao']): ?>
            <p><?php echo nl2br(htmlspecialchars($livro['descricao'])); ?></p>
        <?php else: ?>
        <?php endif; ?>
    </div>
</div>

<?php include 'footer.php'; ?>
