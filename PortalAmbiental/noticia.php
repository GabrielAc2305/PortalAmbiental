<?php
require_once 'conexao.php';
require_once 'funcoes.php';

$pdo = conectar();
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

// Verifica se o ID é válido
if (!$id) {
    mensagem('erro', 'Notícia não encontrada.');
    redirecionar('index.php');
}

// Busca a notícia com dados do autor
$stmt = $pdo->prepare("
    SELECT n.*, u.nome as autor_nome, u.foto as autor_foto, u.bio as autor_bio
    FROM noticias n 
    JOIN usuarios u ON n.autor = u.id 
    WHERE n.id = ?
");
$stmt->execute([$id]);
$noticia = $stmt->fetch();

// Verifica se a notícia existe
if (!$noticia) {
    mensagem('erro', 'Notícia não encontrada.');
    redirecionar('index.php');
}

// Incrementa visualizações
$stmt = $pdo->prepare("UPDATE noticias SET visualizacoes = visualizacoes + 1 WHERE id = ?");
$stmt->execute([$id]);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($noticia['titulo']) ?> - Impacto Verde</title>
    <link rel="icon" type="image/svg+xml" href="logo-icon.svg">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="oi.css">
</head>
<body>
    <!-- Header -->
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
                    <?php if(estaLogado()): ?>
                        <?php if(ehAdmin()): ?>
                            <li><a href="admin.php" class="btn-destaque"><i class="bi bi-shield-lock"></i> Admin</a></li>
                        <?php endif; ?>
                        <li><a href="perfil.php"><i class="bi bi-person"></i> Perfil</a></li>
                        <li><a href="nova_noticia.php" class="btn-destaque"><i class="bi bi-plus-circle"></i> Publicar</a></li>
                        <li><a href="logout.php"><i class="bi bi-box-arrow-right"></i> Sair</a></li>
                    <?php else: ?>
                        <li><a href="login.php" class="btn-destaque"><i class="bi bi-box-arrow-in-right"></i> Entrar</a></li>
                    <?php endif; ?>
                    <li><button class="theme-toggle" id="themeToggle">🌙</button></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <h1><i class="bi bi-newspaper"></i> Notícia Completa</h1>
        </div>
    </section>

    <!-- Conteúdo Principal -->
    <main class="container">
        <a href="index.php" class="btn btn-outline mb-4">
            <i class="bi bi-arrow-left"></i> Voltar para Início
        </a>

        <article class="noticia-completa">
            <!-- Imagem da notícia -->
            <?php if(!empty($noticia['imagem']) && file_exists($noticia['imagem'])): ?>
                <div class="noticia-imagem-container">
                    <span class="watermark">
                        <i class="bi bi-patch-check-fill"></i> Impacto Verde
                    </span>
                    <img src="<?= htmlspecialchars($noticia['imagem']) ?>" 
                         alt="<?= htmlspecialchars($noticia['titulo']) ?>" 
                         class="img-fluid rounded">
                </div>
            <?php endif; ?>
            
            <!-- Título -->
            <h1 class="mb-3" style="color: var(--verde-medio);">
                <?= htmlspecialchars($noticia['titulo']) ?>
            </h1>
            
            <!-- Meta informações -->
            <div class="noticia-meta">
                <a href="perfil_publico.php?id=<?= $noticia['autor'] ?>" 
                   class="d-flex align-items-center gap-2 text-decoration-none" 
                   style="color: var(--verde-medio);"
                   title="Ver perfil de <?= htmlspecialchars($noticia['autor_nome']) ?>">
                    <?php if(!empty($noticia['autor_foto']) && file_exists($noticia['autor_foto'])): ?>
                        <img src="<?= htmlspecialchars($noticia['autor_foto']) ?>" 
                             alt="<?= htmlspecialchars($noticia['autor_nome']) ?>"
                             style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover; border: 2px solid var(--verde-medio);">
                    <?php else: ?>
                        <div style="width: 40px; height: 40px; border-radius: 50%; background: var(--verde-medio); display: flex; align-items: center; justify-content: center; color: white;">
                            <?= strtoupper(substr($noticia['autor_nome'], 0, 1)) ?>
                        </div>
                    <?php endif; ?>
                    <div>
                        <strong style="display: block;"><?= htmlspecialchars($noticia['autor_nome']) ?></strong>
                        <small style="color: var(--texto-secundario);">Clique para ver perfil</small>
                    </div>
                </a>
                <span><i class="bi bi-calendar3"></i> <strong>Data:</strong> <?= formatarData($noticia['data']) ?></span>
                <span><i class="bi bi-eye"></i> <strong>Visualizações:</strong> <?= (int)$noticia['visualizacoes'] ?></span>
            </div>
            
            <!-- Conteúdo da notícia -->
            <div class="conteudo-noticia">
                <?= nl2br(htmlspecialchars($noticia['noticia'])) ?>
            </div>

            <!-- Botões de edição/exclusão (apenas para autor ou admin) -->
            <?php if(estaLogado() && (ehAdmin() || $_SESSION['usuario_id'] == $noticia['autor'])): ?>
                <hr class="my-4">
                <div class="d-flex gap-2 flex-wrap">
                    <a href="editar_noticia.php?id=<?= $noticia['id'] ?>" class="btn">
                        <i class="bi bi-pencil"></i> Editar
                    </a>
                    <a href="excluir_noticia.php?id=<?= $noticia['id'] ?>" 
                       class="btn btn-danger"
                       onclick="return confirm('Tem certeza que deseja excluir esta notícia?')">
                        <i class="bi bi-trash"></i> Excluir
                    </a>
                </div>
            <?php endif; ?>
        </article>

        <!-- Mais notícias do mesmo autor -->
        <?php
        $stmt = $pdo->prepare("
            SELECT * FROM noticias 
            WHERE autor = ? AND id != ? 
            ORDER BY data DESC 
            LIMIT 3
        ");
        $stmt->execute([$noticia['autor'], $id]);
        $outras = $stmt->fetchAll();
        ?>
        
        <?php if($outras): ?>
        <section class="mt-5">
            <h3 class="mb-4" style="color: var(--verde-medio);">
                <i class="bi bi-collection"></i> Mais de <?= htmlspecialchars($noticia['autor_nome']) ?>
            </h3>
            <div class="noticias-grid">
                <?php foreach($outras as $outra): ?>
                <article class="card-noticia">
                    <div class="card-imagem">
                        <span class="watermark">
                            <i class="bi bi-patch-check-fill"></i> Impacto Verde
                        </span>
                        <?php if(!empty($outra['imagem']) && file_exists($outra['imagem'])): ?>
                            <img src="<?= htmlspecialchars($outra['imagem']) ?>" alt="<?= htmlspecialchars($outra['titulo']) ?>">
                        <?php else: ?>
                            <i class="bi bi-image"></i>
                        <?php endif; ?>
                    </div>
                    <div class="card-conteudo">
                        <h3><?= htmlspecialchars($outra['titulo']) ?></h3>
                        <p><?= resumirTexto($outra['noticia'], 100) ?></p>
                        <a href="noticia.php?id=<?= $outra['id'] ?>" class="btn btn-outline btn-sm">
                            Ler Mais
                        </a>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>
        </section>
        <?php endif; ?>
    </main>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-bottom">
                <p>&copy; <?= date('Y') ?> Impacto Verde. Todos os direitos reservados. 🌱</p>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>
</body>
</html>