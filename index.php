<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}
?>
<!doctype html>
<html lang="en" data-theme="light">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Smart Home Energy Management</title>

  <!-- PWA manifest -->
  <link rel="manifest" href="manifest.json">
  <meta name="theme-color" content="#0981e4">

  <!-- iOS PWA support -->
  <link rel="apple-touch-icon" href="assets/image/icon-192.png">
  <meta name="apple-mobile-web-app-capable" content="yes">
  <meta name="apple-mobile-web-app-status-bar-style" content="default">
  <meta name="apple-mobile-web-app-title" content="SmartPower">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>

  <style>
    :root{
      --accent:#0d6efd;
      --accent-2:#36a1ff;

      --bg:#f5f7fb;
      --bg-soft:#ffffff;
      --card:#ffffff;

      --text:#0f172a;
      --muted:#5b6475;
      --border: rgba(15, 23, 42, 0.10);

      --radius:20px;
    }

    [data-theme="dark"]{
      --bg:#050816;
      --bg-soft:#050816;
      --card:#0b1120;

      --text:#e5e7eb;
      --muted:#cbd5e1;
      --border: rgba(148,163,184,0.35);
    }

    *{ box-sizing:border-box; }

    body{
      margin:0;
      font-family:"Inter","Segoe UI",system-ui,-apple-system,Roboto,Arial,sans-serif;
      background:radial-gradient(circle at top, #dbeafe 0, var(--bg) 52%);
      min-height:100vh;
      color:var(--text);
    }

    [data-theme="dark"] body{
      background:
        radial-gradient(circle at top, rgba(37,99,235,0.18) 0, var(--bg) 60%),
        linear-gradient(180deg, #050816, #020617);
    }

    .page{
      min-height:100vh;
      display:flex;
      flex-direction:column;
    }

    .container-main{
      width:100%;
      max-width:1100px;
      margin:0 auto;
      padding:24px 16px 12px;
      display:flex;
      flex-direction:column;
      gap:14px;
      flex:1;
    }

    /* -------- HEADER -------- */
    .nav-brand{
      display:flex;
      align-items:center;
      justify-content:space-between;
      gap:12px;
    }
    .brand-left{
      display:flex;
      align-items:center;
      gap:10px;
      min-width:0;
    }
    .logo-circle{
      height:38px;width:38px;
      border-radius:12px;
      border:1px solid rgba(59,130,246,0.18);
      display:flex;align-items:center;justify-content:center;
      background:radial-gradient(circle at 20% 0,#bfdbfe,#1d4ed8);
      box-shadow:0 10px 25px rgba(37,99,235,0.35);
      color:white;
      font-size:1.2rem;
      font-weight:900;
      flex:0 0 auto;
    }
    .brand-txt{
      display:flex;flex-direction:column;
      min-width:0;
    }
    .brand-txt span:first-child{
      font-size:1.02rem;
      font-weight:900;
      letter-spacing:.03em;
      color:var(--text);
      line-height:1.1;
    }
    .brand-txt span:last-child{
      font-size:.72rem;
      color:var(--muted);
      text-transform:uppercase;
      letter-spacing:.16em;
      font-weight:700;
      line-height:1.1;
    }

    .theme-toggle{
      border-radius:999px;
      border:1px solid var(--border);
      padding:6px 10px;
      display:flex;
      align-items:center;
      gap:8px;
      font-size:.8rem;
      cursor:pointer;
      background:radial-gradient(circle at top left, rgba(96,165,250,0.18), rgba(15,23,42,0.02));
      color:var(--text);
      font-weight:800;
      white-space:nowrap;
    }
    .theme-toggle i{ font-size:.95rem; }

    /* nav links row */
    .nav-links{
      display:flex; 
      flex-wrap:wrap; 
      gap:8px;
      background:var(--card);
      border:1px solid var(--border);
      border-radius:16px;
      padding:8px 10px;
      font-size:.85rem;
      box-shadow:0 10px 25px rgba(15,23,42,0.08);

      width:100%;
      justify-content:center;
    }
    .nav-links a{
      color:var(--muted);
      text-decoration:none;
      font-weight:800;
      padding:4px 10px;
      border-radius:999px;
      white-space:nowrap;
    }
    .nav-links a:hover{
      color:var(--text);
      background:rgba(13,110,253,0.08);
    }

    /* -------- HERO -------- */
    .hero-content{
      display:grid;
      grid-template-columns: minmax(0,1.15fr) minmax(0,0.85fr);
      gap:18px;
      margin-top:6px;
      align-items:stretch;
    }
    @media (max-width:900px){
      .hero-content{ grid-template-columns:1fr; }
    }

    .hero-card{
      background:var(--card);
      border-radius:var(--radius);
      border:1px solid var(--border);
      padding:20px 18px;
      box-shadow:0 18px 40px rgba(15,23,42,0.15);
      position:relative;
      overflow:hidden;
    }

    .eyebrow{
      display:inline-flex;
      align-items:center;
      gap:6px;
      font-size:.75rem;
      padding:3px 9px;
      border-radius:999px;
      border:1px solid rgba(59,130,246,0.25);
      background:radial-gradient(circle at 0 0,rgba(96,165,250,0.25),rgba(15,23,42,0.02));
      color:#1d4ed8;
      font-weight:700;
      text-transform:uppercase;
      letter-spacing:.09em;
      margin-bottom:8px;
    }

    .hero-title{
      font-size:clamp(1.75rem,4vw,2.35rem);
      font-weight:900;
      letter-spacing:.01em;
      margin-bottom:8px;
      color:var(--text);
    }
    .hero-sub{
      font-size:1.02rem;
      color:var(--muted);
      max-width:720px;
      margin-bottom:14px;
    }

    .hero-cta-row{
      display:flex;
      flex-wrap:wrap;
      gap:10px;
      align-items:center;
      margin-top:10px;
    }
    .btn-primary-main{
      border-radius:999px;
      border:none;
      padding:10px 18px;
      font-size:.95rem;
      font-weight:800;
      display:inline-flex;
      align-items:center;
      gap:8px;
      background:linear-gradient(135deg,#2563eb,#1d4ed8);
      color:#eff6ff;
      box-shadow:0 14px 30px rgba(37,99,235,0.5);
      text-decoration:none;
    }
    .btn-primary-main:hover{ filter:brightness(1.05); color:#fff; }
    .btn-ghost{
      border-radius:999px;
      padding:9px 15px;
      border:1px dashed rgba(148,163,184,0.7);
      font-size:.9rem;
      display:inline-flex;
      align-items:center;
      gap:6px;
      color:var(--muted);
      background:rgba(15,23,42,0.01);
      text-decoration:none;
      font-weight:800;
    }
    .btn-ghost:hover{
      color:var(--text);
      border-color:var(--accent);
      background:rgba(13,110,253,0.06);
    }

    /* -------- RIGHT VISUAL PANEL -------- */
    .hero-visual{
      position:relative;
      min-height:280px;
    }
    .panel{
      position:absolute;
      inset:0;
      border-radius:22px;
      background:radial-gradient(circle at 0 0,rgba(59,130,246,0.35),#020617);
      padding:14px;
      display:flex;
      flex-direction:column;
      gap:10px;
      border:1px solid rgba(148,163,184,0.45);
      box-shadow:0 20px 60px rgba(15,23,42,0.9);
    }

    /* Make panel readable in both themes */
    .panel, .panel *{ color:#f9fafb; }
    html[data-theme="light"] .panel{
      background: radial-gradient(circle at 0 0, rgba(59,130,246,0.45), #111827);
    }

    .panel-header{
      display:flex;
      align-items:center;
      justify-content:space-between;
      font-size:.9rem;
      font-weight:700;
      letter-spacing:.02em;
    }
    .panel-status-dot{
      width:8px;height:8px;border-radius:999px;
      background:#22c55e; box-shadow:0 0 12px rgba(34,197,94,0.9);
      display:inline-block;
    }

    .panel-readout{
      display:flex; 
      justify-content:space-between; 
      align-items:flex-end; 
      gap:8px;
      font-size:.9rem;
    }
    .panel-main-value{
      font-size:2.35rem;
      font-weight:900;
      line-height:1.05;
    }
    .panel-main-caption{
      font-size:.9rem;
      font-weight:600;
      opacity:.95;
    }

    .panel-mini-grid{
      display:grid; 
      grid-template-columns:repeat(3,minmax(0,1fr));
      gap:6px;
      font-size:.8rem;
    }
    .mini-card{
      border-radius:10px;
      background:rgba(15,23,42,0.7);
      border:1px solid rgba(148,163,184,0.55);
      padding:6px;
    }
    .mini-label{
      font-size:.72rem;
      font-weight:800;
      opacity:.95;
    }
    .mini-value{
      font-size:.95rem;
      font-weight:900;
    }
    .mini-chip{
      display:inline-flex; 
      align-items:center; 
      gap:4px;
      font-size:.68rem; 
      margin-top:3px; 
      padding:3px 6px; 
      border-radius:999px;
      background:rgba(22,163,74,0.14); 
      color:#bbf7d0;
      font-weight:800;
    }

    /* -------- SECTIONS -------- */
    .section{
      margin-top:8px;
      background:var(--card);
      border:1px solid var(--border);
      border-radius:var(--radius);
      padding:22px 18px;
      box-shadow:0 14px 30px rgba(15,23,42,0.10);
    }

    .section-title{
      font-weight:900;
      font-size:1.5rem;
      margin-bottom:6px;
      color:var(--text);
    }
    .section-sub{
      color:var(--muted);
      margin-bottom:16px;
      font-size:.98rem;
    }

    .grid-3{
      display:grid;
      grid-template-columns:repeat(3,minmax(0,1fr));
      gap:12px;
    }
    .grid-2{
      display:grid;
      grid-template-columns:repeat(2,minmax(0,1fr));
      gap:12px;
    }
    @media (max-width:900px){
      .grid-3, .grid-2{ grid-template-columns:1fr; }
    }

    .sh-card{
      background:var(--card);
      border:1px solid var(--border);
      border-radius:16px;
      padding:16px;
      box-shadow:0 10px 20px rgba(15,23,42,0.08);
      height:100%;
      color:var(--text);
    }
    .sh-card i{ font-size:22px; color:var(--accent); }
    .sh-card h5, .sh-card h6{
      font-weight:900;
      margin:8px 0 6px;
      color:var(--text);
    }
    .sh-card p, .sh-card ul{
      color:var(--muted);
      margin:0;
      font-size:.95rem;
      line-height:1.6;
    }

    .step-num{
      width:36px;height:36px;border-radius:10px;
      background:linear-gradient(90deg,var(--accent),var(--accent-2));
      display:grid;place-items:center;color:white;font-weight:900;
      margin-bottom:10px;
      font-size:.95rem;
    }

    .terms-grid{
      display:grid;
      grid-template-columns:repeat(2,minmax(0,1fr));
      gap:12px;
      margin-top:6px;
    }
    @media (max-width:900px){
      .terms-grid{ grid-template-columns:1fr; }
    }

    /* contact area */
    .contact-banner{
      border-radius:18px;
      padding:40px 18px;
      text-align:center;
      background:radial-gradient(circle at top left, rgba(96,165,250,0.25), rgba(15,23,42,0.02));
      border:1px solid var(--border);
      margin-bottom:12px;
      color:var(--text);
    }
    .contact-items{
      display:grid; 
      grid-template-columns:repeat(3,minmax(0,1fr)); 
      gap:12px;
    }
    @media (max-width:900px){
      .contact-items{ grid-template-columns:1fr; }
    }

    .contact-item{
      background:var(--card);
      border:1px solid var(--border);
      border-radius:16px;
      padding:16px;
      text-align:center;
      box-shadow:0 10px 20px rgba(15,23,42,0.08);
      color:var(--text);
    }
    .contact-item i{ font-size:22px; color:var(--accent); margin-bottom:8px; }
    .contact-item .value{ font-weight:900; word-break:break-word; }

    .contact-btn{
      display:inline-flex; align-items:center; gap:6px;
      padding:7px 10px; border-radius:10px;
      background:var(--bg-soft);
      border:1px solid var(--border);
      color:var(--text); font-weight:800; text-decoration:none;
      font-size:.9rem; margin:4px;
    }
    .contact-btn:hover{ color:var(--accent); }

    .contact-link{
      color:inherit; font-weight:900; text-decoration:underline; text-decoration-style:dotted;
    }

    .footer{
      padding:12px 16px 18px;
      font-size:.75rem;
      text-align:center;
      color:var(--muted);
    }

    /* ---- DARK MODE FIXES ---- */
    [data-theme="dark"] .hero-card,
    [data-theme="dark"] .section,
    [data-theme="dark"] .sh-card,
    [data-theme="dark"] .contact-item,
    [data-theme="dark"] .nav-links{
      background: rgba(11,17,32,0.96);
      border-color: rgba(148,163,184,0.35);
      color: var(--text);
    }
    [data-theme="dark"] .eyebrow{
      color:#bfdbfe;
      border-color: rgba(191,219,254,0.35);
      background: rgba(37,99,235,0.20);
    }
    [data-theme="dark"] .contact-banner{
      color:#e5e7eb;
      background: radial-gradient(circle at top left, rgba(59,130,246,0.25), rgba(2,6,23,0.1));
    }
    [data-theme="dark"] .contact-banner p{
      color:#d1d5db;
    }
    [data-theme="dark"] .nav-links a{
      color:#e5e7eb;
    }
    [data-theme="dark"] .nav-links a:hover{
      color:#ffffff;
      background: rgba(59,130,246,0.18);
    }
    [data-theme="dark"] .sh-card i,
    [data-theme="dark"] .contact-item i{
      color:#93c5fd;
    }

    /* ---- RESPONSIVE TUNING ---- */
    @media (max-width: 900px){
      .hero-visual{ min-height:auto; }
      .panel{
        position:relative;
        inset:auto;
        width:100%;
      }
    }

    @media (max-width: 576px){
      .container-main{ padding:18px 12px 10px; }
      .hero-card{ padding:16px 14px; }
      .section{ padding:18px 14px; }
      .hero-title{ font-size:1.6rem; }
      .hero-sub{ font-size:.95rem; }
      .theme-toggle span{ display:none; } /* icon-only on tiny screens */
    }

    @media (max-width: 420px){
      .panel-mini-grid{ grid-template-columns:1fr; }
    }
  </style>
</head>

<body>
<div class="page">
  <main class="container-main">

    <header class="nav-brand">
      <div class="brand-left">
        <div class="logo-circle">SE</div>
        <div class="brand-txt">
          <span>Smart Energy</span>
          <span>Energy Management System</span>
        </div>
      </div>
      <button class="theme-toggle" id="themeToggle" type="button" aria-label="Toggle theme">
        <i class="fa-solid fa-circle-half-stroke"></i>
        <span>Toggle theme</span>
      </button>
    </header>

    <nav class="nav-links" aria-label="Primary">
      <a href="#features">Features</a>
      <a href="#how">How it works</a>
      <a href="#about">About</a>
      <a href="#terms">Terms &amp; Conditions</a>
      <a href="#contact">Contact</a>
    </nav>

    <section class="hero-content">
      <article class="hero-card">
        <div class="eyebrow">
          <i class="fa-solid fa-bolt"></i>
          LIVE HOME POWER ANALYZER
        </div>

        <h1 class="hero-title">Smart Home Energy Management</h1>
        <p class="hero-sub">
          Monitor electricity usage in real time, manage appliances automatically,
          and stay within your monthly energy threshold — anytime, on any device.
        </p>

        <div class="hero-cta-row">
          <a href="login.php" class="btn-primary-main">
            <i class="fa-solid fa-right-to-bracket"></i>
            Login
          </a>
          <a href="register.php" class="btn-ghost">
            <i class="fa-solid fa-user-plus"></i>
            Create Account
          </a>
        </div>
      </article>

      <aside class="hero-visual" aria-label="Live power preview">
        <div class="panel">
          <div class="panel-header">
            <div>
              <span class="panel-status-dot"></span>
              <span class="ms-2">Home Load Monitor</span>
            </div>
            <span style="font-size:.68rem;">ESP32 — Live</span>
          </div>

          <div class="panel-readout">
            <div>
              <div class="panel-main-value">1.23 kW</div>
              <div class="panel-main-caption">Current total power</div>
            </div>
            <div style="text-align:right;">
              <div>Voltage: <b>230 V</b></div>
              <div>Current: <b>5.3 A</b></div>
              <div>Power Factor: <b>0.92</b></div>
            </div>
          </div>

          <div class="panel-mini-grid">
            <div class="mini-card">
              <div class="mini-label">TODAY USAGE</div>
              <div class="mini-value">3.4 kWh</div>
              <div class="mini-chip">
                <i class="fa-solid fa-circle-arrow-up"></i> +4.2% vs yesterday
              </div>
            </div>
            <div class="mini-card">
              <div class="mini-label">THIS MONTH</div>
              <div class="mini-value">42.8 kWh</div>
              <div class="mini-chip">
                <i class="fa-solid fa-bell"></i> 75% of threshold
              </div>
            </div>
            <div class="mini-card">
              <div class="mini-label">ACTIVE LOADS</div>
              <div class="mini-value">4 / 6</div>
              <div class="mini-chip" style="background:rgba(239,68,68,0.12);color:#fecaca;">
                <i class="fa-solid fa-fire"></i> Heavy use
              </div>
            </div>
          </div>
        </div>
      </aside>
    </section>

    <section id="features" class="section">
      <div class="section-title">Key Features</div>
      <div class="grid-3">
        <div class="sh-card">
          <i class="fa-solid fa-bolt"></i>
          <h5>Real-time Monitoring</h5>
          <p>ESP32 streams voltage/current and kWh live into your dashboard.</p>
        </div>

        <div class="sh-card">
          <i class="fa-solid fa-sliders"></i>
          <h5>Automatic Load Control</h5>
          <p>Disables heavy appliances when near the threshold.</p>
        </div>

        <div class="sh-card">
          <i class="fa-solid fa-chart-line"></i>
          <h5>Smart Insights</h5>
          <p>Find power-hungry devices and reduce electricity costs.</p>
        </div>
      </div>
    </section>

    <section id="how" class="section">
      <div class="section-title">How It Works</div>
      <div class="grid-3">
        <div class="sh-card">
          <div class="step-num">1</div>
          <h6>Connect ESP32</h6>
          <p>Attach sensors to your home line to measure voltage and current.</p>
        </div>

        <div class="sh-card">
          <div class="step-num">2</div>
          <h6>Monitor Usage</h6>
          <p>Your dashboard updates kWh and device status in real time.</p>
        </div>

        <div class="sh-card">
          <div class="step-num">3</div>
          <h6>Auto-Control Loads</h6>
          <p>Heavy loads can be reduced automatically to avoid overconsumption.</p>
        </div>
      </div>
    </section>

    <section id="about" class="section">
      <div class="section-title">About the Project</div>
      <div class="grid-2">
        <div class="sh-card">
          <h5><i class="fa-solid fa-circle-info me-2"></i>Project Overview</h5>
          <p>
            Smart Home Power Analyzer and Management System uses ESP32 sensors to compute kWh in real time,
            showing usage on a dashboard and auto-controlling appliances when the limit is near.
          </p>
        </div>

        <div class="sh-card">
          <h5><i class="fa-solid fa-bullseye me-2"></i>Goal</h5>
          <p>
            To reduce electricity waste through live monitoring, alerts, and intelligent load control.
          </p>
        </div>
      </div>
    </section>

    <section id="terms" class="section">
      <div class="section-title">Terms &amp; Conditions</div>
      <div class="section-sub">Please read these terms before using the system.</div>

      <div class="terms-grid">
        <div class="sh-card">
          <h6><i class="fa-solid fa-check-circle me-2"></i> Acceptance &amp; Use</h6>
          <ul>
            <li>By creating an account and using the system, you agree to these terms.</li>
            <li>If you do not agree, please stop using the platform.</li>
            <li>This system is for home energy monitoring and appliance management.</li>
          </ul>
        </div>

        <div class="sh-card">
          <h6><i class="fa-solid fa-bolt me-2"></i> System Purpose</h6>
          <ul>
            <li>The system provides real-time kWh monitoring and insights.</li>
            <li>It is a capstone/educational project and may not be 100% accurate in all setups.</li>
            <li>Accuracy depends on correct sensor installation and stable ESP32 connection.</li>
          </ul>
        </div>

        <div class="sh-card">
          <h6><i class="fa-solid fa-user-shield me-2"></i> User Responsibilities</h6>
          <ul>
            <li>Provide true and updated account details.</li>
            <li>Do not attempt to hack, reverse-engineer, or disrupt the system.</li>
            <li>Use the dashboard and devices only for lawful purposes.</li>
          </ul>
        </div>

        <div class="sh-card">
          <h6><i class="fa-solid fa-lock me-2"></i> Data &amp; Privacy</h6>
          <ul>
            <li>Your readings and appliance data are stored to show dashboard analytics.</li>
            <li>We do not sell or share personal data with third parties.</li>
            <li>Deleting your account removes your stored settings and usage history.</li>
          </ul>
        </div>

        <div class="sh-card">
          <h6><i class="fa-solid fa-triangle-exclamation me-2"></i> Liability</h6>
          <ul>
            <li>Developers are not responsible for incorrect readings caused by setup issues.</li>
            <li>No liability for appliance damage, power interruptions, or misconfiguration.</li>
            <li>Use the system at your own risk and verify results when needed.</li>
          </ul>
        </div>

        <div class="sh-card">
          <h6><i class="fa-solid fa-rotate me-2"></i> Updates</h6>
          <ul>
            <li>We may update or modify system features without prior notice.</li>
            <li>Terms may change over time and updates will be posted here.</li>
            <li>Continued use means you accept any updated terms.</li>
          </ul>
        </div>
      </div>
    </section>

    <section id="contact" class="section">
      <div class="contact-banner">
        <h3 style="font-weight:900;margin-bottom:4px;">Contact Us</h3>
        <p style="margin:0;color:var(--muted);">Need help or questions? Reach out anytime.</p>
      </div>

      <div class="contact-items">
        <div class="contact-item">
          <i class="fa-solid fa-user"></i>
          <div class="value">TAPCC</div>
          <div style="color:var(--muted);font-size:.85rem;">Developer</div>
        </div>

        <div class="contact-item">
          <i class="fa-solid fa-phone"></i>
          <div class="value mb-2">09959439345</div>
          <div>
            <a href="tel:+639959439345" class="contact-btn"><i class="fa-solid fa-phone"></i> Call</a>
            <a href="sms:+639959439345" class="contact-btn"><i class="fa-solid fa-comment-dots"></i> Text</a>
          </div>
        </div>

        <div class="contact-item">
          <i class="fa-solid fa-envelope"></i>
          <div class="value">
            <a class="contact-link" target="_blank" rel="noopener"
               href="https://mail.google.com/mail/?view=cm&fs=1&to=smartenergysystem2025@gmail.com">
              smartenergysystem2025@gmail.com
            </a>
          </div>
        </div>
      </div>
    </section>

  </main>

  <footer class="footer">
    © <?= date("Y") ?> Smart Home Energy Management System<br>
    Capstone Project — Smart Home Power Analyzer &amp; Management System
  </footer>
</div>

<script>
  // Theme toggle (persisted)
  (function(){
    const root = document.documentElement;
    const saved = localStorage.getItem("theme") || "light";
    root.setAttribute("data-theme", saved);

    const btn = document.getElementById("themeToggle");
    if(btn){
      btn.addEventListener("click", () => {
        const current = root.getAttribute("data-theme") === "dark" ? "dark" : "light";
        const next = current === "dark" ? "light" : "dark";
        root.setAttribute("data-theme", next);
        localStorage.setItem("theme", next);
      });
    }
  })();
</script>

<script>
  // Service worker for PWA
  if ('serviceWorker' in navigator) {
    window.addEventListener('load', function () {
      navigator.serviceWorker.register('sw.js')
        .catch(function (err) {
          console.error('Service worker registration failed:', err);
        });
    });
  }
</script>

</body>
</html>
