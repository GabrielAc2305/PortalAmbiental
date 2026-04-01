<?php
require_once 'conexao.php';
require_once 'verifica_login.php';

$pdo = conectar();
$usuario_id = $_SESSION['usuario_id'];

$stmt = $pdo->prepare("SELECT * FROM usuarios WHERE id = ?");
$stmt->execute([$usuario_id]);
$usuario = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $bio = trim($_POST['bio'] ?? '');
    $senha_atual = $_POST['senha_atual'] ?? '';
    $nova_senha = $_POST['nova_senha'] ?? '';
    
    $erros = [];
    
    if (strlen($nome) < 3) $erros[] = 'Nome deve ter pelo menos 3 caracteres.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $erros[] = 'E-mail inválido.';
    
    $foto = $usuario['foto'];
    if (!empty($_FILES['foto']['name'])) {
        $novaFoto = uploadImagem($_FILES['foto'], 'imagens/');
        if ($novaFoto) {
            if ($foto && file_exists($foto)) {
                unlink($foto);
            }
            $foto = $novaFoto;
        } else {
            $erros[] = 'Erro ao fazer upload da foto.';
        }
    }
    
    if ($nova_senha !== '' && strlen($nova_senha) < 6) {
        $erros[] = 'Nova senha deve ter pelo menos 6 caracteres.';
    }
    
    if ($email !== $usuario['email']) {
        $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = ? AND id != ?");
        $stmt->execute([$email, $usuario_id]);
        if ($stmt->fetch()) $erros[] = 'Este e-mail já está em uso.';
    }
    
    if (empty($erros)) {
        if ($nova_senha !== '') {
            $hash = hashSenha($nova_senha);
            $stmt = $pdo->prepare("UPDATE usuarios SET nome = ?, email = ?, bio = ?, foto = ?, senha = ? WHERE id = ?");
            $stmt->execute([$nome, $email, $bio, $foto, $hash, $usuario_id]);
        } else {
            $stmt = $pdo->prepare("UPDATE usuarios SET nome = ?, email = ?, bio = ?, foto = ? WHERE id = ?");
            $stmt->execute([$nome, $email, $bio, $foto, $usuario_id]);
        }
        
        $_SESSION['usuario_nome'] = $nome;
        mensagem('sucesso', 'Perfil atualizado com sucesso! ✓');
        redirecionar('perfil.php');
    } else {
        foreach($erros as $erro) mensagem('erro', $erro);
    }
}

// Estatísticas do usuário
$stmt = $pdo->prepare("SELECT COUNT(*) as total FROM noticias WHERE autor = ?");
$stmt->execute([$usuario_id]);
$total_noticias = $stmt->fetch()['total'];

$stmt = $pdo->prepare("SELECT SUM(visualizacoes) as total FROM noticias WHERE autor = ?");
$stmt->execute([$usuario_id]);
$total_views = $stmt->fetch()['total'] ?? 0;
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meu Perfil - Impacto Verde</title>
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
                    <?php if(ehAdmin()): ?>
                        <li><a href="admin.php" class="btn-destaque"><i class="bi bi-shield-lock"></i> Admin</a></li>
                    <?php endif; ?>
                    <li><a href="perfil.php" class="ativo"><i class="bi bi-person"></i> Perfil</a></li>
                    <li><a href="nova_noticia.php" class="btn-destaque"><i class="bi bi-plus-circle"></i> Publicar</a></li>
                    <li><a href="logout.php"><i class="bi bi-box-arrow-right"></i> Sair</a></li>
                    <li><button class="theme-toggle" id="themeToggle">🌙</button></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="container py-4">
        <?php exibirFlash(); ?>
        
        <div class="perfil-card">
            <div class="perfil-header">
                <div class="perfil-avatar">
                    <?php if(!empty($usuario['foto']) && file_exists($usuario['foto'])): ?>
                        <img src="<?= htmlspecialchars($usuario['foto']) ?>" alt="<?= htmlspecialchars($usuario['nome']) ?>">
                    <?php else: ?>
                        <i class="bi bi-person-fill"></i>
                    <?php endif; ?>
                </div>
                <div class="perfil-info">
                    <h2><?= htmlspecialchars($usuario['nome']) ?></h2>
                    <p><i class="bi bi-envelope"></i> <?= htmlspecialchars($usuario['email']) ?></p>
                    <p><i class="bi bi-calendar"></i> Membro desde <?= formatarData($usuario['criado_em']) ?></p>
                    <?php if(!empty($usuario['bio'])): ?>
                        <p class="mt-2"><i class="bi bi-info-circle"></i> <?= nl2br(htmlspecialchars($usuario['bio'])) ?></p>
                    <?php endif; ?>
                </div>
                <div class="ms-auto text-center">
                    <div class="dashboard-stats" style="margin: 0;">
                        <div class="stat-card">
                            <h3><?= $total_noticias ?></h3>
                            <p>Publicações</p>
                        </div>
                        <div class="stat-card">
                            <h3><?= number_format($total_views) ?></h3>
                            <p>Visualizações</p>
                        </div>
                    </div>
                </div>
            </div>

            <h3 class="mb-4"><i class="bi bi-pencil-square"></i> Editar Perfil</h3>
            <form method="POST" enctype="multipart/form-data">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label><i class="bi bi-person-fill"></i> Nome Completo *</label>
                            <input type="text" name="nome" required value="<?= htmlspecialchars($usuario['nome']) ?>">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label><i class="bi bi-envelope-fill"></i> E-mail *</label>
                            <input type="email" name="email" required value="<?= htmlspecialchars($usuario['email']) ?>">
                        </div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label><i class="bi bi-card-text"></i> Biografia</label>
                    <textarea name="bio" placeholder="Conte um pouco sobre você..."><?= htmlspecialchars($usuario['bio'] ?? '') ?></textarea>
                </div>
                
                <div class="form-group">
                    <label><i class="bi bi-image"></i> Foto de Perfil</label>
                    <?php if(!empty($usuario['foto']) && file_exists($usuario['foto'])): ?>
                        <img src="<?= htmlspecialchars($usuario['foto']) ?>" 
                             alt="Atual" 
                             style="max-height: 100px; border-radius: 8px;" 
                             class="mb-2">
                    <?php endif; ?>
                    <input type="file" name="foto" accept="image/*" class="form-control">
                </div>
                
                <hr class="my-4">
                
                <h5 class="mb-3"><i class="bi bi-lock"></i> Alterar Senha (opcional)</h5>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Senha Atual *</label>
                            <input type="password" name="senha_atual" placeholder="Necessária para salvar alterações">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Nova Senha</label>
                            <input type="password" name="nova_senha" placeholder="Deixe em branco para manter">
                        </div>
                    </div>
                </div>
                
                <div class="d-flex gap-2 flex-wrap mt-4">
                    <button type="submit" class="btn btn-lg">
                        <i class="bi bi-check-circle"></i> Salvar Alterações
                    </button>
                    <a href="index.php" class="btn btn-outline btn-lg">
                        <i class="bi bi-arrow-left"></i> Voltar
                    </a>
                </div>
            </form>
        </div>
    </main>

    <footer>
        <div class="container">
            <div class="footer-bottom">
                <p>&copy; <?= date('Y') ?> Impacto Verde. 🌱</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>
</body>
</html>