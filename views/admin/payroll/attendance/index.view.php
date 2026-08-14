<?php require base_path('views/admin/payroll/attendance/styles.php'); ?>

<!-- Attendance Section -->
<div class="row">
  <div class="col-12">
    <!-- Employee Filter and Navigation -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-3">
      <div class="d-flex align-items-center gap-3 flex-wrap">
        <!-- Employee Filter -->
        <select class="form-select-sm" id="employeeFilter" style="min-width: 180px;">
          <option value="">-- Select Employee --</option>
          <?php foreach ($employees as $employee): ?>
            <option value="<?= $employee['id'] ?>" <?= $selectedEmployeeId == $employee['id'] ? 'selected' : '' ?>>
              <?= htmlspecialchars($employee['first_name'] . ' ' . $employee['last_name']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="d-flex align-items-center gap-2 flex-wrap">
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

    <!-- Attendance Calendar -->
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

<!-- Attendance Footer -->
<?php require base_path('views/admin/payroll/attendance/footer.php'); ?>