<?php
require_once 'funcoes.php';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quem Somos - Impacto Verde</title>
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
                    <li><a href="sobre.php" class="ativo"><i class="bi bi-info-circle"></i> Quem Somos</a></li>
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

    <!-- Hero Section -->
    <section class="sobre-hero">
        <div class="container">
            <h1><i class="bi bi-people-fill"></i> Quem Somos</h1>
            <p>Conheça nossa missão e valores</p>
        </div>
    </section>

    <!-- Conteúdo Principal -->
    <main class="container">
        <div class="sobre-content">
            <div class="sobre-section">
                <h2><i class="bi bi-bullseye"></i> Nossa Missão</h2>
                <p>
                    O Impacto Verde nasceu da necessidade de democratizar o acesso à informação 
                    sobre sustentabilidade e preservação do meio ambiente. Acreditamos que a 
                    conscientização é o primeiro passo para a mudança.
                </p>
                <p>
                    Nosso objetivo é trazer notícias relevantes, dicas práticas e conteúdos 
                    educativos que inspirem ações sustentáveis no dia a dia de cada pessoa.
                </p>
                <img src="https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?w=800" 
                     alt="Missão Ambiental" class="img-fluid rounded mt-3">
            </div>

            <div class="sobre-section">
                <h2><i class="bi bi-eye"></i> Nossa Visão</h2>
                <p>
                    Ser referência nacional em divulgação de informações ambientais, 
                    contribuindo para a formação de uma sociedade mais consciente e 
                    comprometida com a preservação do planeta para as futuras gerações.
                </p>
                <img src="https://images.unsplash.com/photo-1473341304170-971dccb5ac1e?w=800" 
                     alt="Visão Ambiental" class="img-fluid rounded mt-3">
            </div>

            <div class="sobre-section">
                <h2><i class="bi bi-heart"></i> Nossos Valores</h2>
                <div class="valores-grid">
                    <div class="valor-card">
                        <i class="bi bi-recycle"></i>
                        <h4>Sustentabilidade</h4>
                        <p>Práticas eco-friendly em tudo que fazemos</p>
                    </div>
                    <div class="valor-card">
                        <i class="bi bi-shield-check"></i>
                        <h4>Transparência</h4>
                        <p>Informações verificadas e confiáveis</p>
                    </div>
                    <div class="valor-card">
                        <i class="bi bi-people"></i>
                        <h4>Comunidade</h4>
                        <p>Juntos somos mais fortes</p>
                    </div>
                    <div class="valor-card">
                        <i class="bi bi-lightbulb"></i>
                        <h4>Inovação</h4>
                        <p>Soluções criativas para o planeta</p>
                    </div>
                </div>
            </div>

            <div class="sobre-section">
                <h2><i class="bi bi-trophy"></i> Nosso Impacto</h2>
                <div class="row text-center">
                    <div class="col-md-3 col-6 mb-3">
                        <h3 style="color: var(--verde-medio); font-size: 2.5rem;">500+</h3>
                        <p>Publicações</p>
                    </div>
                    <div class="col-md-3 col-6 mb-3">
                        <h3 style="color: var(--verde-medio); font-size: 2.5rem;">10k+</h3>
                        <p>Leitores Mensais</p>
                    </div>
                    <div class="col-md-3 col-6 mb-3">
                        <h3 style="color: var(--verde-medio); font-size: 2.5rem;">100+</h3>
                        <p>Colaboradores</p>
                    </div>
                    <div class="col-md-3 col-6 mb-3">
                        <h3 style="color: var(--verde-medio); font-size: 2.5rem;">5+</h3>
                        <p>Anos de História</p>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <img src="logo.svg" alt="Impacto Verde" height="50" style="margin-bottom: 1rem;">
                    <p>Informação que transforma o mundo.</p>
                    <div class="social-links">
                        <a href="#"><i class="bi bi-facebook"></i></a>
                        <a href="#"><i class="bi bi-instagram"></i></a>
                        <a href="#"><i class="bi bi-twitter"></i></a>
                    </div>
                </div>
                <div class="footer-section">
                    <h4>Links</h4>
                    <p>
                        <a href="index.php"><i class="bi bi-chevron-right"></i> Início</a><br>
                        <a href="sobre.php"><i class="bi bi-chevron-right"></i> Quem Somos</a><br>
                        <a href="contato.php"><i class="bi bi-chevron-right"></i> Contato</a>
                    </p>
                </div>
                <div class="footer-section">
                    <h4>Redes Sociais</h4>
                    <div class="social-links">
                        <a href="#"><i class="bi bi-facebook"></i></a>
                        <a href="#"><i class="bi bi-instagram"></i></a>
                        <a href="#"><i class="bi bi-twitter"></i></a>
                    </div>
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