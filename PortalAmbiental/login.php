<?php
require_once 'conexao.php';
require_once 'funcoes.php';

if (estaLogado()) {
    if (ehAdmin()) {
        redirecionar('admin.php');
    } else {
        redirecionar('perfil.php');
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $senha = $_POST['senha'] ?? '';
    
    if ($email && $senha) {
        $pdo = conectar();
        $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);
        $usuario = $stmt->fetch();
        
        if ($usuario) {
            if (verificarSenha($senha, $usuario['senha'])) {
                $_SESSION['usuario_id'] = $usuario['id'];
                $_SESSION['usuario_nome'] = $usuario['nome'];
                $_SESSION['usuario_email'] = $usuario['email'];
                $_SESSION['usuario_admin'] = $usuario['admin'];
                
                if ($usuario['admin'] == 1) {
                    mensagem('sucesso', 'Bem-vindo, Administrador ' . htmlspecialchars($usuario['nome']) . '! 🌿');
                    redirecionar('admin.php');
                } else {
                    mensagem('sucesso', 'Bem-vindo de volta, ' . htmlspecialchars($usuario['nome']) . '! 🌿');
                    redirecionar('perfil.php');
                }
            } else {
                mensagem('erro', 'Senha incorreta.');
            }
        } else {
            mensagem('erro', 'E-mail não encontrado. Contate o administrador.');
        }
    } else {
        mensagem('erro', 'Preencha e-mail e senha.');
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Entrar - Impacto Verde</title>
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
                    <li><a href="index.php"><i class="bi bi-house"></i> Início</a></li>
                    <li><a href="sobre.php"><i class="bi bi-info-circle"></i> Quem Somos</a></li>
                    <li><a href="contato.php"><i class="bi bi-envelope"></i> Contato</a></li>
                    <li><button class="theme-toggle" id="themeToggle">🌙</button></li>
                </ul>
            </nav>
        </div>
    </header>

    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <img src="logo-icon.svg" alt="Impacto Verde" height="80" style="margin-bottom: 1rem;">
                <h3>Bem-vindo!</h3>
                <p>Faça login para acessar o sistema</p>
            </div>
            
            <?php exibirFlash(); ?>
            
            <form method="POST">
                <div class="form-group">
                    <label><i class="bi bi-envelope-fill"></i> E-mail</label>
                    <input type="email" name="email" required placeholder="seu@email.com">
                </div>
                
                <div class="form-group">
                    <label><i class="bi bi-lock-fill"></i> Senha</label>
                    <input type="password" name="senha" required placeholder="••••••••">
                </div>
                
                <button type="submit" class="btn w-100 btn-lg">
                    <i class="bi bi-box-arrow-in-right"></i> Entrar
                </button>
            </form>
            
            <div class="form-footer">
                <p><a href="index.php"><i class="bi bi-arrow-left"></i> Voltar ao início</a></p>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>
</body>
</html>