<?php
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../../auth/kids/login.php");
    exit();
}

require_once '../../config/database.php';

$database = new Database();
$db = $database->getConnection();

$mensagem = '';
$tipo_mensagem = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['inscrever_kids'])) {
    $curso_kids_id = (int)$_POST['curso_kids_id'];
    $usuario_id = $_SESSION['usuario_id'];
    
    $stmt = $db->prepare("SELECT id FROM inscricoes_kids WHERE usuario_id = ? AND curso_kids_id = ?");
    $stmt->execute([$usuario_id, $curso_kids_id]);
    
    if ($stmt->rowCount() > 0) {
        $mensagem = 'Você já está inscrito neste curso!';
        $tipo_mensagem = 'info';
    } else {
        $stmt = $db->prepare("INSERT INTO inscricoes_kids (usuario_id, curso_kids_id, data_inscricao, status) VALUES (?, ?, NOW(), 'em_andamento')");
        if ($stmt->execute([$usuario_id, $curso_kids_id])) {
            $mensagem = 'Inscrição realizada com sucesso! Bem-vindo à aventura!';
            $tipo_mensagem = 'sucesso';
        } else {
            $mensagem = 'Erro ao realizar inscrição.';
            $tipo_mensagem = 'erro';
        }
    }
}

$stmt = $db->prepare("
    SELECT ck.*,
           (SELECT mk.id 
            FROM modulos_kids mk 
            WHERE mk.curso_kids_id = ck.id AND mk.publicado = 1 
            ORDER BY mk.ordem ASC, mk.numero_modulo ASC 
            LIMIT 1) as primeiro_modulo_id
    FROM cursos_kids ck 
    WHERE ck.publicado = 1 
    ORDER BY ck.ordem_exibicao ASC, ck.id DESC
");
$stmt->execute();
$cursos_kids = $stmt->fetchAll(PDO::FETCH_ASSOC);


$stmt = $db->prepare("
    SELECT ik.*, ck.titulo, ck.descricao_curta, ck.faixa_etaria, ck.total_modulos,  ck.cor_destaque, ck.icone_curso, ck.id as curso_kids_id,
           ck.duracao_minutos, ck.dificuldade_visual,
           (SELECT mk.id 
            FROM modulos_kids mk 
            WHERE mk.curso_kids_id = ck.id AND mk.publicado = 1 
            ORDER BY mk.ordem ASC, mk.numero_modulo ASC 
            LIMIT 1) as primeiro_modulo_id
    FROM inscricoes_kids ik
    JOIN cursos_kids ck ON ik.curso_kids_id = ck.id
    WHERE ik.usuario_id = ?
    ORDER BY ik.data_inscricao DESC
");
$stmt->execute([$_SESSION['usuario_id']]);
$minhas_inscricoes_kids = $stmt->fetchAll(PDO::FETCH_ASSOC);

$cursos_inscritos_kids = array_column($minhas_inscricoes_kids, 'curso_kids_id');

$total_cursos_kids = count($cursos_kids);
$meus_cursos_kids = count($minhas_inscricoes_kids);

$stmt = $db->prepare("SELECT SUM(estrelas_ganhas) as total_estrelas FROM inscricoes_kids WHERE usuario_id = ?");
$stmt->execute([$_SESSION['usuario_id']]);
$total_estrelas = $stmt->fetchColumn() ?: 0;
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cursos Kids - Librali</title>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@400;500;600;700;800;900&family=Brockmann:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
   <link rel="stylesheet" href="../../assets/css/curso_kids.css">
</head>
<body>
    <?php if ($mensagem): ?>
    <div class="mensagem-feedback <?php echo $tipo_mensagem; ?>" id="mensagem-feedback">
        <?php echo htmlspecialchars($mensagem); ?>

    </div>
    <?php endif; ?>


        <header>
    <img src="../../assets/images/logo_kids.png" alt="Logo Librali Kids">
    <nav>
      <a href="../../index_kids.php" class="nav-link">
        Home
        <div class="confete-container"></div>
      </a>
      <a href="../../index_kids.php" class="nav-link">
        Sobre Nós
        <div class="confete-container"></div>
      </a>
      <a href="index_kids.php" class="nav-link">
        Cursos
        <div class="confete-container"></div>
      </a>
      <a href="../../index_kids.php" class="nav-link">
        Jogos
        <div class="confete-container"></div>
      </a>
    </nav>
    
  </header>
    <div class="mobile-nav" id="mobileNav">
        <nav>
            <a href="#meuscursos" class="active">Meus Cursos</a>
            <a href="#disponiveis">Novos Cursos</a>
            <a href="#conquistas">Conquistas</a>
        </nav>
        <a href="#perfil" class="btn-perfil">
            <i class="fas fa-user"></i>
            Meu Perfil
        </a>
    </div>

<section class="hero-kids" 
    style="background-image:url('../../assets/images/banner_principal.png'); background-size: cover; background-position: right bottom;">

    <div class="hero-content">

        <span class="hero-subtitle">Educação online</span>

        <h1 class="hero-title">
            Aprenda Libras <br>
            <strong>em casa</strong>
        </h1>

        <div class="hero-stats">
            <div class="hero-stat">
                <div class="stat-icon">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <div class="stat-number"><?php echo $total_cursos_kids; ?></div>
                <div class="stat-label">Cursos</div>
            </div>

            <div class="hero-stat">
                <div class="stat-icon">
                    <i class="fas fa-star"></i>
                </div>
                <div class="stat-number"><?php echo $meus_cursos_kids; ?></div>
                <div class="stat-label">Inscrições</div>
            </div>

            <div class="hero-stat">
                <div class="stat-icon">
                    <i class="fas fa-trophy"></i>
                </div>
                <div class="stat-number"><?php echo $total_estrelas; ?></div>
                <div class="stat-label">Estrelas</div>
            </div>
        </div>

    </div>

</section>


    <?php if (count($minhas_inscricoes_kids) > 0): ?>
    <section class="secao-meus-cursos" id="meuscursos">
        <div class="container-cursos">
            <h2 class="secao-titulo">Meus <span class="destaque">Cursos</span></h2>
            
            <div class="grid-cursos">
                <?php foreach ($minhas_inscricoes_kids as $index => $inscricao): ?>
                    <?php 
                    
                    // Mapear ícones
                    $icone_map = [
                        'baby_hands' => 'fas fa-hands',
                        'hands' => 'fas fa-hands',
                        'heart' => 'fas fa-heart',
                        'star' => 'fas fa-star',
                        'game' => 'fas fa-gamepad',
                        'book' => 'fas fa-book',
                        'music' => 'fas fa-music'
                    ];
                    $icone = $icone_map[$inscricao['icone_curso']] ?? 'fas fa-hands';
                    ?>
                <div class="card-curso">
                    <div class="card-header" style="background-image: url('../../assets/images/curso_kids_primeiros_sinais.png'); background-size: cover ">
                        <div class="nivel-badge"><?php echo ucfirst(str_replace('_', ' ', $inscricao['dificuldade_visual'])); ?></div>
                        <div class="inscrito-badge">Inscrito</div>
                    </div>
                    <div class="card-content">
                        <h3 class="card-titulo"><?php echo htmlspecialchars($inscricao['titulo']); ?></h3>
                        <p class="card-descricao"><?php echo htmlspecialchars($inscricao['descricao_curta']); ?></p>
                        <div class="card-meta">
                            <div class="meta-item">
                                <i class="fas fa-play-circle"></i>
                                <span><?php echo $inscricao['total_modulos']; ?> módulos</span>
                            </div>
                            <div class="meta-item">
                                <i class="fas fa-clock"></i>
                                <span><?php echo round($inscricao['duracao_minutos'] / 60, 1); ?>h</span>
                            </div>
                            <?php if ($inscricao['estrelas_ganhas'] > 0): ?>
                            <div class="meta-item">
                                <i class="fas fa-star"></i>
                                <span><?php echo $inscricao['estrelas_ganhas']; ?> estrelas</span>
                            </div>
                            <?php endif; ?>
                        </div>
                        <?php if ($inscricao['primeiro_modulo_id']): ?>
                            <a href="assistir_kids.php?modulo=<?php echo $inscricao['primeiro_modulo_id']; ?>" class="card-botao inscrito">
                                Continuar Curso
                            </a>
                        <?php else: ?>
                            <button class="card-botao" disabled>Sem módulos disponíveis</button>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <section class="secao-cursos-disponiveis" id="disponiveis">
        <div class="container-cursos">
            <h2 class="secao-titulo">Novos <span class="destaque">Cursos</span></h2>
            
            <?php if (empty($cursos_kids)): ?>
                <div class="estado-vazio">
                    <div class="estado-vazio-icon">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <h3 class="estado-vazio-titulo">Nenhum curso disponível</h3>
                    <p class="estado-vazio-texto">Novos cursos incríveis estão sendo preparados especialmente para você!</p>
                </div>
            <?php else: ?>
                <div class="grid-cursos">
                    <?php foreach ($cursos_kids as $index => $curso): ?>
                        <?php 
                        $ja_inscrito = in_array($curso['id'], $cursos_inscritos_kids);
                        
                    
                        $icone_map = [
                            'baby_hands' => 'fas fa-hands',
                            'hands' => 'fas fa-hands',
                            'heart' => 'fas fa-heart',
                            'star' => 'fas fa-star',
                            'game' => 'fas fa-gamepad',
                            'book' => 'fas fa-book',
                            'music' => 'fas fa-music'
                        ];
                        $icone = $icone_map[$curso['icone_curso']] ?? 'fas fa-hands';
                        ?>
                        <div class="card-curso">
                            <div class="card-header">
                                <div class="nivel-badge"><?php echo ucfirst(str_replace('_', ' ', $curso['dificuldade_visual'])); ?></div>
                                <?php if ($ja_inscrito): ?>
                                    <div class="inscrito-badge">Inscrito</div>
                                <?php endif; ?>
                                <i class="<?php echo $icone; ?> card-icon"></i>
                            </div>
                            <div class="card-content">
                                <h3 class="card-titulo"><?php echo htmlspecialchars($curso['titulo']); ?></h3>
                                <p class="card-descricao"><?php echo htmlspecialchars($curso['descricao_curta']); ?></p>
                                <div class="card-meta">
                                    <div class="meta-item">
                                        <i class="fas fa-play-circle"></i>
                                        <span><?php echo $curso['total_modulos']; ?> módulos</span>
                                    </div>
                                    <div class="meta-item">
                                        <i class="fas fa-clock"></i>
                                        <span><?php echo round($curso['duracao_minutos'] / 60, 1); ?>h</span>
                                    </div>
                                    <div class="meta-item">
                                        <i class="fas fa-users"></i>
                                        <span><?php echo $curso['faixa_etaria']; ?> anos</span>
                                    </div>
                                </div>
                                <?php if ($ja_inscrito): ?>
                                    <?php if ($curso['primeiro_modulo_id']): ?>
                                        <a href="assistir_kids.php?modulo=<?php echo $curso['primeiro_modulo_id']; ?>" class="card-botao inscrito">
                                            Acessar Curso
                                        </a>
                                    <?php else: ?>
                                        <button class="card-botao" disabled>Sem módulos disponíveis</button>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <form method="POST" action="" class="form-inscricao">
                                        <input type="hidden" name="curso_kids_id" value="<?php echo $curso['id']; ?>">
                                        <button type="submit" name="inscrever_kids">Inscrever-se</button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>
 <footer class="footer-mixlix">
  <img src="../../assets/images/logo.png" alt="Logo" class="logo-footer">

  <ul class="links-footer">
    <li><a href="#">Site Map</a></li>
    <li><a href="#">Privacy Policy</a></li>
    <li><a href="#">Terms of Use</a></li>
    <li><a href="#">Contact</a></li>
    <li><a href="#">Official Store</a></li>
  </ul>

  <div class="social-footer">
    <a href="#"><i class="fab fa-facebook-f"></i></a>
    <a href="#"><i class="fab fa-instagram"></i></a>
    <a href="#"><i class="fab fa-twitter"></i></a>
    <a href="#"><i class="far fa-envelope"></i></a>
    <a href="#"><i class="fab fa-youtube"></i></a>
  </div>

  <p class="copy">Copyright © Librali 2025.</p>
</footer>

    <script>
function criarConfetes(elemento) {
  const rect = elemento.getBoundingClientRect();
  const cores = ['#f8c630', '#1D2199', '#10b981', '#8b5cf6', '#ef4444', '#06b6d4'];
  
  for (let i = 0; i < 12; i++) {
    setTimeout(() => {
      const confete = document.createElement('div');
      confete.className = 'confete-interno';
      
      
      const x = rect.left + (Math.random() * rect.width);
      const y = rect.top + rect.height;
      
      confete.style.position = 'fixed';
      confete.style.left = x + 'px';
      confete.style.top = y + 'px';
      confete.style.background = cores[Math.floor(Math.random() * cores.length)];
      confete.style.animationDelay = Math.random() * 0.3 + 's';
      confete.style.animationDuration = (0.8 + Math.random() * 0.4) + 's';
      
      
      const tx = (Math.random() - 0.5) * 100;
      confete.style.setProperty('--tx', `${tx}px`);
      
      document.body.appendChild(confete);


      setTimeout(() => {
        if (confete.parentNode) {
          confete.remove();
        }
      }, 1500);
    }, i * 50);
  }
}

function configurarAlternanciaVersao() {
  const btnToggle = document.querySelector('.btn-kids-toggle');
  
  if (!btnToggle) return;
  
  const currentLocation = window.location.pathname;
  const currentURL = window.location.href;
  
  const isKidsVersion = currentLocation.includes('kids') || 
                        currentURL.includes('kids') || 
                        document.body.classList.contains('kids-version');
  
  if (isKidsVersion) {
    btnToggle.innerHTML = '<i class="fa-solid fa-user"></i><span>Versão Adulto</span>';
    btnToggle.onclick = () => {
      window.location.href = 'index.php'; 
    };
  } else {
    btnToggle.innerHTML = '<i class="fa-solid fa-child"></i><span>Versão Kids</span>';
    btnToggle.onclick = () => {
      window.location.href = 'kids.php'; 
    };
  }
}

function inicializarHeader() {
  const navLinks = document.querySelectorAll('.nav-link');
  
  navLinks.forEach(link => {
    link.addEventListener('mouseenter', function() {
      criarConfetes(this);
    });
  });

  configurarAlternanciaVersao();
  
  const btnEntrar = document.querySelector('.btn-entrar');
  if (btnEntrar) {
    btnEntrar.addEventListener('click', function(e) {
      e.preventDefault();
      window.location.href = 'login.php'; 
    });
  }
  
  console.log('Header inicializado com sucesso!');
}

document.addEventListener('DOMContentLoaded', inicializarHeader);

if (typeof window !== 'undefined') {
  window.headerFunctions = {
    criarConfetes,
    configurarAlternanciaVersao,
    inicializarHeader
  };
}

        setTimeout(function() {
            const msg = document.getElementById('mensagem-feedback');
            if (msg) {
                msg.style.opacity = '0';
                msg.style.transform = 'translateX(100%)';
                setTimeout(() => msg.remove(), 500);
            }
        }, 4000);

        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.card-curso');
            cards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(30px)';
                card.style.transition = `all 0.6s ease ${index * 0.1}s`;
                observer.observe(card);
            });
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

        window.addEventListener('scroll', function() {
            const header = document.querySelector('header');
            if (window.scrollY > 50) {
                header.style.backgroundColor = 'rgba(255, 250, 248, 0.95)';
                header.style.backdropFilter = 'blur(10px)';
            } else {
                header.style.backgroundColor = 'var(--branco)';
                header.style.backdropFilter = 'none';
            }
        });


        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const mobileNav = document.getElementById('mobileNav');
        const header = document.getElementById('header');

        mobileMenuBtn.addEventListener('click', () => {
            mobileNav.classList.toggle('active');
            const icon = mobileMenuBtn.querySelector('i');
            icon.classList.toggle('fa-bars');
            icon.classList.toggle('fa-times');
        });

        
        const mobileLinks = mobileNav.querySelectorAll('a');
        mobileLinks.forEach(link => {
            link.addEventListener('click', () => {
                mobileNav.classList.remove('active');
                const icon = mobileMenuBtn.querySelector('i');
                icon.classList.add('fa-bars');
                icon.classList.remove('fa-times');
            });
        });

        
        window.addEventListener('scroll', () => {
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

        
        const sections = document.querySelectorAll('section, div[id]');
        const navLinks = document.querySelectorAll('nav a');

        window.addEventListener('scroll', () => {
            let current = '';
            sections.forEach(section => {
                const sectionTop = section.offsetTop;
                const sectionHeight = section.clientHeight;
                if (window.scrollY >= (sectionTop - 100)) {
                    current = section.getAttribute('id');
                }
            });

            navLinks.forEach(link => {
                link.classList.remove('active');
                if (link.getAttribute('href').includes(current)) {
                    link.classList.add('active');
                }
            });
        });
    
    </script>

    
</body>
</html>