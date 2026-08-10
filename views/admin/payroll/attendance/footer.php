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

    // Current state
    let currentEmployeeId = <?= $selectedEmployeeId ?: 'null' ?>;
    let currentMonth = <?= $month ?>;
    let currentYear = <?= $year ?>;

    // Store the latest payroll data for filtering
    let latestPayrollData = null;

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
          if (typeof window.showSnackbar === 'function') {
            window.showSnackbar(result.message || 'Failed to load attendance', 'error');
          }
        }
      } catch (error) {
        console.error('Error loading attendance:', error);
        if (typeof window.showSnackbar === 'function') {
          window.showSnackbar('An error occurred while loading attendance', 'error');
        }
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

      if (calendarGrid) {
        calendarGrid.innerHTML = html;
      }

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
          if (typeof window.showSnackbar === 'function') {
            window.showSnackbar(result.message || 'Failed to update attendance', 'error');
          }
          await loadAttendance();
        }
      } catch (error) {
        console.error('Error updating attendance:', error);
        if (typeof window.showSnackbar === 'function') {
          window.showSnackbar('An error occurred while updating attendance', 'error');
        }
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