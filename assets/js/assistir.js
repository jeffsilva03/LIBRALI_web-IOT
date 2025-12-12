

document.addEventListener('DOMContentLoaded', function() {
  
  
  const sidebar = document.getElementById('courseSidebar');
  const toggleBtn = document.getElementById('toggleSidebar');
  const closeBtn = document.getElementById('closeSidebar');
  const mainContent = document.querySelector('.main-content');
  
  
  const overlay = document.createElement('div');
  overlay.className = 'sidebar-overlay';
  document.body.appendChild(overlay);
  
  
  let sidebarOpen = window.innerWidth > 1024;
  
  
  function openSidebar() {
    if (!sidebar) return;
    
    sidebar.classList.add('open');
    overlay.classList.add('active');
    
    if (window.innerWidth <= 1024) {
      document.body.style.overflow = 'hidden';
    }
    
    sidebarOpen = true;
    
    
    localStorage.setItem('sidebarOpen', 'true');
  }
  
  
  function closeSidebar() {
    if (!sidebar) return;
    
    sidebar.classList.remove('open');
    overlay.classList.remove('active');
    document.body.style.overflow = '';
    
    sidebarOpen = false;
    
    
    localStorage.setItem('sidebarOpen', 'false');
  }
  
  
  function toggleSidebar() {
    if (sidebarOpen) {
      closeSidebar();
    } else {
      openSidebar();
    }
  }
  
  if (toggleBtn) {
    toggleBtn.addEventListener('click', function(e) {
      e.stopPropagation();
      toggleSidebar();
    });
  }
  
  if (closeBtn) {
    closeBtn.addEventListener('click', function(e) {
      e.preventDefault();
      e.stopPropagation();
      closeSidebar();
    });
  }
  
  overlay.addEventListener('click', function() {
    closeSidebar();
  });
  
  const moduleLinks = document.querySelectorAll('.module-link');
  moduleLinks.forEach(link => {
    link.addEventListener('click', function() {
      if (window.innerWidth <= 1024) {
        setTimeout(() => {
          closeSidebar();
        }, 200);
      }
    });
  });
  
  if (window.innerWidth > 1024) {
    const savedState = localStorage.getItem('sidebarOpen');
    if (savedState === 'false') {
      closeSidebar();
    } else {
      openSidebar();
    }
  } else {
    closeSidebar();
  }
  

  let resizeTimer;
  window.addEventListener('resize', function() {
    clearTimeout(resizeTimer);
    resizeTimer = setTimeout(function() {
      if (window.innerWidth > 1024) {
        // Desktop: restaurar estado salvo
        const savedState = localStorage.getItem('sidebarOpen');
        if (savedState === 'false') {
          closeSidebar();
        } else {
          openSidebar();
        }
      } else {
        closeSidebar();
      }
    }, 250);
  });
  
  
  document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape' && sidebarOpen) {
      closeSidebar();
    }
    
    if ((e.ctrlKey || e.metaKey) && e.key === 'b') {
      e.preventDefault();
      toggleSidebar();
    }
    
    const prevBtn = document.querySelector('.nav-btn.prev');
    const nextBtn = document.querySelector('.nav-btn.next');
    
    if (e.altKey && e.key === 'ArrowLeft' && prevBtn) {
      e.preventDefault();
      prevBtn.click();
    }
    
    if (e.altKey && e.key === 'ArrowRight' && nextBtn) {
      e.preventDefault();
      nextBtn.click();
    }
  });
  
  
  const anchorLinks = document.querySelectorAll('a[href^="#"]');
  anchorLinks.forEach(link => {
    link.addEventListener('click', function(e) {
      const targetId = this.getAttribute('href');
      if (targetId === '#' || targetId === '') return;
      
      const target = document.querySelector(targetId);
      if (target) {
        e.preventDefault();
        const headerOffset = 100;
        const elementPosition = target.getBoundingClientRect().top;
        const offsetPosition = elementPosition + window.pageYOffset - headerOffset;
        
        window.scrollTo({
          top: offsetPosition,
          behavior: 'smooth'
        });
      }
    });
  });
  
  
  const alerts = document.querySelectorAll('.alert');
  alerts.forEach(alert => {
    setTimeout(() => {
      alert.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
      alert.style.opacity = '0';
      alert.style.transform = 'translateY(-20px)';
      setTimeout(() => {
        alert.remove();
      }, 400);
    }, 5000);
  });
  
  
  const progressBar = document.querySelector('.progress-bar');
  if (progressBar) {
    const targetWidth = progressBar.style.width;
    progressBar.style.width = '0%';
    
    setTimeout(() => {
      progressBar.style.transition = 'width 0.8s cubic-bezier(0.4, 0, 0.2, 1)';
      progressBar.style.width = targetWidth;
    }, 300);
  }
  
  
  const contentSections = document.querySelectorAll('.content-section');
  
  if ('IntersectionObserver' in window && contentSections.length > 0) {
    const sectionObserver = new IntersectionObserver((entries) => {
      entries.forEach((entry, index) => {
        if (entry.isIntersecting) {
          setTimeout(() => {
            entry.target.style.animation = 'fadeInUp 0.6s ease forwards';
          }, index * 100);
          
          sectionObserver.unobserve(entry.target);
        }
      });
    }, {
      threshold: 0.1,
      rootMargin: '0px 0px -50px 0px'
    });
    
    contentSections.forEach(section => {
      section.style.opacity = '0';
      sectionObserver.observe(section);
    });
  }
  
  
  const progressIndicator = document.createElement('div');
  progressIndicator.className = 'reading-progress';
  progressIndicator.style.cssText = `
    position: fixed;
    top: 70px;
    left: 0;
    height: 3px;
    background: linear-gradient(90deg, #1e2875 0%, #f8c630 100%);
    z-index: 998;
    transition: width 0.2s ease;
    width: 0%;
    pointer-events: none;
  `;
  document.body.appendChild(progressIndicator);
  
  let ticking = false;
  function updateReadingProgress() {
    const winScroll = document.body.scrollTop || document.documentElement.scrollTop;
    const height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
    const scrolled = (winScroll / height) * 100;
    progressIndicator.style.width = scrolled + '%';
    ticking = false;
  }
  
  window.addEventListener('scroll', function() {
    if (!ticking) {
      window.requestAnimationFrame(updateReadingProgress);
      ticking = true;
    }
  });
  
  
  const interactiveButtons = document.querySelectorAll('.nav-btn, .btn-complete, .back-btn, .btn-toggle-sidebar, .btn-back-sidebar');
  interactiveButtons.forEach(button => {
    button.addEventListener('mousedown', function(e) {
      if (!this.disabled && !this.classList.contains('completed')) {
        this.style.transform = 'scale(0.96)';
      }
    });
    
    button.addEventListener('mouseup', function(e) {
      if (!this.disabled && !this.classList.contains('completed')) {
        this.style.transform = '';
      }
    });
    
    button.addEventListener('mouseleave', function(e) {
      this.style.transform = '';
    });
  });
  
  
  const videoIframes = document.querySelectorAll('iframe[src*="youtube"]');
  
  if ('IntersectionObserver' in window && videoIframes.length > 0) {
    const videoObserver = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          const iframe = entry.target;
          const src = iframe.getAttribute('data-src');
          if (src) {
            iframe.setAttribute('src', src);
            iframe.removeAttribute('data-src');
          }
          videoObserver.unobserve(iframe);
        }
      });
    }, {
      rootMargin: '100px'
    });
    
    videoIframes.forEach(video => {
      videoObserver.observe(video);
    });
  }
  
  window.addEventListener('beforeunload', function() {
    const params = new URLSearchParams(window.location.search);
    const currentModule = params.get('modulo');
    const currentCourse = params.get('curso');
    
    if (currentModule && currentCourse) {
      const key = `scroll_${currentCourse}_${currentModule}`;
      sessionStorage.setItem(key, window.scrollY);
    }
  });
  
  const params = new URLSearchParams(window.location.search);
  const currentModule = params.get('modulo');
  const currentCourse = params.get('curso');
  
  if (currentModule && currentCourse) {
    const key = `scroll_${currentCourse}_${currentModule}`;
    const savedScroll = sessionStorage.getItem(key);
    if (savedScroll) {
      setTimeout(() => {
        window.scrollTo({
          top: parseInt(savedScroll),
          behavior: 'smooth'
        });
      }, 100);
    }
  }
  
  
  const completeBtns = document.querySelectorAll('.btn-complete:not(.completed)');
  completeBtns.forEach(btn => {
    btn.addEventListener('click', function(e) {
      const confirmed = confirm('Deseja marcar este módulo como concluído?');
      if (!confirmed) {
        e.preventDefault();
        return false;
      }
    });
  });
  
  
  const lazyImages = document.querySelectorAll('img[data-src]');
  
  if ('IntersectionObserver' in window && lazyImages.length > 0) {
    const imageObserver = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          const img = entry.target;
          img.src = img.dataset.src;
          img.removeAttribute('data-src');
          img.classList.add('loaded');
          imageObserver.unobserve(img);
        }
      });
    }, {
      rootMargin: '50px'
    });
    
    lazyImages.forEach(img => {
      imageObserver.observe(img);
    });
  }
  
  
  const codeBlocks = document.querySelectorAll('pre code');
  codeBlocks.forEach(block => {
    const pre = block.parentElement;
    
    const button = document.createElement('button');
    button.className = 'copy-code-btn';
    button.innerHTML = '<i class="fa-solid fa-copy"></i> Copiar';
    button.setAttribute('aria-label', 'Copiar código');
    
    button.style.cssText = `
      position: absolute;
      top: 12px;
      right: 12px;
      padding: 8px 16px;
      background: #1e2875;
      color: white;
      border: none;
      border-radius: 8px;
      font-size: 0.875rem;
      font-weight: 600;
      cursor: pointer;
      opacity: 0;
      transition: all 0.3s ease;
      display: flex;
      align-items: center;
      gap: 6px;
    `;
    
    pre.style.position = 'relative';
    
    pre.addEventListener('mouseenter', () => {
      button.style.opacity = '1';
    });
    
    pre.addEventListener('mouseleave', () => {
      if (!button.classList.contains('copied')) {
        button.style.opacity = '0';
      }
    });
    
    button.addEventListener('click', async () => {
      const text = block.textContent;
      try {
        await navigator.clipboard.writeText(text);
        button.innerHTML = '<i class="fa-solid fa-check"></i> Copiado!';
        button.style.background = '#f8c630';
        button.style.color = '#1e2875';
        button.classList.add('copied');
        
        setTimeout(() => {
          button.innerHTML = '<i class="fa-solid fa-copy"></i> Copiar';
          button.style.background = '#1e2875';
          button.style.color = 'white';
          button.classList.remove('copied');
          button.style.opacity = '0';
        }, 2000);
      } catch (err) {
        console.error('Erro ao copiar:', err);
        button.innerHTML = '<i class="fa-solid fa-times"></i> Erro';
        setTimeout(() => {
          button.innerHTML = '<i class="fa-solid fa-copy"></i> Copiar';
        }, 2000);
      }
    });
    
    pre.appendChild(button);
  });
  
  function setupFocusTrap(element) {
    const focusableElements = element.querySelectorAll(
      'a[href], button:not([disabled]), textarea, input, select'
    );
    
    if (focusableElements.length === 0) return;
    
    const firstElement = focusableElements[0];
    const lastElement = focusableElements[focusableElements.length - 1];
    
    element.addEventListener('keydown', function(e) {
      if (e.key !== 'Tab') return;
      
      if (window.innerWidth > 1024) return; 
      if (!sidebar.classList.contains('open')) return;
      
      if (e.shiftKey) {
        if (document.activeElement === firstElement) {
          lastElement.focus();
          e.preventDefault();
        }
      } else {
        if (document.activeElement === lastElement) {
          firstElement.focus();
          e.preventDefault();
        }
      }
    });
  }
  
  if (sidebar) {
    setupFocusTrap(sidebar);
  }
  
  const announcer = document.createElement('div');
  announcer.setAttribute('role', 'status');
  announcer.setAttribute('aria-live', 'polite');
  announcer.setAttribute('aria-atomic', 'true');
  announcer.className = 'sr-only';
  document.body.appendChild(announcer);
  
  const moduleTitle = document.querySelector('.module-main-title');
  if (moduleTitle) {
    setTimeout(() => {
      announcer.textContent = `Módulo carregado: ${moduleTitle.textContent}`;
    }, 500);
  }
  
  
  if (toggleBtn) {
    toggleBtn.setAttribute('title', 'Abrir/Fechar menu (Ctrl+B)');
  }
  
  const prevBtn = document.querySelector('.nav-btn.prev');
  const nextBtn = document.querySelector('.nav-btn.next');
  
  if (prevBtn) {
    prevBtn.setAttribute('title', 'Módulo anterior (Alt+←)');
  }
  
  if (nextBtn) {
    nextBtn.setAttribute('title', 'Próximo módulo (Alt+→)');
  }
  
  
  console.log('%c🎓 Sistema de Cursos Carregado!', 'color: #1e2875; font-size: 16px; font-weight: bold;');
  console.log('%cAtalhos disponíveis:', 'color: #f8c630; font-weight: bold;');
  console.log('• Ctrl/Cmd + B: Abrir/Fechar menu');
  console.log('• Alt + ←: Módulo anterior');
  console.log('• Alt + →: Próximo módulo');
  console.log('• ESC: Fechar menu');
  
});


// Debounce function
function debounce(func, wait) {
  let timeout;
  return function executedFunction(...args) {
    const later = () => {
      clearTimeout(timeout);
      func(...args);
    };
    clearTimeout(timeout);
    timeout = setTimeout(later, wait);
  };
}

function isInViewport(element) {
  const rect = element.getBoundingClientRect();
  return (
    rect.top >= 0 &&
    rect.left >= 0 &&
    rect.bottom <= (window.innerHeight || document.documentElement.clientHeight) &&
    rect.right <= (window.innerWidth || document.documentElement.clientWidth)
  );
}

function throttle(func, limit) {
  let inThrottle;
  return function() {
    const args = arguments;
    const context = this;
    if (!inThrottle) {
      func.apply(context, args);
      inThrottle = true;
      setTimeout(() => inThrottle = false, limit);
    }
  };
}