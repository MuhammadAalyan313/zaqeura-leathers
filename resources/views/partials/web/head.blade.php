<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>AURA — Redefine Your Style</title>
<script src="https://cdn.tailwindcss.com"></script>
<script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,700;1,400;1,500&family=Syne:wght@400;500;600;700;800&family=Inter:wght@300;400;500&display=swap" rel="stylesheet">

<script>
tailwind.config = {
  theme: {
    extend: {
      fontFamily: {
        display: ['Playfair Display','serif'],
        heading: ['Syne','sans-serif'],
        body: ['Inter','sans-serif'],
      },
      colors: {
        ink:   '#0B0B0F',
        void:  '#080810',
        pearl: '#F5F3EF',
        mist:  '#E8E5DF',
        warm:  '#C8B89A',
        ember: '#E8643A',
        sage:  '#7B9E87',
        sky:   '#5B8FD4',
      }
    }
  }
}
</script>

<style>
*{margin:0;padding:0;box-sizing:border-box}
:root{--ink:#0B0B0F;--pearl:#F5F3EF;--warm:#C8B89A;--ember:#E8643A}
html{scroll-behavior:smooth;cursor:none}
body{font-family:'Inter',sans-serif;background:var(--ink);color:var(--pearl);overflow-x:hidden}

/* Custom Cursor */
#cursor{position:fixed;width:10px;height:10px;background:var(--warm);border-radius:50%;pointer-events:none;z-index:9999;transition:transform .15s ease,width .3s ease,height .3s ease,background .3s ease;transform:translate(-50%,-50%)}
#cursor-trail{position:fixed;width:36px;height:36px;border:1px solid rgba(200,184,154,.35);border-radius:50%;pointer-events:none;z-index:9998;transition:transform .4s ease;transform:translate(-50%,-50%)}
.cursor-expand #cursor{width:50px;height:50px;background:rgba(200,184,154,.12);border:1px solid var(--warm)}
.cursor-expand #cursor-trail{width:8px;height:8px;border:none;background:var(--warm)}

/* Scrollbar */
::-webkit-scrollbar{width:3px}
::-webkit-scrollbar-track{background:#0B0B0F}
::-webkit-scrollbar-thumb{background:var(--warm);border-radius:2px}

/* Mesh bg */
.mesh-bg{background:radial-gradient(ellipse 80% 60% at 20% 10%,rgba(200,184,154,.07) 0%,transparent 60%),radial-gradient(ellipse 60% 80% at 80% 90%,rgba(232,100,58,.05) 0%,transparent 60%),#0B0B0F}

/* Glass */
.glass{background:rgba(245,243,239,.04);backdrop-filter:blur(20px) saturate(1.5);border:1px solid rgba(245,243,239,.08)}
.glass-warm{background:rgba(200,184,154,.06);backdrop-filter:blur(16px);border:1px solid rgba(200,184,154,.15)}

/* Animations */
@keyframes float{0%,100%{transform:translateY(0)}50%{transform:translateY(-18px)}}
@keyframes marquee{from{transform:translateX(0)}to{transform:translateX(-50%)}}
@keyframes fadeUp{from{opacity:0;transform:translateY(40px)}to{opacity:1;transform:translateY(0)}}
@keyframes scaleIn{from{opacity:0;transform:scale(.94)}to{opacity:1;transform:scale(1)}}
@keyframes shimmer{0%{background-position:-200% center}100%{background-position:200% center}}
@keyframes spin{from{transform:rotate(0deg)}to{transform:rotate(360deg)}}
@keyframes pulse-ring{0%{transform:scale(1);opacity:.7}100%{transform:scale(2.4);opacity:0}}
@keyframes slideRight{from{width:0}to{width:78%}}

.a-up{animation:fadeUp .9s cubic-bezier(.22,1,.36,1) both}
.a-up2{animation:fadeUp .9s .15s cubic-bezier(.22,1,.36,1) both}
.a-up3{animation:fadeUp .9s .3s cubic-bezier(.22,1,.36,1) both}
.a-up4{animation:fadeUp .9s .45s cubic-bezier(.22,1,.36,1) both}
.a-scale{animation:scaleIn .8s cubic-bezier(.22,1,.36,1) both}

/* Text effects */
.text-gradient{background:linear-gradient(135deg,#F5F3EF 0%,#C8B89A 40%,#F5F3EF 100%);background-size:200% auto;-webkit-background-clip:text;-webkit-text-fill-color:transparent;animation:shimmer 4s linear infinite}
.text-ember-glow{color:var(--ember);text-shadow:0 0 40px rgba(232,100,58,.45),0 0 80px rgba(232,100,58,.2)}

/* Nav */
.nav-link{font-family:'Syne',sans-serif;font-size:12px;font-weight:500;letter-spacing:.12em;text-transform:uppercase;position:relative;color:rgba(245,243,239,.5);transition:color .3s ease}
.nav-link::after{content:'';position:absolute;bottom:-2px;left:0;right:0;height:1px;background:var(--warm);transform:scaleX(0);transform-origin:center;transition:transform .4s cubic-bezier(.22,1,.36,1)}
.nav-link:hover{color:var(--pearl)}
.nav-link:hover::after,.nav-link.sale-link{color:var(--ember)}
.nav-link:hover::after{transform:scaleX(1)}

/* Buttons */
.btn-p{display:inline-flex;align-items:center;gap:10px;background:var(--warm);color:var(--ink);font-family:'Syne',sans-serif;font-size:11px;font-weight:700;letter-spacing:.15em;text-transform:uppercase;padding:16px 36px;cursor:none;position:relative;overflow:hidden;transition:all .4s ease}
.btn-p::before{content:'';position:absolute;inset:0;background:linear-gradient(90deg,transparent,rgba(255,255,255,.2),transparent);transform:translateX(-100%);transition:transform .6s ease}
.btn-p:hover::before{transform:translateX(100%)}
.btn-p:hover{background:#D4C5AA;transform:translateY(-2px);box-shadow:0 20px 40px rgba(200,184,154,.25)}
.btn-s{display:inline-flex;align-items:center;gap:10px;background:transparent;color:var(--pearl);font-family:'Syne',sans-serif;font-size:11px;font-weight:600;letter-spacing:.15em;text-transform:uppercase;padding:15px 36px;border:1px solid rgba(245,243,239,.18);cursor:none;transition:all .4s ease}
.btn-s:hover{border-color:var(--warm);color:var(--warm);transform:translateY(-2px)}
.btn-g{display:inline-flex;align-items:center;gap:8px;color:var(--warm);background:none;border:none;cursor:none;font-family:'Syne',sans-serif;font-size:11px;font-weight:600;letter-spacing:.12em;text-transform:uppercase;transition:gap .3s ease}
.btn-g:hover{gap:14px}

/* Product card */
.p-card{position:relative;overflow:hidden;transition:transform .5s cubic-bezier(.22,1,.36,1)}
.p-card:hover{transform:translateY(-8px)}
.p-card .pi img{transition:transform .8s cubic-bezier(.22,1,.36,1)}
.p-card:hover .pi img{transform:scale(1.08)}
.p-card .p-overlay{position:absolute;inset:0;background:linear-gradient(to top,rgba(8,8,16,.9) 0%,transparent 55%);opacity:0;transition:opacity .4s ease}
.p-card:hover .p-overlay{opacity:1}
.p-card .p-actions{position:absolute;bottom:-60px;left:0;right:0;transition:bottom .4s cubic-bezier(.22,1,.36,1);z-index:10}
.p-card:hover .p-actions{bottom:16px}

/* Category card */
.c-card{position:relative;overflow:hidden;cursor:none;transition:transform .5s cubic-bezier(.22,1,.36,1)}
.c-card::after{content:'';position:absolute;inset:0;background:linear-gradient(to top,rgba(8,8,16,.85) 0%,rgba(8,8,16,.1) 60%,transparent 100%)}
.c-card:hover{transform:scale(1.02)}
.c-card img{transition:transform .8s cubic-bezier(.22,1,.36,1)}
.c-card:hover img{transform:scale(1.1)}
.c-content{position:absolute;bottom:0;left:0;right:0;z-index:2;padding:24px}

/* Badges */
.b-new{font-family:'Syne',sans-serif;font-size:9px;font-weight:700;letter-spacing:.12em;text-transform:uppercase;padding:4px 10px;background:rgba(123,158,135,.2);color:#7B9E87;border:1px solid rgba(123,158,135,.3)}
.b-sale{font-family:'Syne',sans-serif;font-size:9px;font-weight:700;letter-spacing:.12em;text-transform:uppercase;padding:4px 10px;background:rgba(232,100,58,.15);color:#E8643A;border:1px solid rgba(232,100,58,.3)}
.b-hot{font-family:'Syne',sans-serif;font-size:9px;font-weight:700;letter-spacing:.12em;text-transform:uppercase;padding:4px 10px;background:rgba(91,143,212,.15);color:#5B8FD4;border:1px solid rgba(91,143,212,.3)}

/* Misc */
.eyebrow{display:flex;align-items:center;gap:12px;font-family:'Syne',sans-serif;font-size:10px;font-weight:700;letter-spacing:.2em;text-transform:uppercase;color:var(--warm);margin-bottom:16px}
.eyebrow::before{content:'';display:block;width:32px;height:1px;background:var(--warm)}
.line{height:1px;background:linear-gradient(90deg,transparent,rgba(200,184,154,.25),transparent)}
.stars{color:#C8B89A;font-size:11px;letter-spacing:1px}
.orb{position:absolute;border-radius:50%;filter:blur(80px);pointer-events:none}
.marquee-track{display:inline-flex;animation:marquee 28s linear infinite;white-space:nowrap}
.live-dot{width:8px;height:8px;border-radius:50%;background:#7B9E87;position:relative;display:inline-block}
.live-dot::after{content:'';position:absolute;inset:0;border-radius:50%;background:#7B9E87;animation:pulse-ring 2s ease-out infinite}
.hover-u{position:relative;display:inline-block}
.hover-u::after{content:'';position:absolute;bottom:0;left:0;height:1px;width:0;background:var(--warm);transition:width .4s cubic-bezier(.22,1,.36,1)}
.hover-u:hover::after{width:100%}
.card-t{background:rgba(245,243,239,.03);border:1px solid rgba(245,243,239,.07);transition:all .4s ease}
.card-t:hover{background:rgba(200,184,154,.05);border-color:rgba(200,184,154,.15);transform:translateY(-4px)}
.newsletter-input{background:rgba(245,243,239,.05);border:1px solid rgba(245,243,239,.1);color:var(--pearl);font-family:'Inter',sans-serif;font-size:13px;padding:16px 24px;outline:none;transition:border-color .3s ease,background .3s ease;width:100%}
.newsletter-input::placeholder{color:rgba(245,243,239,.3)}
.newsletter-input:focus{border-color:var(--warm);background:rgba(200,184,154,.05)}
#scroll-bar{position:fixed;top:0;left:0;height:2px;background:linear-gradient(90deg,var(--warm),var(--ember));z-index:9990;transition:width .1s ease;width:0}

/* Cart sidebar */
.cart-side{position:fixed;top:0;right:0;bottom:0;width:min(400px,92vw);background:#0F0F18;border-left:1px solid rgba(245,243,239,.08);z-index:1000;transform:translateX(100%);transition:transform .5s cubic-bezier(.22,1,.36,1);overflow-y:auto}
.cart-side.open{transform:translateX(0)}
.cart-back{position:fixed;inset:0;background:rgba(0,0,0,.6);z-index:999;opacity:0;pointer-events:none;transition:opacity .4s ease}
.cart-back.open{opacity:1;pointer-events:all}

.checkout-label {
    display: block;
    font-family: 'Syne', sans-serif;
    font-size: 10px;
    font-weight: 600;
    letter-spacing: .15em;
    text-transform: uppercase;
    color: rgba(245,243,239,.4);
    margin-bottom: 8px;
}
.checkout-input {
    width: 100%;
    background: rgba(245,243,239,.04);
    border: 1px solid rgba(245,243,239,.1);
    color: #F5F3EF;
    font-family: 'Inter', sans-serif;
    font-size: 13px;
    padding: 14px 18px;
    outline: none;
    transition: border-color .3s ease, background .3s ease;
    border-radius: 2px;
}
.checkout-input::placeholder { color: rgba(245,243,239,.25); }
.checkout-input:focus { border-color: #C8B89A; background: rgba(200,184,154,.04); }
</style>
</head>