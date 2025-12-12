
(function() {
  'use strict';

  const THEME_KEY = 'librali_theme';
  const THEMES = {
    ADULT: 'adult',
    KIDS: 'kids'
  };


  function getCurrentTheme() {
    try {
      return localStorage.getItem(THEME_KEY) || THEMES.ADULT;
    } catch (e) {
      return THEMES.ADULT;
    }
  }

  function saveTheme(theme) {
    try {
      localStorage.setItem(THEME_KEY, theme);
      document.cookie = `${THEME_KEY}=${theme};max-age=${365 * 24 * 60 * 60};path=/`;
    } catch (e) {
      console.warn('Não foi possível salvar o tema:', e);
    }
  }

  function applyTheme(theme, withAnimation = true) {
    const html = document.documentElement;
    const body = document.body;
    
    html.classList.remove('theme-adult', 'theme-kids');
    
    if (withAnimation) {
      body.classList.add('theme-transitioning');
    }
    
    html.classList.add(`theme-${theme}`);
    html.setAttribute('data-theme', theme);
    
    updateContent(theme);
    updateButton(theme);
    
    if (withAnimation) {
      setTimeout(() => {
        body.classList.remove('theme-transitioning');
      }, 600);
    }
    
    saveTheme(theme);
  }


  function updateContent(theme) {
    const elements = document.querySelectorAll('[data-adult-content], [data-kids-content]');
    
    elements.forEach(el => {
      const adultContent = el.getAttribute('data-adult-content');
      const kidsContent = el.getAttribute('data-kids-content');
      
      if (adultContent && kidsContent) {
        el.style.opacity = '0';
        
        setTimeout(() => {
          el.innerHTML = theme === THEMES.KIDS ? kidsContent : adultContent;
          el.style.opacity = '1';
        }, 300);
      }
    });

    const images = document.querySelectorAll('[data-adult-src], [data-kids-src]');
    images.forEach(img => {
      const adultSrc = img.getAttribute('data-adult-src');
      const kidsSrc = img.getAttribute('data-kids-src');
      
      if (adultSrc && kidsSrc) {
        img.style.opacity = '0';
        setTimeout(() => {
          img.src = theme === THEMES.KIDS ? kidsSrc : adultSrc;
          img.style.opacity = '1';
        }, 300);
      }
    });

    document.querySelectorAll('[data-show-on]').forEach(el => {
      const showOn = el.getAttribute('data-show-on');
      if (showOn === theme) {
        el.style.display = '';
        el.classList.add('fade-in');
      } else {
        el.style.display = 'none';
        el.classList.remove('fade-in');
      }
    });
  }

  function updateButton(theme) {
    const button = document.querySelector('.btn-theme-toggle');
    if (!button) return;

    const icon = button.querySelector('i');
    const text = button.querySelector('.toggle-text');
    
    if (theme === THEMES.KIDS) {
      button.classList.add('theme-kids-active');
      if (icon) icon.className = 'fa-solid fa-user';
      if (text) text.textContent = 'Versão Adulto';
    } else {
      button.classList.remove('theme-kids-active');
      if (icon) icon.className = 'fa-solid fa-child';
      if (text) text.textContent = 'Versão Kids';
    }
  }


  function toggleTheme() {
    const currentTheme = getCurrentTheme();
    const newTheme = currentTheme === THEMES.KIDS ? THEMES.ADULT : THEMES.KIDS;
    
    const button = document.querySelector('.btn-theme-toggle');
    if (button) {
      button.classList.add('clicked');
      setTimeout(() => button.classList.remove('clicked'), 600);
    }
    
    applyTheme(newTheme, true);
  }


  function init() {
    const savedTheme = getCurrentTheme();
    applyTheme(savedTheme, false);

    const button = document.querySelector('.btn-theme-toggle');
    if (button) {
      button.addEventListener('click', (e) => {
        e.preventDefault();
        toggleTheme();
      });
    }

    window.addEventListener('storage', (e) => {
      if (e.key === THEME_KEY && e.newValue) {
        applyTheme(e.newValue, true);
      }
    });

    document.body.style.opacity = '1';
  }
  
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }

  window.LibraliTheme = {
    toggle: toggleTheme,
    setCurrent: (theme) => applyTheme(theme, true),
    getCurrent: getCurrentTheme
  };

})();