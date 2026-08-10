<script>
  document.addEventListener('DOMContentLoaded', function() {
    // DOM Elements
    const weekFilter = document.getElementById('weekFilter');
    const payrollTable = document.getElementById('payrollTable');

    // Current state
    let currentWeek = <?= isset($_GET['week']) ? json_encode($_GET['week']) : 'null' ?>;
    let latestPayrollData = null;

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

      // Get current month and year from attendance module
      let currentMonth = <?= $month ?>;
      let currentYear = <?= $year ?>;

      // Try to get from global functions if available
      if (typeof window.getCurrentMonth === 'function') {
        currentMonth = window.getCurrentMonth();
      }
      if (typeof window.getCurrentYear === 'function') {
        currentYear = window.getCurrentYear();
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
      const filteredWeeks = allWeeks.filter(weekKey => {
        let weekStart = '';
        payrollData.forEach(data => {
          if (data.weekly[weekKey]) {
            weekStart = data.weekly[weekKey].week_start;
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

      // Store latest data
      latestPayrollData = payrollData;

      // Get current month and year
      let currentMonth = <?= $month ?>;
      let currentYear = <?= $year ?>;

      if (typeof window.getCurrentMonth === 'function') {
        currentMonth = window.getCurrentMonth();
      }
      if (typeof window.getCurrentYear === 'function') {
        currentYear = window.getCurrentYear();
      }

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

    // ========== UTILITY FUNCTIONS ==========
    function escapeHtml(text) {
      if (!text) return '';
      const div = document.createElement('div');
      div.textContent = text;
      return div.innerHTML;
    }

    // ========== WEEK FILTER EVENT ==========
    if (weekFilter) {
      weekFilter.addEventListener('change', function() {
        currentWeek = this.value || null;
        // Update the payroll table using the stored data
        if (latestPayrollData) {
          updatePayrollTable(latestPayrollData);
        }
      });
    }

    // ========== EXPOSE FUNCTIONS GLOBALLY ==========
    window.updatePayrollTable = updatePayrollTable;
    window.updateWeekFilterOptions = updateWeekFilterOptions;
    window.currentWeek = currentWeek;

    // ========== INITIAL LOAD ==========
    // Check if we already have data from attendance
    if (typeof window.getLatestPayrollData === 'function') {
      const data = window.getLatestPayrollData();
      if (data) {
        latestPayrollData = data;
        updateWeekFilterOptions(data);
        updatePayrollTable(data);
      }
    }
  });
</script>