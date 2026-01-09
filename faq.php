<?php include 'parts/nav.php'; ?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>F&Q - MiniGroww</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <main class="container faq">
    <header style="display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:18px">
      <div>
        <h1>Frequently Asked Questions</h1>
        <p class="small-note">Answers to common questions about using BlueVest.</p>
      </div>
      <div style="min-width:240px">
        <input id="faqSearch" placeholder="Search questions..." style="width:100%;padding:10px;border-radius:10px;border:1px solid rgba(15,23,42,0.06)">
      </div>
    </header>

    <section class="accordion">
      <div class="item card">
        <button class="q">What is this website?</button>
        <div class="a">A demo platform for investors and companies to interact and manage stock listings. It showcases stocks, SIP calculator and simple account flows.</div>
      </div>

      <div class="item card">
        <button class="q">How can investors invest?</button>
        <div class="a">Browse stocks, view trends, and contact the company or use integrated brokerage (demo). Use Buy to add demo holdings.</div>
      </div>

      <div class="item card">
        <button class="q">How can companies list stocks?</button>
        <div class="a">Companies can sign up as Company, then use Admin Panel to add stocks and upload performance data (CSV).</div>
      </div>

      <div class="item card">
        <button class="q">Is my data safe?</button>
        <div class="a">We use OTP verification and secure PHP form handling. This demo is not for real funds — do not enter production information.</div>
      </div>

      <div class="item card">
        <button class="q">How does SIP calculator work?</button>
        <div class="a">Enter monthly amount, expected annual return and time period. The calculator compounds monthly and shows estimated growth using Chart.js.</div>
      </div>
    </section>
  </main>

  <script>
    const items = document.querySelectorAll('.accordion .item');
    items.forEach(it=>{
      const btn = it.querySelector('.q');
      const ans = it.querySelector('.a');
      // start closed
      it.classList.remove('open');
      btn.addEventListener('click',()=>{
        const willOpen = !it.classList.contains('open');
        // close others
        items.forEach(o=>o.classList.remove('open'));
        if(willOpen) it.classList.add('open');
      });
    });

    document.getElementById('faqSearch')?.addEventListener('input',e=>{
      const q = e.target.value.toLowerCase();
      items.forEach(it=>{
        const text = (it.querySelector('.q').textContent + ' ' + it.querySelector('.a').textContent).toLowerCase();
        it.style.display = text.includes(q) ? 'block' : 'none';
      });
    });
  </script>
</body>
</html>
