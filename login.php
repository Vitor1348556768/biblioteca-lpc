<?php
require 'config.php';
require 'auth.php';

if (isLogged()) {
    header('Location: index.php');
    exit;
}

$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $senha = $_POST['senha'] ?? '';

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($user = $res->fetch_assoc()) {
        if (password_verify($senha, $user['senha'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['nome']   = $user['nome'];
            $_SESSION['role']   = $user['role'];
            header('Location: index.php');
            exit;
        }
    }
    $msg = 'E-mail ou senha inválidos';
}

include 'header.php';
?>
<h1>Login</h1>
<div class="form-auth">
    <?php if ($msg): ?><p class="msg-erro"><?php echo $msg; ?></p><?php endif; ?>
    <form method="post">
        <label>E-mail</label>
        <input type="email" name="email" required>
        <label>Senha</label>
        <input type="password" name="senha" required>
        <button class="btn btn-primary" type="submit">Entrar</button>
    </form>
</div>
<?php include 'footer.php'; ?>
