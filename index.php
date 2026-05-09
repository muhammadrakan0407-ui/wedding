<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Undangan Pernikahan — Rizky & Nadira</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300;1,400&family=Great+Vibes&family=Jost:wght@300;400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
/* ══════════════════════════════════════════
   VARIABLES
══════════════════════════════════════════ */
:root {
  --gold:#C9A84C; --gold-light:#E2C97E; --gold-pale:#F0E0A0;
  --cream:#FAF6EE; --champagne:#F5E6C8; --warm-white:#FDFAF4;
  --beige:#EDE3D0; --brown-soft:#8B6F47;
  --text-dark:#3A2E22; --text-mid:#6B5740; --text-light:#A08B72;
  --glass:rgba(255,255,255,0.18); --glass-border:rgba(201,168,76,0.25);
  --shadow:0 8px 32px rgba(139,111,71,0.12);
  --shadow-deep:0 20px 60px rgba(58,46,34,0.15);
}

/* ══════════════════════════════════════════
   RESET & BASE
══════════════════════════════════════════ */
*,*::before,*::after { box-sizing:border-box; margin:0; padding:0; }
html { scroll-behavior:smooth; }
body { font-family:'Jost',sans-serif; background:var(--cream); color:var(--text-dark); overflow-x:hidden; }
::-webkit-scrollbar { width:5px; }
::-webkit-scrollbar-track { background:var(--cream); }
::-webkit-scrollbar-thumb { background:var(--gold); border-radius:3px; }

/* ══════════════════════════════════════════
   LOADING
══════════════════════════════════════════ */
#loading {
  position:fixed; inset:0; z-index:9999;
  background:var(--text-dark);
  display:flex; flex-direction:column; align-items:center; justify-content:center; gap:20px;
  transition:opacity .8s, visibility .8s;
}
#loading.hidden { opacity:0; visibility:hidden; }
.ld-ring { width:76px; height:76px; border:1px solid var(--gold-pale); border-radius:50%; display:flex; align-items:center; justify-content:center; position:relative; animation:spin 4s linear infinite; }
.ld-ring::before { content:''; position:absolute; inset:10px; border-radius:50%; border:1px solid rgba(201,168,76,.35); animation:spin 2s linear infinite reverse; }
.ld-ring i { color:var(--gold); font-size:1.3rem; }
@keyframes spin { to { transform:rotate(360deg); } }
.ld-text { color:var(--gold-light); font-family:'Cormorant Garamond',serif; font-size:.9rem; letter-spacing:4px; text-transform:uppercase; }
.ld-bar { width:140px; height:1px; background:rgba(201,168,76,.15); position:relative; overflow:hidden; }
.ld-bar::after { content:''; position:absolute; left:-100%; top:0; width:100%; height:100%; background:linear-gradient(90deg,transparent,var(--gold),transparent); animation:ldSlide 1.6s ease-in-out infinite; }
@keyframes ldSlide { to { left:100%; } }

/* ══════════════════════════════════════════
   OPENING SCREEN
══════════════════════════════════════════ */
#opening {
  position:fixed; inset:0; z-index:999;
  display:flex; flex-direction:column; align-items:center; justify-content:center; text-align:center;
  background: linear-gradient(160deg,rgba(58,46,34,.92) 0%,rgba(22,16,10,.96) 100%),
              url('https://images.unsplash.com/photo-1519741497674-611481863552?w=1600&q=80') center/cover no-repeat;
  transition:opacity .8s, visibility .8s; overflow:hidden;
}
#opening.hidden { opacity:0; visibility:hidden; pointer-events:none; }
#opening::before { content:''; position:absolute; inset:0; background:radial-gradient(ellipse at 50% 60%,rgba(201,168,76,.07) 0%,transparent 70%); pointer-events:none; }
.op-line { width:1px; height:55px; background:linear-gradient(to bottom,transparent,var(--gold),transparent); margin-bottom:22px; }
.op-sub  { font-size:.7rem; letter-spacing:5px; text-transform:uppercase; color:var(--gold-light); margin-bottom:14px; opacity:0; animation:fadeUp .7s ease .3s forwards; }
.op-names { font-family:'Great Vibes',cursive; font-size:clamp(3rem,10vw,5.5rem); color:#fff; line-height:1.1; text-shadow:0 4px 20px rgba(201,168,76,.25); opacity:0; animation:fadeUp .7s ease .55s forwards; }
.op-names span { color:var(--gold-light); }
.op-div { display:flex; align-items:center; gap:12px; margin:18px 0; opacity:0; animation:fadeUp .7s ease .8s forwards; }
.op-div::before,.op-div::after { content:''; width:55px; height:1px; background:linear-gradient(to right,transparent,var(--gold-light)); }
.op-div::after { background:linear-gradient(to left,transparent,var(--gold-light)); }
.op-div i { color:var(--gold-light); font-size:.6rem; }
.op-date { font-family:'Cormorant Garamond',serif; color:var(--champagne); font-size:1rem; letter-spacing:3px; opacity:0; animation:fadeUp .7s ease 1s forwards; }
.btn-open {
  margin-top:28px; padding:13px 38px; border:1px solid var(--gold); background:transparent;
  color:var(--gold-light); font-family:'Jost',sans-serif; font-size:.75rem; letter-spacing:3px;
  text-transform:uppercase; cursor:pointer; position:relative; overflow:hidden; transition:color .4s;
  opacity:0; animation:fadeUp .7s ease 1.2s forwards;
}
.btn-open::before { content:''; position:absolute; inset:0; background:var(--gold); transform:scaleX(0); transform-origin:left; transition:transform .4s ease; }
.btn-open:hover::before { transform:scaleX(1); }
.btn-open:hover { color:var(--text-dark); }
.btn-open span { position:relative; z-index:1; }

/* ══════════════════════════════════════════
   NAVBAR
══════════════════════════════════════════ */
#navbar {
  position:fixed; top:0; left:0; right:0; z-index:100;
  padding:10px 24px;
  display:flex; align-items:center; justify-content:space-between;
  background:rgba(253,250,244,.92); backdrop-filter:blur(16px);
  border-bottom:1px solid rgba(201,168,76,.12);
  transform:translateY(-100%); transition:transform .5s ease;
}
#navbar.visible { transform:translateY(0); }
.nav-logo { font-family:'Great Vibes',cursive; font-size:1.5rem; color:var(--gold); }
.nav-links { display:flex; gap:22px; list-style:none; }
.nav-links a { font-size:.67rem; letter-spacing:2px; text-transform:uppercase; color:var(--text-mid); text-decoration:none; transition:color .3s; }
.nav-links a:hover { color:var(--gold); }
.nav-right { display:flex; align-items:center; gap:10px; }
.nav-music-btn { background:none; border:none; cursor:pointer; color:var(--gold); font-size:1rem; transition:transform .3s; padding:5px; }
.nav-music-btn:hover { transform:scale(1.15); }
.nav-admin-btn {
  display:inline-flex; align-items:center; gap:6px;
  padding:6px 13px; border:1px solid rgba(201,168,76,.28); background:transparent;
  color:var(--text-light); font-family:'Jost',sans-serif; font-size:.62rem; letter-spacing:2px;
  text-transform:uppercase; cursor:pointer; transition:all .3s; white-space:nowrap;
}
.nav-admin-btn:hover { border-color:var(--gold); color:var(--gold); background:rgba(201,168,76,.06); }
.nav-admin-btn i { font-size:.72rem; }
@media(max-width:640px) {
  .nav-links { display:none; }
  .nav-admin-btn span { display:none; }
  .nav-admin-btn { padding:6px 9px; }
}

/* ══════════════════════════════════════════
   ADMIN LOGIN MODAL
══════════════════════════════════════════ */
#admin-modal {
  display:none; position:fixed; inset:0; z-index:8500;
  background:rgba(0,0,0,.72); backdrop-filter:blur(8px);
  align-items:center; justify-content:center; padding:20px;
}
#admin-modal.active { display:flex; }
.adm-box { background:#16120d; border:1px solid rgba(201,168,76,.22); max-width:360px; width:100%; position:relative; animation:scaleIn .25s ease; }
.adm-box::before { content:''; position:absolute; top:0; left:0; right:0; height:1px; background:linear-gradient(90deg,transparent,var(--gold),transparent); }
.adm-head { padding:20px 22px 16px; border-bottom:1px solid rgba(201,168,76,.1); display:flex; align-items:center; justify-content:space-between; }
.adm-title { font-family:'Cormorant Garamond',serif; font-size:1.2rem; font-weight:300; color:var(--champagne); }
.adm-close { background:none; border:none; cursor:pointer; color:var(--text-light); font-size:1rem; transition:color .2s, transform .3s; padding:4px; }
.adm-close:hover { color:var(--gold-light); transform:rotate(90deg); }
.adm-body { padding:24px; }
.adm-label { display:block; font-size:.63rem; letter-spacing:2px; text-transform:uppercase; color:var(--gold-light); margin-bottom:7px; }
.adm-pw-wrap { position:relative; }
.adm-input { width:100%; padding:11px 40px 11px 13px; background:rgba(255,255,255,.04); border:1px solid rgba(201,168,76,.2); color:var(--champagne); font-family:'Jost',sans-serif; font-size:.88rem; outline:none; transition:border-color .3s; letter-spacing:2px; }
.adm-input:focus { border-color:var(--gold); }
.adm-input::placeholder { color:rgba(201,168,76,.25); letter-spacing:1px; }
.adm-eye { position:absolute; right:11px; top:50%; transform:translateY(-50%); background:none; border:none; cursor:pointer; color:rgba(201,168,76,.4); font-size:.82rem; transition:color .2s; padding:4px; }
.adm-eye:hover { color:var(--gold-light); }
.adm-err { min-height:1.1em; font-size:.75rem; color:#e07070; margin-top:8px; text-align:center; }
.adm-btn { width:100%; margin-top:14px; padding:12px; background:transparent; border:1px solid var(--gold); color:var(--gold-light); font-family:'Jost',sans-serif; font-size:.7rem; letter-spacing:3px; text-transform:uppercase; cursor:pointer; position:relative; overflow:hidden; transition:color .35s; }
.adm-btn::before { content:''; position:absolute; inset:0; background:var(--gold); transform:scaleX(0); transform-origin:left; transition:transform .35s ease; }
.adm-btn:hover::before { transform:scaleX(1); }
.adm-btn:hover { color:var(--text-dark); }
.adm-btn span { position:relative; z-index:1; }
.adm-btn i { position:relative; z-index:1; margin-right:6px; }

/* ══════════════════════════════════════════
   SECTION COMMON
══════════════════════════════════════════ */
section { position:relative; }
.section-header { text-align:center; margin-bottom:52px; }
.eyebrow { display:inline-block; font-size:.68rem; letter-spacing:4px; text-transform:uppercase; color:var(--gold); margin-bottom:10px; }
.sec-title { font-family:'Cormorant Garamond',serif; font-size:clamp(1.9rem,5vw,2.9rem); font-weight:300; color:var(--text-dark); line-height:1.2; }
.sec-title em { font-style:italic; color:var(--brown-soft); }
.sec-rule { display:flex; align-items:center; justify-content:center; gap:10px; margin:14px auto 0; max-width:180px; }
.sec-rule::before,.sec-rule::after { content:''; flex:1; height:1px; background:linear-gradient(to right,transparent,var(--gold)); }
.sec-rule::after { background:linear-gradient(to left,transparent,var(--gold)); }
.sec-rule i { color:var(--gold); font-size:.55rem; }

/* ANIMATIONS */
.reveal { opacity:0; transform:translateY(28px); transition:opacity .7s ease, transform .7s ease; }
.reveal.visible { opacity:1; transform:translateY(0); }
@keyframes fadeUp { from { opacity:0; transform:translateY(18px); } to { opacity:1; transform:translateY(0); } }
@keyframes scaleIn { from { opacity:0; transform:scale(.92); } to { opacity:1; transform:scale(1); } }

/* ══════════════════════════════════════════
   HERO
══════════════════════════════════════════ */
#hero {
  min-height:100vh; display:flex; align-items:center; justify-content:center; text-align:center;
  padding:100px 24px 60px;
  background: linear-gradient(180deg,rgba(250,246,238,0) 0%,var(--cream) 92%),
              url('https://images.unsplash.com/photo-1591604129939-f1efa4d9f7fa?w=1600&q=80') center 30%/cover no-repeat;
  position:relative;
}
#hero::after { content:''; position:absolute; inset:0; background:rgba(250,246,238,.52); pointer-events:none; }
.hero-inner { position:relative; z-index:1; max-width:700px; margin:0 auto; }
.hero-eyebrow { font-size:.7rem; letter-spacing:5px; text-transform:uppercase; color:var(--gold); margin-bottom:18px; }
.hero-names { font-family:'Great Vibes',cursive; font-size:clamp(3.5rem,12vw,7rem); line-height:1; color:var(--text-dark); text-shadow:0 2px 20px rgba(201,168,76,.18); }
.hero-and { font-size:clamp(2rem,6vw,3.5rem); color:var(--gold); display:block; }
.hero-date-box { margin:28px auto; display:inline-flex; align-items:center; gap:18px; padding:14px 28px; border:1px solid var(--gold-light); background:rgba(255,255,255,.5); backdrop-filter:blur(8px); }
.hd-item { text-align:center; }
.hd-num { font-family:'Cormorant Garamond',serif; font-size:1.9rem; font-weight:300; color:var(--text-dark); line-height:1; }
.hd-label { font-size:.6rem; letter-spacing:2px; text-transform:uppercase; color:var(--text-light); margin-top:2px; }
.hd-sep { color:var(--gold); font-size:1.1rem; }
.hero-verse { font-family:'Cormorant Garamond',serif; font-style:italic; font-size:.97rem; color:var(--text-mid); max-width:420px; margin:0 auto; line-height:1.85; }

/* ══════════════════════════════════════════
   COUNTDOWN
══════════════════════════════════════════ */
#countdown { padding:76px 24px; background:var(--text-dark); position:relative; overflow:hidden; }
#countdown::before { content:''; position:absolute; inset:0; background:radial-gradient(ellipse at 50% 50%,rgba(201,168,76,.06) 0%,transparent 70%); }
#countdown .sec-title { color:var(--champagne); }
#countdown .eyebrow { color:var(--gold-light); }
#countdown .sec-rule::before { background:linear-gradient(to right,transparent,var(--gold-light)); }
#countdown .sec-rule::after  { background:linear-gradient(to left,transparent,var(--gold-light)); }
#countdown .sec-rule i { color:var(--gold-light); }
.cd-grid { display:flex; justify-content:center; gap:14px; flex-wrap:wrap; }
.cd-card { min-width:86px; padding:22px 14px; background:var(--glass); border:1px solid var(--glass-border); backdrop-filter:blur(12px); text-align:center; position:relative; }
.cd-card::before { content:''; position:absolute; top:0; left:0; right:0; height:1px; background:linear-gradient(90deg,transparent,var(--gold),transparent); }
.cd-num { font-family:'Cormorant Garamond',serif; font-size:2.7rem; font-weight:300; color:var(--gold-light); line-height:1; }
.cd-label { font-size:.6rem; letter-spacing:3px; text-transform:uppercase; color:var(--text-light); margin-top:5px; }
.cd-done { font-family:'Cormorant Garamond',serif; font-size:1.4rem; font-style:italic; color:var(--gold-light); text-align:center; letter-spacing:2px; padding:20px; }

/* ══════════════════════════════════════════
   DETAIL ACARA
══════════════════════════════════════════ */
#acara { padding:96px 24px; background:var(--warm-white); }
.acara-grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(250px,1fr)); gap:22px; max-width:880px; margin:0 auto 44px; }
.acara-card { padding:34px 26px; border:1px solid var(--beige); background:rgba(255,255,255,.7); backdrop-filter:blur(8px); text-align:center; position:relative; overflow:hidden; transition:transform .3s, box-shadow .3s; }
.acara-card::before { content:''; position:absolute; top:0; left:0; right:0; height:2px; background:linear-gradient(90deg,transparent,var(--gold),transparent); }
.acara-card:hover { transform:translateY(-4px); box-shadow:var(--shadow-deep); }
.acara-icon { width:52px; height:52px; border:1px solid var(--gold-light); border-radius:50%; display:flex; align-items:center; justify-content:center; margin:0 auto 18px; color:var(--gold); font-size:1.2rem; }
.acara-type { font-size:.65rem; letter-spacing:3px; text-transform:uppercase; color:var(--gold); margin-bottom:7px; }
.acara-name { font-family:'Cormorant Garamond',serif; font-size:1.4rem; font-weight:300; color:var(--text-dark); margin-bottom:10px; }
.acara-time { font-size:.82rem; color:var(--text-mid); margin-bottom:4px; }
.acara-place { font-size:.79rem; color:var(--text-light); line-height:1.65; }
.map-wrap { max-width:880px; margin:0 auto; border:1px solid var(--beige); overflow:hidden; }
.map-wrap iframe { display:block; width:100%; height:340px; border:none; }
.btn-gold { display:inline-flex; align-items:center; gap:8px; padding:12px 30px; border:1px solid var(--gold); background:transparent; color:var(--gold); font-family:'Jost',sans-serif; font-size:.72rem; letter-spacing:2px; text-transform:uppercase; text-decoration:none; cursor:pointer; position:relative; overflow:hidden; transition:color .4s; margin-top:18px; }
.btn-gold::before { content:''; position:absolute; inset:0; background:var(--gold); transform:scaleX(0); transform-origin:left; transition:transform .4s ease; }
.btn-gold:hover::before { transform:scaleX(1); }
.btn-gold:hover { color:#fff; }
.btn-gold span,.btn-gold i { position:relative; z-index:1; }

/* ══════════════════════════════════════════
   GALERI — Masonry Dynamic
══════════════════════════════════════════ */
#galeri { padding:96px 24px; background:var(--cream); }
/* Masonry columns — foto portrait & landscape tampil natural */
.gallery-masonry {
  columns: 3; column-gap: 8px;
  max-width: 960px; margin: 0 auto;
}
@media(max-width:640px) { .gallery-masonry { columns: 2; } }
@media(max-width:360px) { .gallery-masonry { columns: 1; } }
.gallery-item {
  break-inside: avoid;
  margin-bottom: 8px;
  overflow: hidden;
  cursor: pointer;
  position: relative;
  display: block;
  background: var(--beige);
}
/* Foto tampil ukuran aslinya — tidak di-crop */
.gallery-item img {
  width: 100%; height: auto; display: block;
  transition: transform .55s ease;
}
.gallery-item:hover img { transform: scale(1.04); }
.g-overlay {
  position: absolute; inset: 0;
  background: rgba(58,46,34,0);
  display: flex; align-items: center; justify-content: center;
  transition: background .3s;
}
.gallery-item:hover .g-overlay { background: rgba(58,46,34,.35); }
.g-overlay i {
  color: #fff; font-size: 1.4rem;
  opacity: 0; transform: scale(.7);
  transition: opacity .3s, transform .3s;
}
.gallery-item:hover .g-overlay i { opacity: 1; transform: scale(1); }
.gallery-empty {
  text-align: center; padding: 60px 20px;
  color: var(--text-light);
  font-family: 'Cormorant Garamond', serif;
  font-size: 1.1rem; font-style: italic;
}
/* Lightbox */
#lightbox { display:none; position:fixed; inset:0; z-index:9000; background:rgba(0,0,0,.95); align-items:center; justify-content:center; padding:16px; }
#lightbox.active { display:flex; }
/* Prev/Next arrows */
.lb-arrow {
  position: absolute; top: 50%; transform: translateY(-50%);
  background: rgba(255,255,255,.08); border: 1px solid rgba(201,168,76,.2);
  color: var(--gold-light); font-size: 1rem;
  width: 42px; height: 42px; cursor: pointer;
  display: flex; align-items: center; justify-content: center;
  transition: background .2s; z-index: 1;
}
.lb-arrow:hover { background: rgba(201,168,76,.18); }
#lb-prev { left: 10px; }
#lb-next { right: 10px; }
#lightbox img { max-width:90vw; max-height:85vh; object-fit:contain; border:1px solid rgba(201,168,76,.25); animation:scaleIn .3s ease; }
#lb-close { position:absolute; top:18px; right:22px; color:var(--gold-light); font-size:1.5rem; cursor:pointer; background:none; border:none; transition:transform .3s; }
#lb-close:hover { transform:rotate(90deg); }

/* ══════════════════════════════════════════
   LOVE STORY
══════════════════════════════════════════ */
#lovestory { padding:96px 24px; background:var(--warm-white); }
.timeline { max-width:620px; margin:0 auto; position:relative; }
.timeline::before { content:''; position:absolute; left:50%; top:0; bottom:0; width:1px; background:linear-gradient(to bottom,transparent,var(--gold),transparent); transform:translateX(-50%); }
.tl-item { display:flex; margin-bottom:44px; position:relative; }
.tl-item:nth-child(odd)  { flex-direction:row; }
.tl-item:nth-child(even) { flex-direction:row-reverse; }
.tl-content { flex:1; padding:22px; background:rgba(255,255,255,.75); border:1px solid var(--beige); backdrop-filter:blur(6px); max-width:calc(50% - 30px); transition:transform .3s, box-shadow .3s; }
.tl-content:hover { transform:translateY(-3px); box-shadow:var(--shadow); }
.tl-item:nth-child(odd)  .tl-content { margin-right:auto; text-align:right; }
.tl-item:nth-child(even) .tl-content { margin-left:auto; text-align:left; }
.tl-dot { position:absolute; left:50%; top:20px; transform:translateX(-50%); width:34px; height:34px; border-radius:50%; background:var(--cream); border:1px solid var(--gold); display:flex; align-items:center; justify-content:center; color:var(--gold); font-size:.7rem; z-index:1; }
.tl-year  { font-size:.62rem; letter-spacing:3px; text-transform:uppercase; color:var(--gold); margin-bottom:5px; }
.tl-title { font-family:'Cormorant Garamond',serif; font-size:1.15rem; color:var(--text-dark); margin-bottom:5px; }
.tl-desc  { font-size:.8rem; color:var(--text-light); line-height:1.7; }
@media(max-width:540px) {
  .timeline::before { left:17px; }
  .tl-item { flex-direction:column !important; padding-left:50px; }
  .tl-content { max-width:100%; text-align:left !important; margin:0 !important; }
  .tl-dot { left:0; top:0; }
}

/* ══════════════════════════════════════════
   AMPLOP DIGITAL (DANA / OVO)
══════════════════════════════════════════ */
#amplop { padding:96px 24px; background:var(--text-dark); position:relative; overflow:hidden; }
#amplop::before { content:''; position:absolute; inset:0; background:radial-gradient(ellipse at 70% 30%,rgba(201,168,76,.06) 0%,transparent 60%); }
#amplop .sec-title { color:var(--champagne); }
#amplop .eyebrow { color:var(--gold-light); }
#amplop .sec-rule::before { background:linear-gradient(to right,transparent,var(--gold-light)); }
#amplop .sec-rule::after  { background:linear-gradient(to left,transparent,var(--gold-light)); }
#amplop .sec-rule i { color:var(--gold-light); }
.amplop-inner { max-width:720px; margin:0 auto; }
.amplop-note { text-align:center; font-family:'Cormorant Garamond',serif; font-style:italic; color:var(--text-light); font-size:.93rem; line-height:1.8; margin-bottom:36px; }
.amplop-cards { display:grid; grid-template-columns:repeat(auto-fit,minmax(260px,1fr)); gap:20px; }
.amplop-card {
  background:rgba(255,255,255,.04); border:1px solid rgba(201,168,76,.18);
  padding:28px 24px; position:relative; overflow:hidden;
  transition:transform .3s, box-shadow .3s;
}
.amplop-card::before { content:''; position:absolute; top:0; left:0; right:0; height:1px; background:linear-gradient(90deg,transparent,var(--gold),transparent); }
.amplop-card:hover { transform:translateY(-3px); box-shadow:0 16px 40px rgba(0,0,0,.3); }
.amplop-logo { display:flex; align-items:center; gap:12px; margin-bottom:18px; }
.amplop-icon {
  width:44px; height:44px; border-radius:12px;
  display:flex; align-items:center; justify-content:center;
  font-size:1.3rem; font-weight:700; font-family:'Jost',sans-serif;
  flex-shrink:0;
}
.amplop-icon.dana { background:linear-gradient(135deg,#118EEA,#0070D1); color:#fff; font-size:.9rem; letter-spacing:-.5px; }
.amplop-icon.ovo  { background:linear-gradient(135deg,#4C3494,#6A4CC7); color:#fff; font-size:.9rem; }
.amplop-provider { font-size:.72rem; letter-spacing:3px; text-transform:uppercase; color:var(--gold-light); }
.amplop-provider small { display:block; font-size:.65rem; letter-spacing:1px; color:var(--text-dim,var(--text-light)); margin-top:2px; text-transform:none; }
.amplop-divider { width:100%; height:1px; background:rgba(201,168,76,.12); margin:14px 0; }
.amplop-nama { font-family:'Cormorant Garamond',serif; font-size:1.05rem; color:var(--champagne); margin-bottom:6px; }
.amplop-nomor { font-family:'Jost',sans-serif; font-size:1.25rem; font-weight:500; color:var(--gold-light); letter-spacing:2px; margin-bottom:16px; word-break:break-all; }
.btn-open-app {
  display:flex; align-items:center; justify-content:center; gap:8px; width:100%;
  padding:12px 16px;
  color:#fff; font-family:'Jost',sans-serif; font-size:.72rem; letter-spacing:2px;
  text-transform:uppercase; cursor:pointer; border:none;
  transition:filter .3s, transform .2s; text-decoration:none;
}
.btn-open-app:hover { filter:brightness(1.12); transform:translateY(-1px); }
.btn-open-app.dana-btn { background:linear-gradient(135deg,#118EEA,#0070D1); }
.btn-open-app.ovo-btn  { background:linear-gradient(135deg,#4C3494,#6A4CC7); }
.btn-copy {
  display:inline-flex; align-items:center; gap:7px; width:100%;
  padding:9px 16px; justify-content:center; margin-top:7px;
  background:transparent; border:1px solid rgba(201,168,76,.2);
  color:rgba(201,168,76,.6); font-family:'Jost',sans-serif; font-size:.64rem; letter-spacing:2px;
  text-transform:uppercase; cursor:pointer; transition:all .3s; position:relative; overflow:hidden;
}
.btn-copy::before { content:''; position:absolute; inset:0; background:rgba(201,168,76,.1); transform:scaleX(0); transform-origin:left; transition:transform .3s ease; }
.btn-copy:hover::before { transform:scaleX(1); }
.btn-copy:hover { border-color:rgba(201,168,76,.45); color:var(--gold-light); }
.btn-copy span, .btn-copy i { position:relative; z-index:1; }
.amplop-hidden { display:none; }

/* ══════════════════════════════════════════
   RSVP
══════════════════════════════════════════ */
#rsvp { padding:96px 24px; background:linear-gradient(160deg,var(--text-dark) 0%,#1a140e 100%); position:relative; }
#rsvp::before { content:''; position:absolute; inset:0; background:radial-gradient(ellipse at 30% 40%,rgba(201,168,76,.05) 0%,transparent 60%); }
#rsvp .sec-title { color:var(--champagne); }
#rsvp .eyebrow   { color:var(--gold-light); }
#rsvp .sec-rule::before { background:linear-gradient(to right,transparent,var(--gold-light)); }
#rsvp .sec-rule::after  { background:linear-gradient(to left,transparent,var(--gold-light)); }
#rsvp .sec-rule i { color:var(--gold-light); }
.rsvp-box { max-width:500px; margin:0 auto; padding:38px; background:rgba(255,255,255,.04); border:1px solid rgba(201,168,76,.18); backdrop-filter:blur(12px); }
.rsvp-box::before { content:''; display:block; width:60px; height:1px; background:var(--gold); margin:0 auto 28px; }
.fg { margin-bottom:18px; }
.fg label { display:block; font-size:.67rem; letter-spacing:2px; text-transform:uppercase; color:var(--gold-light); margin-bottom:7px; }
.fg input { width:100%; padding:11px 14px; background:rgba(255,255,255,.05); border:1px solid rgba(201,168,76,.22); color:var(--champagne); font-family:'Jost',sans-serif; font-size:.86rem; outline:none; transition:border-color .3s; -webkit-appearance:none; }
.fg input::placeholder { color:rgba(201,168,76,.3); }
.fg input:focus { border-color:var(--gold); }
.status-pills { display:flex; gap:10px; }
.s-pill { flex:1; display:flex; align-items:center; justify-content:center; gap:7px; padding:12px 10px; background:rgba(255,255,255,.03); border:1px solid rgba(201,168,76,.18); color:rgba(201,168,76,.45); font-family:'Cormorant Garamond',serif; font-size:.95rem; cursor:pointer; transition:all .3s; }
.s-pill i { font-size:.8rem; transition:transform .3s; }
.s-pill:hover { border-color:rgba(201,168,76,.45); color:var(--gold-light); background:rgba(201,168,76,.05); }
.s-pill.pill-hadir { border-color:rgba(74,200,80,.45); background:rgba(74,200,80,.08); color:#7dda83; }
.s-pill.pill-tidak { border-color:rgba(220,100,100,.45); background:rgba(220,100,100,.08); color:#e08888; }
.btn-send { width:100%; padding:13px; background:transparent; border:1px solid var(--gold); color:var(--gold-light); font-family:'Jost',sans-serif; font-size:.72rem; letter-spacing:3px; text-transform:uppercase; cursor:pointer; position:relative; overflow:hidden; transition:color .4s; margin-top:6px; }
.btn-send::before { content:''; position:absolute; inset:0; background:var(--gold); transform:scaleX(0); transform-origin:left; transition:transform .4s ease; }
.btn-send:hover::before { transform:scaleX(1); }
.btn-send:hover { color:var(--text-dark); }
.btn-send span { position:relative; z-index:1; }
.form-note { margin-top:10px; min-height:1.2em; text-align:center; font-size:.78rem; }

/* ══════════════════════════════════════════
   UCAPAN
══════════════════════════════════════════ */
#ucapan { padding:96px 24px; background:var(--cream); }
.ucapan-inner { max-width:800px; margin:0 auto; display:grid; grid-template-columns:1fr 1fr; gap:36px; }
@media(max-width:680px) { .ucapan-inner { grid-template-columns:1fr; } }
.uc-form { padding:30px; background:rgba(255,255,255,.7); border:1px solid var(--beige); backdrop-filter:blur(8px); }
.uc-label { display:block; font-size:.67rem; letter-spacing:2px; text-transform:uppercase; color:var(--gold); margin-bottom:7px; }
.uc-input { width:100%; padding:11px 14px; background:rgba(250,246,238,.8); border:1px solid var(--beige); color:var(--text-dark); font-family:'Jost',sans-serif; font-size:.86rem; outline:none; margin-bottom:10px; transition:border-color .3s; resize:vertical; }
.uc-input:focus { border-color:var(--gold); }
.uc-input::placeholder { color:var(--text-light); }
.uc-list { display:flex; flex-direction:column; gap:11px; max-height:460px; overflow-y:auto; }
.uc-list::-webkit-scrollbar { width:3px; }
.uc-list::-webkit-scrollbar-thumb { background:var(--gold); }
.uc-card { padding:15px 16px; background:rgba(255,255,255,.75); border:1px solid var(--beige); border-left:2px solid var(--gold); animation:fadeUp .4s ease; }
.uc-top { display:flex; align-items:center; gap:9px; margin-bottom:7px; }
.uc-avatar { width:34px; height:34px; border-radius:50%; background:linear-gradient(135deg,var(--gold),var(--brown-soft)); display:flex; align-items:center; justify-content:center; color:#fff; font-size:.85rem; font-family:'Cormorant Garamond',serif; font-weight:600; flex-shrink:0; }
.uc-sender { font-size:.83rem; font-weight:500; color:var(--text-dark); }
.uc-time { font-size:.68rem; color:var(--text-light); margin-left:auto; }
.uc-text { font-size:.81rem; color:var(--text-mid); line-height:1.75; font-style:italic; }
.list-empty { text-align:center; padding:28px; color:var(--text-light); font-size:.83rem; }

/* ══════════════════════════════════════════
   PENUTUP
══════════════════════════════════════════ */
#penutup { padding:96px 24px; text-align:center; background:var(--text-dark); position:relative; overflow:hidden; }
#penutup::before { content:''; position:absolute; inset:0; background:radial-gradient(ellipse at 25% 75%,rgba(201,168,76,.05) 0%,transparent 55%),radial-gradient(ellipse at 75% 25%,rgba(201,168,76,.05) 0%,transparent 55%); }
.pt-line { width:100px; height:1px; background:linear-gradient(90deg,transparent,var(--gold),transparent); margin:0 auto 36px; }
.pt-title { font-family:'Great Vibes',cursive; font-size:clamp(2.4rem,8vw,3.8rem); color:var(--gold-light); margin-bottom:18px; }
.pt-text { font-family:'Cormorant Garamond',serif; font-size:1rem; color:var(--champagne); max-width:460px; margin:0 auto 28px; line-height:1.95; font-style:italic; }
.pt-family { font-size:.75rem; letter-spacing:3px; text-transform:uppercase; color:var(--text-light); }
.pt-family strong { color:var(--gold); }
.footer { padding:18px; text-align:center; border-top:1px solid rgba(201,168,76,.08); font-size:.67rem; letter-spacing:1px; color:rgba(160,139,114,.4); }

/* ══════════════════════════════════════════
   SCROLL TOP + TOAST
══════════════════════════════════════════ */
#scrollTop { position:fixed; bottom:26px; right:22px; z-index:200; width:42px; height:42px; background:var(--gold); border:none; cursor:pointer; display:flex; align-items:center; justify-content:center; color:#fff; font-size:.85rem; opacity:0; transform:translateY(10px); transition:opacity .4s, transform .4s; pointer-events:none; }
#scrollTop.visible { opacity:1; transform:translateY(0); pointer-events:auto; }
#scrollTop:hover { background:var(--gold-light); }
#toast { position:fixed; bottom:80px; left:50%; transform:translateX(-50%) translateY(16px); z-index:8000; padding:11px 22px; background:var(--text-dark); border:1px solid rgba(201,168,76,.28); color:var(--gold-light); font-size:.82rem; white-space:nowrap; opacity:0; transition:opacity .4s, transform .4s; pointer-events:none; }
#toast.show { opacity:1; transform:translateX(-50%) translateY(0); }
</style>
</head>
<body>

<!-- ══ AUDIO (src diisi secara dynamic dari DB) ══ -->
<audio id="bgMusic" loop></audio>

<!-- ══ LOADING ══ -->
<div id="loading">
  <div class="ld-ring"><i class="fa-solid fa-ring"></i></div>
  <div class="ld-text">Memuat Undangan</div>
  <div class="ld-bar"></div>
</div>

<!-- ══ OPENING ══ -->
<div id="opening">
  <div class="op-line"></div>
  <div class="op-sub">Undangan Pernikahan</div>
  <div class="op-names">Rizky <span>&</span> Nadira</div>
  <div class="op-div"><i class="fa-solid fa-diamond fa-xs"></i></div>
  <div class="op-date">Minggu, 14 Juni 2026</div>
  <button class="btn-open" onclick="openInvitation()">
    <span><i class="fa-solid fa-envelope-open-text" style="margin-right:7px;font-size:.82em"></i>Buka Undangan</span>
  </button>
</div>

<!-- ══ NAVBAR ══ -->
<nav id="navbar">
  <div class="nav-logo">R & N</div>
  <ul class="nav-links">
    <li><a href="#hero">Beranda</a></li>
    <li><a href="#acara">Acara</a></li>
    <li><a href="#galeri">Galeri</a></li>
    <li><a href="#amplop">Amplop Digital</a></li>
    <li><a href="#rsvp">RSVP</a></li>
    <li><a href="#ucapan">Ucapan</a></li>
  </ul>
  <div class="nav-right">
    <button class="nav-music-btn" id="musicToggle" onclick="toggleMusic()" title="Musik">
      <i class="fa-solid fa-music" id="musicIcon"></i>
    </button>
    <button class="nav-admin-btn" onclick="openAdminModal()" title="Login Admin">
      <i class="fa-solid fa-shield-halved"></i>
      <span>Admin</span>
    </button>
  </div>
</nav>

<!-- ══ ADMIN LOGIN MODAL ══ -->
<div id="admin-modal">
  <div class="adm-box">
    <div class="adm-head">
      <div class="adm-title"><i class="fa-solid fa-shield-halved" style="margin-right:8px;color:var(--gold);font-size:.9rem"></i>Login Admin</div>
      <button class="adm-close" onclick="closeAdminModal()"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <div class="adm-body">
      <label class="adm-label"><i class="fa-solid fa-lock fa-xs" style="margin-right:5px"></i>Password</label>
      <div class="adm-pw-wrap">
        <input class="adm-input" type="password" id="adm-pw" placeholder="••••••••" onkeydown="if(event.key==='Enter')doAdminLogin()">
        <button class="adm-eye" onclick="toggleAdmPw()" tabindex="-1"><i class="fa-regular fa-eye" id="adm-eye-icon"></i></button>
      </div>
      <div class="adm-err" id="adm-err"></div>
      <button class="adm-btn" onclick="doAdminLogin()">
        <i class="fa-solid fa-arrow-right-to-bracket"></i>
        <span>Masuk ke Dashboard</span>
      </button>
    </div>
  </div>
</div>

<!-- ══ HERO ══ -->
<section id="hero">
  <div class="hero-inner reveal">
    <div class="hero-eyebrow"><i class="fa-solid fa-heart fa-xs" style="margin-right:5px"></i>The Wedding of</div>
    <div class="hero-names">
      Rizky Pratama
      <span class="hero-and">&</span>
      Nadira Salsabila
    </div>
    <div class="hero-date-box reveal">
      <div class="hd-item"><div class="hd-num">14</div><div class="hd-label">Hari</div></div>
      <div class="hd-sep">·</div>
      <div class="hd-item"><div class="hd-num">06</div><div class="hd-label">Bulan</div></div>
      <div class="hd-sep">·</div>
      <div class="hd-item"><div class="hd-num">2026</div><div class="hd-label">Tahun</div></div>
    </div>
    <p class="hero-verse reveal">
      "Dan di antara tanda-tanda kekuasaan-Nya ialah Dia menciptakan untukmu istri-istri dari jenismu sendiri, supaya kamu cenderung dan merasa tenteram kepadanya."
      <br><em style="font-size:.84em;color:var(--text-light)">— QS. Ar-Rum: 21</em>
    </p>
  </div>
</section>

<!-- ══ COUNTDOWN ══ -->
<section id="countdown">
  <div class="section-header reveal">
    <span class="eyebrow"><i class="fa-regular fa-clock fa-xs" style="margin-right:5px"></i>Menghitung Hari</span>
    <h2 class="sec-title">Menuju Hari <em>Bahagia</em></h2>
    <div class="sec-rule"><i class="fa-solid fa-diamond fa-xs"></i></div>
  </div>
  <div id="cd-grid" class="cd-grid reveal">
    <div class="cd-card"><div class="cd-num" id="cd-d">00</div><div class="cd-label">Hari</div></div>
    <div class="cd-card"><div class="cd-num" id="cd-h">00</div><div class="cd-label">Jam</div></div>
    <div class="cd-card"><div class="cd-num" id="cd-m">00</div><div class="cd-label">Menit</div></div>
    <div class="cd-card"><div class="cd-num" id="cd-s">00</div><div class="cd-label">Detik</div></div>
  </div>
</section>

<!-- ══ DETAIL ACARA ══ -->
<section id="acara">
  <div class="section-header reveal">
    <span class="eyebrow"><i class="fa-regular fa-calendar fa-xs" style="margin-right:5px"></i>Jadwal Rangkaian</span>
    <h2 class="sec-title">Detail <em>Acara</em></h2>
    <div class="sec-rule"><i class="fa-solid fa-diamond fa-xs"></i></div>
  </div>
  <div class="acara-grid reveal">
    <div class="acara-card">
      <div class="acara-icon"><i class="fa-solid fa-ring"></i></div>
      <div class="acara-type">Akad Nikah</div>
      <div class="acara-name">Ijab Qabul</div>
      <div class="acara-time"><i class="fa-regular fa-clock fa-xs" style="margin-right:4px;color:var(--gold)"></i>08.00 — 10.00 WIB</div>
      <div class="acara-place">Minggu, 14 Juni 2026<br>Masjid Al-Ikhlas, Jl. Merdeka No. 12<br>Jakarta Selatan</div>
    </div>
    <div class="acara-card">
      <div class="acara-icon"><i class="fa-solid fa-champagne-glasses"></i></div>
      <div class="acara-type">Resepsi Pernikahan</div>
      <div class="acara-name">Walimatul 'Ursy</div>
      <div class="acara-time"><i class="fa-regular fa-clock fa-xs" style="margin-right:4px;color:var(--gold)"></i>11.00 — 14.00 WIB</div>
      <div class="acara-place">Minggu, 14 Juni 2026<br>Grand Ballroom Horizon Hotel<br>Jl. Sudirman No. 88, Jakarta</div>
    </div>
  </div>
  <div class="map-wrap reveal">
    <iframe src="https://maps.google.com/maps?q=Monumen+Nasional+Jakarta&output=embed&z=15"
      width="100%" height="340" style="border:0" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
  </div>
  <div style="text-align:center">
    <a class="btn-gold" href="https://maps.google.com/?q=Monumen+Nasional+Jakarta" target="_blank">
      <i class="fa-solid fa-location-dot"></i><span>Lihat di Google Maps</span>
    </a>
  </div>
</section>

<!-- ══ GALERI PREWEDDING (Dynamic) ══ -->
<section id="galeri">
  <div class="section-header reveal">
    <span class="eyebrow"><i class="fa-regular fa-images fa-xs" style="margin-right:5px"></i>Foto Prewedding</span>
    <h2 class="sec-title">Galeri <em>Kenangan</em></h2>
    <div class="sec-rule"><i class="fa-solid fa-diamond fa-xs"></i></div>
  </div>
  <div class="gallery-masonry reveal" id="gallery-grid">
    <div class="gallery-empty"><i class="fa-regular fa-images" style="display:block;font-size:2rem;margin-bottom:10px;color:var(--gold);opacity:.4"></i>Memuat foto...</div>
  </div>
</section>
<div id="lightbox">
  <button class="lb-arrow" id="lb-prev" onclick="lbNav(-1)"><i class="fa-solid fa-chevron-left"></i></button>
  <button id="lb-close" onclick="closeLB()"><i class="fa-solid fa-xmark"></i></button>
  <img id="lb-img" src="" alt="">
  <button class="lb-arrow" id="lb-next" onclick="lbNav(1)"><i class="fa-solid fa-chevron-right"></i></button>
</div>

<!-- ══ LOVE STORY ══ -->
<section id="lovestory">
  <div class="section-header reveal">
    <span class="eyebrow"><i class="fa-solid fa-heart fa-xs" style="margin-right:5px"></i>Perjalanan Cinta</span>
    <h2 class="sec-title">Our <em>Love Story</em></h2>
    <div class="sec-rule"><i class="fa-solid fa-diamond fa-xs"></i></div>
  </div>
  <div class="timeline">
    <div class="tl-item reveal">
      <div class="tl-content"><div class="tl-year">2019</div><div class="tl-title">Pertemuan Pertama</div><div class="tl-desc">Di sebuah seminar kampus, mata kami bertemu dan senyum pun tercipta. Itulah awal dari segalanya.</div></div>
      <div class="tl-dot"><i class="fa-solid fa-star fa-xs"></i></div>
    </div>
    <div class="tl-item reveal">
      <div class="tl-content"><div class="tl-year">2020</div><div class="tl-title">Menjalin Rasa</div><div class="tl-desc">Obrolan panjang di bawah langit sore mengantarkan kami pada sebuah janji untuk saling menjaga.</div></div>
      <div class="tl-dot"><i class="fa-solid fa-heart fa-xs"></i></div>
    </div>
    <div class="tl-item reveal">
      <div class="tl-content"><div class="tl-year">2022</div><div class="tl-title">Lamaran</div><div class="tl-desc">Dengan cincin sederhana namun penuh makna, Rizky melamar Nadira di tepi pantai saat matahari terbenam.</div></div>
      <div class="tl-dot"><i class="fa-solid fa-ring fa-xs"></i></div>
    </div>
    <div class="tl-item reveal">
      <div class="tl-content"><div class="tl-year">2026</div><div class="tl-title">Menuju Pelaminan</div><div class="tl-desc">Kini kami siap melangkah bersama menuju babak baru — dan kami ingin kamu ada di momen terindah ini.</div></div>
      <div class="tl-dot"><i class="fa-solid fa-champagne-glasses fa-xs"></i></div>
    </div>
  </div>
</section>

<!-- ══ AMPLOP DIGITAL ══ -->
<section id="amplop">
  <div class="section-header reveal">
    <span class="eyebrow"><i class="fa-solid fa-wallet fa-xs" style="margin-right:5px"></i>Amplop Digital</span>
    <h2 class="sec-title" style="color:var(--champagne)">Kirim <em style="color:var(--gold-light)">Hadiah</em></h2>
    <div class="sec-rule"><i class="fa-solid fa-diamond fa-xs"></i></div>
  </div>
  <div class="amplop-inner reveal">
    <p class="amplop-note">
      Doa dan kehadiran Anda adalah hadiah terbesar bagi kami.<br>
      Namun jika ingin memberikan hadiah, Anda dapat mengirimkan melalui:
    </p>
    <div class="amplop-cards" id="amplop-cards">
      <!-- Diisi oleh JS -->
    </div>
  </div>
</section>

<!-- ══ RSVP ══ -->
<section id="rsvp">
  <div class="section-header reveal">
    <span class="eyebrow"><i class="fa-regular fa-envelope fa-xs" style="margin-right:5px"></i>Konfirmasi Kehadiran</span>
    <h2 class="sec-title" style="color:var(--champagne)">RSVP <em style="color:var(--gold-light)">Tamu</em></h2>
    <div class="sec-rule"><i class="fa-solid fa-diamond fa-xs"></i></div>
  </div>
  <div class="rsvp-box reveal">
    <div class="fg">
      <label><i class="fa-regular fa-user fa-xs" style="margin-right:5px"></i>Nama Lengkap</label>
      <input type="text" id="r-nama" placeholder="Masukkan nama Anda">
    </div>
    <div class="fg">
      <label><i class="fa-solid fa-users fa-xs" style="margin-right:5px"></i>Jumlah Tamu</label>
      <input type="number" id="r-jumlah" placeholder="1" min="1" max="20">
    </div>
    <div class="fg">
      <label><i class="fa-regular fa-circle-check fa-xs" style="margin-right:5px"></i>Kehadiran</label>
      <div class="status-pills">
        <button type="button" class="s-pill" id="p-hadir" onclick="pickStatus('hadir')">
          <i class="fa-solid fa-circle-check"></i> Insyā Allah Hadir
        </button>
        <button type="button" class="s-pill" id="p-tidak" onclick="pickStatus('tidak')">
          <i class="fa-regular fa-circle-xmark"></i> Berhalangan Hadir
        </button>
      </div>
      <input type="hidden" id="r-status" value="">
    </div>
    <button class="btn-send" onclick="submitRSVP()"><span>Kirim Konfirmasi</span></button>
    <div class="form-note" id="r-note"></div>
  </div>
</section>

<!-- ══ UCAPAN ══ -->
<section id="ucapan">
  <div class="section-header reveal">
    <span class="eyebrow"><i class="fa-regular fa-comment-dots fa-xs" style="margin-right:5px"></i>Pesan & Doa</span>
    <h2 class="sec-title">Ucapan & <em>Doa</em></h2>
    <div class="sec-rule"><i class="fa-solid fa-diamond fa-xs"></i></div>
  </div>
  <div class="ucapan-inner reveal">
    <div class="uc-form">
      <label class="uc-label"><i class="fa-regular fa-user fa-xs" style="margin-right:4px"></i>Nama</label>
      <input class="uc-input" type="text" id="u-nama" placeholder="Nama Anda">
      <label class="uc-label"><i class="fa-regular fa-pen-to-square fa-xs" style="margin-right:4px"></i>Ucapan</label>
      <textarea class="uc-input" id="u-pesan" rows="4" placeholder="Tuliskan doa & ucapan terbaik untuk kedua mempelai..."></textarea>
      <button class="btn-gold" style="width:100%;justify-content:center" onclick="submitUcapan()">
        <i class="fa-solid fa-paper-plane"></i><span>Kirim Ucapan</span>
      </button>
      <div id="u-note" style="margin-top:9px;min-height:1em;text-align:center;font-size:.78rem"></div>
    </div>
    <div class="uc-list" id="uc-list">
      <div class="list-empty"><i class="fa-regular fa-comment fa-lg" style="display:block;margin-bottom:7px;color:var(--gold);opacity:.4"></i>Belum ada ucapan</div>
    </div>
  </div>
</section>

<!-- ══ PENUTUP ══ -->
<section id="penutup">
  <div class="pt-line"></div>
  <div class="reveal">
    <div class="pt-title">Terima Kasih</div>
    <p class="pt-text">Merupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak / Ibu / Saudara/i berkenan hadir dalam acara pernikahan kami.</p>
    <p class="pt-family">Hormat kami,<br><strong>Keluarga Besar H. Santoso & H. Rahmat</strong></p>
  </div>
</section>
<div class="footer">© 2026 Rizky & Nadira Wedding — Made with <i class="fa-solid fa-heart" style="color:var(--gold);font-size:.7em"></i></div>

<button id="scrollTop" onclick="window.scrollTo({top:0,behavior:'smooth'})"><i class="fa-solid fa-chevron-up"></i></button>
<div id="toast"></div>

<script>
const API = 'api.php';

/* ── LOADING ─────────────────────────────── */
window.addEventListener('load', () => setTimeout(() => document.getElementById('loading').classList.add('hidden'), 2000));

/* ── OPENING ─────────────────────────────── */
function openInvitation() {
  document.getElementById('opening').classList.add('hidden');
  document.getElementById('navbar').classList.add('visible');
  initReveal();
  loadUcapan();
  loadGallery();
  loadDana();
  loadMusic(); // load & tryAutoplay
}

/* ── MUSIC — Dynamic dari DB ─────────────── */
let playing = false;
const music  = document.getElementById('bgMusic');
const mIcon  = document.getElementById('musicIcon');

async function loadMusic() {
  try {
    const res  = await fetch(`${API}?action=music_active`);
    const data = await res.json();
    if (data.data && data.data.url) {
      music.src = data.data.url;
      music.load();
      tryAutoplay();
    }
    // Kalau tidak ada musik, tombol tetap ada tapi tidak berbuat apa-apa
  } catch(e) {}
}

function tryAutoplay() {
  if (!music.src || music.src === window.location.href) return;
  music.volume = 0.3;
  music.play()
    .then(() => { playing = true;  mIcon.className = 'fa-solid fa-pause'; })
    .catch(() => { playing = false; });
}

function toggleMusic() {
  if (!music.src || music.src === window.location.href) { showToast('Tidak ada musik yang diatur'); return; }
  if (playing) { music.pause(); playing = false; mIcon.className = 'fa-solid fa-volume-xmark'; }
  else         { music.play();  playing = true;  mIcon.className = 'fa-solid fa-pause'; }
}

/* ── REVEAL ──────────────────────────────── */
function initReveal() {
  const obs = new IntersectionObserver(
    entries => entries.forEach(e => e.isIntersecting && e.target.classList.add('visible')),
    { threshold: 0.1 }
  );
  document.querySelectorAll('.reveal').forEach(el => obs.observe(el));
}

/* ── SCROLL TOP ──────────────────────────── */
window.addEventListener('scroll', () =>
  document.getElementById('scrollTop').classList.toggle('visible', window.scrollY > 400)
);

/* ── COUNTDOWN ───────────────────────────── */
const wDate = new Date('2026-06-14T08:00:00');
function tick() {
  const diff = wDate - new Date();
  if (diff <= 0) {
    document.getElementById('cd-grid').innerHTML = '<div class="cd-done">🌸 Hari Bahagia Telah Tiba 🌸</div>';
    return;
  }
  const pad = n => String(n).padStart(2,'0');
  document.getElementById('cd-d').textContent = pad(Math.floor(diff/86400000));
  document.getElementById('cd-h').textContent = pad(Math.floor((diff%86400000)/3600000));
  document.getElementById('cd-m').textContent = pad(Math.floor((diff%3600000)/60000));
  document.getElementById('cd-s').textContent = pad(Math.floor((diff%60000)/1000));
}
tick(); setInterval(tick, 1000);

/* ── GALERI — Dynamic ────────────────────── */
async function loadGallery() {
  try {
    const res  = await fetch(`${API}?action=gallery_list`);
    const data = await res.json();
    renderGallery(data.data || []);
  } catch(e) {
    renderGallery([]);
  }
}

function renderGallery(photos) {
  const grid = document.getElementById('gallery-grid');
  if (!photos.length) {
    grid.innerHTML = '<div class="gallery-empty"><i class="fa-regular fa-images" style="display:block;font-size:2rem;margin-bottom:10px;color:var(--gold);opacity:.4"></i>Belum ada foto prewedding</div>';
    return;
  }
  // Simpan URLs untuk lightbox navigation
  lbPhotos = photos.map(p => p.url);
  grid.innerHTML = photos.map((p, i) => `
    <div class="gallery-item" onclick="openLB(${i})">
      <img src="${esc(p.url)}" alt="Foto Prewedding ${i+1}" loading="lazy">
      <div class="g-overlay"><i class="fa-solid fa-expand"></i></div>
    </div>
  `).join('');
}

/* ── DANA / AMPLOP ───────────────────────── */
async function loadDana() {
  try {
    const res  = await fetch(`${API}?action=dana_get`);
    const d    = await res.json();
    renderAmplop(d);
  } catch(e) {}
}

function renderAmplop(d) {
  const container = document.getElementById('amplop-cards');
  let html = '';

  if (d.dana_aktif === '1' && d.dana_nomor) {
    // Deep link Dana: dana://transfer?phone=08xxx
    // Fallback ke web jika app tidak ada
    const noHP   = d.dana_nomor.replace(/\D/g,'');
    const danaLink = `dana://transfer?receiver=${noHP}&origin=qr`;
    const danaWeb  = `https://link.dana.id/transfer?phone=${noHP}`;
    html += `
    <div class="amplop-card">
      <div class="amplop-logo">
        <div class="amplop-icon dana">DANA</div>
        <div class="amplop-provider">Dana<small>Dompet Digital</small></div>
      </div>
      <div class="amplop-divider"></div>
      <div class="amplop-nama">${esc(d.dana_nama)}</div>
      <div class="amplop-nomor">${esc(d.dana_nomor)}</div>
      <a class="btn-open-app dana-btn" href="${danaLink}" onclick="handleDanaLink(event,'${danaLink}','${danaWeb}')">
        <i class="fa-solid fa-mobile-screen-button"></i><span>Buka di Aplikasi DANA</span>
      </a>
      <button class="btn-copy" onclick="copyText('${esc(d.dana_nomor)}', this)">
        <i class="fa-regular fa-copy"></i><span>Salin Nomor</span>
      </button>
    </div>`;
  }

  if (d.dana_ovo_aktif === '1' && d.dana_ovo_nomor) {
    const noHP  = d.dana_ovo_nomor.replace(/\D/g,'');
    const ovoLink = `ovo://pay?phone=${noHP}`;
    const ovoWeb  = `https://pay.ovo.id/${noHP}`;
    html += `
    <div class="amplop-card">
      <div class="amplop-logo">
        <div class="amplop-icon ovo">OVO</div>
        <div class="amplop-provider">OVO<small>Dompet Digital</small></div>
      </div>
      <div class="amplop-divider"></div>
      <div class="amplop-nama">${esc(d.dana_ovo_nama)}</div>
      <div class="amplop-nomor">${esc(d.dana_ovo_nomor)}</div>
      <a class="btn-open-app ovo-btn" href="${ovoLink}" onclick="handleDanaLink(event,'${ovoLink}','${ovoWeb}')">
        <i class="fa-solid fa-mobile-screen-button"></i><span>Buka di Aplikasi OVO</span>
      </a>
      <button class="btn-copy" onclick="copyText('${esc(d.dana_ovo_nomor)}', this)">
        <i class="fa-regular fa-copy"></i><span>Salin Nomor</span>
      </button>
    </div>`;
  }

  if (!html) {
    document.getElementById('amplop').style.display = 'none';
  } else {
    container.innerHTML = html;
  }
}

/* Deep link handler — coba buka app, fallback ke web setelah 2 detik */
function handleDanaLink(e, appLink, webLink) {
  e.preventDefault();
  const start = Date.now();
  window.location.href = appLink;
  // Kalau 2 detik lewat dan user masih di sini, app tidak terpasang → buka web
  setTimeout(() => {
    if (Date.now() - start < 2500) {
      window.open(webLink, '_blank');
    }
  }, 2000);
}

function copyText(text, btn) {
  navigator.clipboard.writeText(text).then(() => {
    const span = btn.querySelector('span');
    const orig = span.textContent;
    span.textContent = '✓ Tersalin!';
    btn.querySelector('i').className = 'fa-solid fa-check';
    setTimeout(() => {
      span.textContent = orig;
      btn.querySelector('i').className = 'fa-regular fa-copy';
    }, 2000);
    showToast('✓ Nomor berhasil disalin!');
  }).catch(() => {
    // Fallback for older browsers
    const ta = document.createElement('textarea');
    ta.value = text; ta.style.position = 'fixed'; ta.style.opacity = '0';
    document.body.appendChild(ta); ta.select();
    document.execCommand('copy');
    document.body.removeChild(ta);
    showToast('✓ Nomor berhasil disalin!');
  });
}

/* ── LIGHTBOX ────────────────────────────── */
let lbPhotos = [], lbIndex = 0;
function openLB(idx) {
  lbIndex = idx;
  document.getElementById('lb-img').src = lbPhotos[lbIndex];
  document.getElementById('lightbox').classList.add('active');
  document.body.style.overflow = 'hidden';
}
function lbNav(dir) {
  lbIndex = (lbIndex + dir + lbPhotos.length) % lbPhotos.length;
  const img = document.getElementById('lb-img');
  img.style.opacity = '0';
  setTimeout(() => { img.src = lbPhotos[lbIndex]; img.style.opacity = '1'; }, 150);
}
function closeLB() {
  document.getElementById('lightbox').classList.remove('active');
  document.body.style.overflow = '';
}
document.getElementById('lightbox').addEventListener('click', e => {
  if (e.target === document.getElementById('lightbox')) closeLB();
});
document.addEventListener('keydown', e => {
  if (!document.getElementById('lightbox').classList.contains('active')) return;
  if (e.key === 'ArrowLeft')  lbNav(-1);
  if (e.key === 'ArrowRight') lbNav(1);
  if (e.key === 'Escape')     closeLB();
});

/* ── TOAST ───────────────────────────────── */
function showToast(msg) {
  const t = document.getElementById('toast');
  t.textContent = msg;
  t.classList.add('show');
  setTimeout(() => t.classList.remove('show'), 3000);
}

/* ── ADMIN MODAL ─────────────────────────── */
function openAdminModal() {
  document.getElementById('adm-pw').value = '';
  document.getElementById('adm-err').textContent = '';
  document.getElementById('admin-modal').classList.add('active');
  document.body.style.overflow = 'hidden';
  setTimeout(() => document.getElementById('adm-pw').focus(), 100);
}
function closeAdminModal() {
  document.getElementById('admin-modal').classList.remove('active');
  document.body.style.overflow = '';
}
document.getElementById('admin-modal').addEventListener('click', e => {
  if (e.target === document.getElementById('admin-modal')) closeAdminModal();
});
function toggleAdmPw() {
  const inp = document.getElementById('adm-pw');
  const ico = document.getElementById('adm-eye-icon');
  if (inp.type === 'password') { inp.type = 'text'; ico.className = 'fa-regular fa-eye-slash'; }
  else                         { inp.type = 'password'; ico.className = 'fa-regular fa-eye'; }
}
async function doAdminLogin() {
  const pw  = document.getElementById('adm-pw').value;
  const err = document.getElementById('adm-err');
  if (!pw) { err.textContent = 'Masukkan password terlebih dahulu.'; return; }
  try {
    const res  = await fetch(`${API}?action=admin_login`, {
      method:'POST', headers:{'Content-Type':'application/json'},
      body: JSON.stringify({ password: pw })
    });
    const data = await res.json();
    if (res.ok && data.ok) {
      closeAdminModal();
      showToast('✓ Login berhasil, mengalihkan...');
      setTimeout(() => window.location.href = 'admin/dashboard.php', 900);
    } else {
      err.textContent = data.error || 'Password salah.';
      document.getElementById('adm-pw').value = '';
      document.getElementById('adm-pw').focus();
    }
  } catch(e) { err.textContent = 'Koneksi gagal. Periksa server.'; }
}

/* ── RSVP ────────────────────────────────── */
let rStatus = '';
function pickStatus(val) {
  rStatus = val;
  document.getElementById('r-status').value = val;
  document.getElementById('p-hadir').className = 's-pill' + (val === 'hadir' ? ' pill-hadir' : '');
  document.getElementById('p-tidak').className = 's-pill' + (val === 'tidak' ? ' pill-tidak' : '');
}
async function submitRSVP() {
  const nama   = document.getElementById('r-nama').value.trim();
  const jumlah = parseInt(document.getElementById('r-jumlah').value) || 1;
  const note   = document.getElementById('r-note');
  if (!nama)    { flashNote(note, 'Mohon isi nama lengkap.', '#e07070'); return; }
  if (!rStatus) { flashNote(note, 'Mohon pilih status kehadiran.', '#e07070'); return; }
  try {
    const res  = await fetch(`${API}?action=rsvp_submit`, {
      method:'POST', headers:{'Content-Type':'application/json'},
      body: JSON.stringify({ nama, jumlah, status: rStatus })
    });
    const data = await res.json();
    if (!res.ok) throw new Error(data.error || 'Gagal');
    document.getElementById('r-nama').value   = '';
    document.getElementById('r-jumlah').value = '';
    pickStatus(''); rStatus = '';
    flashNote(note, '✓ Konfirmasi berhasil dikirim. Terima kasih!', 'var(--gold-light)');
    showToast('✓ Konfirmasi diterima!');
  } catch(e) { flashNote(note, e.message, '#e07070'); }
}

/* ── UCAPAN ──────────────────────────────── */
async function loadUcapan() {
  try {
    const res  = await fetch(`${API}?action=ucapan_list`);
    const data = await res.json();
    renderUcapan(data.data || []);
  } catch(e) {}
}
function renderUcapan(list) {
  const el = document.getElementById('uc-list');
  if (!list.length) {
    el.innerHTML = '<div class="list-empty"><i class="fa-regular fa-comment fa-lg" style="display:block;margin-bottom:7px;color:var(--gold);opacity:.4"></i>Belum ada ucapan</div>';
    return;
  }
  el.innerHTML = list.map(u => `
    <div class="uc-card">
      <div class="uc-top">
        <div class="uc-avatar">${esc(u.nama).charAt(0).toUpperCase()}</div>
        <div class="uc-sender">${esc(u.nama)}</div>
        <div class="uc-time">${fmtDate(u.created_at)}</div>
      </div>
      <div class="uc-text">"${esc(u.pesan)}"</div>
    </div>`).join('');
}
async function submitUcapan() {
  const nama  = document.getElementById('u-nama').value.trim();
  const pesan = document.getElementById('u-pesan').value.trim();
  const note  = document.getElementById('u-note');
  if (!nama)  { flashNote(note, 'Mohon isi nama Anda.', '#c57070'); return; }
  if (!pesan) { flashNote(note, 'Mohon tulis ucapan Anda.', '#c57070'); return; }
  try {
    const res  = await fetch(`${API}?action=ucapan_submit`, {
      method:'POST', headers:{'Content-Type':'application/json'},
      body: JSON.stringify({ nama, pesan })
    });
    const data = await res.json();
    if (!res.ok) throw new Error(data.error || 'Gagal');
    document.getElementById('u-nama').value  = '';
    document.getElementById('u-pesan').value = '';
    flashNote(note, '✓ Ucapan terkirim. Terima kasih!', 'var(--gold)');
    showToast('✓ Ucapan diterima!');
    loadUcapan();
  } catch(e) { flashNote(note, e.message, '#c57070'); }
}

/* ── HELPERS ─────────────────────────────── */
function esc(s) {
  return String(s)
    .replace(/&/g,'&amp;').replace(/</g,'&lt;')
    .replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}
function flashNote(el, msg, color) {
  el.style.color = color; el.textContent = msg;
  setTimeout(() => el.textContent = '', 3500);
}
function fmtDate(dt) {
  if (!dt) return '';
  return new Date(dt).toLocaleDateString('id-ID',{day:'2-digit',month:'short',year:'numeric'});
}
</script>
</body>
</html>
