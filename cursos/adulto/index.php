<?php
session_start();


if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../../auth/adulto/login.php");
    exit();
}

require_once '../../config/database.php';


$database = new Database();
$db = $database->getConnection();

$mensagem = '';
$tipo_mensagem = '';


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['inscrever'])) {
    $curso_id = (int)$_POST['curso_id'];
    $usuario_id = $_SESSION['usuario_id'];
    
    
    $stmt = $db->prepare("SELECT id FROM inscricoes WHERE usuario_id = ? AND curso_id = ?");
    $stmt->execute([$usuario_id, $curso_id]);
    
    if ($stmt->rowCount() > 0) {
        $mensagem = 'Você já está inscrito neste curso!';
        $tipo_mensagem = 'info';
    } else {
        $stmt = $db->prepare("INSERT INTO inscricoes (usuario_id, curso_id) VALUES (?, ?)");
        if ($stmt->execute([$usuario_id, $curso_id])) {
            $mensagem = 'Inscrição realizada com sucesso!';
            $tipo_mensagem = 'sucesso';
        } else {
            $mensagem = 'Erro ao realizar inscrição.';
            $tipo_mensagem = 'erro';
        }
    }
}

$stmt = $db->prepare("
    SELECT c.*,
           (SELECT m.id FROM modulos m WHERE m.curso_id = c.id AND m.publicado = 1 ORDER BY m.ordem ASC, m.numero_modulo ASC LIMIT 1) as primeiro_modulo_id
    FROM cursos c 
    WHERE c.publicado = 1 
    ORDER BY c.id DESC
");
$stmt->execute();
$cursos = $stmt->fetchAll(PDO::FETCH_ASSOC);


$stmt = $db->prepare("
    SELECT i.*, c.titulo, c.descricao_curta, c.nivel, c.total_modulos, c.thumbnail, c.id as curso_id,
           (SELECT m.id FROM modulos m WHERE m.curso_id = c.id AND m.publicado = 1 ORDER BY m.ordem ASC, m.numero_modulo ASC LIMIT 1) as primeiro_modulo_id
    FROM inscricoes i
    JOIN cursos c ON i.curso_id = c.id
    WHERE i.usuario_id = ?
    ORDER BY i.data_inscricao DESC
");
$stmt->execute([$_SESSION['usuario_id']]);
$minhas_inscricoes = $stmt->fetchAll(PDO::FETCH_ASSOC);


$cursos_inscritos = array_column($minhas_inscricoes, 'curso_id');
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cursos - Librali</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&family=Poppins:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../../assets/css/index_curso.css">
</head>
<body>
    <!-- Header -->
     <header>
    <img src="../../assets/images/logo.png" alt="Logo Librali Kids">
    <nav>
      <a href="../../index.php" class="nav-link">
        Home
        <div class="confete-container"></div>
      </a>
      <a href="../../index.php" class="nav-link">
        Sobre Nós
        <div class="confete-container"></div>
      </a>
      <a href="#" class="nav-link">
        Cursos
        <div class="confete-container"></div>
      </a>
      <a href="../../index.php" class="nav-link">
        Jogos
        <div class="confete-container"></div>
      </a>
    </nav>
    <div class="btns">
      <button class="btn-entrar" onclick="window.location.href='perfil.php'">
  <i class="fas fa-user"></i>
  Meu Perfil
</button>
    </div>
  </header>

  
    <?php if ($mensagem): ?>
    <div class="mensagem-feedback mensagem-<?php echo $tipo_mensagem; ?>">
        <?php echo htmlspecialchars($mensagem); ?>
    </div>
    <?php endif; ?>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <h1>Aprenda <span class="highlight-navy">Libras</span> de forma <span class="highlight-orange">simples</span> e eficaz</h1>
            <p class="hero-description">
                Explore nossos cursos de Língua Brasileira de Sinais e comece sua jornada de aprendizado hoje mesmo.
            </p>
            <div class="hero-stats">
                <div class="hero-stat">
                    <div class="stat-numero"><?php echo count($cursos); ?></div>
                    <div class="stat-texto">Cursos Disponíveis</div>
                </div>
                <div class="hero-stat">
                    <div class="stat-numero"><?php echo count($minhas_inscricoes); ?></div>
                    <div class="stat-texto">Seus Cursos</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Meus Cursos -->
    <?php if (count($minhas_inscricoes) > 0): ?>
    <section class="secao-meus-cursos" id="meuscursos">
        <div class="container">
            <h2 class="secao-titulo">Meus Cursos</h2>
            <div class="grid-cursos">
                <?php foreach ($minhas_inscricoes as $inscricao): ?>
                <div class="card-curso">
                    <div class="card-imagem">
                        <div class="nivel-badge"><?php echo ucfirst($inscricao['nivel']); ?></div>
                        <div class="inscrito-badge">✓ Inscrito</div>
                        <?php if (!empty($inscricao['thumbnail'])): ?>
                            <img src="<?php echo htmlspecialchars($inscricao['thumbnail']); ?>" alt="<?php echo htmlspecialchars($inscricao['titulo']); ?>" loading="lazy">
                        <?php else: ?>
                        <?php endif; ?>
                    </div>
                    <div class="card-conteudo">
                        <h3 class="card-titulo"><?php echo htmlspecialchars($inscricao['titulo']); ?></h3>
                        <p class="card-descricao"><?php echo htmlspecialchars($inscricao['descricao_curta']); ?></p>
                        <div class="card-meta">
                            <div class="meta-info">
                                <span>📖 <?php echo $inscricao['total_modulos']; ?> módulos</span>
                            </div>
                        </div>
                        <?php if ($inscricao['primeiro_modulo_id']): ?>
                            <a href="assistir.php?modulo=<?php echo $inscricao['primeiro_modulo_id']; ?>" class="card-botao inscrito">
                                <span>▶</span>
                                Continuar Curso
                            </a>
                        <?php else: ?>
                            <button class="card-botao" disabled>
                                <span>⏳</span>
                                Sem módulos disponíveis
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Cursos Disponíveis -->
    <section class="secao-cursos-disponiveis">
        <div class="container">
            <h2 class="secao-titulo">Cursos Disponíveis</h2>
            <?php if (empty($cursos)): ?>
                <div class="estado-vazio">
                    <div class="estado-vazio-icon">📚</div>
                    <h3 class="estado-vazio-titulo">Nenhum curso disponível</h3>
                    <p class="estado-vazio-texto">Novos cursos serão adicionados em breve. Acompanhe nossas atualizações!</p>
                </div>
            <?php else: ?>
                <div class="grid-cursos">
                    <?php foreach ($cursos as $curso): ?>
                        <?php $ja_inscrito = in_array($curso['id'], $cursos_inscritos); ?>
                        <div class="card-curso">
                            <div class="card-imagem">
                                <div class="nivel-badge"><?php echo ucfirst($curso['nivel']); ?></div>
                                <?php if ($ja_inscrito): ?>
                                    <div class="inscrito-badge">✓ Inscrito</div>
                                <?php endif; ?>
                                <?php if (!empty($curso['thumbnail'])): ?>
                                    <img src="<?php echo htmlspecialchars($curso['thumbnail']); ?>" alt="<?php echo htmlspecialchars($curso['titulo']); ?>" loading="lazy">
                                <?php else: ?>
                                <?php endif; ?>
                            </div>
                            <div class="card-conteudo">
                                <h3 class="card-titulo"><?php echo htmlspecialchars($curso['titulo']); ?></h3>
                                <p class="card-descricao"><?php echo htmlspecialchars($curso['descricao_curta']); ?></p>
                                <div class="card-meta">
                                    <div class="meta-info">
                                        <span>📖 <?php echo $curso['total_modulos']; ?> módulos</span>
                                        <span>⏱ <?php echo $curso['carga_horaria']; ?>h</span>
                                    </div>
                                </div>
                                <?php if ($ja_inscrito): ?>
                                    <?php if ($curso['primeiro_modulo_id']): ?>
                                        <a href="assistir.php?modulo=<?php echo $curso['primeiro_modulo_id']; ?>" class="card-botao inscrito">
                                            <span>▶</span>
                                            Acessar Curso
                                        </a>
                                    <?php else: ?>
                                        <button class="card-botao" disabled>
                                            <span>⏳</span>
                                            Sem módulos disponíveis
                                        </button>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <form method="POST" action="" class="form-inscricao">
                                        <input type="hidden" name="curso_id" value="<?php echo $curso['id']; ?>">
                                        <button type="submit" name="inscrever" class="card-botao">
                                            <span>📝</span>
                                            Inscrever-se
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <script>
        
        setTimeout(function() {
            const msg = document.querySelector('.mensagem-feedback');
            if (msg) {
                msg.style.opacity = '0';
                msg.style.transform = 'translateY(-20px)';
                setTimeout(() => msg.remove(), 500);
            }
        }, 4000);

        window.addEventListener('scroll', function() {
            const header = document.querySelector('header');
            if (window.scrollY > 50) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        });

        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        if ('IntersectionObserver' in window) {
            const imageObserver = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const img = entry.target;
                        img.style.opacity = '1';
                        observer.unobserve(img);
                    }
                });
            });

            document.querySelectorAll('.card-imagem img').forEach(img => {
                imageObserver.observe(img);
            });
        }

        
        const cards = document.querySelectorAll('.card-curso');
        const cardObserver = new IntersectionObserver((entries) => {
            entries.forEach((entry, index) => {
                if (entry.isIntersecting) {
                    setTimeout(() => {
                        entry.target.style.animationPlayState = 'running';
                    }, index * 100);
                }
            });
        }, { threshold: 0.1 });

        cards.forEach(card => {
            card.style.animationPlayState = 'paused';
            cardObserver.observe(card);
        });
    </script>
</body>
</html>