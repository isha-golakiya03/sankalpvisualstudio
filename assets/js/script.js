/**
 * SANKALP VISUAL STUDIO - MAIN SCRIPT
 * Theme switching, mobile menu, dynamic filters & AJAX form handling
 */

document.addEventListener('DOMContentLoaded', () => {
  initTheme();
  initCursorLight();
  initMobileNav();
  initSidebarDrawer();
  initDropdownNav();
  initNavbarScroll();
  initPortfolioFilters();
  initPortfolioVideoModal();
  initCurrentYear();
  initAjaxContactForm();
  initLetsCreateForms();
});

// 1. Theme Management (Night Mode & White Theme) - Synchronized across all pages
function initTheme() {
  const savedTheme = localStorage.getItem('svs_theme') || 'dark';
  setAppTheme(savedTheme);

  // Top navbar toggle button
  const navThemeBtn = document.getElementById('navThemeToggleBtn') || document.getElementById('navThemeToggle');
  navThemeBtn?.addEventListener('click', () => {
    const isDark = document.body.classList.contains('theme-dark');
    setAppTheme(isDark ? 'light' : 'dark');
  });
}

function setAppTheme(theme) {
  const icon = document.getElementById('themeIcon');
  const navIcon = document.getElementById('navThemeIcon');
  const btnDark = document.getElementById('btnThemeDark');
  const btnLight = document.getElementById('btnThemeLight');
  const sidebarBtnDark = document.getElementById('sidebarBtnDark');
  const sidebarBtnLight = document.getElementById('sidebarBtnLight');
  const activeBadge = document.getElementById('activeThemeBadge');

  if (theme === 'light') {
    // WHITE THEME
    document.body.classList.remove('theme-dark');
    document.body.classList.add('theme-light');
    document.documentElement.classList.remove('theme-dark');
    document.documentElement.classList.add('theme-light');

    if (icon) icon.className = 'bi bi-moon-stars-fill';
    if (navIcon) navIcon.className = 'bi bi-moon-stars-fill';

    if (btnDark) {
      btnDark.classList.remove('active');
      btnDark.innerHTML = '<span class="theme-dot me-1" style="display:inline-block; width:6px; height:6px; border-radius:50%; background:#536974;"></span> Night';
    }
    if (btnLight) {
      btnLight.classList.add('active');
      btnLight.innerHTML = '<i class="bi bi-sun-fill me-1" style="font-size:11px;"></i> White';
    }

    sidebarBtnDark?.classList.remove('active', 'btn-dark', 'text-warning');
    sidebarBtnDark?.classList.add('btn-outline-secondary', 'text-light');
    sidebarBtnLight?.classList.add('active', 'btn-dark', 'text-warning');
    sidebarBtnLight?.classList.remove('btn-outline-secondary', 'text-light');

    if (activeBadge) {
      activeBadge.textContent = 'White Theme';
      activeBadge.className = 'badge bg-light text-dark border border-secondary';
    }
  } else {
    // NIGHT MODE (DARK THEME)
    document.body.classList.remove('theme-light');
    document.body.classList.add('theme-dark');
    document.documentElement.classList.remove('theme-light');
    document.documentElement.classList.add('theme-dark');

    if (icon) icon.className = 'bi bi-brightness-high';
    if (navIcon) navIcon.className = 'bi bi-brightness-high';

    if (btnDark) {
      btnDark.classList.add('active');
      btnDark.innerHTML = '<i class="bi bi-moon-stars-fill me-1" style="font-size:11px;"></i> Night';
    }
    if (btnLight) {
      btnLight.classList.remove('active');
      btnLight.innerHTML = '<span class="theme-dot me-1" style="display:inline-block; width:6px; height:6px; border-radius:50%; background:#F7B914;"></span> White';
    }

    sidebarBtnDark?.classList.add('active', 'btn-dark', 'text-warning');
    sidebarBtnDark?.classList.remove('btn-outline-secondary', 'text-light');
    sidebarBtnLight?.classList.remove('active', 'btn-dark', 'text-warning');
    sidebarBtnLight?.classList.add('btn-outline-secondary', 'text-light');

    if (activeBadge) {
      activeBadge.textContent = 'Night Mode';
      activeBadge.className = 'badge bg-dark text-warning border border-secondary';
    }
  }

  localStorage.setItem('svs_theme', theme);
}

// 2. Mobile Navigation Toggle
function initMobileNav() {
  const toggleBtn = document.getElementById('mobileMenuBtn');
  const navList = document.getElementById('navLinksList');

  toggleBtn?.addEventListener('click', (e) => {
    e.stopPropagation();
    navList?.classList.toggle('mobile-open');
  });

  // Close when clicking outside
  document.addEventListener('click', (e) => {
    if (!e.target.closest('#mainPillNav')) {
      navList?.classList.remove('mobile-open');
    }
  });
}

// 3. Dropdown Pill Menu Toggle (Desktop & Mobile)
function initDropdownNav() {
  const moreBtn = document.getElementById('navMoreBtn');
  const moreDropdown = document.getElementById('navMoreDropdown');

  moreBtn?.addEventListener('click', (e) => {
    e.preventDefault();
    e.stopPropagation();
    moreDropdown?.classList.toggle('show');
    const isExpanded = moreDropdown?.classList.contains('show');
    moreBtn.setAttribute('aria-expanded', isExpanded ? 'true' : 'false');
  });

  // Close dropdown when clicking anywhere else
  document.addEventListener('click', (e) => {
    if (!e.target.closest('.dropdown-pill-item')) {
      moreDropdown?.classList.remove('show');
      moreBtn?.setAttribute('aria-expanded', 'false');
    }
  });
}

// 4. Navbar Scrolled Shadow
function initNavbarScroll() {
  const nav = document.getElementById('mainPillNav');
  if (!nav) return;

  window.addEventListener('scroll', () => {
    const scrollY = window.pageYOffset || document.documentElement.scrollTop;
    if (scrollY > 30) {
      nav.classList.add('scrolled');
    } else {
      nav.classList.remove('scrolled');
    }
  }, { passive: true });
}

// 5. Portfolio Filters & Search
function initPortfolioFilters() {
  const filterBtns = document.querySelectorAll('.portfolio-filter-buttons .filter-pill-btn');
  const projectCards = document.querySelectorAll('.portfolio-item-card');
  const searchInput = document.getElementById('portfolioSearchInput');
  const emptyMsg = document.getElementById('portfolioEmptyMessage');

  if (!projectCards.length) return;

  function applyFilters() {
    const activeBtn = document.querySelector('.portfolio-filter-buttons .filter-pill-btn.active');
    const selectedCategory = activeBtn ? activeBtn.getAttribute('data-filter') : 'all';
    const searchQuery = searchInput ? searchInput.value.toLowerCase().trim() : '';

    let visibleCount = 0;

    projectCards.forEach(card => {
      const cardCategory = card.getAttribute('data-category') || '';
      const cardTitle = (card.querySelector('h5')?.textContent || '').toLowerCase();
      const cardDesc = (card.querySelector('p')?.textContent || '').toLowerCase();
      const cardClient = (card.querySelector('.small.fw-bold')?.textContent || '').toLowerCase();

      const matchesCat = (
        selectedCategory === 'all' || 
        cardCategory === selectedCategory ||
        (selectedCategory === 'ai_ads_reels' && cardCategory === 'reels') ||
        (selectedCategory === 'reels' && cardCategory === 'ai_ads_reels')
      );
      const matchesSearch = (!searchQuery || cardTitle.includes(searchQuery) || cardDesc.includes(searchQuery) || cardClient.includes(searchQuery));

      if (matchesCat && matchesSearch) {
        card.style.display = '';
        visibleCount++;
      } else {
        card.style.display = 'none';
      }
    });

    if (emptyMsg) {
      emptyMsg.style.display = (visibleCount === 0) ? 'block' : 'none';
    }
  }

  filterBtns.forEach(btn => {
    btn.addEventListener('click', function() {
      filterBtns.forEach(b => b.classList.remove('active'));
      this.classList.add('active');
      applyFilters();
    });
  });

  searchInput?.addEventListener('input', applyFilters);
}

// 5b. Portfolio Video Lightbox Modal (Local MP4 Stream, Google Drive, YouTube, Vimeo)
function initPortfolioVideoModal() {
  const modalEl = document.getElementById('portfolioVideoModal');
  if (!modalEl) return;
  const iframe = document.getElementById('portfolioVideoIframe');
  const videoPlayer = document.getElementById('portfolioVideoPlayer');
  const videoSource = document.getElementById('portfolioVideoSource');
  const modalTitle = document.getElementById('portfolioModalTitle');
  const directLink = document.getElementById('portfolioModalDirectLink');
  
  document.querySelectorAll('.portfolio-play-trigger').forEach(trigger => {
    trigger.addEventListener('click', function(e) {
      e.preventDefault();
      const videoUrl = this.getAttribute('data-video-url');
      const title = this.getAttribute('data-video-title') || 'Showreel Preview';
      const rawUrl = this.getAttribute('data-raw-url') || videoUrl;
      
      if (!videoUrl || videoUrl.includes('PASTE_') || (rawUrl && rawUrl.includes('PASTE_'))) {
        alert("🎬 Video Link Required!\n\nPlease open portfolio.php (or use the Admin Dashboard) and paste your video link into 'video_url' to stream this showreel live!");
        return;
      }
      
      if (modalTitle) {
        const titleSpan = modalTitle.querySelector('span');
        if (titleSpan) titleSpan.textContent = title;
      }
      if (directLink) {
        directLink.href = rawUrl;
      }

      // Check if this is a local MP4 stream, direct video file, or stream_video.php
      const isStreamOrVideo = videoUrl.includes('stream_video.php') || 
                              videoUrl.match(/\.(mp4|webm|mov|m4v)(\?.*)?$/i);

      if (isStreamOrVideo && videoPlayer) {
        // Hide iframe and show native HTML5 video player with controls
        if (iframe) {
          iframe.src = '';
          iframe.style.display = 'none';
        }
        videoPlayer.style.display = 'block';
        videoPlayer.src = videoUrl;
        if (videoSource) {
          videoSource.src = videoUrl;
        }
        videoPlayer.load();
        videoPlayer.play().catch(() => {});
      } else if (iframe) {
        // Hide video player and show iframe for Google Drive / YouTube / Vimeo
        if (videoPlayer) {
          videoPlayer.pause();
          videoPlayer.src = '';
          videoPlayer.style.display = 'none';
        }
        iframe.style.display = 'block';
        iframe.src = videoUrl;
      }
      
      if (window.bootstrap && bootstrap.Modal) {
        const bsModal = bootstrap.Modal.getOrCreateInstance(modalEl);
        bsModal.show();
      }
    });
  });

  // Clicking anywhere on the thumbnail media box triggers the play button
  document.querySelectorAll('.portfolio-media-thumb').forEach(thumb => {
    thumb.style.cursor = 'pointer';
    thumb.addEventListener('click', function(e) {
      if (e.target.closest('.portfolio-play-trigger')) return;
      const playBtn = this.querySelector('.portfolio-play-trigger');
      if (playBtn) {
        playBtn.click();
      }
    });
  });

  // When modal is closed, stop both iframe and video player immediately
  modalEl.addEventListener('hidden.bs.modal', function () {
    if (iframe) {
      iframe.src = '';
      iframe.style.display = 'none';
    }
    if (videoPlayer) {
      videoPlayer.pause();
      videoPlayer.src = '';
      videoPlayer.style.display = 'none';
    }
  });
}

// 6. Dynamic Footer Year
function initCurrentYear() {
  const yearSpan = document.getElementById('footerYear');
  if (yearSpan) {
    yearSpan.textContent = new Date().getFullYear();
  }
}

// 7. AJAX Contact Form with Graceful Fallback
function initAjaxContactForm() {
  const contactForm = document.getElementById('svsContactForm');
  const responseBox = document.getElementById('contactResponseBox');
  const submitBtn = document.getElementById('contactSubmitBtn');

  if (!contactForm) return;

  contactForm.addEventListener('submit', function(e) {
    if (!window.fetch) return;

    e.preventDefault();
    const formData = new FormData(contactForm);
    formData.append('ajax', '1');

    if (submitBtn) {
      submitBtn.disabled = true;
      submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Submitting...';
    }

    fetch('contact.php', {
      method: 'POST',
      body: formData,
      headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(res => res.json())
    .catch(() => {
      contactForm.submit();
    })
    .then(data => {
      if (!data) return;

      if (submitBtn) {
        submitBtn.disabled = false;
        submitBtn.innerHTML = '<span>Submit Enquiry</span> <i class="bi bi-send-fill ms-1"></i>';
      }

      if (responseBox) {
        if (data.status === 'success') {
          responseBox.innerHTML = `
            <div class="alert alert-success bg-dark border-success text-success p-3 mb-4">
              <strong>${data.message}</strong>
              <div class="mt-2">
                <a href="https://wa.me/918200515412?text=Hello%20Sankalp%20Visual%20Studio,%20I%20just%20submitted%20the%20website%20form." target="_blank" class="btn btn-sm btn-success fw-bold text-white">
                  <i class="bi bi-whatsapp"></i> Chat on WhatsApp Now
                </a>
              </div>
            </div>`;
          contactForm.reset();
        } else {
          responseBox.innerHTML = `
            <div class="alert alert-danger bg-dark border-danger text-danger p-3 mb-4">
              <i class="bi bi-exclamation-triangle-fill me-1"></i> ${data.message}
            </div>`;
        }
      }
    });
  });
}


// 8. Responsive Off-Canvas Sidebar Drawer
function initSidebarDrawer() {
  const sidebar = document.getElementById('svsSidebar');
  const overlay = document.getElementById('svsSidebarOverlay');
  const openBtn = document.getElementById('svsSidebarToggleBtn');
  const closeBtn = document.getElementById('svsSidebarCloseBtn');

  function openSidebar() {
    sidebar?.classList.add('active');
    overlay?.classList.add('active');
    document.body.style.overflow = 'hidden';
  }

  function closeSidebar() {
    sidebar?.classList.remove('active');
    overlay?.classList.remove('active');
    document.body.style.overflow = '';
  }

  openBtn?.addEventListener('click', (e) => {
    e.preventDefault();
    e.stopPropagation();
    openSidebar();
  });

  closeBtn?.addEventListener('click', closeSidebar);
  overlay?.addEventListener('click', closeSidebar);

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && sidebar?.classList.contains('active')) {
      closeSidebar();
    }
  });
}


// 9. Soft White Ambient Cursor Spotlight (Smooth Trailing Light)
function initCursorLight() {
  const cursorLight = document.getElementById('cursorGlowSpotlight');
  if (!cursorLight) return;

  // Disable on mobile/touch screens
  if (window.matchMedia('(hover: none)').matches) {
    cursorLight.style.display = 'none';
    return;
  }

  let mouseX = window.innerWidth / 2;
  let mouseY = window.innerHeight / 2;
  let currentX = mouseX;
  let currentY = mouseY;
  let isMoving = false;
  let fadeTimeout = null;

  document.addEventListener('mousemove', (e) => {
    mouseX = e.clientX;
    mouseY = e.clientY;
    cursorLight.style.opacity = '1';
    isMoving = true;

    clearTimeout(fadeTimeout);
    fadeTimeout = setTimeout(() => {
      isMoving = false;
    }, 2500);
  }, { passive: true });

  document.addEventListener('mouseleave', () => {
    cursorLight.style.opacity = '0';
  });

  document.addEventListener('mouseenter', () => {
    cursorLight.style.opacity = '1';
  });

  function renderSpotlight() {
    // Smooth trailing physics
    currentX += (mouseX - currentX) * 0.14;
    currentY += (mouseY - currentY) * 0.14;

    cursorLight.style.left = `${currentX}px`;
    cursorLight.style.top = `${currentY}px`;

    requestAnimationFrame(renderSpotlight);
  }

  requestAnimationFrame(renderSpotlight);
}

// 10. Let's Create - Interactive Video Editing Project Forms (Modal & Standalone Page)
function initLetsCreateForms() {
  bindProjectForm('letsCreateForm', 'letsCreateFeedback', 'letsCreateSubmitBtn');
  bindProjectForm('pageCreateForm', 'pageCreateFeedback', 'pageCreateSubmitBtn');

  // Check URL hash/params to auto-open modal if requested
  if (window.location.hash === '#lets-create' || window.location.search.includes('create=1')) {
    const modalEl = document.getElementById('letsCreateModal');
    if (modalEl && typeof bootstrap !== 'undefined') {
      const modal = new bootstrap.Modal(modalEl);
      modal.show();
    }
  }
}

function bindProjectForm(formId, feedbackId, btnId) {
  const form = document.getElementById(formId);
  const feedback = document.getElementById(feedbackId);
  const submitBtn = document.getElementById(btnId);

  if (!form) return;

  form.addEventListener('submit', function(e) {
    e.preventDefault();

    if (submitBtn) {
      submitBtn.disabled = true;
      submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Submitting Brief...';
    }

    if (feedback) {
      feedback.style.display = 'block';
      feedback.innerHTML = `
        <div class="d-flex align-items-center gap-3 p-3 rounded-4" style="background: rgba(247,185,20,0.1); border: 1px solid rgba(247,185,20,0.3);">
          <div class="spinner-border spinner-border-sm text-warning" role="status"></div>
          <span class="text-white small">Processing your video editing requirements...</span>
        </div>`;
    }

    const formData = new FormData(form);

    fetch('submit_project.php', {
      method: 'POST',
      body: formData,
      headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(res => res.json())
    .catch(err => {
      return {
        status: 'error',
        message: 'Network issue. Please reach out to us directly on WhatsApp (+91 82005 15412).'
      };
    })
    .then(data => {
      if (!data) return;

      if (data.status === 'success') {
        form.style.display = 'none';
        if (feedback) {
          feedback.style.display = 'block';

          const dbBadge = data.database_saved
            ? `<div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-3" style="background: rgba(25, 135, 84, 0.2); border: 1px solid #198754; color: #75b798; font-size: 13px;">
                 <i class="bi bi-database-check text-success fs-6"></i>
                 <strong>Saved to Database (MySQL: sankalp_visual_studio)</strong>
               </div>`
            : '';

          const recordMeta = (data.message_id || data.project_id)
            ? `<div class="text-secondary small mb-3">
                 <span class="me-2">📁 Table <strong>messages</strong>: ID #${data.message_id || '-'}</span>
                 <span>• 🎬 Table <strong>projects</strong>: ID #${data.project_id || '-'}</span>
               </div>`
            : '';

          feedback.innerHTML = `
            <div class="create-success-card">
              <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 64px; height: 64px; background: rgba(25, 135, 84, 0.18); border: 2px solid #198754; color: #20c997; font-size: 32px;">
                <i class="bi bi-check-circle-fill"></i>
              </div>

              <h4 class="fw-bold text-white mb-2">Project Request Saved!</h4>

              <div>${dbBadge}</div>

              <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-2" style="background: rgba(247,185,20,0.18); border: 1px solid rgba(247,185,20,0.5);">
                <i class="bi bi-hash text-warning"></i>
                <span class="fw-bold" style="color: var(--gold); letter-spacing: 0.05em;">${data.project_code}</span>
              </div>

              ${recordMeta}

              <p class="text-white small mb-4 mx-auto" style="max-width: 540px; line-height: 1.7;">
                ${data.message}
              </p>

              <div class="d-flex flex-column gap-2 mx-auto" style="max-width: 440px;">
                <a href="${data.whatsapp_url}" target="_blank" rel="noopener noreferrer" class="btn btn-success fw-bold py-3 rounded-pill d-inline-flex align-items-center justify-content-center gap-2 shadow">
                  <i class="bi bi-whatsapp fs-5"></i> Open WhatsApp &amp; Discuss Live (+91 82005 15412)
                </a>

                <a href="admin/messages.php" class="btn btn-sm btn-outline-light rounded-pill py-2 mt-1">
                  <i class="bi bi-shield-lock me-1"></i> View in Admin Portal (admin/messages.php)
                </a>

                <button type="button" class="btn btn-outline-warning rounded-pill py-2 mt-2 fw-semibold" onclick="resetProjectForm('${formId}', '${feedbackId}', '${btnId}')">
                  <i class="bi bi-plus-circle me-1"></i> Submit Another Project
                </button>
              </div>
            </div>`;
        }
      } else {
        if (submitBtn) {
          submitBtn.disabled = false;
          submitBtn.innerHTML = '<span>Submit Project Brief &rarr;</span>';
        }
        if (feedback) {
          feedback.style.display = 'block';
          feedback.innerHTML = `
            <div class="alert alert-danger bg-dark border-danger text-danger p-3 rounded-4 mb-4">
              <i class="bi bi-exclamation-triangle-fill me-2"></i> ${data.message}
            </div>`;
        }
      }
    });
  });
}

function resetProjectForm(formId, feedbackId, btnId) {
  const form = document.getElementById(formId);
  const feedback = document.getElementById(feedbackId);
  const submitBtn = document.getElementById(btnId);

  if (form) {
    form.reset();
    form.style.display = 'block';
  }
  if (feedback) {
    feedback.innerHTML = '';
    feedback.style.display = 'none';
  }
  if (submitBtn) {
    submitBtn.disabled = false;
    submitBtn.innerHTML = '<span>Submit Project Brief &rarr;</span>';
  }
}
