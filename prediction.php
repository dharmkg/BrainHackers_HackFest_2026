<?php
session_start();
require 'php/db.php';

// Fetch all available stocks
$stmt = $pdo->prepare('SELECT id, company, price FROM stocks ORDER BY company ASC');
$stmt->execute();
$stocks = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Stock Prediction - MiniGroww</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="assets/css/dark-theme-extended.css">
  <style>
    .prediction-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
      gap: 20px;
      margin-top: 20px;
    }
    .prediction-card {
      background: var(--card);
      border: 1px solid rgba(37, 99, 235, 0.1);
      border-radius: 14px;
      padding: 20px;
      box-shadow: 0 4px 16px rgba(2, 6, 23, 0.04);
      transition: all 0.3s ease;
      display: flex;
      flex-direction: column;
    }
    .prediction-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 24px rgba(37, 99, 235, 0.12);
      border-color: rgba(37, 99, 235, 0.3);
    }
    .prediction-card h3 {
      margin: 0 0 12px 0;
      font-size: 1.3rem;
      color: var(--text);
    }
    .stock-price {
      font-size: 1.1rem;
      font-weight: 700;
      color: #2563eb;
      margin-bottom: 16px;
    }
    .prediction-badge {
      display: inline-block;
      padding: 8px 16px;
      border-radius: 10px;
      font-weight: 700;
      font-size: 0.9rem;
      margin-bottom: 12px;
      text-align: center;
    }
    .prediction-gain {
      background: linear-gradient(135deg, #10b981, #059669);
      color: white;
    }
    .prediction-loss {
      background: linear-gradient(135deg, #ef4444, #dc2626);
      color: white;
    }
    .prediction-neutral {
      background: linear-gradient(135deg, #8b5cf6, #7c3aed);
      color: white;
    }
    .prediction-details {
      display: flex;
      flex-direction: column;
      gap: 10px;
      font-size: 0.95rem;
    }
    .detail-row {
      display: flex;
      justify-content: space-between;
      padding: 8px 0;
      border-bottom: 1px solid rgba(37, 99, 235, 0.1);
    }
    .detail-row:last-child {
      border-bottom: none;
    }
    .detail-label {
      color: var(--muted);
      font-weight: 600;
    }
    .detail-value {
      font-weight: 700;
      color: var(--text);
    }
    .confidence-bar {
      width: 100%;
      height: 8px;
      background: rgba(37, 99, 235, 0.1);
      border-radius: 4px;
      overflow: hidden;
      margin: 6px 0;
    }
    .confidence-fill {
      height: 100%;
      background: linear-gradient(90deg, #2563eb, #0ea5a4);
      transition: width 0.3s ease;
    }
    .loading-card {
      opacity: 0.6;
      pointer-events: none;
    }
    .prediction-icon {
      font-size: 2rem;
      text-align: center;
      margin: 12px 0;
    }
    .filter-section {
      display: flex;
      gap: 10px;
      margin-bottom: 20px;
      flex-wrap: wrap;
    }
    .filter-btn {
      padding: 8px 16px;
      border: 2px solid rgba(37, 99, 235, 0.3);
      background: transparent;
      border-radius: 8px;
      color: var(--text);
      cursor: pointer;
      font-weight: 600;
      transition: all 0.2s ease;
    }
    .filter-btn:hover,
    .filter-btn.active {
      background: rgba(37, 99, 235, 0.15);
      border-color: #2563eb;
      color: #2563eb;
    }
    [data-theme="dark"] .prediction-card {
      background: rgba(30, 41, 59, 0.9);
      border-color: rgba(100, 116, 139, 0.3);
    }
    [data-theme="dark"] .detail-row {
      border-bottom-color: rgba(100, 116, 139, 0.2);
    }
    [data-theme="dark"] .confidence-bar {
      background: rgba(59, 130, 246, 0.1);
    }
  </style>
</head>
<body>
  <?php include 'parts/nav.php'; ?>

  <main class="container">
    <header style="margin-bottom: 28px;">
      <h1>Stock Prediction & Analysis</h1>
      <p class="small-note">ML-powered predictions based on price trends, volatility, and momentum analysis.</p>
    </header>

    <!-- Filter Section -->
    <div class="filter-section">
      <button class="filter-btn active" data-filter="all">All Stocks</button>
      <button class="filter-btn" data-filter="gain">Likely Gains 📈</button>
      <button class="filter-btn" data-filter="loss">Likely Losses 📉</button>
      <button class="filter-btn" data-filter="neutral">Neutral ⚖️</button>
    </div>

    <!-- Predictions Grid -->
    <div class="prediction-grid" id="predictionGrid">
      <?php foreach ($stocks as $stock): ?>
        <div class="prediction-card loading-card" data-stock-id="<?=$stock['id']?>" data-prediction="neutral">
          <h3><?=htmlspecialchars($stock['company'])?></h3>
          <div class="stock-price">₹<?=number_format($stock['price'], 2)?></div>
          
          <div class="prediction-badge prediction-neutral">
            <span class="pred-text">📊 Analyzing...</span>
          </div>
          
          <div class="prediction-icon">
            <span class="pred-icon">⏳</span>
          </div>

          <div class="prediction-details">
            <div class="detail-row">
              <span class="detail-label">Confidence:</span>
              <span class="detail-value"><span class="pred-conf">--</span>%</span>
            </div>
            <div class="confidence-bar">
              <div class="confidence-fill" style="width: 50%;"></div>
            </div>
            <div class="detail-row">
              <span class="detail-label">Expected Change:</span>
              <span class="detail-value pred-change">--</span>
            </div>
            <div class="detail-row">
              <span class="detail-label">RSI:</span>
              <span class="detail-value"><span class="pred-rsi">--</span></span>
            </div>
            <div class="detail-row">
              <span class="detail-label">Volatility:</span>
              <span class="detail-value"><span class="pred-vol">--</span>%</span>
            </div>
            <div class="detail-row">
              <span class="detail-label">Price Trend:</span>
              <span class="detail-value"><span class="pred-trend">--</span>%</span>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

  </main>

  <script>
    // Fetch predictions for all stocks
    document.querySelectorAll('.prediction-card').forEach(card => {
      const stockId = card.dataset.stockId;
      const formData = new FormData();
      formData.set('stock_id', stockId);

      fetch('php/predict_stock.php', { method: 'POST', body: formData })
        .then(res => res.json())
        .then(data => {
          if (!data.ok) {
            card.querySelector('.pred-text').textContent = '❌ Unable to predict';
            return;
          }

          const badge = card.querySelector('.prediction-badge');
          const confSpan = card.querySelector('.pred-conf');
          const changeSpan = card.querySelector('.pred-change');
          const rsiSpan = card.querySelector('.pred-rsi');
          const volSpan = card.querySelector('.pred-vol');
          const trendSpan = card.querySelector('.pred-trend');
          const fillBar = card.querySelector('.confidence-fill');
          const predText = card.querySelector('.pred-text');
          const predIcon = card.querySelector('.pred-icon');

          // Update card prediction type
          card.dataset.prediction = data.prediction;
          card.classList.remove('loading-card');

          // Update badge
          badge.className = `prediction-badge prediction-${data.prediction}`;

          const icons = { gain: '📈', loss: '📉', neutral: '⚖️' };
          const predLabels = { gain: 'Likely GAIN', loss: 'Likely LOSS', neutral: 'Neutral' };
          const cardIcons = { gain: '📈', loss: '📉', neutral: '⚖️' };

          predText.textContent = `${icons[data.prediction] || '📊'} ${predLabels[data.prediction] || 'Unknown'}`;
          predIcon.textContent = cardIcons[data.prediction] || '📊';

          confSpan.textContent = data.confidence.toFixed(0);
          changeSpan.textContent = (data.expected_change >= 0 ? '+' : '') + data.expected_change.toFixed(2) + '%';
          rsiSpan.textContent = data.rsi.toFixed(1);
          volSpan.textContent = data.volatility.toFixed(2);
          trendSpan.textContent = (data.price_trend >= 0 ? '+' : '') + data.price_trend.toFixed(2) + '%';

          // Color code values
          if (data.expected_change > 0) {
            changeSpan.style.color = '#10b981';
          } else if (data.expected_change < 0) {
            changeSpan.style.color = '#ef4444';
          }

          fillBar.style.width = data.confidence + '%';
        })
        .catch(err => {
          console.error('Prediction error:', err);
          card.querySelector('.pred-text').textContent = '❌ Error';
          card.classList.remove('loading-card');
        });
    });

    // Filter functionality
    document.querySelectorAll('.filter-btn').forEach(btn => {
      btn.addEventListener('click', (e) => {
        document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
        e.target.classList.add('active');

        const filter = e.target.dataset.filter;
        document.querySelectorAll('.prediction-card').forEach(card => {
          if (filter === 'all' || card.dataset.prediction === filter) {
            card.style.display = '';
          } else {
            card.style.display = 'none';
          }
        });
      });
    });
  </script>
</body>
</html>
