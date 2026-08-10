<?php require base_path('views/admin/payroll/payroll/styles.php'); ?>

<!-- Payroll Summary Section -->
<div class="row">
  <div class="col-12">
    <!-- Date Range Filter -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-3 payroll-filter-wrapper">
      <div class="d-flex align-items-center gap-2 payroll-info-wrapper">
        <span class="text-muted small fw-medium">
          <i class="bi bi-info-circle me-1"></i>
          40% of daily sales from paid transactions
        </span>
      </div>
      <div class="d-flex align-items-center gap-2 flex-wrap payroll-date-wrapper">
        <div class="d-flex align-items-center gap-2 date-input-wrapper">
          <label for="payrollDateFrom" class="text-muted small fw-medium mb-0">From</label>
          <input type="date" class="form-control form-control-sm" id="payrollDateFrom" value="<?= date('Y-m-d', strtotime('first day of this month')) ?>">
        </div>
        <div class="d-flex align-items-center gap-2 date-input-wrapper">
          <label for="payrollDateTo" class="text-muted small fw-medium mb-0">To</label>
          <input type="date" class="form-control form-control-sm" id="payrollDateTo" value="<?= date('Y-m-d') ?>">
        </div>
        <div class="d-flex align-items-center gap-2 btn-wrapper">
          <button class="btn btn-primary btn-sm" id="applyPayrollDateBtn">
            <i class="bi bi-search me-1"></i> Apply
          </button>
          <button class="btn btn-outline-secondary btn-sm" id="resetPayrollDateBtn">
            <i class="bi bi-arrow-counterclockwise me-1"></i> Reset
          </button>
        </div>
      </div>
    </div>

    <!-- Payroll Table -->
    <?php if (empty($payrollData)): ?>
      <div class="text-center py-4 payroll-empty-state">
        <i class="bi bi-cash-stack fs-1 d-block mb-2 text-muted"></i>
        <p class="text-muted">No payroll data available for the selected date range.</p>
        <p class="text-muted small">Make sure you have employees with attendance records and paid transactions.</p>
      </div>
    <?php else: ?>
      <div class="payroll-container">
        <div class="table-responsive">
          <table class="table table-hover payroll-table" id="payrollTable">
            <thead>
              <tr>
                <th class="text-center">Employee</th>
                <th class="text-center">Present</th>
                <th class="text-center">Half Day</th>
                <th class="text-center">Absent</th>
                <th class="text-center total-column">Total Payroll</th>
              </tr>
            </thead>
            <tbody>
              <?php
              // Calculate totals for each employee across all weeks
              $employeeTotals = [];
              foreach ($payrollData as $data) {
                $totalPayroll = 0;
                foreach ($data['weekly'] as $week) {
                  $totalPayroll += $week['total_share'];
                }
                $employeeTotals[] = [
                  'employee' => $data,
                  'total' => $totalPayroll
                ];
              }

              // Sort by total payroll (highest first)
              usort($employeeTotals, function ($a, $b) {
                return $b['total'] <=> $a['total'];
              });
              ?>

              <?php if (empty($employeeTotals) || array_sum(array_column($employeeTotals, 'total')) == 0): ?>
                <tr>
                  <td colspan="5" class="text-center py-4 text-muted">
                    <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                    No payroll data available for the selected date range.
                  </td>
                </tr>
              <?php else: ?>
                <?php foreach ($employeeTotals as $item):
                  $data = $item['employee'];
                  $total = $item['total'];
                ?>
                  <tr>
                    <td class="text-center employee-name"><strong><?= htmlspecialchars($data['first_name'] . ' ' . $data['last_name']) ?></strong></td>
                    <td class="text-center present-count"><?= $data['present_days'] ?></td>
                    <td class="text-center half-day-count"><?= $data['half_days'] ?></td>
                    <td class="text-center absent-count"><?= $data['absent_days'] ?></td>
                    <td class="text-center total-amount">
                      <strong class="text-primary">₱<?= number_format($total, 2) ?></strong>
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
            <tfoot>
              <tr>
                <td colspan="4" class="text-end"><strong>Total Payroll</strong></td>
                <td class="text-center grand-total">
                  <strong class="text-success">
                    <?php
                    $grandTotal = 0;
                    foreach ($employeeTotals as $item) {
                      $grandTotal += $item['total'];
                    }
                    echo '₱' . number_format($grandTotal, 2);
                    ?>
                  </strong>
                </td>
              </tr>
            </tfoot>
          </table>
        </div>
      </div>
    <?php endif; ?>
  </div>
</div>

<!-- Payroll Footer -->
<?php require base_path('views/admin/payroll/payroll/footer.php'); ?>