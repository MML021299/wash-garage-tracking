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

        <!-- Attendance Calendar -->
        <div class="card border-0 shadow-sm mb-4">
          <div class="card-header bg-transparent border-0 d-flex justify-content-between align-items-center flex-wrap gap-2 p-3">
            <div class="d-flex align-items-center gap-3 flex-wrap">
              <h5 class="card-title mb-0">
                <i class="bi bi-calendar3 me-2"></i>Attendance
              </h5>
            </div>
            <div class="d-flex align-items-center gap-2 flex-wrap">
              <!-- Employee Filter -->
              <select class="form-select-sm" id="employeeFilter" style="min-width: 160px;">
                <option value="">-- Select Employee --</option>
                <?php foreach ($employees as $employee): ?>
                  <option value="<?= $employee['id'] ?>" <?= $selectedEmployeeId == $employee['id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($employee['first_name'] . ' ' . $employee['last_name']) ?>
                  </option>
                <?php endforeach; ?>
              </select>

              <button class="btn btn-outline-secondary btn-sm" id="prevMonthBtn">
                <i class="bi bi-chevron-left"></i>
              </button>
              <span class="fw-medium px-2" id="monthYearDisplay">
                <?= date('F Y', strtotime("$year-$month-01")) ?>
              </span>
              <button class="btn btn-outline-secondary btn-sm" id="nextMonthBtn">
                <i class="bi bi-chevron-right"></i>
              </button>
              <button class="btn btn-outline-primary btn-sm" id="todayBtn">
                <i class="bi bi-calendar-event"></i> Today
              </button>
            </div>
          </div>
          <div class="card-body p-3">
            <?php if (empty($employees)): ?>
              <div class="text-center py-4">
                <i class="bi bi-people fs-1 d-block mb-2 text-muted"></i>
                <p class="text-muted">No employees found. Click "Add Employee" to get started.</p>
              </div>
            <?php elseif (!$selectedEmployeeId): ?>
              <div class="text-center py-4">
                <i class="bi bi-person fs-1 d-block mb-2 text-muted"></i>
                <p class="text-muted">Please select an employee to view attendance.</p>
              </div>
            <?php else: ?>
              <div class="attendance-calendar">
                <!-- Calendar Header - Day Names -->
                <div class="calendar-header">
                  <div class="day-label weekend">Sun</div>
                  <div class="day-label">Mon</div>
                  <div class="day-label">Tue</div>
                  <div class="day-label">Wed</div>
                  <div class="day-label">Thu</div>
                  <div class="day-label">Fri</div>
                  <div class="day-label weekend">Sat</div>
                </div>

                <!-- Calendar Grid -->
                <div class="calendar-grid" id="calendarGrid">
                  <!-- Dynamically populated by JavaScript -->
                </div>

                <!-- Legend -->
                <div class="calendar-legend">
                  <span class="legend-item">
                    <span class="dot full-day"></span> Full Day
                  </span>
                  <span class="legend-item">
                    <span class="dot half-day"></span> Half Day
                  </span>
                  <span class="legend-item">
                    <span class="dot absent"></span> Absent
                  </span>
                  <span class="legend-item">
                    <span class="dot no-status"></span> Not Set
                  </span>
                  <span class="legend-item" style="color: #4f8cff;">
                    <span style="width:10px;height:10px;border-radius:50%;border:2px solid #4f8cff;display:inline-block;flex-shrink:0;"></span> Today
                  </span>
                </div>
              </div>

              <!-- Attendance Summary -->
              <div class="attendance-summary">
                <div class="row g-2">
                  <div class="col-4 col-md-2">
                    <div class="summary-item summary-full-day">
                      <span class="summary-label">Full Day</span>
                      <span class="summary-count" id="fullDayCount">0</span>
                    </div>
                  </div>
                  <div class="col-4 col-md-2">
                    <div class="summary-item summary-half-day">
                      <span class="summary-label">Half Day</span>
                      <span class="summary-count" id="halfDayCount">0</span>
                    </div>
                  </div>
                  <div class="col-4 col-md-2">
                    <div class="summary-item summary-absent">
                      <span class="summary-label">Absent</span>
                      <span class="summary-count" id="absentCount">0</span>
                    </div>
                  </div>
                  <div class="col-6 col-md-3">
                    <div class="summary-item summary-total">
                      <span class="summary-label">Total Days</span>
                      <span class="summary-count" id="totalDays"><?= $daysInMonth ?? 30 ?></span>
                    </div>
                  </div>
                  <div class="col-6 col-md-3">
                    <div class="summary-item summary-present">
                      <span class="summary-label">Present</span>
                      <span class="summary-count" id="presentCount">0</span>
                    </div>
                  </div>
                </div>
              </div>
            <?php endif; ?>
          </div>
        </div>

        <!-- ========== PAYROLL SECTION - WEEKLY VIEW ========== -->
        <div class="card border-0 shadow-sm">
          <div class="card-header bg-transparent border-0 d-flex justify-content-between align-items-center flex-wrap gap-2 p-3">
            <div class="d-flex align-items-center gap-3 flex-wrap">
              <h5 class="card-title mb-0">
                <i class="bi bi-cash-stack me-2"></i>Weekly Payroll
                <span class="text-muted small fw-normal ms-2">
                  (40% of daily sales from paid transactions)
                </span>
              </h5>
            </div>
            <div class="d-flex align-items-center gap-2">
              <select class="form-select-sm" id="weekFilter" style="min-width: 200px;">
                <option value="">-- Select Week --</option>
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
          <div class="card-body p-3">
            <?php if (empty($payrollData)): ?>
              <div class="text-center py-4">
                <i class="bi bi-cash-stack fs-1 d-block mb-2 text-muted"></i>
                <p class="text-muted">No payroll data available for this month.</p>
                <p class="text-muted small">Make sure you have employees with attendance records and paid transactions.</p>
              </div>
            <?php else: ?>
              <div class="payroll-container">
                <!-- Weekly Payroll Table -->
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
                          $weekDisplay = '';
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