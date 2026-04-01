<?php
require_once 'conexao.php';
require_once 'verifica_login.php';
requireAdmin();

$pdo = conectar();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';
    $confirmar = $_POST['confirmar'] ?? '';
    $admin = isset($_POST['admin']) ? 1 : 0;
    $bio = trim($_POST['bio'] ?? '');
    
    $erros = [];
    if (strlen($nome) < 3) $erros[] = 'Nome curto.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $erros[] = 'E-mail inválido.';
    if (strlen($senha) < 6) $erros[] = 'Senha curta.';
    if ($senha !== $confirmar) $erros[] = 'Senhas diferentes.';
    
    if (empty($erros)) {
        $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $erros[] = 'E-mail já cadastrado.';
        } else {
            $hash = hashSenha($senha);
            $stmt = $pdo->prepare("INSERT INTO usuarios (nome, email, senha, admin, bio) VALUES (?, ?, ?, ?, ?)");
            if ($stmt->execute([$nome, $email, $hash, $admin, $bio])) {
                mensagem('sucesso', 'Usuário cadastrado! ✓');
                redirecionar('admin_usuarios.php');
            }
        }
    }
    foreach($erros as $e) mensagem('erro', $e);
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Usuário - Impacto Verde</title>
    <link rel="icon" type="image/svg+xml" href="logo-icon.svg">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="oi.css">
</head>
<body>
    <header>
        <div class="container">
            <a href="index.php" class="logo">
                <img src="logo.svg" alt="Impacto Verde" height="40">
            </a>
            <nav>
                <ul>
                    <li><a href="admin.php"><i class="bi bi-shield-lock"></i> Admin</a></li>
                    <li><a href="admin_usuarios.php"><i class="bi bi-people"></i> Usuários</a></li>
                    <li><a href="logout.php"><i class="bi bi-box-arrow-right"></i> Sair</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <i class="bi bi-person-plus-fill"></i>
                <h3>Cadastrar Usuário</h3>
            </div>
            
            <?php exibirFlash(); ?>
            
            <form method="POST">
                <div class="form-group">
                    <label>Nome *</label>
                    <input type="text" name="nome" required>
                </div>
                <div class="form-group">
                    <label>E-mail *</label>
                    <input type="email" name="email" required>
                </div>
                <div class="form-group">
                    <label>Senha *</label>
                    <input type="password" name="senha" required>
                </div>
                <div class="form-group">
                    <label>Confirmar Senha *</label>
                    <input type="password" name="confirmar" required>
                </div>
                <div class="form-group">
                    <label>Biografia</label>
                    <textarea name="bio"></textarea>
                </div>
                <div class="form-group">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="admin" id="admin">
                        <label class="form-check-label" for="admin">É Administrador</label>
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-lg">Cadastrar</button>
                    <a href="admin_usuarios.php" class="btn btn-outline btn-lg">Cancelar</a>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>
</body>
</html>