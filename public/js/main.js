// Dipakai di semua halaman: menu ponsel, animasi gulir, tahun footer
(() => {
const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

// Menu ponsel
const btn = document.getElementById('menuBtn');
const menu = document.getElementById('mobileMenu');
function setMenu(open) {
  menu.classList.toggle('hidden', !open);
  document.getElementById('iconOpen').classList.toggle('hidden', open);
  document.getElementById('iconClose').classList.toggle('hidden', !open);
  btn.setAttribute('aria-expanded', String(open));
  btn.setAttribute('aria-label', open ? 'Tutup menu' : 'Buka menu');
}
btn.addEventListener('click', () => setMenu(btn.getAttribute('aria-expanded') !== 'true'));
menu.querySelectorAll('a').forEach(a => a.addEventListener('click', () => setMenu(false)));
document.addEventListener('keydown', e => {
  if (e.key === 'Escape' && btn.getAttribute('aria-expanded') === 'true') { setMenu(false); btn.focus(); }
});

// Muncul saat digulir dan penanda menu aktif
const revealItems = document.querySelectorAll('.reveal');
if ('IntersectionObserver' in window && !reduceMotion) {
  const io = new IntersectionObserver(entries => entries.forEach(en => {
    if (en.isIntersecting) { en.target.classList.add('is-visible'); io.unobserve(en.target); }
  }), { threshold: 0, rootMargin: '0px 0px -60px 0px' });
  revealItems.forEach(el => io.observe(el));
} else {
  revealItems.forEach(el => el.classList.add('is-visible'));
}
if ('IntersectionObserver' in window) {
  const links = document.querySelectorAll('[data-nav]');
  const spy = new IntersectionObserver(entries => entries.forEach(en => {
    if (!en.isIntersecting) return;
    links.forEach(l => l.setAttribute('aria-current', String(l.hash === '#' + en.target.id)));
  }), { rootMargin: '-40% 0px -55% 0px' });
  document.querySelectorAll('main > section').forEach(s => spy.observe(s));
}

document.getElementById('year').textContent = new Date().getFullYear();
})();
