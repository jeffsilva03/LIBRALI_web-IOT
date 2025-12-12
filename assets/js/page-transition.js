class PageTransition {
  constructor() {
    this.currentVersion = this.detectCurrentVersion();
    this.isTransitioning = false;
    this.init();
  }

  detectCurrentVersion() {
    const path = window.location.pathname;
    return path.includes('index_kids') ? 'kids' : 'adult';
  }

  init() {
    this.createTransitionOverlay();
    this.attachEventListeners();
    this.updateToggleButton();
  }

  createTransitionOverlay() {
    const overlay = document.createElement('div');
    overlay.className = 'page-transition-overlay';
    overlay.innerHTML = `
      <div class="transition-content">
        <div class="transition-loader">
          <div class="loader-circle"></div>
          <div class="loader-text">Carregando...</div>
        </div>
        <div class="transition-animation">
          <div class="morphing-shapes">
            <div class="shape shape-1"></div>
            <div class="shape shape-2"></div>
            <div class="shape shape-3"></div>
          </div>
        </div>
      </div>
    `;
    document.body.appendChild(overlay);
  }

  attachEventListeners() {
    const toggleButtons = document.querySelectorAll('.btn-kids-toggle');
    
    toggleButtons.forEach(button => {
      button.addEventListener('click', (e) => {
        e.preventDefault();
        if (!this.isTransitioning) {
          this.performTransition();
        }
      });
    });
  }

  updateToggleButton() {
    const toggleButtons = document.querySelectorAll('.btn-kids-toggle');
    
    toggleButtons.forEach(button => {
      const span = button.querySelector('span');
      if (span) {
        if (this.currentVersion === 'kids') {
          span.textContent = 'Versão Adulto';
          button.classList.add('active-kids');
        } else {
          span.textContent = 'Versão Kids';
          button.classList.remove('active-kids');
        }
      }
    });
  }

  async performTransition() {
    if (this.isTransitioning) return;
    
    this.isTransitioning = true;
    const overlay = document.querySelector('.page-transition-overlay');
    
    try {
      await this.showTransitionOverlay(overlay);
      
      await this.animatePageExit();
      
      const targetUrl = this.getTargetUrl();
      
      await this.delay(800);
      
      window.location.href = targetUrl;
      
    } catch (error) {
      console.error('Erro durante transição:', error);
      this.isTransitioning = false;
      overlay.classList.remove('active');
    }
  }

  showTransitionOverlay(overlay) {
    return new Promise((resolve) => {
      overlay.classList.add('active');
      setTimeout(resolve, 300);
    });
  }

  animatePageExit() {
    return new Promise((resolve) => {
      const body = document.body;
      body.classList.add('page-transitioning-out');
      setTimeout(resolve, 500);
    });
  }

  getTargetUrl() {
    const currentPath = window.location.pathname;
    const baseDir = currentPath.substring(0, currentPath.lastIndexOf('/') + 1);
    
    if (this.currentVersion === 'adult') {
      return baseDir + 'index_kids.php';
    } else {
      return baseDir + 'index.php';
    }
  }

  delay(ms) {
    return new Promise(resolve => setTimeout(resolve, ms));
  }

  static animatePageEntry() {
    const body = document.body;
    const overlay = document.querySelector('.page-transition-overlay');
    
    body.classList.remove('page-transitioning-out');
    body.classList.add('page-entering');
    
    setTimeout(() => {
      if (overlay) {
        overlay.classList.remove('active');
      }
    }, 200);
    
    setTimeout(() => {
      body.classList.remove('page-entering');
    }, 1000);
  }

  addConfettiEffect(button) {
    const colors = ['#f8c630', '#1D2199', '#f89f30', '#4bc4a4', '#864cff'];
    
    for (let i = 0; i < 15; i++) {
      const confetti = document.createElement('div');
      confetti.className = 'confetti-particle';
      confetti.style.cssText = `
        position: absolute;
        width: 4px;
        height: 4px;
        background: ${colors[Math.floor(Math.random() * colors.length)]};
        border-radius: 50%;
        pointer-events: none;
        left: ${Math.random() * 100}%;
        top: ${Math.random() * 100}%;
        animation: confetti-fall 1.5s ease-out forwards;
      `;
      
      button.appendChild(confetti);
      
      setTimeout(() => confetti.remove(), 1500);
    }
  }
}

document.addEventListener('DOMContentLoaded', () => {
  const pageTransition = new PageTransition();
  
  if (document.body.classList.contains('page-transitioning-out')) {
    PageTransition.animatePageEntry();
  }
  
  const toggleButtons = document.querySelectorAll('.btn-kids-toggle');
  toggleButtons.forEach(button => {
    button.addEventListener('mouseenter', () => {
      pageTransition.addConfettiEffect(button);
    });
  });
});

window.addEventListener('pageshow', (event) => {
  if (event.persisted) {
    PageTransition.animatePageEntry();
  }
});