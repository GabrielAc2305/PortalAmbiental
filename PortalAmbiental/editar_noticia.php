<?php
require_once 'conexao.php';
require_once 'verifica_login.php';
// NÃO usar requireAdmin() - autor ou admin pode editar!

$pdo = conectar();
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    mensagem('erro', 'Notícia não encontrada.');
    redirecionar('index.php');
}

// Busca a notícia
$stmt = $pdo->prepare("SELECT * FROM noticias WHERE id = ?");
$stmt->execute([$id]);
$noticia = $stmt->fetch();

if (!$noticia) {
    mensagem('erro', 'Notícia não encontrada.');
    redirecionar('index.php');
}

// Verifica permissão: é o autor OU é admin?
if ($_SESSION['usuario_id'] != $noticia['autor'] && !ehAdmin()) {
    mensagem('erro', 'Você só pode editar suas próprias notícias.');
    redirecionar('index.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = trim($_POST['titulo'] ?? '');
    $conteudo = trim($_POST['noticia'] ?? '');
    
    $erros = [];
    if (strlen($titulo) < 5) $erros[] = 'Título deve ter pelo menos 5 caracteres.';
    if (strlen($conteudo) < 20) $erros[] = 'Conteúdo deve ter pelo menos 20 caracteres.';
    
    $imagem = $noticia['imagem'];
    if (!empty($_FILES['imagem']['name'])) {
        $novaImagem = uploadImagem($_FILES['imagem']);
        if ($novaImagem) {
            if ($imagem && file_exists($imagem)) {
                unlink($imagem);
            }
            $imagem = $novaImagem;
        } else {
            $erros[] = 'Erro ao fazer upload da imagem.';
        }
    }
    
    if (empty($erros)) {
        $stmt = $pdo->prepare("UPDATE noticias SET titulo = ?, noticia = ?, imagem = ? WHERE id = ?");
        if ($stmt->execute([$titulo, $conteudo, $imagem, $id])) {
            mensagem('sucesso', 'Notícia atualizada com sucesso! ✏️');
            redirecionar('noticia.php?id=' . $id);
        } else {
            mensagem('erro', 'Erro ao atualizar notícia.');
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
    <title>Editar Notícia - Impacto Verde</title>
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
            <h3 class="mb-4"><i class="bi bi-pencil-square"></i> Editar Notícia</h3>
            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label><i class="bi bi-card-heading"></i> Título *</label>
                    <input type="text" name="titulo" required value="<?= htmlspecialchars($noticia['titulo']) ?>">
                </div>
                
                <div class="form-group">
                    <label><i class="bi bi-image"></i> Imagem</label>
                    <?php if(!empty($noticia['imagem']) && file_exists($noticia['imagem'])): ?>
                        <img src="<?= htmlspecialchars($noticia['imagem']) ?>" 
                             alt="Atual" 
                             style="max-height: 150px; border-radius: 8px;" 
                             class="mb-2">
                    <?php endif; ?>
                    <input type="file" name="imagem" accept="image/*" class="form-control">
                </div>
                
                <div class="form-group">
                    <label><i class="bi bi-file-text"></i> Conteúdo *</label>
                    <textarea name="noticia" required style="min-height: 200px;"><?= htmlspecialchars($noticia['noticia']) ?></textarea>
                </div>
                
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-lg">
                        <i class="bi bi-check-circle"></i> Salvar Alterações
                    </button>
                    <a href="noticia.php?id=<?= $noticia['id'] ?>" class="btn btn-outline btn-lg">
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