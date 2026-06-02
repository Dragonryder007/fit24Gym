/**
 * FIT24 - Custom JavaScript
 * Modals, chat, gallery, navbar, reveal animations
 */
(function () {
  'use strict';

  function closeModals() {
    document.querySelectorAll('.modal-overlay').forEach(function (el) {
      el.classList.remove('active');
    });
  }

  function switchModal(modalId) {
    closeModals();
    var el = document.getElementById(modalId);
    if (el) el.classList.add('active');
  }

  function toggleChat() {
    var chatWindow = document.getElementById('chatWindow');
    var chatIcon = document.getElementById('chatIcon');
    var overlay = document.getElementById('waOverlay');
    var isOpen = chatWindow && chatWindow.style.opacity === '1';

    if (!chatWindow || !chatIcon) return;
    if (!isOpen) {
      if (overlay) overlay.setAttribute('aria-hidden', 'false');
      chatWindow.style.opacity = '1';
      chatWindow.style.pointerEvents = 'auto';
      chatWindow.style.transform = 'translateY(0) scale(1)';
      chatIcon.className = 'fa-solid fa-xmark';
      chatIcon.style.fontSize = '24px';
    } else {
      if (overlay) overlay.setAttribute('aria-hidden', 'true');
      chatWindow.style.opacity = '0';
      chatWindow.style.pointerEvents = 'none';
      chatWindow.style.transform = 'translateY(20px) scale(0.96)';
      chatIcon.className = 'fa-brands fa-whatsapp';
      chatIcon.style.fontSize = '28px';
    }
  }

  window.closeModals = closeModals;
  window.switchModal = switchModal;
  window.toggleChat = toggleChat;

  var selectedPlan = '';
  function openChatWithPlan(plan) {
    selectedPlan = plan;
    var chatWindow = document.getElementById('chatWindow');
    if (chatWindow && chatWindow.style.opacity !== '1') toggleChat();
    if (chatWindow) chatWindow.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
  }
  window.openChatWithPlan = openChatWithPlan;

  var whatsappForm = document.getElementById('whatsappForm');
  var enquirySuccess = document.getElementById('enquirySuccess');
  if (whatsappForm && enquirySuccess) {
    whatsappForm.noValidate = true;
    var waNameEl = document.getElementById('waName');
    var waEmailEl = document.getElementById('waEmail');
    var waPhoneEl = document.getElementById('waPhone');

    function clearValidity(el) {
      if (el) el.setCustomValidity('');
    }
    if (waNameEl) waNameEl.addEventListener('input', function () { clearValidity(waNameEl); });
    if (waEmailEl) waEmailEl.addEventListener('input', function () { clearValidity(waEmailEl); });
    if (waPhoneEl) waPhoneEl.addEventListener('input', function () { clearValidity(waPhoneEl); });

    function validateWhatsAppForm() {
      var name = (waNameEl && waNameEl.value) ? String(waNameEl.value).trim() : '';
      var email = (waEmailEl && waEmailEl.value) ? String(waEmailEl.value).trim() : '';
      var phone = (waPhoneEl && waPhoneEl.value) ? String(waPhoneEl.value).trim() : '';
      var valid = true;

      if (waNameEl) {
        waNameEl.setCustomValidity('');
        if (!name || name.length < 2) {
          waNameEl.setCustomValidity('Please enter your full name');
          valid = false;
        }
      }
      if (waEmailEl) {
        waEmailEl.setCustomValidity('');
        var emailRe = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
        if (!email || !emailRe.test(email)) {
          waEmailEl.setCustomValidity('Please enter a valid email address');
          valid = false;
        }
      }
      if (waPhoneEl) {
        waPhoneEl.setCustomValidity('');
        var raw = String(waPhoneEl.value || '');
        var digitsOnly = raw.replace(/\D/g, '');
        if (digitsOnly.length === 12 && digitsOnly.substring(0, 2) === '91') {
          digitsOnly = digitsOnly.substring(2);
        }
        while (digitsOnly.length > 10 && digitsOnly.charAt(0) === '0') {
          digitsOnly = digitsOnly.substring(1);
        }
        var isValidPhone = digitsOnly.length === 10 && /^[5-9]\d{9}$/.test(digitsOnly);
        if (!isValidPhone) {
          waPhoneEl.setCustomValidity('Enter a valid 10-digit mobile number');
          valid = false;
        }
      }
      return valid;
    }

    whatsappForm.addEventListener('submit', async function (e) {
      e.preventDefault();
      validateWhatsAppForm();
      if (!whatsappForm.reportValidity()) return;

      var name = waNameEl.value.trim();
      var email = waEmailEl.value.trim();
      var phone = waPhoneEl.value.trim();
      var cleanPhone = phone.replace(/[\s\-+]/g, '');
      var phoneWithCode = (cleanPhone.indexOf('91') === 0 && cleanPhone.length === 12)
        ? cleanPhone
        : '91' + cleanPhone.slice(-10);
      var msgText = 'Hello, my name is ' + name + '. I hope you are doing well. I would like to kindly enquire about the fitness programs available at FIT24. Could you please share more details regarding the available programs, membership options, and any other relevant information? Thank you, and I look forward to your response.';
      var leadData = { name: name, email: email, phone: phoneWithCode };
      try {
        await fetch('/api/save-lead.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(leadData)
        });
      } catch (err) {
        console.error('Failed to save lead:', err);
      }
      whatsappForm.style.display = 'none';
      enquirySuccess.style.display = 'flex';
      enquirySuccess.style.flexDirection = 'column';
      var whatsappMsg = encodeURIComponent(msgText);
      var whatsappUrl = 'https://wa.me/919743777871?text=' + whatsappMsg;
      setTimeout(function () {
        window.open(whatsappUrl, '_blank');
        var chatWindow = document.getElementById('chatWindow');
        var chatIcon = document.getElementById('chatIcon');
        if (chatWindow && chatIcon) {
          chatWindow.style.opacity = '0';
          chatWindow.style.pointerEvents = 'none';
          chatWindow.style.transform = 'translateY(20px)';
          chatIcon.className = 'fa-brands fa-whatsapp';
          chatIcon.style.fontSize = '32px';
        }
        setTimeout(function () {
          whatsappForm.reset();
          whatsappForm.style.display = 'flex';
          enquirySuccess.style.display = 'none';
          selectedPlan = '';
        }, 400);
      }, 1500);
    });
  }

  var reveals = document.querySelectorAll('.reveal');
  function reveal() {
    var windowHeight = window.innerHeight;
    for (var i = 0; i < reveals.length; i++) {
      var elementTop = reveals[i].getBoundingClientRect().top;
      if (elementTop < windowHeight - 100) reveals[i].classList.add('visible');
    }
  }
  window.addEventListener('scroll', reveal);
  reveal();

  var galleryImages = [];
  var galleryAutoTimer = null;
  var galleryPaused = false;
  var GALLERY_AUTO_INTERVAL = 5000;

  function getGallerySlideWidth() {
    var carousel = document.getElementById('galleryGrid');
    if (!carousel) return 300;
    var first = carousel.querySelector('.arena-item');
    if (first) return first.offsetWidth + 20;
    return 300;
  }

  var lastArenaScroll = 0;
  function scrollArena(dir) {
    var now = Date.now();
    if (now - lastArenaScroll < 350) return;
    lastArenaScroll = now;
    var carousel = document.getElementById('galleryGrid');
    if (carousel) {
      var step = getGallerySlideWidth();
      carousel.scrollBy({ left: dir * step, behavior: 'smooth' });
    }
  }

  function startGalleryAutoScroll() {
    stopGalleryAutoScroll();
    if (galleryPaused) return;
    galleryAutoTimer = setInterval(function () {
      if (galleryPaused) return;
      var carousel = document.getElementById('galleryGrid');
      if (!carousel) return;
      var maxScroll = carousel.scrollWidth - carousel.clientWidth;
      if (maxScroll <= 0) return;
      var step = getGallerySlideWidth();
      var next = carousel.scrollLeft + step;
      if (next >= maxScroll) carousel.scrollTo({ left: 0, behavior: 'smooth' });
      else carousel.scrollBy({ left: step, behavior: 'smooth' });
    }, GALLERY_AUTO_INTERVAL);
  }

  function stopGalleryAutoScroll() {
    if (galleryAutoTimer) {
      clearInterval(galleryAutoTimer);
      galleryAutoTimer = null;
    }
  }

  function setGalleryPaused(paused) {
    galleryPaused = paused;
    if (galleryPaused) stopGalleryAutoScroll();
    else startGalleryAutoScroll();
  }

  /* Lightbox */
  var lightboxIndex = 0;
  var lightboxEl = null;
  var lightboxImg = null;

  function openLightbox(index) {
    if (!galleryImages.length) return;
    lightboxIndex = (index + galleryImages.length) % galleryImages.length;
    if (!lightboxEl) lightboxEl = document.getElementById('galleryLightbox');
    if (!lightboxImg) lightboxImg = document.getElementById('lightboxImg');
    if (!lightboxEl || !lightboxImg) return;
    setGalleryPaused(true);
    lightboxImg.src = '/img/' + galleryImages[lightboxIndex];
    lightboxEl.removeAttribute('hidden');
    lightboxEl.classList.add('is-open');
    document.body.style.overflow = 'hidden';
  }

  function closeLightbox() {
    if (!lightboxEl) lightboxEl = document.getElementById('galleryLightbox');
    if (!lightboxEl) return;
    lightboxEl.classList.remove('is-open');
    lightboxEl.setAttribute('hidden', '');
    document.body.style.overflow = '';
    setGalleryPaused(false);
  }

  function lightboxPrev() {
    lightboxIndex = (lightboxIndex - 1 + galleryImages.length) % galleryImages.length;
    if (lightboxImg) lightboxImg.src = '/img/' + galleryImages[lightboxIndex];
  }

  function lightboxNext() {
    lightboxIndex = (lightboxIndex + 1) % galleryImages.length;
    if (lightboxImg) lightboxImg.src = '/img/' + galleryImages[lightboxIndex];
  }

  function initGalleryLightbox() {
    lightboxEl = document.getElementById('galleryLightbox');
    lightboxImg = document.getElementById('lightboxImg');
    var closeBtn = document.getElementById('lightboxClose');
    var prevBtnLb = document.getElementById('lightboxPrev');
    var nextBtnLb = document.getElementById('lightboxNext');
    if (!lightboxEl || !closeBtn || !prevBtnLb || !nextBtnLb) return;
    closeBtn.addEventListener('click', closeLightbox);
    prevBtnLb.addEventListener('click', lightboxPrev);
    nextBtnLb.addEventListener('click', lightboxNext);
    lightboxEl.addEventListener('click', function (e) {
      if (e.target === lightboxEl) closeLightbox();
    });
    document.addEventListener('keydown', function (e) {
      if (!lightboxEl || !lightboxEl.classList.contains('is-open')) return;
      if (e.key === 'Escape') closeLightbox();
      if (e.key === 'ArrowLeft') lightboxPrev();
      if (e.key === 'ArrowRight') lightboxNext();
    });
  }

  var GALLERY_FALLBACK = ['gym-img1.jpeg', 'gym-img2.jpeg', 'gym-img3.jpeg', 'gym-img4.jpeg', 'gym-img5.jpeg', 'gym-img6.jpeg', 'gym-img7.jpeg', 'gym-img8.jpeg', 'gym-img9.jpeg'];

  async function loadGallery() {
    var grid = document.getElementById('galleryGrid');
    if (!grid) return;
    var images = GALLERY_FALLBACK.slice();
    try {
      var response = await fetch('/api/gallery-images.php');
      if (response.ok) {
        var data = await response.json();
        if (data && data.length) images = data;
      }
    } catch (e) { /* use fallback */ }
    galleryImages = images.slice();
    grid.innerHTML = images.map(function (img, i) {
      return '<div class="arena-item" data-index="' + i + '"><div class="facility-card"><div class="facility-img-wrapper">' +
        '<img src="/img/' + img + '" alt="Gym facility" class="facility-img"></div></div></div>';
    }).join('');
    grid.addEventListener('click', function (e) {
      var card = e.target.closest('.arena-item');
      if (!card) return;
      var idx = parseInt(card.getAttribute('data-index'), 10);
      if (!isNaN(idx)) openLightbox(idx);
    });
    var wrapper = grid.closest('.arena-carousel-wrapper');
    if (wrapper) {
      wrapper.addEventListener('mouseenter', function () { setGalleryPaused(true); });
      wrapper.addEventListener('mouseleave', function () { setGalleryPaused(false); });
    }
    initGalleryLightbox();
    startGalleryAutoScroll();
    reveal();
  }

  window.scrollArena = scrollArena;

  function bindGalleryNavButtons() {
    function goPrev() { scrollArena(-1); }
    function goNext() { scrollArena(1); }
    ['galleryPrev', 'galleryNext', 'galleryPrevBottom', 'galleryNextBottom'].forEach(function (id) {
      var btn = document.getElementById(id);
      if (btn) {
        btn.addEventListener('click', function (e) { e.preventDefault(); (id.indexOf('Prev') >= 0 ? goPrev : goNext)(); });
      }
    });
  }

  function initTestimonialCarousel() {
    var track = document.getElementById('testiCarousel');
    var prevBtn = document.getElementById('testiPrev');
    var nextBtn = document.getElementById('testiNext');
    if (!track || !prevBtn || !nextBtn) return;
    var cards = track.querySelectorAll('.testi-card');
    var gap = 24;
    var autoTimer = null;
    var paused = false;
    var AUTO_INTERVAL = 6500;

    function getScrollAmount() {
      var first = cards[0];
      return first ? first.offsetWidth + gap : 320;
    }

    function scrollBy(dir) {
      var amount = getScrollAmount() * dir;
      track.scrollBy({ left: amount, behavior: 'smooth' });
    }

    function autoAdvance() {
      if (paused) return;
      var max = track.scrollWidth - track.clientWidth;
      if (max <= 0) return;
      var next = track.scrollLeft + getScrollAmount();
      if (next >= max) track.scrollTo({ left: 0, behavior: 'smooth' });
      else scrollBy(1);
    }

    function startAuto() {
      if (autoTimer) clearInterval(autoTimer);
      autoTimer = setInterval(autoAdvance, AUTO_INTERVAL);
    }

    function stopAuto() { if (autoTimer) { clearInterval(autoTimer); autoTimer = null; } }

    track.closest('.testi-carousel-wrapper').addEventListener('mouseenter', function () { paused = true; stopAuto(); });
    track.closest('.testi-carousel-wrapper').addEventListener('mouseleave', function () { paused = false; startAuto(); });

    prevBtn.addEventListener('click', function () { scrollBy(-1); startAuto(); });
    nextBtn.addEventListener('click', function () { scrollBy(1); startAuto(); });

    startAuto();
  }

  document.addEventListener('DOMContentLoaded', function () {
    closeModals(); // Ensure no modal is shown on home page load
    bindGalleryNavButtons();
    loadGallery();
    initTestimonialCarousel();
  });

  document.addEventListener('DOMContentLoaded', function () {
    function initDragCarousel(gridId, dotsId) {
      var grid = document.getElementById(gridId);
      var dotsContainer = document.getElementById(dotsId);
      if (!grid || !dotsContainer) return;

      var cards = Array.from(grid.querySelectorAll('.trainer-card'));
      if (!cards.length) return;
      var total = cards.length;
      var current = 0;
      var autoTimer = null;
      var startX = 0;

      function getVisible() {
        if (window.innerWidth >= 1025) return 3;
        if (window.innerWidth >= 769) return 2;
        return 1;
      }

      function totalSlides() {
        var visible = getVisible();
        if (visible === 1) return total;
        return total - visible + 1;
      }

      function buildDots() {
        dotsContainer.innerHTML = '';
        var slides = totalSlides();
        for (var i = 0; i < slides; i++) {
          var d = document.createElement('button');
          d.className = 'trainers-dot' + (i === 0 ? ' active' : '');
          d.setAttribute('aria-label', 'Slide ' + (i + 1));
          (function (idx) {
            d.addEventListener('click', function () {
              current = idx;
              render();
              resetTimer();
            });
          })(i);
          dotsContainer.appendChild(d);
        }
      }

      function render() {
        var visible = getVisible();
        var slides = totalSlides();
        current = Math.max(0, Math.min(current, slides - 1));
        var wrap = grid.parentElement;
        var viewW = wrap ? wrap.clientWidth : 0;
        var gap = visible > 1 ? 18 : 0;
        grid.style.gap = gap ? gap + 'px' : '0';

        /* Card width fits exactly in viewport for “visible” count; gap handled by flex gap (not margin). */
        var gapBetweenVisible = visible > 1 ? (visible - 1) * gap : 0;
        var basis =
          visible === 1
            ? '100%'
            : 'calc((100% - ' + gapBetweenVisible + 'px) / ' + visible + ')';

        cards.forEach(function (c) {
          c.style.flex = '0 0 ' + basis;
          c.style.width = basis;
          c.style.marginRight = '0';
          c.style.minWidth = '0';
        });

        /* Pixel translate: % of track ignored flex gap — avoids white slivers / wrong slide on desktop. */
        var cardW =
          visible === 1 || !viewW
            ? viewW
            : (viewW - gapBetweenVisible) / visible;
        var stepPx = visible === 1 ? viewW : cardW + gap;
        if (viewW > 0) {
          grid.style.transform = 'translateX(-' + current * stepPx + 'px)';
        }

        dotsContainer.querySelectorAll('.trainers-dot').forEach(function (d, i) {
          d.classList.toggle('active', i === current);
        });
        var activeDot = dotsContainer.querySelector('.trainers-dot.active');
        if (activeDot && dotsContainer.scrollWidth > dotsContainer.clientWidth) {
          var left = activeDot.offsetLeft;
          var w = activeDot.offsetWidth;
          var cw = dotsContainer.clientWidth;
          dotsContainer.scrollLeft = Math.max(0, left - cw / 2 + w / 2);
        }
      }

      function next() {
        current = (current + 1) % totalSlides();
        render();
      }

      function startTimer() {
        autoTimer = setInterval(next, 4000);
      }

      function resetTimer() {
        clearInterval(autoTimer);
        startTimer();
      }

      grid.addEventListener('touchstart', function (e) {
        startX = e.touches[0].clientX;
      }, { passive: true });
      grid.addEventListener('touchend', function (e) {
        var diff = startX - e.changedTouches[0].clientX;
        if (Math.abs(diff) > 50) {
          var slides = totalSlides();
          current = diff > 0
            ? (current + 1) % slides
            : (current - 1 + slides) % slides;
          render();
          resetTimer();
        }
      });

      window.addEventListener('resize', function () {
        buildDots();
        render();
      });

      buildDots();
      render();
      startTimer();
    }
    
    initDragCarousel('trainersGrid', 'trainersDots');
    initDragCarousel('transformationsGrid', 'transformationsDots');
  });

  var navbar = document.getElementById('navbar');
  if (navbar) {
    window.addEventListener('scroll', function () {
      if (window.scrollY > 50) navbar.classList.add('scrolled');
      else navbar.classList.remove('scrolled');
    });
  }

  /* Mobile: Bootstrap collapse stays open on #hash links (same page). Close it after any nav tap. */
  var navbarNav = document.getElementById('navbarNav');
  if (navbarNav && typeof bootstrap !== 'undefined' && bootstrap.Collapse) {
    navbarNav.querySelectorAll('.nav-link').forEach(function (link) {
      link.addEventListener('click', function () {
        if (!navbarNav.classList.contains('show')) return;
        var inst = bootstrap.Collapse.getInstance(navbarNav);
        if (inst) inst.hide();
      });
    });
  }

  document.querySelectorAll('a[href="#gallery"]').forEach(function (link) {
    link.addEventListener('click', function (e) {
      var gallery = document.getElementById('gallery');
      if (gallery) {
        e.preventDefault();
        gallery.scrollIntoView({ behavior: 'smooth', block: 'start' });
        window.history.pushState(null, '', '#gallery');
      }
    });
  });

  /* Footer nav: same smooth scroll and stop as top nav */
  var footer = document.getElementById('footer');
  if (footer) {
    footer.querySelectorAll('a[href^="#"]').forEach(function (link) {
      var href = link.getAttribute('href');
      if (href === '#') return;
      var id = href.slice(1);
      var target = document.getElementById(id);
      if (target) {
        link.addEventListener('click', function (e) {
          e.preventDefault();
          target.scrollIntoView({ behavior: 'smooth', block: 'start' });
          window.history.pushState(null, '', href);
        });
      }
    });
  }
})();
