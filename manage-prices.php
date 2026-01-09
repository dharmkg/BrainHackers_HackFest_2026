<?php
session_start();
if(empty($_SESSION['user']) || (($_SESSION['user']['role'] ?? '') !== 'Company')){
  echo "<p style='padding:20px;font-family:Inter,system-ui,sans-serif'>Access denied: Company accounts only.</p>";
  exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manage Stock Prices</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <style>
    .manage-container{max-width:1100px;margin:20px auto;padding:20px;background:var(--card);border-radius:12px;box-shadow:var(--shadow);}
    .manage-grid{display:grid;grid-template-columns:320px 1fr;gap:20px;align-items:start}
    .panel{padding:16px;border-radius:10px;border:1px solid rgba(15,23,42,0.08);background:var(--bg)}
    label{font-weight:700;color:var(--muted);display:block;margin-bottom:6px;font-size:0.95rem}
    input, select{width:100%;padding:10px;border-radius:8px;border:1px solid rgba(15,23,42,0.1);font-size:1rem}
    button.primary{background:var(--green);color:#fff;border:none;padding:10px 14px;border-radius:10px;cursor:pointer;font-weight:700}
    .row{display:flex;gap:12px;align-items:center;margin-top:10px}
    .stat{font-weight:800;font-size:1.1rem;color:var(--text)}
    .muted{color:var(--muted);font-size:0.9rem}
    canvas{background:var(--card);border-radius:12px;padding:10px}
  </style>
</head>
<body>
<?php include 'parts/nav.php'; ?>
<div class="manage-container">
  <h2>Manage Stock Prices</h2>
  <p class="muted">Adjust prices and view the price history chart. (Company accounts only)</p>
  <div class="manage-grid">
    <div class="panel">
      <label for="stockSelect">Select Stock</label>
      <select id="stockSelect"></select>
      <div class="row">
        <div>
          <div class="muted">Current Price</div>
          <div class="stat" id="currentPrice">-</div>
        </div>
      </div>
      <div style="margin-top:14px">
        <label for="newPrice">New Price</label>
        <input type="number" step="0.01" min="0" id="newPrice" placeholder="Enter new price">
      </div>
      <div class="row" style="margin-top:16px">
        <button class="primary" id="updateBtn">Update Price</button>
        <span class="muted" id="statusMsg"></span>
      </div>
    </div>
    <div class="panel">
      <div class="row" style="justify-content:space-between;align-items:center">
        <div>
          <div class="muted">Price History</div>
          <div class="stat" id="chartTitle">--</div>
        </div>
      </div>
      <canvas id="priceChart" height="260"></canvas>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const selectEl = document.getElementById('stockSelect');
const priceEl = document.getElementById('currentPrice');
const newPriceEl = document.getElementById('newPrice');
const statusEl = document.getElementById('statusMsg');
const chartTitle = document.getElementById('chartTitle');
let chartRef = null;

async function fetchStocks(){
  const res = await fetch('php/get_stocks.php');
  const j = await res.json();
  if(!j.ok) throw new Error(j.msg||'Failed to load stocks');
  return j.stocks;
}

async function fetchHistory(id){
  const res = await fetch('php/get_price_history.php?stock_id='+id);
  const j = await res.json();
  if(!j.ok) throw new Error(j.msg||'Failed to load history');
  return j.history;
}

function renderChart(history){
  const labels = history.map(h=>h.recorded_at);
  const data = history.map(h=>h.price);
  const ctx = document.getElementById('priceChart').getContext('2d');
  if(chartRef) chartRef.destroy();
  chartRef = new Chart(ctx, {
    type:'line',
    data:{ labels, datasets:[{ label:'Price', data, borderColor:'#2563eb', backgroundColor:'rgba(37,99,235,0.15)', tension:0.25, fill:true, pointRadius:3 }]},
    options:{ responsive:true, plugins:{legend:{display:false}}, scales:{x:{display:false}, y:{beginAtZero:false}} }
  });
}

async function loadStock(id){
  const option = [...selectEl.options].find(o=>Number(o.value)===Number(id));
  if(!option) return;
  priceEl.textContent = option.dataset.price;
  chartTitle.textContent = option.textContent;
  const hist = await fetchHistory(id);
  renderChart(hist);
}

async function init(){
  try{
    const stocks = await fetchStocks();
    selectEl.innerHTML = stocks.map(s=>`<option value="${s.id}" data-price="${s.price}">${s.company}</option>`).join('');
    if(stocks.length){
      selectEl.value = stocks[0].id;
      await loadStock(stocks[0].id);
    }
  }catch(e){ statusEl.textContent = e.message; }
}

selectEl.addEventListener('change', async()=>{
  const id = selectEl.value;
  const opt = selectEl.selectedOptions[0];
  priceEl.textContent = opt.dataset.price;
  await loadStock(id);
});

document.getElementById('updateBtn').addEventListener('click', async()=>{
  const stockId = selectEl.value;
  const newPrice = parseFloat(newPriceEl.value);
  if(!newPrice || newPrice <= 0){ statusEl.textContent = 'Enter a valid price'; return; }
  statusEl.textContent = 'Updating...';
  try{
    const fd = new FormData();
    fd.append('stock_id', stockId);
    fd.append('price', newPrice);
    const res = await fetch('php/update_price.php', { method:'POST', body: fd });
    const j = await res.json();
    if(!j.ok) throw new Error(j.msg||'Failed');
    statusEl.textContent = 'Updated';
    // refresh option price and chart
    const opt = selectEl.selectedOptions[0];
    opt.dataset.price = newPrice.toFixed(2);
    priceEl.textContent = newPrice.toFixed(2);
    await loadStock(stockId);
  }catch(e){ statusEl.textContent = e.message; }
});

init();
</script>
</body>
</html>
