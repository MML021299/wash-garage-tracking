<?php
require base_path('views/partials/head.php');
require base_path('views/partials/navbar.php');
require base_path('views/partials/sidebar.php');
require base_path('views/user/analytics/styles.php');
?>

<body>
  <!-- Snackbar Container -->
  <div id="snackbarContainer" class="snackbar-container"></div>

  <!-- Main Content Wrapper -->
  <div class="main-content-wrapper">
    <div class="container-fluid">
      <div class="page-content">

        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
          <h4 class="text-secondary mb-0">
            <i class="bi bi-graph-up-arrow me-2"></i>Analytics Dashboard
          </h4>
          <div>
            <button class="btn btn-outline-secondary" id="refreshBtn">
              <i class="bi bi-arrow-repeat me-1"></i> Refresh
            </button>
          </div>
        </div>

        <!-- Stats Cards -->
        <div class="row g-3 mb-4">
          <div class="col-md-6 col-lg-3">
            <div class="stat-card stat-card-primary h-100">
              <div class="stat-card-body">
                <div class="stat-card-icon">
                  <i class="bi bi-receipt"></i>
                </div>
                <div class="stat-card-info">
                  <h6 class="stat-card-title">Total Transactions</h6>
                  <h3 class="stat-card-value" id="totalTransactions"><?= number_format($stats['total_transactions']) ?></h3>
                </div>
              </div>
            </div>
          </div>
          <div class="col-md-6 col-lg-3">
            <div class="stat-card stat-card-success h-100">
              <div class="stat-card-body">
                <div class="stat-card-icon">
                  <i class="bi bi-coin"></i>
                </div>
                <div class="stat-card-info">
                  <h6 class="stat-card-title">Total Revenue</h6>
                  <h3 class="stat-card-value">₱<?= number_format($stats['total_revenue'], 2) ?></h3>
                </div>
              </div>
            </div>
          </div>
          <div class="col-md-6 col-lg-3">
            <div class="stat-card stat-card-info h-100">
              <div class="stat-card-body">
                <div class="stat-card-icon">
                  <i class="bi bi-check-circle"></i>
                </div>
                <div class="stat-card-info">
                  <h6 class="stat-card-title">Completed</h6>
                  <h3 class="stat-card-value" id="completedTransactions"><?= number_format($stats['completed']) ?></h3>
                </div>
              </div>
            </div>
          </div>
          <div class="col-md-6 col-lg-3">
            <div class="stat-card stat-card-warning h-100">
              <div class="stat-card-body">
                <div class="stat-card-icon">
                  <i class="bi bi-clock-history"></i>
                </div>
                <div class="stat-card-info">
                  <h6 class="stat-card-title">In Progress</h6>
                  <h3 class="stat-card-value" id="inProgressTransactions"><?= number_format($stats['in_progress']) ?></h3>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Main Chart Section -->
        <div class="row g-3 mb-4">
          <div class="col-12">
            <div class="card border-0 shadow-sm">
              <div class="card-header bg-transparent border-0 d-flex justify-content-between align-items-center flex-wrap gap-2 p-3">
                <h5 class="card-title mb-0">
                  <i class="bi bi-bar-chart-line me-2"></i>Sales Analytics
                </h5>
                <div class="d-flex gap-2 flex-wrap">
                  <div class="btn-group btn-group-sm" role="group" aria-label="Period selection">
                    <input type="radio" class="btn-check" name="period" id="periodDaily" value="daily" checked>
                    <label class="btn btn-outline-primary" for="periodDaily">Per Day</label>

                    <input type="radio" class="btn-check" name="period" id="periodWeekly" value="weekly">
                    <label class="btn btn-outline-primary" for="periodWeekly">Per Week</label>

                    <input type="radio" class="btn-check" name="period" id="periodMonthly" value="monthly">
                    <label class="btn btn-outline-primary" for="periodMonthly">Per Month</label>
                  </div>

                  <input type="date" class="form-control form-control-sm" id="chartDate" style="width: auto; min-width: 150px;" value="<?= date('Y-m-d') ?>">
                </div>
              </div>
              <div class="card-body p-3">
                <div class="chart-container">
                  <canvas id="salesChart"></canvas>
                </div>
                <div class="chart-summary mt-3">
                  <div class="row g-2 text-center">
                    <div class="col-6 col-md-3">
                      <small class="text-muted d-block">Total Sales</small>
                      <strong id="chartTotalSales">₱0.00</strong>
                    </div>
                    <div class="col-6 col-md-3">
                      <small class="text-muted d-block">Transactions</small>
                      <strong id="chartTotalTransactions">0</strong>
                    </div>
                    <div class="col-6 col-md-3">
                      <small class="text-muted d-block">Average per Transaction</small>
                      <strong id="chartAverage">₱0.00</strong>
                    </div>
                    <div class="col-6 col-md-3">
                      <small class="text-muted d-block">Period</small>
                      <strong id="chartPeriodLabel">Today</strong>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Additional Analytics Cards -->
        <div class="row g-3">
          <!-- Revenue by Bay -->
          <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
              <div class="card-header bg-transparent border-0 p-3">
                <h5 class="card-title mb-0"><i class="bi bi-grid-3x3-gap me-2"></i>Revenue by Bay</h5>
              </div>
              <div class="card-body p-3">
                <?php if (empty($revenueByBay)): ?>
                  <p class="text-muted text-center py-3">No data available</p>
                <?php else: ?>
                  <?php foreach ($revenueByBay as $bay): ?>
                    <div class="mb-3">
                      <div class="d-flex justify-content-between align-items-center">
                        <span class="fw-medium"><?= htmlspecialchars($bay['bay']) ?></span>
                        <span class="text-muted"><?= $bay['transaction_count'] ?> transactions</span>
                      </div>
                      <div class="progress" style="height: 24px; border-radius: 12px;">
                        <?php
                        $maxRevenue = max(array_column($revenueByBay, 'total_revenue'));
                        $percentage = $maxRevenue > 0 ? ($bay['total_revenue'] / $maxRevenue) * 100 : 0;
                        ?>
                        <div class="progress-bar bg-primary"
                          role="progressbar"
                          style="width: <?= $percentage ?>%; border-radius: 12px;"
                          aria-valuenow="<?= $percentage ?>"
                          aria-valuemin="0"
                          aria-valuemax="100">
                          ₱<?= number_format($bay['total_revenue'], 2) ?>
                        </div>
                      </div>
                    </div>
                  <?php endforeach; ?>
                <?php endif; ?>
              </div>
            </div>
          </div>

          <!-- Popular Services -->
          <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
              <div class="card-header bg-transparent border-0 p-3">
                <h5 class="card-title mb-0"><i class="bi bi-trophy me-2"></i>Top Services</h5>
              </div>
              <div class="card-body p-3">
                <?php if (empty($popularServices)): ?>
                  <p class="text-muted text-center py-3">No data available</p>
                <?php else: ?>
                  <?php
                  $maxCount = max(array_column($popularServices, 'count'));
                  $colors = ['#4f8cff', '#22c55e', '#f59e0b', '#ef4444', '#8b5cf6'];
                  ?>
                  <?php foreach ($popularServices as $index => $service): ?>
                    <div class="mb-3">
                      <div class="d-flex justify-content-between align-items-center">
                        <div>
                          <span class="badge me-2" style="background: <?= $colors[$index % count($colors)] ?>; width: 12px; height: 12px; border-radius: 50%; display: inline-block;"></span>
                          <span class="fw-medium"><?= htmlspecialchars($service['service_name']) ?></span>
                        </div>
                        <span class="text-muted"><?= $service['count'] ?> transactions</span>
                      </div>
                      <div class="progress" style="height: 8px; border-radius: 4px;">
                        <?php $percentage = $maxCount > 0 ? ($service['count'] / $maxCount) * 100 : 0; ?>
                        <div class="progress-bar"
                          role="progressbar"
                          style="width: <?= $percentage ?>%; background: <?= $colors[$index % count($colors)] ?>; border-radius: 4px;"
                          aria-valuenow="<?= $percentage ?>"
                          aria-valuemin="0"
                          aria-valuemax="100">
                        </div>
                      </div>
                      <small class="text-muted">Revenue: ₱<?= number_format($service['total_revenue'], 2) ?></small>
                    </div>
                  <?php endforeach; ?>
                <?php endif; ?>
              </div>
            </div>
          </div>
        </div>

        <!-- Payment Status -->
        <div class="row g-3 mt-2">
          <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
              <div class="card-header bg-transparent border-0 p-3">
                <h5 class="card-title mb-0"><i class="bi bi-credit-card me-2"></i>Payment Status</h5>
              </div>
              <div class="card-body p-3">
                <div class="row g-3">
                  <div class="col-6">
                    <div class="text-center p-3 bg-light rounded-3">
                      <div style="font-size: 2rem; color: #22c55e;">
                        <i class="bi bi-check-circle-fill"></i>
                      </div>
                      <h4 class="mb-0"><?= number_format($stats['paid']) ?></h4>
                      <small class="text-muted">Paid</small>
                      <?php
                      $totalPaidUnpaid = $stats['paid'] + $stats['unpaid'];
                      $paidPercentage = $totalPaidUnpaid > 0 ? ($stats['paid'] / $totalPaidUnpaid) * 100 : 0;
                      ?>
                      <div class="mt-1">
                        <span class="badge bg-success"><?= number_format($paidPercentage, 1) ?>%</span>
                      </div>
                    </div>
                  </div>
                  <div class="col-6">
                    <div class="text-center p-3 bg-light rounded-3">
                      <div style="font-size: 2rem; color: #ef4444;">
                        <i class="bi bi-x-circle-fill"></i>
                      </div>
                      <h4 class="mb-0"><?= number_format($stats['unpaid']) ?></h4>
                      <small class="text-muted">Unpaid</small>
                      <?php
                      $unpaidPercentage = $totalPaidUnpaid > 0 ? ($stats['unpaid'] / $totalPaidUnpaid) * 100 : 0;
                      ?>
                      <div class="mt-1">
                        <span class="badge bg-danger"><?= number_format($unpaidPercentage, 1) ?>%</span>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
              <div class="card-header bg-transparent border-0 p-3">
                <h5 class="card-title mb-0"><i class="bi bi-speedometer2 me-2"></i>Quick Stats</h5>
              </div>
              <div class="card-body p-3">
                <div class="row g-2">
                  <div class="col-6">
                    <div class="p-2 bg-light rounded-3">
                      <small class="text-muted d-block">Completion Rate</small>
                      <strong>
                        <?= number_format($stats['completion_rate'], 1) ?>%
                      </strong>
                    </div>
                  </div>
                  <div class="col-6">
                    <div class="p-2 bg-light rounded-3">
                      <small class="text-muted d-block">Avg. Revenue/Transaction</small>
                      <strong>
                        ₱<?= number_format($stats['avg_revenue'], 2) ?>
                      </strong>
                    </div>
                  </div>
                  <div class="col-6">
                    <div class="p-2 bg-light rounded-3">
                      <small class="text-muted d-block">Paid Amount</small>
                      <strong class="text-success">
                        ₱<?= number_format($stats['paid_revenue'], 2) ?>
                      </strong>
                    </div>
                  </div>
                  <div class="col-6">
                    <div class="p-2 bg-light rounded-3">
                      <small class="text-muted d-block">Unpaid Amount</small>
                      <strong class="text-danger">
                        ₱<?= number_format($stats['unpaid_revenue'], 2) ?>
                      </strong>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>

<?php require base_path('views/user/analytics/footer.php'); ?>