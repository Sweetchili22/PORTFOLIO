// Portfolio interactions. Everything degrades gracefully: without JS the
// page still shows all content (the reveal animation is gated on html.js).
const reduceMotion = matchMedia('(prefers-reduced-motion: reduce)').matches;
const root = document.documentElement;

// Footer year
document.getElementById('year').textContent = new Date().getFullYear();

// ---------- Theme toggle (dark / light), remembered between visits ----------
const themeBtn = document.querySelector('.theme-toggle');
const themeMeta = document.querySelector('meta[name="theme-color"]');
const applyTheme = t => {
  root.dataset.theme = t;
  themeMeta.content = t === 'light' ? '#DDD0C8' : '#323232';
  themeBtn.setAttribute('aria-pressed', t === 'light');
};
applyTheme(root.dataset.theme || 'dark');
themeBtn.addEventListener('click', () => {
  const next = root.dataset.theme === 'light' ? 'dark' : 'light';
  applyTheme(next);
  localStorage.setItem('theme', next);
});

// ---------- Mobile menu ----------
const menuBtn = document.querySelector('.menu-btn');
const links = document.querySelector('.nav-links');
const setMenu = open => {
  links.classList.toggle('open', open);
  menuBtn.setAttribute('aria-expanded', open);
};
menuBtn.addEventListener('click', () => setMenu(!links.classList.contains('open')));
links.querySelectorAll('a').forEach(a => a.addEventListener('click', () => setMenu(false)));
document.addEventListener('keydown', e => { if (e.key === 'Escape') setMenu(false); });

// ---------- Scroll: progress bar, header border, back-to-top, timeline fill ----------
const progress = document.querySelector('.progress');
const header = document.querySelector('header');
const toTop = document.querySelector('.to-top');
const timeline = document.querySelector('.timeline');
let ticking = false;
const onScroll = () => {
  const max = document.documentElement.scrollHeight - innerHeight;
  const y = scrollY;
  progress.style.transform = `scaleX(${max > 0 ? y / max : 0})`;
  header.classList.toggle('scrolled', y > 10);
  toTop.classList.toggle('show', y > innerHeight * 0.8);
  if (timeline) {
    const r = timeline.getBoundingClientRect();
    const fill = Math.min(Math.max((innerHeight * 0.6 - r.top) / r.height, 0), 1);
    timeline.style.setProperty('--fill', fill.toFixed(3));
  }
  ticking = false;
};
addEventListener('scroll', () => { if (!ticking) { ticking = true; requestAnimationFrame(onScroll); } }, { passive: true });
addEventListener('resize', onScroll);
onScroll();
toTop.addEventListener('click', () => {
  scrollTo({ top: 0, behavior: reduceMotion ? 'auto' : 'smooth' });
  document.querySelector('.logo').focus({ preventScroll: true });
});

// ---------- Reveal on scroll ----------
const io = new IntersectionObserver(entries => {
  entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('visible'); io.unobserve(e.target); } });
}, { threshold: 0.12 });
document.querySelectorAll('.reveal').forEach(el => io.observe(el));

// ---------- Experience tabs: show only the cards with the chosen tag ----------
const expTabs = document.querySelectorAll('.exp-tab');
expTabs.forEach(tab => tab.addEventListener('click', () => {
  const filter = tab.dataset.filter;
  expTabs.forEach(t => t.setAttribute('aria-pressed', String(t === tab)));
  document.querySelectorAll('.timeline .item').forEach(item => {
    const show = filter === 'all' || item.dataset.tag === filter;
    item.hidden = !show;
    item.classList.remove('enter');
    if (show) {
      item.classList.add('visible');
      if (!reduceMotion) { void item.offsetWidth; item.classList.add('enter'); }
    }
  });
  onScroll();
}));

// ---------- Typing effect on the hero code line ----------
const typed = document.querySelector('[data-type]');
if (typed && !reduceMotion) {
  const text = typed.textContent;
  typed.setAttribute('aria-label', text);
  typed.textContent = '';
  const out = document.createElement('span');
  out.setAttribute('aria-hidden', 'true');
  const caret = document.createElement('span');
  caret.className = 'caret';
  caret.setAttribute('aria-hidden', 'true');
  typed.append(out, caret);
  let i = 0;
  const type = () => { out.textContent = text.slice(0, ++i); if (i < text.length) setTimeout(type, 45 + Math.random() * 45); };
  setTimeout(type, 400);
}

// ---------- Cursor spotlight on cards ----------
const fine = matchMedia('(hover: hover) and (pointer: fine)').matches;
if (fine) {
  document.querySelectorAll('.card, .stat, .skill-card, .info-card, .contact-card').forEach(el => {
    el.classList.add('spot');
    el.addEventListener('pointermove', e => {
      const r = el.getBoundingClientRect();
      el.style.setProperty('--mx', `${e.clientX - r.left}px`);
      el.style.setProperty('--my', `${e.clientY - r.top}px`);
    });
  });
}

// ---------- Portrait tilts toward the cursor ----------
const frame = document.querySelector('.photo-frame');
if (frame && fine && !reduceMotion) {
  const wrap = frame.parentElement;
  wrap.addEventListener('pointermove', e => {
    const r = wrap.getBoundingClientRect();
    const x = (e.clientX - r.left) / r.width - 0.5;
    const y = (e.clientY - r.top) / r.height - 0.5;
    frame.style.transform = `rotateY(${x * 10}deg) rotateX(${-y * 10}deg)`;
  });
  wrap.addEventListener('pointerleave', () => { frame.style.transform = ''; });
}

// ---------- Skill search: highlight matching skills, dim the rest ----------
const search = document.getElementById('skill-search');
if (search) {
  const cards = [...document.querySelectorAll('.skill-card')];
  const count = document.querySelector('.skill-count');
  search.addEventListener('input', () => {
    const q = search.value.trim().toLowerCase();
    let hits = 0;
    cards.forEach(card => {
      let cardHit = !q || card.querySelector('h3').textContent.toLowerCase().includes(q);
      card.querySelectorAll('.chip').forEach(chip => {
        const m = q !== '' && chip.textContent.toLowerCase().includes(q);
        chip.classList.toggle('match', m);
        if (m) { cardHit = true; hits++; }
      });
      card.classList.toggle('dim', !cardHit);
    });
    count.textContent = q ? (hits ? `${hits} match${hits === 1 ? '' : 'es'}` : 'No matching skill') : '';
  });
}

// ---------- Copy email ----------
const toast = document.querySelector('.toast');
let toastTimer;
const showToast = msg => {
  toast.textContent = msg;
  toast.classList.add('show');
  clearTimeout(toastTimer);
  toastTimer = setTimeout(() => toast.classList.remove('show'), 2200);
};
document.querySelectorAll('.copy-email').forEach(b => b.addEventListener('click', async () => {
  try {
    await navigator.clipboard.writeText(b.dataset.email);
    showToast('Email copied to clipboard');
  } catch {
    showToast(b.dataset.email);
  }
}));

// ---------- Experience photo lightbox ----------
const lightbox = document.getElementById('lightbox');
if (lightbox) {
  const img = lightbox.querySelector('img');
  const caption = lightbox.querySelector('figcaption');
  const closeBtn = lightbox.querySelector('.lightbox-close');
  let opener = null;

  const close = () => {
    lightbox.hidden = true;
    img.src = '';
    document.body.style.overflow = '';
    if (opener) opener.focus();
  };

  document.querySelectorAll('.gallery-item').forEach(item => item.addEventListener('click', () => {
    opener = item;
    img.src = item.dataset.full;
    img.alt = item.dataset.caption || item.getAttribute('aria-label');
    caption.textContent = item.dataset.caption || '';
    lightbox.hidden = false;
    document.body.style.overflow = 'hidden';
    closeBtn.focus();
  }));

  lightbox.addEventListener('click', e => { if (e.target !== img) close(); });
  document.addEventListener('keydown', e => {
    if (lightbox.hidden) return;
    if (e.key === 'Escape') close();
    if (e.key === 'Tab') { e.preventDefault(); closeBtn.focus(); }
  });
}
