<!DOCTYPE html>
<html lang="hu">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
@php
    $defaultTitle = 'Autókozmetika Kispest, Budapest XIX. – Kerámia bevonat | Vas Péter';
    $faqs = [
        'Hol található az autókozmetika?' => 'Műhelyünk Kispesten, az 1194 Budapest, Sólyom köz 2. szám alatt található, a XIX. kerületben. Pestszentlőrincről, Wekerletelepről, a XVIII. és a XX. kerületből is néhány perc alatt elérhető.',
        'Mennyibe kerül a kerámia bevonat?' => 'Az ár az autó méretétől, a fényezés állapotától és a szükséges előkészítéstől (fényezéskorrekció, polírozás) függ. Pontos árat telefonos egyeztetés vagy személyes felmérés alapján adunk.',
        'Mi a különbség a fényezéskorrekció és a kerámia bevonat között?' => 'A fényezéskorrekció gépi polírozással eltávolítja a karcokat, örvénynyomokat és az oxidációt, így visszaadja a gyári fényt. A kerámia bevonat ezt a felújított felületet védi tartósan az időjárás és a szennyeződések ellen, és megkönnyíti a tisztítást.',
        'Kell előre időpontot foglalni?' => 'Igen, kizárólag előre egyeztetett időpontban dolgozunk, hogy minden autóra teljes figyelmet fordíthassunk. Időpontot a +36 70 558 5353-as telefonszámon foglalhat.',
        'Mit tartalmaz a komplett prémium kezelés?' => 'Külső és belső mélytisztítást, fényezéskorrekciót és védőbevonatot egyben, valamint a belső tér, a motortér és a felnik részletes tisztítását igény szerint.',
    ];
    $faqSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => collect($faqs)->map(fn (string $answer, string $question): array => [
            '@type' => 'Question',
            'name' => $question,
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => $answer],
        ])->values()->all(),
    ];
    $defaultDescription = 'Prémium autókozmetika Kispesten (Budapest XIX.): kerámia bevonat, fényezéskorrekció, gépi polírozás, belső kozmetika és bőrápolás. 30 év tapasztalat, 5.0 Google értékelés.';
@endphp
<title>{{ $metaTitle ?? $defaultTitle }}</title>
<meta name="description" content="{{ $metaDescription ?? $defaultDescription }}">
<meta name="google-site-verification" content="{{ $googleSearchConsoleMeta ?: 'YgFVA1JnsFJyJN-GoM4-xWPl4jUU7BAVz3TipP-CmBg' }}">
@include('partials.seo-head', ['extraSchemas' => [$faqSchema]])
<link rel="preload" as="image" href="{{ asset('images/homepage/hero-banner.webp') }}" fetchpriority="high">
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

/* Scrollbar */
::-webkit-scrollbar{width:6px}
::-webkit-scrollbar-track{background:var(--bg-primary)}
::-webkit-scrollbar-thumb{background:var(--gold-dark);border-radius:3px}

/* Utility */
.container{max-width:1200px;margin:0 auto;padding:0 2rem}
.section-pad{padding:7rem 0}
.gold{color:var(--gold)}
.text-center{text-align:center}

/* Grain overlay */
body::before{
  content:'';position:fixed;inset:0;z-index:9999;pointer-events:none;
  opacity:.03;
  background-image:url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)'/%3E%3C/svg%3E");
}

/* ══════════ NAVIGATION ══════════ */
.navbar{
  position:fixed;top:0;left:0;right:0;z-index:1000;
  padding:1.5rem 0;
  transition:all .5s cubic-bezier(.4,0,.2,1);
}
.navbar.scrolled{
  background:rgba(10,10,10,.92);
  backdrop-filter:blur(20px);
  padding:.8rem 0;
  border-bottom:1px solid rgba(201,169,110,.1);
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

/* Mobile menu */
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

/* ══════════ HERO ══════════ */
.hero{
  min-height:100vh;display:flex;align-items:center;justify-content:center;
  position:relative;overflow:hidden;
}
.hero-bg{
  position:absolute;inset:0;
  background:
    radial-gradient(ellipse 80% 60% at 20% 50%, rgba(201,169,110,.08) 0%, transparent 60%),
    radial-gradient(ellipse 60% 80% at 80% 30%, rgba(201,169,110,.06) 0%, transparent 50%),
    linear-gradient(180deg, rgba(10,10,10,.82) 0%, rgba(10,10,10,.7) 50%, rgba(10,10,10,.85) 100%);
}
.hero-bg-img{
  position:absolute;inset:0;z-index:-1;
  background:url('{{ asset("images/homepage/hero-banner.webp") }}') center/cover no-repeat;
  filter:brightness(.35) saturate(.8);
}
.hero-line{
  position:absolute;top:0;bottom:0;width:1px;background:linear-gradient(180deg,transparent,rgba(201,169,110,.15),transparent);
}
.hero-line:nth-child(1){left:20%}
.hero-line:nth-child(2){left:50%}
.hero-line:nth-child(3){left:80%}

.hero-content{
  position:relative;z-index:2;text-align:center;
  max-width:900px;padding:0 2rem;
}
.hero-badge{
  display:inline-flex;align-items:center;gap:.8rem;
  font-family:var(--font-sans);font-size:.6rem;letter-spacing:.4em;text-transform:uppercase;
  color:var(--gold);margin-bottom:3rem;
  opacity:0;animation:fadeUp 1s .3s forwards;
}
.hero-badge::before,.hero-badge::after{content:'';width:40px;height:1px;background:var(--gold)}

.hero-title{
  font-family:var(--font-display);font-size:clamp(2.5rem,6vw,5rem);
  font-weight:400;line-height:1.1;margin-bottom:1rem;
  opacity:0;animation:fadeUp 1.2s .5s forwards;
}
.hero-title em{font-style:italic;color:var(--gold);font-weight:500}

.hero-subtitle{
  font-family:var(--font-body);font-size:clamp(1.1rem,2vw,1.5rem);
  color:var(--text-secondary);font-weight:300;font-style:italic;
  margin-bottom:3rem;
  opacity:0;animation:fadeUp 1s .8s forwards;
}

.hero-actions{
  display:flex;gap:1.5rem;justify-content:center;flex-wrap:wrap;
  opacity:0;animation:fadeUp 1s 1.1s forwards;
}
.btn-primary{
  padding:.9rem 3rem;background:var(--gold);color:var(--bg-primary);
  font-family:var(--font-sans);font-size:.7rem;letter-spacing:.25em;text-transform:uppercase;
  text-decoration:none;font-weight:600;transition:all .4s;border:none;cursor:pointer;
}
.btn-primary:hover{background:var(--gold-light);transform:translateY(-2px);box-shadow:0 10px 40px rgba(201,169,110,.2)}
.btn-secondary{
  padding:.9rem 3rem;border:1px solid var(--border);color:var(--text-primary);
  font-family:var(--font-sans);font-size:.7rem;letter-spacing:.25em;text-transform:uppercase;
  text-decoration:none;font-weight:500;transition:all .4s;
}
.btn-secondary:hover{border-color:var(--gold);color:var(--gold)}

.hero-scroll{
  position:absolute;bottom:3rem;left:50%;transform:translateX(-50%);
  display:flex;flex-direction:column;align-items:center;gap:.8rem;
  color:var(--text-muted);font-family:var(--font-sans);font-size:.55rem;
  letter-spacing:.3em;text-transform:uppercase;text-decoration:none;
  opacity:0;animation:fadeUp 1s 1.5s forwards;
}
.hero-scroll .scroll-line{width:1px;height:40px;background:linear-gradient(180deg,var(--gold),transparent);animation:scrollPulse 2s infinite}

@keyframes fadeUp{from{opacity:0;transform:translateY(30px)}to{opacity:1;transform:translateY(0)}}
@keyframes scrollPulse{0%,100%{opacity:.3}50%{opacity:1}}

/* ══════════ PHILOSOPHY ══════════ */
.philosophy{position:relative;overflow:hidden}
.philosophy-grid{
  display:grid;grid-template-columns:1fr 1px 1fr;gap:4rem;align-items:center;
}
.philosophy-divider{
  width:1px;height:100%;background:linear-gradient(180deg,transparent,var(--gold),transparent);
  min-height:300px;
}
.philosophy-text h2{
  font-family:var(--font-display);font-size:clamp(1.8rem,3.5vw,2.8rem);
  font-weight:400;line-height:1.3;margin-bottom:2rem;
}
.philosophy-text p{
  font-size:1.2rem;color:var(--text-secondary);margin-bottom:1.5rem;font-weight:300;
}
.philosophy-quote{
  font-family:var(--font-display);font-size:1.4rem;font-style:italic;
  color:var(--gold);line-height:1.6;padding:2rem 0;
  border-top:1px solid var(--border);border-bottom:1px solid var(--border);
}
.philosophy-quote cite{
  display:block;font-family:var(--font-sans);font-size:.65rem;font-style:normal;
  letter-spacing:.2em;text-transform:uppercase;color:var(--text-muted);margin-top:1rem;
}
.philosophy-stats{display:flex;gap:3rem;margin-top:3rem}
.stat{text-align:center}
.stat-number{
  font-family:var(--font-display);font-size:3rem;color:var(--gold);font-weight:500;
  line-height:1;display:block;
}
.stat-label{
  font-family:var(--font-sans);font-size:.6rem;letter-spacing:.2em;text-transform:uppercase;
  color:var(--text-muted);margin-top:.5rem;display:block;
}

.philosophy-image{
  position:relative;overflow:hidden;margin-bottom:2rem;
  border:1px solid var(--border);
}
.philosophy-image img{
  width:100%;height:300px;object-fit:cover;display:block;
  filter:brightness(.9);transition:filter .6s;
}
.philosophy-image:hover img{filter:brightness(1)}
.philosophy-image::after{
  content:'';position:absolute;inset:0;
  background:linear-gradient(180deg,transparent 60%,rgba(10,10,10,.4));
  pointer-events:none;
}

@media(max-width:768px){
  .philosophy-grid{grid-template-columns:1fr;gap:2rem}
  .philosophy-divider{display:none}
  .philosophy-stats{gap:2rem}
}

/* ══════════ SHOWCASE ══════════ */
.showcase{
  display:grid;grid-template-columns:repeat(3,1fr);gap:4px;
  padding:0;overflow:hidden;
}
.showcase-item{
  position:relative;overflow:hidden;aspect-ratio:16/9;
}
.showcase-item img{
  width:100%;height:100%;object-fit:cover;
  filter:brightness(.7);transition:all .8s cubic-bezier(.4,0,.2,1);
}
.showcase-item:hover img{filter:brightness(.9);transform:scale(1.03)}
.showcase-item .showcase-label{
  position:absolute;bottom:1.5rem;left:1.5rem;z-index:2;
  font-family:var(--font-sans);font-size:.55rem;letter-spacing:.2em;text-transform:uppercase;
  color:var(--gold);background:rgba(10,10,10,.7);backdrop-filter:blur(10px);
  padding:.4rem 1rem;border:1px solid rgba(201,169,110,.2);
}

@media(max-width:768px){
  .showcase{grid-template-columns:1fr}
  .showcase-item{aspect-ratio:21/9}
}

/* ══════════ SERVICES ══════════ */
.services{background:var(--bg-secondary)}
.section-header{text-align:center;margin-bottom:5rem}
.section-overline{
  font-family:var(--font-sans);font-size:.6rem;letter-spacing:.4em;text-transform:uppercase;
  color:var(--gold);display:block;margin-bottom:1rem;
}
.section-title{
  font-family:var(--font-display);font-size:clamp(2rem,4vw,3rem);font-weight:400;line-height:1.2;
}
.section-desc{
  font-size:1.15rem;color:var(--text-secondary);max-width:600px;margin:1.5rem auto 0;font-weight:300;
}

.services-grid{
  display:grid;grid-template-columns:repeat(auto-fit,minmax(320px,1fr));gap:2px;
}
.service-card{
  background:var(--bg-card);padding:3rem;position:relative;overflow:hidden;
  transition:all .5s cubic-bezier(.4,0,.2,1);cursor:default;
}
.service-card::before{
  content:'';position:absolute;top:0;left:0;width:100%;height:2px;
  background:linear-gradient(90deg,transparent,var(--gold),transparent);
  transform:scaleX(0);transition:transform .6s;
}
.service-card:hover::before{transform:scaleX(1)}
.service-card:hover{background:#1a1917}

.service-number{
  font-family:var(--font-display);font-size:4rem;font-weight:300;
  color:rgba(201,169,110,.08);position:absolute;top:1rem;right:2rem;line-height:1;
}
.service-icon{
  width:48px;height:48px;border:1px solid var(--gold);border-radius:50%;
  display:flex;align-items:center;justify-content:center;margin-bottom:2rem;
  color:var(--gold);font-size:1.2rem;
}
.service-card h3{
  font-family:var(--font-display);font-size:1.5rem;font-weight:500;margin-bottom:1rem;
}
.service-card p{
  color:var(--text-secondary);font-size:1.05rem;line-height:1.8;font-weight:300;
}
.service-tag{
  display:inline-block;margin-top:1.5rem;font-family:var(--font-sans);
  font-size:.55rem;letter-spacing:.2em;text-transform:uppercase;
  color:var(--gold);border:1px solid rgba(201,169,110,.3);padding:.4rem 1rem;
}

/* ══════════ EXPERIENCE ══════════ */
.experience{position:relative;overflow:hidden}
.experience-bg{
  position:absolute;inset:0;z-index:0;
  background:url('{{ asset("images/homepage/lexus-interior.webp") }}') center/cover no-repeat;
  filter:brightness(.12) saturate(.6);
}
.experience .container{position:relative;z-index:1}
.experience-content{
  max-width:800px;margin:0 auto;text-align:center;
}
.experience-content h2{
  font-family:var(--font-display);font-size:clamp(2rem,4vw,3rem);font-weight:400;
  margin-bottom:2rem;line-height:1.3;
}
.experience-content p{
  font-size:1.2rem;color:var(--text-secondary);margin-bottom:2rem;font-weight:300;line-height:1.9;
}

.experience-pillars{
  display:grid;grid-template-columns:repeat(3,1fr);gap:3rem;margin-top:4rem;
}
.pillar{
  text-align:center;padding:2.5rem 1.5rem;
  border:1px solid var(--border);
  transition:all .4s;position:relative;
}
.pillar:hover{border-color:var(--gold);transform:translateY(-5px)}
.pillar::before{
  content:'';position:absolute;top:-1px;left:50%;transform:translateX(-50%);
  width:40px;height:1px;background:var(--gold);
}
.pillar-icon{font-size:2rem;margin-bottom:1.5rem;display:block}
.pillar h4{
  font-family:var(--font-display);font-size:1.15rem;font-weight:500;margin-bottom:.8rem;
}
.pillar p{font-size:.95rem;color:var(--text-secondary);font-weight:300}

@media(max-width:768px){.experience-pillars{grid-template-columns:1fr}}

/* ══════════ TESTIMONIALS ══════════ */
.testimonials{background:var(--bg-secondary);position:relative;overflow:hidden}
.testimonials::before{
  content:'\201C';position:absolute;top:2rem;left:5%;
  font-family:var(--font-display);font-size:20rem;color:rgba(201,169,110,.03);line-height:1;
}
.testimonial-grid{
  display:grid;grid-template-columns:repeat(auto-fit,minmax(340px,1fr));gap:2rem;
}
.testimonial-card{
  padding:2.5rem;border:1px solid var(--border);position:relative;
  transition:all .4s;
}
.testimonial-card:hover{border-color:rgba(201,169,110,.3)}
.testimonial-stars{color:var(--gold);font-size:.9rem;margin-bottom:1.5rem;letter-spacing:4px}
.testimonial-card blockquote{
  font-family:var(--font-body);font-size:1.1rem;font-style:italic;
  color:var(--text-secondary);line-height:1.8;margin-bottom:1.5rem;font-weight:300;
}
.testimonial-author{
  font-family:var(--font-sans);font-size:.65rem;letter-spacing:.15em;text-transform:uppercase;
  color:var(--text-muted);
}
.testimonial-source{
  font-family:var(--font-sans);font-size:.55rem;color:var(--text-muted);margin-top:.3rem;
  display:flex;align-items:center;gap:.4rem;
}

/* ══════════ PRICING ══════════ */
.pricing{position:relative}
.pricing-box{
  max-width:800px;margin:0 auto;text-align:center;
  border:1px solid var(--border);padding:4rem 3rem;position:relative;
}
.pricing-box::before,.pricing-box::after{
  content:'';position:absolute;width:60px;height:60px;border-color:var(--gold);
}
.pricing-box::before{top:-1px;left:-1px;border-top:1px solid;border-left:1px solid}
.pricing-box::after{bottom:-1px;right:-1px;border-bottom:1px solid;border-right:1px solid}

.pricing-box h2{
  font-family:var(--font-display);font-size:clamp(1.8rem,3vw,2.5rem);font-weight:400;
  margin-bottom:1.5rem;
}
.pricing-box p{
  font-size:1.15rem;color:var(--text-secondary);max-width:550px;margin:0 auto 2rem;
  font-weight:300;line-height:1.8;
}
.pricing-note{
  font-family:var(--font-sans);font-size:.7rem;letter-spacing:.1em;
  color:var(--gold);background:rgba(201,169,110,.05);
  padding:1rem 2rem;display:inline-block;margin-top:1rem;
}
.pricing-cta{margin-top:2.5rem}

.contact-detail-text small{display:block;font-family:var(--font-sans);font-size:.7rem;color:var(--text-muted);margin-top:.2rem}
.footer-nap{margin-bottom:.8rem}
.footer-nap a{color:inherit;text-decoration:none}
/* ══════════ FAQ ══════════ */
.faq-list{max-width:800px;margin:0 auto}
.faq-item{border-bottom:1px solid var(--border)}
.faq-item summary{
  list-style:none;cursor:pointer;padding:1.5rem 2.5rem 1.5rem 0;position:relative;
  font-family:var(--font-display);font-size:1.25rem;font-weight:400;color:var(--text-primary);
}
.faq-item summary::-webkit-details-marker{display:none}
.faq-item summary::after{content:'+';position:absolute;right:0;top:1.3rem;color:var(--gold);font-size:1.5rem;transition:transform .3s}
.faq-item[open] summary::after{transform:rotate(45deg)}
.faq-item p{font-size:1.15rem;color:var(--text-secondary);font-weight:300;line-height:1.8;padding:0 0 1.5rem}

/* ══════════ CONTACT ══════════ */
.contact{background:var(--bg-secondary)}
.contact-grid{
  display:grid;grid-template-columns:1fr 1px 1fr;gap:4rem;align-items:start;
}
.contact-divider{
  width:1px;height:100%;min-height:250px;
  background:linear-gradient(180deg,transparent,var(--gold),transparent);
}
.contact-info h2{
  font-family:var(--font-display);font-size:clamp(1.8rem,3vw,2.5rem);font-weight:400;
  margin-bottom:1rem;
}
.contact-info>p{
  font-size:1.1rem;color:var(--text-secondary);margin-bottom:2.5rem;font-weight:300;
}
.contact-detail{
  display:flex;align-items:flex-start;gap:1.2rem;margin-bottom:2rem;
}
.contact-detail-icon{
  width:40px;height:40px;border:1px solid var(--border);display:flex;
  align-items:center;justify-content:center;color:var(--gold);font-size:.9rem;flex-shrink:0;
}
.contact-detail-text{font-size:1rem}
.contact-detail-text span{display:block;font-family:var(--font-sans);font-size:.6rem;letter-spacing:.15em;text-transform:uppercase;color:var(--text-muted);margin-bottom:.3rem}
.contact-detail-text a{color:var(--text-primary);text-decoration:none;transition:color .3s}
.contact-detail-text a:hover{color:var(--gold)}

.contact-right h3{
  font-family:var(--font-display);font-size:1.6rem;font-weight:400;margin-bottom:1rem;
}
.contact-right p{
  font-size:1.05rem;color:var(--text-secondary);margin-bottom:2rem;font-weight:300;line-height:1.8;
}
.contact-hours{border:1px solid var(--border);padding:2rem}
.contact-hours h4{
  font-family:var(--font-sans);font-size:.65rem;letter-spacing:.2em;text-transform:uppercase;
  color:var(--gold);margin-bottom:1.2rem;
}
.contact-hours p{font-size:.95rem;color:var(--text-secondary);margin-bottom:.5rem;font-weight:300}
.contact-image{
  position:relative;overflow:hidden;margin-top:2rem;
  border:1px solid var(--border);
}
.contact-image img{
  width:100%;height:220px;object-fit:cover;display:block;
  filter:brightness(.85);transition:filter .6s;
}
.contact-image:hover img{filter:brightness(1)}
.contact-image::after{
  content:'';position:absolute;inset:0;
  background:linear-gradient(180deg,transparent 50%,rgba(10,10,10,.4));
  pointer-events:none;
}

@media(max-width:768px){
  .contact-grid{grid-template-columns:1fr;gap:3rem}
  .contact-divider{display:none}
}

/* ══════════ FOOTER ══════════ */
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

/* ══════════ REFERENCES ══════════ */
.references{position:relative;overflow:hidden}
.references-gallery{
  display:grid;grid-template-columns:repeat(3,1fr);gap:4px;margin-top:3rem;
}
.references-gallery a{
  position:relative;display:block;overflow:hidden;aspect-ratio:4/3;
}
.references-gallery a img{
  width:100%;height:100%;object-fit:cover;
  transition:transform .6s cubic-bezier(.4,0,.2,1),filter .6s;
  filter:brightness(.85);
}
.references-gallery a:hover img{transform:scale(1.05);filter:brightness(1)}
.references-gallery a::after{
  content:'';position:absolute;inset:0;
  background:linear-gradient(180deg,transparent 50%,rgba(10,10,10,.6));
  pointer-events:none;opacity:1;transition:opacity .4s;
}
.references-gallery a:hover::after{opacity:0}
.references-cta{text-align:center;margin-top:3rem}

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
  .references-gallery{grid-template-columns:repeat(2,1fr)}
  .lightbox-nav{width:36px;height:36px;font-size:1rem}
  .lightbox-prev{left:.5rem}
  .lightbox-next{right:.5rem}
}

/* ══════════ ANIMATIONS ══════════ */
.reveal{opacity:0;transform:translateY(40px);transition:all .8s cubic-bezier(.4,0,.2,1)}
.reveal.visible{opacity:1;transform:translateY(0)}
.reveal-delay-1{transition-delay:.15s}
.reveal-delay-2{transition-delay:.3s}
.reveal-delay-3{transition-delay:.45s}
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
<nav class="navbar" id="navbar">
  <div class="nav-inner">
    <a href="{{ url('/') }}" class="nav-logo">Vas Péter<span>Prémium Autókozmetika</span></a>
    <ul class="nav-links" id="navLinks">
      <li><a href="#filozofia">Filozófia</a></li>
      <li><a href="#szolgaltatasok">Szolgáltatások</a></li>
      <li><a href="#referenciak">Referenciák</a></li>
      <li><a href="#velemenyek">Vélemények</a></li>
      <li><a href="#arak">Árak</a></li>
      <li><a href="#gyik">GYIK</a></li>
      <li><a href="#kapcsolat" class="nav-cta">Időpontfoglalás</a></li>
    </ul>
    <button class="menu-toggle" id="menuToggle" aria-label="Menü">
      <span></span><span></span><span></span>
    </button>
  </div>
</nav>

<!-- Hero -->
<section class="hero">
  <div class="hero-bg">
    <div class="hero-bg-img"></div>
    <div class="hero-line"></div>
    <div class="hero-line"></div>
    <div class="hero-line"></div>
  </div>
  <div class="hero-content">
    <h1 class="hero-badge">Prémium autókozmetika Kispesten · 30 éve</h1>
    <p class="hero-title">A tökéletesség<br>nem <em>véletlenül</em> születik</p>
    <p class="hero-subtitle">Ahol a szaktudás, a figyelem és a szenvedély találkozik — ott kezdődik a prémium.</p>
    <div class="hero-actions">
      <a href="tel:+36705585353" class="btn-primary">Időpontot kérek</a>
      <a href="#szolgaltatasok" class="btn-secondary">Szolgáltatások</a>
    </div>
  </div>
  <a href="#filozofia" class="hero-scroll">
    <span>Fedezze fel</span>
    <span class="scroll-line"></span>
  </a>
</section>

<!-- Philosophy -->
<section class="philosophy section-pad" id="filozofia">
  <div class="container">
    <div class="philosophy-grid">
      <div class="philosophy-text reveal">
        <h2>Egyedi munka.<br>Kizárólag <span class="gold">minőség.</span></h2>
        <p>Nálunk nem a mennyiség számít — minden egyes autó személyes figyelmet, gondosságot és szakértelmet kap. Nem futószalagon dolgozunk: az Ön autója az egyetlen, amire koncentrálunk.</p>
        <p>Amikor beül a kocsijába, többet fog érezni, mint egy átlagos tisztítás után. Benne van a 30 év tapasztalata, a részletekre való odafigyelés és a szakma iránti mély tisztelet.</p>
        <div class="philosophy-stats">
          <div class="stat">
            <span class="stat-number">30+</span>
            <span class="stat-label">Év tapasztalat</span>
          </div>
          <div class="stat">
            <span class="stat-number">5.0</span>
            <span class="stat-label">Google értékelés</span>
          </div>
          <div class="stat">
            <span class="stat-number">100%</span>
            <span class="stat-label">Elégedettség</span>
          </div>
        </div>
      </div>
      <div class="philosophy-divider"></div>
      <div class="reveal reveal-delay-2">
        <div class="philosophy-image">
          <img src="{{ asset('images/homepage/luxury-leather-interior.webp') }}" alt="Prémium bőr belső felújítás" width="1600" height="1200" loading="lazy" decoding="async">
        </div>
        <div class="philosophy-quote">
          „A szolgáltatásért kell fizetni — az élmény az ajándék. A minőségért elkérjük az árat, és minden forintot visszaadunk a munkánkban."
          <cite>Vas Péter — Alapító</cite>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Showcase Strip -->
<div class="showcase">
  <div class="showcase-item">
    <img src="{{ asset('images/homepage/audi-sq7-exterior.webp') }}" alt="Audi SQ7 kerámia bevonat" width="1600" height="1200" loading="lazy" decoding="async">
    <span class="showcase-label">Külső védelem</span>
  </div>
  <div class="showcase-item">
    <img src="{{ asset('images/homepage/bmw-x1-exterior.webp') }}" alt="BMW X1 fényezéskorrekció" width="1600" height="1200" loading="lazy" decoding="async">
    <span class="showcase-label">Fényezéskorrekció</span>
  </div>
  <div class="showcase-item">
    <img src="{{ asset('images/homepage/porsche-interior.webp') }}" alt="Porsche Cayenne belső kozmetika" width="1600" height="1200" loading="lazy" decoding="async">
    <span class="showcase-label">Belső kozmetika</span>
  </div>
</div>

<!-- Services -->
<section class="services section-pad" id="szolgaltatasok">
  <div class="container">
    <div class="section-header reveal">
      <span class="section-overline">Szolgáltatásaink</span>
      <h2 class="section-title">A prémium részletei</h2>
      <p class="section-desc">Minden szolgáltatásunk a tökéletesség jegyében készül — kizárólag prémium anyagokkal és csúcskategóriás technológiával.</p>
    </div>
    <div class="services-grid">
      <div class="service-card reveal">
        <span class="service-number">01</span>
        <div class="service-icon">&#9670;</div>
        <h3>Kerámia bevonat</h3>
        <p>A legmagasabb szintű, tartós védelem a fényezésnek. A csúcskategóriás kerámia és kristálybevonat extrém ragyogást biztosít, védelmet nyújt az időjárás ellen, és megkönnyíti az autó tisztítását — évekig.</p>
        <span class="service-tag">Tartós védelem</span>
      </div>
      <div class="service-card reveal reveal-delay-1">
        <span class="service-number">02</span>
        <div class="service-icon">&#9670;</div>
        <h3>Fényezéskorrekció és polírozás</h3>
        <p>Gépi polírozással eltüntetjük a karcokat, örvénynyomokat és oxidációt. Visszaadjuk a fényezés gyári ragyogását — mintha most gurult volna le a szalonból.</p>
        <span class="service-tag">Gyári fény visszaállítás</span>
      </div>
      <div class="service-card reveal reveal-delay-2">
        <span class="service-number">03</span>
        <div class="service-icon">&#9670;</div>
        <h3>Belső autókozmetika és bőrápolás</h3>
        <p>Részletes mélytisztítás minden szegletben. A belső tér szalonállapotúvá válik: kárpitok, bőrülések, műszerfal, ajtóbélések, szellőzők — minden apró részlet tökéletes lesz.</p>
        <span class="service-tag">Szalonállapot</span>
      </div>
      <div class="service-card reveal">
        <span class="service-number">04</span>
        <div class="service-icon">&#9670;</div>
        <h3>Motortér tisztítás</h3>
        <p>Biztonságos és alapos tisztítás a motorháztető alatt. Professzionális módszerekkel eltávolítjuk a lerakódásokat, miközben megóvjuk az érzékeny alkatrészeket.</p>
        <span class="service-tag">Professzionális gondozás</span>
      </div>
      <div class="service-card reveal reveal-delay-1">
        <span class="service-number">05</span>
        <div class="service-icon">&#9670;</div>
        <h3>Felni és kerékagy tisztítás</h3>
        <p>Makulátlan felnik és kerékkagylók, fékportól és szennyeződéstől mentesen. Speciális vegyszerekkel és eszközökkel a legkisebb zugot is megtisztítjuk.</p>
        <span class="service-tag">Részletekbe menő</span>
      </div>
      <div class="service-card reveal reveal-delay-2">
        <span class="service-number">06</span>
        <div class="service-icon">&#9670;</div>
        <h3>Komplett prémium kezelés</h3>
        <p>A teljes csomag: külső-belső mélytisztítás, fényezéskorrekció és védőbevonat egyben. Autója úgy távozik, mint egy remekbe szabott alkotás.</p>
        <span class="service-tag">A teljes élmény</span>
      </div>
    </div>
  </div>
</section>

<!-- References -->
<section class="references section-pad" id="referenciak">
  <div class="container">
    <div class="section-header reveal">
      <span class="section-overline">Referenciáink</span>
      <h2 class="section-title">Kerámia bevonat <span class="gold">munkáink</span></h2>
      <p class="section-desc">Néhány válogatás legutóbbi kerámia bevonat munkáinkból — az eredmény minden esetben magáért beszél.</p>
    </div>
    <div class="references-gallery">
      <a href="{{ asset('images/references/keramia-bevonat-1.webp') }}" class="reveal lightbox-trigger">
        <img src="{{ asset('images/references/keramia-bevonat-1.webp') }}" alt="Kerámia bevonat autóra – Kispest, Budapest XIX. referencia 1" width="1600" height="1200" loading="lazy" decoding="async">
      </a>
      <a href="{{ asset('images/references/keramia-bevonat-2.webp') }}" class="reveal reveal-delay-1 lightbox-trigger">
        <img src="{{ asset('images/references/keramia-bevonat-2.webp') }}" alt="Kerámia bevonat autóra – Kispest, Budapest XIX. referencia 2" width="1600" height="1200" loading="lazy" decoding="async">
      </a>
      <a href="{{ asset('images/references/keramia-bevonat-3.webp') }}" class="reveal reveal-delay-2 lightbox-trigger">
        <img src="{{ asset('images/references/keramia-bevonat-3.webp') }}" alt="Kerámia bevonat autóra – Kispest, Budapest XIX. referencia 3" width="1600" height="1200" loading="lazy" decoding="async">
      </a>
      <a href="{{ asset('images/references/keramia-bevonat-4.webp') }}" class="reveal lightbox-trigger">
        <img src="{{ asset('images/references/keramia-bevonat-4.webp') }}" alt="Kerámia bevonat autóra – Kispest, Budapest XIX. referencia 4" width="1600" height="1200" loading="lazy" decoding="async">
      </a>
      <a href="{{ asset('images/references/keramia-bevonat-5.webp') }}" class="reveal reveal-delay-1 lightbox-trigger">
        <img src="{{ asset('images/references/keramia-bevonat-5.webp') }}" alt="Kerámia bevonat autóra – Kispest, Budapest XIX. referencia 5" width="1600" height="1200" loading="lazy" decoding="async">
      </a>
      <a href="{{ asset('images/references/keramia-bevonat-6.webp') }}" class="reveal reveal-delay-2 lightbox-trigger">
        <img src="{{ asset('images/references/keramia-bevonat-6.webp') }}" alt="Kerámia bevonat autóra – Kispest, Budapest XIX. referencia 6" width="1600" height="1200" loading="lazy" decoding="async">
      </a>
    </div>
    <div class="references-cta reveal">
      <a href="{{ route('munkaink') }}" class="btn-secondary">Összes munkánk megtekintése &nbsp;&#8594;</a>
    </div>
  </div>
</section>

<!-- Lightbox -->
<div class="lightbox-overlay" id="lightbox">
  <button class="lightbox-close" aria-label="Bezárás">&times;</button>
  <button class="lightbox-nav lightbox-prev" aria-label="Előző">&#8249;</button>
  <img src="" alt="Referencia kép">
  <button class="lightbox-nav lightbox-next" aria-label="Következő">&#8250;</button>
</div>

<!-- Experience -->
<section class="experience section-pad">
  <div class="experience-bg"></div>
  <div class="container">
    <div class="experience-content reveal">
      <span class="section-overline">Miért mi?</span>
      <h2>Több, mint autómosás.<br>Ez egy <span class="gold">élmény.</span></h2>
      <p>Nálunk nem egyszerűen kitisztítjuk az autóját. Mi visszaadjuk azt az érzést, amit akkor érzett, amikor először ült bele. A különbség a részletekben rejlik — és mi a részleteket imádjuk.</p>
    </div>
    <div class="experience-pillars">
      <div class="pillar reveal">
        <span class="pillar-icon">&#10022;</span>
        <h4>Szaktudás</h4>
        <p>30 év alatt elsajátított minden trükk és fortély. Tudjuk, hogyan kell az Ön autóját tökéletesen kezelni.</p>
      </div>
      <div class="pillar reveal reveal-delay-1">
        <span class="pillar-icon">&#10022;</span>
        <h4>Figyelem</h4>
        <p>Egyedi munka, személyes odafigyeléssel. Minden autó más, és mi ehhez igazítjuk a megközelítésünket.</p>
      </div>
      <div class="pillar reveal reveal-delay-2">
        <span class="pillar-icon">&#10022;</span>
        <h4>Szenvedély</h4>
        <p>Ez nem pusztán munkavégzés — ez hivatás. A szakma iránti szeretetünk látszik minden befejezett munkán.</p>
      </div>
    </div>
  </div>
</section>

<!-- Testimonials -->
<section class="testimonials section-pad" id="velemenyek">
  <div class="container">
    <div class="section-header reveal">
      <span class="section-overline">Ügyfeleink mondták</span>
      <h2 class="section-title">Az eredmény önmagáért beszél</h2>
    </div>
    <div class="testimonial-grid">
      <div class="testimonial-card reveal">
        <div class="testimonial-stars">&#9733; &#9733; &#9733; &#9733; &#9733;</div>
        <blockquote>„Bejártam a világot autósként, és Vas Péter munkaetikája, hozzáértése példátlan Európában. Szalon állapot fölött minőséget kaptam távozásomkor."</blockquote>
        <div class="testimonial-author">Sándor D.</div>
        <div class="testimonial-source">&#9679; Google vélemény</div>
      </div>
      <div class="testimonial-card reveal reveal-delay-1">
        <div class="testimonial-stars">&#9733; &#9733; &#9733; &#9733; &#9733;</div>
        <blockquote>„Egyszerűen bámulatos munka. Álmomban sem sejtettem, hogy ennyire jó lesz az autó állapota. Nagy odafigyeléssel, gondossággal minden részletet megcsinált."</blockquote>
        <div class="testimonial-author">Tivadar H.</div>
        <div class="testimonial-source">&#9679; Google vélemény</div>
      </div>
      <div class="testimonial-card reveal reveal-delay-2">
        <div class="testimonial-stars">&#9733; &#9733; &#9733; &#9733; &#9733;</div>
        <blockquote>„Annyira gyönyörű lett a kis autónk, mintha új lenne! Mindenki dicséri! Mégis úgy ragyog, mint új korában. Mindenkinek szívből ajánljuk!"</blockquote>
        <div class="testimonial-author">Andrea Sz.</div>
        <div class="testimonial-source">&#9679; Google vélemény</div>
      </div>
    </div>
  </div>
</section>

<!-- Pricing -->
<section class="pricing section-pad" id="arak">
  <div class="container">
    <div class="pricing-box reveal">
      <span class="section-overline">Árazás</span>
      <h2>A minőségnek <span class="gold">ára</span> van</h2>
      <p>Középmagas árkategóriában dolgozunk, mert a prémium minőség prémium anyagokat, eszközöket és odafigyelést igényel. Minden forintot visszaadunk a szolgáltatásunkban — ezt garantáljuk.</p>
      <div class="pricing-note">
        Pontos árat telefonos egyeztetés vagy személyes felmérés alapján adunk — mert minden autó egyedi, és mi is egyedi megoldást kínálunk.
      </div>
      <div class="pricing-cta">
        <a href="tel:+36705585353" class="btn-primary">Árajánlatot kérek</a>
      </div>
    </div>
  </div>
</section>

<!-- FAQ -->
<section class="faq section-pad" id="gyik">
  <div class="container">
    <div class="section-header reveal">
      <span class="section-overline">Gyakori kérdések</span>
      <h2 class="section-title">Kerámia bevonat és autókozmetika <span class="gold">Kispesten</span></h2>
    </div>
    <div class="faq-list reveal">
      @foreach($faqs as $question => $answer)
      <details class="faq-item">
        <summary>{{ $question }}</summary>
        <p>{{ $answer }}</p>
      </details>
      @endforeach
    </div>
  </div>
</section>

<!-- Contact -->
<section class="contact section-pad" id="kapcsolat">
  <div class="container">
    <div class="contact-grid">
      <div class="contact-info reveal">
        <span class="section-overline">Kapcsolat</span>
        <h2>Foglaljon időpontot</h2>
        <p>Kizárólag előre egyeztetett időpontban dolgozunk, hogy minden ügyfelünkre a legnagyobb figyelmet fordíthassuk.</p>

        <div class="contact-detail">
          <div class="contact-detail-icon">&#9742;</div>
          <div class="contact-detail-text">
            <span>Telefon</span>
            <a href="tel:+36705585353">+36 70 558 5353</a>
          </div>
        </div>
        <div class="contact-detail">
          <div class="contact-detail-icon">&#9993;</div>
          <div class="contact-detail-text">
            <span>E-mail</span>
            <a href="mailto:info@vasautokozmetika.hu">info@vasautokozmetika.hu</a>
          </div>
        </div>
        <div class="contact-detail">
          <div class="contact-detail-icon">&#9678;</div>
          <div class="contact-detail-text">
            <span>Cím</span>
            <a href="https://www.google.com/maps/search/?api=1&query=1194+Budapest+S%C3%B3lyom+k%C3%B6z+2." target="_blank" rel="noopener">1194 Budapest, Sólyom köz 2.</a>
            <small>Kispest, XIX. kerület</small>
          </div>
        </div>
      </div>
      <div class="contact-divider"></div>
      <div class="contact-right reveal reveal-delay-2">
        <h3>Miért érdemes <span class="gold">minket</span> választani?</h3>
        <p>Mert nálunk nem kapja meg ugyanazt, amit máshol. Kapja meg azt, amit máshol nem tud megkapni: a valódi prémium élményt, 30 év tudásával és szenvedélyével.</p>
        <div class="contact-hours">
          <h4>Fontos tudnivaló</h4>
          <p>Kizárólag előzetes időpont-egyeztetéssel dolgozunk.</p>
          <p>Hívjon bizalommal, és találjuk meg a legmegfelelőbb időpontot az Ön autója számára.</p>
        </div>
        <div class="contact-image">
          <img src="{{ asset('images/homepage/engine-bay.webp') }}" alt="Professzionális motortér tisztítás" width="1600" height="1200" loading="lazy" decoding="async">
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Footer -->
<footer class="footer">
  <div class="container">
    <div class="footer-logo">Vas Péter — Prémium Autókozmetika</div>
    <p class="footer-nap">1194 Budapest (Kispest), Sólyom köz 2. &nbsp;|&nbsp; <a href="tel:+36705585353">+36 70 558 5353</a> &nbsp;|&nbsp; Kizárólag előzetes időpont-egyeztetéssel</p>
    <p>Minden jog fenntartva &copy; {{ date('Y') }} &nbsp;|&nbsp; Weboldalt készítette: <a href="https://cegem360.hu" target="_blank" rel="noopener" class="footer-credit"><img src="{{ asset('images/cegem360-logo.png') }}" alt="Cégem 360"> Cégem 360 Kft.</a></p>
  </div>
</footer>

<script>
// Navbar scroll
const navbar = document.getElementById('navbar');
window.addEventListener('scroll', () => {
  navbar.classList.toggle('scrolled', window.scrollY > 60);
});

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

// Smooth scroll
document.querySelectorAll('a[href^="#"]').forEach(a => {
  a.addEventListener('click', e => {
    e.preventDefault();
    const t = document.querySelector(a.getAttribute('href'));
    if (t) t.scrollIntoView({ behavior: 'smooth', block: 'start' });
  });
});
</script>
</body>
</html>
