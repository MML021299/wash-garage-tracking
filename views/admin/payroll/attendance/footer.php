<script>
  document.addEventListener('DOMContentLoaded', function() {
    // DOM Elements
    const employeeFilter = document.getElementById('employeeFilter');
    const prevMonthBtn = document.getElementById('prevMonthBtn');
    const nextMonthBtn = document.getElementById('nextMonthBtn');
    const todayBtn = document.getElementById('todayBtn');
    const monthYearDisplay = document.getElementById('monthYearDisplay');
    const calendarGrid = document.getElementById('calendarGrid');
    const fullDayCount = document.getElementById('fullDayCount');
    const halfDayCount = document.getElementById('halfDayCount');
    const absentCount = document.getElementById('absentCount');
    const presentCount = document.getElementById('presentCount');
    const totalDays = document.getElementById('totalDays');

    // Modal Elements
    let attendanceModal = null;
    const attendanceModalDateValue = document.getElementById('attendanceModalDateValue');
    const attendanceStatusOptions = document.getElementById('attendanceStatusOptions');

    // Current state
    let currentEmployeeId = <?= $selectedEmployeeId ?: 'null' ?>;
    let currentMonth = <?= $month ?>;
    let currentYear = <?= $year ?>;
    let pendingDate = null;
    let pendingDayElement = null;

    // Store the latest payroll data for filtering
    let latestPayrollData = null;

    // ========== SNACKBAR SYSTEM (Reused from other pages) ==========
    function showSnackbar(message, type = 'info', title = '') {
      let container = document.getElementById('snackbarContainer');
      if (!container) {
        container = document.createElement('div');
        container.id = 'snackbarContainer';
        container.className = 'snackbar-container';
        document.body.appendChild(container);
      }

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

    function updateMonthYearDisplay() {
      const date = new Date(currentYear, currentMonth - 1, 1);
      const display = date.toLocaleString('default', {
        month: 'long',
        year: 'numeric'
      });
      if (monthYearDisplay) monthYearDisplay.textContent = display;

      // Update payroll month display if it exists
      const payrollMonthDisplay = document.getElementById('payrollMonthDisplay');
      if (payrollMonthDisplay) {
        payrollMonthDisplay.textContent = display;
      }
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

      if (fullDayCount) fullDayCount.textContent = fullDay;
      if (halfDayCount) halfDayCount.textContent = halfDay;
      if (absentCount) absentCount.textContent = absent;
      if (totalDays) totalDays.textContent = total;
      if (presentCount) presentCount.textContent = present;
    }

    // ========== ATTENDANCE STATUS MODAL ==========

    function initializeModal() {
      const modalElement = document.getElementById('attendanceStatusModal');
      if (!modalElement) return;

      // Make sure modal is a direct child of body
      if (modalElement.parentElement !== document.body) {
        document.body.appendChild(modalElement);
      }

      attendanceModal = new bootstrap.Modal(modalElement, {
        backdrop: 'static',
        keyboard: true,
        focus: true
      });

      // Reset pending data when modal is hidden
      modalElement.addEventListener('hidden.bs.modal', function() {
        pendingDate = null;
        pendingDayElement = null;
      });
    }

    function openStatusModal(date, dayElement) {
      if (!attendanceModal) {
        initializeModal();
        if (!attendanceModal) return;
      }

      pendingDate = date;
      pendingDayElement = dayElement;

      // Format the date for display
      const dateObj = new Date(date + 'T00:00:00');
      const options = {
        weekday: 'long',
        year: 'numeric',
        month: 'long',
        day: 'numeric'
      };
      const formattedDate = dateObj.toLocaleDateString('en-US', options);
      if (attendanceModalDateValue) {
        attendanceModalDateValue.textContent = formattedDate;
      }

      // Get current status for this date
      const currentStatus = dayElement ? dayElement.dataset.status : null;

      // Update option buttons to show current selection
      const optionBtns = attendanceStatusOptions.querySelectorAll('.status-option-btn');
      optionBtns.forEach(btn => {
        const status = btn.dataset.status;
        btn.classList.toggle('active', status === currentStatus);
      });

      attendanceModal.show();
    }

    async function handleStatusSelection(status) {
      if (!pendingDate || !pendingDayElement) {
        if (attendanceModal) attendanceModal.hide();
        return;
      }

      // Get the employee name for the snackbar message
      let employeeName = '';
      const employeeFilter = document.getElementById('employeeFilter');
      if (employeeFilter) {
        const selectedOption = employeeFilter.options[employeeFilter.selectedIndex];
        if (selectedOption) {
          employeeName = selectedOption.textContent.trim();
        }
      }

      // Update attendance
      await updateAttendance(currentEmployeeId, pendingDate, status, pendingDayElement, employeeName);

      // Close modal
      if (attendanceModal) attendanceModal.hide();

      // Clear pending data
      pendingDate = null;
      pendingDayElement = null;
    }

    // ========== MODAL EVENT LISTENERS ==========

    // Status option buttons
    if (attendanceStatusOptions) {
      attendanceStatusOptions.addEventListener('click', function(e) {
        const btn = e.target.closest('.status-option-btn');
        if (!btn) return;

        const status = btn.dataset.status;
        handleStatusSelection(status);
      });

      // Keyboard shortcut: Enter to confirm selection
      attendanceStatusOptions.addEventListener('keydown', function(e) {
        if (e.key === 'Enter') {
          const activeBtn = this.querySelector('.status-option-btn.active');
          if (activeBtn) {
            e.preventDefault();
            const status = activeBtn.dataset.status;
            handleStatusSelection(status);
          }
        }
      });
    }

    // Close modal on escape
    document.addEventListener('keydown', function(e) {
      if (e.key === 'Escape' && attendanceModal && attendanceModal._isShown) {
        attendanceModal.hide();
        pendingDate = null;
        pendingDayElement = null;
      }
    });

    async function loadAttendance() {
      if (!currentEmployeeId) {
        if (calendarGrid) {
          calendarGrid.innerHTML = `
            <div style="grid-column: 1 / -1; text-align: center; padding: 2rem 0;">
              <i class="bi bi-person fs-1 d-block mb-2 text-muted"></i>
              <p class="text-muted">Please select an employee to view attendance.</p>
            </div>
          `;
        }
        updateSummary({});
        // Clear payroll table
        if (typeof window.updatePayrollTable === 'function') {
          window.updatePayrollTable(null);
        }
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
          if (employeeFilter) employeeFilter.value = result.selectedEmployeeId;

          // Update week filter options (filtered by current month)
          if (typeof window.updateWeekFilterOptions === 'function') {
            window.updateWeekFilterOptions(latestPayrollData);
          }

          // Update payroll table with current week filter
          if (typeof window.updatePayrollTable === 'function') {
            window.updatePayrollTable(latestPayrollData);
          }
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
            <!-- Click area to open modal - covers the entire day including the number -->
            <div class="status-click-area" data-date="${dateStr}"></div>
          </div>
        `;
      }

      if (calendarGrid) {
        calendarGrid.innerHTML = html;
      }

      // Attach event listeners for opening the modal - using the day element itself
      document.querySelectorAll('.calendar-day:not(.empty)').forEach(dayElement => {
        // Click on the day element itself opens the modal
        dayElement.addEventListener('click', function(e) {
          // Prevent opening if clicking on the modal or if it's already open
          if (e.target.closest('.modal')) return;

          const date = this.dataset.date;
          if (date) {
            openStatusModal(date, this);
          }
        });
      });
    }

    async function updateAttendance(employeeId, date, status, dayElement, employeeName) {
      try {
        const response = await fetch('/payroll/attendance-update', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
          },
          body: new URLSearchParams({
            employee_id: employeeId,
            date: date,
            status: status || '' // Send empty string if no status
          })
        });

        const result = await response.json();

        if (result.success) {
          // Update the UI for this specific day
          if (dayElement) {
            // Update the data attribute
            dayElement.dataset.status = status || '';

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
          }

          // Show success snackbar
          const dateDisplay = new Date(date + 'T00:00:00').toLocaleDateString('en-US', {
            month: 'short',
            day: 'numeric',
            year: 'numeric'
          });

          showSuccess(`${employeeName || 'Employee'}: ${status} on ${dateDisplay}`);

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

    // ========== NAVIGATION ==========

    // Employee filter - auto load on change
    if (employeeFilter) {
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
    }

    if (prevMonthBtn) {
      prevMonthBtn.addEventListener('click', function() {
        if (currentMonth === 1) {
          currentMonth = 12;
          currentYear--;
        } else {
          currentMonth--;
        }
        const weekFilter = document.getElementById('weekFilter');
        if (weekFilter) weekFilter.value = '';
        if (typeof window.currentWeek !== 'undefined') {
          window.currentWeek = null;
        }
        loadAttendance();
      });
    }

    if (nextMonthBtn) {
      nextMonthBtn.addEventListener('click', function() {
        if (currentMonth === 12) {
          currentMonth = 1;
          currentYear++;
        } else {
          currentMonth++;
        }
        const weekFilter = document.getElementById('weekFilter');
        if (weekFilter) weekFilter.value = '';
        if (typeof window.currentWeek !== 'undefined') {
          window.currentWeek = null;
        }
        loadAttendance();
      });
    }

    if (todayBtn) {
      todayBtn.addEventListener('click', function() {
        const now = new Date();
        currentMonth = now.getMonth() + 1;
        currentYear = now.getFullYear();
        const weekFilter = document.getElementById('weekFilter');
        if (weekFilter) weekFilter.value = '';
        if (typeof window.currentWeek !== 'undefined') {
          window.currentWeek = null;
        }
        loadAttendance();
      });
    }

    // ========== KEYBOARD SHORTCUTS ==========

    document.addEventListener('keydown', function(e) {
      if (e.ctrlKey && e.key === 'ArrowLeft') {
        e.preventDefault();
        if (prevMonthBtn) prevMonthBtn.click();
      }
      if (e.ctrlKey && e.key === 'ArrowRight') {
        e.preventDefault();
        if (nextMonthBtn) nextMonthBtn.click();
      }
      if (e.ctrlKey && e.key === 't') {
        e.preventDefault();
        if (todayBtn) todayBtn.click();
      }
    });

    // ========== EXPOSE FUNCTIONS GLOBALLY ==========
    window.loadAttendance = loadAttendance;
    window.updateCurrentEmployee = function(id) {
      currentEmployeeId = id;
      loadAttendance();
    };
    window.getCurrentMonth = function() {
      return currentMonth;
    };
    window.getCurrentYear = function() {
      return currentYear;
    };
    window.getLatestPayrollData = function() {
      return latestPayrollData;
    };
    window.showSnackbar = showSnackbar;
    window.showSuccess = showSuccess;
    window.showError = showError;
    window.showWarning = showWarning;
    window.showInfo = showInfo;

    // ========== INITIALIZE ==========
    initializeModal();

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