<?php
require 'config.php';
require 'auth.php';

if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit;
}
$id = (int) $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM livros WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$livro = $stmt->get_result()->fetch_assoc();

if (!$livro) {
    die('Livro não encontrado.');
}

include 'header.php';
?>
<h1>Lendo: <?php echo htmlspecialchars($livro['titulo']); ?></h1>
<p><strong>Autor:</strong> <?php echo htmlspecialchars($livro['autor']); ?></p>

<?php if (!empty($livro['arquivo_pdf'])): ?>
    <p>Visualizando arquivo PDF:</p>
    <iframe class="reader-frame" src="<?php echo htmlspecialchars($livro['arquivo_pdf']); ?>"></iframe>
<?php elseif (!empty($livro['arquivo_txt'])): ?>
    <p>Visualizando texto:</p>
    <div class="reader-text">
        <?php
        $arquivo = $livro['arquivo_txt'];
        if (is_file($arquivo)) {
            echo nl2br(htmlspecialchars(file_get_contents($arquivo)));
        } else {
            echo 'Arquivo de texto não encontrado no servidor.';
        }
        ?>
    </div>
<?php elseif (!empty($livro['conteudo_html'])): ?>
    <p>Visualizando conteúdo:</p>
    <div class="reader-html">
        <?php echo $livro['conteudo_html']; ?>
    </div>
<?php else: ?>
    <p>Este livro ainda não possui conteúdo digital cadastrado para leitura online.</p>
<?php endif; ?>

<?php include 'footer.php'; ?>
