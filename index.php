<?php
session_start();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>MiniGroww - Stocks & SIP</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="assets/css/dark-theme-extended.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    .home-hero{background:linear-gradient(135deg,#2563eb 0%,#0ea5a4 100%);padding:80px 20px;text-align:center;color:#fff;position:relative;overflow:hidden;margin-bottom:60px}
    .home-hero::before{content:'';position:absolute;top:-50%;right:-10%;width:500px;height:500px;background:radial-gradient(circle,rgba(255,255,255,0.15),transparent);border-radius:50%;animation:float 8s ease-in-out infinite}
    .home-hero h1{font-size:3.5rem;font-weight:900;margin:0 0 20px;letter-spacing:-1px;text-shadow:0 2px 20px rgba(0,0,0,0.15)}
    .home-hero p{font-size:1.3rem;margin:0 0 30px;opacity:0.95;font-weight:500;max-width:700px;margin-left:auto;margin-right:auto}
    .home-hero .cta-group{display:flex;gap:16px;justify-content:center;flex-wrap:wrap}
    .home-hero .cta{display:inline-block;background:#fff;color:#2563eb;padding:14px 32px;border-radius:12px;text-decoration:none;font-weight:800;font-size:1.1rem;box-shadow:0 4px 20px rgba(0,0,0,0.2);transition:all 0.3s ease}
    .home-hero .cta:hover{transform:translateY(-3px);box-shadow:0 8px 30px rgba(0,0,0,0.3)}
    .home-hero .cta-secondary{background:transparent;border:2px solid #fff;color:#fff}
    .home-hero .cta-secondary:hover{background:rgba(255,255,255,0.1)}
    .stats-section{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:24px;margin-bottom:60px}
    .stat-card{background:var(--card);padding:28px;border-radius:14px;text-align:center;box-shadow:0 4px 16px rgba(0,0,0,0.06);transition:all 0.3s ease}
    .stat-card:hover{transform:translateY(-5px);box-shadow:0 8px 24px rgba(0,0,0,0.12)}
    .stat-number{font-size:2.8rem;font-weight:900;color:#2563eb;margin:0 0 8px;background:linear-gradient(135deg,#2563eb,#0ea5a4);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text}
    .stat-label{font-size:1rem;color:var(--muted);font-weight:600}
    .features-section{margin-bottom:60px}
    .features-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:28px}
    .feature-card{background:var(--card);padding:32px;border-radius:16px;box-shadow:0 4px 16px rgba(0,0,0,0.06);transition:all 0.3s ease;border:1px solid rgba(37,99,235,0.1)}
    .feature-card:hover{transform:translateY(-5px);box-shadow:0 8px 24px rgba(37,99,235,0.2);border-color:rgba(37,99,235,0.3)}
    .feature-icon{width:60px;height:60px;background:linear-gradient(135deg,#2563eb,#0ea5a4);border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:2rem;margin-bottom:20px;box-shadow:0 4px 12px rgba(37,99,235,0.3)}
    .feature-card h3{margin:0 0 12px;font-size:1.4rem;font-weight:800;color:var(--text)}
    .feature-card p{margin:0;color:var(--muted);line-height:1.6;font-size:1rem}
    .section-header{text-align:center;margin-bottom:40px}
    .section-header h2{font-size:2.5rem;font-weight:900;margin:0 0 12px;color:var(--text)}
    .section-header p{font-size:1.1rem;color:var(--muted);margin:0}
    @keyframes float{0%,100%{transform:translateY(0px)}50%{transform:translateY(-20px)}}
    /* Dark theme support */
    [data-theme="dark"] .home-hero{background:linear-gradient(135deg,#1e40af 0%,#047857 100%)}
    [data-theme="dark"] .stat-card{background:rgba(30,41,59,0.9);border:1px solid rgba(100,116,139,0.3);box-shadow:0 4px 16px rgba(0,0,0,0.3)}
    [data-theme="dark"] .stat-card:hover{box-shadow:0 8px 24px rgba(59,130,246,0.3);border-color:rgba(59,130,246,0.4)}
    [data-theme="dark"] .stat-number{background:linear-gradient(135deg,#60a5fa,#10b981);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text}
    [data-theme="dark"] .stat-label{color:#94a3b8}
    [data-theme="dark"] .feature-card{background:rgba(30,41,59,0.9);border:1px solid rgba(100,116,139,0.3);box-shadow:0 4px 16px rgba(0,0,0,0.3)}
    [data-theme="dark"] .feature-card:hover{box-shadow:0 8px 24px rgba(59,130,246,0.3);border-color:rgba(59,130,246,0.5);transform:translateY(-5px)}
    [data-theme="dark"] .feature-icon{background:linear-gradient(135deg,#3b82f6,#2563eb);box-shadow:0 4px 12px rgba(59,130,246,0.4)}
    [data-theme="dark"] .feature-card h3{color:#f1f5f9}
    [data-theme="dark"] .feature-card p{color:#94a3b8}
    [data-theme="dark"] .section-header h2{color:#f1f5f9}
    [data-theme="dark"] .section-header p{color:#94a3b8}
    @media(max-width:768px){.home-hero h1{font-size:2.2rem}.home-hero p{font-size:1.1rem}.stat-number{font-size:2rem}.feature-card{padding:24px}}
  </style>
</head>
<body>
  <?php include 'parts/nav.php'; ?>

  <!-- Hero Section -->
  <section class="home-hero">
    <h1>Invest Smart. Grow Steadily.</h1>
    <p>Modern, secure stock investment experience for investors and companies. Start your investment journey today.</p>
    <div class="cta-group">
      <a class="cta" href="stocks.php">Explore Stocks</a>
      <a class="cta cta-secondary" href="sip.php">SIP Calculator</a>
    </div>
  </section>

  <main class="container">
    <!-- Stats Section -->
    <div class="stats-section">
      <div class="stat-card">
        <div class="stat-number">1000+</div>
        <div class="stat-label">Active Investors</div>
      </div>
      <div class="stat-card">
        <div class="stat-number">50+</div>
        <div class="stat-label">Listed Companies</div>
      </div>
      <div class="stat-card">
        <div class="stat-number">₹10M+</div>
        <div class="stat-label">Total Investments</div>
      </div>
      <div class="stat-card">
        <div class="stat-number">24/7</div>
        <div class="stat-label">Trading Available</div>
      </div>
    </div>

    <!-- Features Section -->
    <div class="features-section">
      <div class="section-header">
        <h2>Why Choose BlueVest?</h2>
        <p>Everything you need to start investing with confidence</p>
      </div>
      <div class="features-grid">
        <div class="feature-card">
          <div class="feature-icon">📈</div>
          <h3>For Investors</h3>
          <p>Browse stocks, see live price trends with interactive charts, and invest with confidence. Track your portfolio in real-time and make informed decisions.</p>
        </div>
        <div class="feature-card">
          <div class="feature-icon">🏢</div>
          <h3>For Companies</h3>
          <p>List your company, update stock prices dynamically, and view investor interest. Manage your market presence with powerful analytics and price history tracking.</p>
        </div>
        <div class="feature-card">
          <div class="feature-icon">💰</div>
          <h3>SIP Calculator</h3>
          <p>Plan your monthly SIP investments and visualize projected returns with interactive charts. Set your financial goals and track your progress.</p>
        </div>
        <div class="feature-card">
          <div class="feature-icon">🔒</div>
          <h3>Secure Platform</h3>
          <p>Bank-grade security with encrypted transactions. Your investments and personal data are protected with the latest security protocols.</p>
        </div>
        <div class="feature-card">
          <div class="feature-icon">📊</div>
          <h3>Real-Time Data</h3>
          <p>Get instant price updates, live market trends, and detailed analytics. Make data-driven investment decisions with comprehensive stock information.</p>
        </div>
        <div class="feature-card">
          <div class="feature-icon">⚡</div>
          <h3>Fast Transactions</h3>
          <p>Lightning-fast buy and sell transactions. Execute trades instantly and manage your portfolio with ease using our streamlined interface.</p>
        </div>
      </div>
    </div>
  </main>
</body>
</html>
