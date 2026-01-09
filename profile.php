<?php
session_start();
require __DIR__ . '/php/db.php';

// If not logged in, redirect to home (nav has login modal)
if(empty($_SESSION['user']['id'])){
  header('Location: index.php');
  exit;
}

$uid = intval($_SESSION['user']['id']);
// Fetch fresh user details
$stmt = $pdo->prepare('SELECT id,name,dob,email,phone,role,account_balance FROM users WHERE id = ? LIMIT 1');
$stmt->execute([$uid]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
if(!$user){
  // fallback to session
  $user = [
    'id'=>$uid,
    'name'=>$_SESSION['user']['name'] ?? 'User',
    'email'=>$_SESSION['user']['email'] ?? '',
    'role'=>$_SESSION['user']['role'] ?? '',
    'account_balance'=>$_SESSION['user']['balance'] ?? 0,
  ];
}

// Fetch holdings and calculate totals
$hstmt = $pdo->prepare('SELECT h.id, h.quantity, s.id as stock_id, s.company, s.price FROM holdings h LEFT JOIN stocks s ON s.id = h.stock_id WHERE h.user_id = ?');
$hstmt->execute([$uid]);
$holdings = $hstmt->fetchAll(PDO::FETCH_ASSOC);

// Calculate portfolio value
$portfolioValue = 0;
$holdingsCount = count($holdings);
foreach($holdings as $h) {
  $portfolioValue += ($h['quantity'] * ($h['price'] ?? 0));
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Profile — <?=htmlspecialchars($user['name'] ?? 'User')?></title>
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="assets/css/profile-compact.css">
  <link rel="stylesheet" href="assets/css/dark-theme-extended.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
  <?php include 'parts/nav.php'; ?>

  <main class="container profile-main" style="padding-top:28px">
    <!-- Welcome Hero Section -->
    <div class="profile-hero">
      <div class="hero-content">
        <div class="hero-greeting">
          <h1>Welcome back, <span class="name-highlight"><?=htmlspecialchars($user['name'] ?? 'User')?></span></h1>
          <p class="hero-subtitle">Track your investments and portfolio performance</p>
        </div>
      </div>
    </div>

    <!-- Key Statistics Cards -->
    <div class="stats-grid">
      <div class="stat-card account-balance">
        <div class="stat-icon">💰</div>
        <div class="stat-content">
          <p class="stat-label">Account Balance</p>
          <h3 class="stat-value">₹<?=number_format($user['account_balance'] ?? 0, 2)?></h3>
          <p class="stat-meta">Available for investment</p>
        </div>
      </div>

      <div class="stat-card portfolio-value">
        <div class="stat-icon">📈</div>
        <div class="stat-content">
          <p class="stat-label">Portfolio Value</p>
          <h3 class="stat-value">₹<?=number_format($portfolioValue, 2)?></h3>
          <p class="stat-meta"><?=$holdingsCount?> holdings</p>
        </div>
      </div>

      <div class="stat-card total-invested">
        <div class="stat-icon">📊</div>
        <div class="stat-content">
          <p class="stat-label">Total Invested</p>
          <h3 class="stat-value">₹<?=number_format(($user['account_balance'] ?? 0) + $portfolioValue, 2)?></h3>
          <p class="stat-meta">Balance + Portfolio</p>
        </div>
      </div>

      <div class="stat-card holdings-count">
        <div class="stat-icon">🏆</div>
        <div class="stat-content">
          <p class="stat-label">Total Holdings</p>
          <h3 class="stat-value"><?=$holdingsCount?></h3>
          <p class="stat-meta">Active stocks owned</p>
        </div>
      </div>
    </div>

    <!-- Personal Information & Holdings Section -->
    <div class="profile-content">
      <!-- Personal Information Card -->
      <div class="info-section">
        <div class="section-header">
          <h2>Personal Information</h2>
          <span class="section-icon">👤</span>
        </div>
        <div class="info-grid">
          <div class="info-item">
            <label>Full Name</label>
            <p><?=htmlspecialchars($user['name'] ?? '')?></p>
          </div>
          <div class="info-item">
            <label>Email Address</label>
            <p><?=htmlspecialchars($user['email'] ?? '')?></p>
          </div>
          <div class="info-item">
            <label>Phone Number</label>
            <p><?=htmlspecialchars($user['phone'] ?? 'N/A')?></p>
          </div>
          <div class="info-item">
            <label>Date of Birth / Founded</label>
            <p><?=htmlspecialchars($user['dob'] ?? 'N/A')?></p>
          </div>
          <div class="info-item">
            <label>Account Type</label>
            <p><span class="badge badge-<?=strtolower($user['role'] ?? 'user')?>"><?=htmlspecialchars($user['role'] ?? 'User')?></span></p>
          </div>
          <div class="info-item">
            <label>Member Since</label>
            <p>Account ID: #<?=htmlspecialchars($user['id'])?></p>
          </div>
        </div>
      </div>

      <!-- Holdings Section with Chart -->
      <div class="holdings-section">
        <div class="section-header">
          <h2>Your Holdings</h2>
          <span class="section-icon">📊</span>
        </div>
        
        <?php if(!empty($holdings)): ?>
          <div class="holdings-grid">
            <!-- Holdings Table Card -->
            <div class="holdings-card">
              <h3>Holdings Breakdown</h3>
              <div class="holdings-table-wrapper">
                <table class="holdings-table">
                  <thead>
                    <tr>
                      <th>Company</th>
                      <th>Quantity</th>
                      <th>Price/Unit</th>
                      <th>Total Value</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>
                  <?php foreach($holdings as $h): 
                    $totalValue = ($h['quantity'] ?? 0) * ($h['price'] ?? 0);
                  ?>
                    <tr>
                      <td><span class="company-badge"><?=htmlspecialchars($h['company'] ?? '—')?></span></td>
                      <td><span class="qty-badge"><?=htmlspecialchars($h['quantity'])?></span></td>
                      <td>₹<?=number_format($h['price'] ?? 0, 2)?></td>
                      <td><strong>₹<?=number_format($totalValue, 2)?></strong></td>
                      <td>
                        <button class="btn-sell" onclick="openSellModal('<?=htmlspecialchars($h['company'] ?? '')?>',<?=$h['stock_id']?>,<?=$h['quantity']?>,<?=$h['price']?>,<?=$h['id']?>)">
                          💰 Sell
                        </button>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                  </tbody>
                </table>
              </div>
            </div>

            <!-- Pie Chart Card -->
            <div class="chart-card">
              <h3>Portfolio Distribution</h3>
              <div class="chart-container">
                <canvas id="portfolioChart"></canvas>
              </div>
              <p class="chart-note">Distribution of your holdings across different stocks</p>
            </div>
          </div>

          <div class="holdings-actions">
            <a class="btn btn-primary" href="holdings.php">View Full Holdings</a>
            <button id="exportProfile" class="btn btn-secondary" type="button">Export Profile</button>
          </div>
        <?php else: ?>
          <div class="empty-state">
            <div class="empty-icon">📭</div>
            <h3>No Holdings Yet</h3>
            <p>You haven't purchased any stocks yet. Start building your portfolio today!</p>
            <a class="btn btn-primary" href="stocks.php">Explore Stocks</a>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </main>

  <!-- Sell Stock Modal -->
  <div id="sellModal" class="modal" aria-hidden="true">
    <div class="sell-modal-overlay"></div>
    <div class="sell-modal-content">
      <button class="modal-close" onclick="closeSellModal()">&times;</button>
      <div class="sell-modal-header">
        <h2>Sell Stock</h2>
        <p>Sell your holdings and get instant credit</p>
      </div>

      <form id="sellForm" class="sell-form">
        <div class="form-group">
          <label>Stock Name</label>
          <input type="text" id="sellCompany" readonly class="input-readonly">
        </div>

        <div class="form-group">
          <label>Current Price per Unit</label>
          <div class="price-display">₹<span id="sellPrice">0.00</span></div>
        </div>

        <div class="form-group">
          <label>Available Quantity</label>
          <input type="number" id="maxQuantity" readonly class="input-readonly">
        </div>

        <div class="form-group">
          <label>Quantity to Sell</label>
          <input type="number" id="sellQuantity" min="1" placeholder="Enter quantity to sell" required>
          <span class="qty-error" id="qtyError"></span>
        </div>

        <div class="sell-summary">
          <div class="summary-row">
            <span>Total Sale Amount:</span>
            <span class="summary-value">₹<span id="saleAmount">0.00</span></span>
          </div>
          <div class="summary-row">
            <span>Processing Fee (1%):</span>
            <span class="summary-value">₹<span id="processingFee">0.00</span></span>
          </div>
          <div class="summary-row highlight">
            <span>Amount to Receive:</span>
            <span class="summary-value">₹<span id="netAmount">0.00</span></span>
          </div>
        </div>

        <div class="form-actions">
          <button type="button" class="btn btn-secondary" onclick="closeSellModal()">Cancel</button>
          <button type="submit" class="btn btn-primary">Confirm Sale</button>
        </div>
      </form>
    </div>
  </div>

  <script>
    // Animate numbers on load
    function animateCounter(element, target, duration = 2000) {
      let start = 0;
      const isDecimal = target.toString().includes('.');
      const decimalPlaces = isDecimal ? target.toString().split('.')[1].length : 0;
      const increment = target / (duration / 16);
      
      const updateCounter = () => {
        start += increment;
        if (start < target) {
          element.textContent = isDecimal ? start.toFixed(decimalPlaces) : Math.floor(start);
          requestAnimationFrame(updateCounter);
        } else {
          element.textContent = isDecimal ? target.toFixed(decimalPlaces) : target;
        }
      };
      updateCounter();
    }

    // Animate stat cards on page load
    window.addEventListener('load', () => {
      const statValues = document.querySelectorAll('.stat-value');
      statValues.forEach((el, idx) => {
        setTimeout(() => {
          const text = el.textContent;
          const numbers = text.match(/[\d.,]+/);
          if (numbers) {
            const target = parseFloat(numbers[0].replace(/,/g, ''));
            animateCounter(el, target, 1500);
          }
        }, idx * 150);
      });

      // Add fade-in animation to cards
      const cards = document.querySelectorAll('.stat-card, .info-section, .holdings-section');
      cards.forEach((card, idx) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        setTimeout(() => {
          card.style.transition = 'all 0.6s cubic-bezier(0.34, 1.56, 0.64, 1)';
          card.style.opacity = '1';
          card.style.transform = 'translateY(0)';
        }, idx * 100);
      });
    });

    // Portfolio Pie Chart with animation
    <?php if(!empty($holdings)): ?>
    const chartData = {
      labels: [<?php foreach($holdings as $h) echo "'" . htmlspecialchars($h['company'] ?? '—') . "',"; ?>],
      datasets: [{
        data: [<?php foreach($holdings as $h) echo ($h['quantity'] * ($h['price'] ?? 0)) . ","; ?>],
        backgroundColor: [
          '#3b82f6', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6',
          '#06b6d4', '#ec4899', '#14b8a6', '#f97316', '#6366f1'
        ],
        borderColor: '#fff',
        borderWidth: 3,
        hoverOffset: 8,
        hoverBorderWidth: 4
      }]
    };

    const ctx = document.getElementById('portfolioChart');
    if(ctx) {
      new Chart(ctx, {
        type: 'doughnut',
        data: chartData,
        options: {
          responsive: true,
          maintainAspectRatio: true,
          animation: {
            animateRotate: true,
            animateScale: true,
            duration: 1000,
            easing: 'easeOutQuart'
          },
          plugins: {
            legend: {
              position: 'bottom',
              labels: { 
                padding: 20, 
                font: { size: 12, weight: 600 },
                usePointStyle: true,
                pointStyle: 'circle'
              },
              onClick: null
            },
            tooltip: {
              titleFont: { size: 13, weight: 700 },
              bodyFont: { size: 12 },
              padding: 12,
              backgroundColor: 'rgba(2, 6, 23, 0.8)',
              titleColor: '#fff',
              bodyColor: '#fff',
              borderColor: 'rgba(255,255,255,0.2)',
              borderWidth: 1,
              cornerRadius: 8,
              displayColors: true,
              callbacks: {
                label: function(context) {
                  let label = context.label || '';
                  if (label) label += ': ';
                  if (context.parsed !== null) {
                    label += '₹' + context.parsed.toFixed(2);
                  }
                  return label;
                }
              }
            }
          }
        }
      });
    }
    <?php endif; ?>

    // Table row hover effects
    const tableRows = document.querySelectorAll('.holdings-table tbody tr');
    tableRows.forEach((row, idx) => {
      row.style.animation = `slideIn 0.5s ease forwards ${idx * 50}ms`;
    });

    // Export Profile with feedback
    document.getElementById('exportProfile')?.addEventListener('click', function(){
      const btn = this;
      const originalText = btn.textContent;
      
      const data = {
        id: <?=json_encode($user['id'] ?? 0)?>,
        name: <?=json_encode($user['name'] ?? '')?>,
        email: <?=json_encode($user['email'] ?? '')?>,
        phone: <?=json_encode($user['phone'] ?? '')?>,
        dob: <?=json_encode($user['dob'] ?? '')?>,
        role: <?=json_encode($user['role'] ?? '')?>,
        balance: <?=json_encode(floatval($user['account_balance'] ?? 0))?>,
        holdings: <?=json_encode($holdings)?>
      };
      const blob = new Blob([JSON.stringify(data, null, 2)], {type:'application/json'});
      const url = URL.createObjectURL(blob);
      const a = document.createElement('a');
      a.href = url; 
      a.download = 'profile-<?=htmlspecialchars(preg_replace('/[^a-z0-9_\-]/i','',strtolower($user['name'] ?? 'user')))?>.json';
      document.body.appendChild(a); 
      a.click(); 
      a.remove(); 
      URL.revokeObjectURL(url);

      // Visual feedback
      btn.textContent = '✓ Exported!';
      btn.style.background = 'linear-gradient(135deg, #10b981, #059669)';
      setTimeout(() => {
        btn.textContent = originalText;
        btn.style.background = '';
      }, 2000);
    });

    // Smooth scroll behavior
    document.documentElement.style.scrollBehavior = 'smooth';

    // Add interactive ripple effect on button clicks
    const buttons = document.querySelectorAll('.btn');
    buttons.forEach(btn => {
      btn.addEventListener('click', function(e) {
        const ripple = document.createElement('span');
        const rect = this.getBoundingClientRect();
        const size = Math.max(rect.width, rect.height);
        const x = e.clientX - rect.left - size / 2;
        const y = e.clientY - rect.top - size / 2;
        
        ripple.style.width = ripple.style.height = size + 'px';
        ripple.style.left = x + 'px';
        ripple.style.top = y + 'px';
        ripple.classList.add('ripple');
        
        this.appendChild(ripple);
        
        setTimeout(() => ripple.remove(), 600);
      });
    });

    // ===== SELL STOCK FUNCTIONALITY =====
    let currentHolding = {
      id: null,
      company: '',
      stockId: null,
      price: 0,
      quantity: 0
    };

    function openSellModal(company, stockId, quantity, price, holdingId) {
      currentHolding = {
        id: holdingId,
        company: company,
        stockId: stockId,
        price: parseFloat(price),
        quantity: parseInt(quantity)
      };

      document.getElementById('sellCompany').value = company;
      document.getElementById('sellPrice').textContent = price.toFixed(2);
      document.getElementById('maxQuantity').value = quantity;
      document.getElementById('sellQuantity').value = '';
      document.getElementById('sellQuantity').max = quantity;
      
      updateSellCalculation();
      
      const modal = document.getElementById('sellModal');
      modal.setAttribute('aria-hidden', 'false');
      modal.style.display = 'flex';
    }

    function closeSellModal() {
      const modal = document.getElementById('sellModal');
      modal.setAttribute('aria-hidden', 'true');
      modal.style.display = 'none';
      document.getElementById('sellForm').reset();
    }

    function updateSellCalculation() {
      const qty = parseInt(document.getElementById('sellQuantity').value) || 0;
      const maxQty = parseInt(document.getElementById('maxQuantity').value);
      const price = parseFloat(document.getElementById('sellPrice').textContent);
      const qtyError = document.getElementById('qtyError');

      if (qty < 0) {
        qtyError.textContent = 'Quantity cannot be negative';
        qtyError.style.display = 'block';
        document.getElementById('saleAmount').textContent = '0.00';
        document.getElementById('processingFee').textContent = '0.00';
        document.getElementById('netAmount').textContent = '0.00';
        return;
      }

      if (qty > maxQty) {
        qtyError.textContent = `Cannot sell more than ${maxQty} units`;
        qtyError.style.display = 'block';
      } else {
        qtyError.style.display = 'none';
      }

      const saleAmount = qty * price;
      const fee = saleAmount * 0.01;
      const netAmount = saleAmount - fee;

      document.getElementById('saleAmount').textContent = saleAmount.toFixed(2);
      document.getElementById('processingFee').textContent = fee.toFixed(2);
      document.getElementById('netAmount').textContent = netAmount.toFixed(2);
    }

    document.getElementById('sellQuantity')?.addEventListener('input', updateSellCalculation);
    document.getElementById('sellQuantity')?.addEventListener('change', updateSellCalculation);

    // Handle sell form submission
    document.getElementById('sellForm')?.addEventListener('submit', async function(e) {
      e.preventDefault();

      const qty = parseInt(document.getElementById('sellQuantity').value);
      const maxQty = parseInt(document.getElementById('maxQuantity').value);

      if (qty <= 0 || qty > maxQty) {
        alert('Invalid quantity. Please enter a value between 1 and ' + maxQty);
        return;
      }

      try {
        const response = await fetch('php/trade.php', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
          },
          body: new URLSearchParams({
            action: 'sell',
            holding_id: currentHolding.id,
            stock_id: currentHolding.stockId,
            quantity: qty,
            price: currentHolding.price
          })
        });

        const result = await response.json();

        if (result.success) {
          alert('✓ Stock sold successfully! Amount credited to your account.');
          closeSellModal();
          setTimeout(() => {
            location.reload();
          }, 1500);
        } else {
          alert('Error: ' + (result.message || 'Failed to sell stock'));
        }
      } catch (error) {
        alert('Error: ' + error.message);
      }
    });

    // Close modal when clicking overlay
    document.getElementById('sellModal')?.addEventListener('click', function(e) {
      if (e.target === this) {
        closeSellModal();
      }
    });
  </script>
</body>
</html>
