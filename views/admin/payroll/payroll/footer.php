<script>
  document.addEventListener('DOMContentLoaded', function() {
    // DOM Elements
    const payrollDateFrom = document.getElementById('payrollDateFrom');
    const payrollDateTo = document.getElementById('payrollDateTo');
    const applyPayrollDateBtn = document.getElementById('applyPayrollDateBtn');
    const resetPayrollDateBtn = document.getElementById('resetPayrollDateBtn');
    const payrollTable = document.getElementById('payrollTable');

    // Current state
    let latestPayrollData = null;
    let currentDateFrom = payrollDateFrom ? payrollDateFrom.value : null;
    let currentDateTo = payrollDateTo ? payrollDateTo.value : null;

    // ========== PAYROLL TABLE UPDATE ==========

    function updatePayrollTable(payrollData, dateFrom, dateTo) {
      const payrollTable = document.getElementById('payrollTable');
      if (!payrollTable) return;

      // Store latest data
      latestPayrollData = payrollData;

      // If no payroll data, show empty state
      if (!payrollData || payrollData.length === 0) {
        const tbody = payrollTable.querySelector('tbody');
        if (tbody) {
          tbody.innerHTML = `
            <tr>
              <td colspan="5" class="text-center py-4 text-muted">
                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                No payroll data available for the selected date range.
              </td>
            </tr>
          `;
        }
        // Update footer
        const tfoot = payrollTable.querySelector('tfoot');
        if (tfoot) {
          tfoot.innerHTML = `
            <tr>
              <td colspan="4" class="text-end"><strong>Total Payroll</strong></td>
              <td class="text-center grand-total">
                <strong class="text-success">₱0.00</strong>
              </td>
            </tr>
          `;
        }
        return;
      }

      // Calculate totals for each employee across all weeks
      const employeeTotals = [];
      let grandTotal = 0;

      payrollData.forEach(data => {
        let totalPayroll = 0;

        Object.keys(data.weekly).forEach(weekKey => {
          const week = data.weekly[weekKey];
          totalPayroll += week.total_share;
        });

        // Only include employees with payroll > 0 or with attendance
        if (totalPayroll > 0 || data.present_days > 0 || data.half_days > 0) {
          employeeTotals.push({
            employee: data,
            total: totalPayroll
          });
          grandTotal += totalPayroll;
        }
      });

      // Sort by total payroll (highest first)
      employeeTotals.sort((a, b) => b.total - a.total);

      // Update table body
      const tbody = payrollTable.querySelector('tbody');
      if (tbody) {
        if (employeeTotals.length === 0) {
          tbody.innerHTML = `
            <tr>
              <td colspan="5" class="text-center py-4 text-muted">
                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                No payroll data available for the selected date range.
              </td>
            </tr>
          `;
        } else {
          let bodyHtml = '';
          employeeTotals.forEach(item => {
            bodyHtml += `<tr>`;
            bodyHtml += `<td class="text-center employee-name"><strong>${escapeHtml(item.employee.first_name)} ${escapeHtml(item.employee.last_name)}</strong></td>`;
            bodyHtml += `<td class="text-center present-count">${item.employee.present_days}</td>`;
            bodyHtml += `<td class="text-center half-day-count">${item.employee.half_days}</td>`;
            bodyHtml += `<td class="text-center absent-count">${item.employee.absent_days}</td>`;
            bodyHtml += `<td class="text-center total-amount"><strong class="text-primary">₱${item.total.toFixed(2)}</strong></td>`;
            bodyHtml += `</tr>`;
          });
          tbody.innerHTML = bodyHtml;
        }
      }

      // Update table footer
      const tfoot = payrollTable.querySelector('tfoot');
      if (tfoot) {
        tfoot.innerHTML = `
          <tr>
            <td colspan="4" class="text-end"><strong>Total Payroll</strong></td>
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

    // ========== LOAD PAYROLL DATA ==========
    async function loadPayrollData(dateFrom, dateTo) {
      try {
        // Get current employee ID from attendance module
        let employeeId = null;
        const employeeFilter = document.getElementById('employeeFilter');
        if (employeeFilter) {
          employeeId = employeeFilter.value;
        }

        if (!employeeId) {
          updatePayrollTable(null);
          return;
        }

        // Build URL with date range parameters
        let url = `/payroll?employee_id=${employeeId}`;
        if (dateFrom) {
          url += `&date_from=${dateFrom}`;
        }
        if (dateTo) {
          url += `&date_to=${dateTo}`;
        }

        const response = await fetch(url, {
          headers: {
            'Accept': 'application/json'
          }
        });

        if (!response.ok) {
          throw new Error('Failed to load payroll data');
        }

        const result = await response.json();

        if (result.success) {
          latestPayrollData = result.payrollData || [];
          updatePayrollTable(latestPayrollData, dateFrom, dateTo);
        } else {
          if (typeof window.showSnackbar === 'function') {
            window.showSnackbar(result.message || 'Failed to load payroll data', 'error');
          }
        }
      } catch (error) {
        console.error('Error loading payroll data:', error);
        if (typeof window.showSnackbar === 'function') {
          window.showSnackbar('An error occurred while loading payroll data', 'error');
        }
      }
    }

    // ========== DATE RANGE EVENT HANDLERS ==========

    // Apply date range
    if (applyPayrollDateBtn) {
      applyPayrollDateBtn.addEventListener('click', function() {
        const dateFrom = payrollDateFrom ? payrollDateFrom.value : null;
        const dateTo = payrollDateTo ? payrollDateTo.value : null;

        if (dateFrom && dateTo && dateFrom > dateTo) {
          if (typeof window.showSnackbar === 'function') {
            window.showSnackbar('"From" date cannot be later than "To" date', 'error');
          }
          return;
        }

        currentDateFrom = dateFrom;
        currentDateTo = dateTo;
        loadPayrollData(dateFrom, dateTo);
      });
    }

    // Reset date range
    if (resetPayrollDateBtn) {
      resetPayrollDateBtn.addEventListener('click', function() {
        // Reset to current month's first day and today
        const now = new Date();
        const firstDay = new Date(now.getFullYear(), now.getMonth(), 1);

        if (payrollDateFrom) {
          payrollDateFrom.value = firstDay.toISOString().split('T')[0];
        }
        if (payrollDateTo) {
          payrollDateTo.value = now.toISOString().split('T')[0];
        }

        currentDateFrom = payrollDateFrom ? payrollDateFrom.value : null;
        currentDateTo = payrollDateTo ? payrollDateTo.value : null;
        loadPayrollData(currentDateFrom, currentDateTo);
      });
    }

    // Enter key support for date inputs
    if (payrollDateFrom) {
      payrollDateFrom.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
          e.preventDefault();
          if (applyPayrollDateBtn) applyPayrollDateBtn.click();
        }
      });
    }

    if (payrollDateTo) {
      payrollDateTo.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
          e.preventDefault();
          if (applyPayrollDateBtn) applyPayrollDateBtn.click();
        }
      });
    }

    // ========== EXPOSE FUNCTIONS GLOBALLY ==========
    window.updatePayrollTable = function(data) {
      updatePayrollTable(data, currentDateFrom, currentDateTo);
    };
    window.loadPayrollData = loadPayrollData;
    window.getLatestPayrollData = function() {
      return latestPayrollData;
    };

    // ========== INITIAL LOAD ==========
    // Check if we already have data from attendance
    if (typeof window.getLatestPayrollData === 'function') {
      const data = window.getLatestPayrollData();
      if (data) {
        latestPayrollData = data;
        updatePayrollTable(data, currentDateFrom, currentDateTo);
      } else {
        // Initial load with default dates
        loadPayrollData(currentDateFrom, currentDateTo);
      }
    } else {
      // Initial load with default dates
      loadPayrollData(currentDateFrom, currentDateTo);
    }

    // Listen for employee change from attendance module
    const employeeFilter = document.getElementById('employeeFilter');
    if (employeeFilter) {
      employeeFilter.addEventListener('change', function() {
        // Reload payroll data with current date range
        loadPayrollData(currentDateFrom, currentDateTo);
      });
    }

    // Listen for month change from attendance module
    // This will be triggered when navigation buttons are clicked in attendance
    const originalLoadAttendance = window.loadAttendance;
    if (originalLoadAttendance) {
      window.loadAttendance = function() {
        originalLoadAttendance.call(this);
        // After attendance loads, refresh payroll with current date range
        setTimeout(() => {
          loadPayrollData(currentDateFrom, currentDateTo);
        }, 100);
      };
    }
  });
</script>