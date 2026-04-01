<?php
require_once 'conexao.php';
require_once 'verifica_login.php';
requireAdmin();

$pdo = conectar();
$acao = $_GET['acao'] ?? '';

if ($acao === 'novo') { include 'admin_usuarios_novo.php'; exit; }
if ($acao === 'editar') { include 'admin_usuarios_editar.php'; exit; }

$stmt = $pdo->query("SELECT * FROM usuarios ORDER BY criado_em DESC");
$usuarios = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Gerenciar Usuários - Impacto Verde</title>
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
                    <li><a href="admin_usuarios.php" class="ativo"><i class="bi bi-people"></i> Usuários</a></li>
                    <li><a href="admin_noticias.php"><i class="bi bi-newspaper"></i> Notícias</a></li>
                    <li><a href="logout.php"><i class="bi bi-box-arrow-right"></i> Sair</a></li>
                    <li><button class="theme-toggle" id="themeToggle">🌙</button></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="container py-4">
        <?php exibirFlash(); ?>
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-people-fill"></i> Gerenciar Usuários</h2>
            <div>
                <a href="admin_usuarios.php?acao=novo" class="btn btn-lg">
                    <i class="bi bi-person-plus-fill"></i> Novo
                </a>
                <a href="admin.php" class="btn btn-outline btn-lg">Voltar</a>
            </div>
        </div>

        <div class="perfil-card">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-success">
                        <tr>
                            <th>ID</th><th>Foto</th><th>Nome</th><th>Email</th>
                            <th>Admin</th><th>Cadastro</th><th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($usuarios as $u): ?>
                        <tr>
                            <td>#<?= $u['id'] ?></td>
                            <td>
                                <?php if(!empty($u['foto']) && file_exists($u['foto'])): ?>
                                    <img src="<?= htmlspecialchars($u['foto']) ?>" style="width:40px;height:40px;border-radius:50%;object-fit:cover;">
                                <?php else: ?>
                                    <div style="width:40px;height:40px;border-radius:50%;background:var(--verde-medio);display:flex;align-items:center;justify-content:center;color:white;">
                                        <?= strtoupper(substr($u['nome'],0,1)) ?>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td><?= sanitizar($u['nome']) ?></td>
                            <td><?= sanitizar($u['email']) ?></td>
                            <td>
                                <?php if($u['admin']): ?>
                                    <span class="badge bg-success">Sim</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Não</span>
                                <?php endif; ?>
                            </td>
                            <td><?= formatarData($u['criado_em']) ?></td>
                            <td>
                                <a href="admin_usuarios.php?acao=editar&id=<?= $u['id'] ?>" class="btn btn-sm btn-outline">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <?php if($u['id'] != $_SESSION['usuario_id']): ?>
                                <a href="admin_usuarios_excluir.php?id=<?= $u['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Excluir?')">
                                    <i class="bi bi-trash"></i>
                                </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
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