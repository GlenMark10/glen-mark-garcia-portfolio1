<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Routing AI Videos</title>
<link rel="stylesheet" href="style.css">
<style>
/* neon glow */
@property --angle{syntax:"<angle>";initial-value:0deg;inherits:false}
:root:not(.light){--bg:#0a0914;--card:#12101f}
.card{--n:#22d3ee;position:relative;border:2px solid transparent;border-radius:18px;
 background:linear-gradient(var(--card),var(--card)) padding-box,conic-gradient(from var(--angle),var(--n),#ffffff14 30%,var(--n) 55%,#ffffff14 80%,var(--n)) border-box;
 box-shadow:0 0 22px color-mix(in srgb,var(--n) 40%,transparent);animation:spin 5s linear infinite}
.card:nth-child(3n+2){--n:#ff2d75}.card:nth-child(3n){--n:#a855f7}
.card:hover{transform:translateY(-10px);border-color:transparent;box-shadow:0 0 45px color-mix(in srgb,var(--n) 70%,transparent)}
@keyframes spin{to{--angle:360deg}}
.cert::before{content:attr(data-g);position:absolute;top:10px;left:10px;z-index:1;padding:2px 10px;border-radius:99px;background:var(--n);color:#0a0914;font-size:.65rem;font-weight:700}
.cert>a{display:block;padding:40px 14px 14px;background:radial-gradient(circle,color-mix(in srgb,var(--n) 35%,transparent),transparent 75%)}
.cert img{border-radius:8px}
.btn,button,.pad a{display:inline-block;margin-top:6px;padding:8px 22px;border:0;border-radius:10px;background:linear-gradient(90deg,#06b6d4,#8b5cf6,#ec4899);color:#fff;font-weight:700;text-decoration:none;box-shadow:0 4px 18px #8b5cf688;transition:.25s}
.btn:hover,button:hover,.pad a:hover{transform:translateY(-3px);filter:brightness(1.2)}
.filters button:not(.on){background:transparent;color:var(--ink);border:1px solid var(--a);box-shadow:none}
</style>
</head>
<body>
<main>
<section>
  <a href="index.php#projects">← Back to portfolio</a>
  <h1>Routing AI Videos</h1>
  <?php foreach (['chapter' => 'By Chapter', 'slide' => 'By Slide'] as $folder => $heading):
      $files = glob(__DIR__ . "/assets/videos/$folder/*.mp4");
      natsort($files); ?>
    <h2><?= $heading ?></h2>
    <div class="grid">
      <?php foreach ($files as $file): $name = basename($file); ?>
        <div class="card">
          <video controls preload="metadata" style="width:100%;display:block"
                 src="assets/videos/<?= $folder ?>/<?= rawurlencode($name) ?>"></video>
          <div class="pad"><h3><?= htmlspecialchars(str_replace('_', ' ', basename($name, '.mp4'))) ?></h3></div>
        </div>
      <?php endforeach ?>
    </div>
  <?php endforeach ?>
</section>
</main>
<style>.player{position:relative}.play{position:absolute;top:50%;left:50%;translate:-50% -50%;width:58px;height:58px;font-size:22px;cursor:pointer}.play[hidden]{display:none}section>a{display:inline-block;padding:8px 22px;margin-bottom:16px;font-weight:700;text-decoration:none}</style>
<script>
if(localStorage.getItem('theme')==='light')document.documentElement.classList.add('light');
document.querySelectorAll('video').forEach(video=>{
  const box=document.createElement('div');box.className='player';video.before(box);box.append(video);
  const play=document.createElement('button');play.className='play';play.textContent='▶';play.setAttribute('aria-label','Play video');box.append(play);
  video.controls=false;
  play.onclick=()=>video.play();
  video.onplay=()=>{play.hidden=true;video.controls=true;video.classList.add('playing');};
});
</script>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;1,400&family=Courier+Prime:wght@400;700&display=swap" rel="stylesheet">
<style>
/* vintage photograph theme */
:root,:root:not(.light){--bg:#1c1611;--card:#2a2119;--ink:#f1e3c8;--soft:#bfa988;--a:#d9a866;--b:#b9794a;--line:#d9a86640}
:root.light{--bg:#eadfc6;--card:#fbf5e6;--ink:#33261a;--soft:#6e5a43;--a:#8a4f24;--b:#6b3a1c;--line:#8a4f2440}
body{font-family:'Courier Prime',monospace;background:var(--bg)}
body::before{animation:none;inset:0;background:radial-gradient(ellipse at center,transparent 45%,#0007)}
body::after{content:"";position:fixed;inset:0;z-index:9;pointer-events:none;opacity:.12;background:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='160' height='160'%3E%3Cfilter id='n'%3E%3CfeTurbulence baseFrequency='.8'/%3E%3C/filter%3E%3Crect width='160' height='160' filter='url(%23n)'/%3E%3C/svg%3E")}
h1,h2,header strong{font-family:'Playfair Display',serif}
h1{background:none;color:var(--ink);letter-spacing:-.01em}
h2{font-style:italic;font-weight:400;border-bottom:1px solid var(--line);margin-top:24px}
header{border-radius:4px}
.card{background:var(--card);border:1px solid var(--line);border-radius:3px;padding:10px;animation:none;box-shadow:0 8px 24px #0006}
.card:nth-child(n){--n:var(--a)}
.card:nth-child(odd){rotate:-.6deg}.card:nth-child(even){rotate:.6deg}
.card:hover{rotate:0deg;border-color:var(--a);box-shadow:0 16px 36px #0008}
.card.pad{padding:22px}
.cert>a{background:none;padding:0}
.cert img,.cert img:hover,video{border-radius:0}
.cert img,video,.photo img{filter:sepia(.75) contrast(1.05);transition:filter .4s}
.cert:hover img,.photo:hover img,video.playing{filter:none}
.cert::before{border-radius:0;color:var(--bg);top:16px;left:16px}
.photo{border-radius:4px;padding:12px 12px 44px;background:#f6eedb;color:#33261a;aspect-ratio:4/5;rotate:-3deg;box-shadow:0 18px 40px #0009;animation:none}
.photo img{border-radius:0;min-height:0}
.btn,button,.pad a,.play,section>a,.filters button.on{background:var(--a);color:var(--bg);border:1px solid var(--a);border-radius:3px;box-shadow:3px 3px 0 var(--b);filter:none}
.btn:hover,button:hover,.pad a:hover,section>a:hover{box-shadow:5px 5px 0 var(--b)}
.filters button:not(.on){background:transparent;color:var(--ink);box-shadow:none}
.play{border-radius:50%;border:3px solid #f6eedb}.play:hover{box-shadow:0 0 0 6px #f6eedb55}
input,textarea{border-radius:2px}
</style>
<style>
:root,:root:not(.light){--bg:#060606;--card:#121212;--ink:#f4f4f4;--soft:#a5a5a5;--a:#f4f4f4;--b:#777;--line:#ffffff2e}
:root.light{--bg:#eee;--card:#fff;--ink:#0c0c0c;--soft:#555;--a:#0c0c0c;--b:#777;--line:#0000002e}
body,h1,h2{font-family:Sora,sans-serif}body::after{display:none}h2{font-style:normal;font-weight:700}
.card{rotate:0deg!important;border-radius:14px}video{filter:grayscale(1)}video.playing{filter:none}
</style><style>
section>a{display:inline-block;padding:10px 24px;border:1px solid #fff;border-radius:99px;background:linear-gradient(180deg,#fff,#cfcfcf);color:#0a0a0a;font-weight:700;text-decoration:none;box-shadow:none;transition:.25s}
section>a:hover{transform:translateY(-3px);box-shadow:0 8px 24px #fff4}
:root.light section>a{background:#0c0c0c;border-color:#0c0c0c;color:#fff}
.play{border:2px solid #fff;border-radius:50%;background:#000a;color:#fff;box-shadow:0 0 24px #fff6}
.play:hover{background:#fff;color:#000;box-shadow:0 0 36px #fff9}
</style>
<style>
* { box-sizing: border-box; margin: 0; }
body { color: var(--ink); line-height: 1.7; }
main { max-width: 1140px; margin: auto; padding: 0 24px; }
section { padding: 40px 0; }
h1 { font-size: clamp(2.4rem, 6vw, 4rem); margin: 20px 0; }
h2 { color: var(--ink); margin: 32px 0 0; padding-bottom: 8px; }
h3 { font-size: .95rem; }
.grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
  gap: 20px;
  margin-top: 20px;
}
.card {
  background: var(--card);
  border: 1px solid var(--line);
  border-radius: 14px;
  padding: 10px;
  overflow: hidden;
}
.pad { padding: 12px 8px 6px; }
video { display: block; width: 100%; aspect-ratio: 16 / 9; object-fit: contain; background: #000; }
.player { position: relative; }
.play {
  position: absolute;
  top: 50%;
  left: 50%;
  translate: -50% -50%;
  width: 56px;
  height: 56px;
  cursor: pointer;
}
.play[hidden] { display: none; }
</style>
<style>
#bg { position: fixed; inset: 0; z-index: -1; }
body::before, body::after { display: none; }
body {
  background:
    radial-gradient(circle at 80% 20%, #ffffff1c, transparent 40%),
    radial-gradient(circle at 10% 90%, #ffffff12, transparent 40%),
    #060606;
  background-attachment: fixed;
}
:root.light {
  --bg: #c9c7c2; --card: #d6d4cf; --ink: #151515;
  --soft: #3d3d3d; --line: #00000030;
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
</body>
</html>
