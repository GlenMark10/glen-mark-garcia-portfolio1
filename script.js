// certificate filter
const tabs = document.querySelectorAll('.filters button');
tabs.forEach(t => t.onclick = () => {
  tabs.forEach(x => x.classList.toggle('on', x === t));
  document.querySelectorAll('.cert').forEach(c => c.hidden = t.dataset.f !== 'All' && c.dataset.g !== t.dataset.f);
});
// light / dark, remembered
const root = document.documentElement;
if (localStorage.getItem('theme') === 'light') root.classList.add('light');
document.getElementById('theme').onclick = () =>
  localStorage.setItem('theme', root.classList.toggle('light') ? 'light' : 'dark');
// contact form opens the visitor's email app
const form = document.getElementById('form');
form.onsubmit = e => {
  e.preventDefault();
  const d = new FormData(form);
  location.href = `mailto:${form.dataset.to}?subject=${encodeURIComponent(d.get('subject'))}&body=${encodeURIComponent(d.get('message') + '\n\nFrom: ' + d.get('name'))}`;
};

// fade sections in while scrolling
if ('IntersectionObserver' in window && !matchMedia('(prefers-reduced-motion: reduce)').matches) {
  const seen = new IntersectionObserver(list => list.forEach(x => {
    if (x.isIntersecting) { x.target.classList.remove('wait'); seen.unobserve(x.target); }
  }), { rootMargin: '0px 0px -60px' });
  document.querySelectorAll('main section:not(.hero)').forEach(s => { s.classList.add('wait'); seen.observe(s); });
}
