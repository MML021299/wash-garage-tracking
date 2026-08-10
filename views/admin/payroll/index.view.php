<?php
require base_path('views/partials/head.php');
require base_path('views/partials/navbar.php');
require base_path('views/partials/sidebar.php');
require base_path('views/admin/payroll/styles.php');
?>

<body>
  <!-- Snackbar Container -->
  <div id="snackbarContainer" class="snackbar-container"></div>

  <!-- Main Content Wrapper -->
  <div class="main-content-wrapper">
    <div class="container-fluid">
      <div class="page-content">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
          <h4 class="text-secondary mb-0">
            <i class="bi bi-wallet2 me-2"></i>Payroll Management
          </h4>
          <div class="d-flex gap-2">
            <button class="btn btn-primary" id="addEmployeeBtn">
              <i class="bi bi-person-plus me-1"></i> Add Employee
            </button>
          </div>
        </div>

        <!-- Navigation Tabs -->
        <ul class="nav nav-tabs payroll-tabs mb-4" id="payrollTabs" role="tablist">
          <li class="nav-item" role="presentation">
            <button class="nav-link active" id="attendance-tab" data-bs-toggle="tab" data-bs-target="#attendance-section" type="button" role="tab" aria-controls="attendance-section" aria-selected="true">
              <i class="bi bi-calendar3 me-1"></i> Attendance
            </button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link" id="payroll-tab" data-bs-toggle="tab" data-bs-target="#payroll-section" type="button" role="tab" aria-controls="payroll-section" aria-selected="false">
              <i class="bi bi-cash-stack me-1"></i> Payroll Summary
            </button>
          </li>
        </ul>

        <!-- Tab Content -->
        <div class="tab-content" id="payrollTabContent">
          <!-- Attendance Section -->
          <div class="tab-pane fade show active" id="attendance-section" role="tabpanel" aria-labelledby="attendance-tab">
            <?php require base_path('views/admin/payroll/attendance/index.view.php'); ?>
          </div>

          <!-- Payroll Section -->
          <div class="tab-pane fade" id="payroll-section" role="tabpanel" aria-labelledby="payroll-tab">
            <?php require base_path('views/admin/payroll/payroll/index.view.php'); ?>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Add Employee Modal -->
  <div class="modal fade" id="addEmployeeModal" tabindex="-1" aria-labelledby="addEmployeeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="addEmployeeModalLabel">
            <i class="bi bi-person-plus me-2"></i>Add Employee
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="addEmployeeForm">
            <div class="row g-3">
              <div class="col-md-6">
                <label for="emp_first_name" class="form-label">First Name <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="emp_first_name" name="first_name" required placeholder="Enter first name">
              </div>
              <div class="col-md-6">
                <label for="emp_last_name" class="form-label">Last Name <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="emp_last_name" name="last_name" required placeholder="Enter last name">
              </div>
            </div>
          </form>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="button" class="btn btn-primary" id="saveEmployeeBtn">
            <i class="bi bi-save me-1"></i> Add Employee
          </button>
        </div>
      </div>
    </div>
  </div>
</body>

<?php require base_path('views/admin/payroll/footer.php'); ?>