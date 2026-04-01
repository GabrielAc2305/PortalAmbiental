<?php
require_once 'conexao.php';
require_once 'verifica_login.php';
// NÃO usar requireAdmin() aqui - qualquer usuário logado pode publicar!

$pdo = conectar();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = trim($_POST['titulo'] ?? '');
    $conteudo = trim($_POST['noticia'] ?? '');
    
    $erros = [];
    if (strlen($titulo) < 5) $erros[] = 'Título deve ter pelo menos 5 caracteres.';
    if (strlen($conteudo) < 20) $erros[] = 'Conteúdo deve ter pelo menos 20 caracteres.';
    
    $imagem = null;
    if (!empty($_FILES['imagem']['name'])) {
        $imagem = uploadImagem($_FILES['imagem']);
        if (!$imagem) {
            $erros[] = 'Erro ao fazer upload da imagem. Use JPG, PNG ou WebP.';
        }
    }
    
    if (empty($erros)) {
        $stmt = $pdo->prepare("INSERT INTO noticias (titulo, noticia, autor, imagem) VALUES (?, ?, ?, ?)");
        if ($stmt->execute([$titulo, $conteudo, $_SESSION['usuario_id'], $imagem])) {
            mensagem('sucesso', 'Notícia publicada com sucesso! 🎉');
            redirecionar('index.php');
        } else {
            mensagem('erro', 'Erro ao publicar. Tente novamente.');
        }
    } else {
        foreach($erros as $erro) mensagem('erro', $erro);
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nova Notícia - Impacto Verde</title>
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
                    <li><a href="perfil.php"><i class="bi bi-person"></i> Perfil</a></li>
                    <li><a href="nova_noticia.php" class="btn-destaque"><i class="bi bi-plus-circle"></i> Publicar</a></li>
                    <li><a href="logout.php"><i class="bi bi-box-arrow-right"></i> Sair</a></li>
                    <li><button class="theme-toggle" id="themeToggle">🌙</button></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="container py-4">
        <?php exibirFlash(); ?>
        
        <div class="auth-card" style="max-width: 700px;">
            <h3 class="mb-4"><i class="bi bi-pencil-square"></i> Nova Publicação</h3>
            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label><i class="bi bi-card-heading"></i> Título *</label>
                    <input type="text" name="titulo" required placeholder="Digite um título atraente">
                </div>
                
                <div class="form-group">
                    <label><i class="bi bi-image"></i> Imagem (opcional)</label>
                    <input type="file" name="imagem" accept="image/*" class="form-control">
                    <small class="text-muted">Formatos: JPG, PNG, WebP</small>
                </div>
                
                <div class="form-group">
                    <label><i class="bi bi-file-text"></i> Conteúdo *</label>
                    <textarea name="noticia" required placeholder="Escreva sua notícia aqui..." style="min-height: 200px;"></textarea>
                </div>
                
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-lg">
                        <i class="bi bi-check-circle"></i> Publicar
                    </button>
                    <a href="index.php" class="btn btn-outline btn-lg">
                        <i class="bi bi-x-circle"></i> Cancelar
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