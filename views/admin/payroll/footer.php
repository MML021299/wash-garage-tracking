<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    // Initialize sidebar state
    if (window.innerWidth < 768 && typeof window.toggleSidebar === 'function') {
      window.toggleSidebar(false);
    }

    // DOM Elements
    const employeeFilter = document.getElementById('employeeFilter');
    const weekFilter = document.getElementById('weekFilter');
    const prevMonthBtn = document.getElementById('prevMonthBtn');
    const nextMonthBtn = document.getElementById('nextMonthBtn');
    const todayBtn = document.getElementById('todayBtn');
    const monthYearDisplay = document.getElementById('monthYearDisplay');
    const payrollMonthDisplay = document.getElementById('payrollMonthDisplay');
    const calendarGrid = document.getElementById('calendarGrid');
    const fullDayCount = document.getElementById('fullDayCount');
    const halfDayCount = document.getElementById('halfDayCount');
    const absentCount = document.getElementById('absentCount');
    const presentCount = document.getElementById('presentCount');
    const totalDays = document.getElementById('totalDays');

    // Add Employee Modal Elements
    const addEmployeeModal = new bootstrap.Modal(document.getElementById('addEmployeeModal'), {
      backdrop: 'static',
      keyboard: true,
      focus: true
    });
    const addEmployeeBtn = document.getElementById('addEmployeeBtn');
    const saveEmployeeBtn = document.getElementById('saveEmployeeBtn');
    const addEmployeeForm = document.getElementById('addEmployeeForm');

    // Current state
    let currentEmployeeId = <?= $selectedEmployeeId ?: 'null' ?>;
    let currentMonth = <?= $month ?>;
    let currentYear = <?= $year ?>;
    let currentWeek = <?= isset($_GET['week']) ? json_encode($_GET['week']) : 'null' ?>;

    // Store the latest payroll data for filtering
    let latestPayrollData = null;

    // ========== SNACKBAR SYSTEM ==========
    function showSnackbar(message, type = 'info', title = '') {
      const container = document.getElementById('snackbarContainer');
      if (!container) return;

      const icons = {
        success: '✅',
        error: '❌',
        warning: '⚠️',
        info: 'ℹ️'
      };

      const titles = {
        success: 'Success',
        error: 'Error',
        warning: 'Warning',
        info: 'Information'
      };

      const finalTitle = title || titles[type] || 'Notification';
      const icon = icons[type] || 'ℹ️';

      const snackbar = document.createElement('div');
      snackbar.className = `snackbar snackbar-${type}`;
      snackbar.innerHTML = `
        <div class="snackbar-icon">${icon}</div>
        <div class="snackbar-content">
          <div class="snackbar-title">${finalTitle}</div>
          <div class="snackbar-message">${message}</div>
        </div>
        <button class="snackbar-close" aria-label="Close notification">&times;</button>
        <div class="snackbar-progress">
          <div class="snackbar-progress-bar" style="width: 100%;"></div>
        </div>
      `;

      container.appendChild(snackbar);

      requestAnimationFrame(() => {
        snackbar.classList.add('show');
      });

      const closeBtn = snackbar.querySelector('.snackbar-close');
      closeBtn.addEventListener('click', function() {
        removeSnackbar(snackbar);
      });

      let timeLeft = 5000;
      const interval = 50;
      const progressBar = snackbar.querySelector('.snackbar-progress-bar');
      const progressInterval = setInterval(() => {
        timeLeft -= interval;
        if (timeLeft <= 0) {
          clearInterval(progressInterval);
          removeSnackbar(snackbar);
        } else {
          const percentage = (timeLeft / 5000) * 100;
          progressBar.style.width = `${percentage}%`;
        }
      }, interval);

      snackbar.dataset.interval = progressInterval;
    }

    function removeSnackbar(snackbar) {
      if (!snackbar || snackbar.dataset.removing === 'true') return;
      snackbar.dataset.removing = 'true';

      if (snackbar.dataset.interval) {
        clearInterval(parseInt(snackbar.dataset.interval));
      }

      snackbar.classList.remove('show');
      snackbar.classList.add('hiding');

      setTimeout(() => {
        if (snackbar.parentNode) {
          snackbar.parentNode.removeChild(snackbar);
        }
      }, 400);
    }

    function showSuccess(message, title = 'Success') {
      showSnackbar(message, 'success', title);
    }

    function showError(message, title = 'Error') {
      showSnackbar(message, 'error', title);
    }

    function showWarning(message, title = 'Warning') {
      showSnackbar(message, 'warning', title);
    }

    function showInfo(message, title = 'Information') {
      showSnackbar(message, 'info', title);
    }

    // ========== STATUS OPTIONS ==========
    const STATUS_OPTIONS = [{
        value: 'Full Day',
        label: 'Full Day',
        class: 'full-day'
      },
      {
        value: 'Half Day',
        label: 'Half Day',
        class: 'half-day'
      },
      {
        value: 'Absent',
        label: 'Absent',
        class: 'absent'
      }
    ];

    function getStatusDisplay(status) {
      const option = STATUS_OPTIONS.find(s => s.value === status);
      return option || null;
    }

    function getStatusShort(status) {
      if (status === 'Full Day') return 'FD';
      if (status === 'Half Day') return 'HD';
      return 'A';
    }

    // ========== ATTENDANCE FUNCTIONS ==========

    function updateMonthYearDisplay() {
      const date = new Date(currentYear, currentMonth - 1, 1);
      const display = date.toLocaleString('default', {
        month: 'long',
        year: 'numeric'
      });
      monthYearDisplay.textContent = display;
      if (payrollMonthDisplay) {
        payrollMonthDisplay.textContent = display;
      }
    }

    function getEmployeeName(id) {
      const option = employeeFilter.querySelector(`option[value="${id}"]`);
      return option ? option.textContent : 'Unknown Employee';
    }

    function updateSummary(attendanceData) {
      let fullDay = 0,
        halfDay = 0,
        absent = 0;

      for (const date in attendanceData) {
        const status = attendanceData[date];
        if (status === 'Full Day') fullDay++;
        else if (status === 'Half Day') halfDay++;
        else if (status === 'Absent') absent++;
      }

      const total = fullDay + halfDay + absent;
      const present = fullDay + halfDay;

      fullDayCount.textContent = fullDay;
      halfDayCount.textContent = halfDay;
      absentCount.textContent = absent;
      totalDays.textContent = total;
      presentCount.textContent = present;
    }

    // Close all open dropdowns
    function closeAllDropdowns() {
      document.querySelectorAll('.status-dropdown.show').forEach(el => {
        el.classList.remove('show');
      });
    }

    // Toggle dropdown for a specific day
    function toggleDropdown(dayElement, event) {
      event.stopPropagation();
      closeAllDropdowns();

      const dropdown = dayElement.querySelector('.status-dropdown');
      if (dropdown) {
        dropdown.classList.toggle('show');
      }
    }

    async function loadAttendance() {
      if (!currentEmployeeId) {
        calendarGrid.innerHTML = `
          <div style="grid-column: 1 / -1; text-align: center; padding: 2rem 0;">
            <i class="bi bi-person fs-1 d-block mb-2 text-muted"></i>
            <p class="text-muted">Please select an employee to view attendance.</p>
          </div>
        `;
        updateSummary({});
        // Clear payroll table
        updatePayrollTable(null);
        return;
      }

      try {
        const url = `/payroll?employee_id=${currentEmployeeId}&month=${currentMonth}&year=${currentYear}`;
        const response = await fetch(url, {
          headers: {
            'Accept': 'application/json'
          }
        });

        if (!response.ok) {
          throw new Error('Failed to load attendance');
        }

        const result = await response.json();

        if (result.success) {
          // Store the payroll data for filtering
          latestPayrollData = result.payrollData || [];

          renderCalendar(result.attendance, result.month, result.year);
          updateSummary(result.attendance);
          updateMonthYearDisplay();
          employeeFilter.value = result.selectedEmployeeId;

          // Update week filter options (filtered by current month)
          updateWeekFilterOptions(latestPayrollData);

          // Update payroll table with current week filter
          updatePayrollTable(latestPayrollData);
        } else {
          showError(result.message || 'Failed to load attendance');
        }
      } catch (error) {
        console.error('Error loading attendance:', error);
        showError('An error occurred while loading attendance');
      }
    }

    function renderCalendar(attendanceData, month, year) {
      const daysInMonth = new Date(year, month, 0).getDate();
      const firstDayOfMonth = new Date(year, month - 1, 1).getDay(); // 0 = Sunday
      const today = new Date().toISOString().split('T')[0];

      // Build the grid
      let html = '';

      // Empty cells for days before the 1st
      for (let i = 0; i < firstDayOfMonth; i++) {
        html += `<div class="calendar-day empty"></div>`;
      }

      // Fill in the days
      for (let day = 1; day <= daysInMonth; day++) {
        const dateStr = `${year}-${String(month).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
        const dateObj = new Date(year, month - 1, day);
        const dayOfWeek = dateObj.getDay();
        const isToday = dateStr === today;
        const isWeekend = dayOfWeek === 0 || dayOfWeek === 6;
        const status = attendanceData[dateStr] || null;

        // Determine status class for coloring
        let statusClass = '';

        if (status === 'Full Day') {
          statusClass = 'status-full-day';
        } else if (status === 'Half Day') {
          statusClass = 'status-half-day';
        } else if (status === 'Absent') {
          statusClass = 'status-absent';
        }

        const todayClass = isToday ? 'today' : '';
        const weekendClass = isWeekend ? 'weekend' : '';

        html += `
          <div class="calendar-day ${todayClass} ${weekendClass} ${statusClass}" data-date="${dateStr}" data-status="${status || ''}">
            <span class="day-number">${day}</span>
            
            <!-- Status Dropdown -->
            <div class="status-dropdown" data-date="${dateStr}">
              ${STATUS_OPTIONS.map(opt => `
                <button class="dropdown-item ${status === opt.value ? 'active' : ''}" data-status="${opt.value}">
                  <span class="dot ${opt.class}"></span>
                  ${opt.label}
                </button>
              `).join('')}
            </div>
            
            <!-- Click area to toggle dropdown -->
            <div class="status-click-area" data-date="${dateStr}"></div>
          </div>
        `;
      }

      calendarGrid.innerHTML = html;

      // Attach event listeners for dropdown toggling
      document.querySelectorAll('.calendar-day:not(.empty)').forEach(dayElement => {
        const clickArea = dayElement.querySelector('.status-click-area');
        if (clickArea) {
          clickArea.addEventListener('click', function(e) {
            toggleDropdown(dayElement, e);
          });
        }

        // Dropdown item click - update status
        const dropdownItems = dayElement.querySelectorAll('.dropdown-item');
        dropdownItems.forEach(item => {
          item.addEventListener('click', function(e) {
            e.stopPropagation();
            const date = dayElement.dataset.date;
            const status = this.dataset.status;
            const employeeId = currentEmployeeId;

            // Close dropdown
            const dropdown = dayElement.querySelector('.status-dropdown');
            if (dropdown) dropdown.classList.remove('show');

            // Update attendance
            updateAttendance(employeeId, date, status, dayElement);
          });
        });
      });

      // Close dropdowns when clicking outside
      document.addEventListener('click', function(e) {
        if (!e.target.closest('.calendar-day')) {
          closeAllDropdowns();
        }
      });

      // Close dropdowns on escape key
      document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
          closeAllDropdowns();
        }
      });
    }

    async function updateAttendance(employeeId, date, status, dayElement) {
      try {
        const response = await fetch('/payroll/attendance-update', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
          },
          body: new URLSearchParams({
            employee_id: employeeId,
            date: date,
            status: status
          })
        });

        const result = await response.json();

        if (result.success) {
          // Update the UI for this specific day
          if (dayElement) {
            // Update the data attribute
            dayElement.dataset.status = status;

            // Remove all status classes
            dayElement.classList.remove('status-full-day', 'status-half-day', 'status-absent');

            // Determine status class
            let statusClass = '';

            if (status === 'Full Day') {
              statusClass = 'status-full-day';
            } else if (status === 'Half Day') {
              statusClass = 'status-half-day';
            } else if (status === 'Absent') {
              statusClass = 'status-absent';
            }

            // Add the new status class
            if (statusClass) {
              dayElement.classList.add(statusClass);
            }

            // Update dropdown items
            const dropdownItems = dayElement.querySelectorAll('.dropdown-item');
            dropdownItems.forEach(item => {
              item.classList.toggle('active', item.dataset.status === status);
            });
          }

          // Reload to update payroll data
          await loadAttendance();
        } else {
          showError(result.message || 'Failed to update attendance');
          await loadAttendance();
        }
      } catch (error) {
        console.error('Error updating attendance:', error);
        showError('An error occurred while updating attendance');
        await loadAttendance();
      }
    }

    // ========== PAYROLL TABLE UPDATE ==========
    function updateWeekFilterOptions(payrollData) {
      const weekFilterSelect = document.getElementById('weekFilter');
      if (!weekFilterSelect) return;

      // Keep the first option
      const firstOption = weekFilterSelect.querySelector('option[value=""]');
      weekFilterSelect.innerHTML = '';
      weekFilterSelect.appendChild(firstOption);

      if (!payrollData || payrollData.length === 0) {
        return;
      }

      // Get all weeks from payroll data
      const allWeeks = [];
      payrollData.forEach(data => {
        Object.keys(data.weekly).forEach(weekKey => {
          if (!allWeeks.includes(weekKey)) {
            allWeeks.push(weekKey);
          }
        });
      });
      allWeeks.sort();

      // Filter weeks to only show those that belong to the current month
      const currentMonthStr = String(currentMonth).padStart(2, '0');
      const currentYearStr = String(currentYear);
      const monthStart = `${currentYearStr}-${currentMonthStr}-01`;
      const monthEnd = `${currentYearStr}-${currentMonthStr}-${new Date(currentYear, currentMonth, 0).getDate()}`;

      const filteredWeeks = allWeeks.filter(weekKey => {
        let weekStart = '';
        let weekEnd = '';
        payrollData.forEach(data => {
          if (data.weekly[weekKey]) {
            weekStart = data.weekly[weekKey].week_start;
            weekEnd = data.weekly[weekKey].week_end;
          }
        });

        if (!weekStart) return false;

        // Check if the week start date falls within the current month
        const weekStartDate = new Date(weekStart);
        const weekStartMonth = weekStartDate.getMonth() + 1;
        const weekStartYear = weekStartDate.getFullYear();

        return weekStartMonth === currentMonth && weekStartYear === currentYear;
      });

      if (filteredWeeks.length === 0) {
        // No weeks in the current month
        return;
      }

      filteredWeeks.forEach(weekKey => {
        let weekStart = '';
        let weekEnd = '';
        payrollData.forEach(data => {
          if (data.weekly[weekKey]) {
            weekStart = data.weekly[weekKey].week_start;
            weekEnd = data.weekly[weekKey].week_end;
          }
        });
        if (weekStart) {
          const option = document.createElement('option');
          option.value = weekKey;
          const displayDate = new Date(weekStart).toLocaleDateString('en-US', {
              month: 'short',
              day: 'numeric'
            }) +
            ' - ' + new Date(weekEnd).toLocaleDateString('en-US', {
              month: 'short',
              day: 'numeric'
            });
          option.textContent = 'Week ' + weekKey + ': ' + displayDate;
          if (currentWeek == weekKey) {
            option.selected = true;
          }
          weekFilterSelect.appendChild(option);
        }
      });

      // If the previously selected week is not in the filtered list, reset to empty
      if (currentWeek && !filteredWeeks.includes(currentWeek)) {
        currentWeek = null;
        weekFilterSelect.value = '';
      }
    }

    function updatePayrollTable(payrollData) {
      const payrollTable = document.getElementById('payrollTable');
      if (!payrollTable) return;

      // If no payroll data, show empty state
      if (!payrollData || payrollData.length === 0) {
        const tbody = payrollTable.querySelector('tbody');
        if (tbody) {
          tbody.innerHTML = `
            <tr>
              <td colspan="6" class="text-center py-4 text-muted">
                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                No payroll data available for this month.
              </td>
            </tr>
          `;
        }
        // Update footer
        const tfoot = payrollTable.querySelector('tfoot');
        if (tfoot) {
          tfoot.innerHTML = `
            <tr>
              <td colspan="5" class="text-end"><strong>Total Payroll</strong></td>
              <td class="text-center grand-total">
                <strong class="text-success">₱0.00</strong>
              </td>
            </tr>
          `;
        }
        return;
      }

      // Get selected week
      const weekFilterSelect = document.getElementById('weekFilter');
      const selectedWeek = weekFilterSelect ? weekFilterSelect.value : null;

      // Update table body
      const tbody = payrollTable.querySelector('tbody');
      if (tbody) {
        let bodyHtml = '';

        if (!selectedWeek) {
          // Show all weeks combined (but only weeks that belong to current month)
          let hasData = false;
          payrollData.forEach(data => {
            let totalWeekly = 0;
            let weekCount = 0;

            // Only include weeks that belong to the current month
            Object.keys(data.weekly).forEach(weekKey => {
              const weekStart = data.weekly[weekKey].week_start;
              if (weekStart) {
                const weekStartDate = new Date(weekStart);
                const weekStartMonth = weekStartDate.getMonth() + 1;
                const weekStartYear = weekStartDate.getFullYear();

                if (weekStartMonth === currentMonth && weekStartYear === currentYear) {
                  totalWeekly += data.weekly[weekKey].total_share;
                  weekCount++;
                }
              }
            });

            if (weekCount > 0) {
              hasData = true;
              bodyHtml += `<tr>`;
              bodyHtml += `<td class="text-center employee-name"><strong>${escapeHtml(data.first_name)} ${escapeHtml(data.last_name)}</strong></td>`;
              bodyHtml += `<td class="text-center present-count">${data.present_days}</td>`;
              bodyHtml += `<td class="text-center half-day-count">${data.half_days}</td>`;
              bodyHtml += `<td class="text-center absent-count">${data.absent_days}</td>`;
              bodyHtml += `<td class="text-center"><span class="text-muted small">All Weeks</span></td>`;
              bodyHtml += `<td class="text-center total-amount"><strong class="text-primary">₱${totalWeekly.toFixed(2)}</strong></td>`;
              bodyHtml += `</tr>`;
            }
          });

          if (!hasData) {
            bodyHtml = `
              <tr>
                <td colspan="6" class="text-center py-4 text-muted">
                  <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                  No data available for the current month.
                </td>
              </tr>
            `;
          }
        } else {
          // Show selected week only
          let hasData = false;
          payrollData.forEach(data => {
            const weekData = data.weekly[selectedWeek] || null;
            if (!weekData) return;

            // Verify the week belongs to the current month
            const weekStart = weekData.week_start;
            if (weekStart) {
              const weekStartDate = new Date(weekStart);
              const weekStartMonth = weekStartDate.getMonth() + 1;
              const weekStartYear = weekStartDate.getFullYear();

              if (weekStartMonth !== currentMonth || weekStartYear !== currentYear) {
                return; // Skip this week if it doesn't belong to the current month
              }
            } else {
              return;
            }

            hasData = true;
            const weekStartDisplay = new Date(weekData.week_start).toLocaleDateString('en-US', {
              month: 'short',
              day: 'numeric'
            });
            const weekEndDisplay = new Date(weekData.week_end).toLocaleDateString('en-US', {
              month: 'short',
              day: 'numeric'
            });

            bodyHtml += `<tr>`;
            bodyHtml += `<td class="text-center employee-name"><strong>${escapeHtml(data.first_name)} ${escapeHtml(data.last_name)}</strong></td>`;
            bodyHtml += `<td class="text-center present-count">${data.present_days}</td>`;
            bodyHtml += `<td class="text-center half-day-count">${data.half_days}</td>`;
            bodyHtml += `<td class="text-center absent-count">${data.absent_days}</td>`;
            bodyHtml += `<td class="text-center"><span class="text-muted small">${weekStartDisplay} - ${weekEndDisplay}</span></td>`;
            bodyHtml += `<td class="text-center total-amount"><strong class="text-primary">₱${weekData.total_share.toFixed(2)}</strong></td>`;
            bodyHtml += `</tr>`;
          });

          if (!hasData) {
            bodyHtml = `
              <tr>
                <td colspan="6" class="text-center py-4 text-muted">
                  <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                  No data available for the selected week.
                </td>
              </tr>
            `;
          }
        }

        tbody.innerHTML = bodyHtml;
      }

      // Update table footer
      const tfoot = payrollTable.querySelector('tfoot');
      if (tfoot) {
        let grandTotal = 0;
        if (!selectedWeek) {
          payrollData.forEach(data => {
            Object.keys(data.weekly).forEach(weekKey => {
              const weekStart = data.weekly[weekKey].week_start;
              if (weekStart) {
                const weekStartDate = new Date(weekStart);
                const weekStartMonth = weekStartDate.getMonth() + 1;
                const weekStartYear = weekStartDate.getFullYear();

                if (weekStartMonth === currentMonth && weekStartYear === currentYear) {
                  grandTotal += data.weekly[weekKey].total_share;
                }
              }
            });
          });
        } else {
          payrollData.forEach(data => {
            if (data.weekly[selectedWeek]) {
              const weekStart = data.weekly[selectedWeek].week_start;
              if (weekStart) {
                const weekStartDate = new Date(weekStart);
                const weekStartMonth = weekStartDate.getMonth() + 1;
                const weekStartYear = weekStartDate.getFullYear();

                if (weekStartMonth === currentMonth && weekStartYear === currentYear) {
                  grandTotal += data.weekly[selectedWeek].total_share;
                }
              }
            }
          });
        }

        tfoot.innerHTML = `
          <tr>
            <td colspan="5" class="text-end"><strong>Total Payroll</strong></td>
            <td class="text-center grand-total">
              <strong class="text-success">₱${grandTotal.toFixed(2)}</strong>
            </td>
          </tr>
        `;
      }
    }

    // ========== EMPLOYEE CRUD ==========

    addEmployeeBtn.addEventListener('click', function() {
      addEmployeeForm.reset();
      addEmployeeModal.show();
    });

    saveEmployeeBtn.addEventListener('click', async function() {
      const firstName = document.getElementById('emp_first_name').value.trim();
      const lastName = document.getElementById('emp_last_name').value.trim();

      if (!firstName) {
        showError('First name is required');
        document.getElementById('emp_first_name').focus();
        return;
      }

      if (!lastName) {
        showError('Last name is required');
        document.getElementById('emp_last_name').focus();
        return;
      }

      saveEmployeeBtn.disabled = true;
      const originalHtml = saveEmployeeBtn.innerHTML;
      saveEmployeeBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Adding...';

      try {
        const response = await fetch('/payroll/employee-add', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
          },
          body: new URLSearchParams({
            first_name: firstName,
            last_name: lastName
          })
        });

        const result = await response.json();

        if (result.success) {
          showSuccess(result.message);

          const option = document.createElement('option');
          option.value = result.employee.id;
          option.textContent = `${result.employee.first_name} ${result.employee.last_name}`;
          employeeFilter.appendChild(option);

          employeeFilter.value = result.employee.id;
          currentEmployeeId = result.employee.id;

          addEmployeeModal.hide();
          await loadAttendance();
        } else {
          showError(result.message);
        }
      } catch (error) {
        console.error('Error adding employee:', error);
        showError('An error occurred while adding the employee');
      } finally {
        saveEmployeeBtn.disabled = false;
        saveEmployeeBtn.innerHTML = originalHtml;
      }
    });

    addEmployeeForm.addEventListener('keypress', function(e) {
      if (e.key === 'Enter') {
        e.preventDefault();
        saveEmployeeBtn.click();
      }
    });

    // ========== NAVIGATION ==========

    // Employee filter - auto load on change
    employeeFilter.addEventListener('change', function() {
      const val = parseInt(this.value);
      if (!isNaN(val) && val > 0) {
        currentEmployeeId = val;
        loadAttendance();
      } else {
        // If no employee selected, show empty state
        currentEmployeeId = null;
        loadAttendance();
      }
    });

    // Week filter - update table on change (no reload needed)
    weekFilter.addEventListener('change', function() {
      currentWeek = this.value || null;
      // Update the payroll table using the stored data
      updatePayrollTable(latestPayrollData);
    });

    prevMonthBtn.addEventListener('click', function() {
      if (currentMonth === 1) {
        currentMonth = 12;
        currentYear--;
      } else {
        currentMonth--;
      }
      currentWeek = null;
      weekFilter.value = '';
      loadAttendance();
    });

    nextMonthBtn.addEventListener('click', function() {
      if (currentMonth === 12) {
        currentMonth = 1;
        currentYear++;
      } else {
        currentMonth++;
      }
      currentWeek = null;
      weekFilter.value = '';
      loadAttendance();
    });

    todayBtn.addEventListener('click', function() {
      const now = new Date();
      currentMonth = now.getMonth() + 1;
      currentYear = now.getFullYear();
      currentWeek = null;
      weekFilter.value = '';
      loadAttendance();
    });

    // ========== UTILITY FUNCTIONS ==========
    function escapeHtml(text) {
      if (!text) return '';
      const div = document.createElement('div');
      div.textContent = text;
      return div.innerHTML;
    }

    // ========== KEYBOARD SHORTCUTS ==========

    document.addEventListener('keydown', function(e) {
      if (e.ctrlKey && e.key === 'ArrowLeft') {
        e.preventDefault();
        prevMonthBtn.click();
      }
      if (e.ctrlKey && e.key === 'ArrowRight') {
        e.preventDefault();
        nextMonthBtn.click();
      }
      if (e.ctrlKey && e.key === 't') {
        e.preventDefault();
        todayBtn.click();
      }
    });

    // ========== INITIAL LOAD ==========

    if (currentEmployeeId) {
      loadAttendance();
    } else {
      // Show empty state for payroll
      const payrollTable = document.getElementById('payrollTable');
      if (payrollTable) {
        const tbody = payrollTable.querySelector('tbody');
        if (tbody) {
          tbody.innerHTML = `
            <tr>
              <td colspan="6" class="text-center py-4 text-muted">
                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                Please select an employee to view payroll data.
              </td>
            </tr>
          `;
        }
      }
    }
  });
</script>