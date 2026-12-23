<?php require __DIR__.'/data.php'; function e($v){return htmlspecialchars($v,ENT_QUOTES);} ?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e($name) ?> | Portfolio</title>
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>
<body>
<header><strong>GM.G</strong><nav><a href="#about">About</a><a href="#certs">Certificates</a><a href="#projects">Projects</a><a href="#contact">Contact</a></nav><button id="theme">Light / Dark</button></header>
<main>
<section class="hero">
  <div><h1><?= e($name) ?></h1><p>IT student who likes making things that work.</p><a class="btn" href="#certs">See my certificates</a></div>
  <div class="photo">GM.G<img src="assets/images/me.jpg" alt="<?= e($name) ?>" onerror="this.remove()"></div>
</section>
<section id="about"><h2>About me</h2><p><?= e($about) ?></p>
  <div class="grid"><?php foreach($skills as $k=>$v): ?><div class="card pad"><h3><?= e($k) ?></h3><p><?= e($v) ?></p></div><?php endforeach ?></div></section>
<section id="certs"><h2>Certificates (<?= count($certs) ?>)</h2>
  <div class="filters"><button class="on" data-f="All">All</button><button data-f="DICT-ITU">DICT-ITU</button><button data-f="Coursera">Coursera</button></div>
  <div class="grid"><?php foreach($certs as [$t,$d,$g,$img,$pdf,$ver]): ?>
    <article class="card cert" data-g="<?= e($g) ?>"><a href="<?= e($img) ?>" target="_blank"><img src="<?= e($img) ?>" alt="<?= e($t) ?>" loading="lazy"></a>
    <div class="pad"><h3><?= e($t) ?></h3><p><?= e($d) ?></p><a href="<?= e($pdf) ?>" target="_blank">PDF</a><?php if($ver): ?> · <a href="<?= e($ver) ?>" target="_blank" rel="noopener">Verify</a><?php endif ?></div></article>
  <?php endforeach ?></div></section>
<section id="projects"><h2>Projects</h2><div class="grid"><?php foreach($projects as [$t,$d]): ?><div class="card pad"><h3><?= e($t) ?></h3><p><?= e($d) ?></p></div><?php endforeach ?></div></section>
<section id="contact"><h2>Contact</h2>
  <form id="form" data-to="<?= e($email) ?>">
    <input name="name" placeholder="Your name" required>
    <input name="subject" placeholder="Subject" required>
    <textarea name="message" rows="5" placeholder="Message" required></textarea>
    <button class="btn">Open in email app</button>
  </form>
  <p>Or write to <a href="mailto:<?= e($email) ?>"><?= e($email) ?></a></p>
  <p><?php foreach($links as $k=>$u): if($u): ?><a href="<?= e($u) ?>" target="_blank" rel="noopener"><?= e($k) ?></a> <?php endif; endforeach ?></p>
</section>
</main>
<footer>© <?= date('Y') ?> <?= e($name) ?></footer>
<script src="script.js"></script>
</body></html>
