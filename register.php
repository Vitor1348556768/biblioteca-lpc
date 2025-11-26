<?php
require 'config.php';
require 'auth.php';

if (isLogged()) {
    header('Location: index.php');
    exit;
}

$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome  = $_POST['nome'] ?? '';
    $email = $_POST['email'] ?? '';
    $senha = $_POST['senha'] ?? '';

    if ($nome && $email && $senha) {
        $hash = password_hash($senha, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (nome, email, senha) VALUES (?,?,?)");
        $stmt->bind_param('sss', $nome, $email, $hash);
        if ($stmt->execute()) {
            $msg = 'Cadastro realizado! Agora faça login.';
        } else {
            $msg = 'Erro ao cadastrar (verifique se o e-mail já não está em uso).';
        }
    } else {
        $msg = 'Preencha todos os campos.';
    }
}

include 'header.php';
?>
<h1>Registrar</h1>
<div class="form-auth">
    <?php if ($msg): ?><p><?php echo $msg; ?></p><?php endif; ?>
    <form method="post">
        <label>Nome</label>
        <input type="text" name="nome" required>
        <label>E-mail</label>
        <input type="email" name="email" required>
        <label>Senha</label>
        <input type="password" name="senha" required>
        <button class="btn btn-primary" type="submit">Registrar</button>
    </form>
</div>
<?php include 'footer.php'; ?>
