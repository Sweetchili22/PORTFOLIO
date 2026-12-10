// Admin + login interactions.
const root = document.documentElement;

// Theme toggle: shared with the public site through localStorage('theme').
const themeMeta = document.querySelector('meta[name="theme-color"]');
const applyTheme = t => {
  root.dataset.theme = t;
  if (themeMeta) themeMeta.content = t === 'light' ? '#DDD0C8' : '#323232';
  document.querySelectorAll('.theme-toggle').forEach(b => b.setAttribute('aria-pressed', t === 'light'));
};
applyTheme(root.dataset.theme || 'dark');
document.querySelectorAll('.theme-toggle').forEach(b => b.addEventListener('click', () => {
  const next = root.dataset.theme === 'light' ? 'dark' : 'light';
  applyTheme(next);
  localStorage.setItem('theme', next);
}));

// Show / hide password on the login form.
document.querySelectorAll('.pw-toggle').forEach(b => b.addEventListener('click', () => {
  const input = document.getElementById(b.getAttribute('aria-controls'));
  const show = input.type === 'password';
  input.type = show ? 'text' : 'password';
  b.textContent = show ? 'Hide' : 'Show';
  b.setAttribute('aria-pressed', show);
  input.focus();
}));

// Soft spotlight that follows the cursor on cards and panels.
if (matchMedia('(hover: hover) and (pointer: fine)').matches) {
  document.querySelectorAll('.stat-card, .panel, .auth-card, .photo-item').forEach(el => {
    el.classList.add('spot');
    el.addEventListener('pointermove', e => {
      const r = el.getBoundingClientRect();
      el.style.setProperty('--mx', `${e.clientX - r.left}px`);
      el.style.setProperty('--my', `${e.clientY - r.top}px`);
    });
  });
}

// Success messages fade away after a few seconds.
document.querySelectorAll('.alert-success').forEach(a => setTimeout(() => {
  a.style.transition = 'opacity .4s';
  a.style.opacity = '0';
  setTimeout(() => a.remove(), 400);
}, 4000));
