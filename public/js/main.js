/* ==========================================
   SOLIA CENTENO - MAIN JS
   ========================================== */
(() => {
  'use strict';

  // Header scroll
  const header = document.getElementById('site-header');
  const onScroll = () => {
    if (!header) return;
    header.classList.toggle('scrolled', window.scrollY > 10);
  };
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  // Mobile nav
  const navToggle = document.getElementById('navToggle');
  const mainNav = document.getElementById('mainNav');
  const navActions = document.querySelector('.nav-actions');
  if (navToggle && mainNav) {
    navToggle.addEventListener('click', () => {
      const open = mainNav.classList.toggle('open');
      navToggle.classList.toggle('open', open);
      navToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
      if (navActions) navActions.classList.toggle('open', open);
    });
    // Close when clicking a nav link
    mainNav.querySelectorAll('a').forEach(a => {
      a.addEventListener('click', () => {
        mainNav.classList.remove('open');
        navToggle.classList.remove('open');
        navToggle.setAttribute('aria-expanded', 'false');
        if (navActions) navActions.classList.remove('open');
      });
    });
  }

  // User dropdown
  const userTrigger = document.getElementById('userMenuTrigger');
  const userMenu = userTrigger ? userTrigger.closest('.user-menu') : null;
  if (userTrigger && userMenu) {
    userTrigger.addEventListener('click', (e) => {
      e.stopPropagation();
      const isOpen = userMenu.classList.toggle('open');
      userTrigger.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    });
    document.addEventListener('click', (e) => {
      if (!userMenu.contains(e.target)) {
        userMenu.classList.remove('open');
        userTrigger.setAttribute('aria-expanded', 'false');
      }
    });
  }

  // Reveal on scroll
  const revealItems = document.querySelectorAll('.reveal');
  if ('IntersectionObserver' in window && revealItems.length) {
    const io = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('visible');
          io.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
    revealItems.forEach(el => io.observe(el));
  } else {
    revealItems.forEach(el => el.classList.add('visible'));
  }

  // Like toggle (AJAX progressive enhancement)
  document.querySelectorAll('.js-like-form').forEach(form => {
    form.addEventListener('submit', async (e) => {
      if (!window.APP || !window.APP.isAuth) {
        // let normal submit redirect to login
        return;
      }
      e.preventDefault();
      const btn = form.querySelector('button');
      const countEl = form.querySelector('.js-like-count');
      const icon = btn ? btn.querySelector('i') : null;
      if (btn) btn.disabled = true;
      try {
        const fd = new FormData(form);
        const res = await fetch(form.action, {
          method: 'POST',
          headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
          body: fd,
          credentials: 'same-origin'
        });
        if (res.status === 401) { window.location.href = (window.APP && window.APP.loginUrl) || '/login'; return; }
        const data = await res.json();
        if (data && data.ok) {
          const liked = !!data.liked;
          if (btn) {
            btn.classList.toggle('is-active', liked);
            btn.setAttribute('aria-pressed', liked ? 'true' : 'false');
            btn.dataset.liked = liked ? '1' : '0';
          }
          if (icon) {
            icon.className = (liked ? 'fa-solid' : 'fa-regular') + ' fa-heart';
          }
          if (countEl && typeof data.count !== 'undefined') {
            countEl.textContent = String(data.count);
          }
        }
      } catch (err) {
        form.submit(); // fallback
      } finally {
        if (btn) btn.disabled = false;
      }
    });
  });

  // Save toggle (AJAX)
  document.querySelectorAll('.js-save-form').forEach(form => {
    form.addEventListener('submit', async (e) => {
      if (!window.APP || !window.APP.isAuth) {
        return; // allow redirect
      }
      e.preventDefault();
      const btn = form.querySelector('button');
      const icon = btn ? btn.querySelector('i') : null;
      const label = form.querySelector('.js-save-label');
      if (btn) btn.disabled = true;
      try {
        const fd = new FormData(form);
        const res = await fetch(form.action, {
          method: 'POST',
          headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
          body: fd,
          credentials: 'same-origin'
        });
        if (res.status === 401) { window.location.href = (window.APP && window.APP.loginUrl) || '/login'; return; }
        const data = await res.json();
        if (data && data.ok) {
          const saved = !!data.saved;
          if (btn) {
            btn.classList.toggle('is-active', saved);
            btn.setAttribute('aria-pressed', saved ? 'true' : 'false');
            btn.dataset.saved = saved ? '1' : '0';
          }
          if (icon) icon.className = (saved ? 'fa-solid' : 'fa-regular') + ' fa-bookmark';
          if (label) label.textContent = saved ? 'Guardado' : 'Guardar';
        }
      } catch (err) {
        form.submit();
      } finally {
        if (btn) btn.disabled = false;
      }
    });
  });

  // Comment edit toggles (event delegation for robustness)
  document.addEventListener('click', (e) => {
    const editBtn = e.target.closest('.js-edit-comment');
    if (editBtn) {
      e.preventDefault();
      const targetId = editBtn.getAttribute('data-target');
      if (!targetId) return;
      const form = document.getElementById(targetId);
      if (!form) return;
      const willShow = form.hasAttribute('hidden');
      document.querySelectorAll('.comment-edit-form').forEach(f => {
        f.setAttribute('hidden', 'hidden');
        f.classList.remove('is-open');
      });
      if (willShow) {
        form.removeAttribute('hidden');
        form.classList.add('is-open');
        const ta = form.querySelector('textarea');
        if (ta) {
          ta.focus();
          const end = ta.value.length;
          try { ta.setSelectionRange(end, end); } catch (_) {}
        }
      }
      return;
    }

    const cancelBtn = e.target.closest('.js-cancel-edit');
    if (cancelBtn) {
      e.preventDefault();
      const targetId = cancelBtn.getAttribute('data-target');
      const form = targetId ? document.getElementById(targetId) : cancelBtn.closest('.comment-edit-form');
      if (form) {
        form.setAttribute('hidden', 'hidden');
        form.classList.remove('is-open');
      }
    }
  });

})();
