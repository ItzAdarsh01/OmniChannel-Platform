<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Cyfuture CRM | Omnichannel Demo</title>
  <meta name="description" content="Cyfuture CRM omnichannel demo landing page" />

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <style>
    :root{
      --bg: #070B16;
      --bg2:#0B1224;
      --card:#0F1730cc;
      --card2:#111B38;
      --stroke: rgba(255,255,255,.10);
      --stroke2: rgba(120,160,255,.18);
      --text:#EEF3FF;
      --muted: rgba(238,243,255,.72);
      --muted2: rgba(238,243,255,.52);
      --accent:#6EA8FF;
      --accent2:#7C5CFF;
      --accent3:#28D7A7;
      --accent4:#FFB86B;
      --shadow: 0 24px 90px rgba(0,0,0,.45);
      --radius: 28px;
      --radius2: 22px;
      --ease: cubic-bezier(.2,.8,.2,1);
      --mx: 50%;
      --my: 20%;
    }

    *{box-sizing:border-box}
    html{scroll-behavior:smooth}
    body{
      margin:0;
      font-family:'Inter',system-ui,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif;
      color:var(--text);
      background:
        radial-gradient(1200px 700px at var(--mx) var(--my), rgba(110,168,255,.20), transparent 45%),
        radial-gradient(900px 600px at 80% 10%, rgba(124,92,255,.16), transparent 45%),
        radial-gradient(700px 500px at 15% 90%, rgba(40,215,167,.12), transparent 45%),
        linear-gradient(180deg, #050812 0%, #08101F 45%, #050812 100%);
      overflow-x:hidden;
    }

    body::before{
      content:"";
      position:fixed;
      inset:0;
      pointer-events:none;
      background-image:
        linear-gradient(rgba(255,255,255,.035) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255,255,255,.035) 1px, transparent 1px);
      background-size: 64px 64px;
      mask-image: radial-gradient(circle at center, black 40%, transparent 100%);
      opacity:.35;
      z-index:0;
    }

    .container{
      width:min(1240px, calc(100% - 32px));
      margin:0 auto;
      position:relative;
      z-index:1;
    }

    .nav{
      position:sticky;
      top:0;
      z-index:50;
      backdrop-filter: blur(18px);
      background: linear-gradient(180deg, rgba(6,10,20,.78), rgba(6,10,20,.35));
      border-bottom:1px solid rgba(255,255,255,.06);
    }

    .nav-inner{
      height:76px;
      display:flex;
      align-items:center;
      justify-content:space-between;
      gap:16px;
    }

    .brand{
      display:flex;
      align-items:center;
      gap:12px;
      text-decoration:none;
      color:var(--text);
      font-weight:800;
      letter-spacing:.2px;
    }

    .brand-mark{
      width:42px;
      height:42px;
      border-radius:14px;
      background:
        radial-gradient(circle at 30% 30%, rgba(255,255,255,.95), rgba(255,255,255,0) 24%),
        linear-gradient(135deg, var(--accent) 0%, var(--accent2) 52%, var(--accent3) 100%);
      box-shadow: 0 12px 30px rgba(110,168,255,.28);
      position:relative;
      overflow:hidden;
    }

    .brand-mark::after{
      content:"";
      position:absolute;
      inset:-40%;
      background: linear-gradient(135deg, transparent 35%, rgba(255,255,255,.25), transparent 65%);
      transform: rotate(20deg) translateX(-40%);
      animation: shimmer 7s linear infinite;
    }

    @keyframes shimmer{
      0%{transform:rotate(20deg) translateX(-65%)}
      100%{transform:rotate(20deg) translateX(65%)}
    }

    .nav-links{
      display:flex;
      align-items:center;
      gap:8px;
      flex-wrap:wrap;
    }

    .nav-links a{
      position:relative;
      color:var(--muted);
      text-decoration:none;
      padding:12px 14px;
      border-radius:999px;
      transition: .28s var(--ease);
      font-weight:500;
      font-size:14px;
    }

    .nav-links a::after{
      content:"";
      position:absolute;
      inset:auto 14px 8px 14px;
      height:1px;
      background: linear-gradient(90deg, transparent, rgba(255,255,255,.85), transparent);
      transform: scaleX(0);
      transform-origin:center;
      transition: transform .35s var(--ease);
    }

    .nav-links a:hover{
      color:var(--text);
      background: rgba(255,255,255,.06);
      transform: translateY(-1px);
    }

    .nav-links a:hover::after{
      transform:scaleX(1);
    }

    .nav-actions{
      display:flex;
      align-items:center;
      gap:12px;
    }

    .btn{
      position:relative;
      display:inline-flex;
      align-items:center;
      justify-content:center;
      gap:10px;
      border:none;
      border-radius:999px;
      padding:14px 20px;
      font-weight:700;
      font-size:14px;
      cursor:pointer;
      text-decoration:none;
      transition: transform .28s var(--ease), box-shadow .28s var(--ease), background .28s var(--ease), border-color .28s var(--ease);
      overflow:hidden;
      isolation:isolate;
      user-select:none;
      white-space:nowrap;
    }

    .btn::before{
      content:"";
      position:absolute;
      inset:0;
      background: linear-gradient(135deg, rgba(255,255,255,.28), transparent 35%, transparent 70%, rgba(255,255,255,.18));
      opacity:0;
      transition:.3s var(--ease);
      z-index:-1;
    }

    .btn:hover::before{opacity:1}
    .btn:hover{transform: translateY(-2px) scale(1.01)}
    .btn-primary{
      color:#08101F;
      background: linear-gradient(135deg, #C7D8FF 0%, #7FB1FF 32%, #8B7CFF 100%);
      box-shadow: 0 14px 34px rgba(108,150,255,.22);
    }

    .btn-primary:hover{box-shadow: 0 20px 48px rgba(108,150,255,.3)}
    .btn-secondary{
      color:var(--text);
      background: rgba(255,255,255,.05);
      border:1px solid rgba(255,255,255,.09);
    }

    .hero{
      position:relative;
      padding: 44px 0 26px;
      min-height: calc(100vh - 76px);
      display:grid;
      align-items:center;
    }

    .hero-grid{
      display:grid;
      grid-template-columns: 1.08fr .92fr;
      gap:34px;
      align-items:center;
    }

    .eyebrow{
      display:inline-flex;
      align-items:center;
      gap:10px;
      padding:10px 14px;
      border-radius:999px;
      border:1px solid rgba(255,255,255,.1);
      background: rgba(255,255,255,.05);
      color:var(--muted);
      font-size:13px;
      font-weight:600;
      letter-spacing:.2px;
      margin-bottom:18px;
      width:fit-content;
      backdrop-filter: blur(16px);
    }

    .pulse{
      width:10px;height:10px;border-radius:50%;
      background: var(--accent3);
      box-shadow:0 0 0 6px rgba(40,215,167,.16);
    }

    .hero h1{
      margin:0;
      font-size: clamp(44px, 6vw, 76px);
      line-height: .95;
      letter-spacing:-.06em;
      font-weight: 850;
      max-width: 10ch;
    }

    .hero h1 .grad{
      background: linear-gradient(135deg, #fff 0%, #B5CDFE 35%, #8B7CFF 70%, #74F0D1 100%);
      -webkit-background-clip:text;
      background-clip:text;
      color:transparent;
    }

    .hero p{
      margin:18px 0 0;
      max-width: 62ch;
      color:var(--muted);
      font-size:18px;
      line-height:1.75;
    }

    .hero-actions{
      margin-top:28px;
      display:flex;
      gap:14px;
      align-items:center;
      flex-wrap:wrap;
    }

    .metric-strip{
      display:flex;
      gap:14px;
      flex-wrap:wrap;
      margin-top:28px;
    }

    .metric{
      min-width: 160px;
      padding:16px 18px;
      border-radius:18px;
      background: rgba(255,255,255,.045);
      border:1px solid rgba(255,255,255,.08);
      box-shadow: inset 0 1px 0 rgba(255,255,255,.04);
      transition: transform .3s var(--ease), border-color .3s var(--ease), background .3s var(--ease);
    }

    .metric:hover{
      transform: translateY(-4px);
      background: rgba(255,255,255,.065);
      border-color: rgba(110,168,255,.28);
    }

    .metric .num{
      font-size:28px;
      font-weight:800;
      letter-spacing:-.04em;
      line-height:1;
    }

    .metric .label{
      margin-top:8px;
      color:var(--muted2);
      font-size:13px;
      line-height:1.4;
    }

    .showcase{
      position:relative;
      perspective: 1400px;
      min-height: 640px;
    }

    .glass-panel{
      position:absolute;
      inset:auto;
      border-radius: var(--radius);
      background: linear-gradient(180deg, rgba(17,27,56,.76), rgba(14,20,40,.58));
      border:1px solid rgba(255,255,255,.10);
      box-shadow: var(--shadow);
      overflow:hidden;
      transform-style: preserve-3d;
      transition: transform .2s linear;
    }

    .glass-panel::before{
      content:"";
      position:absolute;
      inset:-1px;
      background:
        radial-gradient(700px 260px at 20% 0%, rgba(110,168,255,.18), transparent 55%),
        radial-gradient(500px 220px at 100% 20%, rgba(124,92,255,.18), transparent 45%);
      pointer-events:none;
    }

    .main-panel{
      width: min(560px, 100%);
      height: 640px;
      right: 0;
      top: 0;
      transform: translateZ(0) rotateY(-8deg) rotateX(4deg);
      overflow:hidden;
    }

    .panel-top{
      display:flex;
      justify-content:space-between;
      align-items:center;
      padding:18px 20px;
      border-bottom:1px solid rgba(255,255,255,.08);
      background: rgba(255,255,255,.02);
      position:relative;
      z-index:1;
    }

    .dots{
      display:flex; gap:8px; align-items:center;
    }

    .dots span{
      width:10px;height:10px;border-radius:50%;
      background: rgba(255,255,255,.25);
    }

    .panel-title{
      color:var(--muted);
      font-weight:600;
      font-size:13px;
      letter-spacing:.18em;
      text-transform:uppercase;
    }

    .panel-body{
      padding:18px;
      display:grid;
      gap:14px;
      position:relative;
      z-index:1;
    }

    .inbox-card{
      border-radius: 22px;
      background: rgba(255,255,255,.05);
      border:1px solid rgba(255,255,255,.08);
      padding:16px;
      transition: transform .28s var(--ease), border-color .28s var(--ease), box-shadow .28s var(--ease);
      position:relative;
      overflow:hidden;
    }

    .inbox-card::after{
      content:"";
      position:absolute;
      inset:auto -20% -40% auto;
      width:180px;height:180px;
      background: radial-gradient(circle, rgba(255,255,255,.12), transparent 60%);
      pointer-events:none;
      transform: translateZ(50px);
    }

    .inbox-card:hover{
      transform: translateY(-5px) scale(1.01);
      border-color: rgba(110,168,255,.22);
      box-shadow: 0 18px 34px rgba(0,0,0,.24);
    }

    .inbox-top{
      display:flex;
      justify-content:space-between;
      align-items:center;
      gap:10px;
      margin-bottom:12px;
    }

    .chip{
      padding:8px 10px;
      border-radius:999px;
      font-size:12px;
      font-weight:700;
      letter-spacing:.02em;
      display:inline-flex;
      align-items:center;
      gap:8px;
      white-space:nowrap;
    }

    .chip.chat{ background: rgba(110,168,255,.14); color:#BFD5FF; border:1px solid rgba(110,168,255,.18);}
    .chip.mail{ background: rgba(124,92,255,.14); color:#D7CBFF; border:1px solid rgba(124,92,255,.18);}
    .chip.call{ background: rgba(40,215,167,.12); color:#BFF9EC; border:1px solid rgba(40,215,167,.16);}
    .chip.wa{ background: rgba(255,184,107,.12); color:#FFE0BE; border:1px solid rgba(255,184,107,.16);}

    .avatar{
      width:42px;height:42px;border-radius:50%;
      background: linear-gradient(135deg, #fff 0%, #8B7CFF 35%, #6EA8FF 100%);
      box-shadow:0 12px 20px rgba(110,168,255,.18);
      flex:0 0 auto;
    }

    .msg{
      color:var(--muted);
      line-height:1.65;
      font-size:14px;
      margin:0;
    }

    .tag-row{
      display:flex;
      gap:10px;
      flex-wrap:wrap;
      margin-top:12px;
    }

    .tag{
      padding:8px 10px;
      border-radius:999px;
      background: rgba(255,255,255,.05);
      border:1px solid rgba(255,255,255,.08);
      color:var(--muted);
      font-size:12px;
    }

    .mini-grid{
      display:grid;
      grid-template-columns: repeat(2, 1fr);
      gap:14px;
    }

    .mini-card{
      min-height:150px;
      border-radius: 22px;
      background: rgba(255,255,255,.045);
      border:1px solid rgba(255,255,255,.08);
      padding:16px;
      transition: transform .28s var(--ease), border-color .28s var(--ease), background .28s var(--ease);
      overflow:hidden;
      position:relative;
    }

    .mini-card:hover{
      transform: translateY(-6px) rotateX(2deg);
      border-color: rgba(255,255,255,.15);
      background: rgba(255,255,255,.065);
    }

    .mini-card h3{
      margin:0 0 8px;
      font-size:15px;
      letter-spacing:-.02em;
    }

    .mini-card p{
      margin:0;
      color:var(--muted2);
      font-size:13px;
      line-height:1.55;
    }

    .floating{
      position:absolute;
      border-radius: 20px;
      background: rgba(255,255,255,.05);
      border:1px solid rgba(255,255,255,.08);
      backdrop-filter: blur(16px);
      box-shadow: 0 18px 40px rgba(0,0,0,.22);
      transition: transform .25s var(--ease);
      pointer-events:none;
    }

    .floating.one{
      width:180px;
      height:110px;
      left:-12px;
      top:76px;
      transform: rotate(-10deg);
      padding:14px;
    }

    .floating.two{
      width:170px;
      height:98px;
      right:-8px;
      top:140px;
      transform: rotate(9deg);
      padding:14px;
    }

    .floating.three{
      width:210px;
      height:110px;
      left:40px;
      bottom:18px;
      transform: rotate(6deg);
      padding:14px;
    }

    .floating .small{
      font-size:12px;
      color:var(--muted2);
      margin-bottom:6px;
    }

    .floating .big{
      font-size:28px;
      font-weight:800;
      letter-spacing:-.05em;
    }

    .section{
      padding: 70px 0;
      position:relative;
    }

    .section-header{
      display:flex;
      align-items:end;
      justify-content:space-between;
      gap:20px;
      margin-bottom:24px;
    }

    .section-header h2{
      margin:0;
      font-size: clamp(30px, 4vw, 48px);
      letter-spacing:-.05em;
      line-height:1;
    }

    .section-header p{
      margin:0;
      max-width:58ch;
      color:var(--muted);
      line-height:1.7;
    }

    .feature-grid{
      display:grid;
      grid-template-columns: repeat(12, 1fr);
      gap:16px;
    }

    .feature{
      grid-column: span 4;
      padding:22px;
      border-radius: 24px;
      background: linear-gradient(180deg, rgba(255,255,255,.05), rgba(255,255,255,.03));
      border:1px solid rgba(255,255,255,.08);
      box-shadow: inset 0 1px 0 rgba(255,255,255,.04);
      transition: transform .28s var(--ease), border-color .28s var(--ease), box-shadow .28s var(--ease), background .28s var(--ease);
      position:relative;
      overflow:hidden;
      min-height: 220px;
    }

    .feature::before{
      content:"";
      position:absolute;
      inset:auto -30% -45% auto;
      width:220px;height:220px;
      background: radial-gradient(circle, rgba(110,168,255,.18), transparent 62%);
      opacity:.7;
      transform: translate3d(0,0,0);
    }

    .feature:hover{
      transform: translateY(-7px) scale(1.01);
      border-color: rgba(110,168,255,.22);
      box-shadow: 0 18px 40px rgba(0,0,0,.26);
      background: linear-gradient(180deg, rgba(255,255,255,.07), rgba(255,255,255,.035));
    }

    .feature .icon{
      width:54px;height:54px;
      border-radius:18px;
      display:grid;
      place-items:center;
      font-size:24px;
      margin-bottom:16px;
      background:
        linear-gradient(135deg, rgba(255,255,255,.16), rgba(255,255,255,.05));
      border:1px solid rgba(255,255,255,.08);
    }

    .feature h3{
      margin:0 0 8px;
      font-size:20px;
      letter-spacing:-.03em;
    }

    .feature p{
      margin:0;
      color:var(--muted);
      line-height:1.7;
      font-size:14px;
    }

    .feature .foot{
      margin-top:16px;
      display:flex;
      align-items:center;
      gap:10px;
      color:#CFE0FF;
      font-size:13px;
      font-weight:600;
    }

    .workflow{
      margin-top:18px;
      display:grid;
      grid-template-columns: 1.05fr .95fr;
      gap:18px;
      align-items:stretch;
    }

    .workflow-card{
      border-radius: 28px;
      background: linear-gradient(180deg, rgba(16,24,49,.86), rgba(10,16,33,.72));
      border:1px solid rgba(255,255,255,.08);
      box-shadow: var(--shadow);
      overflow:hidden;
      transition: transform .3s var(--ease), border-color .3s var(--ease);
    }

    .workflow-card:hover{
      transform: translateY(-6px);
      border-color: rgba(110,168,255,.18);
    }

    .workflow-left{
      padding:24px;
    }

    .workflow-left h3{
      margin:0 0 10px;
      font-size:28px;
      letter-spacing:-.04em;
    }

    .workflow-left p{
      margin:0 0 18px;
      color:var(--muted);
      line-height:1.72;
    }

    .timeline{
      display:grid;
      gap:12px;
      margin-top:18px;
    }

    .step{
      display:flex;
      gap:14px;
      align-items:flex-start;
      padding:14px;
      border-radius:18px;
      background: rgba(255,255,255,.04);
      border:1px solid rgba(255,255,255,.07);
      transition: transform .28s var(--ease);
    }

    .step:hover{transform: translateX(6px)}
    .step-badge{
      width:34px;height:34px;border-radius:12px;
      display:grid;place-items:center;
      background: rgba(110,168,255,.16);
      color:#DCE8FF;
      font-weight:800;
      flex:0 0 auto;
    }

    .step strong{display:block;margin-bottom:4px}
    .step span{display:block;color:var(--muted2);font-size:13px;line-height:1.55}

    .dashboard{
      padding:18px;
      display:grid;
      gap:14px;
      min-height:100%;
    }

    .dash-top{
      display:flex;
      align-items:center;
      justify-content:space-between;
      gap:12px;
      padding:8px 4px 2px;
    }

    .live{
      display:inline-flex;
      align-items:center;
      gap:8px;
      color:#CFFFEF;
      font-size:12px;
      font-weight:700;
      letter-spacing:.08em;
      text-transform:uppercase;
    }

    .live i{
      width:8px;height:8px;border-radius:50%;
      background: var(--accent3);
      box-shadow:0 0 0 6px rgba(40,215,167,.14);
      display:inline-block;
    }

    .channel-row{
      display:grid;
      grid-template-columns: repeat(4,1fr);
      gap:12px;
    }

    .channel{
      padding:14px 12px;
      border-radius:18px;
      background: rgba(255,255,255,.04);
      border:1px solid rgba(255,255,255,.08);
      text-align:left;
      transition: transform .28s var(--ease), background .28s var(--ease), border-color .28s var(--ease);
    }

    .channel:hover{
      transform: translateY(-5px);
      background: rgba(255,255,255,.065);
      border-color: rgba(255,255,255,.14);
    }

    .channel .c1{
      font-size:12px;
      color:var(--muted2);
      margin-bottom:8px;
    }

    .channel .c2{
      font-size:20px;
      font-weight:800;
      letter-spacing:-.04em;
    }

    .activity{
      display:grid;
      gap:12px;
    }

    .activity-item{
      display:flex;
      align-items:center;
      justify-content:space-between;
      gap:12px;
      padding:14px 16px;
      border-radius:18px;
      background: rgba(255,255,255,.04);
      border:1px solid rgba(255,255,255,.08);
      transition: transform .28s var(--ease);
    }

    .activity-item:hover{transform: translateX(6px)}
    .activity-meta{
      display:flex;
      align-items:center;
      gap:12px;
      min-width:0;
    }

    .activity-meta .bubble{
      width:42px;height:42px;border-radius:16px;
      background: linear-gradient(135deg, rgba(110,168,255,.28), rgba(124,92,255,.22));
      display:grid;
      place-items:center;
      font-weight:800;
      flex:0 0 auto;
    }

    .activity-meta div{
      min-width:0;
    }

    .activity-meta strong{
      display:block;
      font-size:14px;
      letter-spacing:-.02em;
    }

    .activity-meta span{
      display:block;
      font-size:12px;
      color:var(--muted2);
      margin-top:4px;
      white-space:nowrap;
      overflow:hidden;
      text-overflow:ellipsis;
      max-width: 34ch;
    }

    .activity-time{
      font-size:12px;
      color:var(--muted2);
      white-space:nowrap;
    }

    .cta{
      padding: 24px 0 80px;
    }

    .cta-box{
      border-radius: 34px;
      background:
        radial-gradient(700px 260px at 20% 0%, rgba(110,168,255,.18), transparent 55%),
        radial-gradient(600px 260px at 100% 20%, rgba(124,92,255,.14), transparent 55%),
        linear-gradient(180deg, rgba(16,24,49,.95), rgba(9,14,28,.9));
      border:1px solid rgba(255,255,255,.08);
      box-shadow: var(--shadow);
      padding: 34px;
      display:flex;
      align-items:center;
      justify-content:space-between;
      gap:20px;
      overflow:hidden;
      position:relative;
    }

    .cta-box::after{
      content:"";
      position:absolute;
      width:320px;height:320px;
      border-radius:50%;
      right:-120px;
      bottom:-140px;
      background: radial-gradient(circle, rgba(255,255,255,.08), transparent 65%);
      pointer-events:none;
    }

    .cta-box h2{
      margin:0 0 10px;
      font-size: clamp(28px, 4vw, 46px);
      letter-spacing:-.05em;
      line-height:1;
    }

    .cta-box p{
      margin:0;
      color:var(--muted);
      max-width:60ch;
      line-height:1.7;
    }

    .footer{
      padding: 16px 0 34px;
      color:var(--muted2);
      font-size:13px;
      text-align:center;
    }

    .reveal{
      opacity:0;
      transform: translateY(26px);
      transition: opacity .7s var(--ease), transform .7s var(--ease);
    }

    .reveal.show{
      opacity:1;
      transform: translateY(0);
    }

    .cursor-glow{
      position:fixed;
      width: 460px;
      height: 460px;
      border-radius: 50%;
      pointer-events:none;
      background: radial-gradient(circle, rgba(110,168,255,.16), rgba(110,168,255,.05) 30%, transparent 65%);
      filter: blur(10px);
      transform: translate(-50%, -50%);
      z-index:0;
      opacity:.85;
      mix-blend-mode: screen;
    }

    .ticker{
      overflow:hidden;
      border-top:1px solid rgba(255,255,255,.06);
      border-bottom:1px solid rgba(255,255,255,.06);
      background: rgba(255,255,255,.02);
      backdrop-filter: blur(12px);
    }

    .ticker-track{
      display:flex;
      gap:28px;
      padding:14px 0;
      white-space:nowrap;
      will-change: transform;
      animation: marquee 18s linear infinite;
    }

    .ticker span{
      color:var(--muted);
      font-size:13px;
      font-weight:600;
      letter-spacing:.14em;
      text-transform:uppercase;
    }

    @keyframes marquee{
      from{transform:translateX(0)}
      to{transform:translateX(-50%)}
    }

    @media (max-width: 1100px){
      .hero-grid,
      .workflow{
        grid-template-columns:1fr;
      }
      .main-panel{
        position:relative;
        right:auto;
        top:auto;
        width:100%;
        height:auto;
        min-height:620px;
        transform:none;
      }
      .showcase{
        min-height:auto;
      }
      .feature{
        grid-column: span 6;
      }
    }

    @media (max-width: 780px){
      .nav-inner{
        height:auto;
        padding:14px 0;
        flex-direction:column;
        align-items:flex-start;
      }
      .nav-actions{
        width:100%;
        justify-content:flex-start;
        flex-wrap:wrap;
      }
      .hero{
        padding-top: 26px;
      }
      .hero h1{
        max-width:none;
      }
      .hero p{
        font-size:16px;
      }
      .feature{
        grid-column: span 12;
      }
      .channel-row{
        grid-template-columns: repeat(2,1fr);
      }
      .cta-box{
        flex-direction:column;
        align-items:flex-start;
      }
      .mini-grid{
        grid-template-columns:1fr;
      }
    }
  </style>
</head>
<body>

  <div class="cursor-glow" id="cursorGlow"></div>

  <header class="nav">
    <div class="container nav-inner">
      <a class="brand" href="#">
        <span class="brand-mark"></span>
        <span>Cyfuture CRM</span>
      </a>

      <nav class="nav-links">
        <a href="#features">Features</a>
        <a href="#omnichannel">Omnichannel</a>
        <a href="#workflow">Workflow</a>
        <a href="#demo">Demo</a>
        <a href="privacy_policy.html" target="_blank">Privacy Policy</a>
        <a href="terms_of_service.html" target="_blank">Terms and Conditions</a>
      </nav>

      <div class="nav-actions">
        <a class="btn btn-secondary magnetic" href="#demo">See Demo</a>
        <button id="generateCodeBtn" class="btn btn-secondary magnetic">Generate Code</button>
      </div>
    </div>
  </header>

  <main>
    <section class="hero">
      <div class="container hero-grid">
        <div class="reveal">
          <div class="eyebrow"><span class="pulse"></span> Omnichannel CRM Demo for Modern Support Teams</div>
          <h1><span class="grad">Every message.</span><br>Every channel.<br>One control room.</h1>
          <p>
            Cyfuture CRM brings chat, email, voice, WhatsApp, and service workflows into a single responsive workspace.
            Designed for high-volume teams that need speed, clarity, and serious customer experience.
          </p>

          <div class="hero-actions">
            <a class="btn btn-primary magnetic" href="#demo">Launch Live Demo</a>
            <a class="btn btn-secondary magnetic" href="#features">Explore Features</a>
          </div>

          <div class="metric-strip">
            <div class="metric reveal">
              <div class="num">5+</div>
              <div class="label">Channels unified in one interface</div>
            </div>
            <div class="metric reveal">
              <div class="num">24/7</div>
              <div class="label">Always-on customer response capability</div>
            </div>
            <div class="metric reveal">
              <div class="num">&lt;2s</div>
              <div class="label">Fast, lightweight UI interactions</div>
            </div>
          </div>
        </div>

        <div class="showcase reveal" id="demo">
          <div class="glass-panel main-panel tilty">
            <div class="panel-top">
              <div class="dots"><span></span><span></span><span></span></div>
              <div class="panel-title">Unified Inbox</div>
              <div style="width:52px"></div>
            </div>

            <div class="panel-body">
              <div class="inbox-card">
                <div class="inbox-top">
                  <div style="display:flex; gap:12px; align-items:center;">
                    <div class="avatar"></div>
                    <div>
                      <div style="font-weight:800; letter-spacing:-.03em;">Live conversation: Rahul Sharma</div>
                      <div style="color:var(--muted2); font-size:12px; margin-top:4px;">Customer is moving from WhatsApp to email</div>
                    </div>
                  </div>
                  <div class="chip chat">● Chat</div>
                </div>
                <p class="msg">
                  “Hi, I started on WhatsApp but I need the invoice on email. Can someone continue without repeating the issue?”
                </p>
                <div class="tag-row">
                  <span class="tag">Auto context sync</span>
                  <span class="tag">AI routing</span>
                  <span class="tag">Agent handoff</span>
                </div>
              </div>

              <div class="mini-grid">
                <div class="mini-card">
                  <div class="chip mail">✉ Email</div>
                  <h3 style="margin-top:12px;">Ticket continuity</h3>
                  <p>Conversation history stays attached even when the channel changes.</p>
                </div>
                <div class="mini-card">
                  <div class="chip call">☎ Voice</div>
                  <h3 style="margin-top:12px;">Call tracking</h3>
                  <p>Agents see call logs, notes, and follow-up tasks in one timeline.</p>
                </div>
                <div class="mini-card">
                  <div class="chip wa">◉ WhatsApp</div>
                  <h3 style="margin-top:12px;">Fast replies</h3>
                  <p>Pre-approved templates and smart shortcuts cut response time.</p>
                </div>
                <div class="mini-card">
                  <div class="chip chat">◌ Chat</div>
                  <h3 style="margin-top:12px;">Instant routing</h3>
                  <p>Assign chats based on queue, skill, department, or priority.</p>
                </div>
              </div>
            </div>
          </div>

          <div class="floating one">
            <div class="small">SLA</div>
            <div class="big">99.4%</div>
            <div class="small">met on live support</div>
          </div>

          <div class="floating two">
            <div class="small">Active agents</div>
            <div class="big">1000+</div>
            <div class="small">across queues</div>
          </div>

          <div class="floating three">
            <div class="small">Response time</div>
            <div class="big">1m 8s</div>
            <div class="small">average first response</div>
          </div>
        </div>
      </div>
    </section>

    <div class="ticker">
      <div class="container">
        <div class="ticker-track">
          <span>Unified Inbox</span>
          <span>Smart Routing</span>
          <span>Workflow Automation</span>
          <span>Call + Chat + Email</span>
          <span>WhatsApp Integration</span>
          <span>Agent Productivity</span>
          <span>Customer History</span>
          <span>Unified Inbox</span>
          <span>Smart Routing</span>
          <span>Workflow Automation</span>
          <span>Call + Chat + Email</span>
          <span>WhatsApp Integration</span>
          <span>Agent Productivity</span>
          <span>Customer History</span>
        </div>
      </div>
    </div>

    <section class="section" id="features">
      <div class="container">
        <div class="section-header reveal">
          <div>
            <h2>Built to feel premium, fast, and interactive</h2>
          </div>
          <p>
            Every component reacts to the user. Hover states are layered, motion is subtle but alive, and the layout is structured to present Cyfuture CRM like a serious omnichannel platform.
          </p>
        </div>

        <div class="feature-grid">
          <div class="feature reveal">
            <div class="icon">✦</div>
            <h3>Unified Conversations</h3>
            <p>Bring chat, mail, call logs, and WhatsApp into one continuous customer timeline with zero context loss.</p>
            <div class="foot">Hover reacts →</div>
          </div>

          <div class="feature reveal">
            <div class="icon">◎</div>
            <h3>Agent Workbench</h3>
            <p>Give support teams an immersive workspace with clean hierarchy, live status, queue awareness, and quick actions.</p>
            <div class="foot">Designed for speed →</div>
          </div>

          <div class="feature reveal">
            <div class="icon">↺</div>
            <h3>Smart Automation</h3>
            <p>Route, assign, escalate, and trigger follow-ups automatically based on rules, tags, SLA, or customer segment.</p>
            <div class="foot">Rule-based flow →</div>
          </div>
        </div>
      </div>
    </section>

    <section class="section" id="omnichannel">
      <div class="container workflow">
        <div class="workflow-card workflow-left reveal">
          <h3>Omnichannel customer flow, visualized like a control center</h3>
          <p>
            This section should feel like a product demo, not a marketing page. The goal is to show that Cyfuture CRM can handle real-time customer movement across channels while keeping one shared context.
          </p>

          <div class="timeline">
            <div class="step">
              <div class="step-badge">1</div>
              <div>
                <strong>Capture the first touch</strong>
                <span>Customer starts on chat, WhatsApp, or email and instantly enters the same queue.</span>
              </div>
            </div>
            <div class="step">
              <div class="step-badge">2</div>
              <div>
                <strong>Enrich with context</strong>
                <span>Show account details, prior tickets, tags, and SLA info before the agent replies.</span>
              </div>
            </div>
            <div class="step">
              <div class="step-badge">3</div>
              <div>
                <strong>Resolve without friction</strong>
                <span>Switch channels without losing the conversation thread or making the customer repeat themselves.</span>
              </div>
            </div>
          </div>
        </div>

        <div class="workflow-card reveal">
          <div class="dashboard">
            <div class="dash-top">
              <div>
                <div style="font-size:13px;color:var(--muted2);letter-spacing:.14em;text-transform:uppercase;font-weight:700;">Live channel load</div>
                <div style="font-size:24px;font-weight:800;letter-spacing:-.04em;margin-top:6px;">Omnichannel health</div>
              </div>
              <div class="live"><i></i> live</div>
            </div>

            <div class="channel-row">
              <div class="channel">
                <div class="c1">Chat</div>
                <div class="c2">412</div>
              </div>
              <div class="channel">
                <div class="c1">Email</div>
                <div class="c2">188</div>
              </div>
              <div class="channel">
                <div class="c1">Calls</div>
                <div class="c2">73</div>
              </div>
              <div class="channel">
                <div class="c1">WhatsApp</div>
                <div class="c2">265</div>
              </div>
            </div>

            <div class="activity">
              <div class="activity-item">
                <div class="activity-meta">
                  <div class="bubble">A</div>
                  <div>
                    <strong>Assignment engine routed lead to billing team</strong>
                    <span>High priority, repeated contact, and invoice context detected</span>
                  </div>
                </div>
                <div class="activity-time">12s ago</div>
              </div>

              <div class="activity-item">
                <div class="activity-meta">
                  <div class="bubble">M</div>
                  <div>
                    <strong>WhatsApp customer moved to email thread</strong>
                    <span>Agent preserved previous chat context automatically</span>
                  </div>
                </div>
                <div class="activity-time">1m ago</div>
              </div>

              <div class="activity-item">
                <div class="activity-meta">
                  <div class="bubble">S</div>
                  <div>
                    <strong>Voice callback scheduled from unresolved ticket</strong>
                    <span>SLA timer triggered an escalation workflow</span>
                  </div>
                </div>
                <div class="activity-time">4m ago</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="section" id="workflow">
      <div class="container">
        <div class="section-header reveal">
          <div>
            <h2>Hover-first UI. Motion everywhere.</h2>
          </div>
          <p>
            The experience uses magnetic buttons, tilt effects, parallax gradients, animated sections, and responsive cards so every mouse movement feels like the page is responding.
          </p>
        </div>

        <div class="feature-grid">
          <div class="feature reveal">
            <div class="icon">◐</div>
            <h3>Cursor-reactive lighting</h3>
            <p>The background glow follows the pointer, giving the page a live premium desktop-app feel.</p>
          </div>
          <div class="feature reveal">
            <div class="icon">❖</div>
            <h3>Magnetic interactions</h3>
            <p>Primary actions pull slightly toward the cursor, creating a tactile, high-end interface response.</p>
          </div>
          <div class="feature reveal">
            <div class="icon">▣</div>
            <h3>Layered depth</h3>
            <p>Cards rise, tilt, and shift on hover to give the page a sophisticated product-showcase identity.</p>
          </div>
        </div>
      </div>
    </section>

    <section class="cta" id="cta">
      <div class="container">
        <div class="cta-box reveal">
          <div>
            <h2>Turn Cyfuture CRM into a demo page people remember.</h2>
            <p>
              This layout is built to impress stakeholders, clients, and internal teams. It behaves like a premium SaaS product page and positions omnichannel CRM as something modern, reliable, and fast.
            </p>
          </div>
          <a class="btn btn-primary magnetic" href="#">Start Demo</a>
        </div>
      </div>
    </section>

    <div class="footer">© 2026 Cyfuture CRM. All rights reserved.</div>
  </main>

  <script>
    // Cursor glow follows mouse movement
    const glow = document.getElementById('cursorGlow');
    window.addEventListener('pointermove', (e) => {
      document.documentElement.style.setProperty('--mx', e.clientX + 'px');
      document.documentElement.style.setProperty('--my', e.clientY + 'px');
      glow.style.left = e.clientX + 'px';
      glow.style.top = e.clientY + 'px';
    });

    // Reveal on scroll
    const reveals = document.querySelectorAll('.reveal');
    const io = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if(entry.isIntersecting){
          entry.target.classList.add('show');
          io.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12 });

    reveals.forEach(el => io.observe(el));

    // Magnetic buttons
    const magnets = document.querySelectorAll('.magnetic');
    magnets.forEach(el => {
      el.addEventListener('mousemove', (e) => {
        const rect = el.getBoundingClientRect();
        const x = e.clientX - rect.left - rect.width / 2;
        const y = e.clientY - rect.top - rect.height / 2;
        el.style.transform = `translate(${x * 0.16}px, ${y * 0.16}px) scale(1.02)`;
      });
      el.addEventListener('mouseleave', () => {
        el.style.transform = '';
      });
    });

    // Subtle tilt effect for the showcase panel
    const tilty = document.querySelector('.tilty');
    if (tilty) {
      const parent = tilty.parentElement;
      parent.addEventListener('mousemove', (e) => {
        const rect = parent.getBoundingClientRect();
        const px = (e.clientX - rect.left) / rect.width;
        const py = (e.clientY - rect.top) / rect.height;
        const rx = (py - 0.5) * -8;
        const ry = (px - 0.5) * 10;
        tilty.style.transform = `translateZ(0) rotateX(${rx}deg) rotateY(${ry}deg)`;
      });
      parent.addEventListener('mouseleave', () => {
        tilty.style.transform = 'translateZ(0) rotateY(-8deg) rotateX(4deg)';
      });
    }

    // Gentle floating movement on scroll
    const floatingCards = document.querySelectorAll('.floating');
    window.addEventListener('scroll', () => {
      const y = window.scrollY;
      floatingCards.forEach((card, index) => {
        const shift = Math.sin((y / 240) + index) * 6;
        card.style.transform = card.dataset.base + ` translateY(${shift}px)`;
      });
    });

    // Preserve original transforms for floating cards
    document.querySelectorAll('.floating').forEach(card => {
      const base = getComputedStyle(card).transform;
      card.dataset.base = base === 'none' ? '' : base;
    });

    // Chatwoot integration
    (function(d,t) {
      var BASE_URL = "https://cychat.cyfuture.cloud"; // replace with actual Chatwoot base URL
      var g = d.createElement(t), s = d.getElementsByTagName(t)[0];
      g.src = BASE_URL + "/packs/js/sdk.js";
      g.defer = true;
      g.async = true;
      s.parentNode.insertBefore(g,s);
      g.onload = function(){
        window.chatwootSDK.run({
          websiteToken: 'P57skDByZteAKMLmenY3mEn3',
          baseUrl: BASE_URL
        });
      }
    })(document,"script");
  </script>
  <script>
  function initCobrowse(){if(window.CobrowseIO)return window.CobrowseIO.license="ROPcWaAizQC1KQ",void window.CobrowseIO.client().then((()=>window.CobrowseIO.start()));const o=new Promise((o=>{const e=document.createElement("script");e.src="https://js.cobrowse.io/CobrowseIO.js",e.async=!0,e.crossOrigin="anonymous",e.onload=()=>{o(window.CobrowseIO)},document.head.appendChild(e)}));window.CobrowseIO={license:"ROPcWaAizQC1KQ",client:()=>o.then((o=>o))},window.CobrowseIO.client().then((()=>{window.CobrowseIO.start()}))}function generateCode(){window.CobrowseIO.client().then((()=>{window.CobrowseIO.createSessionCode().then((o=>{console.log("Your Cobrowse session code is:",o),alert(`Your Cobrowse session code is: ${o}`)}))}))}window.addEventListener("load",(()=>{initCobrowse(),document.getElementById("generateCodeBtn").addEventListener("click",generateCode)}));
  </script>
</body>
</html>