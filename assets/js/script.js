window.addEventListener('scroll', function() {
  const header = document.querySelector('header');
  if (header && window.scrollY > 50) {
    header.classList.add('scrolled');
  } else if (header) {
    header.classList.remove('scrolled');
  }
});

document.querySelectorAll('a[href^="#"]').forEach(anchor => {
  anchor.addEventListener('click', function (e) {
    const href = this.getAttribute('href');
    if (!href || href === '#') return;
    
    e.preventDefault();
    const target = document.querySelector(href);
    if (target) {
      target.scrollIntoView({
        behavior: 'smooth',
        block: 'start'
      });
    }
  });
});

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

window.addEventListener('DOMContentLoaded', function() {
  const animatedElements = document.querySelectorAll('.feature-card, .level-card, .resource-card, .stat-box');
  animatedElements.forEach(el => {
    el.style.opacity = '0';
    el.style.transform = 'translateY(30px)';
    el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
    observer.observe(el);
  });
});

(function(){
  const secao = document.getElementById('secao-frase');
  if (!secao) return;

  const palavras = Array.from(secao.querySelectorAll('.frase-palavra'));
  const REDUCED = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  const STAGGER_BASE = 90;
  palavras.forEach((el, i) => {
    const mid = (palavras.length - 1) / 2;
    const distanceFromCenter = Math.abs(i - mid);
    const extra = Math.round(distanceFromCenter * 14);
    const delay = i * STAGGER_BASE + extra;
    el.style.setProperty('--delay', `${delay}ms`);
  });

  if (REDUCED){
    secao.classList.add('ativo');
    return;
  }

  const observer = new IntersectionObserver((entries, obs) => {
    entries.forEach(entry => {
      if (entry.isIntersecting){
        secao.classList.add('animar');
        const delays = palavras.map(p => parseInt(getComputedStyle(p).getPropertyValue('--delay')) || 0);
        const maxDelay = Math.max(...delays, 0);
        const totalTime = maxDelay + 700;
        setTimeout(() => secao.classList.add('ativo'), totalTime);
        obs.disconnect();
      }
    });
  }, { threshold: 0.18, rootMargin: '0px 0px -10% 0px' });

  observer.observe(secao);

  secao.addEventListener('focus', () => {
    secao.classList.add('animar');
    secao.classList.add('ativo');
  });

  const rect = secao.getBoundingClientRect();
  if (rect.top < window.innerHeight * 0.9) {
    secao.classList.add('animar');
    const delays = palavras.map(p => parseInt(getComputedStyle(p).getPropertyValue('--delay')) || 0);
    const maxDelay = Math.max(...delays, 0);
    setTimeout(() => secao.classList.add('ativo'), maxDelay + 700);
  }
})();

(function() {
  const serviceItems = document.querySelectorAll('.service-item');
  const serviceContents = document.querySelectorAll('.service-content');
  
  if (!serviceItems.length || !serviceContents.length) return;
  
  const isMobile = window.matchMedia('(max-width: 1024px)').matches;
  const eventType = isMobile ? 'click' : 'mouseenter';
  
  serviceItems.forEach(item => {
    item.addEventListener(eventType, function() {
      serviceItems.forEach(i => i.classList.remove('active'));
      serviceContents.forEach(c => c.classList.remove('active'));
      
      this.classList.add('active');
      
      const service = this.getAttribute('data-service');
      const content = document.querySelector(`[data-content="${service}"]`);
      if (content) {
        content.classList.add('active');
      }
    });
  });
})();

(function() {
  const avaliacoes = document.querySelectorAll('.avaliacao');
  const dots = document.querySelectorAll('.dot');
  if (!avaliacoes.length || !dots.length) return;
  
  let index = 0;

  function trocarAvaliacao(novo) {
    avaliacoes[index].classList.remove('ativa');
    dots[index].classList.remove('ativo');
    index = (novo + avaliacoes.length) % avaliacoes.length;
    avaliacoes[index].classList.add('ativa');
    dots[index].classList.add('ativo');
  }

  dots.forEach((dot, i) => {
    dot.addEventListener('click', () => trocarAvaliacao(i));
  });

  setInterval(() => trocarAvaliacao(index + 1), 4000);
})();


document.addEventListener('DOMContentLoaded', function() {
  console.log('Libras Chat Widget iniciando...'); 
  
  // Elementos
  const chatBtn = document.getElementById('libras-chat-btn');
  const modal = document.getElementById('libras-chat-modal');
  const closeBtn = document.getElementById('libras-close-btn');
  const recordBtn = document.getElementById('libras-record-btn');
  const inputText = document.getElementById('libras-input-text');
  const charCounter = document.getElementById('libras-char-counter');
  const translateBtn = document.getElementById('libras-translate-btn');
  const resultArea = document.getElementById('libras-result-area');
  const translationContent = document.getElementById('libras-translation-content');
  const clearBtn = document.getElementById('libras-clear-btn');
  const activateBtn = document.getElementById('libras-activate-btn');
  const loading = document.getElementById('libras-loading');
  const recordText = document.getElementById('libras-record-text');
  const recordingStatus = document.getElementById('libras-recording-status');

  
  if (!chatBtn || !modal) {
    console.error('Elementos do chat não encontrados!');
    return;
  }

  console.log('Elementos encontrados, configurando eventos...'); 

  let isRecording = false;
  let recognition = null;
  let recordingTimeout = null;

  function openModal() {
    console.log('Abrindo modal...'); 
    modal.style.visibility = 'visible';
    modal.classList.add('active');
    document.body.style.overflow = 'hidden';
    if (inputText) {
      setTimeout(() => inputText.focus(), 100);
    }
  }

  function closeModal() {
    console.log('Fechando modal...');
    modal.classList.remove('active');
    setTimeout(() => {
      modal.style.visibility = 'hidden';
    }, 300);
    document.body.style.overflow = '';
    
    if (isRecording && recognition) {
      recognition.stop();
    }
    
    if (recordingStatus) recordingStatus.textContent = '';
  }

  chatBtn.addEventListener('click', function(e) {
    e.preventDefault();
    e.stopPropagation();
    console.log('Botão clicado!'); 
    openModal();
  });

  if (closeBtn) {
    closeBtn.addEventListener('click', function(e) {
      e.preventDefault();
      e.stopPropagation();
      closeModal();
    });
  }

  modal.addEventListener('click', function(e) {
    if (e.target === modal) {
      closeModal();
    }
  });

  document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape' && modal && modal.classList.contains('active')) {
      closeModal();
    }
  });

  function initSpeechRecognition() {
    try {
      if ('webkitSpeechRecognition' in window) {
        recognition = new webkitSpeechRecognition();
      } else if ('SpeechRecognition' in window) {
        recognition = new SpeechRecognition();
      } else {
        console.warn('Speech Recognition não suportado neste navegador');
        return false;
      }

      recognition.continuous = false;
      recognition.interimResults = true;
      recognition.lang = 'pt-BR';

      recognition.onstart = function() {
        console.log('Reconhecimento iniciado');
        isRecording = true;
        recordBtn.classList.add('recording');
        recordText.textContent = 'Gravando...';
        recordingStatus.textContent = 'Fale agora - Escutando...';
        
        recordingTimeout = setTimeout(() => {
          if (isRecording && recognition) {
            console.log('Parando gravação por timeout');
            recognition.stop();
          }
        }, 10000);
      };

      recognition.onresult = function(event) {
        let finalTranscript = '';
        let interimTranscript = '';

        for (let i = event.resultIndex; i < event.results.length; i++) {
          const transcript = event.results[i][0].transcript;
          if (event.results[i].isFinal) {
            finalTranscript += transcript;
          } else {
            interimTranscript += transcript;
          }
        }

        if (finalTranscript) {
          const currentText = inputText.value;
          const newText = currentText + (currentText ? ' ' : '') + finalTranscript;
          inputText.value = newText.slice(0, 500);
          updateCharCounter();
          updateTranslateButton();
          recordingStatus.textContent = `Texto capturado: "${finalTranscript}"`;
        } else if (interimTranscript) {
          recordingStatus.textContent = `Ouvindo: "${interimTranscript}"`;
        }
      };

      recognition.onerror = function(event) {
        console.error('Erro no reconhecimento de fala:', event.error);
        stopRecording();
        
        let errorMessage = 'Erro no reconhecimento de fala.';
        
        switch (event.error) {
          case 'not-allowed':
            errorMessage = 'Permissão de microfone negada. Permita o acesso ao microfone e tente novamente.';
            break;
          case 'no-speech':
            errorMessage = 'Nenhuma fala detectada. Tente falar mais alto ou mais próximo do microfone.';
            break;
          case 'audio-capture':
            errorMessage = 'Erro na captura de áudio. Verifique seu microfone.';
            break;
          case 'network':
            errorMessage = 'Erro de rede. Verifique sua conexão com a internet.';
            break;
          case 'aborted':
            recordingStatus.textContent = 'Gravação cancelada.';
            return;
          default:
            errorMessage = `Erro no reconhecimento de fala: ${event.error}. Tente novamente.`;
        }
        
        recordingStatus.innerHTML = `<span style="color: #ef4444;">${errorMessage}</span>`;
        
        setTimeout(() => {
          recognition = null;
        }, 1000);
      };

      recognition.onend = function() {
        console.log('Reconhecimento finalizado');
        stopRecording();
        
        if (!inputText.value.trim()) {
          recordingStatus.textContent = 'Nenhum texto foi capturado. Tente novamente.';
        }
        
        setTimeout(() => {
          if (recordingStatus.textContent.includes('capturado') || 
              recordingStatus.textContent.includes('Nenhum texto')) {
            recordingStatus.textContent = '';
          }
        }, 3000);
      };

      return true;
    } catch (error) {
      console.error('Erro ao inicializar reconhecimento de fala:', error);
      return false;
    }
  }

  function stopRecording() {
    console.log('Parando gravação...');
    isRecording = false;
    
    if (recordBtn) {
      recordBtn.classList.remove('recording');
    }
    
    if (recordText) {
      recordText.textContent = 'Clique para gravar';
    }
    
    if (recordingTimeout) {
      clearTimeout(recordingTimeout);
      recordingTimeout = null;
    }
    
    if (recognition) {
      try {
        if (recognition.readyState !== 'inactive') {
          recognition.abort();
        }
      } catch (error) {
        console.log('Recognition já estava parado');
      }
    }
  }

  function updateCharCounter() {
    if (!charCounter || !inputText) return;
    
    const count = inputText.value.length;
    charCounter.textContent = count;
    
    if (count > 450) {
      charCounter.style.color = '#ef4444';
    } else if (count > 400) {
      charCounter.style.color = '#f59e0b';
    } else {
      charCounter.style.color = '#6b7280';
    }
  }

  function updateTranslateButton() {
    if (!translateBtn || !inputText) return;
    
    const hasText = inputText.value.trim().length > 0;
    translateBtn.disabled = !hasText;
  }

  function prepareText() {
    const text = inputText.value.trim();
    if (!text) return;

    loading.style.display = 'flex';
    translateBtn.style.display = 'none';

    setTimeout(() => {
      loading.style.display = 'none';
      translateBtn.style.display = 'flex';

      translationContent.textContent = text;
      resultArea.style.display = 'block';
      
      resultArea.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }, 1500);
  }

  function clearAll() {
    if (inputText) inputText.value = '';
    if (translationContent) translationContent.textContent = '';
    if (resultArea) resultArea.style.display = 'none';
    if (recordingStatus) recordingStatus.textContent = '';
    updateCharCounter();
    updateTranslateButton();
    if (inputText) inputText.focus();
  }

  function activateVLibras() {
    const text = translationContent.textContent;
    if (!text) return;

    console.log('Iniciando ativação do VLibras...');

    activateBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Procurando VLibras...';
    activateBtn.style.background = '#6b7280';

    const vlibrasSelectors = [
      '[vw] [vw-access-button]',
      '[vw-access-button]',
      'div[vw] [vw-access-button]',
      '.vw-plugin-wrapper [vw-access-button]',
      '[data-vw] [vw-access-button]',
      'div[vw-access-button]',
      '.vlibras-button',
      '#vlibras-access-button',
      '[aria-label*="VLibras"]',
      '[title*="VLibras"]'
    ];

    const textAreaSelectors = [
      '[vw] textarea',
      'textarea[placeholder*="digite"]',
      'textarea[placeholder*="texto"]',
      '.vw-plugin-wrapper textarea',
      '#vlibras-widget textarea',
      '[vw] input[type="text"]'
    ];

    function findElement(selectors, description) {
      for (let i = 0; i < selectors.length; i++) {
        const element = document.querySelector(selectors[i]);
        if (element) {
          console.log(`${description} encontrado com seletor [${i}]: ${selectors[i]}`);
          return element;
        }
      }
      console.log(`${description} NÃO encontrado em nenhum seletor`);
      return null;
    }

    function tryActivateVLibras(attempt = 1) {
      console.log(`Tentativa ${attempt} de ativar VLibras...`);

      const hasVLibrasGlobal = !!(window.VLibras || window.vlibras);
      
      const vlibrasButton = findElement(vlibrasSelectors, 'Botão VLibras');
      
      if (vlibrasButton) {
        try {
          console.log('Clicando no botão VLibras...');
          
          vlibrasButton.click();
          
          setTimeout(() => {
            console.log('Procurando área de texto do VLibras...');
            const textArea = findElement(textAreaSelectors, 'Área de texto VLibras');
            
            if (textArea) {
              console.log('Inserindo texto no VLibras:', text);
              textArea.value = text;
              textArea.focus();
              
              textArea.dispatchEvent(new Event('input', { bubbles: true }));
              textArea.dispatchEvent(new Event('change', { bubbles: true }));
              textArea.dispatchEvent(new Event('keyup', { bubbles: true }));
            }

            showTextVisually(text);
            
          }, 1500); 

          activateBtn.innerHTML = '<i class="fas fa-check"></i> VLibras ativado!';
          activateBtn.style.background = '#10b981';
          
          copyToClipboard(text);
          
          setTimeout(() => {
            activateBtn.innerHTML = '<i class="fas fa-sign-language"></i> Traduzir com VLibras';
            activateBtn.style.background = 'var(--navy)';
          }, 3000);

          return true;

        } catch (error) {
          console.error('Erro ao clicar no VLibras:', error);
        }
      }

      if (attempt < 3) {
        setTimeout(() => {
          tryActivateVLibras(attempt + 1);
        }, 2000);
      } else {
        console.log('VLibras não foi encontrado após 3 tentativas');
        showManualInstructions(text);
      }
    }

    // Função para mostrar texto visualmente
    function showTextVisually(text) {
      const tempElement = document.createElement('div');
      tempElement.textContent = text;
      tempElement.style.cssText = `
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        background: white;
        color: #1e2875;
        padding: 20px 25px;
        border: 3px solid #1e2875;
        border-radius: 15px;
        z-index: 10003;
        max-width: 500px;
        text-align: center;
        font-size: 18px;
        font-weight: 500;
        box-shadow: 0 15px 35px rgba(0,0,0,0.3);
        line-height: 1.4;
      `;
      
      document.body.appendChild(tempElement);
      
      console.log('Texto exibido visualmente por 6 segundos');
      
      setTimeout(() => {
        if (document.body.contains(tempElement)) {
          document.body.removeChild(tempElement);
        }
      }, 6000);
    }
    function copyToClipboard(text) {
      if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(text).then(() => {
          console.log('Texto copiado para clipboard com sucesso');
        }).catch(err => {
          console.error('Erro ao copiar para clipboard:', err);
        });
      }
    }

    function showManualInstructions(text) {
      activateBtn.innerHTML = '<i class="fas fa-exclamation-triangle"></i> VLibras não encontrado';
      activateBtn.style.background = '#ef4444';

      copyToClipboard(text);
      showTextVisually(text);
      
      alert(`VLibras não foi encontrado automaticamente.\n\nTexto preparado: "${text}"\n\nPor favor:\n1. Procure o botão azul do VLibras na tela\n2. Clique para abrir\n3. Cole o texto (já copiado)\n\nOu use a caixa de texto que apareceu na tela.`);

      setTimeout(() => {
        activateBtn.innerHTML = '<i class="fas fa-sign-language"></i> Traduzir com VLibras';
        activateBtn.style.background = 'var(--navy)';
      }, 5000);
    }
    tryActivateVLibras();
  }

  function waitForVLibras(callback, maxAttempts = 10) {
    let attempts = 0;
    
    function check() {
      if (window.VLibras && window.VLibras.Widget) {
        callback();
      } else if (attempts < maxAttempts) {
        attempts++;
        setTimeout(check, 500);
      } else {
        console.warn('VLibras não carregou completamente');
      }
    }
    
    check();
  }

  if (recordBtn) {
    recordBtn.addEventListener('click', function() {
      if (isRecording) {
        if (recognition) {
          recognition.abort(); 
        }
        stopRecording();
        return;
      }

      recordingStatus.textContent = '';
      
      if (!recognition || recognition.readyState === 'closed') {
        if (!initSpeechRecognition()) {
          recordingStatus.innerHTML = '<span style="color: #ef4444;">Reconhecimento de fala não é suportado neste navegador.</span>';
          return;
        }
      }

      navigator.mediaDevices.getUserMedia({ audio: true })
        .then(() => {
          try {
            if (recognition.readyState !== 'inactive') {
              recognition.abort();
              setTimeout(() => {
                initSpeechRecognition();
                recognition.start();
              }, 100);
            } else {
              recognition.start();
            }
          } catch (error) {
            console.error('Erro ao iniciar reconhecimento:', error);
            recordingStatus.innerHTML = '<span style="color: #ef4444;">Erro ao iniciar gravação. Tente novamente.</span>';
            recognition = null;
            setTimeout(() => {
              initSpeechRecognition();
            }, 500);
          }
        })
        .catch((error) => {
          console.error('Erro ao acessar microfone:', error);
          let errorMsg = 'Erro ao acessar o microfone. ';
          if (error.name === 'NotAllowedError') {
            errorMsg += 'Permissão negada. Permita o acesso ao microfone e tente novamente.';
          } else if (error.name === 'NotFoundError') {
            errorMsg += 'Microfone não encontrado.';
          } else {
            errorMsg += 'Verifique as permissões e tente novamente.';
          }
          recordingStatus.innerHTML = `<span style="color: #ef4444;">${errorMsg}</span>`;
        });
    });
  }

  if (inputText) {
    inputText.addEventListener('input', function() {
      updateCharCounter();
      updateTranslateButton();
    });

    inputText.addEventListener('keydown', function(e) {
      if (e.key === 'Enter' && e.ctrlKey && !translateBtn.disabled) {
        prepareText();
      }
    });
  }

  if (translateBtn) {
    translateBtn.addEventListener('click', prepareText);
  }

  if (clearBtn) {
    clearBtn.addEventListener('click', clearAll);
  }

  if (activateBtn) {
    activateBtn.addEventListener('click', activateVLibras);
  }

  updateCharCounter();
  updateTranslateButton();
  
  waitForVLibras(() => {
    console.log('VLibras detectado e pronto para uso');
  });
  
  console.log('Libras Chat Widget inicializado com sucesso!'); 
});




















// ========================================
// AR LIBRAS AVANÇADO - RECONHECIMENTO DE PALAVRAS
// ========================================

(function() {
  'use strict';

  // Variáveis globais
  let hands;
  let camera;
  let mediaStream;
  let isARActive = false;
  
  // Sistema de palavras e controle de repetição
  let currentWord = '';
  let wordBuffer = [];
  let lastDetectedSign = null;
  let lastDetectionTime = 0;
  let signStartTime = 0;
  let consecutiveDetections = 0;
  let isDetectingSign = false;
  
  const SIGN_HOLD_TIME = 1500; // Tempo para confirmar um sinal (1.5s)
  const SIGN_COOLDOWN = 500; // Cooldown entre sinais diferentes
  const MIN_CONSECUTIVE_DETECTIONS = 8; // Mínimo de detecções consecutivas
  const MAX_WORD_LENGTH = 15; // Máximo de letras por palavra
  
  // Dicionário de palavras LIBRAS comuns
  // Substitua o LIBRAS_DICTIONARY existente por esta versão expandida:

const LIBRAS_DICTIONARY = {
  // Cumprimentos e cortesia
  'OLA': 'Olá',
  'OI': 'Oi',
  'BOM': 'Bom',
  'BOA': 'Boa',
  'DIA': 'Dia',
  'NOITE': 'Noite',
  'TARDE': 'Tarde',
  'BOMDIA': 'Bom Dia',
  'BOANOITE': 'Boa Noite',
  'BOATARDE': 'Boa Tarde',
  'OBRIGADO': 'Obrigado',
  'OBRIGADA': 'Obrigada',
  'DESCULPA': 'Desculpa',
  'POR': 'Por',
  'FAVOR': 'Favor',
  'PORFAVOR': 'Por Favor',
  'COM': 'Com',
  'LICENCA': 'Licença',
  'COMLICENCA': 'Com Licença',
  'TCHAU': 'Tchau',
  'ATE': 'Até',
  'LOGO': 'Logo',
  'ATELOGO': 'Até Logo',
  'BEM': 'Bem',
  'VINDO': 'Vindo',
  'BEMVINDO': 'Bem-vindo',
  
  // Família
  'PAI': 'Pai',
  'MAE': 'Mãe',
  'FILHO': 'Filho',
  'FILHA': 'Filha',
  'IRMAO': 'Irmão',
  'IRMA': 'Irmã',
  'AVO': 'Avô',
  'AVOA': 'Avó',
  'TIO': 'Tio',
  'TIA': 'Tia',
  'PRIMO': 'Primo',
  'PRIMA': 'Prima',
  'SOBRINHO': 'Sobrinho',
  'SOBRINHA': 'Sobrinha',
  'NETO': 'Neto',
  'NETA': 'Neta',
  'MARIDO': 'Marido',
  'ESPOSA': 'Esposa',
  'NAMORADO': 'Namorado',
  'NAMORADA': 'Namorada',
  'FAMILIA': 'Família',
  'CASA': 'Casa',
  
  // Cores
  'AZUL': 'Azul',
  'VERDE': 'Verde',
  'AMARELO': 'Amarelo',
  'VERMELHO': 'Vermelho',
  'BRANCO': 'Branco',
  'PRETO': 'Preto',
  'ROSA': 'Rosa',
  'ROXO': 'Roxo',
  'LARANJA': 'Laranja',
  'MARROM': 'Marrom',
  'CINZA': 'Cinza',
  'DOURADO': 'Dourado',
  'PRATA': 'Prata',
  'COR': 'Cor',
  'CORES': 'Cores',
  
  // Animais
  'GATO': 'Gato',
  'CACHORRO': 'Cachorro',
  'PASSARO': 'Pássaro',
  'PEIXE': 'Peixe',
  'CAVALO': 'Cavalo',
  'VACA': 'Vaca',
  'PORCO': 'Porco',
  'GALINHA': 'Galinha',
  'COELHO': 'Coelho',
  'BORBOLETA': 'Borboleta',
  'ABELHA': 'Abelha',
  'FORMIGA': 'Formiga',
  'ELEFANTE': 'Elefante',
  'LEAO': 'Leão',
  'MACACO': 'Macaco',
  'ANIMAL': 'Animal',
  'ANIMAIS': 'Animais',
  
  // Comida e bebida
  'AGUA': 'Água',
  'LEITE': 'Leite',
  'PAO': 'Pão',
  'CAFE': 'Café',
  'CHA': 'Chá',
  'SUCO': 'Suco',
  'REFRIGERANTE': 'Refrigerante',
  'ARROZ': 'Arroz',
  'FEIJAO': 'Feijão',
  'CARNE': 'Carne',
  'FRANGO': 'Frango',
  'PEIXE': 'Peixe',
  'OVO': 'Ovo',
  'QUEIJO': 'Queijo',
  'MANTEIGA': 'Manteiga',
  'AÇUCAR': 'Açúcar',
  'SAL': 'Sal',
  'MACARRAO': 'Macarrão',
  'PIZZA': 'Pizza',
  'HAMBURGUER': 'Hambúrguer',
  'SALADA': 'Salada',
  'FRUTAS': 'Frutas',
  'BANANA': 'Banana',
  'MAÇA': 'Maçã',
  'LARANJA': 'Laranja',
  'UVA': 'Uva',
  'MORANGO': 'Morango',
  'COMIDA': 'Comida',
  'BEBIDA': 'Bebida',
  
  // Sentimentos e emoções
  'FELIZ': 'Feliz',
  'TRISTE': 'Triste',
  'ALEGRE': 'Alegre',
  'CONTENTE': 'Contente',
  'BRAVO': 'Bravo',
  'NERVOSO': 'Nervoso',
  'CALMO': 'Calmo',
  'ANSIOSO': 'Ansioso',
  'PREOCUPADO': 'Preocupado',
  'CANSADO': 'Cansado',
  'ANIMADO': 'Animado',
  'SURPRESO': 'Surpreso',
  'CONFUSO': 'Confuso',
  'AMOR': 'Amor',
  'CARINHO': 'Carinho',
  'RAIVA': 'Raiva',
  'MEDO': 'Medo',
  'CORAGEM': 'Coragem',
  'ESPERANÇA': 'Esperança',
  'SAUDADE': 'Saudade',
  
  // Verbos e ações
  'IR': 'Ir',
  'VIR': 'Vir',
  'CHEGAR': 'Chegar',
  'SAIR': 'Sair',
  'ENTRAR': 'Entrar',
  'VOLTAR': 'Voltar',
  'FICAR': 'Ficar',
  'ESTAR': 'Estar',
  'SER': 'Ser',
  'TER': 'Ter',
  'FAZER': 'Fazer',
  'DAR': 'Dar',
  'PEGAR': 'Pegar',
  'COLOCAR': 'Colocar',
  'TIRAR': 'Tirar',
  'VER': 'Ver',
  'OLHAR': 'Olhar',
  'ESCUTAR': 'Escutar',
  'OUVIR': 'Ouvir',
  'FALAR': 'Falar',
  'DIZER': 'Dizer',
  'PERGUNTAR': 'Perguntar',
  'RESPONDER': 'Responder',
  'COMER': 'Comer',
  'BEBER': 'Beber',
  'DORMIR': 'Dormir',
  'ACORDAR': 'Acordar',
  'LEVANTAR': 'Levantar',
  'SENTAR': 'Sentar',
  'ANDAR': 'Andar',
  'CORRER': 'Correr',
  'PULAR': 'Pular',
  'DANÇAR': 'Dançar',
  'CANTAR': 'Cantar',
  'ESTUDAR': 'Estudar',
  'APRENDER': 'Aprender',
  'ENSINAR': 'Ensinar',
  'TRABALHAR': 'Trabalhar',
  'BRINCAR': 'Brincar',
  'JOGAR': 'Jogar',
  'LER': 'Ler',
  'ESCREVER': 'Escrever',
  'DESENHAR': 'Desenhar',
  'PINTAR': 'Pintar',
  'AJUDAR': 'Ajudar',
  'CUIDAR': 'Cuidar',
  'AMAR': 'Amar',
  'GOSTAR': 'Gostar',
  'QUERER': 'Querer',
  'PODER': 'Poder',
  'SABER': 'Saber',
  'CONHECER': 'Conhecer',
  'LEMBRAR': 'Lembrar',
  'ESQUECER': 'Esquecer',
  'PENSAR': 'Pensar',
  'ACREDITAR': 'Acreditar',
  'ESPERAR': 'Esperar',
  'COMEÇAR': 'Começar',
  'TERMINAR': 'Terminar',
  'PARAR': 'Parar',
  'CONTINUAR': 'Continuar',
  
  // Números e tempo
  'UM': 'Um',
  'DOIS': 'Dois',
  'TRES': 'Três',
  'QUATRO': 'Quatro',
  'CINCO': 'Cinco',
  'SEIS': 'Seis',
  'SETE': 'Sete',
  'OITO': 'Oito',
  'NOVE': 'Nove',
  'DEZ': 'Dez',
  'ONZE': 'Onze',
  'DOZE': 'Doze',
  'VINTE': 'Vinte',
  'TRINTA': 'Trinta',
  'CEM': 'Cem',
  'MIL': 'Mil',
  'PRIMEIRO': 'Primeiro',
  'SEGUNDO': 'Segundo',
  'ULTIMO': 'Último',
  'HOJE': 'Hoje',
  'ONTEM': 'Ontem',
  'AMANHA': 'Amanhã',
  'AGORA': 'Agora',
  'DEPOIS': 'Depois',
  'ANTES': 'Antes',
  'SEMPRE': 'Sempre',
  'NUNCA': 'Nunca',
  'AS': 'Às',
  'VEZES': 'Vezes',
  'ASVEZES': 'Às Vezes',
  'CEDO': 'Cedo',
  'TARDE': 'Tarde',
  'HORA': 'Hora',
  'MINUTO': 'Minuto',
  'SEGUNDO': 'Segundo',
  'SEMANA': 'Semana',
  'MES': 'Mês',
  'ANO': 'Ano',
  
  // Lugares e direções
  'AQUI': 'Aqui',
  'ALI': 'Ali',
  'LA': 'Lá',
  'ONDE': 'Onde',
  'CASA': 'Casa',
  'ESCOLA': 'Escola',
  'TRABALHO': 'Trabalho',
  'HOSPITAL': 'Hospital',
  'IGREJA': 'Igreja',
  'MERCADO': 'Mercado',
  'LOJA': 'Loja',
  'PARQUE': 'Parque',
  'PRAIA': 'Praia',
  'CIDADE': 'Cidade',
  'PAÍS': 'País',
  'MUNDO': 'Mundo',
  'RUA': 'Rua',
  'AVENIDA': 'Avenida',
  'BAIRRO': 'Bairro',
  'PERTO': 'Perto',
  'LONGE': 'Longe',
  'DIREITA': 'Direita',
  'ESQUERDA': 'Esquerda',
  'FRENTE': 'Frente',
  'TRAS': 'Atrás',
  'EM': 'Em',
  'CIMA': 'Cima',
  'EMBAIXO': 'Embaixo',
  'DENTRO': 'Dentro',
  'FORA': 'Fora',
  'MEIO': 'Meio',
  'LADO': 'Lado',
  
  // Objetos do dia a dia
  'TELEFONE': 'Telefone',
  'COMPUTADOR': 'Computador',
  'TELEVISAO': 'Televisão',
  'RADIO': 'Rádio',
  'LIVRO': 'Livro',
  'JORNAL': 'Jornal',
  'REVISTA': 'Revista',
  'CANETA': 'Caneta',
  'LAPIS': 'Lápis',
  'PAPEL': 'Papel',
  'CADERNO': 'Caderno',
  'MESA': 'Mesa',
  'CADEIRA': 'Cadeira',
  'CAMA': 'Cama',
  'PORTA': 'Porta',
  'JANELA': 'Janela',
  'CARRO': 'Carro',
  'ONIBUS': 'Ônibus',
  'BICICLETA': 'Bicicleta',
  'AVIAO': 'Avião',
  'TREM': 'Trem',
  'BARCO': 'Barco',
  'CHAVE': 'Chave',
  'DINHEIRO': 'Dinheiro',
  'CARTAO': 'Cartão',
  'BOLSA': 'Bolsa',
  'SAPATO': 'Sapato',
  'ROUPA': 'Roupa',
  'CAMISA': 'Camisa',
  'CALÇA': 'Calça',
  'VESTIDO': 'Vestido',
  'CHAPEU': 'Chapéu',
  'OCULOS': 'Óculos',
  'RELOGIO': 'Relógio',
  
  // Palavras de pergunta e resposta
  'QUE': 'Que',
  'QUEM': 'Quem',
  'QUANDO': 'Quando',
  'ONDE': 'Onde',
  'COMO': 'Como',
  'POR': 'Por',
  'QUE': 'Quê',
  'PORQUE': 'Porque',
  'QUAL': 'Qual',
  'QUANTO': 'Quanto',
  'SIM': 'Sim',
  'NAO': 'Não',
  'TALVEZ': 'Talvez',
  'CLARO': 'Claro',
  'CERTO': 'Certo',
  'ERRADO': 'Errado',
  'VERDADE': 'Verdade',
  'MENTIRA': 'Mentira',
  
  // Adjetivos
  'GRANDE': 'Grande',
  'PEQUENO': 'Pequeno',
  'ALTO': 'Alto',
  'BAIXO': 'Baixo',
  'GORDO': 'Gordo',
  'MAGRO': 'Magro',
  'JOVEM': 'Jovem',
  'VELHO': 'Velho',
  'NOVO': 'Novo',
  'ANTIGO': 'Antigo',
  'BONITO': 'Bonito',
  'FEI': 'Feio',
  'LIMPO': 'Limpo',
  'SUJO': 'Sujo',
  'QUENTE': 'Quente',
  'FRIO': 'Frio',
  'DOCE': 'Doce',
  'SALGADO': 'Salgado',
  'AZEDO': 'Azedo',
  'AMARGO': 'Amargo',
  'GOSTOSO': 'Gostoso',
  'RUIM': 'Ruim',
  'FACIL': 'Fácil',
  'DIFICIL': 'Difícil',
  'RAPIDO': 'Rápido',
  'DEVAGAR': 'Devagar',
  'FORTE': 'Forte',
  'FRACO': 'Fraco',
  'CHEIO': 'Cheio',
  'VAZIO': 'Vazio',
  'ABERTO': 'Aberto',
  'FECHADO': 'Fechado',
  'CLARO': 'Claro',
  'ESCURO': 'Escuro',
  'SILENCIOSO': 'Silencioso',
  'BARULHENTO': 'Barulhento',
  
  // Profissões
  'MEDICO': 'Médico',
  'ENFERMEIRO': 'Enfermeiro',
  'PROFESSOR': 'Professor',
  'DENTISTA': 'Dentista',
  'ADVOGADO': 'Advogado',
  'ENGENHEIRO': 'Engenheiro',
  'POLICIAL': 'Policial',
  'BOMBEIRO': 'Bombeiro',
  'MOTORISTA': 'Motorista',
  'VENDEDOR': 'Vendedor',
  'COZINHEIRO': 'Cozinheiro',
  'GARÇOM': 'Garçom',
  'SECRETARIO': 'Secretário',
  'ESTUDANTE': 'Estudante',
  'ARTISTA': 'Artista',
  'MUSICO': 'Músico',
  'PINTOR': 'Pintor',
  'ESCRITOR': 'Escritor',
  'JORNALISTA': 'Jornalista',
  'FOTOGRAFO': 'Fotógrafo',
  
  // Frases úteis
  'EU': 'Eu',
  'VOCE': 'Você',
  'ELE': 'Ele',
  'ELA': 'Ela',
  'NOS': 'Nós',
  'ELES': 'Eles',
  'ELAS': 'Elas',
  'MEU': 'Meu',
  'SUA': 'Sua',
  'NOSSO': 'Nosso',
  'DELE': 'Dele',
  'DELA': 'Dela',
  'NOME': 'Nome',
  'IDADE': 'Idade',
  'ANOS': 'Anos',
  'TENHO': 'Tenho',
  'PRECISO': 'Preciso',
  'QUERO': 'Quero',
  'GOSTO': 'Gosto',
  'ENTENDI': 'Entendi',
  'COMPREENDO': 'Compreendo',
  'DESCULPE': 'Desculpe',
  'MUITO': 'Muito',
  'POUCO': 'Pouco',
  'MAIS': 'Mais',
  'MENOS': 'Menos',
  'TUDO': 'Tudo',
  'NADA': 'Nada',
  'ALGO': 'Algo',
  'TODOS': 'Todos',
  'NINGUEM': 'Ninguém',
  'SOZINHO': 'Sozinho',
  'JUNTO': 'Junto',
  'IGUAL': 'Igual',
  'DIFERENTE': 'Diferente',
  'MESMO': 'Mesmo',
  'OUTRO': 'Outro',
  'TAMBEM': 'Também',
  'SO': 'Só',
  'JA': 'Já',
  'AINDA': 'Ainda',
  'LOGO': 'Logo',
  'QUASE': 'Quase',
  'APENAS': 'Apenas'
};

// Desafios de palavras expandidos por categoria:
const WORD_CHALLENGES = {
  'Cumprimentos': ['OLA', 'OI', 'BOMDIA', 'BOANOITE', 'OBRIGADO', 'PORFAVOR', 'TCHAU', 'ATELOGO'],
  'Família': ['PAI', 'MAE', 'FILHO', 'FILHA', 'IRMAO', 'IRMA', 'AVO', 'AVOA', 'TIO', 'TIA', 'FAMILIA'],
  'Cores': ['AZUL', 'VERDE', 'AMARELO', 'VERMELHO', 'BRANCO', 'PRETO', 'ROSA', 'ROXO', 'LARANJA'],
  'Animais': ['GATO', 'CACHORRO', 'PASSARO', 'PEIXE', 'CAVALO', 'VACA', 'GALINHA', 'COELHO', 'ELEFANTE'],
  'Comida': ['AGUA', 'LEITE', 'PAO', 'CAFE', 'ARROZ', 'FEIJAO', 'CARNE', 'FRANGO', 'PIZZA', 'FRUTAS'],
  'Sentimentos': ['FELIZ', 'TRISTE', 'AMOR', 'ALEGRE', 'CALMO', 'ANIMADO', 'CARINHO', 'ESPERANÇA'],
  'Números': ['UM', 'DOIS', 'TRES', 'QUATRO', 'CINCO', 'SEIS', 'SETE', 'OITO', 'NOVE', 'DEZ'],
  'Verbos': ['IR', 'VER', 'FAZER', 'COMER', 'BEBER', 'DORMIR', 'ESTUDAR', 'TRABALHAR', 'AMAR', 'GOSTAR'],
  'Tempo': ['HOJE', 'ONTEM', 'AMANHA', 'AGORA', 'SEMPRE', 'NUNCA', 'CEDO', 'TARDE', 'HORA', 'ANO'],
  'Lugares': ['CASA', 'ESCOLA', 'TRABALHO', 'HOSPITAL', 'MERCADO', 'PARQUE', 'CIDADE', 'PRAIA'],
  'Objetos': ['TELEFONE', 'LIVRO', 'CARRO', 'MESA', 'CAMA', 'PORTA', 'CHAVE', 'DINHEIRO', 'ROUPA'],
  'Qualidades': ['GRANDE', 'PEQUENO', 'BONITO', 'NOVO', 'FACIL', 'RAPIDO', 'FORTE', 'LIMPO', 'GOSTOSO'],
  'Profissões': ['MEDICO', 'PROFESSOR', 'DENTISTA', 'POLICIAL', 'MOTORISTA', 'COZINHEIRO', 'ARTISTA'],
  'Conversação': ['EU', 'VOCE', 'NOME', 'IDADE', 'QUERO', 'GOSTO', 'PRECISO', 'ENTENDI', 'MUITO', 'SIM']
};

  let currentCategory = 'Cumprimentos';
  let currentChallenge = 'OLA';
  let challengeMode = 'letter'; // 'letter' ou 'word'

  // Padrões de sinais (mesmo código anterior)
  const LIBRAS_PATTERNS = {
    'A': {
      checkPattern: (landmarks) => {
        const thumb_tip = landmarks[4];
        const index_tip = landmarks[8];
        const middle_tip = landmarks[12];
        const ring_tip = landmarks[16];
        const pinky_tip = landmarks[20];
        
        const fingersClosed = 
          index_tip.y > landmarks[6].y &&
          middle_tip.y > landmarks[10].y &&
          ring_tip.y > landmarks[14].y &&
          pinky_tip.y > landmarks[18].y;
        
        const thumbSide = Math.abs(thumb_tip.x - landmarks[3].x) > 0.02;
        
        return fingersClosed && thumbSide;
      },
      confidence: 0.85
    },
    
    'B': {
      checkPattern: (landmarks) => {
        const thumb_tip = landmarks[4];
        const index_tip = landmarks[8];
        const middle_tip = landmarks[12];
        const ring_tip = landmarks[16];
        const pinky_tip = landmarks[20];
        
        const fingersExtended = 
          index_tip.y < landmarks[6].y &&
          middle_tip.y < landmarks[10].y &&
          ring_tip.y < landmarks[14].y &&
          pinky_tip.y < landmarks[18].y;
        
        const fingersTogether = 
          Math.abs(index_tip.x - middle_tip.x) < 0.03 &&
          Math.abs(middle_tip.x - ring_tip.x) < 0.03 &&
          Math.abs(ring_tip.x - pinky_tip.x) < 0.03;
        
        const thumbFolded = thumb_tip.y > landmarks[3].y;
        
        return fingersExtended && fingersTogether && thumbFolded;
      },
      confidence: 0.8
    },
    
    'C': {
      checkPattern: (landmarks) => {
        const thumb_tip = landmarks[4];
        const index_tip = landmarks[8];
        const middle_tip = landmarks[12];
        const ring_tip = landmarks[16];
        const pinky_tip = landmarks[20];
        
        const fingersCurved = 
          index_tip.y > landmarks[7].y && index_tip.y < landmarks[5].y &&
          middle_tip.y > landmarks[11].y && middle_tip.y < landmarks[9].y &&
          ring_tip.y > landmarks[15].y && ring_tip.y < landmarks[13].y &&
          pinky_tip.y > landmarks[19].y && pinky_tip.y < landmarks[17].y;
        
        const thumbOpposite = Math.abs(thumb_tip.x - pinky_tip.x) > 0.08;
        
        return fingersCurved && thumbOpposite;
      },
      confidence: 0.75
    },
    
    'D': {
      checkPattern: (landmarks) => {
        const thumb_tip = landmarks[4];
        const index_tip = landmarks[8];
        const middle_tip = landmarks[12];
        const ring_tip = landmarks[16];
        const pinky_tip = landmarks[20];
        
        const indexExtended = index_tip.y < landmarks[6].y;
        
        const otherFingersClosed = 
          middle_tip.y > landmarks[10].y &&
          ring_tip.y > landmarks[14].y &&
          pinky_tip.y > landmarks[18].y;
        
        const thumbTouching = 
          Math.abs(thumb_tip.x - middle_tip.x) < 0.03 &&
          Math.abs(thumb_tip.y - middle_tip.y) < 0.03;
        
        return indexExtended && otherFingersClosed && thumbTouching;
      },
      confidence: 0.85
    },
    
    'E': {
      checkPattern: (landmarks) => {
        const index_tip = landmarks[8];
        const middle_tip = landmarks[12];
        const ring_tip = landmarks[16];
        const pinky_tip = landmarks[20];
        const thumb_tip = landmarks[4];
        
        const allFingersClosed = 
          index_tip.y > landmarks[6].y &&
          middle_tip.y > landmarks[10].y &&
          ring_tip.y > landmarks[14].y &&
          pinky_tip.y > landmarks[18].y;
        
        const thumbOver = thumb_tip.y < index_tip.y;
        
        return allFingersClosed && thumbOver;
      },
      confidence: 0.8
    },
    
    'F': {
      checkPattern: (landmarks) => {
        const thumb_tip = landmarks[4];
        const index_tip = landmarks[8];
        const middle_tip = landmarks[12];
        const ring_tip = landmarks[16];
        const pinky_tip = landmarks[20];
        
        const thumbIndexTouch = 
          Math.abs(thumb_tip.x - index_tip.x) < 0.02 &&
          Math.abs(thumb_tip.y - index_tip.y) < 0.02;
        
        const otherFingersExtended = 
          middle_tip.y < landmarks[10].y &&
          ring_tip.y < landmarks[14].y &&
          pinky_tip.y < landmarks[18].y;
        
        return thumbIndexTouch && otherFingersExtended;
      },
      confidence: 0.8
    },
    
    'G': {
      checkPattern: (landmarks) => {
        const thumb_tip = landmarks[4];
        const index_tip = landmarks[8];
        const middle_tip = landmarks[12];
        const ring_tip = landmarks[16];
        const pinky_tip = landmarks[20];
        
        // Indicador estendido apontando para o lado
        const indexExtended = index_tip.y < landmarks[6].y;
        const indexSideways = Math.abs(index_tip.x - landmarks[0].x) > 0.08;
        
        // Polegar estendido para cima
        const thumbUp = thumb_tip.y < landmarks[2].y;
        
        // Outros dedos dobrados
        const othersClosed = 
          middle_tip.y > landmarks[10].y &&
          ring_tip.y > landmarks[14].y &&
          pinky_tip.y > landmarks[18].y;
        
        return indexExtended && indexSideways && thumbUp && othersClosed;
      },
      confidence: 0.75
    },
    
    'H': {
      checkPattern: (landmarks) => {
        const index_tip = landmarks[8];
        const middle_tip = landmarks[12];
        const ring_tip = landmarks[16];
        const pinky_tip = landmarks[20];
        const thumb_tip = landmarks[4];
        
        // Indicador e médio estendidos lado a lado
        const indexMiddleExtended = 
          index_tip.y < landmarks[6].y &&
          middle_tip.y < landmarks[10].y;
        
        const sideBySide = Math.abs(index_tip.x - middle_tip.x) < 0.02;
        
        // Polegar cruzado
        const thumbCrossed = thumb_tip.x > landmarks[9].x;
        
        // Outros dobrados
        const othersClosed = 
          ring_tip.y > landmarks[14].y &&
          pinky_tip.y > landmarks[18].y;
        
        return indexMiddleExtended && sideBySide && thumbCrossed && othersClosed;
      },
      confidence: 0.8
    },
    
    'I': {
      checkPattern: (landmarks) => {
        const thumb_tip = landmarks[4];
        const index_tip = landmarks[8];
        const middle_tip = landmarks[12];
        const ring_tip = landmarks[16];
        const pinky_tip = landmarks[20];
        
        const pinkyExtended = pinky_tip.y < landmarks[18].y;
        
        const otherFingersClosed = 
          index_tip.y > landmarks[6].y &&
          middle_tip.y > landmarks[10].y &&
          ring_tip.y > landmarks[14].y;
        
        const thumbCrossed = thumb_tip.x > landmarks[0].x;
        
        return pinkyExtended && otherFingersClosed && thumbCrossed;
      },
      confidence: 0.85
    },
    
    'J': {
      checkPattern: (landmarks) => {
        const pinky_tip = landmarks[20];
        const index_tip = landmarks[8];
        const middle_tip = landmarks[12];
        const ring_tip = landmarks[16];
        
        // Mindinho estendido fazendo movimento de J (curva)
        const pinkyExtended = pinky_tip.y < landmarks[18].y;
        const pinkyCurved = pinky_tip.x < landmarks[19].x;
        
        // Outros dedos dobrados
        const othersClosed = 
          index_tip.y > landmarks[6].y &&
          middle_tip.y > landmarks[10].y &&
          ring_tip.y > landmarks[14].y;
        
        return pinkyExtended && pinkyCurved && othersClosed;
      },
      confidence: 0.7
    },
    
    'K': {
      checkPattern: (landmarks) => {
        const thumb_tip = landmarks[4];
        const index_tip = landmarks[8];
        const middle_tip = landmarks[12];
        const ring_tip = landmarks[16];
        const pinky_tip = landmarks[20];
        
        // Indicador e médio estendidos em V
        const indexExtended = index_tip.y < landmarks[6].y;
        const middleExtended = middle_tip.y < landmarks[10].y;
        const separated = Math.abs(index_tip.x - middle_tip.x) > 0.03;
        
        // Polegar entre os dois dedos
        const thumbBetween = 
          thumb_tip.x > Math.min(index_tip.x, middle_tip.x) &&
          thumb_tip.x < Math.max(index_tip.x, middle_tip.x) &&
          thumb_tip.y > Math.min(index_tip.y, middle_tip.y);
        
        // Outros dobrados
        const othersClosed = 
          ring_tip.y > landmarks[14].y &&
          pinky_tip.y > landmarks[18].y;
        
        return indexExtended && middleExtended && separated && thumbBetween && othersClosed;
      },
      confidence: 0.75
    },
    
    'L': {
      checkPattern: (landmarks) => {
        const thumb_tip = landmarks[4];
        const index_tip = landmarks[8];
        const middle_tip = landmarks[12];
        const ring_tip = landmarks[16];
        const pinky_tip = landmarks[20];
        
        const indexUp = index_tip.y < landmarks[6].y;
        const thumbSide = Math.abs(thumb_tip.x - landmarks[2].x) > 0.04;
        
        const otherFingersClosed = 
          middle_tip.y > landmarks[10].y &&
          ring_tip.y > landmarks[14].y &&
          pinky_tip.y > landmarks[18].y;
        
        const angleCorrect = 
          Math.abs(thumb_tip.x - index_tip.x) > 0.03 &&
          Math.abs(thumb_tip.y - index_tip.y) > 0.03;
        
        return indexUp && thumbSide && otherFingersClosed && angleCorrect;
      },
      confidence: 0.8
    },
    
    'M': {
      checkPattern: (landmarks) => {
        const thumb_tip = landmarks[4];
        const index_tip = landmarks[8];
        const middle_tip = landmarks[12];
        const ring_tip = landmarks[16];
        const pinky_tip = landmarks[20];
        
        // Três primeiros dedos dobrados sobre o polegar
        const threeFingersDown = 
          index_tip.y > landmarks[6].y &&
          middle_tip.y > landmarks[10].y &&
          ring_tip.y > landmarks[14].y;
        
        // Polegar sob os dedos
        const thumbUnder = thumb_tip.y > landmarks[6].y;
        
        // Mindinho pode estar estendido ou não
        return threeFingersDown && thumbUnder;
      },
      confidence: 0.75
    },
    
    'N': {
      checkPattern: (landmarks) => {
        const thumb_tip = landmarks[4];
        const index_tip = landmarks[8];
        const middle_tip = landmarks[12];
        const ring_tip = landmarks[16];
        const pinky_tip = landmarks[20];
        
        // Dois dedos (índice e médio) dobrados sobre o polegar
        const twoFingersDown = 
          index_tip.y > landmarks[6].y &&
          middle_tip.y > landmarks[10].y;
        
        // Polegar sob os dedos
        const thumbUnder = thumb_tip.y > landmarks[6].y;
        
        // Outros dedos dobrados
        const othersClosed = 
          ring_tip.y > landmarks[14].y &&
          pinky_tip.y > landmarks[18].y;
        
        return twoFingersDown && thumbUnder && othersClosed;
      },
      confidence: 0.75
    },
    
    'O': {
      checkPattern: (landmarks) => {
        const thumb_tip = landmarks[4];
        const index_tip = landmarks[8];
        const middle_tip = landmarks[12];
        const ring_tip = landmarks[16];
        const pinky_tip = landmarks[20];
        const palm_center = landmarks[9];
        
        const distances = [thumb_tip, index_tip, middle_tip, ring_tip, pinky_tip].map(tip => 
          Math.sqrt(
            Math.pow(tip.x - palm_center.x, 2) + 
            Math.pow(tip.y - palm_center.y, 2)
          )
        );
        
        const avgDistance = distances.reduce((a, b) => a + b) / distances.length;
        const variance = distances.reduce((acc, dist) => acc + Math.pow(dist - avgDistance, 2), 0) / distances.length;
        
        return variance < 0.001 && avgDistance > 0.02 && avgDistance < 0.08;
      },
      confidence: 0.75
    },
    
    'P': {
      checkPattern: (landmarks) => {
        // Similar ao K, mas com polegar estendido para baixo
        const thumb_tip = landmarks[4];
        const index_tip = landmarks[8];
        const middle_tip = landmarks[12];
        const ring_tip = landmarks[16];
        const pinky_tip = landmarks[20];
        
        const indexExtended = index_tip.y < landmarks[6].y;
        const middleExtended = middle_tip.y < landmarks[10].y;
        const separated = Math.abs(index_tip.x - middle_tip.x) > 0.03;
        
        // Polegar apontando para baixo
        const thumbDown = thumb_tip.y > landmarks[3].y;
        
        const othersClosed = 
          ring_tip.y > landmarks[14].y &&
          pinky_tip.y > landmarks[18].y;
        
        return indexExtended && middleExtended && separated && thumbDown && othersClosed;
      },
      confidence: 0.75
    },
    
    'Q': {
      checkPattern: (landmarks) => {
        // Similar ao G, mas com polegar e indicador apontando para baixo
        const thumb_tip = landmarks[4];
        const index_tip = landmarks[8];
        const middle_tip = landmarks[12];
        const ring_tip = landmarks[16];
        const pinky_tip = landmarks[20];
        
        const indexDown = index_tip.y > landmarks[6].y;
        const thumbDown = thumb_tip.y > landmarks[2].y;
        
        const pointingDown = 
          index_tip.y > landmarks[0].y &&
          thumb_tip.y > landmarks[0].y;
        
        const othersClosed = 
          middle_tip.y > landmarks[10].y &&
          ring_tip.y > landmarks[14].y &&
          pinky_tip.y > landmarks[18].y;
        
        return indexDown && thumbDown && pointingDown && othersClosed;
      },
      confidence: 0.7
    },
    
    'R': {
      checkPattern: (landmarks) => {
        const index_tip = landmarks[8];
        const middle_tip = landmarks[12];
        const ring_tip = landmarks[16];
        const pinky_tip = landmarks[20];
        const thumb_tip = landmarks[4];
        
        // Indicador e médio estendidos e cruzados
        const indexExtended = index_tip.y < landmarks[6].y;
        const middleExtended = middle_tip.y < landmarks[10].y;
        
        // Dedos cruzados (médio sobre índice)
        const crossed = middle_tip.x > index_tip.x && Math.abs(middle_tip.y - index_tip.y) < 0.02;
        
        const othersClosed = 
          ring_tip.y > landmarks[14].y &&
          pinky_tip.y > landmarks[18].y;
        
        const thumbClosed = thumb_tip.y > landmarks[3].y;
        
        return indexExtended && middleExtended && crossed && othersClosed && thumbClosed;
      },
      confidence: 0.75
    },
    
    'S': {
      checkPattern: (landmarks) => {
        // Punho fechado com polegar sobre os dedos
        const thumb_tip = landmarks[4];
        const index_tip = landmarks[8];
        const middle_tip = landmarks[12];
        const ring_tip = landmarks[16];
        const pinky_tip = landmarks[20];
        
        const allFingersClosed = 
          index_tip.y > landmarks[6].y &&
          middle_tip.y > landmarks[10].y &&
          ring_tip.y > landmarks[14].y &&
          pinky_tip.y > landmarks[18].y;
        
        // Polegar sobre os dedos fechados
        const thumbOver = 
          thumb_tip.y < index_tip.y &&
          thumb_tip.x > landmarks[5].x &&
          thumb_tip.x < landmarks[17].x;
        
        return allFingersClosed && thumbOver;
      },
      confidence: 0.8
    },
    
    'T': {
      checkPattern: (landmarks) => {
        // Polegar entre indicador e médio fechados
        const thumb_tip = landmarks[4];
        const index_tip = landmarks[8];
        const middle_tip = landmarks[12];
        const ring_tip = landmarks[16];
        const pinky_tip = landmarks[20];
        
        const fingersClosed = 
          index_tip.y > landmarks[6].y &&
          middle_tip.y > landmarks[10].y &&
          ring_tip.y > landmarks[14].y &&
          pinky_tip.y > landmarks[18].y;
        
        // Polegar emergindo entre índice e médio
        const thumbBetween = 
          thumb_tip.y < landmarks[6].y &&
          thumb_tip.x > Math.min(index_tip.x, middle_tip.x) &&
          thumb_tip.x < Math.max(index_tip.x, middle_tip.x);
        
        return fingersClosed && thumbBetween;
      },
      confidence: 0.8
    },
    
    'U': {
      checkPattern: (landmarks) => {
        const index_tip = landmarks[8];
        const middle_tip = landmarks[12];
        const ring_tip = landmarks[16];
        const pinky_tip = landmarks[20];
        const thumb_tip = landmarks[4];
        
        const indexMiddleExtended = 
          index_tip.y < landmarks[6].y &&
          middle_tip.y < landmarks[10].y;
        
        const together = Math.abs(index_tip.x - middle_tip.x) < 0.02;
        
        const othersClosed = 
          ring_tip.y > landmarks[14].y &&
          pinky_tip.y > landmarks[18].y;
        
        const thumbClosed = thumb_tip.y > landmarks[3].y;
        
        return indexMiddleExtended && together && othersClosed && thumbClosed;
      },
      confidence: 0.8
    },
    
    'V': {
      checkPattern: (landmarks) => {
        const index_tip = landmarks[8];
        const middle_tip = landmarks[12];
        const ring_tip = landmarks[16];
        const pinky_tip = landmarks[20];
        const thumb_tip = landmarks[4];
        
        const indexMiddleExtended = 
          index_tip.y < landmarks[6].y &&
          middle_tip.y < landmarks[10].y;
        
        const separated = Math.abs(index_tip.x - middle_tip.x) > 0.03;
        
        const othersClosed = 
          ring_tip.y > landmarks[14].y &&
          pinky_tip.y > landmarks[18].y;
        
        const thumbClosed = thumb_tip.y > landmarks[3].y;
        
        return indexMiddleExtended && separated && othersClosed && thumbClosed;
      },
      confidence: 0.85
    },
    
    'W': {
      checkPattern: (landmarks) => {
        const index_tip = landmarks[8];
        const middle_tip = landmarks[12];
        const ring_tip = landmarks[16];
        const pinky_tip = landmarks[20];
        const thumb_tip = landmarks[4];
        
        // Três dedos estendidos
        const threeExtended = 
          index_tip.y < landmarks[6].y &&
          middle_tip.y < landmarks[10].y &&
          ring_tip.y < landmarks[14].y;
        
        // Mindinho dobrado
        const pinkyClosed = pinky_tip.y > landmarks[18].y;
        
        // Polegar dobrado
        const thumbClosed = thumb_tip.y > landmarks[3].y;
        
        return threeExtended && pinkyClosed && thumbClosed;
      },
      confidence: 0.8
    },
    
    'X': {
      checkPattern: (landmarks) => {
        const index_tip = landmarks[8];
        const middle_tip = landmarks[12];
        const ring_tip = landmarks[16];
        const pinky_tip = landmarks[20];
        const thumb_tip = landmarks[4];
        
        // Indicador curvado (como gancho)
        const indexCurved = 
          index_tip.y > landmarks[7].y &&
          index_tip.y < landmarks[5].y &&
          landmarks[8].y < landmarks[6].y;
        
        // Outros dedos dobrados
        const othersClosed = 
          middle_tip.y > landmarks[10].y &&
          ring_tip.y > landmarks[14].y &&
          pinky_tip.y > landmarks[18].y;
        
        const thumbClosed = thumb_tip.y > landmarks[3].y;
        
        return indexCurved && othersClosed && thumbClosed;
      },
      confidence: 0.7
    },
    
    'Y': {
      checkPattern: (landmarks) => {
        const thumb_tip = landmarks[4];
        const index_tip = landmarks[8];
        const middle_tip = landmarks[12];
        const ring_tip = landmarks[16];
        const pinky_tip = landmarks[20];
        
        // Polegar e mindinho estendidos
        const thumbExtended = thumb_tip.y < landmarks[3].y;
        const pinkyExtended = pinky_tip.y < landmarks[18].y;
        
        // Outros dedos dobrados
        const othersClosed = 
          index_tip.y > landmarks[6].y &&
          middle_tip.y > landmarks[10].y &&
          ring_tip.y > landmarks[14].y;
        
        // Separados (formando Y)
        const separated = Math.abs(thumb_tip.x - pinky_tip.x) > 0.05;
        
        return thumbExtended && pinkyExtended && othersClosed && separated;
      },
      confidence: 0.8
    },
    
    'Z': {
      checkPattern: (landmarks) => {
        // Indicador fazendo movimento de Z (diagonal)
        const index_tip = landmarks[8];
        const middle_tip = landmarks[12];
        const ring_tip = landmarks[16];
        const pinky_tip = landmarks[20];
        const thumb_tip = landmarks[4];
        
        const indexExtended = index_tip.y < landmarks[6].y;
        
        // Movimento diagonal (simulado por posição)
        const diagonal = 
          Math.abs(index_tip.x - landmarks[5].x) > 0.02 &&
          Math.abs(index_tip.y - landmarks[5].y) > 0.02;
        
        const othersClosed = 
          middle_tip.y > landmarks[10].y &&
          ring_tip.y > landmarks[14].y &&
          pinky_tip.y > landmarks[18].y;
        
        const thumbClosed = thumb_tip.y > landmarks[3].y;
        
        return indexExtended && diagonal && othersClosed && thumbClosed;
      },
      confidence: 0.7
    }
  };

  let detectionStats = {
    signsDetected: 0,
    wordsDetected: 0,
    totalAccuracy: 0,
    history: [],
    wordHistory: []
  };

  // Elementos DOM
  const elements = {
    arBtn: document.getElementById('ar-libras-btn'),
    arStartBtn: document.getElementById('ar-start-system'), // Botão da seção
    modal: document.getElementById('ar-libras-modal'),
    closeBtn: document.getElementById('ar-close-btn'),
    video: document.getElementById('ar-video'),
    canvas: document.getElementById('ar-canvas'),
    statusText: document.getElementById('ar-status-text'),
    signResult: document.getElementById('ar-sign-result'),
    tutorial: document.getElementById('ar-tutorial'),
    tutorialClose: document.getElementById('ar-tutorial-close'),
    signsDetectedCount: document.getElementById('ar-signs-detected'),
    accuracyCount: document.getElementById('ar-accuracy'),
    historyList: document.getElementById('ar-history-list'),
    currentChallengeEl: document.getElementById('ar-current-challenge'),
    newChallengeBtn: document.getElementById('ar-new-challenge'),
    toggleCameraBtn: document.getElementById('ar-toggle-camera'),
    screenshotBtn: document.getElementById('ar-screenshot')
  };

  // Event Listeners
  if (elements.arBtn) {
    elements.arBtn.addEventListener('click', openARModal);
  }
  if (elements.arStartBtn) {
    elements.arStartBtn.addEventListener('click', openARModal);
  }
  elements.closeBtn.addEventListener('click', closeARModal);
  elements.tutorialClose.addEventListener('click', closeTutorial);
  elements.newChallengeBtn.addEventListener('click', generateNewChallenge);
  elements.toggleCameraBtn.addEventListener('click', toggleCamera);
  elements.screenshotBtn.addEventListener('click', takeScreenshot);

  // Função principal para abrir AR
  async function openARModal() {
    try {
      elements.modal.classList.add('active');
      document.body.style.overflow = 'hidden';
      showTutorial();
      await initializeAR();
    } catch (error) {
      console.error('Erro ao abrir AR:', error);
      showError('Não foi possível acessar a câmera. Verifique as permissões.');
    }
  }

  function closeARModal() {
    elements.modal.classList.remove('active');
    document.body.style.overflow = '';
    stopAR();
  }

  function showTutorial() {
    const hasSeenTutorial = localStorage.getItem('ar-libras-tutorial-seen');
    if (!hasSeenTutorial) {
      elements.tutorial.style.display = 'block';
    }
  }

  function closeTutorial() {
    elements.tutorial.style.display = 'none';
    localStorage.setItem('ar-libras-tutorial-seen', 'true');
  }

  // Inicialização AR com MediaPipe
  async function initializeAR() {
    try {
      if (!window.Hands) {
        throw new Error('MediaPipe não carregado');
      }

      hands = new Hands({
        locateFile: (file) => {
          return `https://cdn.jsdelivr.net/npm/@mediapipe/hands/${file}`;
        }
      });

      hands.setOptions({
        maxNumHands: 1,
        modelComplexity: 1,
        minDetectionConfidence: 0.7,
        minTrackingConfidence: 0.5
      });

      hands.onResults(onHandsResults);

      camera = new Camera(elements.video, {
        onFrame: async () => {
          if (isARActive) {
            await hands.send({ image: elements.video });
          }
        },
        width: 1280,
        height: 720
      });

      await camera.start();
      
      isARActive = true;
      updateStatusMessage();
      
      console.log('AR AVANÇADO inicializado com sucesso!');
      
    } catch (error) {
      console.error('Erro ao inicializar AR:', error);
      throw error;
    }
  }

  // Processamento dos resultados do MediaPipe
  function onHandsResults(results) {
    const canvas = elements.canvas;
    const ctx = canvas.getContext('2d');
    
    canvas.width = results.image.width;
    canvas.height = results.image.height;
    
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    
    drawDetectionArea(ctx);
    drawWordProgress(ctx);
    
    if (results.multiHandLandmarks && results.multiHandLandmarks.length > 0) {
      const landmarks = results.multiHandLandmarks[0];
      
      drawHandLandmarks(ctx, landmarks);
      
      // RECONHECIMENTO COM ANTI-REPETIÇÃO
      const detectedSign = recognizeSign(landmarks);
      
      if (detectedSign) {
        processSignDetection(detectedSign.letter, detectedSign.confidence);
      } else {
        resetSignDetection();
      }
      
    } else {
      resetSignDetection();
      updateStatusMessage('Posicione sua mão na área verde');
    }
  }

  // Processamento de detecção com anti-repetição
  function processSignDetection(sign, confidence) {
    const currentTime = Date.now();
    
    // Se é um sinal diferente do anterior
    if (sign !== lastDetectedSign) {
      // Verificar cooldown entre sinais diferentes
      if (currentTime - lastDetectionTime < SIGN_COOLDOWN) {
        return;
      }
      
      // Resetar contadores para novo sinal
      lastDetectedSign = sign;
      consecutiveDetections = 1;
      signStartTime = currentTime;
      isDetectingSign = true;
      
      updateStatusMessage(`Detectando "${sign}"... Mantenha o sinal`);
      
    } else {
      // Mesmo sinal, incrementar contador
      consecutiveDetections++;
      
      // Verificar se atingiu o mínimo de detecções consecutivas e tempo
      if (consecutiveDetections >= MIN_CONSECUTIVE_DETECTIONS && 
          currentTime - signStartTime >= SIGN_HOLD_TIME) {
        
        // Confirmar detecção
        confirmSignDetection(sign, confidence);
        
        // Resetar para próxima detecção
        lastDetectionTime = currentTime;
        resetSignDetection();
      } else {
        // Mostrar progresso
        const progress = Math.min(
          (currentTime - signStartTime) / SIGN_HOLD_TIME,
          consecutiveDetections / MIN_CONSECUTIVE_DETECTIONS
        );
        updateStatusMessage(`Confirmando "${sign}"... ${Math.round(progress * 100)}%`);
      }
    }
  }

  function resetSignDetection() {
    if (isDetectingSign && Date.now() - signStartTime > 500) {
      lastDetectedSign = null;
      consecutiveDetections = 0;
      signStartTime = 0;
      isDetectingSign = false;
    }
  }

  // Confirmar detecção do sinal
  function confirmSignDetection(sign, confidence) {
    console.log(`✅ Sinal confirmado: ${sign} (${Math.round(confidence * 100)}%)`);
    
    // Adicionar à palavra atual
    addSignToWord(sign);
    
    // Mostrar resultado visual
    showSignDetected(sign, confidence);
    
    // Atualizar estatísticas
    updateStats(sign, confidence);
    
    // Adicionar ao histórico
    addToHistory(sign, confidence);
    
    // Verificar se completou desafio
    checkChallenge();
    
    // Efeitos visuais/sonoros
    playSuccessSound();
    if (navigator.vibrate) {
      navigator.vibrate(100);
    }
  }

  // Sistema de construção de palavras
  function addSignToWord(sign) {
    if (wordBuffer.length >= MAX_WORD_LENGTH) {
      // Palavra muito longa, resetar
      clearCurrentWord();
    }
    
    wordBuffer.push({
      letter: sign,
      timestamp: Date.now()
    });
    
    currentWord = wordBuffer.map(item => item.letter).join('');
    
    // Verificar se formou uma palavra conhecida
    checkForCompleteWord();
    
    updateWordDisplay();
  }

  function checkForCompleteWord() {
    if (currentWord.length >= 2) {
      // Verificar se é uma palavra completa do dicionário
      if (LIBRAS_DICTIONARY[currentWord]) {
        const translatedWord = LIBRAS_DICTIONARY[currentWord];
        showWordCompleted(currentWord, translatedWord);
        
        // Adicionar ao histórico de palavras
        addWordToHistory(currentWord, translatedWord);
        
        // Limpar buffer após pequeno delay para mostrar a palavra
        setTimeout(() => {
          clearCurrentWord();
        }, 3000);
        
        return true;
      }
      
      // Auto-limpar se palavra ficou muito tempo sem formar nada válido
      const oldestLetter = wordBuffer[0];
      if (Date.now() - oldestLetter.timestamp > 10000) { // 10 segundos
        clearCurrentWord();
      }
    }
    
    return false;
  }

  function clearCurrentWord() {
    currentWord = '';
    wordBuffer = [];
    updateWordDisplay();
  }

  function showWordCompleted(word, translation) {
    console.log(`🎉 Palavra completa: ${word} = ${translation}`);
    
    // Criar overlay de palavra completa
    const wordOverlay = document.createElement('div');
    wordOverlay.className = 'ar-word-completed';
    wordOverlay.innerHTML = `
      <div class="ar-word-main">${word}</div>
      <div class="ar-word-translation">${translation}</div>
      <div class="ar-word-celebration">🎉</div>
    `;
    
    // Adicionar estilos inline
    wordOverlay.style.cssText = `
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      background: linear-gradient(135deg, #10B981, #059669);
      color: white;
      padding: 30px 40px;
      border-radius: 20px;
      text-align: center;
      box-shadow: 0 20px 40px rgba(0,0,0,0.3);
      animation: wordAppear 0.5s ease;
      z-index: 1000;
      font-family: 'Nunito', sans-serif;
    `;
    
    elements.canvas.parentElement.appendChild(wordOverlay);
    
    // Remover após delay
    setTimeout(() => {
      if (wordOverlay.parentElement) {
        wordOverlay.parentElement.removeChild(wordOverlay);
      }
    }, 3000);
    
    // Atualizar estatísticas de palavras
    detectionStats.wordsDetected++;
    
    // Som especial para palavra completa
    playWordCompleteSound();
  }

  function addWordToHistory(word, translation) {
    detectionStats.wordHistory.unshift({
      word: word,
      translation: translation,
      timestamp: Date.now()
    });
    
    // Manter apenas as últimas 20 palavras
    if (detectionStats.wordHistory.length > 20) {
      detectionStats.wordHistory.pop();
    }
    
    updateHistoryDisplay();
  }

  // Algoritmo de reconhecimento (mesmo anterior)
  function recognizeSign(landmarks) {
    let bestMatch = null;
    let bestConfidence = 0;
    
    for (const [letter, pattern] of Object.entries(LIBRAS_PATTERNS)) {
      try {
        const matches = pattern.checkPattern(landmarks);
        
        if (matches) {
          const confidence = pattern.confidence;
          
          if (confidence > bestConfidence && confidence > 0.6) {
            bestMatch = letter;
            bestConfidence = confidence;
          }
        }
      } catch (error) {
        console.warn(`Erro ao verificar padrão ${letter}:`, error);
      }
    }
    
    if (bestMatch) {
      return {
        letter: bestMatch,
        confidence: bestConfidence
      };
    }
    
    return null;
  }

  // Desenhar progresso da palavra
  function drawWordProgress(ctx) {
    if (currentWord.length > 0) {
      const x = 20;
      const y = ctx.canvas.height - 100;
      
      // Background
      ctx.fillStyle = 'rgba(0, 0, 0, 0.8)';
      ctx.fillRect(x - 10, y - 40, 300, 80);
      
      // Título
      ctx.fillStyle = '#8B5CF6';
      ctx.font = 'bold 16px Arial';
      ctx.fillText('Palavra atual:', x, y - 20);
      
      // Palavra
      ctx.fillStyle = 'white';
      ctx.font = 'bold 24px Arial';
      ctx.fillText(currentWord, x, y + 10);
      
      // Verificar se é início de palavra conhecida
      const possibleWords = Object.keys(LIBRAS_DICTIONARY).filter(word => 
        word.startsWith(currentWord) && word.length > currentWord.length
      );
      
      if (possibleWords.length > 0) {
        ctx.fillStyle = '#10B981';
        ctx.font = '14px Arial';
        ctx.fillText(`Sugestões: ${possibleWords.slice(0, 3).join(', ')}`, x, y + 30);
      }
    }
  }

  // Atualizar mensagem de status
  function updateStatusMessage(message = null) {
    if (message) {
      elements.statusText.textContent = message;
      return;
    }
    
    if (challengeMode === 'word') {
      elements.statusText.textContent = `Modo Palavra - Forme: ${currentChallenge}`;
    } else {
      elements.statusText.textContent = `Modo Letra - Faça: ${currentChallenge}`;
    }
  }

  function updateWordDisplay() {
    // Atualizar contador de palavras se existir
    const wordCounter = document.getElementById('ar-words-detected');
    if (wordCounter) {
      wordCounter.textContent = detectionStats.wordsDetected;
    }
  }

  // Mostrar sinal detectado
  function showSignDetected(sign, confidence) {
    elements.signResult.style.display = 'block';
    elements.signResult.querySelector('.ar-sign-name').textContent = sign;
    elements.signResult.querySelector('.ar-sign-confidence').textContent = `${Math.round(confidence * 100)}%`;
    
    setTimeout(() => {
      if (elements.signResult) {
        elements.signResult.style.display = 'none';
      }
    }, 2000);
  }

  // Desenhar landmarks (mesmo anterior)
  function drawHandLandmarks(ctx, landmarks) {
    ctx.fillStyle = '#8B5CF6';
    landmarks.forEach((landmark, index) => {
      const x = landmark.x * ctx.canvas.width;
      const y = landmark.y * ctx.canvas.height;
      
      ctx.beginPath();
      ctx.arc(x, y, 3, 0, 2 * Math.PI);
      ctx.fill();
    });
    
    drawHandConnections(ctx, landmarks);
  }

  function drawHandConnections(ctx, landmarks) {
    const connections = [
      [0, 1], [1, 2], [2, 3], [3, 4],
      [0, 5], [5, 6], [6, 7], [7, 8],
      [0, 9], [9, 10], [10, 11], [11, 12],
      [0, 13], [13, 14], [14, 15], [15, 16],
      [0, 17], [17, 18], [18, 19], [19, 20]
    ];
    
    ctx.strokeStyle = '#8B5CF6';
    ctx.lineWidth = 2;
    
    connections.forEach(([start, end]) => {
      const startPoint = landmarks[start];
      const endPoint = landmarks[end];
      
      ctx.beginPath();
      ctx.moveTo(startPoint.x * ctx.canvas.width, startPoint.y * ctx.canvas.height);
      ctx.lineTo(endPoint.x * ctx.canvas.width, endPoint.y * ctx.canvas.height);
      ctx.stroke();
    });
  }

  function drawDetectionArea(ctx) {
    const centerX = ctx.canvas.width / 2;
    const centerY = ctx.canvas.height / 2;
    const size = 300;

    ctx.strokeStyle = '#00ff00';
    ctx.lineWidth = 3;
    ctx.setLineDash([10, 5]);
    ctx.strokeRect(centerX - size/2, centerY - size/2, size, size);
    ctx.setLineDash([]);
    
    ctx.fillStyle = '#00ff00';
    ctx.font = '16px Arial';
    ctx.fillText('Área de Detecção', centerX - 70, centerY - size/2 - 10);
  }

  // Sistema de desafios aprimorado
  function generateNewChallenge() {
    if (challengeMode === 'word') {
      // Desafio de palavra
      const category = currentCategory;
      const words = WORD_CHALLENGES[category];
      let newChallenge;
      
      do {
        newChallenge = words[Math.floor(Math.random() * words.length)];
      } while (newChallenge === currentChallenge);
      
      currentChallenge = newChallenge;
      elements.currentChallengeEl.textContent = `${newChallenge} (${LIBRAS_DICTIONARY[newChallenge]})`;
      
    } else {
      // Desafio de letra
      const availableLetters = Object.keys(LIBRAS_PATTERNS);
      let newChallenge;
      
      do {
        newChallenge = availableLetters[Math.floor(Math.random() * availableLetters.length)];
      } while (newChallenge === currentChallenge);
      
      currentChallenge = newChallenge;
      elements.currentChallengeEl.textContent = newChallenge;
    }
    
    updateStatusMessage();
  }

  function checkChallenge() {
    if (challengeMode === 'word') {
      // Verificar se a palavra atual forma o desafio
      if (currentWord === currentChallenge) {
        showChallengeSuccess();
        setTimeout(() => {
          generateNewChallenge();
        }, 2000);
      }
    } else {
      // Modo letra (comportamento anterior)
      if (wordBuffer.length > 0 && wordBuffer[wordBuffer.length - 1].letter === currentChallenge) {
        showChallengeSuccess();
        setTimeout(() => {
          generateNewChallenge();
        }, 2000);
      }
    }
  }

  function showChallengeSuccess() {
    elements.currentChallengeEl.style.background = '#22c55e';
    elements.currentChallengeEl.style.color = 'white';
    elements.currentChallengeEl.textContent = '✅ Desafio Completo!';
    
    setTimeout(() => {
      elements.currentChallengeEl.style.background = 'rgba(139, 92, 246, 0.1)';
      elements.currentChallengeEl.style.color = '#8B5CF6';
    }, 2000);
  }

  // Funções de áudio
  function playSuccessSound() {
    try {
      const audioContext = new (window.AudioContext || window.webkitAudioContext)();
      const oscillator = audioContext.createOscillator();
      const gainNode = audioContext.createGain();
      
      oscillator.connect(gainNode);
      gainNode.connect(audioContext.destination);
      
      oscillator.frequency.value = 600;
      oscillator.type = 'sine';
      
      gainNode.gain.setValueAtTime(0.2, audioContext.currentTime);
      gainNode.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + 0.3);
      
      oscillator.start(audioContext.currentTime);
      oscillator.stop(audioContext.currentTime + 0.3);
    } catch (error) {
      console.log('Som não disponível');
    }
  }

  function playWordCompleteSound() {
    try {
      const audioContext = new (window.AudioContext || window.webkitAudioContext)();
      
      // Acorde de sucesso
      [600, 800, 1000].forEach((freq, index) => {
        const oscillator = audioContext.createOscillator();
        const gainNode = audioContext.createGain();
        
        oscillator.connect(gainNode);
        gainNode.connect(audioContext.destination);
        
        oscillator.frequency.value = freq;
        oscillator.type = 'sine';
        
        const startTime = audioContext.currentTime + index * 0.1;
        gainNode.gain.setValueAtTime(0.1, startTime);
        gainNode.gain.exponentialRampToValueAtTime(0.01, startTime + 0.4);
        
        oscillator.start(startTime);
        oscillator.stop(startTime + 0.4);
      });
    } catch (error) {
      console.log('Som não disponível');
    }
  }

  // Funções de estatísticas e histórico
  function updateStats(sign, confidence) {
    detectionStats.signsDetected++;
    detectionStats.totalAccuracy = (detectionStats.totalAccuracy * (detectionStats.signsDetected - 1) + confidence) / detectionStats.signsDetected;
    
    elements.signsDetectedCount.textContent = detectionStats.signsDetected;
    elements.accuracyCount.textContent = Math.round(detectionStats.totalAccuracy * 100) + '%';
  }

  function addToHistory(sign, confidence) {
    const historyItem = {
      sign: sign,
      confidence: confidence,
      timestamp: new Date()
    };
    
    detectionStats.history.unshift(historyItem);
    
    if (detectionStats.history.length > 15) {
      detectionStats.history.pop();
    }
    
    updateHistoryDisplay();
  }

  function updateHistoryDisplay() {
    elements.historyList.innerHTML = '';
    
    // Mostrar histórico de palavras primeiro
    detectionStats.wordHistory.slice(0, 5).forEach(item => {
      const historyEl = document.createElement('div');
      historyEl.className = 'ar-history-item ar-word-item';
      
      historyEl.innerHTML = `
        <span class="ar-history-sign word">${item.word}</span>
        <span class="ar-history-translation">${item.translation}</span>
        <span class="ar-history-time">${new Date(item.timestamp).toLocaleTimeString()}</span>
      `;
      
      elements.historyList.appendChild(historyEl);
    });
    
    // Depois mostrar histórico de letras
    detectionStats.history.slice(0, 10).forEach(item => {
      const historyEl = document.createElement('div');
      historyEl.className = 'ar-history-item';
      
      const accuracyClass = item.confidence > 0.8 ? 'high' : item.confidence > 0.6 ? 'medium' : 'low';
      
      historyEl.innerHTML = `
        <span class="ar-history-sign">${item.sign}</span>
        <span class="ar-history-accuracy ${accuracyClass}">${Math.round(item.confidence * 100)}%</span>
        <span class="ar-history-time">${item.timestamp.toLocaleTimeString()}</span>
      `;
      
      elements.historyList.appendChild(historyEl);
    });
  }

  // Controles de câmera e outras funções
  function toggleCamera() {
    if (camera) {
      if (isARActive) {
        camera.stop();
        isARActive = false;
        elements.toggleCameraBtn.innerHTML = '<i class="fas fa-play"></i> Reativar Câmera';
        elements.statusText.textContent = 'Câmera pausada';
      } else {
        camera.start();
        isARActive = true;
        elements.toggleCameraBtn.innerHTML = '<i class="fas fa-pause"></i> Pausar Câmera';
        updateStatusMessage();
      }
    }
  }

  function takeScreenshot() {
    const canvas = document.createElement('canvas');
    const ctx = canvas.getContext('2d');
    
    canvas.width = elements.video.videoWidth;
    canvas.height = elements.video.videoHeight;
    
    ctx.drawImage(elements.video, 0, 0);
    ctx.drawImage(elements.canvas, 0, 0);
    
    // Adicionar informações da palavra atual
    if (currentWord.length > 0) {
      ctx.fillStyle = 'rgba(0, 0, 0, 0.8)';
      ctx.fillRect(20, canvas.height - 120, 350, 100);
      
      ctx.fillStyle = 'white';
      ctx.font = '20px Arial';
      ctx.fillText(`Palavra: ${currentWord}`, 30, canvas.height - 80);
      
      if (LIBRAS_DICTIONARY[currentWord]) {
        ctx.fillText(`Tradução: ${LIBRAS_DICTIONARY[currentWord]}`, 30, canvas.height - 50);
      }
    }
    
    canvas.toBlob((blob) => {
      const url = URL.createObjectURL(blob);
      const a = document.createElement('a');
      a.href = url;
      a.download = `libras-palavra-${Date.now()}.png`;
      a.click();
      URL.revokeObjectURL(url);
    });
    
    elements.screenshotBtn.style.background = '#22c55e';
    setTimeout(() => {
      elements.screenshotBtn.style.background = '';
    }, 500);
  }

  function stopAR() {
    isARActive = false;
    
    if (camera) {
      camera.stop();
      camera = null;
    }
    
    if (hands) {
      hands.close();
      hands = null;
    }
    
    // Limpar palavra atual
    clearCurrentWord();
  }

  function showError(message) {
    const errorDiv = document.createElement('div');
    errorDiv.style.cssText = `
      position: fixed;
      top: 20px;
      right: 20px;
      background: #e74c3c;
      color: white;
      padding: 15px 20px;
      border-radius: 8px;
      z-index: 10001;
      max-width: 300px;
    `;
    errorDiv.textContent = message;
    document.body.appendChild(errorDiv);
    
    setTimeout(() => {
      if (document.body.contains(errorDiv)) {
        document.body.removeChild(errorDiv);
      }
    }, 4000);
  }

  // Adicionar controles de modo no painel
  function addModeControls() {
    const challengeCard = elements.currentChallengeEl.parentElement.parentElement;
    
    const modeSelector = document.createElement('div');
    modeSelector.className = 'ar-mode-selector';
    modeSelector.innerHTML = `
      <button id="ar-letter-mode" class="ar-mode-btn active">Modo Letra</button>
      <button id="ar-word-mode" class="ar-mode-btn">Modo Palavra</button>
    `;
    
    modeSelector.style.cssText = `
      display: flex;
      gap: 5px;
      margin-bottom: 15px;
    `;
    
    challengeCard.insertBefore(modeSelector, challengeCard.firstChild.nextSibling);
    
    // Event listeners para modo
    document.getElementById('ar-letter-mode').addEventListener('click', () => {
      challengeMode = 'letter';
      updateModeButtons();
      clearCurrentWord();
      generateNewChallenge();
    });
    
    document.getElementById('ar-word-mode').addEventListener('click', () => {
      challengeMode = 'word';
      updateModeButtons();
      clearCurrentWord();
      generateNewChallenge();
    });
  }

  function updateModeButtons() {
    const letterBtn = document.getElementById('ar-letter-mode');
    const wordBtn = document.getElementById('ar-word-mode');
    
    if (challengeMode === 'letter') {
      letterBtn.classList.add('active');
      wordBtn.classList.remove('active');
    } else {
      letterBtn.classList.remove('active');
      wordBtn.classList.add('active');
    }
  }

  // Inicialização
  function init() {
    console.log('AR LIBRAS AVANÇADO - Sistema de Palavras inicializado!');
    
    // Adicionar controles de modo
    setTimeout(() => {
      addModeControls();
    }, 100);
    
    generateNewChallenge();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }

})();


  const todosVideos = document.querySelectorAll('[data-video]');
        const modalOverlay = document.getElementById('videoModalOverlay');
        const videoPlayer = document.getElementById('videoPlayerModal');
        const btnFechar = document.getElementById('btnFecharModal');
        const btnVerMais = document.getElementById('btnVerMaisVideos');
        const containerAdicionais = document.getElementById('videosAdicionaisContainer');
        let videosEstaoVisiveis = false;

        // Abrir vídeo
        todosVideos.forEach(item => {
            item.addEventListener('click', function(e) {
                e.preventDefault();
                const videoSrc = this.getAttribute('data-video');
                videoPlayer.querySelector('source').src = videoSrc;
                videoPlayer.load();
                videoPlayer.play();
                modalOverlay.classList.add('modal-ativo');
                document.body.style.overflow = 'hidden';
            });
        });

        // Botão Ver Mais
        btnVerMais.addEventListener('click', function(e) {
            e.preventDefault();
            videosEstaoVisiveis = !videosEstaoVisiveis;
            
            if (videosEstaoVisiveis) {
                containerAdicionais.classList.add('mostrar-videos');
                this.textContent = 'Ver menos';
            } else {
                containerAdicionais.classList.remove('mostrar-videos');
                this.textContent = 'Ver mais';
                document.querySelector('.descubra-olhares-section').scrollIntoView({ 
                    behavior: 'smooth', 
                    block: 'start' 
                });
            }
        });

        // Fechar vídeo ao clicar no botão
        btnFechar.addEventListener('click', fecharVideoModal);

        // Fechar vídeo ao clicar fora
        modalOverlay.addEventListener('click', function(e) {
            if (e.target === modalOverlay) {
                fecharVideoModal();
            }
        });

        // Fechar vídeo com tecla ESC
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                fecharVideoModal();
            }
        });

        function fecharVideoModal() {
            modalOverlay.classList.remove('modal-ativo');
            videoPlayer.pause();
            videoPlayer.currentTime = 0;
            videoPlayer.querySelector('source').src = '';
            document.body.style.overflow = 'auto';
        }

// ========================================
// FIM AR LIBRAS AVANÇADO
// ========================================