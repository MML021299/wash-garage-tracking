<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    // Initialize sidebar state
    if (window.innerWidth < 768 && typeof window.toggleSidebar === 'function') {
      window.toggleSidebar(false);
    }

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

    window.showSnackbar = showSnackbar;
    window.removeSnackbar = removeSnackbar;

    // ========== ADD EMPLOYEE MODAL ==========
    const addEmployeeModal = new bootstrap.Modal(document.getElementById('addEmployeeModal'), {
      backdrop: 'static',
      keyboard: true,
      focus: true
    });
    const addEmployeeBtn = document.getElementById('addEmployeeBtn');
    const saveEmployeeBtn = document.getElementById('saveEmployeeBtn');
    const addEmployeeForm = document.getElementById('addEmployeeForm');

    addEmployeeBtn.addEventListener('click', function() {
      addEmployeeForm.reset();
      addEmployeeModal.show();
    });

    saveEmployeeBtn.addEventListener('click', async function() {
      const firstName = document.getElementById('emp_first_name').value.trim();
      const lastName = document.getElementById('emp_last_name').value.trim();

      if (!firstName) {
        showSnackbar('First name is required', 'error');
        document.getElementById('emp_first_name').focus();
        return;
      }

      if (!lastName) {
        showSnackbar('Last name is required', 'error');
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
          showSnackbar(result.message, 'success');

          // Add to employee filter dropdown
          const employeeFilter = document.getElementById('employeeFilter');
          if (employeeFilter) {
            const option = document.createElement('option');
            option.value = result.employee.id;
            option.textContent = `${result.employee.first_name} ${result.employee.last_name}`;
            employeeFilter.appendChild(option);
            employeeFilter.value = result.employee.id;
          }

          // Update current employee ID and reload
          if (typeof window.updateCurrentEmployee === 'function') {
            window.updateCurrentEmployee(result.employee.id);
          }

          addEmployeeModal.hide();

          // Reload attendance if function exists
          if (typeof window.loadAttendance === 'function') {
            window.loadAttendance();
          }
        } else {
          showSnackbar(result.message, 'error');
        }
      } catch (error) {
        console.error('Error adding employee:', error);
        showSnackbar('An error occurred while adding the employee', 'error');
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

    // Initialize - check if attendance load is needed
    const employeeFilter = document.getElementById('employeeFilter');
    if (employeeFilter && employeeFilter.value && typeof window.loadAttendance === 'function') {
      window.loadAttendance();
    }
  });
</script>