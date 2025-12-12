<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Librali Kids</title>

  
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@400;600;700&display=swap" rel="stylesheet">

  
  <link rel="stylesheet" href="assets/css/page-transition.css">

  <link rel="stylesheet" href="assets/css/style_kids.css">
  <link rel="stylesheet" href="assets/css/video-expressao.css">
</head>
<body>
   <header>
    <img src="assets/images/logo_kids.png" alt="Logo Librali Kids">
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
      <button class="btn-entrar" onclick="window.location.href='auth/kids/login.php'">
    <i class="fas fa-sign-in-alt"></i>
    Entrar
</button>
      <button class="btn-kids-toggle active-kids">
        <i class="fa-solid fa-user"></i>
        <span>Versão Adulto</span>
      </button>
    </div>
  </header>

  <section class="hero" id="hero">
    <h1>Expressão
do Dia</h1>
    <button onclick="abrirModal()">Clique aqui</button>
  </section>

  <section class="secao-libras">
    <p class="subtitulo-libras">Você sabia que...</p>

    <h2 class="titulo-libras">
      A <span class="destaque-libras">Libras</span> (Língua Brasileira de Sinais) é a língua gestual oficial utilizada no Brasil para comunicação com e entre pessoas com deficiência auditiva.
    </h2>

    <div class="container-cards-libras">
      <div class="card-libras" style="background-image: url('assets/images/introKids/fundo1.png');">
        <p class="texto-card">A Libras é uma língua exclusiva do Brasil</p>
      </div>

      <div class="card-libras" style="background-image: url('assets/images/introKids/fundo2.png');">
        <p class="texto-card">Aproximadamente<br>127.000 pessoas<br>usam LIBRAS no Brasil</p>
      </div>

      <div class="card-libras" style="background-image: url('assets/images/introKids/fundo3.png');"></div>

      <div class="card-libras" style="background-image: url('assets/images/introKids/fundo4.png');">
        <p class="texto-card">A Libras está<br>presente nas escolas<br>e universidades</p>
      </div>
    </div>
  </section>






  <section class="librali-game-section">
    <div class="librali-game-header">
        <h2 class="librali-game-main-title">
            Aprenda brincando com o <span>LIBRALI GAME</span>
        </h2>
        <p class="librali-game-description">
            Prepare-se para uma aventura épica de aprendizado de Libras! Vamos embarcar em missões interativas cheias de desafios. Você vai ganhar conquistas especiais para desbloquear novos níveis e pode jogar com seus amigos no modo cooperativo! Dominar a Língua Brasileira de Sinais nunca foi tão divertido e cheio de ação!
        </p>
    </div>

    <div class="librali-game-action-buttons">
        <a href="game/web/index.html" class="librali-game-play-button">
            <span class="librali-game-play-icon"><i class="fas fa-play"></i></span>
            <span>Jogar Agora</span>
        </a>
        <a href="#" class="librali-game-info-button">
            <span class="librali-game-info-icon"><i class="fas fa-info-circle"></i></span>
            <span>Saiba Mais</span>
        </a>
    </div>

    <div class="librali-game-available-text">
        <span>Disponível para:</span>
        <div class="librali-game-platform-icons">
            <div class="librali-game-platform-icon">
                <i class="fas fa-mobile-alt"></i>
            </div>
            <div class="librali-game-platform-icon">
                <i class="fas fa-desktop"></i>
            </div>
        </div>
    </div>

    <div class="librali-game-container">

        <div class="librali-game-character-card">
            <div class="librali-game-character-card-header">
                <img src="assets/images/personagens/rosa.png" class="librali-game-character-img" alt="Personagem Rosa">
                <h3 class="librali-game-character-title">Conexão com <br><span class="span-rosa">Smart watch</span></h3>
            </div>
            <p class="librali-game-character-feature">Aprender Libras fica super fácil. Você pode usar o app no celular, tablet ou até no seu relógio inteligente.</p>
        </div>

        <div class="librali-game-character-card">
            <div class="librali-game-character-card-header">
                <img src="assets/images/personagens/azulclaro.png" class="librali-game-character-img" alt="Personagem Azul">
                <h3 class="librali-game-character-title">Facilidade e <br><span class="span-azulclaro">Praticidade</span></h3>
            </div>
            <p class="librali-game-character-feature">Você é o chefe do seu aprendizado! Seja no celular ou no tablet, você escolhe o melhor lugar para aprender.</p>
        </div>

        <div class="librali-game-friend-card">
            <div class="librali-game-friend-card-header">
                <img src="assets/images/personagens/laranja.png" class="librali-game-friend-img" alt="Personagem Laranja">
                <h3 class="librali-game-friend-title">Jogue com <br><span>A turma</span></h3>
            </div>
            <p class="librali-game-friend-feature">Prepare-se para ganhar pontos, completar missões e ter total liberdade para aprender uma nova língua de um jeito super legal!</p>
        </div>

    </div>
</section>






  <section class="secao-quem-somos">
    <p class="subtitulo-quem-somos">O que é a Librali?</p>

    <h2 class="titulo-quem-somos">
      Mas Afinal, Quem Somos 
      <span class="destaque-quem-somos">Nós?</span>
    </h2>

    <p class="texto-quem-somos">
      Librali é a plataforma gratuita que democratiza o aprendizado de LIBRAS através de uma experiência gamificada e acessível para todas as idades. 
      Com interfaces personalizadas, jogos interativos e integração com smartwatch, 
      você aprende no seu ritmo, quando e onde quiser – seja pelo app ou web. 
      A cada dia, uma nova expressão em LIBRAS te espera, e suas conquistas transformam o aprendizado em uma jornada motivadora e divertida. 
      Mais que ensinar sinais, a Librali conecta pessoas, quebra barreiras e constrói um mundo onde a comunicação não tem limites.
    </p>
  </section>

  <section class="secao-aprenda">
    <div class="container-aprenda">

      <div class="card-aprenda">
        <div class="personagem">
          <img src="assets/images/personagens/verde.png" alt="Personagem verde">
        </div>
        <h3>Aprenda com <span class="texto-roxo">jogos</span></h3>
        <ul>
          <li>Transforme cada lição em diversão</li>
          <li>Jogos interativos que ensinam LIBRAS naturalmente</li>
          <li>Esqueça a decoreba, aprenda jogando</li>
        </ul>
      </div>

      <div class="card-aprenda">
        <div class="personagem">
          <img src="assets/images/personagens/amarelo.png" alt="Personagem amarelo">
        </div>
        <h3>Aprenda <span class="texto-laranja">onde</span> e <span class="texto-verde">quando</span> quiser</h3>
        <ul>
          <li>No celular ou tablet, você escolhe</li>
          <li>Estude no seu ritmo, no seu tempo</li>
          <li>Liberdade total para aprender</li>
        </ul>
      </div>

      <div class="card-aprenda">
        <div class="personagem">
          <img src="assets/images/personagens/azul.png" alt="Personagem azul">
        </div>
        <h3>Jogue com <span class="texto-laranja">amigos</span></h3>
        <ul>
          <li>Convide amigos para a aventura</li>
          <li>Compare progressos e celebrem vitórias juntos</li>
          <li>Porque aprender é melhor em boa companhia</li>
        </ul>
      </div>

    </div>
  </section>

      <!-- Cards Section -->
    <section class="section">
        <h2 class="section-title">Seu Primeiro passo</h2>
        <p class="section-subtitle">na <span>Libras</span></p>
        
        <div class="cards-grid">
            <div class="card">
                <img src="assets/images/video1.png" alt="Card">
                <div class="card-content">
                    <h3>Cumprimentos</h3>
                    <p>Quer aprender mais sinais e se comunicar de verdade em Libras? </p>
                    <a href="cursos/kids/index.php" class="card-link">Ver mais</a>
                </div>
            </div>
            
            <div class="card">
                <img src="assets/images/video2.png" alt="Card">
                <div class="card-content">
                    <h3>Perguntas Cotidianas</h3>
                    <p>Confira nossos cursos — eles te ensinam muito mais!</p>
                    <a href="cursos/kids/index.php" class="card-link">Ver mais</a>
                </div>
            </div>
            
            <div class="card">
                <img src="assets/images/video3.png" alt="Card">
                <div class="card-content">
                    <h3>Comunicação Clara</h3>
                    <p>Dê o próximo passo: entre para o curso e aprenda Libras com clareza e prática!</p>
                    <a href="cursos/kids/index.php" class="card-link">Ver mais</a>
                </div>
            </div>
            
            <div class="card">
                <img src="assets/images/video4.png" alt="Card">
                <div class="card-content">
                    <h3>Agradecimentos</h3>
                    <p>Aprenda dezenas de sinais úteis no dia a dia — inscreva-se no curso e evolua de verdade!</p>
                    <a href="cursos/kids/index.php" class="card-link">Ver mais</a>
                </div>
            </div>
        </div>
        
    </section>


  




<section class="secao-app-kids">
  <div class="conteudo-app-kids">
    <h2>Baixe nosso app!</h2>
    <p>Divirta-se ainda mais utilizando nosso APP que conta com ainda <br> mais jogos e diversões para você</p>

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
</section>


<section class="depo-kids-pro">
  <h2 class="titulo-depo-pro">
    O que as <span>Crianças</span> dizem?
  </h2>

  <div class="depo-grid-pro">

    <div class="depo-balao-pro">
      <img class="char-depo" src="assets/images/personagens/azul.png">
      <p>"Eu aprendi vários sinais brincando, é muito divertido!"</p>
      <span>— Ana, 7 anos</span>
    </div>

    <div class="depo-balao-pro">
      <img class="char-depo" src="assets/images/personagens/verde.png">
      <p>"Agora posso conversar com minha amiga surda na escola!"</p>
      <span>— Pedro, 9 anos</span>
    </div>

    <div class="depo-balao-pro">
      <img class="char-depo2" src="assets/images/personagens/amarelo.png">
      <p>"Os jogos são muito legais, quero jogar mais!"</p>
      <span>— Maria, 8 anos</span>
    </div>

  </div>
</section>

<!-- Modal Expressão do Dia -->
<div class="modal-overlay" id="modalOverlay">
  <div class="modal-expressao">
    <div class="modal-header">
      <h2 class="modal-titulo">
        <i class="fas fa-star"></i>
        Expressão do Dia
      </h2>
      <button class="btn-fechar" onclick="fecharModal()">
        <i class="fas fa-times"></i>
      </button>
    </div>
    
    <div class="confete-container" id="confeteContainer"></div>

   

    <div class="modal-body">
      <div class="personagem-container">
        <img src="assets/images/personagens/verde.png" alt="Personagem Verde" class="personagem-modal" id="personagemModal">
      </div>

      <div class="balao-fala">
        <div class="expressao-info">
          <h3>
            <i class="fas fa-lightbulb"></i>
            Assista ao vídeo e descubra:
          </h3>
          <div class="expressao-palavra" id="palavraDoDia" style="display: none;">AMOR</div>
          <p class="expressao-significado" id="significadoDoDia">
            Qual palavra está sendo demonstrada em LIBRAS?
          </p>
        </div>
      </div>

      <div class="video-demonstracao">
        <video controls class="video-libras">
          <source src="assets/videos/amor.mp4" type="video/mp4">
          Seu navegador não suporta o elemento de vídeo.
        </video>
      </div>

      <div class="progress-bar">
        <div class="progress-fill" id="progressFill" style="width: 0%;"></div>
      </div>

      <div class="jogo-container">
        <h3 class="jogo-titulo">
          <i class="fas fa-gamepad"></i>
          Vamos testar seu conhecimento!
        </h3>
        <p class="jogo-pergunta" id="jogoPergunta">Qual das opções abaixo corresponde ao sinal demonstrado no vídeo?</p>
        
        <div class="opcoes-jogo" id="opcoesJogo">
          <button class="opcao-btn" data-correto="false">
            <i class="fas fa-angry"></i>
            RAIVA
          </button>
          <button class="opcao-btn" data-correto="false">
            <i class="fas fa-smile"></i>
            FELIZ
          </button>
          <button class="opcao-btn" data-correto="true">
            <i class="fas fa-heart"></i>
            AMOR
          </button>
        </div>
      </div>

      <div class="resultado-jogo" id="resultadoJogo" style="display: none;">
        <h4 id="tituloResultado">
          <i class="fas fa-trophy"></i> Parabéns!
        </h4>
        <p id="textoResultado">
          Você acertou! Continue praticando para aprender mais sinais.
        </p>
        
        <div class="xp-ganho" id="xpGanho" style="display: none;">
          <i class="fas fa-star"></i>
          +50 XP
        </div>

        <div class="stars-container">
          <i class="fas fa-star star" id="star1"></i>
          <i class="fas fa-star star" id="star2"></i>
          <i class="fas fa-star star" id="star3"></i>
        </div>
      </div>

      <div class="botoes-acao">
        <button class="btn-acao" onclick="resetarJogo()">
          <i class="fas fa-redo"></i>
          Tentar Novamente
        </button>
        <button class="btn-acao btn-secundario" onclick="proximaExpressao()">
          <i class="fas fa-arrow-right"></i>
          Próxima Palavra
        </button>
        <button class="btn-acao" onclick="compartilhar()">
          <i class="fas fa-share"></i>
          Compartilhar
        </button>
      </div>
    </div>
  </div>
</div>



<div class="onda-topo">
    <img src="assets/images/personagensFooter.png" alt="" class="personagens">
</div>

<footer class="footer-kids">
   <h2 class="titulo-depo-pro2">
    Converse com a gente 
  </h2>
  <h2 class="titulo-libras2">
      Fale com a gente em <span class="destaque-libras2">oficial@librali.com</span> ou <br>acesse o chat no nosso APP.
    </h2>
    <div class="footer-divider"></div>

    <nav class="footer-menu">
        <a href="#hero">INICIO</a>
        <a href="#">EXPRESSÃO</a>
        <a href="#">CURSOS</a>
        <a href="#">APP</a>
        <a href="#">PRIVACIDADE</a>
    </nav>
</footer>

<script>

function criarConfetes(elemento) {
  const rect = elemento.getBoundingClientRect();
  const cores = ['#f8c630', '#1D2199', '#10b981', '#8b5cf6', '#ef4444', '#06b6d4'];
  
  for (let i = 0; i < 12; i++) {
    setTimeout(() => {
      const confete = document.createElement('div');
      confete.className = 'confete';
      
      // Posição relativa ao elemento
      const x = rect.left + (Math.random() * rect.width);
      const y = rect.top + rect.height;
      
      confete.style.position = 'fixed';
      confete.style.left = x + 'px';
      confete.style.top = y + 'px';
      confete.style.background = cores[Math.floor(Math.random() * cores.length)];
      confete.style.animationDelay = Math.random() * 0.3 + 's';
      confete.style.animationDuration = (0.8 + Math.random() * 0.4) + 's';
      
      document.body.appendChild(confete);
      
      setTimeout(() => {
        if (confete.parentNode) {
          confete.remove();
        }
      }, 1500);
    }, i * 50);
  }
}


document.addEventListener('DOMContentLoaded', function() {
  const navLinks = document.querySelectorAll('.nav-link');
  
  navLinks.forEach(link => {
    link.addEventListener('mouseenter', function() {
      criarConfetes(this);
    });
  });

  
  const btnToggle = document.querySelector('.btn-kids-toggle');
  const currentLocation = window.location.pathname;

  if (currentLocation.includes('kids')) {
    btnToggle.innerHTML = '<i class="fa-solid fa-user"></i><span>Versão Adulto</span>';
    btnToggle.onclick = () => window.location.href = 'index.php';
  } else {
    btnToggle.innerHTML = '<i class="fa-solid fa-child"></i><span>Versão Kids</span>';
    btnToggle.onclick = () => window.location.href = 'kids.php';
  }
});

    const expressoesDoDia = [
      {
        palavra: "AMOR",
        significado: "Expressar sentimentos é fundamental na comunicação!",
        personagem: "assets/images/personagens/verde.png",
        video: "assets/videos/amor.mp4",
        opcoes: [
          { texto: "RAIVA", icone: "fas fa-angry", correto: false },
          { texto: "AMOR", icone: "fas fa-heart", correto: true },
          { texto: "TRISTE", icone: "fas fa-sad-tear", correto: false }
        ]
      },
      {
        palavra: "BRASIL",
        significado: "Nossa pátria tem seu sinal especial em LIBRAS!",
        personagem: "assets/images/personagens/amarelo.png",
        video: "assets/videos/brasil.mp4",
        opcoes: [
          { texto: "ARGENTINA", icone: "fas fa-flag", correto: false },
          { texto: "BRASIL", icone: "fas fa-flag", correto: true },
          { texto: "PERU", icone: "fas fa-flag", correto: false }
        ]
      },
      {
        palavra: "CARRO",
        significado: "Meios de transporte são importantes no dia a dia!",
        personagem: "assets/images/personagens/azul.png",
        video: "assets/videos/carro.mp4",
        opcoes: [
          { texto: "ÔNIBUS", icone: "fas fa-bus", correto: false },
          { texto: "CARRO", icone: "fas fa-car", correto: true },
          { texto: "BICICLETA", icone: "fas fa-bicycle", correto: false }
        ]
      },
      {
        palavra: "CASA",
        significado: "O lugar onde vivemos tem seu sinal especial!",
        personagem: "assets/images/personagens/verde.png",
        video: "assets/videos/casa.mp4",
        opcoes: [
          { texto: "HOSPITAL", icone: "fas fa-hospital", correto: false },
          { texto: "CASA", icone: "fas fa-home", correto: true },
          { texto: "MERCADO", icone: "fas fa-store", correto: false }
        ]
      }
    ];

    let jogoRespondido = false;
    let expressaoAtual = 0;
    let countdownInterval;

    function abrirModal() {
      document.getElementById('modalOverlay').style.display = 'flex';
      carregarExpressaoDoDia();
      iniciarCountdown();
    }

    function fecharModal() {
      document.getElementById('modalOverlay').style.display = 'none';
      if (countdownInterval) {
        clearInterval(countdownInterval);
      }
    }

    function carregarExpressaoDoDia() {
      const expressao = expressoesDoDia[expressaoAtual];
      
      document.getElementById('palavraDoDia').style.display = 'none';
      document.getElementById('palavraDoDia').textContent = expressao.palavra;
      document.getElementById('significadoDoDia').textContent = 'Qual palavra está sendo demonstrada em LIBRAS?';
      document.getElementById('personagemModal').src = expressao.personagem;
      
      const videoContainer = document.querySelector('.video-demonstracao');
      if (expressao.video) {
        videoContainer.innerHTML = `
          <video controls class="video-libras">
            <source src="${expressao.video}" type="video/mp4">
            Seu navegador não suporta o elemento de vídeo.
          </video>
        `;
      } else {
        videoContainer.innerHTML = `
          <div class="video-placeholder">
            <i class="fas fa-play-circle"></i>
            <p>Vídeo demonstrativo do sinal</p>
            <small>(Em breve!)</small>
          </div>
        `;
      }
      
      document.getElementById('jogoPergunta').innerHTML = 
        `Qual das opções abaixo corresponde ao sinal demonstrado no vídeo?`;
      
        
      const opcoes = document.querySelectorAll('.opcao-btn');
      opcoes.forEach((opcao, index) => {
        const optData = expressao.opcoes[index];
        opcao.innerHTML = `<i class="${optData.icone}"></i>${optData.texto}`;
        opcao.dataset.correto = optData.correto;
        opcao.onclick = () => responderJogo(opcao);
      });
    }

    function responderJogo(opcaoSelecionada) {
      if (jogoRespondido) return;
      
      jogoRespondido = true;
      const correto = opcaoSelecionada.dataset.correto === 'true';
      const opcoes = document.querySelectorAll('.opcao-btn');
      const resultado = document.getElementById('resultadoJogo');
      const expressao = expressoesDoDia[expressaoAtual];
      
      
      document.getElementById('palavraDoDia').style.display = 'block';
      document.getElementById('significadoDoDia').textContent = expressao.significado;
      
      
      opcoes.forEach(opcao => {
        opcao.style.pointerEvents = 'none';
        if (opcao.dataset.correto === 'true') {
          opcao.classList.add('correto');
        } else if (opcao === opcaoSelecionada && !correto) {
          opcao.classList.add('errado');
        }
      });

      
      setTimeout(() => {
        resultado.style.display = 'block';
        
        if (correto) {
          resultado.className = 'resultado-jogo sucesso';
          document.getElementById('tituloResultado').innerHTML = 
            '<i class="fas fa-trophy"></i> Parabéns!';
          document.getElementById('textoResultado').textContent = 
            `Você acertou! A palavra é "${expressao.palavra}". Continue praticando para aprender mais sinais.`;
          document.getElementById('xpGanho').style.display = 'flex';
          preencherEstrelas(3);
          criarConfetes();
          atualizarProgresso(100);
        } else {
          resultado.className = 'resultado-jogo erro';
          document.getElementById('tituloResultado').innerHTML = 
            '<i class="fas fa-heart"></i> Quase lá!';
          document.getElementById('textoResultado').textContent = 
            `A resposta correta é "${expressao.palavra}". Não foi dessa vez, mas você está aprendendo! Tente novamente.`;
          document.getElementById('xpGanho').style.display = 'none';
          preencherEstrelas(1);
          atualizarProgresso(30);
        }
      }, 1200);
    }

    function resetarJogo() {
      const opcoes = document.querySelectorAll('.opcao-btn');
      const resultado = document.getElementById('resultadoJogo');
      
      opcoes.forEach(opcao => {
        opcao.style.pointerEvents = 'auto';
        opcao.classList.remove('correto', 'errado');
      });
      
      
      document.getElementById('palavraDoDia').style.display = 'none';
      document.getElementById('significadoDoDia').textContent = 'Qual palavra está sendo demonstrada em LIBRAS?';
      
      resultado.style.display = 'none';
      document.getElementById('xpGanho').style.display = 'none';
      limparEstrelas();
      atualizarProgresso(0);
      jogoRespondido = false;
    }

    function preencherEstrelas(quantidade) {
      for (let i = 1; i <= 3; i++) {
        const estrela = document.getElementById(`star${i}`);
        if (i <= quantidade) {
          setTimeout(() => {
            estrela.classList.add('filled');
          }, i * 300);
        } else {
          estrela.classList.remove('filled');
        }
      }
    }

    function limparEstrelas() {
      for (let i = 1; i <= 3; i++) {
        document.getElementById(`star${i}`).classList.remove('filled');
      }
    }

    function atualizarProgresso(porcentagem) {
      const progressFill = document.getElementById('progressFill');
      setTimeout(() => {
        progressFill.style.width = porcentagem + '%';
      }, 600);
    }

    function criarConfetes(elemento) {
  const container = elemento.querySelector('.confete-container');
  if (!container) return;

  const cores = ['#f8c630', '#1D2199', '#10b981', '#8b5cf6', '#ef4444', '#06b6d4'];
  const rect = elemento.getBoundingClientRect();

  for (let i = 0; i < 12; i++) {
    setTimeout(() => {
      const confete = document.createElement('div');
      confete.className = 'confete-interno';

      
      const x = Math.random() * rect.width;
      const y = -10; 

      
      confete.style.left = x + 'px';
      confete.style.top = y + 'px';

      
      confete.style.backgroundColor = cores[Math.floor(Math.random() * cores.length)];

      
      const tx = (Math.random() - 0.5) * 100; 
      confete.style.setProperty('--tx', `${tx}px`);

      
      confete.style.animationDelay = Math.random() * 0.3 + 's';
      confete.style.animationDuration = (0.8 + Math.random() * 0.4) + 's';

      container.appendChild(confete);

      
      setTimeout(() => {
        if (confete.parentNode) {
          confete.remove();
        }
      }, 1500);
    }, i * 50);
  }
}

    function iniciarCountdown() {
      if (countdownInterval) {
        clearInterval(countdownInterval);
      }

      const agora = new Date();
      const proximaMeiaNoite = new Date();
      proximaMeiaNoite.setDate(agora.getDate() + 1);
      proximaMeiaNoite.setHours(0, 0, 0, 0);
      
      function atualizarTimer() {
        const agoraAtual = new Date();
        const diferenca = proximaMeiaNoite.getTime() - agoraAtual.getTime();
        
        if (diferenca <= 0) {
          proximaMeiaNoite.setDate(proximaMeiaNoite.getDate() + 1);
          return;
        }
        
        const horas = Math.floor(diferenca / (1000 * 60 * 60));
        const minutos = Math.floor((diferenca % (1000 * 60 * 60)) / (1000 * 60));
        const segundos = Math.floor((diferenca % (1000 * 60)) / 1000);
        
        const timeString = `${String(horas).padStart(2, '0')}:${String(minutos).padStart(2, '0')}:${String(segundos).padStart(2, '0')}`;
        document.getElementById('countdown').textContent = timeString;
      }
      
      atualizarTimer();
      
      countdownInterval = setInterval(atualizarTimer, 1000);
    }

    function proximaExpressao() {
      expressaoAtual = (expressaoAtual + 1) % expressoesDoDia.length;
      carregarExpressaoDoDia();
      resetarJogo();
    }

    function compartilhar() {
      if (navigator.share) {
        navigator.share({
          title: 'Librali Kids - Expressão do Dia',
          text: `Acabei de aprender "${expressoesDoDia[expressaoAtual].palavra}" em LIBRAS!`,
          url: window.location.href
        });
      } else {
        const texto = `Acabei de aprender "${expressoesDoDia[expressaoAtual].palavra}" em LIBRAS no Librali Kids! 🤟`;
        if (navigator.clipboard) {
          navigator.clipboard.writeText(texto).then(() => {
            alert('Texto copiado para o clipboard!');
          });
        } else {
          alert(`Compartilhe: ${texto}`);
        }
      }
    }

    document.getElementById('modalOverlay').addEventListener('click', (e) => {
      if (e.target === e.currentTarget) {
        fecharModal();
      }
    });

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') {
        fecharModal();
      }
    });
</script>

</body>
</html>