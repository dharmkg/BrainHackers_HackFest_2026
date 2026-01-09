<?php
session_start();
$role = $_SESSION['user']['role'] ?? null;
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Stocks - MiniGroww</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
  <?php include 'parts/nav.php'; ?>
  <main class="container">
    <?php if($role === 'Company'): ?>
      <section class="admin-panel">
        <h2>Company Admin Panel</h2>
        <form action="php/add_stock.php" method="post" enctype="multipart/form-data" class="card">
          <h3>Add / Update Stock</h3>
          <label>Company Name</label>
          <input name="company" required>
          <label>Price</label>
          <input name="price" type="number" step="0.01" required>
          <label>Upload CSV (date,price)</label>
          <input name="csv" type="file" accept=".csv">
          <button type="submit" class="btn">Save</button>
        </form>
        <div class="card">
          <h3>Investor Interest</h3>
          <p>List of interested investors (demo)</p>
          <ul>
            <li>Investor A</li>
            <li>Investor B</li>
          </ul>
        </div>
      </section>
    <?php else: ?>
      <section class="stocks-list">
        <div class="search-row">
          <input id="search" placeholder="Search companies...">
          <select id="filter">
            <option value="all">All</option>
            <option value="gainers">Gainers</option>
            <option value="losers">Losers</option>
          </select>
        </div>
        <div id="stocks" class="grid">
          <!-- JS will populate -->
        </div>

        <h3>Your Holdings</h3>
        <div id="holdings" class="grid"></div>
      </section>

      <!-- Trade Modal -->
      <div id="tradeModal" class="modal" aria-hidden="true">
        <div class="modal-content">
          <button class="close" id="closeTrade">×</button>
          <h3 id="tradeTitle">Trade</h3>
          <form id="tradeForm">
            <input type="hidden" name="company" id="tradeCompany">
            <label>Action</label>
            <select name="action" id="tradeAction">
              <option value="buy">Buy</option>
              <option value="sell">Sell</option>
            </select>
            <label>Quantity</label>
            <input type="number" name="quantity" id="tradeQty" min="1" value="1">
            <label>Price (per share)</label>
            <input type="number" step="0.01" name="price" id="tradePrice">
            <div class="form-actions">
              <button type="button" class="btn" id="submitTrade">Submit</button>
            </div>
          </form>
        </div>
      </div>
    <?php endif; ?>
  </main>

  <script src="assets/js/stocks.js"></script>
</body>
</html>
