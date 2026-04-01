<?php
require_once 'conexao.php';
require_once 'verifica_login.php';
requireAdmin();

$pdo = conectar();
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) { mensagem('erro', 'Usuário não encontrado.'); redirecionar('admin_usuarios.php'); }

$stmt = $pdo->prepare("SELECT * FROM usuarios WHERE id = ?");
$stmt->execute([$id]);
$usuario = $stmt->fetch();

if (!$usuario) { mensagem('erro', 'Usuário não encontrado.'); redirecionar('admin_usuarios.php'); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $bio = trim($_POST['bio'] ?? '');
    $admin = isset($_POST['admin']) ? 1 : 0;
    $nova_senha = $_POST['nova_senha'] ?? '';
    
    $erros = [];
    if (strlen($nome) < 3) $erros[] = 'Nome curto.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $erros[] = 'E-mail inválido.';
    
    $foto = $usuario['foto'];
    if (!empty($_FILES['foto']['name'])) {
        $novaFoto = uploadImagem($_FILES['foto'], 'imagens/');
        if ($novaFoto) {
            if ($foto && file_exists($foto)) unlink($foto);
            $foto = $novaFoto;
        }
    }
    
    if ($nova_senha !== '' && strlen($nova_senha) < 6) $erros[] = 'Senha curta.';
    
    if ($email !== $usuario['email']) {
        $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = ? AND id != ?");
        $stmt->execute([$email, $id]);
        if ($stmt->fetch()) $erros[] = 'E-mail já em uso.';
    }
    
    if (empty($erros)) {
        if ($nova_senha !== '') {
            $hash = hashSenha($nova_senha);
            $stmt = $pdo->prepare("UPDATE usuarios SET nome=?, email=?, bio=?, foto=?, admin=?, senha=? WHERE id=?");
            $stmt->execute([$nome, $email, $bio, $foto, $admin, $hash, $id]);
        } else {
            $stmt = $pdo->prepare("UPDATE usuarios SET nome=?, email=?, bio=?, foto=?, admin=? WHERE id=?");
            $stmt->execute([$nome, $email, $bio, $foto, $admin, $id]);
        }
        mensagem('sucesso', 'Usuário atualizado! ✓');
        redirecionar('admin_usuarios.php');
    }
    foreach($erros as $e) mensagem('erro', $e);
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Editar Usuário - Impacto Verde</title>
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
                <i class="bi bi-pencil-square"></i>
                <h3>Editar Usuário</h3>
                <p><?= sanitizar($usuario['nome']) ?></p>
            </div>
            
            <?php exibirFlash(); ?>
            
            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Nome *</label>
                    <input type="text" name="nome" required value="<?= htmlspecialchars($usuario['nome']) ?>">
                </div>
                <div class="form-group">
                    <label>E-mail *</label>
                    <input type="email" name="email" required value="<?= htmlspecialchars($usuario['email']) ?>">
                </div>
                <div class="form-group">
                    <label>Biografia</label>
                    <textarea name="bio"><?= htmlspecialchars($usuario['bio'] ?? '') ?></textarea>
                </div>
                <div class="form-group">
                    <label>Foto</label>
                    <?php if(!empty($usuario['foto']) && file_exists($usuario['foto'])): ?>
                        <img src="<?= htmlspecialchars($usuario['foto']) ?>" style="max-height:100px;border-radius:8px;" class="mb-2">
                    <?php endif; ?>
                    <input type="file" name="foto" accept="image/*" class="form-control">
                </div>
                <div class="form-group">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="admin" id="admin" <?= $usuario['admin'] ? 'checked' : '' ?>>
                        <label class="form-check-label" for="admin">É Administrador</label>
                    </div>
                </div>
                <hr>
                <div class="form-group">
                    <label>Nova Senha (opcional)</label>
                    <input type="password" name="nova_senha" placeholder="Deixe em branco para manter">
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-lg">Salvar</button>
                    <a href="admin_usuarios.php" class="btn btn-outline btn-lg">Cancelar</a>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>
</body>
</html>