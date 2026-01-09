<?php
session_start();
require 'php/db.php';
if(empty($_SESSION['user']) || empty($_SESSION['user']['id'])){
  header('Location: index.php');
  exit;
}
$userId = intval($_SESSION['user']['id']);
// fetch holdings with stock info
$stmt = $pdo->prepare('SELECT h.id as hid, h.quantity, s.company, s.price, s.id as stock_id FROM holdings h LEFT JOIN stocks s ON s.id = h.stock_id WHERE h.user_id = ?');
$stmt->execute([$userId]);
$holdings = $stmt->fetchAll(PDO::FETCH_ASSOC);
// fetch current balance from DB to ensure fresh
$balStmt = $pdo->prepare('SELECT account_balance FROM users WHERE id = ? LIMIT 1');
$balStmt->execute([$userId]);
$balRow = $balStmt->fetch(PDO::FETCH_ASSOC);
$balance = $balRow ? floatval($balRow['account_balance']) : 0.0;
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Your Holdings - MiniGroww</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="assets/css/dark-theme-extended.css">
  <style>
    .prediction-badge {
      display: inline-block;
      padding: 6px 12px;
      border-radius: 8px;
      font-weight: 700;
      font-size: 0.85rem;
      margin: 8px 0;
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
      font-size: 0.8rem;
      color: var(--muted);
      margin: 6px 0;
    }
    .confidence-bar {
      width: 100%;
      height: 6px;
      background: rgba(37, 99, 235, 0.1);
      border-radius: 3px;
      overflow: hidden;
      margin: 4px 0;
    }
    .confidence-fill {
      height: 100%;
      background: linear-gradient(90deg, #2563eb, #0ea5a4);
      transition: width 0.3s ease;
    }
    .card {
      position: relative;
    }
    .loading {
      opacity: 0.6;
      pointer-events: none;
    }
    [data-theme="dark"] .prediction-details {
      color: #94a3b8;
    }
  </style>
</head>
<body>
  <?php include 'parts/nav.php'; ?>
  <main class="container">
    <header style="display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:18px">
      <div>
        <h1>Your Holdings</h1>
        <p class="small-note">Manage your investments — sell or buy more shares.</p>
      </div>
      <div style="text-align:right">
        <div>Balance</div>
        <div style="font-weight:700;font-size:1.1rem">₹<span id="userBalance"><?=number_format($balance,2)?></span></div>
      </div>
    </header>

    <section class="grid">
      <?php if(!$holdings): ?>
        <div class="card">You have no holdings yet. <a href="stocks.php">Browse stocks</a> to buy.</div>
      <?php else: ?>
        <?php foreach($holdings as $h): ?>
          <div class="card">
            <h3><?=htmlspecialchars($h['company'] ?? 'Unknown')?></h3>
            <p>Quantity: <strong><?=number_format($h['quantity'],4)?></strong></p>
            <p>Current Price: ₹<?=number_format($h['price'] ?? 0,2)?></p>
            
            <!-- ML Prediction Section -->
            <div class="prediction-section" data-stock-id="<?=$h['stock_id']?>">
              <div class="prediction-badge prediction-neutral" style="opacity: 0.6;">
                <span class="pred-text">📊 Analyzing...</span>
              </div>
              <div class="prediction-details" style="display:none;">
                <div><strong>Confidence:</strong> <span class="pred-conf">--</span>%</div>
                <div class="confidence-bar">
                  <div class="confidence-fill" style="width: 50%"></div>
                </div>
                <div><strong>Expected Change:</strong> <span class="pred-change">--</span>%</div>
              </div>
            </div>

            <form class="trade-form" data-company="<?=htmlspecialchars($h['company'])?>">
              <input type="hidden" name="company" value="<?=htmlspecialchars($h['company'])?>">
              <label>Sell Quantity</label>
              <input type="number" name="quantity" min="1" step="0.0001" value="1">
              <input type="hidden" name="price" value="<?=number_format($h['price'] ?? 0,2)?>">
              <input type="hidden" name="action" value="sell">
              <div style="display:flex;gap:8px;margin-top:8px">
                <button type="submit" class="btn" data-action="sell">Sell</button>
                <button type="button" class="btn" data-action="buy">Buy More</button>
              </div>
            </form>

          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </section>

    <section style="margin-top:18px">
      <a href="stocks.php" class="btn">Back to Stocks</a>
    </section>

  </main>

  <script>
    // Fetch ML predictions for each stock
    document.querySelectorAll('.prediction-section').forEach(section => {
      const stockId = section.dataset.stockId;
      
      const formData = new FormData();
      formData.set('stock_id', stockId);
      
      fetch('php/predict_stock.php', {method: 'POST', body: formData})
        .then(res => res.json())
        .then(data => {
          if (!data.ok) return;
          
          const badge = section.querySelector('.prediction-badge');
          const details = section.querySelector('.prediction-details');
          const predText = section.querySelector('.pred-text');
          const confSpan = section.querySelector('.pred-conf');
          const changeSpan = section.querySelector('.pred-change');
          const fillBar = section.querySelector('.confidence-fill');
          
          // Update badge
          badge.className = `prediction-badge prediction-${data.prediction}`;
          
          const icons = {gain: '📈', loss: '📉', neutral: '⚖️'};
          const predLabels = {gain: 'Likely GAIN', loss: 'Likely LOSS', neutral: 'Neutral'};
          
          predText.textContent = `${icons[data.prediction] || '📊'} ${predLabels[data.prediction] || 'Unknown'}`;
          confSpan.textContent = data.confidence.toFixed(0);
          changeSpan.textContent = (data.expected_change >= 0 ? '+' : '') + data.expected_change.toFixed(2);
          
          // Color code expected change
          if (data.expected_change > 0) {
            changeSpan.style.color = '#10b981';
            changeSpan.style.fontWeight = '700';
          } else if (data.expected_change < 0) {
            changeSpan.style.color = '#ef4444';
            changeSpan.style.fontWeight = '700';
          }
          
          fillBar.style.width = data.confidence + '%';
          details.style.display = 'block';
        })
        .catch(err => {
          console.error('Prediction error:', err);
          const predText = section.querySelector('.pred-text');
          predText.textContent = '❌ Unable to predict';
        });
    });

    // Handle trade forms via fetch
    document.querySelectorAll('.trade-form').forEach(form => {
      const sellBtn = form.querySelector('button[data-action="sell"]');
      const buyBtn = form.querySelector('button[data-action="buy"]');

      // Sell: submit form as POST to php/trade.php
      sellBtn?.addEventListener('click', async (e) => {
        e.preventDefault();
        const fd = new FormData(form);
        // ensure action is sell
        fd.set('action','sell');
        try{
          const res = await fetch('php/trade.php',{method:'POST',body:fd});
          const j = await res.json();
          if(j.ok){
            alert(j.msg);
            // update balance display
            if(j.balance !== undefined) document.getElementById('userBalance').textContent = Number(j.balance).toFixed(2);
            // reload page to refresh holdings
            location.reload();
          } else alert(j.msg || 'Sell failed');
        }catch(err){ console.error(err); alert('Sell error'); }
      });

      // Buy: open a prompt for quantity and then post buy
      buyBtn?.addEventListener('click', async (e) => {
        e.preventDefault();
        const qty = prompt('Enter quantity to buy','1');
        if(!qty) return;
        const fd = new FormData();
        fd.set('company', form.dataset.company);
        fd.set('quantity', qty);
        // use price from hidden input
        fd.set('price', form.querySelector('input[name="price"]').value || 0);
        fd.set('action','buy');
        try{
          const res = await fetch('php/trade.php',{method:'POST',body:fd});
          const j = await res.json();
          if(j.ok){ alert(j.msg); if(j.balance !== undefined) document.getElementById('userBalance').textContent = Number(j.balance).toFixed(2); location.reload(); }
          else alert(j.msg || 'Buy failed');
        }catch(err){ console.error(err); alert('Buy error'); }
      });
    });
  </script>
</body>
</html>