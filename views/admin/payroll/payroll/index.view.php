<?php require base_path('views/admin/payroll/payroll/styles.php'); ?>

<!-- Weekly Payroll Section -->
<div class="row">
  <div class="col-12">
    <!-- Week Filter -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-3">
      <div class="d-flex align-items-center gap-2">
        <span class="text-muted small fw-medium">
          <i class="bi bi-info-circle me-1"></i>
          40% of daily sales from paid transactions
        </span>
      </div>
      <div class="d-flex align-items-center gap-2">
        <select class="form-select-sm" id="weekFilter" style="min-width: 200px;">
          <option value="">-- All Weeks --</option>
          <?php
          // Generate week options from the payroll data
          $weekOptions = [];
          foreach ($payrollData as $data) {
            foreach ($data['weekly'] as $weekKey => $week) {
              if (!isset($weekOptions[$weekKey])) {
                $weekOptions[$weekKey] = [
                  'week_start' => $week['week_start'],
                  'week_end' => $week['week_end']
                ];
              }
            }
          }
          // Sort week options
          ksort($weekOptions);
          foreach ($weekOptions as $weekKey => $weekDates):
            $displayDate = date('M d', strtotime($weekDates['week_start'])) . ' - ' . date('M d', strtotime($weekDates['week_end']));
          ?>
            <option value="<?= $weekKey ?>" <?= isset($_GET['week']) && $_GET['week'] == $weekKey ? 'selected' : '' ?>>
              Week <?= $weekKey ?>: <?= $displayDate ?>
            </option>
          <?php endforeach; ?>
        </select>
        <span class="badge bg-primary" id="payrollMonthDisplay">
          <?= date('F Y', strtotime("$year-$month-01")) ?>
        </span>
      </div>
    </div>

    <!-- Payroll Table -->
    <?php if (empty($payrollData)): ?>
      <div class="text-center py-4">
        <i class="bi bi-cash-stack fs-1 d-block mb-2 text-muted"></i>
        <p class="text-muted">No payroll data available for this month.</p>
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
                <th class="text-center week-column">Week Period</th>
                <th class="text-center total-column">Weekly Total</th>
              </tr>
            </thead>
            <tbody>
              <?php
              // Get selected week from filter
              $selectedWeek = isset($_GET['week']) ? $_GET['week'] : null;

              // If no week selected, show all weeks combined
              if (!$selectedWeek) {
                // Show each employee with their weekly breakdown
                foreach ($payrollData as $data):
                  $totalWeekly = 0;
                  foreach ($data['weekly'] as $weekKey => $week) {
                    $totalWeekly += $week['total_share'];
                  }
              ?>
                  <tr>
                    <td class="text-center employee-name"><strong><?= htmlspecialchars($data['first_name'] . ' ' . $data['last_name']) ?></strong></td>
                    <td class="text-center present-count"><?= $data['present_days'] ?></td>
                    <td class="text-center half-day-count"><?= $data['half_days'] ?></td>
                    <td class="text-center absent-count"><?= $data['absent_days'] ?></td>
                    <td class="text-center">
                      <span class="text-muted small">All Weeks</span>
                    </td>
                    <td class="text-center total-amount">
                      <strong class="text-primary">₱<?= number_format($totalWeekly, 2) ?></strong>
                    </td>
                  </tr>
                <?php endforeach; ?>
                <?php
              } else {
                // Show selected week only
                foreach ($payrollData as $data):
                  $weekData = $data['weekly'][$selectedWeek] ?? null;
                  if (!$weekData) continue;

                  $weekStart = date('M d', strtotime($weekData['week_start']));
                  $weekEnd = date('M d', strtotime($weekData['week_end']));
                ?>
                  <tr>
                    <td class="text-center employee-name"><strong><?= htmlspecialchars($data['first_name'] . ' ' . $data['last_name']) ?></strong></td>
                    <td class="text-center present-count"><?= $data['present_days'] ?></td>
                    <td class="text-center half-day-count"><?= $data['half_days'] ?></td>
                    <td class="text-center absent-count"><?= $data['absent_days'] ?></td>
                    <td class="text-center">
                      <span class="text-muted small"><?= $weekStart ?> - <?= $weekEnd ?></span>
                    </td>
                    <td class="text-center total-amount">
                      <strong class="text-primary">₱<?= number_format($weekData['total_share'], 2) ?></strong>
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php } ?>
            </tbody>
            <tfoot>
              <tr>
                <td colspan="5" class="text-end"><strong>Total Payroll</strong></td>
                <td class="text-center grand-total">
                  <strong class="text-success">
                    <?php
                    $grandTotal = 0;
                    if (!$selectedWeek) {
                      foreach ($payrollData as $data) {
                        foreach ($data['weekly'] as $week) {
                          $grandTotal += $week['total_share'];
                        }
                      }
                    } else {
                      foreach ($payrollData as $data) {
                        if (isset($data['weekly'][$selectedWeek])) {
                          $grandTotal += $data['weekly'][$selectedWeek]['total_share'];
                        }
                      }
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