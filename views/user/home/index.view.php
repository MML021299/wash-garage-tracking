<?php
require base_path('views/partials/head.php');
require base_path('views/partials/navbar.php');
require base_path('views/partials/sidebar.php');
require base_path('views/user/home/styles.php');
?>

<body>
  <!-- Main Content Wrapper -->
  <div class="main-content-wrapper">
    <div class="container-fluid">
      <div class="page-content">
        <!-- Page content goes here -->
        <h4 class="text-secondary mb-3">Welcome to Wash Garage Pro</h4>
        <p class="text-muted">Select a menu item from the sidebar to get started.</p>

        <!-- Dashboard Cards -->
        <div class="row g-3 mt-2">
          <div class="col-md-6 col-lg-4">
            <a href="/transactions" class="text-decoration-none">
              <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                  <h5 class="card-title text-primary"><i class="bi bi-receipt me-2"></i>Transactions</h5>
                  <p class="card-text text-muted small">View and manage all your carwash transactions.</p>
                </div>
              </div>
            </a>
          </div>

          <?php if (isset($_SESSION['user']['is_admin']) && $_SESSION['user']['is_admin']): ?>
            <div class="col-md-6 col-lg-4">
              <a href="/analytics" class="text-decoration-none">
                <div class="card border-0 shadow-sm h-100">
                  <div class="card-body">
                    <h5 class="card-title text-success"><i class="bi bi-graph-up-arrow me-2"></i>Analytics</h5>
                    <p class="card-text text-muted small">Track your business performance and insights.</p>
                  </div>
                </div>
              </a>
            </div>
          <?php endif; ?>

          <?php if (isset($_SESSION['user']['is_admin']) && $_SESSION['user']['is_admin']): ?>
            <div class="col-md-6 col-lg-4">
              <a href="/users" class="text-decoration-none">
                <div class="card border-0 shadow-sm h-100">
                  <div class="card-body">
                    <h5 class="card-title text-info"><i class="bi bi-people me-2"></i>Users Management</h5>
                    <p class="card-text text-muted small">Manage user accounts, roles, and permissions.</p>
                  </div>
                </div>
              </a>
            </div>
          <?php endif; ?>

          <?php if (isset($_SESSION['user']['is_admin']) && $_SESSION['user']['is_admin']): ?>
            <div class="col-md-6 col-lg-4">
              <a href="/payroll" class="text-decoration-none">
                <div class="card border-0 shadow-sm h-100">
                  <div class="card-body">
                    <h5 class="card-title text-warning"><i class="bi bi-wallet2 me-2"></i>Payroll</h5>
                    <p class="card-text text-muted small">Manage employee payroll and attendance.</p>
                  </div>
                </div>
              </a>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</body>

<?php require base_path('views/user/home/footer.php'); ?>