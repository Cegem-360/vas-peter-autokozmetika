<!DOCTYPE html>
<html lang="hu">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
@php
    $defaultTitle = 'Referenciák: kerámia bevonat és polírozás | Vas Péter Autókozmetika';
    $defaultDescription = 'Több mint 80 fotó elkészült munkáinkról: kerámia bevonat, fényezéskorrekció, polírozás és belső autókozmetika Kispesten, Budapest XIX. kerületében.';
@endphp
<title>{{ $metaTitle ?? $defaultTitle }}</title>
<meta name="description" content="{{ $metaDescription ?? $defaultDescription }}">
<meta name="google-site-verification" content="{{ $googleSearchConsoleMeta ?: 'YgFVA1JnsFJyJN-GoM4-xWPl4jUU7BAVz3TipP-CmBg' }}">
@include('partials.seo-head', ['extraSchemas' => [[
    '@context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Főoldal', 'item' => route('home')],
        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Munkáink', 'item' => route('munkaink')],
    ],
]]])
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500&family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;1,300;1,400&family=Montserrat:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
*,*::before,*::after{margin:0;padding:0;box-sizing:border-box}
:root{
  --bg-primary:#0a0a0a;
  --bg-secondary:#111111;
  --bg-card:#161616;
  --gold:#c9a96e;
  --gold-light:#e2cc9c;
  --gold-dark:#a07d3f;
  --text-primary:#f0ece4;
  --text-secondary:#9a958c;
  --text-muted:#5a564f;
  --border:#2a2724;
  --font-display:'Playfair Display',serif;
  --font-body:'Cormorant Garamond',serif;
  --font-sans:'Montserrat',sans-serif;
}
html{scroll-behavior:smooth;font-size:16px}
body{background:var(--bg-primary);color:var(--text-primary);font-family:var(--font-body);line-height:1.7;overflow-x:hidden}

::-webkit-scrollbar{width:6px}
::-webkit-scrollbar-track{background:var(--bg-primary)}
::-webkit-scrollbar-thumb{background:var(--gold-dark);border-radius:3px}

body::before{
  content:'';position:fixed;inset:0;z-index:9999;pointer-events:none;opacity:.03;
  background-image:url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)'/%3E%3C/svg%3E");
}

.container{max-width:1200px;margin:0 auto;padding:0 2rem}
.gold{color:var(--gold)}

/* Navigation */
.navbar{
  position:fixed;top:0;left:0;right:0;z-index:1000;
  background:rgba(10,10,10,.92);backdrop-filter:blur(20px);
  padding:.8rem 0;border-bottom:1px solid rgba(201,169,110,.1);
}
.nav-inner{
  display:flex;align-items:center;justify-content:space-between;
  max-width:1200px;margin:0 auto;padding:0 2rem;
}
.nav-logo{
  font-family:var(--font-display);font-size:1.1rem;font-weight:500;
  color:var(--gold);text-decoration:none;letter-spacing:.15em;text-transform:uppercase;
}
.nav-logo span{color:var(--text-primary);font-weight:400;letter-spacing:.05em;display:block;font-size:.65rem;text-transform:uppercase;font-family:var(--font-sans);margin-top:2px}
.nav-links{display:flex;gap:2.5rem;list-style:none;align-items:center}
.nav-links a{
  color:var(--text-secondary);text-decoration:none;font-family:var(--font-sans);
  font-size:.7rem;letter-spacing:.2em;text-transform:uppercase;font-weight:500;
  transition:color .3s;position:relative;
}
.nav-links a::after{
  content:'';position:absolute;bottom:-4px;left:0;width:0;height:1px;
  background:var(--gold);transition:width .4s cubic-bezier(.4,0,.2,1);
}
.nav-links a:hover{color:var(--gold)}
.nav-links a:hover::after{width:100%}
.nav-cta{
  padding:.6rem 1.8rem;border:1px solid var(--gold);color:var(--gold)!important;
  font-family:var(--font-sans)!important;font-size:.65rem!important;letter-spacing:.25em!important;
  transition:all .4s!important;
}
.nav-cta:hover{background:var(--gold);color:var(--bg-primary)!important}
.nav-cta::after{display:none!important}

.menu-toggle{display:none;background:none;border:none;cursor:pointer;padding:.5rem}
.menu-toggle span{display:block;width:24px;height:1.5px;background:var(--gold);margin:5px 0;transition:all .3s}

@media(max-width:768px){
  .menu-toggle{display:block}
  .nav-links{
    position:fixed;top:0;right:-100%;width:70%;height:100vh;
    flex-direction:column;justify-content:center;align-items:center;
    background:rgba(10,10,10,.98);backdrop-filter:blur(30px);
    transition:right .5s cubic-bezier(.4,0,.2,1);gap:2rem;
  }
  .nav-links.open{right:0}
}

/* Page header */
.page-header{
  padding:10rem 0 4rem;text-align:center;
  background:
    radial-gradient(ellipse 80% 60% at 50% 40%, rgba(201,169,110,.06) 0%, transparent 60%),
    var(--bg-primary);
}
.page-header-overline{
  font-family:var(--font-sans);font-size:.6rem;letter-spacing:.4em;text-transform:uppercase;
  color:var(--gold);display:block;margin-bottom:1rem;
}
.page-header h1{
  font-family:var(--font-display);font-size:clamp(2rem,4vw,3.2rem);font-weight:400;
  line-height:1.2;margin-bottom:1rem;
}
.page-header p{
  font-size:1.15rem;color:var(--text-secondary);max-width:600px;margin:0 auto;font-weight:300;
}
.page-header .back-link{
  display:inline-flex;align-items:center;gap:.5rem;margin-top:2rem;
  font-family:var(--font-sans);font-size:.7rem;letter-spacing:.15em;text-transform:uppercase;
  color:var(--text-muted);text-decoration:none;transition:color .3s;
}
.page-header .back-link:hover{color:var(--gold)}

/* Gallery */
.gallery-section{padding:4rem 0 7rem}
.gallery-category{margin-bottom:4rem}
.gallery-category-title{
  font-family:var(--font-display);font-size:1.6rem;font-weight:400;
  margin-bottom:2rem;padding-bottom:1rem;border-bottom:1px solid var(--border);
}
.gallery-grid{
  display:grid;grid-template-columns:repeat(3,1fr);gap:4px;
}
.gallery-grid a{
  position:relative;display:block;overflow:hidden;aspect-ratio:4/3;
}
.gallery-grid a img{
  width:100%;height:100%;object-fit:cover;
  transition:transform .6s cubic-bezier(.4,0,.2,1),filter .6s;
  filter:brightness(.85);
}
.gallery-grid a:hover img{transform:scale(1.05);filter:brightness(1)}
.gallery-grid a::after{
  content:'';position:absolute;inset:0;
  background:linear-gradient(180deg,transparent 50%,rgba(10,10,10,.6));
  pointer-events:none;opacity:1;transition:opacity .4s;
}
.gallery-grid a:hover::after{opacity:0}

@media(max-width:768px){
  .gallery-grid{grid-template-columns:repeat(2,1fr)}
}

/* Lightbox */
.lightbox-overlay{
  display:none;position:fixed;inset:0;z-index:10000;
  background:rgba(10,10,10,.95);backdrop-filter:blur(20px);
  align-items:center;justify-content:center;cursor:pointer;
}
.lightbox-overlay.active{display:flex}
.lightbox-overlay img{
  max-width:90vw;max-height:85vh;object-fit:contain;
  border:1px solid rgba(201,169,110,.15);
}
.lightbox-close{
  position:absolute;top:2rem;right:2rem;background:none;border:none;
  color:var(--gold);font-size:2rem;cursor:pointer;z-index:10001;
  font-family:var(--font-sans);transition:transform .3s;
}
.lightbox-close:hover{transform:rotate(90deg)}
.lightbox-nav{
  position:absolute;top:50%;transform:translateY(-50%);
  background:none;border:1px solid rgba(201,169,110,.3);
  color:var(--gold);width:48px;height:48px;font-size:1.2rem;
  cursor:pointer;display:flex;align-items:center;justify-content:center;
  transition:all .3s;
}
.lightbox-nav:hover{background:rgba(201,169,110,.1);border-color:var(--gold)}
.lightbox-prev{left:2rem}
.lightbox-next{right:2rem}

@media(max-width:768px){
  .lightbox-nav{width:36px;height:36px;font-size:1rem}
  .lightbox-prev{left:.5rem}
  .lightbox-next{right:.5rem}
}

/* CTA Section */
.cta-section{
  padding:5rem 0;text-align:center;background:var(--bg-secondary);
  border-top:1px solid var(--border);border-bottom:1px solid var(--border);
}
.cta-section h2{
  font-family:var(--font-display);font-size:clamp(1.5rem,3vw,2.2rem);font-weight:400;
  margin-bottom:1rem;
}
.cta-section p{
  font-size:1.1rem;color:var(--text-secondary);max-width:500px;margin:0 auto 2rem;font-weight:300;
}
.btn-primary{
  display:inline-block;padding:.9rem 3rem;background:var(--gold);color:var(--bg-primary);
  font-family:var(--font-sans);font-size:.7rem;letter-spacing:.25em;text-transform:uppercase;
  text-decoration:none;font-weight:600;transition:all .4s;border:none;cursor:pointer;
}
.btn-primary:hover{background:var(--gold-light);transform:translateY(-2px);box-shadow:0 10px 40px rgba(201,169,110,.2)}

/* Footer */
.footer{
  border-top:1px solid var(--border);padding:3rem 0;text-align:center;
}
.footer-logo{
  font-family:var(--font-display);font-size:1rem;color:var(--gold);
  letter-spacing:.15em;margin-bottom:1.5rem;
}
.footer p{font-family:var(--font-sans);font-size:.85rem;color:var(--text-muted);letter-spacing:.1em}
.footer a{color:var(--text-muted);text-decoration:none;transition:color .3s}
.footer a:hover{color:var(--gold)}
.footer-credit{display:inline-flex;align-items:center;gap:.6rem}
.footer-credit img{height:28px;width:auto;opacity:.6;transition:opacity .3s;vertical-align:middle}
.footer-credit:hover img{opacity:.9}

/* Animations */
.reveal{opacity:0;transform:translateY(40px);transition:all .8s cubic-bezier(.4,0,.2,1)}
.reveal.visible{opacity:1;transform:translateY(0)}
.reveal-delay-1{transition-delay:.15s}
.reveal-delay-2{transition-delay:.3s}
.footer-nap{margin-bottom:.8rem}
.footer-nap a{color:inherit;text-decoration:none}
</style>
@if(!empty($gaTrackingId))
<script async src="https://www.googletagmanager.com/gtag/js?id={{ $gaTrackingId }}"></script>
<script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config','{{ $gaTrackingId }}');</script>
@endif
@if(!empty($facebookPixelId))
<script>!function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,document,'script','https://connect.facebook.net/en_US/fbevents.js');fbq('init','{{ $facebookPixelId }}');fbq('track','PageView');</script>
@endif
{!! $customHeadScripts ?? '' !!}
</head>
<body>
{!! $customBodyScripts ?? '' !!}

<!-- Navigation -->
<nav class="navbar">
  <div class="nav-inner">
    <a href="{{ url('/') }}" class="nav-logo">Vas Péter<span>Prémium Autókozmetika</span></a>
    <ul class="nav-links" id="navLinks">
      <li><a href="{{ url('/') }}#szolgaltatasok">Szolgáltatások</a></li>
      <li><a href="{{ url('/') }}#referenciak">Referenciák</a></li>
      <li><a href="{{ url('/') }}#velemenyek">Vélemények</a></li>
      <li><a href="{{ url('/') }}#kapcsolat" class="nav-cta">Időpontfoglalás</a></li>
    </ul>
    <button class="menu-toggle" id="menuToggle" aria-label="Menü">
      <span></span><span></span><span></span>
    </button>
  </div>
</nav>

<!-- Page Header -->
<header class="page-header">
  <div class="container">
    <span class="page-header-overline">Referenciák</span>
    <h1>Összes <span class="gold">munkánk</span></h1>
    <p>Válogatás a kerámia bevonat és egyéb prémium autókozmetikai munkáinkból.</p>
    <a href="{{ url('/') }}#referenciak" class="back-link">&#8592; Vissza a főoldalra</a>
  </div>
</header>

<!-- Gallery -->
<section class="gallery-section">
  <div class="container">
    <div class="gallery-category">
      <h2 class="gallery-category-title reveal">Kerámia bevonat <span class="gold">referenciák</span></h2>
      <div class="gallery-grid">
        @for($i = 1; $i <= 9; $i++)
        <a href="{{ asset('images/references/keramia-bevonat-' . $i . '.webp') }}" class="reveal lightbox-trigger">
          <img src="{{ asset('images/references/keramia-bevonat-' . $i . '.webp') }}" alt="Kerámia bevonat referencia – Vas Péter Prémium Autókozmetika, Budapest ({{ $i }})" width="1600" height="1200" loading="lazy" decoding="async">
        </a>
        @endfor
      </div>
    </div>

    <div class="gallery-category">
      <h2 class="gallery-category-title reveal">További <span class="gold">munkáink</span></h2>
      <div class="gallery-grid">
        @for($i = 1; $i <= 76; $i++)
        <a href="{{ asset('images/references/tovabbi-munka-' . $i . '.webp') }}" class="reveal lightbox-trigger">
          <img src="{{ asset('images/references/tovabbi-munka-' . $i . '.webp') }}" alt="Autókozmetikai referencia munka – Vas Péter Prémium Autókozmetika, Budapest ({{ $i }})" width="1024" height="768" loading="lazy" decoding="async">
        </a>
        @endfor
      </div>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="cta-section">
  <div class="container reveal">
    <h2>Tetszik amit lát?</h2>
    <p>Foglaljon időpontot, és az Ön autója is ilyen állapotban ragyoghat.</p>
    <a href="tel:+36705585353" class="btn-primary">Időpontot kérek</a>
  </div>
</section>

<!-- Lightbox -->
<div class="lightbox-overlay" id="lightbox">
  <button class="lightbox-close" aria-label="Bezárás">&times;</button>
  <button class="lightbox-nav lightbox-prev" aria-label="Előző">&#8249;</button>
  <img src="" alt="Referencia kép">
  <button class="lightbox-nav lightbox-next" aria-label="Következő">&#8250;</button>
</div>

<!-- Footer -->
<footer class="footer">
  <div class="container">
    <div class="footer-logo">Vas Péter — Prémium Autókozmetika</div>
    <p class="footer-nap">1194 Budapest (Kispest), Sólyom köz 2. &nbsp;|&nbsp; <a href="tel:+36705585353">+36 70 558 5353</a> &nbsp;|&nbsp; Kizárólag előzetes időpont-egyeztetéssel</p>
    <p>Minden jog fenntartva &copy; {{ date('Y') }} &nbsp;|&nbsp; Weboldalt készítette: <a href="https://cegem360.hu" target="_blank" rel="noopener" class="footer-credit"><img src="{{ asset('images/cegem360-logo.png') }}" alt="Cégem 360"> Cégem 360 Kft.</a></p>
  </div>
</footer>

<script>
// Mobile menu
const menuToggle = document.getElementById('menuToggle');
const navLinks = document.getElementById('navLinks');
menuToggle.addEventListener('click', () => navLinks.classList.toggle('open'));
navLinks.querySelectorAll('a').forEach(a => a.addEventListener('click', () => navLinks.classList.remove('open')));

// Scroll reveal
const reveals = document.querySelectorAll('.reveal');
const observer = new IntersectionObserver((entries) => {
  entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('visible'); observer.unobserve(e.target); }});
}, { threshold: 0.15, rootMargin: '0px 0px -50px 0px' });
reveals.forEach(el => observer.observe(el));

// Lightbox
const lightbox = document.getElementById('lightbox');
const lightboxImg = lightbox.querySelector('img');
const triggers = document.querySelectorAll('.lightbox-trigger');
let currentIndex = 0;
const images = Array.from(triggers).map(t => t.href);

triggers.forEach((trigger, i) => {
  trigger.addEventListener('click', e => {
    e.preventDefault();
    currentIndex = i;
    lightboxImg.src = images[currentIndex];
    lightbox.classList.add('active');
    document.body.style.overflow = 'hidden';
  });
});

lightbox.querySelector('.lightbox-close').addEventListener('click', () => {
  lightbox.classList.remove('active');
  document.body.style.overflow = '';
});

lightbox.querySelector('.lightbox-prev').addEventListener('click', e => {
  e.stopPropagation();
  currentIndex = (currentIndex - 1 + images.length) % images.length;
  lightboxImg.src = images[currentIndex];
});

lightbox.querySelector('.lightbox-next').addEventListener('click', e => {
  e.stopPropagation();
  currentIndex = (currentIndex + 1) % images.length;
  lightboxImg.src = images[currentIndex];
});

lightbox.addEventListener('click', e => {
  if (e.target === lightbox) {
    lightbox.classList.remove('active');
    document.body.style.overflow = '';
  }
});

document.addEventListener('keydown', e => {
  if (!lightbox.classList.contains('active')) return;
  if (e.key === 'Escape') { lightbox.classList.remove('active'); document.body.style.overflow = ''; }
  if (e.key === 'ArrowLeft') { currentIndex = (currentIndex - 1 + images.length) % images.length; lightboxImg.src = images[currentIndex]; }
  if (e.key === 'ArrowRight') { currentIndex = (currentIndex + 1) % images.length; lightboxImg.src = images[currentIndex]; }
});
</script>
</body>
</html>
