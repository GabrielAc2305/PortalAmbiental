<?php
require_once 'conexao.php';
require_once 'verifica_login.php';
requireAdmin();

$pdo = conectar();
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) { mensagem('erro', 'Notícia não encontrada.'); redirecionar('admin_noticias.php'); }

$stmt = $pdo->prepare("SELECT * FROM noticias WHERE id = ?");
$stmt->execute([$id]);
$noticia = $stmt->fetch();

if (!$noticia) { mensagem('erro', 'Notícia não encontrada.'); redirecionar('admin_noticias.php'); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = trim($_POST['titulo'] ?? '');
    $conteudo = trim($_POST['noticia'] ?? '');
    
    $erros = [];
    if (strlen($titulo) < 5) $erros[] = 'Título curto.';
    if (strlen($conteudo) < 20) $erros[] = 'Conteúdo curto.';
    
    $imagem = $noticia['imagem'];
    if (!empty($_FILES['imagem']['name'])) {
        $novaImagem = uploadImagem($_FILES['imagem']);
        if ($novaImagem) {
            if ($imagem && file_exists($imagem)) unlink($imagem);
            $imagem = $novaImagem;
        }
    }
    
    if (empty($erros)) {
        $stmt = $pdo->prepare("UPDATE noticias SET titulo=?, noticia=?, imagem=? WHERE id=?");
        $stmt->execute([$titulo, $conteudo, $imagem, $id]);
        mensagem('sucesso', 'Notícia atualizada! ✏️');
        redirecionar('admin_noticias.php');
    }
    foreach($erros as $e) mensagem('erro', $e);
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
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
                    <li><a href="admin.php"><i class="bi bi-shield-lock"></i> Admin</a></li>
                    <li><a href="admin_noticias.php"><i class="bi bi-newspaper"></i> Notícias</a></li>
                    <li><a href="logout.php"><i class="bi bi-box-arrow-right"></i> Sair</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="container py-4">
        <?php exibirFlash(); ?>
        
        <div class="auth-card" style="max-width:700px;">
            <h3><i class="bi bi-pencil-square"></i> Editar Notícia</h3>
            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Título *</label>
                    <input type="text" name="titulo" required value="<?= htmlspecialchars($noticia['titulo']) ?>">
                </div>
                <div class="form-group">
                    <label>Imagem</label>
                    <?php if(!empty($noticia['imagem']) && file_exists($noticia['imagem'])): ?>
                        <img src="<?= htmlspecialchars($noticia['imagem']) ?>" style="max-height:150px;border-radius:8px;" class="mb-2">
                    <?php endif; ?>
                    <input type="file" name="imagem" accept="image/*" class="form-control">
                </div>
                <div class="form-group">
                    <label>Conteúdo *</label>
                    <textarea name="noticia" required style="min-height:200px;"><?= htmlspecialchars($noticia['noticia']) ?></textarea>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-lg">Salvar</button>
                    <a href="admin_noticias.php" class="btn btn-outline btn-lg">Cancelar</a>
                </div>
            </form>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>
</body>
</html>