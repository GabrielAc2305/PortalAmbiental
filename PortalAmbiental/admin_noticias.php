<?php
require_once 'conexao.php';
require_once 'verifica_login.php';
requireAdmin();

$pdo = conectar();
$stmt = $pdo->query("SELECT n.*, u.nome as autor_nome FROM noticias n JOIN usuarios u ON n.autor = u.id ORDER BY n.data DESC");
$noticias = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Gerenciar Notícias - Impacto Verde</title>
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
                    <li><a href="admin.php"><i class="bi bi-shield-lock"></i> Admin</a></li>
                    <li><a href="admin_usuarios.php"><i class="bi bi-people"></i> Usuários</a></li>
                    <li><a href="admin_noticias.php" class="ativo"><i class="bi bi-newspaper"></i> Notícias</a></li>
                    <li><a href="logout.php"><i class="bi bi-box-arrow-right"></i> Sair</a></li>
                    <li><button class="theme-toggle" id="themeToggle">🌙</button></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="container py-4">
        <?php exibirFlash(); ?>
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-newspaper"></i> Gerenciar Notícias</h2>
            <div>
                <a href="nova_noticia.php" class="btn btn-lg">Nova Notícia</a>
                <a href="admin.php" class="btn btn-outline btn-lg">Voltar</a>
            </div>
        </div>

        <div class="perfil-card">
            <table class="table table-hover">
                <thead class="table-success">
                    <tr><th>ID</th><th>Título</th><th>Autor</th><th>Data</th><th>Views</th><th>Ações</th></tr>
                </thead>
                <tbody>
                    <?php foreach($noticias as $n): ?>
                    <tr>
                        <td>#<?= $n['id'] ?></td>
                        <td><?= sanitizar($n['titulo']) ?></td>
                        <td><?= sanitizar($n['autor_nome']) ?></td>
                        <td><?= formatarData($n['data']) ?></td>
                        <td><?= (int)$n['visualizacoes'] ?></td>
                        <td>
                            <a href="noticia.php?id=<?= $n['id'] ?>" class="btn btn-sm btn-outline" target="_blank"><i class="bi bi-eye"></i></a>
                            <a href="admin_noticias_editar.php?id=<?= $n['id'] ?>" class="btn btn-sm btn-outline"><i class="bi bi-pencil"></i></a>
                            <a href="admin_noticias_excluir.php?id=<?= $n['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Excluir?')"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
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