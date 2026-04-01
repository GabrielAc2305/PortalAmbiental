<?php
require_once 'funcoes.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $telefone = trim($_POST['telefone'] ?? '');
    $tipo = $_POST['tipo'] ?? '';
    $mensagem = trim($_POST['mensagem'] ?? '');
    
    if ($nome && $email && $tipo && $mensagem) {
        mensagem('sucesso', 'Mensagem enviada com sucesso! Nossa equipe entrará em contato em breve. 📧');
        redirecionar('contato.php');
    } else {
        mensagem('erro', 'Preencha todos os campos obrigatórios.');
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contato - Impacto Verde</title>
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
                    <li><a href="contato.php" class="ativo"><i class="bi bi-envelope"></i> Contato</a></li>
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
            <h1><i class="bi bi-envelope-fill"></i> Fale Conosco</h1>
            <p>Quer ser um repórter? Tem uma ideia ou informação? Entre em contato!</p>
        </div>
    </section>

    <!-- Conteúdo Principal -->
    <main class="container">
        <?php exibirFlash(); ?>
        
        <div class="contato-grid">
            <div class="contato-info">
                <h3><i class="bi bi-chat-dots"></i> Como Participar</h3>
                
                <div class="contato-item">
                    <i class="bi bi-mic-fill"></i>
                    <div>
                        <strong>Seja um Repórter</strong>
                        <span>Quer fazer parte da nossa equipe? Preencha o formulário e conte-nos sobre sua experiência!</span>
                    </div>
                </div>
                
                <div class="contato-item">
                    <i class="bi bi-lightbulb-fill"></i>
                    <div>
                        <strong>Envie uma Ideia</strong>
                        <span>Tem uma sugestão de pauta ou tema? Adoraríamos ouvir você!</span>
                    </div>
                </div>
                
                <div class="contato-item">
                    <i class="bi bi-newspaper"></i>
                    <div>
                        <strong>Informações e Denúncias</strong>
                        <span>Viu algo importante? Envie informações sobre questões ambientais.</span>
                    </div>
                </div>
                
                <div class="contato-item">
                    <i class="bi bi-envelope-fill"></i>
                    <div>
                        <strong>E-mail</strong>
                        <span>contato@impactoverde.com.br<br>reporter@impactoverde.com.br</span>
                    </div>
                </div>
                
                <div class="contato-item">
                    <i class="bi bi-whatsapp"></i>
                    <div>
                        <strong>WhatsApp</strong>
                        <span>(11) 98765-4321</span>
                    </div>
                </div>
                
                <img src="https://images.unsplash.com/photo-1532996122724-e3c354a0b15b?w=600" 
                     alt="Contato" class="img-fluid rounded mt-3">
            </div>
            
            <div class="form-card" style="max-width: 100%;">
                <h3 class="mb-4"><i class="bi bi-send"></i> Envie sua Mensagem</h3>
                <form method="POST">
                    <div class="form-group">
                        <label for="nome">
                            <i class="bi bi-person-fill"></i> Nome Completo *
                        </label>
                        <input type="text" id="nome" name="nome" required 
                               placeholder="Seu nome completo"
                               value="<?= isset($_POST['nome']) ? htmlspecialchars($_POST['nome']) : '' ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="email">
                            <i class="bi bi-envelope-fill"></i> E-mail *
                        </label>
                        <input type="email" id="email" name="email" required 
                               placeholder="seu@email.com"
                               value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="telefone">
                            <i class="bi bi-telephone-fill"></i> Telefone/WhatsApp
                        </label>
                        <input type="tel" id="telefone" name="telefone" 
                               placeholder="(00) 00000-0000"
                               value="<?= isset($_POST['telefone']) ? htmlspecialchars($_POST['telefone']) : '' ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="tipo">
                            <i class="bi bi-tag-fill"></i> Tipo de Mensagem *
                        </label>
                        <select id="tipo" name="tipo" required>
                            <option value="">Selecione uma opção...</option>
                            <option value="reporter" <?= (isset($_POST['tipo']) && $_POST['tipo'] === 'reporter') ? 'selected' : '' ?>>
                                🎤 Quero ser Repórter
                            </option>
                            <option value="ideia" <?= (isset($_POST['tipo']) && $_POST['tipo'] === 'ideia') ? 'selected' : '' ?>>
                                💡 Enviar Ideia/Sugestão
                            </option>
                            <option value="informacao" <?= (isset($_POST['tipo']) && $_POST['tipo'] === 'informacao') ? 'selected' : '' ?>>
                                📰 Enviar Informação/Denúncia
                            </option>
                            <option value="outro" <?= (isset($_POST['tipo']) && $_POST['tipo'] === 'outro') ? 'selected' : '' ?>>
                                📧 Outro Assunto
                            </option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="mensagem">
                            <i class="bi bi-chat-square-text-fill"></i> Mensagem *
                        </label>
                        <textarea id="mensagem" name="mensagem" required 
                                  placeholder="Conte-nos mais sobre seu interesse, ideia ou informação..."
                                  style="min-height: 150px;"><?= isset($_POST['mensagem']) ? htmlspecialchars($_POST['mensagem']) : '' ?></textarea>
                    </div>
                    
                    <!-- Mensagem condicional para repórter (CORRIGIDO) -->
                    <?php if(isset($_POST['tipo']) && $_POST['tipo'] === 'reporter'): ?>
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i> 
                        <strong>Quer ser repórter?</strong> Nossa equipe analisará seu perfil e entraremos em contato para uma entrevista.
                    </div>
                    <?php endif; ?>
                    
                    <button type="submit" class="btn w-100 btn-lg">
                        <i class="bi bi-send"></i> Enviar Mensagem
                    </button>
                </form>
            </div>
        </div>
        
        <div class="mapa-container mt-4">
            <h3><i class="bi bi-geo-alt"></i> Onde Estamos</h3>
            <div class="mapa-placeholder">
                <i class="bi bi-geo-alt"></i>
                <h4>Redação Impacto Verde</h4>
                <p>Av. Sustentável, 1000 - São Paulo/SP</p>
                <p class="text-muted">
                    <small>
                        <em>Visitas apenas com agendamento prévio</em>
                    </small>
                </p>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <img src="logo.svg" alt="Impacto Verde" height="50" style="margin-bottom: 1rem;">
                    <p>Notícias que fazem a diferença. Sustentabilidade e inovação para um planeta melhor.</p>
                    <div class="social-links">
                        <a href="#"><i class="bi bi-facebook"></i></a>
                        <a href="#"><i class="bi bi-instagram"></i></a>
                        <a href="#"><i class="bi bi-twitter"></i></a>
                        <a href="#"><i class="bi bi-whatsapp"></i></a>
                    </div>
                </div>
                <div class="footer-section">
                    <h4>Links Rápidos</h4>
                    <p>
                        <a href="index.php"><i class="bi bi-chevron-right"></i> Início</a><br>
                        <a href="sobre.php"><i class="bi bi-chevron-right"></i> Quem Somos</a><br>
                        <a href="contato.php"><i class="bi bi-chevron-right"></i> Contato</a>
                    </p>
                </div>
                <div class="footer-section">
                    <h4>Seja um Repórter</h4>
                    <p>
                        Quer fazer parte da nossa equipe? 
                        <a href="contato.php" style="color: var(--verde-claro);">
                            Preencha o formulário acima!
                        </a>
                    </p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?= date('Y') ?> Impacto Verde. Todos os direitos reservados. </p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>
</body>
</html>