<?php
// ============================================================
// AETHELBOTICS — Professional Single File Website
// HTML + CSS + JS + Formspree — SAB ISME
// ============================================================

// ⚠️ STEP 1: Apna Formspree Form ID yahan daalo (line 9) ⚠️
define('FORMSPREE_ID', 'xgavywjr');

// Social links
define('SOCIAL_INSTAGRAM', 'https://www.instagram.com/aethelbotics5331/');
define('SOCIAL_FACEBOOK', 'https://www.facebook.com/share/1ACJkGqK2c/');
define('SOCIAL_YOUTUBE', 'https://www.youtube.com/@Airoboticsbyatulsir');
define('SOCIAL_WHATSAPP', 'https://wa.me/919616881048');
define('CONTACT_PHONE', '+91 96168 81048');
define('CONTACT_PHONE_RAW', '919616881048');
define('CONTACT_EMAIL', 'hello@aethelbotics.com');
define('SITE_URL', 'https://aethelbotics.com');
define('GA_ID', 'G-XXXXXXXXXX');
define('YT_VIDEO_ID', '_uvcnq4WHoI'); // ← Aapka YouTube video ID
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
<title>Aethelbotics — Robotics, STEAM, ESP32 & Arduino Kits | STEM Lab for Schools</title>
<meta name="description" content="Aethelbotics — Robotics & STEAM learning for Class 1-12, BTech, BCA, MCA. ESP32 Kit ₹3,499, Arduino Kit ₹2,999, Final Year Projects & STEM Lab setup in schools at just ₹2 Lakhs.">
<meta name="keywords" content="robotics, ESP32 kit, Arduino kit, STEM lab, IoT projects, final year projects, BTech projects, robotics for schools, Aethelbotics">
<meta name="author" content="Aethelbotics">
<meta name="theme-color" content="#04050d">
<link rel="canonical" href="<?= SITE_URL ?>">

<meta property="og:type" content="website">
<meta property="og:title" content="Aethelbotics — Robotics, STEAM, ESP32 & Arduino Kits">
<meta property="og:description" content="ESP32 Kit ₹3,499 | Arduino Kit ₹2,999 | STEM Lab for Schools | Final Year Projects">
<meta property="og:image" content="<?= SITE_URL ?>/assets/og-image.jpg">
<meta property="og:url" content="<?= SITE_URL ?>">
<meta property="og:site_name" content="Aethelbotics">

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="Aethelbotics — Robotics & STEAM Learning">
<meta name="twitter:description" content="ESP32 Kit ₹3,499 | Arduino Kit ₹2,999 | STEM Lab for Schools">
<meta name="twitter:image" content="<?= SITE_URL ?>/assets/og-image.jpg">

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Organization",
  "name": "Aethelbotics",
  "url": "<?= SITE_URL ?>",
  "logo": "<?= SITE_URL ?>/assets/logo.png",
  "description": "Robotics & STEAM learning for Class 1-12, BTech, BCA, MCA students across India",
  "contactPoint": {
    "@type": "ContactPoint",
    "telephone": "+91-96168-81048",
    "contactType": "sales",
    "areaServed": "IN",
    "availableLanguage": ["English", "Hindi"]
  },
  "sameAs": [
    "<?= SOCIAL_INSTAGRAM ?>",
    "<?= SOCIAL_FACEBOOK ?>",
    "<?= SOCIAL_YOUTUBE ?>"
  ]
}
</script>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Product",
  "name": "ESP32 IoT Starter Kit",
  "description": "16 components, 12+ projects — Wi-Fi + Bluetooth IoT learning kit",
  "brand": {"@type": "Brand", "name": "Aethelbotics"},
  "offers": {
    "@type": "Offer",
    "price": "3499",
    "priceCurrency": "INR",
    "availability": "https://schema.org/InStock",
    "url": "<?= SITE_URL ?>/#kits"
  }
}
</script>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<script async src="https://www.googletagmanager.com/gtag/js?id=<?= GA_ID ?>"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  gtag('config', '<?= GA_ID ?>');
</script>

<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
:root{
  --bg:#04050d;--surface:rgba(255,255,255,.05);--surface2:rgba(255,255,255,.09);
  --border:rgba(255,255,255,.1);--txt:#e9edf7;--muted:#8b93ab;
  --cyan:#00e5ff;--violet:#a855f7;--pink:#ff2e93;--green:#22e6a6;--gold:#ffc93c;--red:#ff4d6d;
  --grad:linear-gradient(135deg,#00e5ff 0%,#a855f7 55%,#ff2e93 100%);
  --grad-soft:linear-gradient(135deg,rgba(0,229,255,.15),rgba(168,85,247,.15),rgba(255,46,147,.12));
  --shadow:0 20px 60px -20px rgba(0,0,0,.85);--radius:20px;
  --font:'Outfit',system-ui,sans-serif;--display:'Space Grotesk','Outfit',sans-serif;
}
html{scroll-behavior:smooth;scroll-padding-top:90px}
body{font-family:var(--font);background:var(--bg);color:var(--txt);line-height:1.65;overflow-x:hidden;-webkit-font-smoothing:antialiased;min-height:100vh}
img,svg{max-width:100%;display:block}
a{text-decoration:none;color:inherit}
button,input,select,textarea{font:inherit;color:inherit;outline:none;border:none;background:none}
ul{list-style:none}
::selection{background:var(--violet);color:#fff}
::-webkit-scrollbar{width:10px;height:10px}
::-webkit-scrollbar-track{background:#06070f}
::-webkit-scrollbar-thumb{background:linear-gradient(#00e5ff,#a855f7);border-radius:20px;border:2px solid #06070f}

.container{width:min(1180px,92%);margin:0 auto}
.center{text-align:center}
h1,h2,h3,h4{font-family:var(--display);line-height:1.15;letter-spacing:-.02em;font-weight:700}
.grad-txt{background:var(--grad);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text}
.shimmer{background:linear-gradient(90deg,#00e5ff 0%,#a855f7 25%,#ff2e93 50%,#a855f7 75%,#00e5ff 100%);background-size:200% 100%;-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;animation:shimmerMove 4s linear infinite}
@keyframes shimmerMove{to{background-position:-200% 0}}
.eyebrow{display:inline-flex;align-items:center;gap:8px;font-size:.78rem;font-weight:600;letter-spacing:.16em;text-transform:uppercase;color:var(--cyan);padding:8px 16px;border-radius:40px;background:rgba(0,229,255,.07);border:1px solid rgba(0,229,255,.22);margin-bottom:18px}
.eyebrow::before{content:'';width:6px;height:6px;border-radius:50%;background:var(--cyan);box-shadow:0 0 12px var(--cyan);animation:blink 1.5s infinite}
.section-title{font-size:clamp(1.8rem,4vw,2.8rem);margin-bottom:14px}
.section-sub{color:var(--muted);max-width:640px;margin:0 auto;font-size:1.02rem}
section{padding:90px 0;position:relative}
@keyframes blink{50%{opacity:0}}

.page-loader{position:fixed;inset:0;z-index:99999;background:#04050d;display:grid;place-items:center;transition:opacity .5s,visibility .5s}
.page-loader.hide{opacity:0;visibility:hidden}
.loader-ring{width:60px;height:60px;border:3px solid rgba(0,229,255,.15);border-top-color:#00e5ff;border-radius:50%;animation:spinLoader .8s linear infinite}
@keyframes spinLoader{to{transform:rotate(360deg)}}

.scroll-progress{position:fixed;top:0;left:0;height:3px;width:0%;background:var(--grad);z-index:9999;box-shadow:0 0 15px rgba(0,229,255,.7);transition:width .1s linear}
.cursor-glow{position:fixed;width:400px;height:400px;border-radius:50%;pointer-events:none;z-index:1;opacity:0;background:radial-gradient(circle,rgba(0,229,255,.12),rgba(168,85,247,.06) 40%,transparent 70%);transform:translate(-50%,-50%);transition:opacity .3s;mix-blend-mode:screen}
@media(max-width:820px){.cursor-glow{display:none}}

.bg-fx{position:fixed;inset:0;z-index:-2;overflow:hidden;pointer-events:none}
.bg-fx .grid{position:absolute;inset:-2px;background-image:linear-gradient(rgba(255,255,255,.035) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.035) 1px,transparent 1px);background-size:64px 64px;mask-image:radial-gradient(ellipse 90% 60% at 50% 0%,#000 30%,transparent 85%);-webkit-mask-image:radial-gradient(ellipse 90% 60% at 50% 0%,#000 30%,transparent 85%)}
.blob{position:absolute;border-radius:50%;filter:blur(110px);opacity:.5;animation:floatBlob 18s ease-in-out infinite}
.blob.b1{width:520px;height:520px;background:#0b6cff;top:-180px;left:-140px}
.blob.b2{width:460px;height:460px;background:#a855f7;top:18%;right:-160px;animation-delay:-6s}
.blob.b3{width:420px;height:420px;background:#ff2e93;bottom:-160px;left:40%;animation-delay:-12s}
@keyframes floatBlob{0%,100%{transform:translate(0,0) scale(1)}33%{transform:translate(30px,-40px) scale(1.08)}66%{transform:translate(-25px,25px) scale(.95)}}

.btn{display:inline-flex;align-items:center;justify-content:center;gap:9px;padding:14px 30px;border-radius:50px;font-weight:600;font-size:.98rem;cursor:pointer;transition:all .3s cubic-bezier(.2,.8,.2,1);white-space:nowrap;border:1px solid transparent;position:relative;overflow:hidden}
.btn-grad{background:var(--grad);color:#fff;box-shadow:0 12px 35px -10px rgba(0,229,255,.55)}
.btn-grad:hover{transform:translateY(-3px);box-shadow:0 20px 45px -10px rgba(168,85,247,.65)}
.btn-ghost{background:rgba(255,255,255,.04);border-color:var(--border);color:var(--txt)}
.btn-ghost:hover{background:rgba(255,255,255,.09);border-color:rgba(0,229,255,.4);transform:translateY(-3px)}
.btn-sm{padding:10px 22px;font-size:.88rem}
.btn-block{width:100%}
.btn .ripple{position:absolute;border-radius:50%;transform:scale(0);background:rgba(255,255,255,.35);pointer-events:none;animation:rippleAnim .6s ease-out}
@keyframes rippleAnim{to{transform:scale(4);opacity:0}}
.btn-loader{display:none;width:18px;height:18px;border:2px solid rgba(255,255,255,.3);border-top-color:#fff;border-radius:50%;animation:spinLoader .7s linear infinite}
.btn.loading .btn-label{display:none}
.btn.loading .btn-loader{display:block}
.btn.loading{pointer-events:none;opacity:.85}

.nav{position:fixed;top:0;left:0;right:0;z-index:1000;padding:14px 0;transition:all .4s;background:rgba(4,5,13,.55);backdrop-filter:blur(18px);-webkit-backdrop-filter:blur(18px);border-bottom:1px solid transparent}
.nav.scrolled{background:rgba(4,5,13,.88);border-bottom-color:var(--border);padding:10px 0}
.nav-inner{display:flex;align-items:center;justify-content:space-between;gap:20px}
.logo{display:flex;align-items:center;gap:11px;font-family:var(--display);font-size:1.25rem;font-weight:700}
.logo-mark{width:40px;height:40px;border-radius:12px;display:grid;place-items:center;background:var(--grad);color:#fff;font-size:.95rem;font-weight:800;box-shadow:0 0 25px rgba(0,229,255,.4);animation:logoPulse 3s ease-in-out infinite}
@keyframes logoPulse{0%,100%{box-shadow:0 0 25px rgba(0,229,255,.4)}50%{box-shadow:0 0 40px rgba(168,85,247,.6)}}
.logo-txt em{font-style:normal;color:var(--cyan)}
.menu{display:flex;align-items:center;gap:4px}
.menu a{padding:8px 14px;border-radius:40px;font-size:.88rem;font-weight:500;color:var(--muted);transition:all .25s}
.menu a:hover,.menu a.active{color:var(--txt);background:rgba(255,255,255,.06)}
.nav-actions{display:flex;align-items:center;gap:10px}
.burger{display:none;flex-direction:column;gap:5px;padding:10px;cursor:pointer;border-radius:12px;background:rgba(255,255,255,.05);border:1px solid var(--border)}
.burger span{width:22px;height:2px;background:var(--txt);border-radius:3px;transition:.3s}
.burger.open span:nth-child(1){transform:translateY(7px) rotate(45deg)}
.burger.open span:nth-child(2){opacity:0}
.burger.open span:nth-child(3){transform:translateY(-7px) rotate(-45deg)}
.menu-backdrop{position:fixed;inset:0;background:rgba(0,0,0,.6);z-index:998;opacity:0;pointer-events:none;transition:.3s}
.menu-backdrop.show{opacity:1;pointer-events:auto}

.offer-banner{position:sticky;top:0;z-index:1001;padding:10px 20px;background:linear-gradient(90deg,#ff2e93,#a855f7,#00e5ff);color:#fff;font-weight:700;font-size:.88rem;display:flex;align-items:center;justify-content:center;gap:14px;flex-wrap:wrap;text-align:center;box-shadow:0 4px 20px rgba(168,85,247,.4)}
.offer-banner .countdown{background:rgba(0,0,0,.35);padding:4px 14px;border-radius:30px;font-family:var(--display);font-weight:700;letter-spacing:.05em}
.offer-banner .close-offer{background:rgba(0,0,0,.25);width:26px;height:26px;border-radius:50%;cursor:pointer;display:grid;place-items:center;font-size:.85rem;transition:.25s}
.offer-banner .close-offer:hover{background:rgba(0,0,0,.5);transform:scale(1.1)}
.offer-banner.hide{display:none}

.hero{padding:160px 0 90px;position:relative;overflow:hidden}
#heroCanvas{position:absolute;inset:0;width:100%;height:100%;opacity:.55;z-index:0}
.hero-grid{display:grid;grid-template-columns:1.15fr .85fr;gap:60px;align-items:center;position:relative;z-index:2}
.hero-copy h1{font-size:clamp(2.2rem,5.5vw,3.9rem);margin-bottom:22px}
.hero-copy .lead{font-size:clamp(1rem,1.6vw,1.15rem);color:var(--muted);margin-bottom:24px;max-width:560px}
.hero-copy .lead b{color:var(--txt);font-weight:600}
.typed-line{font-family:var(--display);font-size:clamp(1rem,2vw,1.3rem);font-weight:600;color:var(--cyan);margin-bottom:30px;min-height:1.6em}
.typed-line .cur{display:inline-block;width:2px;height:1.1em;background:var(--cyan);margin-left:3px;vertical-align:-.15em;animation:blink 1s step-end infinite}
.hero-btns{display:flex;gap:14px;flex-wrap:wrap;margin-bottom:40px}
.hero-trust{display:flex;gap:36px;flex-wrap:wrap}
.hero-trust div{display:flex;flex-direction:column}
.hero-trust b{font-family:var(--display);font-size:1.55rem;color:var(--txt)}
.hero-trust span{font-size:.82rem;color:var(--muted)}
.hero-visual{position:relative;height:420px;display:grid;place-items:center}
.ring{position:absolute;border-radius:50%;border:1px solid rgba(0,229,255,.12);animation:spinRing 30s linear infinite}
.ring.r1{width:340px;height:340px}
.ring.r2{width:270px;height:270px;border-color:rgba(168,85,247,.15);animation-duration:22s;animation-direction:reverse}
.ring.r3{width:200px;height:200px;border-color:rgba(255,46,147,.15);animation-duration:16s}
@keyframes spinRing{to{transform:rotate(360deg)}}
.hero-card{position:relative;z-index:3;width:min(280px,90%);background:rgba(10,12,24,.8);backdrop-filter:blur(20px);border:1px solid var(--border);border-radius:26px;padding:28px 24px;text-align:center;box-shadow:var(--shadow);animation:heroCardPulse 4s ease-in-out infinite}
@keyframes heroCardPulse{0%,100%{transform:translateY(0)}50%{transform:translateY(-8px)}}
.hero-card .chip{width:54px;height:54px;margin:0 auto 16px;border-radius:16px;display:grid;place-items:center;font-size:1.5rem;background:var(--grad-soft);border:1px solid rgba(0,229,255,.3);color:var(--cyan)}
.hero-card h4{font-size:1.2rem;margin-bottom:6px}
.hero-card p{font-size:.88rem;color:var(--muted)}

.trust-badges{display:flex;flex-wrap:wrap;gap:10px;justify-content:center;margin-top:36px}
.trust-badge{display:inline-flex;align-items:center;gap:8px;padding:9px 16px;border-radius:40px;background:rgba(255,255,255,.04);border:1px solid var(--border);font-size:.8rem;font-weight:600;color:var(--txt);transition:all .3s}
.trust-badge:hover{border-color:rgba(0,229,255,.4);background:rgba(0,229,255,.06);transform:translateY(-2px)}
.trust-badge .tb-ico{font-size:1rem}

.reveal{opacity:0;transform:translateY(28px);transition:opacity .8s cubic-bezier(.2,.8,.2,1),transform .8s cubic-bezier(.2,.8,.2,1)}
.reveal.in{opacity:1;transform:translateY(0)}
.d1{transition-delay:.1s}.d2{transition-delay:.2s}.d3{transition-delay:.3s}.d4{transition-delay:.4s}.d5{transition-delay:.5s}
.tilt-card{transform-style:preserve-3d;transition:transform .35s cubic-bezier(.2,.8,.2,1),border-color .35s,background .35s,box-shadow .35s;will-change:transform}

.stats-strip{display:grid;grid-template-columns:repeat(4,1fr);gap:20px;padding:40px 34px;border-radius:26px;background:linear-gradient(160deg,rgba(20,25,50,.65),rgba(10,12,24,.55));border:1px solid var(--border);backdrop-filter:blur(10px);position:relative;overflow:hidden}
.stats-strip::before{content:'';position:absolute;inset:0;background:radial-gradient(circle at 15% 20%,rgba(0,229,255,.12),transparent 45%),radial-gradient(circle at 85% 80%,rgba(168,85,247,.12),transparent 45%);pointer-events:none}
.stat{text-align:center;position:relative;padding:8px 6px}
.stat+.stat::before{content:'';position:absolute;left:-10px;top:20%;bottom:20%;width:1px;background:linear-gradient(180deg,transparent,rgba(255,255,255,.12),transparent)}
.stat b{display:block;font-family:var(--display);font-size:clamp(1.7rem,3vw,2.4rem);font-weight:700;background:var(--grad);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;line-height:1.1;margin-bottom:4px}
.stat span{font-size:.85rem;color:var(--muted)}

/* ============ VIDEO SECTION — ENHANCED ============ */
.video-card{position:relative;border-radius:24px;overflow:hidden;border:1px solid var(--border);background:linear-gradient(135deg,rgba(0,229,255,.08),rgba(168,85,247,.08));max-width:860px;margin:40px auto 0;aspect-ratio:16/9;transition:all .5s cubic-bezier(.2,.8,.2,1);box-shadow:0 20px 60px -20px rgba(0,0,0,.8)}
.video-card:hover{transform:translateY(-6px) scale(1.01);border-color:rgba(0,229,255,.4);box-shadow:0 30px 80px -20px rgba(0,229,255,.4)}
.video-card::before{content:'';position:absolute;inset:-2px;border-radius:26px;background:conic-gradient(from 0deg,transparent,rgba(0,229,255,.4),transparent 30%,rgba(168,85,247,.4),transparent 60%,rgba(255,46,147,.4),transparent 90%);animation:videoGlowSpin 6s linear infinite;z-index:-1;opacity:0;transition:opacity .4s}
.video-card:hover::before{opacity:1}
@keyframes videoGlowSpin{to{transform:rotate(360deg)}}
.video-card iframe{width:100%;height:100%;border:0;border-radius:24px}
.video-placeholder{position:absolute;inset:0;display:grid;place-items:center;text-align:center;padding:30px;cursor:pointer;transition:all .4s;background:radial-gradient(circle at 50% 50%,rgba(0,229,255,.06),rgba(4,5,13,.6))}
.video-placeholder:hover{background:radial-gradient(circle at 50% 50%,rgba(0,229,255,.12),rgba(4,5,13,.4))}
.video-placeholder .play-btn{width:90px;height:90px;border-radius:50%;background:var(--grad);color:#fff;display:grid;place-items:center;font-size:2.2rem;cursor:pointer;transition:all .35s cubic-bezier(.2,.8,.2,1);box-shadow:0 15px 40px -10px rgba(0,229,255,.6);animation:playPulse 2s infinite;position:relative;z-index:2}
.video-placeholder .play-btn:hover{transform:scale(1.15);box-shadow:0 20px 50px -10px rgba(168,85,247,.7)}
.video-placeholder .play-btn::after{content:'';position:absolute;inset:-8px;border-radius:50%;border:2px solid rgba(0,229,255,.5);animation:playRing 2s ease-out infinite}
.video-placeholder .play-btn::before{content:'';position:absolute;inset:-16px;border-radius:50%;border:2px solid rgba(168,85,247,.4);animation:playRing 2s ease-out infinite 0.5s}
@keyframes playPulse{0%,100%{box-shadow:0 15px 40px -10px rgba(0,229,255,.6),0 0 0 0 rgba(0,229,255,.4)}50%{box-shadow:0 15px 40px -10px rgba(168,85,247,.6),0 0 0 20px rgba(168,85,247,0)}}
@keyframes playRing{0%{transform:scale(1);opacity:1}100%{transform:scale(1.5);opacity:0}}
.video-placeholder h4{font-size:1.25rem;margin-top:20px;color:#fff;position:relative;z-index:2}
.video-placeholder p{font-size:.88rem;color:var(--muted);position:relative;z-index:2;margin-top:4px}
.video-particles{position:absolute;inset:0;pointer-events:none;overflow:hidden;border-radius:24px}
.video-particle{position:absolute;width:8px;height:8px;border-radius:50%;background:var(--cyan);opacity:.6;animation:videoParticleFloat 6s ease-in-out infinite;filter:blur(1px)}
.video-particle:nth-child(1){top:15%;left:10%;animation-delay:0s;background:var(--cyan)}
.video-particle:nth-child(2){top:70%;left:85%;animation-delay:-1.5s;background:var(--violet);width:6px;height:6px}
.video-particle:nth-child(3){top:25%;left:80%;animation-delay:-3s;background:var(--pink);width:10px;height:10px}
.video-particle:nth-child(4){top:80%;left:15%;animation-delay:-4.5s;background:var(--gold);width:7px;height:7px}
.video-particle:nth-child(5){top:50%;left:5%;animation-delay:-2s;background:var(--green);width:5px;height:5px}
.video-particle:nth-child(6){top:40%;left:92%;animation-delay:-3.5s;background:var(--cyan);width:9px;height:9px}
@keyframes videoParticleFloat{0%,100%{transform:translate(0,0) scale(1);opacity:.6}33%{transform:translate(20px,-30px) scale(1.4);opacity:.9}66%{transform:translate(-15px,20px) scale(.8);opacity:.4}}
.video-badge{position:absolute;top:16px;right:16px;padding:7px 14px;border-radius:40px;background:rgba(255,0,0,.15);border:1px solid rgba(255,0,0,.45);color:#ff4d4d;font-size:.78rem;font-weight:700;display:inline-flex;align-items:center;gap:6px;z-index:3;animation:livePulse 2s ease-in-out infinite}
.video-badge::before{content:'';width:8px;height:8px;border-radius:50%;background:#ff0000;animation:blink 1.2s infinite}
@keyframes livePulse{0%,100%{transform:scale(1)}50%{transform:scale(1.05)}}

.steps-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:22px;margin-top:50px}
.step{position:relative;padding:34px 26px;border-radius:22px;background:linear-gradient(160deg,rgba(20,25,50,.55),rgba(10,12,24,.55));border:1px solid var(--border);transition:all .4s cubic-bezier(.2,.8,.2,1);overflow:hidden;isolation:isolate;text-align:center}
.step::before{content:'';position:absolute;top:0;left:0;right:0;height:3px;background:var(--grad);opacity:.6;transition:opacity .3s}
.step:hover::before{opacity:1}
.step:hover{transform:translateY(-8px);border-color:rgba(0,229,255,.4);box-shadow:0 20px 50px -25px rgba(0,229,255,.5)}
.step-num{font-family:var(--display);font-size:2.6rem;font-weight:800;background:var(--grad);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;line-height:1;margin-bottom:12px}
.step h4{font-size:1.1rem;margin-bottom:8px;color:#fff}
.step p{font-size:.88rem;color:var(--muted);line-height:1.6}

.testimonial-card{display:flex;flex-direction:column;gap:16px;background:var(--surface);border:1px solid var(--border);border-radius:var(--radius);padding:28px;transition:all .35s}
.testimonial-card:hover{transform:translateY(-6px);border-color:rgba(0,229,255,.3);background:var(--surface2)}
.stars{color:var(--gold);font-size:.95rem;letter-spacing:2px}
.testimonial-card blockquote{font-size:.95rem;color:var(--muted);font-style:italic;line-height:1.7}
.testimonial-author{display:flex;align-items:center;gap:12px;margin-top:auto}
.avatar{width:42px;height:42px;border-radius:50%;display:grid;place-items:center;font-weight:700;font-size:.9rem;background:var(--grad);color:#fff;flex-shrink:0}
.testimonial-author b{display:block;font-size:.92rem}
.testimonial-author span{font-size:.78rem;color:var(--muted)}

.gallery-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:18px;margin-top:40px}
.gallery-item{position:relative;aspect-ratio:4/3;border-radius:18px;overflow:hidden;cursor:pointer;border:1px solid var(--border);transition:all .4s cubic-bezier(.2,.8,.2,1)}
.gallery-item:hover{transform:translateY(-6px);border-color:rgba(0,229,255,.4);box-shadow:0 20px 40px -20px rgba(0,229,255,.5)}
.gallery-item img{width:100%;height:100%;object-fit:cover;transition:transform .5s}
.gallery-item:hover img{transform:scale(1.1)}
.gallery-placeholder{width:100%;height:100%;display:grid;place-items:center;font-size:4rem;background:linear-gradient(135deg,rgba(0,229,255,.12),rgba(168,85,247,.12))}
.gallery-overlay{position:absolute;inset:0;background:linear-gradient(180deg,transparent 40%,rgba(4,5,13,.95));display:flex;flex-direction:column;justify-content:flex-end;padding:18px;opacity:0;transition:opacity .35s}
.gallery-item:hover .gallery-overlay{opacity:1}
.gallery-overlay b{font-size:.95rem;color:#fff;margin-bottom:3px}
.gallery-overlay span{font-size:.78rem;color:var(--cyan)}

.compare-table{width:100%;border-collapse:collapse;margin-top:40px;border-radius:20px;overflow:hidden;background:var(--surface);border:1px solid var(--border);font-size:.92rem}
.compare-table th,.compare-table td{padding:16px 20px;text-align:left;border-bottom:1px solid rgba(255,255,255,.06)}
.compare-table thead{background:linear-gradient(135deg,rgba(0,229,255,.12),rgba(168,85,247,.12))}
.compare-table thead th{font-weight:700;font-size:.85rem;text-transform:uppercase;letter-spacing:.06em;color:#fff}
.compare-table thead th:nth-child(2){color:var(--cyan)}
.compare-table tbody tr:hover{background:rgba(0,229,255,.04)}
.compare-table td:first-child{font-weight:600;color:var(--txt)}
.compare-table .yes{color:var(--green);font-weight:700}
.compare-table .no{color:var(--red);font-weight:700}
.compare-wrap{overflow-x:auto;border-radius:20px}

.payment-strip{display:flex;flex-wrap:wrap;align-items:center;justify-content:center;gap:16px;padding:28px 20px;border-radius:20px;background:var(--surface);border:1px solid var(--border);margin-top:40px}
.payment-strip span{font-size:.88rem;color:var(--muted);font-weight:600}
.payment-badge{display:inline-flex;align-items:center;gap:6px;padding:8px 14px;border-radius:10px;background:rgba(255,255,255,.05);border:1px solid var(--border);font-size:.82rem;font-weight:600;color:var(--txt);transition:.3s}
.payment-badge:hover{border-color:rgba(0,229,255,.4);transform:translateY(-2px)}

.founders-grid{display:grid;grid-template-columns:1fr 1fr;gap:30px;margin-top:40px;max-width:900px;margin-left:auto;margin-right:auto}
.founder-card{position:relative;padding:36px 30px 30px;border-radius:26px;background:linear-gradient(160deg,rgba(20,25,50,.7),rgba(10,12,24,.6));border:1px solid var(--border);backdrop-filter:blur(14px);text-align:center;transition:all .4s cubic-bezier(.2,.8,.2,1);overflow:hidden;isolation:isolate}
.founder-card::before{content:'';position:absolute;top:0;left:0;right:0;height:4px;background:var(--grad);opacity:.8;z-index:2}
.founder-card:hover{transform:translateY(-10px);border-color:rgba(0,229,255,.4);box-shadow:0 30px 70px -30px rgba(0,229,255,.5)}
.founder-card.cofounder::before{background:linear-gradient(90deg,#a855f7,#ff2e93,#ffc93c)}
.founder-card.cofounder:hover{border-color:rgba(168,85,247,.5);box-shadow:0 30px 70px -30px rgba(168,85,247,.5)}
.founder-glow{position:absolute;top:-50%;right:-50%;width:240px;height:240px;background:radial-gradient(circle,rgba(0,229,255,.22),transparent 70%);border-radius:50%;opacity:0;transition:opacity .5s;z-index:0;pointer-events:none}
.founder-card:hover .founder-glow{opacity:1}
.founder-card.cofounder .founder-glow{background:radial-gradient(circle,rgba(168,85,247,.25),transparent 70%)}
.founder-img-wrap{position:relative;width:150px;height:150px;margin:0 auto 22px;border-radius:50%;padding:4px;background:var(--grad);z-index:1;transition:transform .4s}
.founder-card:hover .founder-img-wrap{transform:scale(1.05) rotate(-3deg)}
.founder-card.cofounder .founder-img-wrap{background:linear-gradient(135deg,#a855f7,#ff2e93,#ffc93c)}
.founder-img{width:100%;height:100%;border-radius:50%;object-fit:cover;background:rgba(10,12,24,.9);display:block}
.founder-img-fallback{width:100%;height:100%;border-radius:50%;display:grid;place-items:center;font-size:3.5rem;background:linear-gradient(135deg,rgba(0,229,255,.15),rgba(168,85,247,.15));color:var(--cyan)}
.founder-badge{position:absolute;bottom:0;right:0;width:42px;height:42px;border-radius:50%;display:grid;place-items:center;font-size:1.1rem;background:var(--grad);color:#fff;border:3px solid #0a0c18;box-shadow:0 4px 12px rgba(0,229,255,.5);z-index:2}
.founder-card.cofounder .founder-badge{background:linear-gradient(135deg,#a855f7,#ff2e93)}
.founder-role{display:inline-block;font-size:.72rem;font-weight:700;letter-spacing:.14em;text-transform:uppercase;color:var(--cyan);background:rgba(0,229,255,.1);border:1px solid rgba(0,229,255,.3);padding:5px 14px;border-radius:40px;margin-bottom:12px;position:relative;z-index:1}
.founder-card.cofounder .founder-role{color:var(--violet);background:rgba(168,85,247,.1);border-color:rgba(168,85,247,.3)}
.founder-card h3{font-size:1.5rem;margin-bottom:6px;position:relative;z-index:1;color:#fff}
.founder-bio{font-size:.9rem;color:var(--muted);line-height:1.7;margin:14px 0 20px;position:relative;z-index:1}
.founder-socials{display:flex;justify-content:center;gap:10px;position:relative;z-index:1}
.founder-socials a{width:42px;height:42px;border-radius:12px;display:grid;place-items:center;background:rgba(255,255,255,.05);border:1px solid var(--border);color:var(--muted);transition:all .3s}
.founder-socials a svg{width:18px;height:18px;fill:currentColor}
.founder-socials a:hover{transform:translateY(-3px) scale(1.05);color:#fff}
.founder-socials a.fb:hover{background:#1877f2;border-color:#1877f2}
.founder-socials a.ig:hover{background:linear-gradient(45deg,#f09433,#e6683c,#dc2743,#cc2366,#bc1888);border-color:transparent}
.founder-socials a.yt:hover{background:#ff0000;border-color:#ff0000}

.social-links{display:flex;gap:12px;flex-wrap:wrap}
.social-links a{width:44px;height:44px;border-radius:12px;display:grid;place-items:center;background:var(--surface);border:1px solid var(--border);transition:all .3s;color:var(--muted)}
.social-links a svg{width:20px;height:20px;fill:currentColor}
.social-links a:hover{transform:translateY(-4px) scale(1.05);color:#fff}
.social-links a.fb:hover{background:#1877f2;border-color:#1877f2}
.social-links a.ig:hover{background:linear-gradient(45deg,#f09433,#e6683c,#dc2743,#cc2366,#bc1888);border-color:transparent}
.social-links a.yt:hover{background:#ff0000;border-color:#ff0000}
.social-links a.wa:hover{background:#25d366;border-color:#25d366}

.grid-3{display:grid;grid-template-columns:repeat(auto-fit,minmax(290px,1fr));gap:22px}
.card{background:var(--surface);border:1px solid var(--border);border-radius:var(--radius);padding:30px 26px;transition:all .35s cubic-bezier(.2,.8,.2,1);position:relative;overflow:hidden}
.card:hover{transform:translateY(-8px);border-color:rgba(0,229,255,.3);background:var(--surface2);box-shadow:0 24px 50px -24px rgba(0,0,0,.9)}
.card .icon-wrap{width:50px;height:50px;border-radius:15px;display:grid;place-items:center;font-size:1.4rem;margin-bottom:18px;color:var(--cyan);background:var(--grad-soft);border:1px solid rgba(0,229,255,.22);transition:transform .4s}
.card:hover .icon-wrap{transform:rotate(-8deg) scale(1.1)}
.card h3{font-size:1.15rem;margin-bottom:10px}
.card p{font-size:.93rem;color:var(--muted)}
.program-card .tag{display:inline-block;font-size:.72rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:var(--violet);background:rgba(168,85,247,.1);border:1px solid rgba(168,85,247,.25);padding:4px 12px;border-radius:40px;margin-bottom:14px}

.kits-wrapper{display:flex;flex-direction:column;gap:90px;margin-top:50px}
.kit-showcase{display:grid;grid-template-columns:1fr 1fr;gap:60px;align-items:start}
.kit-showcase-reverse{direction:rtl}
.kit-showcase-reverse>*{direction:ltr}
.kit-image-wrapper{position:relative;padding:40px;border-radius:30px;background:linear-gradient(135deg,rgba(0,229,255,.08),rgba(168,85,247,.08));border:1px solid rgba(0,229,255,.2);transition:transform .5s cubic-bezier(.2,.8,.2,1);min-height:320px;display:grid;place-items:center}
.kit-image-wrapper-alt{background:linear-gradient(135deg,rgba(168,85,247,.08),rgba(255,46,147,.08));border-color:rgba(168,85,247,.2)}
.kit-image-wrapper:hover{transform:translateY(-10px) scale(1.02)}
.kit-image-glow{position:absolute;inset:-30px;background:radial-gradient(circle,rgba(0,229,255,.25),transparent 65%);border-radius:50%;filter:blur(60px);z-index:-1;animation:pulseGlow 4s ease-in-out infinite}
.kit-image-glow.glow-violet{background:radial-gradient(circle,rgba(168,85,247,.3),transparent 65%)}
@keyframes pulseGlow{0%,100%{opacity:.6}50%{opacity:1}}
.kit-emoji{font-size:7rem;animation:kitFloat 6s ease-in-out infinite;filter:drop-shadow(0 20px 40px rgba(0,229,255,.3))}
@keyframes kitFloat{0%,100%{transform:translateY(0) rotate(0)}50%{transform:translateY(-15px) rotate(3deg)}}
.kit-float-badge{position:absolute;display:flex;align-items:center;gap:6px;padding:8px 14px;border-radius:40px;font-size:.78rem;font-weight:600;background:rgba(10,12,24,.92);backdrop-filter:blur(10px);border:1px solid var(--border);color:var(--txt);animation:badgeFloat 4s ease-in-out infinite;z-index:5;white-space:nowrap}
.kit-float-badge.badge-cyan{border-color:rgba(0,229,255,.4);color:var(--cyan);top:5%;right:-10px}
.kit-float-badge.badge-violet{border-color:rgba(168,85,247,.4);color:var(--violet);bottom:15%;left:-15px;animation-delay:-1.5s}
.kit-float-badge.badge-pink{border-color:rgba(255,46,147,.4);color:var(--pink);bottom:-10px;right:15%;animation-delay:-3s}
@keyframes badgeFloat{0%,100%{transform:translateY(0)}50%{transform:translateY(-10px)}}
.kit-content-side h3{font-size:clamp(1.6rem,3vw,2.2rem);margin:10px 0 16px;color:#fff}
.kit-content-side>p{font-size:1rem;color:var(--muted);line-height:1.7;margin-bottom:20px}
.kit-badge-tag{display:inline-block;font-size:.72rem;font-weight:700;letter-spacing:.12em;text-transform:uppercase;color:var(--cyan);background:rgba(0,229,255,.1);border:1px solid rgba(0,229,255,.3);padding:6px 16px;border-radius:40px}
.kit-badge-tag.kit-tag-alt{color:var(--violet);background:rgba(168,85,247,.1);border-color:rgba(168,85,247,.3)}
.kit-price-row{display:flex;align-items:baseline;gap:8px;margin:18px 0 8px;font-family:var(--display)}
.kit-price{font-size:clamp(2rem,4vw,2.6rem);font-weight:800;background:var(--grad);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;line-height:1}
.kit-mrp{font-size:1.1rem;color:var(--muted);text-decoration:line-through;font-weight:500}
.kit-discount{font-size:.78rem;font-weight:700;color:var(--green);background:rgba(34,230,166,.12);border:1px solid rgba(34,230,166,.35);padding:4px 10px;border-radius:30px}
.kit-price-note{font-size:.82rem;color:var(--muted);margin-bottom:22px}
.kit-highlights-grid{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:22px}
.kit-highlight-item{display:flex;align-items:center;gap:10px;padding:11px 14px;background:rgba(255,255,255,.03);border:1px solid var(--border);border-radius:12px;font-size:.84rem;color:var(--txt);font-weight:500;transition:all .3s}
.kit-highlight-item:hover{border-color:rgba(0,229,255,.4);background:rgba(0,229,255,.06);transform:translateY(-3px)}
.components-toggle{display:inline-flex;align-items:center;gap:8px;padding:12px 22px;border-radius:40px;font-weight:600;font-size:.92rem;cursor:pointer;background:rgba(0,229,255,.08);border:1px solid rgba(0,229,255,.35);color:var(--cyan);transition:all .3s;margin-bottom:18px}
.components-toggle:hover{background:rgba(0,229,255,.15);transform:translateY(-2px)}
.components-toggle .arrow{transition:transform .3s;display:inline-block}
.components-toggle.open .arrow{transform:rotate(180deg)}
.components-panel{max-height:0;overflow:hidden;transition:max-height .6s cubic-bezier(.2,.8,.2,1);margin-bottom:20px}
.components-panel.open{max-height:2000px}
.components-inner{padding:20px 0 4px}
.comp-sequence{margin-bottom:18px;border-radius:16px;background:rgba(255,255,255,.03);border:1px solid var(--border);overflow:hidden;transition:all .3s}
.comp-sequence:hover{border-color:rgba(0,229,255,.3);background:rgba(0,229,255,.03)}
.comp-seq-head{display:flex;align-items:center;gap:12px;padding:14px 18px;background:linear-gradient(90deg,rgba(0,229,255,.1),rgba(168,85,247,.08));border-bottom:1px solid var(--border)}
.comp-seq-icon{width:36px;height:36px;border-radius:10px;display:grid;place-items:center;font-size:1.1rem;background:var(--grad-soft);border:1px solid rgba(0,229,255,.25);color:var(--cyan);flex-shrink:0}
.comp-seq-title{font-weight:700;font-size:.92rem;color:#fff}
.comp-seq-count{margin-left:auto;font-size:.72rem;font-weight:700;color:var(--cyan);background:rgba(0,229,255,.12);border:1px solid rgba(0,229,255,.3);padding:3px 10px;border-radius:30px}
.comp-items{display:grid;grid-template-columns:1fr 1fr;gap:8px;padding:14px}
.comp-item{display:flex;align-items:center;gap:10px;padding:10px 12px;border-radius:10px;background:rgba(255,255,255,.03);border:1px solid rgba(255,255,255,.06);font-size:.84rem;color:var(--txt);transition:all .25s}
.comp-item:hover{background:rgba(0,229,255,.06);border-color:rgba(0,229,255,.3);transform:translateX(4px)}
.comp-item-num{font-family:var(--display);font-size:.72rem;font-weight:800;color:var(--cyan);opacity:.8;min-width:20px}
.comp-item-emoji{font-size:1rem;flex-shrink:0}
.kit-detail-actions{display:flex;gap:12px;flex-wrap:wrap}
.kit-footer-note{margin-top:50px;color:var(--muted);font-size:.9rem;text-align:center}

.stem-packages{display:grid;grid-template-columns:1fr 1fr;gap:30px;margin-top:30px}
.stem-package-card{position:relative;padding:42px 34px 36px;border-radius:26px;background:linear-gradient(160deg,rgba(20,25,50,.7),rgba(10,12,24,.6));border:1px solid var(--border);backdrop-filter:blur(14px);transition:all .4s cubic-bezier(.2,.8,.2,1);display:flex;flex-direction:column;overflow:hidden}
.stem-package-card::before{content:'';position:absolute;top:0;left:0;right:0;height:4px;background:linear-gradient(90deg,#00e5ff,#00a8ff);opacity:.8}
.stem-package-card:hover{transform:translateY(-10px);border-color:rgba(0,229,255,.4);box-shadow:0 30px 70px -30px rgba(0,229,255,.5)}
.stem-package-premium{background:linear-gradient(160deg,rgba(40,20,60,.8),rgba(15,8,30,.7));border-color:rgba(168,85,247,.35)}
.stem-package-premium::before{background:linear-gradient(90deg,#a855f7,#ff2e93,#ffc93c);opacity:1}
.stem-package-premium:hover{border-color:rgba(168,85,247,.6);box-shadow:0 30px 70px -30px rgba(168,85,247,.6)}
.stem-package-badge{position:absolute;top:20px;right:20px;background:rgba(0,229,255,.12);color:var(--cyan);border:1px solid rgba(0,229,255,.35);padding:6px 14px;border-radius:40px;font-size:.72rem;font-weight:700;text-transform:uppercase}
.premium-badge{background:linear-gradient(135deg,rgba(168,85,247,.25),rgba(255,46,147,.2));color:#fff;border-color:rgba(255,46,147,.5)}
.stem-package-icon{width:70px;height:70px;border-radius:20px;display:grid;place-items:center;font-size:1.8rem;margin-bottom:22px;transition:transform .4s}
.stem-package-card:hover .stem-package-icon{transform:rotate(-8deg) scale(1.1)}
.sp-basic{background:linear-gradient(135deg,rgba(0,229,255,.2),rgba(0,229,255,.06));border:1px solid rgba(0,229,255,.35);color:var(--cyan)}
.sp-premium{background:linear-gradient(135deg,rgba(168,85,247,.25),rgba(255,46,147,.15));border:1px solid rgba(168,85,247,.5);color:var(--pink)}
.stem-package-card h3{font-size:1.6rem;margin-bottom:12px;color:#fff}
.stem-package-desc{color:var(--muted);font-size:.95rem;line-height:1.7;margin-bottom:24px}
.stem-package-price{display:flex;align-items:baseline;gap:4px;font-family:var(--display);margin-bottom:4px}
.price-currency{font-size:1.5rem;color:var(--muted);font-weight:600}
.price-amount{font-size:clamp(2.2rem,4vw,2.8rem);font-weight:800;background:var(--grad);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;line-height:1}
.stem-package-premium .price-amount{background:linear-gradient(135deg,#a855f7,#ff2e93,#ffc93c);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text}
.price-note{font-size:.82rem;color:var(--muted);margin-bottom:26px}
.stem-package-features{display:flex;flex-direction:column;gap:12px;margin-bottom:30px;flex-grow:1}
.stem-package-features li{display:flex;gap:12px;align-items:flex-start;font-size:.92rem;color:var(--txt);line-height:1.5}
.stem-package-features .check{width:22px;height:22px;border-radius:50%;flex-shrink:0;display:grid;place-items:center;font-size:.7rem;color:#fff;font-weight:800;background:linear-gradient(135deg,#00e5ff,#a855f7)}
.stem-package-premium .stem-package-features .check{background:linear-gradient(135deg,#a855f7,#ff2e93)}

.faq-item{background:var(--surface);border:1px solid var(--border);border-radius:16px;margin-bottom:12px;overflow:hidden}
.faq-item.open{border-color:rgba(0,229,255,.35)}
.faq-q{width:100%;display:flex;justify-content:space-between;align-items:center;padding:20px 24px;cursor:pointer;font-weight:600;text-align:left;font-size:.98rem}
.faq-q .plus{width:28px;height:28px;border-radius:8px;display:grid;place-items:center;background:var(--grad-soft);color:var(--cyan);transition:transform .3s;flex-shrink:0}
.faq-item.open .plus{transform:rotate(45deg)}
.faq-a{max-height:0;overflow:hidden;transition:max-height .4s;padding:0 24px;color:var(--muted);font-size:.92rem}
.faq-item.open .faq-a{max-height:400px;padding-bottom:20px}

.contact-grid{display:grid;grid-template-columns:1fr 1.2fr;gap:50px;align-items:start}
.contact-info{display:flex;flex-direction:column;gap:22px}
.contact-item{display:flex;gap:16px;align-items:flex-start}
.contact-item .icon-wrap{width:46px;height:46px;font-size:1.2rem;border-radius:14px;flex-shrink:0;display:grid;place-items:center;background:var(--grad-soft);border:1px solid rgba(0,229,255,.22);color:var(--cyan)}
.contact-item b{display:block;font-size:.95rem;margin-bottom:2px}
.contact-item span{font-size:.88rem;color:var(--muted)}
.contact-item a{color:var(--cyan)}
.contact-item a:hover{color:var(--violet)}
.form-card{background:var(--surface);border:1px solid var(--border);border-radius:26px;padding:34px;backdrop-filter:blur(10px)}
.form-row{display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px}
.form-group{display:flex;flex-direction:column;gap:6px}
.form-group.full{grid-column:1/-1}
.form-group label{font-size:.82rem;font-weight:600;color:var(--muted)}
.form-group input,.form-group select,.form-group textarea{padding:13px 16px;border-radius:13px;font-size:.93rem;background:rgba(255,255,255,.04);border:1px solid var(--border);color:var(--txt);transition:all .25s}
.form-group input:focus,.form-group select:focus,.form-group textarea:focus{border-color:var(--cyan);box-shadow:0 0 0 3px rgba(0,229,255,.12)}
.form-group textarea{resize:vertical;min-height:100px}
.form-note{font-size:.78rem;color:var(--muted);margin-top:14px;text-align:center}
.form-status{padding:10px 14px;border-radius:10px;font-size:.85rem;margin-top:14px;display:none;text-align:center}
.form-status.show{display:block}
.form-status.success{background:rgba(34,230,166,.12);border:1px solid rgba(34,230,166,.4);color:var(--green)}
.form-status.error{background:rgba(255,77,109,.12);border:1px solid rgba(255,77,109,.4);color:var(--red)}

.school-form-card{background:linear-gradient(160deg,rgba(40,20,60,.7),rgba(15,8,30,.6));border:1px solid rgba(168,85,247,.35);border-radius:26px;padding:34px;backdrop-filter:blur(14px)}
.school-form-card h3{font-size:1.4rem;margin-bottom:8px;color:#fff}
.school-form-card>p{font-size:.9rem;color:var(--muted);margin-bottom:22px}

.newsletter-card{max-width:600px;margin:0 auto;text-align:center;padding:50px 34px;border-radius:28px;background:linear-gradient(135deg,rgba(0,229,255,.1),rgba(168,85,247,.1),rgba(255,46,147,.08));border:1px solid rgba(0,229,255,.25);position:relative;overflow:hidden}
.newsletter-card::before{content:'';position:absolute;inset:-50%;background:conic-gradient(from 0deg,transparent,rgba(0,229,255,.1),transparent 30%);animation:spinRing 8s linear infinite;pointer-events:none}
.newsletter-card>*{position:relative;z-index:2}
.newsletter-card h3{font-size:1.6rem;margin-bottom:10px}
.newsletter-card p{font-size:.92rem;color:var(--muted);margin-bottom:22px}
.newsletter-form{display:flex;gap:10px;max-width:440px;margin:0 auto;flex-wrap:wrap}
.newsletter-form input{flex:1;min-width:220px;padding:14px 18px;border-radius:40px;background:rgba(255,255,255,.05);border:1px solid var(--border);color:var(--txt);font-size:.93rem}
.newsletter-form input:focus{border-color:var(--cyan);box-shadow:0 0 0 3px rgba(0,229,255,.12)}

.cert-preview{max-width:640px;margin:40px auto 0;padding:40px;border-radius:24px;background:linear-gradient(135deg,rgba(255,201,60,.08),rgba(255,46,147,.05));border:2px solid rgba(255,201,60,.35);text-align:center;position:relative;overflow:hidden}
.cert-preview::before{content:'';position:absolute;inset:12px;border:1px solid rgba(255,201,60,.25);border-radius:16px;pointer-events:none}
.cert-preview .cert-icon{font-size:3rem;margin-bottom:14px}
.cert-preview h3{font-size:1.4rem;color:var(--gold);margin-bottom:6px}
.cert-preview .cert-sub{font-size:.85rem;color:var(--muted);margin-bottom:16px}
.cert-preview .cert-name{font-family:var(--display);font-size:1.8rem;font-weight:700;color:#fff;margin:14px 0;letter-spacing:.02em}
.cert-preview .cert-line{font-size:.82rem;color:var(--muted)}
.cert-preview .cert-seal{display:inline-flex;align-items:center;gap:6px;margin-top:18px;padding:8px 18px;border-radius:40px;background:rgba(255,201,60,.12);border:1px solid rgba(255,201,60,.35);font-size:.8rem;font-weight:700;color:var(--gold)}

footer{border-top:1px solid var(--border);padding:60px 0 30px;background:rgba(0,0,0,.25)}
.footer-grid{display:grid;grid-template-columns:2fr 1fr 1fr 1fr;gap:40px;margin-bottom:40px}
.footer-brand p{font-size:.88rem;color:var(--muted);margin-top:16px;max-width:300px}
.footer-col h5{font-size:.85rem;text-transform:uppercase;letter-spacing:.1em;margin-bottom:16px;color:var(--txt)}
.footer-col ul{display:flex;flex-direction:column;gap:10px}
.footer-col a{font-size:.88rem;color:var(--muted);transition:color .25s}
.footer-col a:hover{color:var(--cyan)}
.footer-bottom{border-top:1px solid var(--border);padding-top:24px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:14px;font-size:.82rem;color:var(--muted)}

.chat-fab{position:fixed;bottom:24px;right:24px;z-index:1001;width:60px;height:60px;border-radius:50%;cursor:pointer;background:var(--grad);color:#fff;display:grid;place-items:center;font-size:1.5rem;box-shadow:0 10px 30px -8px rgba(0,229,255,.7);transition:all .3s;animation:fabPulse 2.5s ease-in-out infinite}
.chat-fab:hover{transform:scale(1.1) rotate(6deg)}
.chat-fab .notif{position:absolute;top:-4px;right:-4px;width:20px;height:20px;background:var(--pink);border-radius:50%;font-size:.7rem;font-weight:700;display:grid;place-items:center;color:#fff;border:2px solid var(--bg)}
@keyframes fabPulse{0%,100%{box-shadow:0 10px 30px -8px rgba(0,229,255,.7),0 0 0 0 rgba(0,229,255,.5)}50%{box-shadow:0 10px 30px -8px rgba(168,85,247,.7),0 0 0 14px rgba(168,85,247,0)}}
.chat-window{position:fixed;bottom:96px;right:24px;z-index:1002;width:min(380px,calc(100vw - 40px));height:min(560px,calc(100vh - 140px));background:rgba(8,10,22,.96);backdrop-filter:blur(20px);border:1px solid rgba(0,229,255,.3);border-radius:24px;display:flex;flex-direction:column;overflow:hidden;box-shadow:0 30px 80px -20px rgba(0,0,0,.9);opacity:0;transform:translateY(20px) scale(.95);pointer-events:none;transition:all .35s}
.chat-window.open{opacity:1;transform:translateY(0) scale(1);pointer-events:auto}
.chat-head{padding:16px 20px;background:linear-gradient(135deg,rgba(0,229,255,.15),rgba(168,85,247,.15));border-bottom:1px solid var(--border);display:flex;align-items:center;gap:12px}
.chat-head .bot-avatar{width:40px;height:40px;border-radius:12px;display:grid;place-items:center;background:var(--grad);color:#fff;font-size:1.2rem}
.chat-head .bot-info b{font-size:.95rem;display:block}
.chat-head .bot-info span{font-size:.75rem;color:var(--green);display:flex;align-items:center;gap:5px}
.chat-head .bot-info span::before{content:'';width:6px;height:6px;border-radius:50%;background:var(--green);box-shadow:0 0 8px var(--green);animation:blink 2s infinite}
.chat-close{margin-left:auto;cursor:pointer;padding:6px;border-radius:8px;color:var(--muted)}
.chat-close:hover{background:rgba(255,255,255,.08);color:#fff}
.chat-body{flex:1;overflow-y:auto;padding:20px;display:flex;flex-direction:column;gap:12px}
.chat-body::-webkit-scrollbar{width:6px}
.chat-body::-webkit-scrollbar-thumb{background:rgba(0,229,255,.3);border-radius:6px}
.msg{max-width:82%;padding:11px 16px;border-radius:16px;font-size:.9rem;line-height:1.5;animation:msgIn .35s backwards;white-space:pre-line}
@keyframes msgIn{from{opacity:0;transform:translateY(10px)}}
.msg.bot{background:rgba(255,255,255,.06);border:1px solid var(--border);align-self:flex-start;border-bottom-left-radius:4px}
.msg.user{background:var(--grad);color:#fff;align-self:flex-end;border-bottom-right-radius:4px}
.msg.typing{display:flex;gap:4px;align-items:center;padding:14px 18px}
.msg.typing .dot{width:6px;height:6px;border-radius:50%;background:var(--cyan);animation:typing 1.2s infinite}
.msg.typing .dot:nth-child(2){animation-delay:.2s}
.msg.typing .dot:nth-child(3){animation-delay:.4s}
@keyframes typing{0%,60%,100%{opacity:.3;transform:translateY(0)}30%{opacity:1;transform:translateY(-4px)}}
.chat-quick{display:flex;gap:8px;flex-wrap:wrap;padding:0 20px 12px}
.chat-quick button{padding:7px 14px;border-radius:40px;font-size:.78rem;cursor:pointer;background:rgba(0,229,255,.08);border:1px solid rgba(0,229,255,.25);color:var(--cyan);transition:all .25s}
.chat-quick button:hover{background:rgba(0,229,255,.18);transform:translateY(-2px)}
.chat-foot{padding:12px 16px;border-top:1px solid var(--border);display:flex;gap:10px;align-items:center;background:rgba(0,0,0,.3)}
.chat-foot input{flex:1;padding:11px 16px;border-radius:40px;font-size:.9rem;background:rgba(255,255,255,.06);border:1px solid var(--border);color:var(--txt)}
.chat-foot input:focus{border-color:var(--cyan)}
.chat-foot button{width:42px;height:42px;border-radius:50%;cursor:pointer;background:var(--grad);color:#fff;display:grid;place-items:center;transition:.25s;flex-shrink:0}
.chat-foot button:hover{transform:scale(1.08)}

.toast-wrap{position:fixed;top:90px;right:24px;z-index:3000;display:flex;flex-direction:column;gap:10px;pointer-events:none}
.toast{display:flex;align-items:center;gap:12px;padding:14px 18px;border-radius:14px;min-width:260px;max-width:380px;background:rgba(10,12,24,.98);border:1px solid var(--border);box-shadow:0 20px 50px -12px rgba(0,0,0,.9);pointer-events:auto;animation:toastIn .4s cubic-bezier(.2,.8,.2,1) backwards;font-size:.9rem;color:var(--txt)}
.toast.removing{animation:toastOut .3s forwards}
@keyframes toastIn{from{opacity:0;transform:translateX(60px)}}
@keyframes toastOut{to{opacity:0;transform:translateX(60px)}}
.toast .t-icon{width:34px;height:34px;border-radius:10px;display:grid;place-items:center;font-size:1rem;flex-shrink:0}
.toast.success{border-color:rgba(34,230,166,.5)}
.toast.success .t-icon{background:rgba(34,230,166,.15);color:var(--green)}
.toast.error{border-color:rgba(255,77,109,.5)}
.toast.error .t-icon{background:rgba(255,77,109,.15);color:var(--red)}
.toast.info .t-icon{background:rgba(0,229,255,.15);color:var(--cyan)}

.back-top{position:fixed;bottom:96px;right:24px;width:48px;height:48px;border-radius:14px;background:var(--surface2);border:1px solid var(--border);color:var(--cyan);display:grid;place-items:center;cursor:pointer;opacity:0;pointer-events:none;transition:all .3s;z-index:999}
.back-top.show{opacity:1;pointer-events:auto}
.back-top:hover{transform:translateY(-4px);border-color:var(--cyan)}
.wa-float{position:fixed;bottom:24px;left:24px;width:54px;height:54px;border-radius:50%;background:#25d366;color:#fff;display:grid;place-items:center;z-index:999;box-shadow:0 10px 30px -8px rgba(37,211,102,.7);transition:.3s;text-decoration:none}
.wa-float svg{width:26px;height:26px;fill:#fff}
.wa-float:hover{transform:scale(1.1)}
.call-float{position:fixed;bottom:90px;left:24px;width:54px;height:54px;border-radius:50%;background:var(--grad);color:#fff;display:grid;place-items:center;z-index:999;box-shadow:0 10px 30px -8px rgba(0,229,255,.7);transition:.3s;text-decoration:none;font-size:1.4rem}
.call-float:hover{transform:scale(1.1)}

@media(max-width:1024px){
  .hero-grid{grid-template-columns:1fr;gap:50px;text-align:center}
  .hero-copy .lead{margin-left:auto;margin-right:auto}
  .hero-btns,.hero-trust{justify-content:center}
  .hero-visual{height:360px;order:-1}
  .contact-grid{grid-template-columns:1fr;gap:40px}
  .footer-grid{grid-template-columns:1fr 1fr}
  .nav-cta{display:none}
  .kit-showcase{grid-template-columns:1fr;gap:40px;text-align:center}
  .kit-showcase-reverse{direction:ltr}
  .kit-highlights-grid{justify-content:center}
  .kit-detail-actions{justify-content:center}
  .stem-packages{grid-template-columns:1fr;gap:24px}
  .founders-grid{grid-template-columns:1fr;gap:24px}
  .steps-grid{grid-template-columns:repeat(2,1fr)}
}
@media(max-width:820px){
  .menu{position:fixed;top:0;right:-100%;width:min(320px,85vw);height:100vh;flex-direction:column;align-items:stretch;gap:6px;padding:90px 24px 30px;background:rgba(6,7,15,.98);backdrop-filter:blur(24px);border-left:1px solid var(--border);transition:right .4s cubic-bezier(.2,.8,.2,1);z-index:999}
  .menu.open{right:0}
  .menu a{padding:14px 18px;font-size:1rem}
  .burger{display:flex}
  .stats-strip{grid-template-columns:repeat(2,1fr);padding:28px 20px;gap:24px 14px}
  .stat:nth-child(3)::before{display:none}
  section{padding:70px 0}
  .offer-banner{font-size:.78rem;padding:8px 12px;gap:8px}
}
@media(max-width:600px){
  .hero{padding:130px 0 60px}
  .hero-visual{height:300px}
  .hero-card{padding:22px 18px}
  .hero-trust{gap:24px}
  .hero-trust b{font-size:1.3rem}
  .form-row{grid-template-columns:1fr}
  .form-card,.school-form-card,.newsletter-card{padding:24px}
  .footer-grid{grid-template-columns:1fr;gap:30px}
  .footer-bottom{flex-direction:column;text-align:center}
  .stats-strip{padding:24px 18px;gap:14px}
  .chat-fab{bottom:16px;right:16px;width:54px;height:54px;font-size:1.3rem}
  .chat-window{bottom:82px;right:16px;left:16px;width:auto}
  .toast-wrap{top:78px;right:12px;left:12px}
  .toast{min-width:auto;max-width:none}
  .kit-image-wrapper{padding:24px;min-height:240px}
  .kit-emoji{font-size:5rem}
  .kit-float-badge{font-size:.68rem;padding:6px 10px}
  .kit-highlights-grid{grid-template-columns:1fr}
  .kit-detail-actions{flex-direction:column}
  .kit-detail-actions .btn{width:100%}
  .stem-package-card{padding:32px 24px 28px}
  .stem-package-card h3{font-size:1.35rem}
  .stem-package-badge{top:16px;right:16px;font-size:.65rem}
  .back-top{bottom:78px;right:16px;width:44px;height:44px}
  .wa-float{bottom:16px;left:16px;width:48px;height:48px}
  .wa-float svg{width:22px;height:22px}
  .call-float{bottom:80px;left:16px;width:48px;height:48px;font-size:1.2rem}
  .founder-card{padding:30px 22px 24px}
  .founder-img-wrap{width:120px;height:120px}
  .founder-card h3{font-size:1.25rem}
  .comp-items{grid-template-columns:1fr}
  .comp-seq-head{padding:12px 14px}
  .comp-seq-title{font-size:.85rem}
  .steps-grid{grid-template-columns:1fr}
  .cert-preview{padding:28px 20px}
  .cert-preview .cert-name{font-size:1.4rem}
  .compare-table{font-size:.8rem}
  .compare-table th,.compare-table td{padding:12px 10px}
  .video-placeholder .play-btn{width:70px;height:70px;font-size:1.8rem}
  .video-placeholder h4{font-size:1rem}
}
@media(max-width:400px){
  .hero-btns .btn{width:100%}
  .btn{padding:13px 24px;font-size:.92rem}
  .stat+.stat::before{display:none}
}
@media(prefers-reduced-motion:reduce){
  *,*::before,*::after{animation-duration:.01ms !important;transition-duration:.01ms !important}
  .reveal{opacity:1;transform:none}
}
</style>
</head>
<body>

<!-- ============ SVG BRAND ICONS ============ -->
<svg style="position:absolute;width:0;height:0;overflow:hidden" aria-hidden="true">
  <symbol id="ic-fb" viewBox="0 0 24 24">
    <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
  </symbol>
  <symbol id="ic-ig" viewBox="0 0 24 24">
    <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/>
  </symbol>
  <symbol id="ic-yt" viewBox="0 0 24 24">
    <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
  </symbol>
  <symbol id="ic-wa" viewBox="0 0 24 24">
    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
  </symbol>
</svg>

<div class="page-loader" id="pageLoader"><div class="loader-ring"></div></div>
<div class="scroll-progress" id="scrollProgress"></div>
<div class="cursor-glow" id="cursorGlow"></div>

<div class="bg-fx">
  <div class="grid"></div>
  <div class="blob b1"></div><div class="blob b2"></div><div class="blob b3"></div>
</div>

<div class="offer-banner" id="offerBanner">
  <span>🔥 Limited Offer: Free Shipping + 30% OFF on All Kits</span>
  <span class="countdown" id="countdown">Ends in: 23:59:59</span>
  <button class="close-offer" id="closeOffer" aria-label="Close">✕</button>
</div>

<header class="nav" id="nav">
  <div class="container nav-inner">
    <a href="#home" class="logo"><span class="logo-mark">AE</span><span class="logo-txt">Aethel<em>botics</em></span></a>
    <nav class="menu" id="menu">
      <a href="#home" class="active">Home</a>
      <a href="#about">About</a>
      <a href="#kits">Kits</a>
      <a href="#video">Video</a>
      <a href="#gallery">Gallery</a>
      <a href="#founders">Founders</a>
      <a href="#faq">FAQ</a>
      <a href="#contact">Contact</a>
    </nav>
    <div class="nav-actions">
      <a href="#contact" class="btn btn-grad btn-sm nav-cta">Book Free Demo</a>
      <button class="burger" id="burger" aria-label="Menu"><span></span><span></span><span></span></button>
    </div>
  </div>
</header>
<div class="menu-backdrop" id="menuBackdrop"></div>

<section class="hero" id="home">
  <canvas id="heroCanvas"></canvas>
  <div class="container hero-grid">
    <div class="hero-copy">
      <span class="eyebrow reveal">Robotics • STEAM • Innovation</span>
      <h1 class="reveal d1">Build the Future with <span class="grad-txt shimmer">Robotics &amp; STEAM</span> Learning</h1>
      <p class="lead reveal d2">Hands-on training for <b>Class 1–12</b>, <b>BTech</b>, <b>BCA</b> &amp; <b>MCA</b> — Kits, Final Year Projects &amp; <b>STEM Lab at ₹2 Lakhs</b>.</p>
      <div class="typed-line reveal d3" id="typed">Robotics for Class 1–12<span class="cur"></span></div>
      <div class="hero-btns reveal d4">
        <a href="#contact" class="btn btn-grad">🚀 Start Your Journey</a>
        <a href="#kits" class="btn btn-ghost">📦 Explore Kits</a>
      </div>
      <div class="hero-trust reveal d5">
        <div><b data-count="8500">8,500</b><span>Students Trained</span></div>
        <div><b data-count="420">420</b><span>Projects Delivered</span></div>
        <div><b data-count="98">98</b><span>% Satisfaction</span></div>
      </div>
    </div>
    <div class="hero-visual reveal d2">
      <div class="ring r1"></div><div class="ring r2"></div><div class="ring r3"></div>
      <div class="hero-card tilt-card"><div class="chip">🧠</div><h4>STEAM Mastery Track</h4><p>Science • Tech • Engineering • Arts • Math</p></div>
    </div>
  </div>
</section>

<section style="padding:20px 0 0">
  <div class="container">
    <div class="trust-badges reveal">
      <div class="trust-badge"><span class="tb-ico">🇮🇳</span> Made in India</div>
      <div class="trust-badge"><span class="tb-ico">🚚</span> Free Shipping</div>
      <div class="trust-badge"><span class="tb-ico">🔒</span> 100% Secure Payment</div>
      <div class="trust-badge"><span class="tb-ico">🎓</span> Verified Certificate</div>
      <div class="trust-badge"><span class="tb-ico">📞</span> Lifetime Support</div>
      <div class="trust-badge"><span class="tb-ico">⭐</span> 4.9/5 Rating</div>
    </div>
  </div>
</section>

<section id="about">
  <div class="container">
    <div class="center" style="margin-bottom:50px">
      <span class="eyebrow reveal">Why Aethelbotics</span>
      <h2 class="section-title reveal d1">Learning That Actually <span class="grad-txt shimmer">Builds Things</span></h2>
      <p class="section-sub reveal d2">Real hardware, real code, real projects — guided by expert mentors.</p>
    </div>
    <div class="grid-3">
      <div class="card reveal tilt-card"><div class="icon-wrap">⚙️</div><h3>Hands-On STEAM Labs</h3><p>Assemble circuits, sensors, motors &amp; microcontrollers live.</p></div>
      <div class="card reveal d1 tilt-card"><div class="icon-wrap">🤖</div><h3>1-on-1 Mentor Support</h3><p>Dedicated doubt sessions &amp; progress tracking.</p></div>
      <div class="card reveal d2 tilt-card"><div class="icon-wrap">📄</div><h3>Final Year Projects</h3><p>Code, circuit, documentation, PPT &amp; live viva prep.</p></div>
      <div class="card reveal tilt-card"><div class="icon-wrap">📚</div><h3>STEAM Books</h3><p>Illustrated workbooks for Indian curriculum.</p></div>
      <div class="card reveal d1 tilt-card"><div class="icon-wrap">🏆</div><h3>Competition Prep</h3><p>Olympiads, science fairs &amp; hackathons.</p></div>
      <div class="card reveal d2 tilt-card"><div class="icon-wrap">💼</div><h3>Placement Support</h3><p>Resume, interviews &amp; internships for BTech/BCA/MCA.</p></div>
    </div>
  </div>
</section>

<section id="how">
  <div class="container">
    <div class="center" style="margin-bottom:20px">
      <span class="eyebrow reveal">Process</span>
      <h2 class="section-title reveal d1">How It <span class="grad-txt shimmer">Works</span></h2>
      <p class="section-sub reveal d2">Get started in 4 simple steps — from demo to building your first project.</p>
    </div>
    <div class="steps-grid">
      <div class="step reveal tilt-card"><div class="step-num">01</div><h4>Book Free Demo</h4><p>Contact form bharo — hum 24 hours me call karte hain.</p></div>
      <div class="step reveal d1 tilt-card"><div class="step-num">02</div><h4>Choose Your Kit</h4><p>ESP32 (₹3,499) ya Arduino (₹2,999) — apna level choose karo.</p></div>
      <div class="step reveal d2 tilt-card"><div class="step-num">03</div><h4>Get Kit + Guide</h4><p>Free shipping · 12+ project manual · video tutorials.</p></div>
      <div class="step reveal d3 tilt-card"><div class="step-num">04</div><h4>Build &amp; Learn</h4><p>1-on-1 mentor support · certificate · lifetime access.</p></div>
    </div>
  </div>
</section>

<section style="padding-top:0">
  <div class="container">
    <div class="stats-strip reveal">
      <div class="stat"><b data-count="8500">8,500</b><span>Students Trained</span></div>
      <div class="stat"><b data-count="420">420</b><span>Projects Delivered</span></div>
      <div class="stat"><b data-count="120">120</b><span>Partner Schools</span></div>
      <div class="stat"><b data-count="35">35</b><span>Expert Mentors</span></div>
    </div>
  </div>
</section>

<section id="programs">
  <div class="container">
    <div class="center" style="margin-bottom:50px">
      <span class="eyebrow reveal">Our Programs</span>
      <h2 class="section-title reveal d1">Courses for <span class="grad-txt shimmer">Every Level</span></h2>
    </div>
    <div class="grid-3">
      <div class="card program-card reveal tilt-card"><span class="tag">Class 1–5</span><h3>Junior Robotics &amp; STEAM</h3><p>Playful intro to science, block coding &amp; creative building.</p></div>
      <div class="card program-card reveal d1 tilt-card"><span class="tag">Class 6–8</span><h3>Robotics Foundation</h3><p>Arduino basics, sensors &amp; mini robot car.</p></div>
      <div class="card program-card reveal d2 tilt-card"><span class="tag">Class 9–12</span><h3>Advanced Robotics &amp; IoT</h3><p>Python, ESP32 IoT &amp; AI basics.</p></div>
      <div class="card program-card reveal tilt-card"><span class="tag">B.Tech</span><h3>BTech Final Year</h3><p>Embedded, IoT, AI/ML &amp; Robotics projects.</p></div>
      <div class="card program-card reveal d1 tilt-card"><span class="tag">BCA</span><h3>BCA Project Program</h3><p>Web, mobile &amp; database projects.</p></div>
      <div class="card program-card reveal d2 tilt-card"><span class="tag">MCA</span><h3>MCA Advanced Projects</h3><p>AI/ML, full-stack &amp; research guidance.</p></div>
    </div>
  </div>
</section>

<section id="kits">
  <div class="container">
    <div class="center" style="margin-bottom:50px">
      <span class="eyebrow reveal">Learning Kits</span>
      <h2 class="section-title reveal d1">Kits With <span class="grad-txt shimmer">Everything You Need</span></h2>
      <p class="section-sub reveal d2">Click "View Components" to see the complete component list with sequence-wise breakdown.</p>
    </div>
    <div class="kits-wrapper">
      <div class="kit-showcase reveal">
        <div class="kit-image-side">
          <div class="kit-image-wrapper">
            <div class="kit-image-glow"></div>
            <div class="kit-emoji">📡</div>
            <div class="kit-float-badge badge-cyan">📡 IoT Ready</div>
            <div class="kit-float-badge badge-violet">⚡ Wi-Fi + BT</div>
            <div class="kit-float-badge badge-pink">🔧 16 Components</div>
          </div>
        </div>
        <div class="kit-content-side">
          <span class="kit-badge-tag">Best Seller</span>
          <h3>ESP32 IoT Starter Kit</h3>
          <p>Perfect for beginners to learn IoT, Wi-Fi and Bluetooth projects with ESP32. Build 12+ real-world projects including Smart Home, Weather Station, Motion Detection and more.</p>
          <div class="kit-price-row">
            <span class="kit-price">₹3,499</span>
            <span class="kit-mrp">₹4,999</span>
            <span class="kit-discount">30% OFF</span>
          </div>
          <p class="kit-price-note">Free shipping · Certificate included · Lifetime support</p>
          <div class="kit-highlights-grid">
            <div class="kit-highlight-item">📦 16 Components</div>
            <div class="kit-highlight-item">📖 12+ Projects Guide</div>
            <div class="kit-highlight-item">📶 Wi-Fi + Bluetooth</div>
            <div class="kit-highlight-item">🎯 Beginner Friendly</div>
          </div>
          <button class="components-toggle" data-target="esp32-comp"><span>🔍 View All Components</span><span class="arrow">▼</span></button>
          <div class="components-panel" id="esp32-comp">
            <div class="components-inner">
              <div class="comp-sequence">
                <div class="comp-seq-head"><div class="comp-seq-icon">🧠</div><div class="comp-seq-title">Sequence 1: Main Controller</div><span class="comp-seq-count">1 Item</span></div>
                <div class="comp-items">
                  <div class="comp-item"><span class="comp-item-num">01</span><span class="comp-item-emoji">🔲</span>ESP32 Development Board</div>
                </div>
              </div>
              <div class="comp-sequence">
                <div class="comp-seq-head"><div class="comp-seq-icon">📊</div><div class="comp-seq-title">Sequence 2: Sensors</div><span class="comp-seq-count">6 Items</span></div>
                <div class="comp-items">
                  <div class="comp-item"><span class="comp-item-num">02</span><span class="comp-item-emoji">🌡️</span>DHT22 Temp &amp; Humidity Sensor</div>
                  <div class="comp-item"><span class="comp-item-num">03</span><span class="comp-item-emoji">📏</span>HC-SR04 Ultrasonic Sensor</div>
                  <div class="comp-item"><span class="comp-item-num">04</span><span class="comp-item-emoji">👁️</span>PIR Motion Sensor</div>
                  <div class="comp-item"><span class="comp-item-num">05</span><span class="comp-item-emoji">💨</span>MQ-2 Gas Sensor</div>
                  <div class="comp-item"><span class="comp-item-num">06</span><span class="comp-item-emoji">💡</span>LDR Light Sensor</div>
                  <div class="comp-item"><span class="comp-item-num">07</span><span class="comp-item-emoji">🌱</span>Soil Moisture Sensor</div>
                </div>
              </div>
              <div class="comp-sequence">
                <div class="comp-seq-head"><div class="comp-seq-icon">⚡</div><div class="comp-seq-title">Sequence 3: Output Devices / Actuators</div><span class="comp-seq-count">4 Items</span></div>
                <div class="comp-items">
                  <div class="comp-item"><span class="comp-item-num">08</span><span class="comp-item-emoji">⚙️</span>SG90 Servo Motor</div>
                  <div class="comp-item"><span class="comp-item-num">09</span><span class="comp-item-emoji">🔌</span>2-Channel Relay Module</div>
                  <div class="comp-item"><span class="comp-item-num">10</span><span class="comp-item-emoji">🔔</span>Buzzer</div>
                  <div class="comp-item"><span class="comp-item-num">11</span><span class="comp-item-emoji">💡</span>LEDs</div>
                </div>
              </div>
              <div class="comp-sequence">
                <div class="comp-seq-head"><div class="comp-seq-icon">📺</div><div class="comp-seq-title">Sequence 4: Display</div><span class="comp-seq-count">1 Item</span></div>
                <div class="comp-items">
                  <div class="comp-item"><span class="comp-item-num">12</span><span class="comp-item-emoji">🖥️</span>0.96-inch OLED Display</div>
                </div>
              </div>
              <div class="comp-sequence">
                <div class="comp-seq-head"><div class="comp-seq-icon">🔧</div><div class="comp-seq-title">Sequence 5: Basic Electronics</div><span class="comp-seq-count">4 Items</span></div>
                <div class="comp-items">
                  <div class="comp-item"><span class="comp-item-num">13</span><span class="comp-item-emoji">🔴</span>Resistors</div>
                  <div class="comp-item"><span class="comp-item-num">14</span><span class="comp-item-emoji">🔘</span>Push Buttons</div>
                  <div class="comp-item"><span class="comp-item-num">15</span><span class="comp-item-emoji">📋</span>Breadboard</div>
                  <div class="comp-item"><span class="comp-item-num">16</span><span class="comp-item-emoji">🔗</span>Jumper Wires</div>
                </div>
              </div>
            </div>
          </div>
          <div class="kit-detail-actions">
            <a href="#contact" class="btn btn-grad">Order ESP32 Kit</a>
            <a href="https://wa.me/<?= CONTACT_PHONE_RAW ?>?text=Hi%20Aethelbotics%2C%20I%20want%20to%20order%20ESP32%20IoT%20Starter%20Kit%20(%E2%82%B93%2C499)" target="_blank" rel="noopener" class="btn btn-ghost">💬 WhatsApp Order</a>
          </div>
        </div>
      </div>
      <div class="kit-showcase kit-showcase-reverse reveal d1">
        <div class="kit-image-side">
          <div class="kit-image-wrapper kit-image-wrapper-alt">
            <div class="kit-image-glow glow-violet"></div>
            <div class="kit-emoji">🤖</div>
            <div class="kit-float-badge badge-violet">💻 Beginner</div>
            <div class="kit-float-badge badge-cyan">🇮🇳 Made in India</div>
            <div class="kit-float-badge badge-pink">🔧 21 Components</div>
          </div>
        </div>
        <div class="kit-content-side">
          <span class="kit-badge-tag kit-tag-alt">Popular</span>
          <h3>Arduino IoT Starter Kit</h3>
          <p>Learn electronics and programming fundamentals with Arduino Uno R3. Ideal for students starting their robotics and IoT journey. Build 12+ hands-on projects.</p>
          <div class="kit-price-row">
            <span class="kit-price">₹2,999</span>
            <span class="kit-mrp">₹4,499</span>
            <span class="kit-discount">33% OFF</span>
          </div>
          <p class="kit-price-note">Free shipping · Certificate included · Lifetime support</p>
          <div class="kit-highlights-grid">
            <div class="kit-highlight-item">📦 21 Components</div>
            <div class="kit-highlight-item">📖 12+ Projects Guide</div>
            <div class="kit-highlight-item">🎯 Perfect for Beginners</div>
            <div class="kit-highlight-item">🇮🇳 Made in India</div>
          </div>
          <button class="components-toggle" data-target="arduino-comp"><span>🔍 View All Components</span><span class="arrow">▼</span></button>
          <div class="components-panel" id="arduino-comp">
            <div class="components-inner">
              <div class="comp-sequence">
                <div class="comp-seq-head"><div class="comp-seq-icon">🧠</div><div class="comp-seq-title">Sequence 1: Main Controller</div><span class="comp-seq-count">1 Item</span></div>
                <div class="comp-items">
                  <div class="comp-item"><span class="comp-item-num">01</span><span class="comp-item-emoji">🔲</span>Arduino UNO Board</div>
                </div>
              </div>
              <div class="comp-sequence">
                <div class="comp-seq-head"><div class="comp-seq-icon">📊</div><div class="comp-seq-title">Sequence 2: Sensors</div><span class="comp-seq-count">7 Items</span></div>
                <div class="comp-items">
                  <div class="comp-item"><span class="comp-item-num">02</span><span class="comp-item-emoji">🌡️</span>DHT11 Temp &amp; Humidity Sensor</div>
                  <div class="comp-item"><span class="comp-item-num">03</span><span class="comp-item-emoji">📏</span>HC-SR04 Ultrasonic Sensor</div>
                  <div class="comp-item"><span class="comp-item-num">04</span><span class="comp-item-emoji">👁️</span>PIR Motion Sensor</div>
                  <div class="comp-item"><span class="comp-item-num">05</span><span class="comp-item-emoji">💨</span>MQ-2 Gas Sensor</div>
                  <div class="comp-item"><span class="comp-item-num">06</span><span class="comp-item-emoji">💡</span>LDR Light Sensor</div>
                  <div class="comp-item"><span class="comp-item-num">07</span><span class="comp-item-emoji">🌱</span>Soil Moisture Sensor</div>
                  <div class="comp-item"><span class="comp-item-num">08</span><span class="comp-item-emoji">🔍</span>IR Sensor Module</div>
                </div>
              </div>
              <div class="comp-sequence">
                <div class="comp-seq-head"><div class="comp-seq-icon">⚡</div><div class="comp-seq-title">Sequence 3: Output Devices / Actuators</div><span class="comp-seq-count">4 Items</span></div>
                <div class="comp-items">
                  <div class="comp-item"><span class="comp-item-num">09</span><span class="comp-item-emoji">⚙️</span>SG90 Servo Motor</div>
                  <div class="comp-item"><span class="comp-item-num">10</span><span class="comp-item-emoji">🔌</span>2-Channel Relay Module</div>
                  <div class="comp-item"><span class="comp-item-num">11</span><span class="comp-item-emoji">🔔</span>Buzzer</div>
                  <div class="comp-item"><span class="comp-item-num">12</span><span class="comp-item-emoji">💡</span>LEDs</div>
                </div>
              </div>
              <div class="comp-sequence">
                <div class="comp-seq-head"><div class="comp-seq-icon">📺</div><div class="comp-seq-title">Sequence 4: Display</div><span class="comp-seq-count">2 Items</span></div>
                <div class="comp-items">
                  <div class="comp-item"><span class="comp-item-num">13</span><span class="comp-item-emoji">🖥️</span>16×2 LCD Display</div>
                  <div class="comp-item"><span class="comp-item-num">14</span><span class="comp-item-emoji">🔌</span>I2C LCD Module</div>
                </div>
              </div>
              <div class="comp-sequence">
                <div class="comp-seq-head"><div class="comp-seq-icon">🔧</div><div class="comp-seq-title">Sequence 5: Basic Electronics</div><span class="comp-seq-count">5 Items</span></div>
                <div class="comp-items">
                  <div class="comp-item"><span class="comp-item-num">15</span><span class="comp-item-emoji">🔴</span>Resistors</div>
                  <div class="comp-item"><span class="comp-item-num">16</span><span class="comp-item-emoji">🔘</span>Push Buttons</div>
                  <div class="comp-item"><span class="comp-item-num">17</span><span class="comp-item-emoji">🎚️</span>Potentiometer</div>
                  <div class="comp-item"><span class="comp-item-num">18</span><span class="comp-item-emoji">📋</span>Breadboard</div>
                  <div class="comp-item"><span class="comp-item-num">19</span><span class="comp-item-emoji">🔗</span>Jumper Wires</div>
                </div>
              </div>
              <div class="comp-sequence">
                <div class="comp-seq-head"><div class="comp-seq-icon">🔋</div><div class="comp-seq-title">Sequence 6: Power &amp; Connectivity</div><span class="comp-seq-count">2 Items</span></div>
                <div class="comp-items">
                  <div class="comp-item"><span class="comp-item-num">20</span><span class="comp-item-emoji">🔌</span>USB Cable</div>
                  <div class="comp-item"><span class="comp-item-num">21</span><span class="comp-item-emoji">🔋</span>9V Battery Connector</div>
                </div>
              </div>
            </div>
          </div>
          <div class="kit-detail-actions">
            <a href="#contact" class="btn btn-grad">Order Arduino Kit</a>
            <a href="https://wa.me/<?= CONTACT_PHONE_RAW ?>?text=Hi%20Aethelbotics%2C%20I%20want%20to%20order%20Arduino%20IoT%20Starter%20Kit%20(%E2%82%B92%2C999)" target="_blank" rel="noopener" class="btn btn-ghost">💬 WhatsApp Order</a>
          </div>
        </div>
      </div>
    </div>
    <p class="kit-footer-note">📦 Free shipping across India · 🎓 Certificate on completion · 📞 Lifetime mentor support</p>
  </div>
</section>

<section id="compare" style="padding-top:0">
  <div class="container">
    <div class="center" style="margin-bottom:20px">
      <span class="eyebrow reveal">Why Choose Us</span>
      <h2 class="section-title reveal d1">Aethelbotics vs <span class="grad-txt shimmer">Others</span></h2>
    </div>
    <div class="compare-wrap reveal d1">
      <table class="compare-table">
        <thead>
          <tr><th>Feature</th><th>Aethelbotics</th><th>Others</th></tr>
        </thead>
        <tbody>
          <tr><td>Complete Kit (16–21 components)</td><td class="yes">✅ Yes</td><td class="no">❌ Partial</td></tr>
          <tr><td>Live 1-on-1 Mentor Support</td><td class="yes">✅ Lifetime</td><td class="no">❌ Limited</td></tr>
          <tr><td>Final Year Project Documentation</td><td class="yes">✅ Full (Code + Report + PPT)</td><td class="no">❌ Code only</td></tr>
          <tr><td>STEM Lab Setup</td><td class="yes">✅ ₹2 Lakh</td><td class="no">❌ ₹5+ Lakh</td></tr>
          <tr><td>Free Shipping Across India</td><td class="yes">✅ Yes</td><td class="no">❌ Extra Cost</td></tr>
          <tr><td>Verified Certificate</td><td class="yes">✅ Yes</td><td class="no">❌ No</td></tr>
          <tr><td>12+ Project Guide + Video Tutorials</td><td class="yes">✅ Included</td><td class="no">❌ Not Included</td></tr>
          <tr><td>Viva Preparation Support</td><td class="yes">✅ Yes</td><td class="no">❌ No</td></tr>
        </tbody>
      </table>
    </div>
  </div>
</section>

<!-- ============ VIDEO SECTION — ENHANCED ============ -->
<section id="video" style="padding-top:0">
  <div class="container">
    <div class="center" style="margin-bottom:20px">
      <span class="eyebrow reveal">Watch Demo</span>
      <h2 class="section-title reveal d1">See It in <span class="grad-txt shimmer">Action</span></h2>
      <p class="section-sub reveal d2">Watch how our kits work — real projects built by real students.</p>
    </div>
    <div class="video-card reveal d1">
      <div class="video-particles">
        <span class="video-particle"></span>
        <span class="video-particle"></span>
        <span class="video-particle"></span>
        <span class="video-particle"></span>
        <span class="video-particle"></span>
        <span class="video-particle"></span>
      </div>
      <div class="video-badge">LIVE DEMO</div>
      <div class="video-placeholder" id="videoPlaceholder">
        <div>
          <div class="play-btn" id="playVideo">▶️</div>
          <h4>Aethelbotics — Robotics &amp; IoT Kit Demo</h4>
          <p>Click to watch on YouTube</p>
        </div>
      </div>
    </div>
  </div>
</section>

<section id="gallery">
  <div class="container">
    <div class="center" style="margin-bottom:50px">
      <span class="eyebrow reveal">Our Work</span>
      <h2 class="section-title reveal d1">Project <span class="grad-txt shimmer">Gallery</span></h2>
      <p class="section-sub reveal d2">Real projects built by our students &amp; STEM labs we've set up.</p>
    </div>
    <div class="gallery-grid">
      <div class="gallery-item reveal"><div class="gallery-placeholder">🏠</div><div class="gallery-overlay"><b>Smart Home Automation</b><span>ESP32 + Relay + DHT22</span></div></div>
      <div class="gallery-item reveal d1"><div class="gallery-placeholder">🚗</div><div class="gallery-overlay"><b>Robo Car</b><span>Arduino + Ultrasonic + Motor Driver</span></div></div>
      <div class="gallery-item reveal d2"><div class="gallery-placeholder">🌦️</div><div class="gallery-overlay"><b>Weather Station</b><span>ESP32 + DHT22 + OLED</span></div></div>
      <div class="gallery-item reveal"><div class="gallery-placeholder">🌱</div><div class="gallery-overlay"><b>Smart Irrigation</b><span>Soil Moisture + Relay + Pump</span></div></div>
      <div class="gallery-item reveal d1"><div class="gallery-placeholder">🔔</div><div class="gallery-overlay"><b>Gas Leak Detector</b><span>MQ-2 + Buzzer + LED</span></div></div>
      <div class="gallery-item reveal d2"><div class="gallery-placeholder">🏫</div><div class="gallery-overlay"><b>STEM Lab Setup</b><span>School in Delhi</span></div></div>
    </div>
  </div>
</section>

<section id="testimonials">
  <div class="container">
    <div class="center" style="margin-bottom:50px">
      <span class="eyebrow reveal">Testimonials</span>
      <h2 class="section-title reveal d1">What Students <span class="grad-txt shimmer">Say</span></h2>
      <p class="section-sub reveal d2">Real reviews from students &amp; schools across India.</p>
    </div>
    <div class="grid-3">
      <div class="testimonial-card reveal tilt-card">
        <div class="stars">★★★★★</div>
        <blockquote>"ESP32 kit se smart home project banaya — 2 din me! Mentor support zabardast. Code aur wiring guide bilkul clear tha."</blockquote>
        <div class="testimonial-author"><div class="avatar">RS</div><div><b>Rahul Sharma</b><span>BTech Final Year · Delhi</span></div></div>
      </div>
      <div class="testimonial-card reveal d1 tilt-card">
        <div class="stars">★★★★★</div>
        <blockquote>"Arduino kit se robotics foundation course kiya. Har doubt ka jawab 1-on-1 session me mila. Highly recommended for beginners!"</blockquote>
        <div class="testimonial-author"><div class="avatar">AK</div><div><b>Anjali Kumari</b><span>Class 9 · Mumbai</span></div></div>
      </div>
      <div class="testimonial-card reveal d2 tilt-card">
        <div class="stars">★★★★★</div>
        <blockquote>"School ke liye STEM Lab setup karwaya — 15 din me complete! Students ab khud robots bana rahe hain. Best investment."</blockquote>
        <div class="testimonial-author"><div class="avatar">VP</div><div><b>Vikram Patel</b><span>School Principal · Ahmedabad</span></div></div>
      </div>
      <div class="testimonial-card reveal tilt-card">
        <div class="stars">★★★★★</div>
        <blockquote>"MCA final year project ke liye full documentation + viva prep mila. 2 din pehle hi complete ho gaya!"</blockquote>
        <div class="testimonial-author"><div class="avatar">SM</div><div><b>Shreya Mehta</b><span>MCA · Pune</span></div></div>
      </div>
      <div class="testimonial-card reveal d1 tilt-card">
        <div class="stars">★★★★★</div>
        <blockquote>"BCA project me source code, report, PPT sab ready mila. Live explanation session me sab clear ho gaya."</blockquote>
        <div class="testimonial-author"><div class="avatar">AM</div><div><b>Arjun Mishra</b><span>BCA · Lucknow</span></div></div>
      </div>
      <div class="testimonial-card reveal d2 tilt-card">
        <div class="stars">★★★★★</div>
        <blockquote>"Class 6 ke bete ne 3 din me LED blinking project banaya. Itne patient teachers milna mushkil hai!"</blockquote>
        <div class="testimonial-author"><div class="avatar">PS</div><div><b>Priya Singh</b><span>Parent · Jaipur</span></div></div>
      </div>
    </div>
  </div>
</section>

<section id="certificate">
  <div class="container">
    <div class="center" style="margin-bottom:20px">
      <span class="eyebrow reveal">Certification</span>
      <h2 class="section-title reveal d1">Get a <span class="grad-txt shimmer">Verified Certificate</span></h2>
    </div>
    <div class="cert-preview reveal d1">
      <div class="cert-icon">🏆</div>
      <h3>CERTIFICATE OF COMPLETION</h3>
      <p class="cert-sub">This is to certify that</p>
      <div class="cert-name">Your Name</div>
      <p class="cert-line">has successfully completed the Robotics &amp; IoT Kit Course</p>
      <p class="cert-line" style="margin-top:6px">with 12+ hands-on projects &amp; practical training</p>
      <div class="cert-seal">✅ Verified by Aethelbotics</div>
    </div>
  </div>
</section>

<section id="founders">
  <div class="container">
    <div class="center" style="margin-bottom:20px">
      <span class="eyebrow reveal">Leadership</span>
      <h2 class="section-title reveal d1">Meet Our <span class="grad-txt shimmer">Founders</span></h2>
      <p class="section-sub reveal d2">The visionaries behind Aethelbotics — passionate about building India's next generation of innovators.</p>
    </div>
    <div class="founders-grid">
      <div class="founder-card reveal tilt-card">
        <div class="founder-glow"></div>
        <div class="founder-img-wrap">
          <img src="assets/founder-atul.jpg" alt="Atul Srivastav — Founder" class="founder-img" onerror="this.style.display='none';this.nextElementSibling.style.display='grid'">
          <div class="founder-img-fallback" style="display:none">👨‍💼</div>
          <div class="founder-badge">🚀</div>
        </div>
        <span class="founder-role">Founder &amp; CEO</span>
        <h3>Atul Srivastav</h3>
        <p class="founder-bio">Visionary engineer and educator with a passion for making robotics &amp; STEAM education accessible to every Indian student. Atul leads the mission to bring hands-on innovation into classrooms across the country.</p>
        <div class="founder-socials">
          <a href="<?= SOCIAL_INSTAGRAM ?>" target="_blank" rel="noopener" class="ig" aria-label="Instagram"><svg><use href="#ic-ig"/></svg></a>
          <a href="<?= SOCIAL_FACEBOOK ?>" target="_blank" rel="noopener" class="fb" aria-label="Facebook"><svg><use href="#ic-fb"/></svg></a>
          <a href="<?= SOCIAL_YOUTUBE ?>" target="_blank" rel="noopener" class="yt" aria-label="YouTube"><svg><use href="#ic-yt"/></svg></a>
        </div>
      </div>
      <div class="founder-card cofounder reveal d1 tilt-card">
        <div class="founder-glow"></div>
        <div class="founder-img-wrap">
          <img src="assets/cofounder-shubham.jpg" alt="Shubham Srivastav — Co-Founder" class="founder-img" onerror="this.style.display='none';this.nextElementSibling.style.display='grid'">
          <div class="founder-img-fallback" style="display:none">👨‍💻</div>
          <div class="founder-badge">⚡</div>
        </div>
        <span class="founder-role">Co-Founder &amp; CTO</span>
        <h3>Shubham Srivastav</h3>
        <p class="founder-bio">Tech innovator and mentor who drives product development, curriculum design, and technical excellence at Aethelbotics. Shubham ensures every student gets industry-grade learning with real-world projects.</p>
        <div class="founder-socials">
          <a href="<?= SOCIAL_INSTAGRAM ?>" target="_blank" rel="noopener" class="ig" aria-label="Instagram"><svg><use href="#ic-ig"/></svg></a>
          <a href="<?= SOCIAL_FACEBOOK ?>" target="_blank" rel="noopener" class="fb" aria-label="Facebook"><svg><use href="#ic-fb"/></svg></a>
          <a href="<?= SOCIAL_YOUTUBE ?>" target="_blank" rel="noopener" class="yt" aria-label="YouTube"><svg><use href="#ic-yt"/></svg></a>
        </div>
      </div>
    </div>
  </div>
</section>

<section id="stemlab">
  <div class="container">
    <div class="center" style="margin-bottom:50px">
      <span class="eyebrow reveal">For Schools</span>
      <h2 class="section-title reveal d1">We Provide <span class="grad-txt shimmer">STEM Labs</span></h2>
    </div>
    <div class="stem-packages">
      <div class="stem-package-card reveal tilt-card">
        <span class="stem-package-badge">Basic</span>
        <div class="stem-package-icon sp-basic">🧪</div>
        <h3>STEM Lab — Basic</h3>
        <p class="stem-package-desc">Starter lab for schools — Class 6–10 with essential kits.</p>
        <div class="stem-package-price"><span class="price-currency">₹</span><span class="price-amount">1,50,000</span></div>
        <p class="price-note">+ GST · One-time</p>
        <ul class="stem-package-features">
          <li><span class="check">✓</span> 20 Kits</li>
          <li><span class="check">✓</span> 1 Year Curriculum</li>
          <li><span class="check">✓</span> Teacher Training</li>
          <li><span class="check">✓</span> Workbooks</li>
        </ul>
        <a href="#contact" class="btn btn-ghost btn-block">Get Quote</a>
      </div>
      <div class="stem-package-card stem-package-premium reveal d1 tilt-card">
        <span class="stem-package-badge premium-badge">Premium ⭐</span>
        <div class="stem-package-icon sp-premium">🚀</div>
        <h3>STEM Lab — Premium</h3>
        <p class="stem-package-desc">Full AI + IoT + Robotics + 3D printer lab with 2-year curriculum.</p>
        <div class="stem-package-price"><span class="price-currency">₹</span><span class="price-amount">2,00,000</span></div>
        <p class="price-note">+ GST · One-time</p>
        <ul class="stem-package-features">
          <li><span class="check">✓</span> 40+ Kits</li>
          <li><span class="check">✓</span> 2 Year Curriculum</li>
          <li><span class="check">✓</span> 3D Printer</li>
          <li><span class="check">✓</span> Competition Prep</li>
          <li><span class="check">✓</span> Dedicated Mentor</li>
        </ul>
        <a href="#contact" class="btn btn-grad btn-block">Book Free Demo</a>
      </div>
    </div>
  </div>
</section>

<section id="faq">
  <div class="container">
    <div class="center" style="margin-bottom:40px">
      <span class="eyebrow reveal">FAQ</span>
      <h2 class="section-title reveal d1">Common <span class="grad-txt shimmer">Questions</span></h2>
    </div>
    <div style="max-width:760px;margin:0 auto">
      <div class="faq-item reveal"><button class="faq-q">Free demo le sakte hain? <span class="plus">+</span></button><div class="faq-a"><p>Haan! Contact form bharo — hum 24 hours me call karte hain aur free demo schedule karte hain.</p></div></div>
      <div class="faq-item reveal d1"><button class="faq-q">Kits shipping free hai? <span class="plus">+</span></button><div class="faq-a"><p>Haan, poore India me free shipping. Delivery 5–7 working days me hoti hai.</p></div></div>
      <div class="faq-item reveal d2"><button class="faq-q">ESP32 vs Arduino kit — kaunsa lein? <span class="plus">+</span></button><div class="faq-a"><p>ESP32 kit (₹3,499) me Wi-Fi/Bluetooth + OLED + DHT22 hai — IoT projects ke liye best. Arduino kit (₹2,999) me LCD + IR + potentiometer hai — beginners ke liye best.</p></div></div>
      <div class="faq-item reveal d3"><button class="faq-q">Final year project me kya milta hai? <span class="plus">+</span></button><div class="faq-a"><p>Complete source code, circuit diagram, live 1-on-1 explanation, report, PPT aur viva preparation — sab kuch included hai.</p></div></div>
      <div class="faq-item reveal d4"><button class="faq-q">Payment kaise karein? <span class="plus">+</span></button><div class="faq-a"><p>UPI, Credit/Debit Card, Net Banking, Wallet — sab accepted. Order ke baad payment link bhej diya jata hai. EMI option bhi available hai.</p></div></div>
      <div class="faq-item reveal"><button class="faq-q">Kit ke saath kya kya milta hai? <span class="plus">+</span></button><div class="faq-a"><p>Saare components (16–21), illustrated project manual (12+ projects), video tutorials, certificate aur lifetime mentor support.</p></div></div>
      <div class="faq-item reveal d1"><button class="faq-q">Return / refund policy kya hai? <span class="plus">+</span></button><div class="faq-a"><p>7 days return policy. Agar kit damaged ya defective aaye to full refund/replacement. Used items return nahi hote.</p></div></div>
      <div class="faq-item reveal d2"><button class="faq-q">Certificate valid hai? <span class="plus">+</span></button><div class="faq-a"><p>Haan, har certificate Aethelbotics verified hai aur course completion ke baad issued hota hai. Resume me add kar sakte ho.</p></div></div>
      <div class="faq-item reveal d3"><button class="faq-q">School ke liye bulk discount hai? <span class="plus">+</span></button><div class="faq-a"><p>Haan! 10+ kits par special discount. School enquiry form bharo ya <?= CONTACT_PHONE ?> par call karein.</p></div></div>
      <div class="faq-item reveal d4"><button class="faq-q">Online demo kaise hota hai? <span class="plus">+</span></button><div class="faq-a"><p>Zoom/Google Meet par 30-minute live session. Aap apne project ke bare me baat kar sakte ho, doubts clear kar sakte ho.</p></div></div>
      <div class="faq-item reveal"><button class="faq-q">Kit kis age ke liye hai? <span class="plus">+</span></button><div class="faq-a"><p>Class 6 se lekar college level tak. Beginners ke liye Arduino kit best hai, advanced ke liye ESP32 kit.</p></div></div>
      <div class="faq-item reveal d1"><button class="faq-q">Assembly manual milta hai? <span class="plus">+</span></button><div class="faq-a"><p>Haan, har kit ke saath illustrated assembly manual + video tutorials milte hain. Har component ka connection detail me diya hai.</p></div></div>
    </div>
  </div>
</section>

<section style="padding-top:0">
  <div class="container">
    <div class="payment-strip reveal">
      <span>💳 We Accept:</span>
      <div class="payment-badge">💰 UPI</div>
      <div class="payment-badge">💳 Credit Card</div>
      <div class="payment-badge">💳 Debit Card</div>
      <div class="payment-badge">🏦 Net Banking</div>
      <div class="payment-badge">📱 Wallet</div>
      <div class="payment-badge">📆 EMI</div>
      <div class="payment-badge">💵 Cash on Delivery</div>
    </div>
  </div>
</section>

<section id="contact">
  <div class="container">
    <div class="center" style="margin-bottom:50px">
      <span class="eyebrow reveal">Enquiry</span>
      <h2 class="section-title reveal d1">Get in <span class="grad-txt shimmer">Touch</span></h2>
    </div>
    <div class="contact-grid">
      <div class="contact-info reveal">
        <div class="contact-item"><div class="icon-wrap">📞</div><div><b>Phone / WhatsApp</b><span><a href="tel:+<?= CONTACT_PHONE_RAW ?>"><?= CONTACT_PHONE ?></a></span></div></div>
        <div class="contact-item"><div class="icon-wrap">📧</div><div><b>Email</b><span><a href="mailto:<?= CONTACT_EMAIL ?>"><?= CONTACT_EMAIL ?></a></span></div></div>
        <div class="contact-item"><div class="icon-wrap">📍</div><div><b>Address</b><span>Your City, India</span></div></div>
        <div class="contact-item"><div class="icon-wrap">🌐</div><div><b>Follow Us</b><span style="display:flex;gap:8px;flex-wrap:wrap;margin-top:6px">
          <a href="<?= SOCIAL_FACEBOOK ?>" target="_blank" rel="noopener" style="display:inline-flex;align-items:center;gap:6px;padding:7px 12px;border-radius:40px;background:rgba(24,119,242,.12);border:1px solid rgba(24,119,242,.35);color:#4d9aff;font-size:.82rem;font-weight:600;text-decoration:none"><svg style="width:16px;height:16px;fill:#4d9aff"><use href="#ic-fb"/></svg> Facebook</a>
          <a href="<?= SOCIAL_INSTAGRAM ?>" target="_blank" rel="noopener" style="display:inline-flex;align-items:center;gap:6px;padding:7px 12px;border-radius:40px;background:rgba(220,39,67,.12);border:1px solid rgba(220,39,67,.35);color:#ff5a7a;font-size:.82rem;font-weight:600;text-decoration:none"><svg style="width:16px;height:16px;fill:#ff5a7a"><use href="#ic-ig"/></svg> Instagram</a>
          <a href="<?= SOCIAL_YOUTUBE ?>" target="_blank" rel="noopener" style="display:inline-flex;align-items:center;gap:6px;padding:7px 12px;border-radius:40px;background:rgba(255,0,0,.12);border:1px solid rgba(255,0,0,.35);color:#ff4d4d;font-size:.82rem;font-weight:600;text-decoration:none"><svg style="width:16px;height:16px;fill:#ff4d4d"><use href="#ic-yt"/></svg> YouTube</a>
        </span></div></div>
      </div>
      <form class="form-card reveal d1" id="enquiryForm" action="https://formspree.io/f/<?= FORMSPREE_ID ?>" method="POST">
        <div class="form-row">
          <div class="form-group"><label>Full Name *</label><input name="name" type="text" required placeholder="Your name"></div>
          <div class="form-group"><label>Phone *</label><input name="phone" type="tel" required placeholder="+91 96168 81048"></div>
        </div>
        <div class="form-row">
          <div class="form-group"><label>Email *</label><input name="email" type="email" required placeholder="you@email.com"></div>
          <div class="form-group"><label>Program *</label>
            <select name="program" required>
              <option value="">Select program</option>
              <option>Junior Robotics (Class 1–5)</option>
              <option>Robotics Foundation (Class 6–8)</option>
              <option>Advanced Robotics &amp; IoT (Class 9–12)</option>
              <option>BTech Final Year Project</option>
              <option>BCA Project</option>
              <option>MCA Project</option>
              <option>ESP32 IoT Kit — ₹3,499</option>
              <option>Arduino IoT Kit — ₹2,999</option>
              <option>STEM Lab — Basic</option>
              <option>STEM Lab — Premium</option>
              <option>Other</option>
            </select>
          </div>
        </div>
        <div class="form-group full" style="margin-bottom:16px"><label>Message</label><textarea name="message" placeholder="Tell us your requirement..."></textarea></div>
        <button type="submit" class="btn btn-grad btn-block" id="submitBtn"><span class="btn-label">Send Enquiry</span><span class="btn-loader"></span></button>
        <div class="form-status" id="formStatus"></div>
        <p class="form-note">Powered by Formspree · Secure submission</p>
      </form>
    </div>
    <div style="margin-top:50px" class="reveal">
      <div class="school-form-card">
        <h3>🏫 School / Bulk Enquiry</h3>
        <p>10+ kits ya STEM Lab setup ke liye special pricing. Fill this form for bulk quote.</p>
        <form id="schoolForm" action="https://formspree.io/f/<?= FORMSPREE_ID ?>" method="POST">
          <input type="hidden" name="type" value="School / Bulk Enquiry">
          <div class="form-row">
            <div class="form-group"><label>School / Institute Name *</label><input name="school_name" type="text" required placeholder="ABC Public School"></div>
            <div class="form-group"><label>Contact Person *</label><input name="contact_person" type="text" required placeholder="Principal / Coordinator"></div>
          </div>
          <div class="form-row">
            <div class="form-group"><label>Phone *</label><input name="phone" type="tel" required placeholder="+91 96168 81048"></div>
            <div class="form-group"><label>Number of Kits *</label><input name="quantity" type="number" min="10" required placeholder="10+"></div>
          </div>
          <div class="form-group full" style="margin-bottom:16px"><label>Message</label><textarea name="message" placeholder="Tell us about your requirement..."></textarea></div>
          <button type="submit" class="btn btn-grad btn-block" id="schoolSubmitBtn"><span class="btn-label">Get Bulk Quote</span><span class="btn-loader"></span></button>
          <div class="form-status" id="schoolFormStatus"></div>
        </form>
      </div>
    </div>
  </div>
</section>

<section id="newsletter" style="padding-top:0">
  <div class="container">
    <div class="newsletter-card reveal">
      <h3>📬 Get Free Project Ideas</h3>
      <p>Weekly robotics &amp; IoT project ideas, tutorials and offers — straight to your inbox.</p>
      <form class="newsletter-form" id="newsletterForm" action="https://formspree.io/f/<?= FORMSPREE_ID ?>" method="POST">
        <input type="hidden" name="type" value="Newsletter">
        <input name="email" type="email" required placeholder="your@email.com">
        <button type="submit" class="btn btn-grad"><span class="btn-label">Subscribe</span><span class="btn-loader"></span></button>
      </form>
      <div class="form-status" id="newsletterStatus" style="margin-top:14px"></div>
    </div>
  </div>
</section>

<footer>
  <div class="container">
    <div class="footer-grid">
      <div class="footer-brand">
        <a href="#home" class="logo"><span class="logo-mark">AE</span><span class="logo-txt">Aethel<em>botics</em></span></a>
        <p>Robotics &amp; STEM learning across India — building the next generation of innovators.</p>
        <div class="social-links" style="margin-top:18px">
          <a href="<?= SOCIAL_FACEBOOK ?>" target="_blank" rel="noopener" class="fb" aria-label="Facebook"><svg><use href="#ic-fb"/></svg></a>
          <a href="<?= SOCIAL_INSTAGRAM ?>" target="_blank" rel="noopener" class="ig" aria-label="Instagram"><svg><use href="#ic-ig"/></svg></a>
          <a href="<?= SOCIAL_YOUTUBE ?>" target="_blank" rel="noopener" class="yt" aria-label="YouTube"><svg><use href="#ic-yt"/></svg></a>
          <a href="<?= SOCIAL_WHATSAPP ?>" target="_blank" rel="noopener" class="wa" aria-label="WhatsApp"><svg><use href="#ic-wa"/></svg></a>
        </div>
      </div>
      <div class="footer-col"><h5>Programs</h5><ul><li><a href="#programs">Class 1–5</a></li><li><a href="#programs">Class 6–8</a></li><li><a href="#programs">Class 9–12</a></li><li><a href="#programs">BTech / BCA / MCA</a></li></ul></div>
      <div class="footer-col"><h5>Company</h5><ul><li><a href="#about">About</a></li><li><a href="#founders">Founders</a></li><li><a href="#kits">Kits</a></li><li><a href="#stemlab">STEM Lab</a></li><li><a href="#gallery">Gallery</a></li><li><a href="#contact">Contact</a></li></ul></div>
      <div class="footer-col"><h5>Follow Us</h5><ul>
        <li><a href="<?= SOCIAL_FACEBOOK ?>" target="_blank" rel="noopener">Facebook</a></li>
        <li><a href="<?= SOCIAL_INSTAGRAM ?>" target="_blank" rel="noopener">Instagram</a></li>
        <li><a href="<?= SOCIAL_YOUTUBE ?>" target="_blank" rel="noopener">YouTube</a></li>
        <li><a href="<?= SOCIAL_WHATSAPP ?>" target="_blank" rel="noopener">WhatsApp</a></li>
      </ul></div>
    </div>
    <div class="footer-bottom">
      <span>© <span id="year"></span> Aethelbotics. All rights reserved.</span>
      <span>Made with ❤️ in India</span>
    </div>
  </div>
</footer>

<a href="<?= SOCIAL_WHATSAPP ?>" class="wa-float" target="_blank" rel="noopener" aria-label="WhatsApp"><svg><use href="#ic-wa"/></svg></a>
<a href="tel:+<?= CONTACT_PHONE_RAW ?>" class="call-float" aria-label="Call Now">📞</a>
<button class="back-top" id="backTop" aria-label="Top">🚀</button>

<button class="chat-fab" id="chatFab" aria-label="Chat">💬<span class="notif">1</span></button>
<div class="chat-window" id="chatWindow">
  <div class="chat-head"><div class="bot-avatar">🤖</div><div class="bot-info"><b>Aethel Assistant</b><span>Online now</span></div><button class="chat-close" id="chatClose">✕</button></div>
  <div class="chat-body" id="chatBody"></div>
  <div class="chat-quick" id="chatQuick">
    <button data-q="ESP32 kit price?">ESP32 Kit</button>
    <button data-q="Arduino kit price?">Arduino Kit</button>
    <button data-q="Free demo?">Free demo</button>
    <button data-q="STEM Lab price?">STEM Lab</button>
  </div>
  <div class="chat-foot"><input id="chatInput" placeholder="Type..."><button id="chatSend">➤</button></div>
</div>

<div class="toast-wrap" id="toastWrap"></div>

<script>
'use strict';
const FORMSPREE_URL = 'https://formspree.io/f/<?= FORMSPREE_ID ?>';
const YT_VIDEO_ID = '<?= YT_VIDEO_ID ?>';

window.addEventListener('load', () => setTimeout(() => document.getElementById('pageLoader')?.classList.add('hide'), 400));
document.getElementById('year').textContent = new Date().getFullYear();

const progress = document.getElementById('scrollProgress');
const nav = document.getElementById('nav');
const backTop = document.getElementById('backTop');
window.addEventListener('scroll', () => {
  const sc = window.scrollY;
  const h = document.documentElement.scrollHeight - window.innerHeight;
  if(progress) progress.style.width = (sc/h*100) + '%';
  nav?.classList.toggle('scrolled', sc > 40);
  backTop?.classList.toggle('show', sc > 500);
});

const glow = document.getElementById('cursorGlow');
if(glow){
  window.addEventListener('mousemove', e => {
    glow.style.opacity = '1';
    glow.style.left = e.clientX + 'px';
    glow.style.top = e.clientY + 'px';
  });
}

const burger = document.getElementById('burger');
const menu = document.getElementById('menu');
const backdrop = document.getElementById('menuBackdrop');
const closeMenu = () => { burger?.classList.remove('open'); menu?.classList.remove('open'); backdrop?.classList.remove('show'); };
burger?.addEventListener('click', () => { burger.classList.toggle('open'); menu.classList.toggle('open'); backdrop.classList.toggle('show'); });
backdrop?.addEventListener('click', closeMenu);
menu?.querySelectorAll('a').forEach(a => a.addEventListener('click', closeMenu));

const sections = document.querySelectorAll('section[id]');
const navLinks = document.querySelectorAll('.menu a');
const ioNav = new IntersectionObserver(entries => {
  entries.forEach(e => {
    if(e.isIntersecting){
      const id = e.target.id;
      navLinks.forEach(a => a.classList.toggle('active', a.getAttribute('href') === '#'+id));
    }
  });
}, {rootMargin:'-40% 0px -55% 0px'});
sections.forEach(s => ioNav.observe(s));

const ioReveal = new IntersectionObserver(entries => {
  entries.forEach(e => { if(e.isIntersecting){ e.target.classList.add('in'); ioReveal.unobserve(e.target); } });
}, {threshold:0.1});
document.querySelectorAll('.reveal').forEach(el => ioReveal.observe(el));

document.querySelectorAll('.tilt-card').forEach(card => {
  card.addEventListener('mousemove', e => {
    const r = card.getBoundingClientRect();
    const px = (e.clientX-r.left)/r.width - .5;
    const py = (e.clientY-r.top)/r.height - .5;
    card.style.transform = `perspective(900px) rotateY(${px*8}deg) rotateX(${-py*8}deg) translateY(-6px)`;
  });
  card.addEventListener('mouseleave', () => card.style.transform = '');
});

const ioCount = new IntersectionObserver(entries => {
  entries.forEach(e => {
    if(!e.isIntersecting) return;
    const el = e.target;
    const target = +el.dataset.count;
    const start = performance.now();
    const dur = 1800;
    function tick(now){
      const p = Math.min((now-start)/dur, 1);
      const eased = 1 - Math.pow(1-p, 3);
      el.textContent = Math.floor(target*eased).toLocaleString('en-IN');
      if(p<1) requestAnimationFrame(tick);
      else el.textContent = target.toLocaleString('en-IN');
    }
    requestAnimationFrame(tick);
    ioCount.unobserve(el);
  });
}, {threshold:0.5});
document.querySelectorAll('[data-count]').forEach(el => ioCount.observe(el));

const typedEl = document.getElementById('typed');
if(typedEl){
  const phrases = ['Robotics for Class 1–12','BTech Final Year Projects','STEM Lab Setup in Schools','IoT Kits & Mentorship','AI & Computer Vision Basics'];
  let pi=0, ci=0, deleting=false;
  const cur = typedEl.querySelector('.cur');
  function type(){
    const text = phrases[pi];
    if(!deleting){
      ci++; typedEl.textContent = text.slice(0,ci); typedEl.appendChild(cur);
      if(ci === text.length){ deleting = true; return setTimeout(type, 1600); }
      setTimeout(type, 70);
    } else {
      ci--; typedEl.textContent = text.slice(0,ci); typedEl.appendChild(cur);
      if(ci === 0){ deleting = false; pi = (pi+1)%phrases.length; return setTimeout(type, 300); }
      setTimeout(type, 35);
    }
  }
  type();
}

document.querySelectorAll('.faq-q').forEach(b => b.addEventListener('click', () => b.parentElement.classList.toggle('open')));
backTop?.addEventListener('click', () => window.scrollTo({top:0,behavior:'smooth'}));

document.querySelectorAll('.btn').forEach(btn => {
  btn.addEventListener('click', e => {
    const r = btn.getBoundingClientRect();
    const rip = document.createElement('span');
    rip.className = 'ripple';
    const size = Math.max(r.width, r.height);
    rip.style.width = rip.style.height = size+'px';
    rip.style.left = (e.clientX-r.left-size/2)+'px';
    rip.style.top = (e.clientY-r.top-size/2)+'px';
    btn.appendChild(rip);
    setTimeout(() => rip.remove(), 600);
  });
});

document.querySelectorAll('.components-toggle').forEach(btn => {
  btn.addEventListener('click', () => {
    const target = document.getElementById(btn.dataset.target);
    if(!target) return;
    const isOpen = btn.classList.contains('open');
    btn.classList.toggle('open');
    target.classList.toggle('open');
    btn.querySelector('span:first-child').textContent = isOpen ? '🔍 View All Components' : '🔼 Hide Components';
  });
});

const offerBanner = document.getElementById('offerBanner');
const closeOffer = document.getElementById('closeOffer');
closeOffer?.addEventListener('click', () => offerBanner.classList.add('hide'));

function updateCountdown(){
  const now = new Date();
  const end = new Date(now);
  end.setHours(23,59,59,999);
  const diff = end - now;
  if(diff <= 0){ document.getElementById('countdown').textContent = 'Ends in: 00:00:00'; return; }
  const h = Math.floor(diff / 3600000);
  const m = Math.floor((diff % 3600000) / 60000);
  const s = Math.floor((diff % 60000) / 1000);
  document.getElementById('countdown').textContent = `Ends in: ${String(h).padStart(2,'0')}:${String(m).padStart(2,'0')}:${String(s).padStart(2,'0')}`;
}
if(offerBanner) { updateCountdown(); setInterval(updateCountdown, 1000); }

/* ============ VIDEO — YOUTUBE EMBED ============ */
const playVideo = document.getElementById('playVideo');
const videoPlaceholder = document.getElementById('videoPlaceholder');
playVideo?.addEventListener('click', () => {
  const placeholder = document.getElementById('videoPlaceholder');
  placeholder.innerHTML = `<iframe src="https://www.youtube.com/embed/${YT_VIDEO_ID}?autoplay=1&rel=0" allow="autoplay; encrypted-media; picture-in-picture" allowfullscreen></iframe>`;
});

(function(){
  const canvas = document.getElementById('heroCanvas');
  if(!canvas) return;
  const ctx = canvas.getContext('2d');
  let w, h, particles = [];
  function resize(){ w = canvas.width = canvas.offsetWidth; h = canvas.height = canvas.offsetHeight; }
  function init(){
    particles = [];
    const count = Math.min(70, Math.floor(w*h/20000));
    for(let i=0;i<count;i++) particles.push({x:Math.random()*w,y:Math.random()*h,vx:(Math.random()-.5)*.6,vy:(Math.random()-.5)*.6,r:Math.random()*2+1});
  }
  function draw(){
    ctx.clearRect(0,0,w,h);
    for(let i=0;i<particles.length;i++){
      const p = particles[i];
      p.x += p.vx; p.y += p.vy;
      if(p.x<0||p.x>w) p.vx*=-1;
      if(p.y<0||p.y>h) p.vy*=-1;
      ctx.beginPath(); ctx.arc(p.x,p.y,p.r,0,Math.PI*2); ctx.fillStyle='rgba(0,229,255,.7)'; ctx.fill();
      for(let j=i+1;j<particles.length;j++){
        const q = particles[j];
        const d = Math.hypot(p.x-q.x, p.y-q.y);
        if(d<120){ ctx.beginPath(); ctx.moveTo(p.x,p.y); ctx.lineTo(q.x,q.y); ctx.strokeStyle=`rgba(168,85,247,${.18*(1-d/120)})`; ctx.stroke(); }
      }
    }
    requestAnimationFrame(draw);
  }
  resize(); init(); draw();
  window.addEventListener('resize', () => { resize(); init(); });
})();

window.toast = function(msg, type='info'){
  const wrap = document.getElementById('toastWrap');
  const icons = {success:'✓', error:'✕', info:'i'};
  const div = document.createElement('div');
  div.className = 'toast ' + type;
  div.innerHTML = `<div class="t-icon">${icons[type]||'i'}</div><div>${msg}</div>`;
  wrap.appendChild(div);
  setTimeout(() => { div.classList.add('removing'); setTimeout(()=>div.remove(), 300); }, 4000);
};

async function submitFormspree(form, btn, statusEl, successMsg){
  statusEl.className = 'form-status';
  statusEl.textContent = '';
  const data = new FormData(form);
  const required = ['name','phone','email','program'];
  if(required.some(k => data.get(k) === null || data.get(k) === '')){
    statusEl.className = 'form-status error show';
    statusEl.textContent = 'Please fill all required fields';
    return;
  }
  btn.classList.add('loading');
  try{
    const res = await fetch(FORMSPREE_URL, { method:'POST', body:data, headers:{'Accept':'application/json'} });
    if(res.ok){
      statusEl.className = 'form-status success show';
      statusEl.textContent = successMsg;
      form.reset();
      toast(successMsg, 'success');
    } else {
      const err = await res.json().catch(()=>({}));
      statusEl.className = 'form-status error show';
      statusEl.textContent = err.error || 'Submission failed. Please try again.';
      toast('Submission failed', 'error');
    }
  } catch(err){
    statusEl.className = 'form-status error show';
    statusEl.textContent = 'Network error. Please try again.';
    toast('Network error', 'error');
  } finally {
    btn.classList.remove('loading');
  }
}

const enquiryForm = document.getElementById('enquiryForm');
const submitBtn = document.getElementById('submitBtn');
const formStatus = document.getElementById('formStatus');
enquiryForm?.addEventListener('submit', e => {
  e.preventDefault();
  submitFormspree(enquiryForm, submitBtn, formStatus, '✓ Enquiry sent! We will contact you soon.');
});

const schoolForm = document.getElementById('schoolForm');
const schoolSubmitBtn = document.getElementById('schoolSubmitBtn');
const schoolFormStatus = document.getElementById('schoolFormStatus');
schoolForm?.addEventListener('submit', e => {
  e.preventDefault();
  schoolFormStatus.className = 'form-status';
  schoolFormStatus.textContent = '';
  const data = new FormData(schoolForm);
  const required = ['school_name','contact_person','phone','quantity'];
  if(required.some(k => !data.get(k))){
    schoolFormStatus.className = 'form-status error show';
    schoolFormStatus.textContent = 'Please fill all required fields';
    return;
  }
  schoolSubmitBtn.classList.add('loading');
  fetch(FORMSPREE_URL, { method:'POST', body:data, headers:{'Accept':'application/json'} })
    .then(res => {
      if(res.ok){
        schoolFormStatus.className = 'form-status success show';
        schoolFormStatus.textContent = '✓ Bulk quote request sent! We will contact you within 24 hours.';
        schoolForm.reset();
        toast('Bulk quote sent!', 'success');
      } else {
        throw new Error('fail');
      }
    })
    .catch(() => {
      schoolFormStatus.className = 'form-status error show';
      schoolFormStatus.textContent = 'Network error. Please try again.';
      toast('Network error', 'error');
    })
    .finally(() => schoolSubmitBtn.classList.remove('loading'));
});

const newsletterForm = document.getElementById('newsletterForm');
const newsletterStatus = document.getElementById('newsletterStatus');
newsletterForm?.addEventListener('submit', e => {
  e.preventDefault();
  newsletterStatus.className = 'form-status';
  newsletterStatus.textContent = '';
  const data = new FormData(newsletterForm);
  if(!data.get('email')){
    newsletterStatus.className = 'form-status error show';
    newsletterStatus.textContent = 'Please enter your email';
    return;
  }
  const btn = newsletterForm.querySelector('button');
  btn.classList.add('loading');
  fetch(FORMSPREE_URL, { method:'POST', body:data, headers:{'Accept':'application/json'} })
    .then(res => {
      if(res.ok){
        newsletterStatus.className = 'form-status success show';
        newsletterStatus.textContent = '✓ Subscribed! Check your inbox.';
        newsletterForm.reset();
        toast('Subscribed!', 'success');
      } else {
        throw new Error('fail');
      }
    })
    .catch(() => {
      newsletterStatus.className = 'form-status error show';
      newsletterStatus.textContent = 'Network error. Please try again.';
    })
    .finally(() => btn.classList.remove('loading'));
});

(function(){
  const fab = document.getElementById('chatFab');
  const win = document.getElementById('chatWindow');
  const close = document.getElementById('chatClose');
  const body = document.getElementById('chatBody');
  const input = document.getElementById('chatInput');
  const sendBtn = document.getElementById('chatSend');
  const quick = document.getElementById('chatQuick');
  if(!fab) return;

  const replies = [
    {k:['esp32','esp'], a:'ESP32 IoT Starter Kit — ₹3,499 (16 components, 12+ projects, Wi-Fi + Bluetooth, OLED display). Free shipping! 📡'},
    {k:['arduino','uno'], a:'Arduino IoT Starter Kit — ₹2,999 (21 components, 12+ projects, LCD + IR + potentiometer). Free shipping! 🤖'},
    {k:['price','kit','cost','rate','kitna'], a:'ESP32 Kit ₹3,499 | Arduino Kit ₹2,999. Dono me free shipping + certificate + lifetime support. 🚚'},
    {k:['demo','free','trial'], a:'Free demo ke liye Contact section me form bharo — hum 24 hours me call karenge. 📞'},
    {k:['stem','lab','school'], a:'STEM Lab Basic ₹1.5 Lakh, Premium ₹2 Lakh (3D printer + 2-year curriculum + competition prep).'},
    {k:['project','final','btech','bca','mca','year'], a:'Final year projects me code, circuit, live explanation, report, PPT & viva prep sab included. 🎓'},
    {k:['class','student'], a:'Class 1–5 (Junior), 6–8 (Foundation), 9–12 (Advanced IoT).'},
    {k:['founder','atul','shubham'], a:'Our founders: Atul Srivastav (Founder & CEO) and Shubham Srivastav (Co-Founder & CTO). 🚀'},
    {k:['contact','call','phone','whatsapp'], a:'Call/WhatsApp: <?= CONTACT_PHONE ?> | Email: <?= CONTACT_EMAIL ?>'},
    {k:['youtube','instagram','facebook','social'], a:'YouTube: @Airoboticsbyatulsir | Instagram: @aethelbotics5331 | Facebook: Aethelbotics'},
    {k:['payment','upi','emi'], a:'UPI, Credit/Debit Card, Net Banking, Wallet, EMI, COD — sab accepted. 💳'},
    {k:['shipping','delivery','kitne din'], a:'Free shipping poore India me. Delivery 5-7 working days. 🚚'},
    {k:['hello','hi','hey'], a:'Namaste! 🙏 Kits, courses ya STEM Lab — kya jaanna hai?'}
  ];
  function addMsg(text, who='bot'){
    const div = document.createElement('div');
    div.className = 'msg ' + who; div.textContent = text;
    body.appendChild(div); body.scrollTop = body.scrollHeight;
  }
  function showTyping(){
    const div = document.createElement('div');
    div.className = 'msg bot typing';
    div.innerHTML = '<span class="dot"></span><span class="dot"></span><span class="dot"></span>';
    body.appendChild(div); body.scrollTop = body.scrollHeight;
    return div;
  }
  function reply(text){
    const t = text.toLowerCase();
    let found = replies.find(r => r.k.some(k => t.includes(k))) || {a:'Contact form bharo ya <?= CONTACT_PHONE ?> par call karein. 😊'};
    const typ = showTyping();
    setTimeout(() => { typ.remove(); addMsg(found.a, 'bot'); }, 800);
  }
  fab.addEventListener('click', () => {
    win.classList.toggle('open');
    fab.querySelector('.notif')?.remove();
    if(win.classList.contains('open') && body.children.length === 0){
      setTimeout(() => addMsg('Namaste! 🙏 Main Aethel Assistant hoon. Kya jaanna hai?', 'bot'), 300);
    }
  });
  close.addEventListener('click', () => win.classList.remove('open'));
  function send(text){
    const msg = (text ?? input.value).trim();
    if(!msg) return;
    addMsg(msg, 'user'); input.value = ''; reply(msg);
  }
  sendBtn.addEventListener('click', () => send());
  input.addEventListener('keydown', e => { if(e.key === 'Enter') send(); });
  quick.querySelectorAll('button').forEach(b => b.addEventListener('click', () => send(b.dataset.q)));
})();
</script>
</body>
</html>
