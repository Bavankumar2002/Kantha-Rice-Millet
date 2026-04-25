<?php
require_once 'auth.php';

$totalProducts = $conn->query("SELECT COUNT(*) FROM products")->fetch_row()[0];
$activeProducts = $conn->query("SELECT COUNT(*) FROM products WHERE status='active'")->fetch_row()[0];
$totalReviews = $conn->query("SELECT COUNT(*) FROM site_reviews")->fetch_row()[0];
$totalMessages = $conn->query("SELECT COUNT(*) FROM contact_messages")->fetch_row()[0];
$totalViews = $conn->query("SELECT COUNT(*) FROM product_views")->fetch_row()[0];

$topProducts = $conn->query("SELECT p.name, COUNT(v.id) as views FROM products p LEFT JOIN product_views v ON p.id = v.product_id GROUP BY p.id ORDER BY views DESC LIMIT 5")->fetch_all(MYSQLI_ASSOC);
$recentMessages = $conn->query("SELECT * FROM contact_messages ORDER BY created_at DESC LIMIT 5")->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1.0">
  <title>Dashboard — Kantha Admin</title>
  <link
    href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Lato:wght@300;400;700&display=swap"
    rel="stylesheet">
  <link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/admin.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    .analysis-section {
      background: white;
      border-radius: 12px;
      padding: 1.5rem;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
      margin-bottom: 2rem;
    }

    .analysis-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 1.5rem;
    }

    .analysis-header h3 {
      font-family: 'Playfair Display', serif;
      color: var(--green-dark);
      margin: 0;
    }

    .chart-filters {
      display: flex;
      gap: 8px;
    }

    .chart-filter-btn {
      background: #f0f2f5;
      border: 1px solid #ddd;
      padding: 6px 12px;
      border-radius: 6px;
      font-size: 12px;
      font-weight: 700;
      cursor: pointer;
      transition: all 0.2s;
    }

    .chart-filter-btn:hover {
      background: #e8e8e8;
    }

    .chart-filter-btn.active {
      background: var(--green-dark);
      color: white;
      border-color: var(--green-dark);
    }

    .chart-container {
      height: 350px;
      position: relative;
    }
  </style>
</head>

<body>
  <div class="cms-layout">
    <?php include 'sidebar.php'; ?>
    <div class="cms-main">
      <div class="cms-topbar">
        <button class="sidebar-toggle" onclick="toggleSidebar()">☰</button>
        <h2>📊 Dashboard</h2>
        <div class="topbar-right">
          <span class="save-ind">🟢 Live Site</span>
          <a href="<?= SITE_URL ?>" target="_blank"
            style="color:var(--green-dark);font-size:13px;font-weight:700;text-decoration:none;">🌐 View Site →</a>
        </div>
      </div>
      <div class="cms-body">
        <div class="summary-cards">
          <div class="scard">
            <div class="scard-num"><?= $totalProducts ?></div>
            <div class="scard-label">Total Products</div>
          </div>
          <div class="scard">
            <div class="scard-num"><?= $activeProducts ?></div>
            <div class="scard-label">Active Products</div>
          </div>
          <div class="scard">
            <div class="scard-num"><?= $totalReviews ?></div>
            <div class="scard-label">Site Reviews</div>
          </div>
          <div class="scard">
            <div class="scard-num"><?= $totalMessages ?></div>
            <div class="scard-label">Total Inquiries</div>
          </div>
          <div class="scard" style="background:var(--cream);border:1px solid var(--gold);">
            <div class="scard-num" style="color:var(--gold-dark);"><?= $totalViews ?></div>
            <div class="scard-label">Product Views</div>
          </div>
        </div>

        <div class="cms-note">💡 Use the sidebar to manage products, reviews, gallery, and all site content sections.
        </div>

        <!-- Analysis Graph Banner -->
        <div class="analysis-section"
          style="display:flex; justify-content:space-between; align-items:center; margin-bottom:2rem;">
          <div>
            <h3 style="font-family:'Playfair Display',serif; color:var(--green-dark); margin:0;">Analysis & Insights
            </h3>
            <p style="font-size:13px; color:#666; margin-top:5px;">Click to view detailed product views and customer
              inquiries over time.</p>
          </div>
          <button onclick="openAnalysisModal()" class="add-btn"
            style="padding:12px 20px; font-size:14px; background:var(--gold-dark); display:flex; align-items:center; gap:8px;">
            <span style="font-size:16px;">📊</span> View Stats Graph
          </button>
        </div>

        <div style="display:grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
          <div>
            <h3 style="font-family:'Playfair Display',serif;color:var(--green-dark);margin-bottom:1rem;">Most Viewed
              Products</h3>
            <div class="admin-table-wrap">
              <table class="admin-table">
                <thead>
                  <tr>
                    <th>Product Name</th>
                    <th style="text-align:right;">Total Views</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($topProducts as $tp): ?>
                    <tr>
                      <td class="tbl-name"><?= htmlspecialchars($tp['name']) ?></td>
                      <td style="text-align:right; font-weight:700; color:var(--gold-dark);"><?= $tp['views'] ?></td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </div>
          <div>
            <h3 style="font-family:'Playfair Display',serif;color:var(--green-dark);margin-bottom:1rem;">Recent Messages
            </h3>
            <?php if (!empty($recentMessages)): ?>
              <div class="admin-table-wrap">
                <table class="admin-table">
                  <thead>
                    <tr>
                      <th>Name</th>
                      <th>Message</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php foreach ($recentMessages as $m): ?>
                      <tr>
                        <td class="tbl-name"><?= htmlspecialchars($m['name']) ?></td>
                        <td style="font-size:12px;"><?= htmlspecialchars(mb_substr($m['message'], 0, 40)) ?>...</td>
                      </tr>
                    <?php endforeach; ?>
                  </tbody>
                </table>
              </div>
            <?php else: ?>
              <p class="empty-msg">No messages yet.</p>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Analysis Modal -->
  <div class="modal-bg" id="analysis-modal-bg">
    <div class="modal" style="width:900px; max-width:95%;">
      <div
        style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 1.5rem; flex-wrap:wrap; gap:10px;">
        <h2 style="margin:0;">Analysis Details</h2>

        <div style="display:flex; align-items:center; gap:15px; flex-wrap:wrap;">
          <select id="chart-type" onchange="updateChart()"
            style="padding:4px 8px; border-radius:6px; font-size:12px; border:1px solid #ddd; outline:none;">
            <option value="inquiries">Customer Inquiries</option>
            <option value="views">Product Page Views</option>
          </select>

          <div class="chart-filters" id="chart-filters" style="display:flex; align-items:center;">
            <button class="chart-filter-btn" onclick="updateChart('1d')">1D</button>
            <button class="chart-filter-btn" onclick="updateChart('1m')">1M</button>
            <button class="chart-filter-btn active" onclick="updateChart('6m')">6M</button>
            <button class="chart-filter-btn" onclick="updateChart('1y')">1Y</button>
            <button class="chart-filter-btn" onclick="updateChart('all')">All</button>
          </div>

          <button onclick="closeAnalysisModal()"
            style="background:none;border:none;font-size:28px;cursor:pointer;color:#888;line-height:1;margin-left:15px;">&times;</button>
        </div>
      </div>
      <div class="chart-container" style="height: 500px;">
        <canvas id="modalAnalysisChart"></canvas>
      </div>
    </div>
  </div>

  <script>
    let modalAnalysisChart;

    function openAnalysisModal() {
      document.getElementById('analysis-modal-bg').classList.add('open');
      if (!modalAnalysisChart) updateChart('6m');
    }
    function closeAnalysisModal() {
      document.getElementById('analysis-modal-bg').classList.remove('open');
    }
    document.getElementById('analysis-modal-bg').addEventListener('click', function (e) {
      if (e.target === this) closeAnalysisModal();
    });

    async function updateChart(range) {
      if (!range) {
        const activeBtn = document.querySelector('.chart-filter-btn.active');
        range = activeBtn ? activeBtn.innerText.toLowerCase() : '6m';
      }

      const type = document.getElementById('chart-type').value;

      // Update buttons
      document.querySelectorAll('.chart-filter-btn').forEach(btn => {
        btn.classList.remove('active');
        if (btn.innerText.toLowerCase() === range) btn.classList.add('active');
      });

      try {
        const response = await fetch(`get_stats.php?range=${range}&type=${type}`);
        const result = await response.json();

        const modalCtx = document.getElementById('modalAnalysisChart').getContext('2d');
        if (modalAnalysisChart) modalAnalysisChart.destroy();

        function createChartConfig(context) {
          const color = type === 'views' ? '#C9A84C' : '#1B3A1F';
          const bg = type === 'views' ? 'rgba(201, 168, 76, 0.4)' : 'rgba(27, 58, 31, 0.4)';

          const gradient = context.createLinearGradient(0, 0, 0, 400);
          gradient.addColorStop(0, bg);
          gradient.addColorStop(1, 'transparent');

          return {
            type: 'line',
            data: {
              labels: result.labels,
              datasets: [{
                label: type === 'views' ? 'Page Views' : 'Inquiries',
                data: result.data,
                borderColor: color,
                borderWidth: 3,
                backgroundColor: gradient,
                fill: true,
                tension: 0.4,
                pointBackgroundColor: color,
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointRadius: 4,
                pointHoverRadius: 6
              }]
            },
            options: {
              responsive: true,
              maintainAspectRatio: false,
              plugins: {
                legend: { display: false },
                tooltip: {
                  mode: 'index',
                  intersect: false,
                  backgroundColor: 'rgba(255, 255, 255, 0.9)',
                  titleColor: '#1B3A1F',
                  bodyColor: '#444',
                  borderColor: '#e2e2e2',
                  borderWidth: 1,
                  padding: 10,
                  displayColors: false
                }
              },
              scales: {
                y: {
                  beginAtZero: true,
                  ticks: { stepSize: 1, color: '#888' },
                  grid: { color: 'rgba(0,0,0,0.05)' }
                },
                x: {
                  ticks: { color: '#888' },
                  grid: { display: false }
                }
              }
            }
          };
        }

        modalAnalysisChart = new Chart(modalCtx, createChartConfig(modalCtx));
      } catch (error) {
        console.error('Error loading stats:', error);
      }
    }
  </script>
</body>

</html>