<?php include 'parts/nav.php'; ?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>SIP Calculator - MiniGroww</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
  <main class="container">
    <header style="display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:18px">
      <div>
        <h1>SIP Calculator</h1>
        <p class="small-note">Estimate returns on monthly investments with a visual chart.</p>
      </div>
    </header>

    <div class="card calc calc-grid">
      <div class="form-col">
        <label>Monthly Investment</label>
        <input id="monthly" type="number" value="1000" min="0">

        <label>Expected Annual Return (%)</label>
        <input id="rate" type="number" value="12" min="0" step="0.1">

        <label>Time Period (Years)</label>
        <input id="years" type="number" value="10" min="1">

        <div style="display:flex;gap:10px;margin-top:12px">
          <button id="calc" type="button" class="btn primary">Calculate</button>
          <button id="reset" type="button" class="btn secondary">Reset</button>
        </div>

        <div id="result" class="result-box" style="margin-top:14px"></div>
      </div>

      <!-- Explicit heights ensure the chart canvas measures correctly and isn't collapsed -->
      <div class="chart-col" style="min-height:480px;">
        <div class="chart-wrap" style="min-height:480px;height:480px;">
          <canvas id="sipChart"></canvas>
        </div>
      </div>
    </div>

    <section style="margin-top:20px">
      <h2>How it works</h2>
      <p class="small-note">This SIP calculator compounds monthly. Enter your monthly contribution, expected annual return and duration to estimate the future value.</p>
    </section>
  </main>

  <script src="assets/js/sip.js"></script>
</body>
</html>
