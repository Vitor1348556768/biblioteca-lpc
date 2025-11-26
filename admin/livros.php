<?php
require '../config.php';
require '../auth.php';
requireAdmin();

$action = $_GET['action'] ?? 'list';
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

// Pastas de upload
$capaDir = '../capas/';
$booksDir = '../books/';

if ($action === 'delete' && $id) {
    $stmt = $conn->prepare("DELETE FROM livros WHERE id = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    header('Location: livros.php');
    exit;
}

include '../header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = $_POST['titulo'] ?? '';
    $autor = $_POST['autor'] ?? '';
    $categoria_id = (int) ($_POST['categoria_id'] ?? 0);
    $ano = $_POST['ano'] !== '' ? (int) $_POST['ano'] : null;
    $descricao = $_POST['descricao'] ?? '';
    $conteudo_html = $_POST['conteudo_html'] ?? '';

    $capa_url = $_POST['capa_atual'] ?? '';
    $arquivo_pdf = $_POST['pdf_atual'] ?? '';
    $arquivo_txt = $_POST['txt_atual'] ?? '';

    // Upload da capa
    if (!empty($_FILES['capa']['name'])) {
        $nome = time() . '_' . basename($_FILES['capa']['name']);
        $destino = $capaDir . $nome;
        if (move_uploaded_file($_FILES['capa']['tmp_name'], $destino)) {
            $capa_url = 'capas/' . $nome;
        }
    }

    // Upload PDF
    if (!empty($_FILES['arquivo_pdf']['name'])) {
        $nome = time() . '_' . basename($_FILES['arquivo_pdf']['name']);
        $destino = $booksDir . $nome;
        if (move_uploaded_file($_FILES['arquivo_pdf']['tmp_name'], $destino)) {
            $arquivo_pdf = 'books/' . $nome;
        }
    }

    // Upload TXT
    if (!empty($_FILES['arquivo_txt']['name'])) {
        $nome = time() . '_' . basename($_FILES['arquivo_txt']['name']);
        $destino = $booksDir . $nome;
        if (move_uploaded_file($_FILES['arquivo_txt']['tmp_name'], $destino)) {
            $arquivo_txt = 'books/' . $nome;
        }
    }

    if ($action === 'edit' && $id) {
        $stmt = $conn->prepare("UPDATE livros 
                                SET titulo=?, autor=?, categoria_id=?, ano=?, descricao=?, capa_url=?, arquivo_pdf=?, arquivo_txt=?, conteudo_html=? 
                                WHERE id=?");
        $stmt->bind_param('ssissssssi', $titulo, $autor, $categoria_id, $ano, $descricao, $capa_url, $arquivo_pdf, $arquivo_txt, $conteudo_html, $id);
        $stmt->execute();
    } else {
        $stmt = $conn->prepare("INSERT INTO livros (titulo, autor, categoria_id, ano, descricao, capa_url, arquivo_pdf, arquivo_txt, conteudo_html) 
                                VALUES (?,?,?,?,?,?,?,?,?)");
        $stmt->bind_param('ssissssss', $titulo, $autor, $categoria_id, $ano, $descricao, $capa_url, $arquivo_pdf, $arquivo_txt, $conteudo_html);
        $stmt->execute();
    }
    header('Location: livros.php');
    exit;
}

$categorias = $conn->query("SELECT * FROM categorias ORDER BY nome");

if ($action === 'new' || ($action === 'edit' && $id)):
    $livro = [
        'titulo' => '',
        'autor' => '',
        'categoria_id' => '',
        'ano' => '',
        'descricao' => '',
        'capa_url' => '',
        'arquivo_pdf' => '',
        'arquivo_txt' => '',
        'conteudo_html' => ''
    ];
    if ($action === 'edit') {
        $stmt = $conn->prepare("SELECT * FROM livros WHERE id = ?");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $res = $stmt->get_result();
        $livro = $res->fetch_assoc();
    }
?>
    <h1><?php echo $action === 'edit' ? 'Editar livro' : 'Novo livro'; ?></h1>
    <form method="post" enctype="multipart/form-data">
        <label>Título</label><br>
        <input type="text" name="titulo" value="<?php echo htmlspecialchars($livro['titulo']); ?>" required><br>
        <label>Autor</label><br>
        <input type="text" name="autor" value="<?php echo htmlspecialchars($livro['autor']); ?>" required><br>
        <label>Categoria</label><br>
        <select name="categoria_id" required>
            <option value="">Selecione</option>
            <?php while ($c = $categorias->fetch_assoc()): ?>
                <option value="<?php echo $c['id']; ?>" 
                    <?php if ($livro['categoria_id'] == $c['id']) echo 'selected'; ?>>
                    <?php echo htmlspecialchars($c['nome']); ?>
                </option>
            <?php endwhile; ?>
        </select><br>
        <label>Ano</label><br>
        <input type="number" name="ano" value="<?php echo htmlspecialchars($livro['ano']); ?>"><br>
        <label>Descrição</label><br>
        <textarea name="descricao" rows="3" cols="40"><?php echo htmlspecialchars($livro['descricao']); ?></textarea><br><br>

        <label>Capa (imagem)</label><br>
        <?php if (!empty($livro['capa_url'])): ?>
            <img src="../<?php echo htmlspecialchars($livro['capa_url']); ?>" alt="Capa atual" style="max-width:120px; display:block; margin-bottom:6px;">
        <?php endif; ?>
        <input type="file" name="capa"><br>
        <input type="hidden" name="capa_atual" value="<?php echo htmlspecialchars($livro['capa_url']); ?>">

        <br>
        <label>Arquivo PDF</label><br>
        <?php if (!empty($livro['arquivo_pdf'])): ?>
            <p>Atual: <?php echo htmlspecialchars($livro['arquivo_pdf']); ?></p>
        <?php endif; ?>
        <input type="file" name="arquivo_pdf"><br>
        <input type="hidden" name="pdf_atual" value="<?php echo htmlspecialchars($livro['arquivo_pdf']); ?>">

        <br>
        <label>Arquivo TXT</label><br>
        <?php if (!empty($livro['arquivo_txt'])): ?>
            <p>Atual: <?php echo htmlspecialchars($livro['arquivo_txt']); ?></p>
        <?php endif; ?>
        <input type="file" name="arquivo_txt"><br>
        <input type="hidden" name="txt_atual" value="<?php echo htmlspecialchars($livro['arquivo_txt']); ?>">

        <br>
        <label>Conteúdo digitado (HTML simples)</label><br>
        <textarea name="conteudo_html" rows="6" cols="60"><?php echo htmlspecialchars($livro['conteudo_html']); ?></textarea><br><br>

        <button class="btn btn-primary" type="submit">Salvar</button>
        <a class="btn btn-sec" href="livros.php">Cancelar</a>
    </form>

<?php
else:
    $res = $conn->query("SELECT l.id, l.titulo, l.autor, c.nome AS categoria FROM livros l JOIN categorias c ON c.id = l.categoria_id ORDER BY l.titulo");
?>
    <h1>Gerenciar livros</h1>
    <p><a class="btn btn-primary" href="livros.php?action=new">+ Novo livro</a></p>
    <table class="table-admin">
        <tr>
            <th>ID</th><th>Título</th><th>Autor</th><th>Categoria</th><th>Ações</th>
        </tr>
        <?php while ($l = $res->fetch_assoc()): ?>
            <tr>
                <td><?php echo $l['id']; ?></td>
                <td><?php echo htmlspecialchars($l['titulo']); ?></td>
                <td><?php echo htmlspecialchars($l['autor']); ?></td>
                <td><?php echo htmlspecialchars($l['categoria']); ?></td>
                <td>
                    <a href="livros.php?action=edit&id=<?php echo $l['id']; ?>">Editar</a> |
                    <a href="livros.php?action=delete&id=<?php echo $l['id']; ?>" 
                       onclick="return confirm('Tem certeza que deseja excluir?');">
                       Excluir
                    </a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
<?php
endif;

include '../footer.php';
?>
