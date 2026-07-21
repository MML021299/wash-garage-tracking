<?php 
require base_path('views/partials/head.php');
require base_path('views/partials/navbar.php');
require base_path('views/partials/sidebar.php');
require base_path('views/user/analytics/styles.php'); 
?>

<body>
  <!-- Main Content Wrapper -->
  <div class="main-content-wrapper">
    <div class="container-fluid">
      <div class="page-content">
        <h4 class="text-secondary mb-3">Analytics Dashboard</h4>
        <p class="text-muted">Analytics content coming soon.</p>

        <!-- Placeholder cards -->
        <div class="row g-3 mt-2">
          <div class="col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm h-100">
              <div class="card-body">
                <h5 class="card-title text-primary"><i class="bi bi-graph-up-arrow me-2"></i>Analytics</h5>
                <p class="card-text text-muted small">Track your business performance and insights.</p>
              </div>
            </div>
          </div>
          <div class="col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm h-100">
              <div class="card-body">
                <h5 class="card-title text-success"><i class="bi bi-bar-chart me-2"></i>Reports</h5>
                <p class="card-text text-muted small">Generate and view detailed reports.</p>
              </div>
            </div>
          </div>
          <div class="col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm h-100">
              <div class="card-body">
                <h5 class="card-title text-info"><i class="bi bi-people me-2"></i>Customers</h5>
                <p class="card-text text-muted small">Customer analytics and insights.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>

<?php require base_path('views/user/analytics/footer.php'); ?>