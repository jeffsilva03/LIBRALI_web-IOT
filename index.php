<?php
include_once 'config/config.php';
include_once 'config/database.php';

$newsletter_message = '';
$newsletter_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['newsletter_submit'])) {
    $name = isset($_POST['newsletter_name']) ? Config::sanitizarTexto($_POST['newsletter_name']) : '';
    $email = isset($_POST['newsletter_email']) ? trim($_POST['newsletter_email']) : '';
    
    if (empty($name) || empty($email)) {
        $newsletter_message = 'Nome e email são obrigatórios';
        $newsletter_type = 'error';
    } elseif (!Config::validarEmail($email)) {
        $newsletter_message = 'Email inválido';
        $newsletter_type = 'error';
    } else {
        try {
            $database = new Database();
            $conn = $database->getConnection();
            
            if ($conn) {
                $checkStmt = $conn->prepare("SELECT id FROM newsletter WHERE email = ?");
                $checkStmt->execute([$email]);
                
                if ($checkStmt->fetch()) {
                    $newsletter_message = 'Email já cadastrado na newsletter';
                    $newsletter_type = 'error';
                } else {
                    $stmt = $conn->prepare("INSERT INTO newsletter (nome, email, data_cadastro, ativo) VALUES (?, ?, NOW(), 1)");
                    
                    if ($stmt->execute([$name, $email])) {
                        $newsletter_message = 'Cadastro realizado com sucesso! Você receberá nossas novidades em breve.';
                        $newsletter_type = 'success';
                    } else {
                        $newsletter_message = 'Erro ao processar cadastro';
                        $newsletter_type = 'error';
                    }
                }
            } else {
                $newsletter_message = 'Erro na conexão com o banco de dados';
                $newsletter_type = 'error';
            }
        } catch (Exception $e) {
            error_log("Erro Newsletter: " . $e->getMessage());
            $newsletter_message = 'Erro interno do servidor';
            $newsletter_type = 'error';
        }
    }
}
?>


<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Librali — Aprenda LIBRAS de forma interativa e divertida</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700;800&family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="assets/css/page-transition.css">

</head>
<body>

  <header>
    <img src="assets/images/logo.png" alt="Logo Librali Kids">
    <nav>
      <a href="#" class="nav-link">
        Home
        <div class="confete-container"></div>
      </a>
      <a href="#" class="nav-link">
        Sobre Nós
        <div class="confete-container"></div>
      </a>
      <a href="#" class="nav-link">
        Cursos
        <div class="confete-container"></div>
      </a>
      <a href="#" class="nav-link">
        Jogos
        <div class="confete-container"></div>
      </a>
    </nav>
    <div class="btns">
      <button class="btn-entrar" onclick="window.location.href='auth/adulto/login.php'">
    <i class="fas fa-sign-in-alt"></i>
    Entrar
</button>
      <button class="btn-kids-toggle active-kids">
        <i class="fa-solid fa-user"></i>
        <span>Versão Adulto</span>
      </button>
    </div>
  </header>


<div id="ar-libras-widget">
  <div id="ar-libras-modal" class="ar-modal">
    <div class="ar-modal-content">
      <div class="ar-modal-header">
        <h3>
          <i class="fas fa-eye"></i>
          Reconhecimento de Sinais em Tempo Real
        </h3>
        <button id="ar-close-btn" class="ar-close-btn">
          <i class="fas fa-times"></i>
        </button>
      </div>
      
      <div class="ar-main-container">
        <div class="ar-camera-container">
          <video id="ar-video" class="ar-video" autoplay playsinline></video>
          <canvas id="ar-canvas" class="ar-canvas"></canvas>
          
      
          <div class="ar-overlay">
            <div id="ar-detection-info" class="ar-detection-info">
              <div class="ar-status">
                <span id="ar-status-text">Posicione sua mão na frente da câmera</span>
              </div>
              
              <div id="ar-sign-result" class="ar-sign-result" style="display: none;">
                <div class="ar-sign-name"></div>
                <div class="ar-sign-confidence"></div>
              </div>
            </div>
            
            <div id="ar-tutorial" class="ar-tutorial">
              <div class="ar-tutorial-content">
                <h4>Como usar:</h4>
                <ol>
                  <li>Posicione sua mão na área verde</li>
                  <li>Faça um sinal do alfabeto LIBRAS</li>
                  <li>Aguarde o reconhecimento automático</li>
                </ol>
                <button id="ar-tutorial-close">Entendi!</button>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Painel lateral -->
        <div class="ar-side-panel">
          <!-- Estatísticas -->
          <div class="ar-stats-card">
            <h4><i class="fas fa-chart-line"></i> Estatísticas</h4>
            <div class="ar-stats-grid">
              <div class="ar-stat">
                <span class="ar-stat-number" id="ar-signs-detected">0</span>
                <span class="ar-stat-label">Sinais detectados</span>
              </div>
              <div class="ar-stat">
                <span class="ar-stat-number" id="ar-accuracy">0%</span>
                <span class="ar-stat-label">Precisão média</span>
              </div>
            </div>
          </div>
          
          <!-- Histórico de sinais -->
          <div class="ar-history-card">
            <h4><i class="fas fa-history"></i> Histórico</h4>
            <div id="ar-history-list" class="ar-history-list">
            </div>
          </div>
          
          <!-- Desafio atual -->
          <div class="ar-challenge-card">
            <h4><i class="fas fa-target"></i> Desafio</h4>
            <div class="ar-challenge-content">
              <p>Tente fazer o sinal:</p>
              <div id="ar-current-challenge" class="ar-current-challenge">A</div>
              <button id="ar-new-challenge" class="ar-challenge-btn">Novo Desafio</button>
            </div>
          </div>
        </div>
      </div>
      
      <!-- Controles-->
      <div class="ar-controls">
        <button id="ar-toggle-camera" class="ar-control-btn">
          <i class="fas fa-video"></i>
          Pausar Câmera
        </button>
        <button id="ar-screenshot" class="ar-control-btn">
          <i class="fas fa-camera"></i>
          Capturar
        </button>
        <button id="ar-settings" class="ar-control-btn">
          <i class="fas fa-cog"></i>
          Configurações
        </button>
      </div>
    </div>
  </div>
</div>

  <!-- Hero Section -->
  <section class="hero">
    <div class="container">
      <h1>
        Aprenda 
        <span class="highlight-navy">LIBRAS</span> de forma
        <span class="highlight-orange">interativa</span><br>
        e divertida
      </h1>
      <p class="hero-description">
        Domine a Língua Brasileira de Sinais com metodologia interativa, professores especializados
        e uma plataforma completa. Junte-se a milhares de alunos que estão transformando vidas através da comunicação inclusiva.
      </p>
      <a href="cursos/adulto/index.php" class="btn-get-started">
        Começar agora grátis
        <span class="btn-arrow">
          <i class="fa-solid fa-arrow-right"></i>
        </span>
      </a>
    </div>
  </section>




<section class="ar-libras-preview" id="ar-preview">
  <div class="container">
    <!-- Header da seção -->
    <div class="ar-section-header">
      <h2 class="ar-section-title">
        Reconhecimento de Sinais com <span class="ar-highlight">Realidade Aumentada</span>
      </h2>
      <p class="ar-section-description">
        Use sua câmera para praticar sinais LIBRAS em tempo real. Nossa IA reconhece seus movimentos 
        e te ajuda a aperfeiçoar cada sinal com feedback instantâneo.
      </p>
    </div>

    <!-- Conteúdo principal -->
    <div class="ar-content-grid">
      <!-- Demonstração visual -->
      <div class="ar-demo-container">
        <div class="ar-demo-screen">
          <div class="ar-demo-video">
            <div class="ar-hand-simulation">
              <i class="fas fa-hand-paper"></i>
            </div>
            <div class="ar-detection-overlay">
              <div class="ar-overlay-letter">ÁGU_</div>
              <div class="ar-overlay-confidence">95%</div>
            </div>
          </div>
          <div class="ar-demo-controls">
            <div class="ar-demo-word">ÁGUA</div>
            <div class="ar-demo-progress">
              <div class="ar-progress-bar">
                <div class="ar-progress-fill"></div>
              </div>
              <span>3/4 letras</span>
            </div>
          </div>
        </div>
        
        <!-- Funcionalidades -->
        <div class="ar-features-list">
          <div class="ar-feature-item">
            <i class="fas fa-camera"></i>
            <span>Reconhecimento em tempo real</span>
          </div>
          <div class="ar-feature-item">
            <i class="fas fa-brain"></i>
            <span>IA avançada de detecção</span>
          </div>
          <div class="ar-feature-item">
            <i class="fas fa-book"></i>
            <span>300+ palavras no dicionário</span>
          </div>
          <div class="ar-feature-item">
            <i class="fas fa-chart-line"></i>
            <span>Progresso em tempo real</span>
          </div>
        </div>
      </div>

      <!-- Informações e CTA -->
      <div class="ar-info-container">
        <div class="ar-stats-showcase">
          <h3>Como funciona?</h3>
          <div class="ar-step-list">
            <div class="ar-step">
              <div class="ar-step-number">1</div>
              <div class="ar-step-content">
                <h4>Posicione sua mão</h4>
                <p>Coloque a mão na área de detecção da câmera</p>
              </div>
            </div>
            <div class="ar-step">
              <div class="ar-step-number">2</div>
              <div class="ar-step-content">
                <h4>Faça o sinal</h4>
                <p>Execute o sinal LIBRAS que deseja praticar</p>
              </div>
            </div>
            <div class="ar-step">
              <div class="ar-step-number">3</div>
              <div class="ar-step-content">
                <h4>Receba feedback</h4>
                <p>Veja em tempo real se o sinal está correto</p>
              </div>
            </div>
            <div class="ar-step">
              <div class="ar-step-number">4</div>
              <div class="ar-step-content">
                <h4>Forme palavras</h4>
                <p>Combine letras para formar palavras completas</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Estatísticas impressionantes -->
        <div class="ar-impressive-stats">
          <div class="ar-stat-box">
            <div class="ar-stat-number">95%</div>
            <div class="ar-stat-label">Precisão de detecção</div>
          </div>
          <div class="ar-stat-box">
            <div class="ar-stat-number">300+</div>
            <div class="ar-stat-label">Palavras reconhecidas</div>
          </div>
          <div class="ar-stat-box">
            <div class="ar-stat-number">26</div>
            <div class="ar-stat-label">Letras do alfabeto</div>
          </div>
        </div>

        <!-- Botões de ação -->
        <div class="ar-cta-buttons">
          <button id="ar-start-system" class="ar-btn-primary">
            <i class="fas fa-camera"></i>
            Experimentar Agora
          </button>
        </div>

        <!-- Requisitos -->
        <div class="ar-requirements">
          <h4><i class="fas fa-info-circle"></i> Requisitos</h4>
          <ul>
            <li>Computador com câmera web funcional</li>
            <li>Navegador moderno (Chrome, Firefox, Safari)</li>
            <li>Boa iluminação no ambiente</li>
            <li>Permissão para acesso à câmera</li>
          </ul>
        </div>
      </div>
    </div>

    
    <div class="ar-showcase-cards">
      <div class="ar-showcase-card">
        <div class="ar-card-icon">
          <i class="fas fa-graduation-cap"></i>
        </div>
        <h3>Para Estudantes</h3>
        <p>Pratique o alfabeto LIBRAS de forma interativa e receba feedback instantâneo sobre seus sinais.</p>
      </div>
      
      <div class="ar-showcase-card">
        <div class="ar-card-icon">
          <i class="fas fa-chalkboard-teacher"></i>
        </div>
        <h3>Para Professores</h3>
        <p>Use como ferramenta de ensino em sala de aula para tornar o aprendizado mais envolvente.</p>
      </div>
      
      <div class="ar-showcase-card">
        <div class="ar-card-icon">
          <i class="fas fa-users"></i>
        </div>
        <h3>Para Famílias</h3>
        <p>Aprenda LIBRAS em família de forma divertida e tecnológica, criando momentos de aprendizado.</p>
      </div>
    </div>
  </div>
</section>



<!-- Game Promotion Section -->
<section class="game-promotion" id="game-promotion">
  <div class="container">
    <!-- Header da seção -->
    <div class="game-section-header">
      <span class="game-badge">
        <i class="fas fa-gamepad"></i>
        Novidade Exclusiva
      </span>
      <h2 class="game-section-title">
        Descubra o <span class="game-highlight-navy">LIBRALI GAME </span>
        <br>Aprenda brincando com <span class="game-highlight-orange">gamificação</span>
      </h2>
      <p class="game-section-description">
        Transforme o aprendizado de LIBRAS em uma aventura épica! Com missões interativas, 
        conquistas desbloqueáveis e multiplayer cooperativo, nunca foi tão divertido aprender.
      </p>
    </div>

    <!-- Conteúdo principal -->
    <div class="game-content-grid">
      <!-- Área de preview do jogo -->
      <div class="game-preview-container">
        <div class="game-mockup">
          <div class="game-screen">
            <!-- Simulação da interface do jogo -->
            <div class="game-interface">
              <div class="game-header">
                <div class="game-score">
                  <i class="fas fa-star"></i>
                  <span>1,250 XP</span>
                </div>
                <div class="game-level">Nível 7</div>
              </div>
              
              <div class="game-challenge">
                <div class="game-avatar">
                  <i class="fas fa-user-astronaut"></i>
                </div>
                <div class="game-mission">
                  <h4>Missão: Alfabeto Espacial</h4>
                  <p>Complete os sinais das letras A-Z</p>
                </div>
              </div>
              
              <div class="game-progress">
                <div class="progress-bar">
                  <div class="progress-fill" style="width: 75%"></div>
                </div>
                <span class="progress-text">15/20 sinais</span>
              </div>
            </div>
            
            <!-- Elementos de jogo flutuantes -->
            <div class="game-floating-elements">
              <div class="floating-coin">
                <i class="fas fa-coins"></i>
              </div>
              <div class="floating-star">
                <i class="fas fa-star"></i>
              </div>
              <div class="floating-trophy">
                <i class="fas fa-trophy"></i>
              </div>
            </div>
          </div>
          
          <!-- Controles do dispositivo -->
          <div class="device-controls">
            <div class="control-btn"></div>
            <div class="control-btn"></div>
            <div class="control-btn"></div>
          </div>
        </div>
      </div>
      
      <!-- Informações e funcionalidades -->
      <div class="game-info-panel">
        <!-- Características principais -->
        <div class="game-features-grid">
          <div class="game-feature">
            <div class="feature-icon-container">
              <i class="fas fa-trophy"></i>
            </div>
            <h4>Sistema de Conquistas</h4>
            <p>Desbloqueie medalhas e troféus únicos conforme progride</p>
          </div>
          
          <div class="game-feature">
            <div class="feature-icon-container">
              <i class="fas fa-stopwatch"></i>
            </div>
            <h4>SmartWatch</h4>
            <p>Integre  com  seu SmartWatch e tenha uma imersão de aprendizado ainda melhor</p>
          </div>
          
          <div class="game-feature">
            <div class="feature-icon-container">
              <i class="fas fa-chart-line"></i>
            </div>
            <h4>Progresso Personalizado</h4>
            <p>Acompanhe sua evolução com métricas detalhadas</p>
          </div>
          
          <div class="game-feature">
            <div class="feature-icon-container">
              <i class="fas fa-mobile-alt"></i>
            </div>
            <h4>Disponível em Todos Dispositivos</h4>
            <p>Jogue no celular, tablet ou computador</p>
          </div>
        </div>
        
        <!-- Estatísticas do jogo -->
        <div class="game-stats-card">
          <h4><i class="fas fa-gamepad"></i> Estatísticas do Jogo</h4>
          <div class="game-stats-grid">
            <div class="game-stat">
              <span class="stat-number">50+</span>
              <span class="stat-label">Níveis únicos</span>
            </div>
            <div class="game-stat">
              <span class="stat-number">15K+</span>
              <span class="stat-label">Jogadores ativos</span>
            </div>
            <div class="game-stat">
              <span class="stat-number">98%</span>
              <span class="stat-label">Aprovação</span>
            </div>
          </div>
        </div>
        
        <!-- Botões de ação -->
        <div class="game-cta-section">
          <h4>Pronto para começar a aventura?</h4>
          <div class="game-cta-buttons">
            <a href="game/web/index.html" class="game-btn-primary">
              <i class="fas fa-play"></i>
              Jogar Agora
            </a>
            <a href="#" class="game-btn-secondary" onclick="openGameModal(); return false;">
              <i class="fas fa-info-circle"></i>
              Saiba Mais
            </a>
          </div>
          
          <div class="game-availability">
            <span class="availability-text">Disponível para:</span>
            <div class="platform-icons">
              <i class="fab fa-android"></i>
              <i class="fas fa-desktop"></i>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

 
<div id="gameInfoModal" class="game-modal-overlay">
  <div class="game-modal-container">

<!-- Header do Modal -->
<div class="game-modal-header">
  <div class="game-modal-title">
    <div class="game-modal-icon">
      <i class="fas fa-gamepad"></i>
    </div>
    <div>
      <h3>LIBRALI GAME</h3>
      <span class="game-modal-subtitle">Jogue com seu SmartWatch</span>
    </div>
  </div>
  <button class="game-modal-close" onclick="closeGameModal()">
    <i class="fas fa-times"></i>
  </button>
</div>

<!-- Body do Modal -->
<div class="game-modal-body">
  <!-- Seção Principal -->
  <div class="game-modal-main">
    <!-- Preview do SmartWatch -->
    <div class="smartwatch-preview">
      <div class="watch-mockup">
        <div class="watch-screen" id="watchScreen">
          <div class="watch-interface">
            <div class="watch-status">
              <div class="signal-indicator connected">
                <i class="fas fa-wifi"></i>
                <span>Conectado</span>
              </div>
            </div>
            
            <div class="watch-game-area">
              <div class="question-display">
                <h4>Qual o sinal para "ÁGUA"?</h4>
              </div>
              
              <div class="answer-options">
                <button class="watch-option">A</button>
                <button class="watch-option">B</button>
                <button class="watch-option active">C</button>
                <button class="watch-option">D</button>
              </div>
              
              <div class="watch-feedback success">
                <i class="fas fa-check-circle"></i>
                <span>Correto!</span>
              </div>
            </div>
          </div>
        </div>
        <div class="watch-crown"></div>
        <div class="watch-button"></div>
      </div>
      <div class="feedback-demo">
        <button class="demo-btn success" onclick="showFeedback('success')">
          <i class="fas fa-check"></i>
          Acerto
        </button>
        <button class="demo-btn error" onclick="showFeedback('error')">
          <i class="fas fa-times"></i>
          Erro
        </button>
      </div>
    </div>

    <div class="setup-steps">
      <h4><i class="fas fa-list-ol"></i> Como Configurar</h4>
      
      <div class="steps-container">
        <div class="step-card">
          <div class="step-number">1</div>
          <div class="step-content">
            <h5>Baixe o App no SmartWatch</h5>
            <p>Instale o aplicativo "LIBRALI GAME" diretamente na loja do seu smartwatch ou via QR Code.</p>
            <div class="step-visual">
              <i class="fas fa-download"></i>
              <span class="step-label">Download APK</span>
            </div>
          </div>
        </div>

        <div class="step-card">
          <div class="step-number">2</div>
          <div class="step-content">
            <h5>Pareamento com seu Celular</h5>
            <p>Após instalar o aplicativo, o app detectará automaticamente dispositivos próximos e já estará pronto para jogar.</p>
            
          </div>
        </div>

        <div class="step-card">
          <div class="step-number">3</div>
          <div class="step-content">
            <h5>Comece a Jogar</h5>
            <p>As perguntas aparecerão conforme ocorrer a exploração da cidade. Responda tocando na opção correta e veja o feedback visual instantâneo!</p>
            <div class="step-visual">
              <i class="fas fa-play-circle"></i>
              <span class="step-label">Diversão garantida</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Funcionalidades do SmartWatch -->
  <div class="watch-features-section">
    <h4><i class="fas fa-star"></i> Funcionalidades do SmartWatch</h4>
    
    <div class="watch-features-grid">
      <div class="watch-feature">
        <div class="feature-icon green">
          <i class="fas fa-check-circle"></i>
        </div>
        <div class="feature-info">
          <h6>Feedback Visual Instantâneo</h6>
          <p><strong>Verde</strong> para acertos, <strong>Vermelho</strong> para erros</p>
        </div>
      </div>
      
      
      
      <div class="watch-feature">
        <div class="feature-icon orange">
          <i class="fas fa-trophy"></i>
        </div>
        <div class="feature-info">
          <h6>Sistema de Pontuação</h6>
          <p>Acompanhe seus pontos e conquistas em tempo real</p>
        </div>
      </div>
      
      
    </div>
  </div>

  <!-- Compatibilidade -->
  <div class="compatibility-section">
    <h4><i class="fas fa-devices"></i> Compatibilidade</h4>
    
    <div class="compatibility-grid">
      <div class="device-compat">
        <i class="fab fa-android"></i>
        <span>WearOS</span>
      </div>
      <div class="device-compat">
        <i class="fab fa-apple"></i>
        <span>Apple Watch</span>
      </div>
      <div class="device-compat">
        <i class="fas fa-clock"></i>
        <span>Samsung Galaxy Watch</span>
      </div>
      <div class="device-compat">
        <i class="fas fa-heartbeat"></i>
        <span>Fitbit Versa</span>
      </div>
    </div>
  </div>
</div>

<!-- Footer do Modal -->
<div class="game-modal-footer">
  <div class="modal-cta-section">
    <div class="cta-text">
      <h4>Pronto para a experiência completa?</h4>
      <p>Baixe agora e transforme seu smartwatch em um centro de aprendizado!</p>
    </div>
    <div class="modal-buttons">
      <button class="modal-btn-primary" onclick="downloadApp()">
        <i class="fas fa-download"></i>
        Baixar APK
      </button>
      <button class="modal-btn-secondary" onclick="watchDemo()">
        <i class="fas fa-video"></i>
        Ver Tutorial
      </button>
    </div>
  </div>
</div>
</div>
</section>


<section class="why-libras-modern">
  <div class="container">
    <div class="why-header">
      <span class="why-badge">
        <i class="fa-solid fa-lightbulb"></i>
        Transforme Vidas
      </span>
      <h2 class="why-title">
        Por que aprender <span class="why-highlight">LIBRAS?</span>
      </h2>
      <p class="why-description">
        LIBRAS é muito mais que uma língua - é uma ponte para a inclusão, 
        uma porta para novas oportunidades e um ato de empatia que transforma vidas.
      </p>
    </div>

    <div class="why-content-grid">
      <div class="why-featured-card">
        <div class="featured-card-content">
          <div class="featured-icon">
            <i class="fa-solid fa-users"></i>
          </div>
          <h3 class="featured-title">10 Milhões+</h3>
          <p class="featured-subtitle">Brasileiros com deficiência auditiva</p>
          <p class="featured-text">
            Aprender LIBRAS significa se conectar com milhões de pessoas e 
            contribuir para uma sociedade mais inclusiva e acessível.
          </p>
          <div class="featured-stats">
            <div class="stat-item">
              <span class="stat-number">2002</span>
              <span class="stat-label">Língua oficial</span>
            </div>
            <div class="stat-divider"></div>
            <div class="stat-item">
              <span class="stat-number">100%</span>
              <span class="stat-label">Inclusivo</span>
            </div>
          </div>
        </div>
      </div>

      
      <div class="why-reasons-grid">
        <div class="reason-card card-navy">
          <div class="reason-icon">
            <i class="fa-solid fa-briefcase"></i>
          </div>
          <h3 class="reason-title">Oportunidades Profissionais</h3>
          <p class="reason-text">
            Destaque-se no mercado de trabalho. Empresas buscam profissionais que promovem inclusão.
          </p>
          <ul class="reason-list">
            <li>Intérprete de LIBRAS</li>
            <li>Educação inclusiva</li>
            <li>Atendimento acessível</li>
          </ul>
        </div>

        
        <div class="reason-card card-orange">
          <div class="reason-icon">
            <i class="fa-solid fa-heart"></i>
          </div>
          <h3 class="reason-title">Inclusão Social</h3>
          <p class="reason-text">
            Quebre barreiras de comunicação e promova um mundo mais justo e acessível para todos.
          </p>
          <ul class="reason-list">
            <li>Comunique-se melhor</li>
            <li>Faça a diferença</li>
            <li>Seja um agente de mudança</li>
          </ul>
        </div>

        
        <div class="reason-card card-light">
          <div class="reason-icon">
            <i class="fa-solid fa-brain"></i>
          </div>
          <h3 class="reason-title">Desenvolvimento Cognitivo</h3>
          <p class="reason-text">
            Estudos mostram que aprender línguas de sinais melhora memória, coordenação e raciocínio espacial.
          </p>
          <ul class="reason-list">
            <li>Estimula o cérebro</li>
            <li>Melhora concentração</li>
            <li>Aumenta criatividade</li>
          </ul>
        </div>

        
        <div class="reason-card card-gradient">
          <div class="reason-icon">
            <i class="fa-solid fa-graduation-cap"></i>
          </div>
          <h3 class="reason-title">Requisito Legal</h3>
          <p class="reason-text">
            LIBRAS é obrigatória em cursos de licenciatura e cada vez mais presente em concursos públicos.
          </p>
          <ul class="reason-list">
            <li>Exigida na educação</li>
            <li>Diferencial em concursos</li>
            <li>Valorização curricular</li>
          </ul>
        </div>
      </div>
    </div>

    

    <div class="impact-stats-bar">
      <div class="impact-stat">
        <div class="impact-icon">
          <i class="fa-solid fa-globe"></i>
        </div>
        <div class="impact-content">
          <span class="impact-number">70 milhões</span>
          <span class="impact-label">Surdos no mundo</span>
        </div>
      </div>

      <div class="impact-stat">
        <div class="impact-icon">
          <i class="fa-solid fa-certificate"></i>
        </div>
        <div class="impact-content">
          <span class="impact-number">Lei 10.436</span>
          <span class="impact-label">Reconhecimento oficial</span>
        </div>
      </div>

      <div class="impact-stat">
        <div class="impact-icon">
          <i class="fa-solid fa-chart-line"></i>
        </div>
        <div class="impact-content">
          <span class="impact-number">+300%</span>
          <span class="impact-label">Crescimento de vagas</span>
        </div>
      </div>

      <div class="impact-stat">
        <div class="impact-icon">
          <i class="fa-solid fa-hands-holding-heart"></i>
        </div>
        <div class="impact-content">
          <span class="impact-number">Infinitas</span>
          <span class="impact-label">Vidas transformadas</span>
        </div>
      </div>
    </div>

    
    <div class="why-bottom-cta">
      <p class="cta-text">Pronto para fazer parte dessa transformação?</p>
      <a href="#" class="why-cta-btn">
        Começar a aprender agora
        <i class="fa-solid fa-arrow-right"></i>
      </a>
    </div>
  </div>
</section>


  <section class="features">
    <div class="features-section">
      <div class="container">
        <h2 class="section-title">
          Tecnologia <span class="highlight">avançada</span><br>
          para acelerar seu aprendizado
        </h2>
      </div>
    </div>
    <div class="container">
      <div class="features-grid">
        <div class="feature-card card-cyan">
          <div class="feature-icon">
            <i class="fa-solid fa-hands"></i>
          </div>
          <div>
            <h3>Reconhecimento<br><span class="highlight-card">de Sinais IA</span></h3>
            <p>Use sua câmera para praticar sinais e receba feedback instantâneo da nossa inteligência artificial</p>
          </div>
        </div>

        <div class="feature-card card-dark">
          <div class="feature-icon">
            <i class="fa-solid fa-gamepad"></i>
          </div>
          <div>
            <h3>Jogos<br><span class="highlight-card">Educativos</span></h3>
            <p>Aprenda brincando com jogos de memória, quiz de sinais e desafios progressivos adaptados ao seu nível</p>
          </div>
        </div>

        <div class="feature-card card-coral">
          <div class="feature-icon">
            <i class="fa-solid fa-book-open"></i>
          </div>
          <div>
            <h3>Dicionário<br><span class="highlight-card">Interativo</span></h3>
            <p>Mais de 5.000 sinais catalogados com vídeos em alta definição, classificações e exemplos práticos</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  
  <section id="niveis" class="learning-levels">
    <div class="container">
      <h2 class="section-title">
        Trilhas de <span class="highlight">aprendizado</span><br>
        para todos os níveis
      </h2>
      <div class="levels-grid">
        <div class="level-card">
          <span class="level-badge badge-basico">BÁSICO</span>
          <h3>Fundamentos</h3>
          <p>Ideal para quem está começando sua jornada em LIBRAS</p>
          <ul class="level-topics">
            <li>Alfabeto manual</li>
            <li>Números e quantidades</li>
            <li>Cumprimentos básicos</li>
            <li>Apresentação pessoal</li>
            <li>Vocabulário do cotidiano</li>
          </ul>
        </div>

        <div class="level-card">
          <span class="level-badge badge-intermediario">INTERMEDIÁRIO</span>
          <h3>Conversação</h3>
          <p>Desenvolva suas habilidades de comunicação em LIBRAS</p>
          <ul class="level-topics">
            <li>Estrutura gramatical</li>
            <li>Expressões faciais</li>
            <li>Diálogos complexos</li>
            <li>Contextos profissionais</li>
            <li>Classificadores</li>
          </ul>
        </div>

        <div class="level-card">
          <span class="level-badge badge-avancado">AVANÇADO</span>
          <h3>Fluência</h3>
          <p>Domine LIBRAS e torne-se fluente na língua</p>
          <ul class="level-topics">
            <li>Interpretação avançada</li>
            <li>Literatura surda</li>
            <li>Cultura surda</li>
            <li>Tradução simultânea</li>
            <li>Certificação profissional</li>
          </ul>
        </div>
      </div>
    </div>
  </section>

  

<section class="services-section">
  <div class="container">
    <div class="services-wrapper">
      
      <div class="services-list">
        <div class="services-header">
          <h2>Nossos <span class="highlight-services">Recursos</span></h2>
          <p>Descubra todas as ferramentas que preparamos para você dominar LIBRAS de forma completa</p>
        </div>

        <div class="service-items">
          <div class="service-item active" data-service="video">
            <span class="service-number">01</span>
            <span class="service-title">Vídeo Aulas</span>
            <i class="fa-solid fa-arrow-right service-arrow"></i>
          </div>

          <div class="service-item" data-service="jogos">
            <span class="service-number">02</span>
            <span class="service-title">Jogos Interativos</span>
            <i class="fa-solid fa-arrow-right service-arrow"></i>
          </div>

          <div class="service-item" data-service="dicionario">
            <span class="service-number">03</span>
            <span class="service-title">Tradutor Simultâneo de Libras</span>
            <i class="fa-solid fa-arrow-right service-arrow"></i>
          </div>

          <div class="service-item" data-service="ia">
            <span class="service-number">04</span>
            <span class="service-title">Prática com IA</span>
            <i class="fa-solid fa-arrow-right service-arrow"></i>
          </div>
        </div>
      </div>

      <div class="services-display">
        <div class="service-content active" data-content="video">
          <div class="service-image">
            <img src="assets/images/videoAula.png" alt="Vídeo Aulas">
          </div>
          
          <div class="service-cards">
            <div class="service-card card-top">
              <span class="card-badge">Aprendizado</span>
              <div class="card-content">
                <h3 class="card-title">Vídeo Aulas</h3>
                <p class="card-description">Aprenda com demonstrações claras de cada sinal</p>
              </div>
              <a href="cursos/adulto/index.php" class="card-btn">
                <i class="fa-solid fa-arrow-right"></i>
              </a>
            </div>
            
            <div class="service-card card-bottom">
              <span class="card-badge">Comece agora</span>
              <div class="card-content">
                <h3 class="card-title">Aulas Práticas</h3>
                <p class="card-description">Mergulhe em conteúdos interativos e envolventes</p>
              </div>
              <a href="cursos/adulto/index.php" class="card-btn">
                <i class="fa-solid fa-arrow-right"></i>
              </a>
            </div>
          </div>
        </div>

        
        <div class="service-content" data-content="jogos">
          <div class="service-image">
            <img src="assets/images/jogosInterativos.png" alt="Jogos Interativos">
          </div>
          
          <div class="service-cards">
            <div class="service-card card-top">
              <span class="card-badge">Jogo</span>
              <div class="card-content">
                <h3 class="card-title">Explore Libras</h3>
                <p class="card-description">Explore a cidade e responda as perguntas sobre Libras</p>
              </div>
              <a href="game/web/index.html" class="card-btn">
                <i class="fa-solid fa-arrow-right"></i>
              </a>
            </div>
            
            <div class="service-card card-bottom">
              <span class="card-badge">Diversão</span>
              <div class="card-content">
                <h3 class="card-title">Aprenda Jogando</h3>
                <p class="card-description">Desafios progressivos para todos os níveis</p>
              </div>
              <a href="game/web/index.html" class="card-btn">
                <i class="fa-solid fa-arrow-right"></i>
              </a>
            </div>
          </div>
        </div>

        <div class="service-content" data-content="dicionario">
          <div class="service-image">
            <img src="assets/images/crianca.jpg" alt="Tradutor de Libras">
          </div>
          
          <div class="service-cards">
            <div class="service-card card-top">
              <span class="card-badge">Referência</span>
              <div class="card-content">
                <h3 class="card-title">Tradutor Simultâneo</h3>
                <p class="card-description">Utilize o tradutor em tempo real para se comunicar de forma simples e rápida</p>
              </div>
              <a href="#" class="card-btn">
                <i class="fa-solid fa-arrow-right"></i>
              </a>
            </div>
            
            <div class="service-card card-bottom">
              <span class="card-badge">Explore</span>
              <div class="card-content">
                <h3 class="card-title">Buscar Sinais</h3>
                <p class="card-description">Encontre rapidamente o que precisa</p>
              </div>
            </div>
          </div>
        </div>

        <div class="service-content" data-content="ia">
          <div class="service-image">
            <img src="assets/images/tradutor.jpg" alt="Prática com IA">
          </div>
          
          <div class="service-cards">
            <div class="service-card card-top">
              <span class="card-badge">Tecnologia</span>
              <div class="card-content">
                <h3 class="card-title">IA Avançada</h3>
                <p class="card-description">Reconhecimento inteligente de sinais</p>
              </div>
              <a href="#ar-preview" class="card-btn">
                <i class="fa-solid fa-arrow-right"></i>
              </a>
            </div>
            
            <div class="service-card card-bottom">
              <span class="card-badge">Pratique</span>
              <div class="card-content">
                <h3 class="card-title">Feedback Instantâneo</h3>
                <p class="card-description">Aprimore seus sinais com IA</p>
              </div>
              <a href="#ar-preview" class="card-btn">
                <i class="fa-solid fa-arrow-right"></i>
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<section class="avaliacoes">
  <div class="container">
    <h2>O que nossos alunos dizem</h2>
    <p class="descricao">
      Milhares de pessoas já transformaram suas vidas aprendendo LIBRAS conosco. Veja alguns depoimentos inspiradores de nossa comunidade.
    </p>

    <div class="slider">
      <div class="avaliacao ativa">
        <div class="avaliacao-icon">
          <i class="fas fa-user-circle"></i>
        </div>
        <p>"O Librali mudou minha vida! Consegui me comunicar com minha filha surda pela primeira vez usando sinais. A metodologia é incrível e muito fácil de seguir."</p>
        <h3>Maria Santos</h3>
        <span class="avaliacao-role">Mãe e Estudante</span>
      </div>

      <div class="avaliacao">
        <div class="avaliacao-icon">
          <i class="fas fa-user-circle"></i>
        </div>
        <p>"Como professor, preciso me comunicar com todos os meus alunos. O curso me deu confiança e conhecimento para criar uma sala de aula verdadeiramente inclusiva."</p>
        <h3>Carlos Oliveira</h3>
        <span class="avaliacao-role">Professor de Educação Infantil</span>
      </div>

      <div class="avaliacao">
        <div class="avaliacao-icon">
          <i class="fas fa-user-circle"></i>
        </div>
        <p>"Trabalho na área da saúde e sempre quis atender melhor pacientes surdos. Com o Librali, aprendi LIBRAS de forma prática e hoje faço a diferença no atendimento."</p>
        <h3>Ana Rodrigues</h3>
        <span class="avaliacao-role">Enfermeira</span>
      </div>
    </div>
    </div>

    <div class="controles">
      <span class="dot ativo"></span>
      <span class="dot"></span>
      <span class="dot"></span>
    </div>
  </div>
</section>


 <section class="descubra-olhares-section">
        <div class="descubra-olhares-header">
            <h2 class="descubra-olhares-titulo">Descubra Olhares</h2>
            <p class="descubra-olhares-subtitulo">Entrevistas<span> e pesquisa de campo</span></p>
        </div>
        
        <div class="videos-galeria-grid">
            <div class="video-principal-wrapper">
                <div class="video-principal-container" data-video="video1.mp4">
                    <img src="data:image/svg+xml,%3Csvg width='600' height='420' xmlns='http://www.w3.org/2000/svg'%3E%3Cdefs%3E%3ClinearGradient id='grad1' x1='0%25' y1='0%25' x2='100%25' y2='100%25'%3E%3Cstop offset='0%25' style='stop-color:%238B0000;stop-opacity:1' /%3E%3Cstop offset='100%25' style='stop-color:%23DC143C;stop-opacity:1' /%3E%3C/linearGradient%3E%3C/defs%3E%3Crect fill='url(%23grad1)' width='600' height='420'/%3E%3Ctext x='50%25' y='45%25' text-anchor='middle' fill='%23FFD700' font-size='42' font-family='Poppins' font-weight='bold'%3E7 Years of the%3C/text%3E%3Ctext x='50%25' y='55%25' text-anchor='middle' fill='%23FFD700' font-size='42' font-family='Poppins' font-weight='bold'%3EHeartbroken%3C/text%3E%3C/svg%3E" alt="7 Years of the Heartbroken">
                    <div class="video-hover-overlay">
                        <div class="video-play-btn"></div>
                    </div>
                </div>
                <div class="video-principal-descricao">
                    <h3>A Day In The Life With Rie Hata</h3>
                    <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry.</p>
                </div>
            </div>
            
            <div class="videos-laterais-lista">
                <div class="video-lateral-item" data-video="video2.mp4">
                    <div class="video-lateral-thumbnail">
                        <img src="data:image/svg+xml,%3Csvg width='180' height='130' xmlns='http://www.w3.org/2000/svg'%3E%3Cdefs%3E%3ClinearGradient id='grad2' x1='0%25' y1='0%25' x2='100%25' y2='100%25'%3E%3Cstop offset='0%25' style='stop-color:%23B8860B;stop-opacity:1' /%3E%3Cstop offset='100%25' style='stop-color:%23DAA520;stop-opacity:1' /%3E%3C/linearGradient%3E%3C/defs%3E%3Crect fill='url(%23grad2)' width='180' height='130'/%3E%3Ctext x='50%25' y='55%25' text-anchor='middle' fill='%23000' font-size='16' font-family='Poppins' font-weight='600'%3EA DAY IN THE LIFE%3C/text%3E%3C/svg%3E" alt="A Day In The Life">
                        <div class="video-hover-overlay">
                            <div class="video-play-btn"></div>
                        </div>
                    </div>
                    <div class="video-lateral-info">
                        <h3>A Day In The Life With Rie Hata</h3>
                        <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry.</p>
                    </div>
                </div>
                
                <div class="video-lateral-item" data-video="video3.mp4">
                    <div class="video-lateral-thumbnail">
                        <img src="data:image/svg+xml,%3Csvg width='180' height='130' xmlns='http://www.w3.org/2000/svg'%3E%3Cdefs%3E%3ClinearGradient id='grad3' x1='0%25' y1='0%25' x2='100%25' y2='100%25'%3E%3Cstop offset='0%25' style='stop-color:%232F4F4F;stop-opacity:1' /%3E%3Cstop offset='100%25' style='stop-color:%23556B2F;stop-opacity:1' /%3E%3C/linearGradient%3E%3C/defs%3E%3Crect fill='url(%23grad3)' width='180' height='130'/%3E%3Ctext x='50%25' y='55%25' text-anchor='middle' fill='%23FFF' font-size='24' font-family='Poppins' font-weight='700'%3EMONAVC%3C/text%3E%3C/svg%3E" alt="MONAVC">
                        <div class="video-hover-overlay">
                            <div class="video-play-btn"></div>
                        </div>
                    </div>
                    <div class="video-lateral-info">
                        <h3>A Day In The Life With Rie Hata</h3>
                        <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry.</p>
                    </div>
                </div>
                
                <div class="video-lateral-item" data-video="video4.mp4">
                    <div class="video-lateral-thumbnail">
                        <img src="data:image/svg+xml,%3Csvg width='180' height='130' xmlns='http://www.w3.org/2000/svg'%3E%3Cdefs%3E%3ClinearGradient id='grad4' x1='0%25' y1='0%25' x2='100%25' y2='100%25'%3E%3Cstop offset='0%25' style='stop-color:%238B4513;stop-opacity:1' /%3E%3Cstop offset='100%25' style='stop-color:%23A0522D;stop-opacity:1' /%3E%3C/linearGradient%3E%3C/defs%3E%3Crect fill='url(%23grad4)' width='180' height='130'/%3E%3Ccircle cx='90' cy='65' r='35' fill='%23FFD700'/%3E%3C/svg%3E" alt="Featured Item">
                        <div class="video-hover-overlay">
                            <div class="video-play-btn"></div>
                        </div>
                    </div>
                    <div class="video-lateral-info">
                        <h3>A Day In The Life With Rie Hata</h3>
                        <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry.</p>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="galeria-ver-mais">
            <a href="#" id="btnVerMaisVideos">Ver mais</a>
        </div>

        
        <div class="videos-adicionais-grid" id="videosAdicionaisContainer">
            <div class="video-card-item" data-video="video5.mp4">
                <div class="video-card-thumbnail">
                    <img src="data:image/svg+xml,%3Csvg width='280' height='200' xmlns='http://www.w3.org/2000/svg'%3E%3Cdefs%3E%3ClinearGradient id='grad5' x1='0%25' y1='0%25' x2='100%25' y2='100%25'%3E%3Cstop offset='0%25' style='stop-color:%234169E1;stop-opacity:1' /%3E%3Cstop offset='100%25' style='stop-color:%231E90FF;stop-opacity:1' /%3E%3C/linearGradient%3E%3C/defs%3E%3Crect fill='url(%23grad5)' width='280' height='200'/%3E%3C/svg%3E" alt="Vídeo 5">
                    <div class="video-hover-overlay">
                        <div class="video-play-btn"></div>
                    </div>
                </div>
                <h3>Behind The Scenes</h3>
                <p>Explore os bastidores e descubra como tudo acontece.</p>
            </div>

            <div class="video-card-item" data-video="video6.mp4">
                <div class="video-card-thumbnail">
                    <img src="data:image/svg+xml,%3Csvg width='280' height='200' xmlns='http://www.w3.org/2000/svg'%3E%3Cdefs%3E%3ClinearGradient id='grad6' x1='0%25' y1='0%25' x2='100%25' y2='100%25'%3E%3Cstop offset='0%25' style='stop-color:%23DC143C;stop-opacity:1' /%3E%3Cstop offset='100%25' style='stop-color:%23FF1493;stop-opacity:1' /%3E%3C/linearGradient%3E%3C/defs%3E%3Crect fill='url(%23grad6)' width='280' height='200'/%3E%3C/svg%3E" alt="Vídeo 6">
                    <div class="video-hover-overlay">
                        <div class="video-play-btn"></div>
                    </div>
                </div>
                <h3>Creative Process</h3>
                <p>Conheça o processo criativo por trás das produções.</p>
            </div>

            <div class="video-card-item" data-video="video7.mp4">
                <div class="video-card-thumbnail">
                    <img src="data:image/svg+xml,%3Csvg width='280' height='200' xmlns='http://www.w3.org/2000/svg'%3E%3Cdefs%3E%3ClinearGradient id='grad7' x1='0%25' y1='0%25' x2='100%25' y2='100%25'%3E%3Cstop offset='0%25' style='stop-color:%2320B2AA;stop-opacity:1' /%3E%3Cstop offset='100%25' style='stop-color:%2348D1CC;stop-opacity:1' /%3E%3C/linearGradient%3E%3C/defs%3E%3Crect fill='url(%23grad7)' width='280' height='200'/%3E%3C/svg%3E" alt="Vídeo 7">
                    <div class="video-hover-overlay">
                        <div class="video-play-btn"></div>
                    </div>
                </div>
                <h3>Exclusive Interview</h3>
                <p>Entrevistas exclusivas com os principais talentos.</p>
            </div>

            <div class="video-card-item" data-video="video8.mp4">
                <div class="video-card-thumbnail">
                    <img src="data:image/svg+xml,%3Csvg width='280' height='200' xmlns='http://www.w3.org/2000/svg'%3E%3Cdefs%3E%3ClinearGradient id='grad8' x1='0%25' y1='0%25' x2='100%25' y2='100%25'%3E%3Cstop offset='0%25' style='stop-color:%23FF8C00;stop-opacity:1' /%3E%3Cstop offset='100%25' style='stop-color:%23FFA500;stop-opacity:1' /%3E%3C/linearGradient%3E%3C/defs%3E%3Crect fill='url(%23grad8)' width='280' height='200'/%3E%3C/svg%3E" alt="Vídeo 8">
                    <div class="video-hover-overlay">
                        <div class="video-play-btn"></div>
                    </div>
                </div>
                <h3>Making Of</h3>
                <p>Veja como as melhores produções ganham vida.</p>
            </div>

            <div class="video-card-item" data-video="video9.mp4">
                <div class="video-card-thumbnail">
                    <img src="data:image/svg+xml,%3Csvg width='280' height='200' xmlns='http://www.w3.org/2000/svg'%3E%3Cdefs%3E%3ClinearGradient id='grad9' x1='0%25' y1='0%25' x2='100%25' y2='100%25'%3E%3Cstop offset='0%25' style='stop-color:%239370DB;stop-opacity:1' /%3E%3Cstop offset='100%25' style='stop-color:%23BA55D3;stop-opacity:1' /%3E%3C/linearGradient%3E%3C/defs%3E%3Crect fill='url(%23grad9)' width='280' height='200'/%3E%3C/svg%3E" alt="Vídeo 9">
                    <div class="video-hover-overlay">
                        <div class="video-play-btn"></div>
                    </div>
                </div>
                <h3>Documentary Series</h3>
                <p>Série documental sobre arte e cultura contemporânea.</p>
            </div>

            <div class="video-card-item" data-video="video10.mp4">
                <div class="video-card-thumbnail">
                    <img src="data:image/svg+xml,%3Csvg width='280' height='200' xmlns='http://www.w3.org/2000/svg'%3E%3Cdefs%3E%3ClinearGradient id='grad10' x1='0%25' y1='0%25' x2='100%25' y2='100%25'%3E%3Cstop offset='0%25' style='stop-color:%23228B22;stop-opacity:1' /%3E%3Cstop offset='100%25' style='stop-color:%2332CD32;stop-opacity:1' /%3E%3C/linearGradient%3E%3C/defs%3E%3Crect fill='url(%23grad10)' width='280' height='200'/%3E%3C/svg%3E" alt="Vídeo 10">
                    <div class="video-hover-overlay">
                        <div class="video-play-btn"></div>
                    </div>
                </div>
                <h3>Special Edition</h3>
                <p>Edição especial com conteúdo nunca visto antes.</p>
            </div>
        </div>
    </section>

    
    <div class="video-modal-overlay" id="videoModalOverlay">
        <div class="video-modal-container">
            <button class="video-modal-fechar" id="btnFecharModal">×</button>
            <video id="videoPlayerModal" controls>
                <source src="" type="video/mp4">
                Seu navegador não suporta a reprodução de vídeo.
            </video>
        </div>
    </div>


  <!-- App Download Section -->
  <section class="app-download">
    <div class="container">
      <div class="app-content">
        <div class="app-text">
          <span class="app-badge"> Em Breve</span>
          <h2>Aprenda LIBRAS<br>onde você estiver</h2>
          <p>Nosso aplicativo mobile está chegando! Pratique sinais, assista vídeo-aulas e acompanhe seu progresso direto do seu celular. Disponível em breve para iOS e Android.</p>
          
          <ul class="app-features">
            <li>Acesso offline aos conteúdos</li>
            <li>Notificações de prática diária</li>
            <li>Reconhecimento de sinais com IA</li>
            <li>Sincronização entre dispositivos</li>
          </ul>

          <div class="app-buttons">
            <a href="#" class="app-store-btn">
              <i class="fa-brands fa-apple"></i>
              <div class="app-store-info">
                <span class="app-store-label">Em breve na</span>
                <span class="app-store-name">App Store</span>
              </div>
            </a>
            <a href="#" class="app-store-btn">
              <i class="fa-brands fa-google-play"></i>
              <div class="app-store-info">
                <span class="app-store-label">Em breve no</span>
                <span class="app-store-name">Google Play</span>
              </div>
            </a>
          </div>
        </div>

        <div class="app-mockup">
          <img src="./assets/images/celular.png"  alt="">
        </div>
      </div>
    </div>
  </section>

   <section id="secao-frase" class="secao-frase" aria-label="Frase animada" tabindex="0">
  <div class="frase-conteudo">
    <span class="frase-palavra" data-lado="right">Onde</span>
    <span class="frase-palavra" data-lado="left">a</span>
    <span class="frase-palavra" data-lado="right">libras</span>

    <span class="frase-palavra" data-lado="left">sussura</span>
    <span class="frase-palavra" data-lado="right">à </span>
    <span class="frase-palavra" data-lado="left">liberdade,</span>

    <span class="frase-palavra" data-lado="right">conectam-se</span>
    <span class="frase-palavra" data-lado="left"></span>
    <span class="frase-palavra" data-lado="right">e</span>

    <span class="frase-palavra" data-lado="left">permite</span>
    <span class="frase-palavra" data-lado="right">voar!</span>
  </div>
</section>

  <!-- CTA Section -->
<section class="cta-modern">
  <div class="container">
    <div class="cta-wrapper">
      <div class="cta-content">
        <span class="cta-badge">
          <i class="fa-solid fa-sparkles"></i>
          Comece Grátis Hoje
        </span>
        <h2 class="cta-title">
          Pronto para se comunicar 
          <span class="cta-highlight">sem barreiras?</span>
        </h2>
        <p class="cta-description">
          Junte-se a mais de 50.000 estudantes que já estão transformando vidas através da LIBRAS. 
          Comece sua jornada hoje mesmo, totalmente gratuito!
        </p>
        
        <div class="cta-features">
          <div class="cta-feature">
            <i class="fa-solid fa-check-circle"></i>
            <span>100% gratuito, para sempre</span>
          </div>
          <div class="cta-feature">
            <i class="fa-solid fa-check-circle"></i>
            <span>Acesso completo a todos os recursos</span>
          </div>
          <div class="cta-feature">
            <i class="fa-solid fa-check-circle"></i>
            <span>Aprenda no seu próprio ritmo</span>
          </div>
        </div>

        <div class="cta-buttons">
          <a href="#" class="cta-btn primary">
            Criar minha conta grátis
            <i class="fa-solid fa-arrow-right"></i>
          </a>
          <a href="#" class="cta-btn secondary">
            <i class="fa-solid fa-play-circle"></i>
            Ver demonstração
          </a>
        </div>
      </div>

      
      <div class="cta-card-wrapper">
        <div class="cta-card">
          <div class="cta-card-header">
            <span class="cta-card-badge">Newsletter</span>
            <div class="cta-card-icon">
              <i class="fa-solid fa-bell"></i>
            </div>
          </div>
          
          <?php if ($newsletter_type === 'success'): ?>
            <div class="newsletter-success-final">
              <i class="fas fa-check-circle"></i>
              <h3>Cadastro realizado!</h3>
              <p>Obrigado por se inscrever! Você receberá nossas novidades em breve.</p>
            </div>
          <?php else: ?>
            <div class="cta-card-body">
              <h3 class="cta-card-title">Fique por dentro!</h3>
              <p class="cta-card-text">
                Receba dicas exclusivas, novos conteúdos e atualizações sobre LIBRAS 
                diretamente no seu e-mail.
              </p>
            </div>

            <form method="POST" class="cta-newsletter-form">
              <div class="form-group">
                <label for="newsletter-name" class="form-label">Seu nome</label>
                <input 
                  type="text" 
                  id="newsletter-name" 
                  name="newsletter_name"
                  class="form-input" 
                  placeholder="Digite seu nome"
                  required
                  value="<?php echo isset($_POST['newsletter_name']) ? htmlspecialchars($_POST['newsletter_name']) : ''; ?>"
                >
              </div>

              <div class="form-group">
                <label for="newsletter-email" class="form-label">Seu e-mail</label>
                <input 
                  type="email" 
                  id="newsletter-email" 
                  name="newsletter_email"
                  class="form-input" 
                  placeholder="seuemail@exemplo.com"
                  required
                  value="<?php echo isset($_POST['newsletter_email']) ? htmlspecialchars($_POST['newsletter_email']) : ''; ?>"
                >
              </div>

              <button type="submit" name="newsletter_submit" class="cta-card-btn">
                Quero receber novidades
                <i class="fa-solid fa-arrow-right"></i>
              </button>
            </form>

            <?php if ($newsletter_message): ?>
              <div class="newsletter-message newsletter-<?php echo $newsletter_type; ?>">
                <i class="fas fa-<?php echo $newsletter_type === 'success' ? 'check-circle' : 'exclamation-circle'; ?>"></i>
                <span><?php echo htmlspecialchars($newsletter_message); ?></span>
              </div>
            <?php endif; ?>

            <div class="cta-card-benefits">
              <div class="cta-card-benefit">
                <i class="fa-solid fa-envelope"></i>
                <span>Conteúdo exclusivo</span>
              </div>
              <div class="cta-card-benefit">
                <i class="fa-solid fa-gift"></i>
                <span>Materiais gratuitos</span>
              </div>
              <div class="cta-card-benefit">
                <i class="fa-solid fa-shield-halved"></i>
                <span>Sem spam</span>
              </div>
            </div>

            <p class="cta-card-note">
               Seus dados estão seguros conosco
            </p>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</section>

  <footer class="footer-mixlix">
  <img src="assets/images/logo.png" alt="Logo" class="logo-footer">

  <ul class="links-footer">
    <li><a href="#">Home</a></li>
    <li><a href="auth/adulto/login.php">Login</a></li>
    <li><a href="cursos/adulto/index.php">Cursos</a></li>
    <li><a href="#">Contact</a></li>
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

<!-- Libras Chat Widget -->
<div id="libras-chat-widget">
  <!-- Botão flutuante -->
  <button id="libras-chat-btn" class="libras-chat-button" title="Tradutor de Libras">
    <i class="fas fa-sign-language"></i>
  </button>
  
  <!-- Modal do chat -->
  <div id="libras-chat-modal" class="libras-modal">
    <div class="libras-modal-content">
      <div class="libras-modal-header">
        <h3><i class="fas fa-sign-language"></i> Tradutor para Libras</h3>
        <button id="libras-close-btn" class="libras-close-btn">
          <i class="fas fa-times"></i>
        </button>
      </div>
      
      <div class="libras-modal-body">
        <!-- Área de gravação -->
        <div class="libras-recording-area">
          <button id="libras-record-btn" class="libras-record-btn">
            <i class="fas fa-microphone" id="libras-mic-icon"></i>
            <span id="libras-record-text">Clique para gravar</span>
          </button>
          <div id="libras-recording-status" class="libras-recording-status"></div>
        </div>
        
        <!-- Área de texto -->
        <div class="libras-text-area">
          <label for="libras-input-text">Texto para traduzir:</label>
          <textarea 
            id="libras-input-text" 
            placeholder="Fale ou digite o texto que deseja traduzir para Libras..."
            maxlength="500"
          ></textarea>
          <div class="libras-char-count">
            <span id="libras-char-counter">0</span>/500
          </div>
        </div>
        
        <!-- Botão de tradução -->
        <button id="libras-translate-btn" class="libras-translate-btn" disabled>
          <i class="fas fa-language"></i>
          Preparar para VLibras
        </button>
        
        <!-- Área de resultado -->
        <div id="libras-result-area" class="libras-result-area" style="display: none;">
          <h4><i class="fas fa-hands"></i> Texto Preparado para Libras</h4>
          <div id="libras-translation-content" class="libras-translation-content"></div>
          <div class="libras-result-actions">
            <button id="libras-clear-btn" class="libras-clear-btn">
              <i class="fas fa-trash"></i>
              Limpar
            </button>
            <button id="libras-activate-btn" class="libras-activate-btn">
              <i class="fas fa-play"></i>
              Traduzir com VLibras
            </button>
          </div>
        </div>
        
        <!-- Loading -->
        <div id="libras-loading" class="libras-loading" style="display: none;">
          <div class="libras-spinner"></div>
          <span>Preparando texto...</span>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- VLibras -->
<div vw class="enabled">
  <div vw-access-button class="active"></div>
  <div vw-plugin-wrapper>
    <div class="vw-plugin-top-wrapper"></div>
  </div>
</div>

<script src="https://vlibras.gov.br/app/vlibras-plugin.js"></script>
<script>
  new window.VLibras.Widget('https://vlibras.gov.br/app');
</script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('Script do modal carregado');
    
    setTimeout(function() {
        const saibaMaisBtn = document.querySelector('.game-btn-secondary');
        
        if (saibaMaisBtn) {
            console.log('Botão Saiba Mais encontrado');
            
            
            saibaMaisBtn.removeAttribute('onclick');
            
            
            saibaMaisBtn.addEventListener('click', function(e) {
                e.preventDefault();
                console.log('Botão Saiba Mais clicado');
                openGameModal();
            });
        } else {
            console.error('Botão Saiba Mais não encontrado');
        }
        
       
        const modal = document.getElementById('gameInfoModal');
        if (modal) {
            console.log('Modal encontrado');
        } else {
            console.error('Modal não encontrado');
        }
    }, 500);
});


function openGameModal() {
    console.log('Tentando abrir modal');
    const modal = document.getElementById('gameInfoModal');
    
    if (modal) {
        modal.classList.add('active');
        document.body.style.overflow = 'hidden';
        console.log('Modal aberto com sucesso');
    } else {
        console.error('Modal não encontrado ao tentar abrir');
    }
}

function closeGameModal() {
    const modal = document.getElementById('gameInfoModal');
    if (modal) {
        modal.classList.remove('active');
        document.body.style.overflow = 'auto';
    }
}

function startGame() {
    closeGameModal();
    console.log('Iniciando jogo...');
}

function watchDemo() {
    closeGameModal();
    console.log('Abrindo demo...');
}


document.addEventListener('click', function(event) {
    const modal = document.getElementById('gameInfoModal');
    
    if (event.target === modal) {
        closeGameModal();
    }
});


document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeGameModal();
    }
});


window.addEventListener('load', function() {
    console.log('Página totalmente carregada');
    
    
    const botoes = document.querySelectorAll('.game-btn-secondary');
    console.log('Encontrados ' + botoes.length + ' botões com classe game-btn-secondary');
    
    
    const modal = document.getElementById('gameInfoModal');
    console.log('Modal existe:', modal !== null);
    
    if (modal) {
        console.log('Classes do modal:', modal.className);
    }
});
</script>


<script>
  
function showFeedback(type) {
  const watchScreen = document.getElementById('watchScreen');
  const feedback = document.querySelector('.watch-feedback');
  
  
  watchScreen.classList.remove('success', 'error');
  feedback.classList.remove('show', 'success', 'error');
  
  
  setTimeout(() => {
    watchScreen.classList.add(type);
    feedback.classList.add('show', type);
    
    if (type === 'success') {
      feedback.innerHTML = '<i class="fas fa-check-circle"></i><span>Correto!</span>';
    } else {
      feedback.innerHTML = '<i class="fas fa-times-circle"></i><span>Tente novamente!</span>';
    }
  }, 100);
  
  
  setTimeout(() => {
    watchScreen.classList.remove('success', 'error');
    feedback.classList.remove('show', 'success', 'error');
  }, 2000);
}


function downloadApp() {
  closeGameModal();
  
  alert('Redirecionando para download do APK...');
  console.log('Download do APK iniciado');
}


function watchDemo() {
  closeGameModal();
  
  alert('Abrindo tutorial do smartwatch...');
  console.log('Tutorial do smartwatch aberto');
}

setInterval(() => {
  const types = ['success', 'error'];
  const randomType = types[Math.floor(Math.random() * types.length)];
  
  
  const modal = document.getElementById('gameInfoModal');
  if (modal && modal.classList.contains('active')) {
    
  }
}, 5000);
</script>

<script src="https://kit.fontawesome.com/a2d9a6d67a.js" crossorigin="anonymous"></script>
<script src="assets/js/script.js"></script>
<script src="assets/js/kids-toggle.js"></script>
<script src="assets/js/page-transition.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@mediapipe/camera_utils/camera_utils.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@mediapipe/control_utils/control_utils.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@mediapipe/drawing_utils/drawing_utils.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@mediapipe/hands/hands.js"></script>
</body>
</html>
</body>
</html>