<?php require __DIR__.'/data.php'; function e($v){return htmlspecialchars($v,ENT_QUOTES);} ?>
<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e($name) ?> | Portfolio</title>
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;700&display=swap" rel="stylesheet">
<style>
:root{--bg:#060606;--ink:#f4f4f4;--soft:#a5a5a5;--card:#ffffff0a;--line:#ffffff2e}
:root.light{--bg:#eee;--ink:#0c0c0c;--soft:#555;--card:#ffffffb0;--line:#0000002e}
*{box-sizing:border-box;margin:0}html{scroll-behavior:smooth;scroll-padding-top:90px}
body{background:var(--bg);color:var(--ink);font:15px/1.7 Sora,sans-serif;overflow-x:hidden}
canvas{position:fixed;inset:0;z-index:-1}
a{color:inherit;text-decoration:none}p{color:var(--soft)}
header{position:sticky;top:12px;z-index:5;max-width:1140px;margin:12px auto;display:flex;flex-wrap:wrap;gap:16px;justify-content:space-between;align-items:center;padding:10px 26px;border:1px solid var(--line);border-radius:99px;background:color-mix(in srgb,var(--bg) 70%,transparent);backdrop-filter:blur(12px)}
nav{display:flex;gap:28px;flex-wrap:wrap}nav a:hover{text-decoration:underline;text-underline-offset:6px}
main{max-width:1140px;margin:auto;padding:0 20px}section{padding:70px 0;border-bottom:1px solid var(--line)}
h1{font-size:clamp(2.6rem,7vw,5.4rem);line-height:1.05;letter-spacing:-.04em}h1 span{color:transparent;-webkit-text-stroke:2px var(--ink)}
h2{font-size:2rem;margin-bottom:20px}h3{font-size:1rem}
small{display:block;letter-spacing:.2em;text-transform:uppercase;font-size:.7rem}small::before{content:"— "}
.hero{display:flex;flex-wrap:wrap-reverse;gap:40px;align-items:center;justify-content:space-between;min-height:80vh}
.orbit{position:relative;width:min(340px,100%);aspect-ratio:1;display:grid;place-items:center}
.orbit::before,.orbit::after{content:"";position:absolute;inset:0;border-radius:50%;border:2px solid var(--ink);box-shadow:0 0 40px var(--line)}
.orbit::after{inset:-22px;border:1px dashed var(--soft);animation:spin 30s linear infinite}
@keyframes spin{to{rotate:360deg}}
.face{width:88%;height:88%;border-radius:50%;overflow:hidden;display:grid;place-items:center;font-size:3rem;font-weight:700}
.face>*{grid-area:1/1}.face img{width:100%;height:100%;object-fit:cover;filter:grayscale(1) contrast(1.1)}
.btn,button{display:inline-block;font:inherit;cursor:pointer;padding:10px 24px;margin:20px 8px 0 0;border-radius:99px;border:1px solid var(--ink);background:none;color:var(--ink);transition:.25s}
.btn.solid,.btn:hover,button:hover,button.on{background:var(--ink);color:var(--bg)}
.grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(230px,1fr));gap:18px;margin-top:24px}
.card{position:relative;background:var(--card);border:1px solid var(--line);border-radius:14px;padding:18px;transition:.3s}
.card:hover{transform:translateY(-6px);border-color:var(--ink)}
.card::after{content:"";position:absolute;inset:0;border-radius:inherit;pointer-events:none;background:radial-gradient(180px at var(--x,-200px) var(--y,-200px),#ffffff24,transparent)}
.cert{padding:10px}.cert img{width:100%;aspect-ratio:1.414;object-fit:contain;background:#fff;border-radius:8px;display:block;filter:grayscale(1);transition:.4s}
.cert:hover img{filter:none}.cert p a,.more{text-decoration:underline}
[hidden]{display:none!important}
form{display:grid;gap:12px;max-width:560px}input,textarea{font:inherit;padding:12px;border-radius:10px;border:1px solid var(--line);background:var(--card);color:var(--ink)}
footer{text-align:center;padding:30px}
@media(prefers-reduced-motion:reduce){.orbit::after{animation:none}}
</style>
<style>
.scene{position:fixed;inset:0;z-index:-1;filter:blur(.6px)}.scene svg{width:100%;height:100%}
.scene::after{content:"";position:absolute;inset:0;background:radial-gradient(ellipse 30% 14% at 68% 38%,#fff3,transparent 70%),radial-gradient(ellipse 25% 18% at 4% 68%,#fff2,transparent 70%)}
:root.light .scene{filter:invert(1);opacity:.5}
nav b{margin-right:4px}
.hero{min-height:520px;flex-wrap:wrap;padding:20px 0 0}.hero>div:first-child{flex:1 1 440px}
h1{font-size:clamp(2.6rem,6vw,5rem)}h1 span{color:var(--soft);-webkit-text-stroke:0}
.orbit{width:min(420px,100%);align-self:flex-end;aspect-ratio:1;place-items:end center}
.orbit::before{inset:6% 8% 10%;border:4px solid #fff;box-shadow:0 0 40px #fff8,inset 0 0 30px #fff4}.orbit::after{display:none}
.orbit>*{grid-area:1/1}.mono{align-self:center;font-size:3rem;font-weight:700}
.orbit img{position:relative;width:100%;height:100%;object-fit:contain;object-position:bottom;filter:grayscale(1) contrast(1.15);-webkit-mask:linear-gradient(#000 80%,transparent);mask:linear-gradient(#000 80%,transparent)}
.orbit img.round{width:76%;height:76%;align-self:center;border-radius:50%;object-fit:cover;-webkit-mask:none;mask:none}
.split{display:grid;grid-template-columns:250px minmax(0,1fr);gap:30px;align-items:center;padding:36px 0}
.split h2{font-size:1.8rem;line-height:1.2}.split .grid{margin:0;grid-template-columns:repeat(auto-fill,minmax(190px,1fr))}
#about .grid{margin-top:14px;text-align:center}
#certs:not(.open) .cert:nth-child(n+5),#certs:not(.open) .filters{display:none}
#certs .filters button{margin:0 8px 14px 0}
#projects .card{padding-right:44px}#projects .card::before{content:"›";position:absolute;right:16px;top:40%;font-size:1.6rem}
form{max-width:none;grid-template-columns:1fr 1fr;border:1px solid var(--line);border-radius:16px;padding:16px;background:var(--card)}
form textarea,form button{grid-column:1/-1}form button{margin:0;background:var(--ink);color:var(--bg)}
@media(max-width:800px){.split{grid-template-columns:1fr}}
</style></head><body>
<div class="scene" aria-hidden="true"><svg viewBox="0 0 1600 900" preserveAspectRatio="xMidYMid slice"><defs><linearGradient id="g" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#777"/><stop offset=".6" stop-color="#1a1a1a"/><stop offset="1" stop-color="#000"/></linearGradient></defs><path fill="url(#g)" d="M0 900V560l60-50 40 30 55-90 45 80 70 40 40 90 110 70 60 170zM1600 900V520l-70 40-45-70-60 120-70 30-60 110-90 50-40 100z"/><path fill="none" stroke="#fff" stroke-opacity=".25" stroke-width="3" d="M0 150C200 140 170 370 420 330M0 830c120-60 220 10 340 70"/><path fill="#fff" fill-opacity=".08" d="M1280 300L1520 0h70L1330 320zM1380 330L1600 60v90L1420 360zM1350 720l250-120v50l-220 130 120 120h-50L1300 790z"/></svg></div>
<header><strong>GM.G</strong><nav><a href="#about"><b>⌂</b> About</a><a href="#certs"><b>♜</b> Certificates</a><a href="#projects"><b>‹/›</b> Projects</a><a href="#contact"><b>✉</b> Contact</a></nav><button id="theme" style="margin:0" aria-label="Switch light or dark">☀ / ☾</button></header>
<main>
<section class="hero">
 <div><small>IT student &amp; developer</small><h1>Glen Mark T. <span>Garcia</span></h1><p>IT student who likes making things that work.</p>
  <a class="btn solid" href="#certs">See my certificates ›</a><a class="btn" href="#projects">Explore projects ›</a></div>
 <div class="orbit"><span class="mono">GM.G</span><img src="assets/images/me.png" alt="<?= e($name) ?>" onerror="if(this.dataset.t){this.remove()}else{this.dataset.t=1;this.src='assets/images/me.jpg';this.className='round'}"></div>
</section>
<section id="about" class="split"><div><small>About me</small><h2>About Me</h2></div><div><p><?= e($about) ?></p>
 <div class="grid"><?php foreach($skills as $k=>$v): ?><div class="card"><h3><?= e($k) ?></h3><p><?= e($v) ?></p></div><?php endforeach ?></div></div></section>
<section id="certs" class="split"><div><small>Certificates</small><h2>My Certificates (<?= count($certs) ?>)</h2><p>Certifications and achievements.</p><button id="all">View All →</button></div><div>
 <div class="filters"><button class="on" data-f="All">All</button><button data-f="DICT-ITU">DICT-ITU</button><button data-f="Coursera">Coursera</button></div>
 <div class="grid"><?php foreach($certs as [$t,$d,$g,$img,$pdf,$ver]): ?>
  <article class="card cert" data-g="<?= e($g) ?>"><a href="<?= e($img) ?>" target="_blank"><img src="<?= e($img) ?>" alt="<?= e($t) ?>" loading="lazy"></a><h3><?= e($t) ?></h3><p><?= e($d) ?> · <a href="<?= e($pdf) ?>" target="_blank">PDF</a><?php if($ver): ?> · <a href="<?= e($ver) ?>" target="_blank" rel="noopener">Verify</a><?php endif ?></p></article>
 <?php endforeach ?></div></div></section>
<section id="projects" class="split"><div><small>Projects</small><h2>My Projects</h2><p>Projects I've worked on.</p></div><div><div class="grid"><?php foreach($projects as $p): ?><div class="card"><h3><?= e($p[0]) ?></h3><p><?= e($p[1]) ?></p><?php if(!empty($p[2])): ?><a class="more" href="<?= e($p[2]) ?>">Watch videos →</a><?php endif ?></div><?php endforeach ?></div></div></section>
<section id="contact" class="split"><div><small>Contact</small><h2>Get In Touch</h2><p>Feel free to reach out anytime.</p></div><div>
 <form id="form"><input name="name" placeholder="Your name" required><input name="subject" placeholder="Subject" required><textarea name="message" rows="4" placeholder="Message" required></textarea><button>Open in email app</button></form>
 <p style="margin-top:20px"><a href="mailto:<?= e($email) ?>"><?= e($email) ?></a><?php foreach($links as $k=>$u): if($u): ?> | <a href="<?= e($u) ?>" target="_blank" rel="noopener"><?= e($k) ?></a><?php endif; endforeach ?></p></div></section>
</main>
<footer>© <?= date('Y') ?> <?= e($name) ?></footer>
<script>
const $$=s=>document.querySelectorAll(s),root=document.documentElement;
if(localStorage.getItem('theme')==='light')root.classList.add('light');
document.getElementById('theme').onclick=()=>localStorage.setItem('theme',root.classList.toggle('light')?'light':'dark');
$$('.filters button').forEach(t=>t.onclick=()=>{$$('.filters button').forEach(x=>x.classList.toggle('on',x===t));$$('.cert').forEach(c=>c.hidden=t.dataset.f!=='All'&&c.dataset.g!==t.dataset.f)});
$$('.card').forEach(c=>c.onmousemove=e=>{const r=c.getBoundingClientRect();c.style.setProperty('--x',e.clientX-r.left+'px');c.style.setProperty('--y',e.clientY-r.top+'px')});
document.getElementById('all').onclick=e=>{const o=document.getElementById('certs').classList.toggle('open');e.target.textContent=o?'Show less ↑':'View All →';if(!o)document.querySelector('[data-f=All]').click()};
document.getElementById('form').onsubmit=e=>{e.preventDefault();const d=new FormData(e.target);location.href='mailto:<?= e($email) ?>?subject='+encodeURIComponent(d.get('subject'))+'&body='+encodeURIComponent(d.get('message')+'\n\nFrom: '+d.get('name'))};
</script>
<style>
.btn,button{display:inline-flex;align-items:center;justify-content:center;gap:12px;padding:10px 24px;border:1px solid var(--soft);border-radius:99px;font-weight:700;transition:.25s}
.btn.solid,form button{background:linear-gradient(180deg,#fff,#cfcfcf);border-color:#fff;color:#0a0a0a}
.btn:hover,button:hover{transform:translateY(-3px);box-shadow:0 8px 24px #fff3}
.btn:not(.solid):hover,button:not(form button):hover{background:var(--ink);color:var(--bg)}
#all{padding:6px 18px;margin-top:14px;font-size:.8rem}
#theme{width:74px;height:32px;padding:3px;gap:0;justify-content:space-between;background:#777}
#theme span{width:32px;height:24px;border-radius:99px;display:grid;place-items:center;color:#fff}
:root:not(.light) #theme span:last-child,:root.light #theme span:first-child{background:#000}
#projects a.more{display:inline-flex;margin-top:16px;padding:9px 20px;border-radius:99px;background:linear-gradient(180deg,#fff,#cfcfcf);color:#0a0a0a;font-weight:700;font-size:.85rem;text-decoration:none;transition:.25s}
#projects a.more:hover{transform:translateY(-3px);box-shadow:0 8px 24px #fff4}
:root.light #projects a.more{background:#0c0c0c;color:#fff}
</style>
<script>
document.getElementById('theme').innerHTML='<span>☀</span><span>☾</span>';
const hero=document.querySelectorAll('.hero .btn');
hero[0].textContent='♜  See my certificates  ›';
hero[1].textContent='‹/›  Explore projects  ›';
document.querySelector('form button').textContent='➤  Open in email app';
</script>
<style>
:root.light {
  --bg: #c9c7c2;
  --card: #d6d4cf;
  --ink: #151515;
  --soft: #3d3d3d;
  --line: #00000030;
}
:root.light .scene { opacity: .25; }
:root.light .orbit::before { border-color: #333; box-shadow: none; }
:root.light .btn.solid,
:root.light form button {
  background: #151515;
  border-color: #151515;
  color: #f1f1f1;
}
</style>
<style>
.scene { display: none; }
#bg { position: fixed; inset: 0; z-index: -1; }
body {
  background:
    radial-gradient(circle at 80% 20%, #ffffff1c, transparent 40%),
    radial-gradient(circle at 10% 90%, #ffffff12, transparent 40%),
    #060606;
  background-attachment: fixed;
}
:root.light body {
  background:
    linear-gradient(#00000012 1px, transparent 1px) 0 0 / 40px 40px,
    linear-gradient(90deg, #00000012 1px, transparent 1px) 0 0 / 40px 40px,
    #c9c7c2;
}
</style>

<script>
(() => {
  const cv = document.createElement('canvas');
  cv.id = 'bg';
  document.body.prepend(cv);
  const c = cv.getContext('2d');
  let nodes = [], packets = [];

  function build() {
    cv.width = innerWidth;
    cv.height = innerHeight;
    nodes = [];
    for (let x = 60; x < cv.width + 100; x += 170)
      for (let y = 40; y < cv.height + 100; y += 150)
        nodes.push({ x: x + Math.random() * 90 - 45, y: y + Math.random() * 90 - 45 });
    nodes.forEach(a => a.links = nodes
      .filter(b => b !== a)
      .sort((p, q) => Math.hypot(p.x - a.x, p.y - a.y) - Math.hypot(q.x - a.x, q.y - a.y))
      .slice(0, 3));
    packets = Array.from({ length: 18 }, () => {
      const from = nodes[Math.floor(Math.random() * nodes.length)];
      return { from, to: from.links[0], t: Math.random() };
    });
  }

  function draw() {
    const ink = document.documentElement.classList.contains('light') ? '0,0,0' : '255,255,255';
    c.clearRect(0, 0, cv.width, cv.height);
    c.strokeStyle = `rgba(${ink},.1)`;
    nodes.forEach(a => {
      a.links.forEach(b => {
        c.beginPath(); c.moveTo(a.x, a.y); c.lineTo(b.x, b.y); c.stroke();
      });
      c.beginPath(); c.arc(a.x, a.y, 5, 0, 7); c.stroke();
    });
    packets.forEach(p => {
      p.t += .006;
      if (p.t >= 1) {
        p.from = p.to;
        p.to = p.from.links[Math.floor(Math.random() * 3)];
        p.t = 0;
      }
      for (let i = 0; i < 8; i++) {
        const t = Math.max(p.t - i * .025, 0);
        c.fillStyle = `rgba(${ink},${.8 - i * .1})`;
        c.beginPath();
        c.arc(p.from.x + (p.to.x - p.from.x) * t, p.from.y + (p.to.y - p.from.y) * t, 3 - i * .3, 0, 7);
        c.fill();
      }
    });
    if (!matchMedia('(prefers-reduced-motion: reduce)').matches) requestAnimationFrame(draw);
  }

  addEventListener('resize', build);
  build();
  draw();
})();
</script>
<style>
#viewer {
  position: fixed;
  inset: 0;
  z-index: 20;
  display: grid;
  place-items: center;
  padding: 70px 20px 20px;
  background: #000d;
}
#viewer[hidden] { display: none; }
#viewer img { max-width: 100%; max-height: 85vh; border-radius: 10px; }
#viewer button {
  position: absolute;
  top: 16px;
  right: 20px;
  background: #fff;
  color: #000;
}
</style>

<div id="viewer" hidden>
  <button type="button">← Back to portfolio</button>
  <img alt="">
</div>

<script>
(() => {
  const viewer = document.getElementById('viewer');
  const big = viewer.querySelector('img');
  const close = () => viewer.hidden = true;

  document.querySelectorAll('.cert > a').forEach(link => {
    link.onclick = e => {
      e.preventDefault();
      big.src = link.href;
      big.alt = link.querySelector('img').alt;
      viewer.hidden = false;
    };
  });

  viewer.querySelector('button').onclick = close;
  viewer.onclick = e => { if (e.target === viewer) close(); };
  addEventListener('keydown', e => { if (e.key === 'Escape') close(); });
})();
</script>
</body></html>
