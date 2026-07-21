<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    // Initialize sidebar state - ensure it's closed on mobile
    if (window.innerWidth < 768 && typeof window.toggleSidebar === 'function') {
      window.toggleSidebar(false);
    }

    // DOM Elements
    const modal = new bootstrap.Modal(document.getElementById('transactionModal'), {
      backdrop: 'static',
      keyboard: true,
      focus: true
    });
    const form = document.getElementById('transactionForm');
    const saveBtn = document.getElementById('saveTransactionBtn');
    const createBtn = document.getElementById('createTransactionBtn');
    const transactionId = document.getElementById('transactionId');
    const modalTitle = document.getElementById('transactionModalLabel');
    const modalElement = document.getElementById('transactionModal');
    const tableBody = document.querySelector('#transactionsTable tbody');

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

      let isPaused = false;
      snackbar.addEventListener('mouseenter', function() {
        isPaused = true;
      });
      snackbar.addEventListener('mouseleave', function() {
        isPaused = false;
      });

      const checkPause = setInterval(() => {
        if (isPaused) {
          return;
        }
      }, 100);

      snackbar.dataset.interval = progressInterval;
      snackbar.dataset.pauseInterval = checkPause;

      return snackbar;
    }

    function removeSnackbar(snackbar) {
      if (!snackbar || snackbar.dataset.removing === 'true') return;
      snackbar.dataset.removing = 'true';

      if (snackbar.dataset.interval) {
        clearInterval(parseInt(snackbar.dataset.interval));
      }
      if (snackbar.dataset.pauseInterval) {
        clearInterval(parseInt(snackbar.dataset.pauseInterval));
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

    // ========== TABLE MANAGEMENT FUNCTIONS ==========

    // Format date for display
    function formatDateForDisplay(dateStr) {
      if (!dateStr) return '-';
      const d = new Date(dateStr);
      return d.toLocaleDateString('en-US', {
        month: 'short',
        day: '2-digit',
        year: 'numeric'
      });
    }

    // Get status badge HTML
    function getStatusBadge(status) {
      const statusClass = status.toLowerCase().replace(' ', '-');
      return `<span class="badge status-badge status-${statusClass}">${status}</span>`;
    }

    // Escape HTML to prevent XSS
    function escapeHtml(text) {
      if (!text) return '';
      const div = document.createElement('div');
      div.textContent = text;
      return div.innerHTML;
    }

    // Add a new row to the table
    function addTransactionRow(transaction) {
      // Remove "No transactions" message if it exists
      const emptyRow = tableBody.querySelector('tr td[colspan="10"]');
      if (emptyRow) {
        tableBody.innerHTML = '';
      }

      // Get current row count for numbering
      const rowCount = tableBody.querySelectorAll('tr').length;

      const row = document.createElement('tr');
      row.dataset.id = transaction.id;
      row.style.opacity = '0';
      row.style.transform = 'translateY(-20px)';
      row.style.transition = 'all 0.3s ease';

      row.innerHTML = `
        <td>${rowCount + 1}</td>
        <td>${escapeHtml(transaction.service)}</td>
        <td>₱${escapeHtml(transaction.amount)}</td>
        <td>${escapeHtml(transaction.bay)}</td>
        <td>${escapeHtml(transaction.car_model)}</td>
        <td>${escapeHtml(transaction.date)}</td>
        <td>${escapeHtml(transaction.time_in)}</td>
        <td>${escapeHtml(transaction.time_completed || '-')}</td>
        <td>${getStatusBadge(transaction.status)}</td>
        <td>
          <div class="btn-group btn-group-sm" role="group">
            <button class="btn btn-outline-primary edit-transaction" data-id="${transaction.id}" title="Edit">
              <i class="bi bi-pencil"></i>
            </button>
            <button class="btn btn-outline-danger delete-transaction" data-id="${transaction.id}" title="Delete">
              <i class="bi bi-trash"></i>
            </button>
          </div>
        </td>
      `;

      // Add event listeners to the new buttons
      row.querySelector('.edit-transaction').addEventListener('click', function() {
        const id = this.dataset.id;
        editTransaction(id);
      });

      row.querySelector('.delete-transaction').addEventListener('click', function() {
        const id = this.dataset.id;
        deleteTransaction(id);
      });

      // Append row and trigger animation
      tableBody.appendChild(row);

      // Trigger reflow for animation
      void row.offsetHeight;
      row.style.opacity = '1';
      row.style.transform = 'translateY(0)';

      return row;
    }

    // Update an existing row
    function updateTransactionRow(transaction) {
      const existingRow = document.querySelector(`tr[data-id="${transaction.id}"]`);
      if (existingRow) {
        const cells = existingRow.querySelectorAll('td');
        if (cells.length >= 9) {
          cells[1].textContent = transaction.service;
          cells[2].textContent = `₱${transaction.amount}`;
          cells[3].textContent = transaction.bay;
          cells[4].textContent = transaction.car_model;
          cells[5].textContent = transaction.date;
          cells[6].textContent = transaction.time_in;
          cells[7].textContent = transaction.time_completed || '-';
          cells[8].innerHTML = getStatusBadge(transaction.status);

          // Highlight the updated row
          existingRow.style.transition = 'all 0.3s ease';
          existingRow.style.backgroundColor = '#d4edda';
          setTimeout(() => {
            existingRow.style.backgroundColor = '';
          }, 2000);
        }
        return true;
      }
      return false;
    }

    // Delete a row
    function deleteTransactionRow(id) {
      const row = document.querySelector(`tr[data-id="${id}"]`);
      if (row) {
        row.style.transition = 'all 0.3s ease';
        row.style.opacity = '0';
        row.style.transform = 'translateX(-20px)';
        setTimeout(() => {
          row.remove();
          updateRowNumbers();

          // Check if table is empty
          if (tableBody.querySelectorAll('tr').length === 0) {
            tableBody.innerHTML = `
              <tr>
                <td colspan="10" class="text-center py-4 text-muted">
                  <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                  No transactions found. Click "Create Transaction" to add one.
                </td>
              </tr>
            `;
          }
        }, 300);
        return true;
      }
      return false;
    }

    // Update row numbers after deletion
    function updateRowNumbers() {
      const rows = tableBody.querySelectorAll('tr');
      rows.forEach((row, index) => {
        const cells = row.querySelectorAll('td');
        if (cells.length > 0 && !cells[0].getAttribute('colspan')) {
          cells[0].textContent = index + 1;
        }
      });
    }

    // ========== FORM FUNCTIONS ==========

    // Format date for input
    function formatDateForInput(dateStr) {
      if (!dateStr) return '';
      const d = new Date(dateStr);
      return d.toISOString().split('T')[0];
    }

    // Format time for input (from 12h to 24h)
    function formatTimeForInput(timeStr) {
      if (!timeStr || timeStr === '-') return '';
      const match = timeStr.match(/(\d+):(\d+)\s*(AM|PM)/i);
      if (match) {
        let hours = parseInt(match[1]);
        const minutes = match[2];
        const period = match[3].toUpperCase();
        if (period === 'PM' && hours !== 12) hours += 12;
        if (period === 'AM' && hours === 12) hours = 0;
        return `${String(hours).padStart(2, '0')}:${minutes}`;
      }
      return timeStr;
    }

    // Reset form
    function resetForm() {
      form.reset();
      transactionId.value = '';
      document.getElementById('service').value = '';
      document.getElementById('amount').value = '';
      document.getElementById('bay').value = '';
      document.getElementById('car_model').value = '';
      document.getElementById('date').value = '';
      document.getElementById('time_in').value = '';
      document.getElementById('time_completed').value = '';
      document.getElementById('status').value = '';

      const today = new Date();
      document.getElementById('date').value = today.toISOString().split('T')[0];

      const now = new Date();
      const hours = String(now.getHours()).padStart(2, '0');
      const minutes = String(now.getMinutes()).padStart(2, '0');
      document.getElementById('time_in').value = `${hours}:${minutes}`;

      document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
      document.querySelectorAll('.invalid-feedback').forEach(el => el.remove());
    }

    // Populate form for editing
    function populateForm(transaction) {
      transactionId.value = transaction.id;
      document.getElementById('service').value = transaction.service;
      document.getElementById('amount').value = transaction.amount.replace('₱', '').trim();
      document.getElementById('bay').value = transaction.bay;
      document.getElementById('car_model').value = transaction.car_model;
      document.getElementById('date').value = formatDateForInput(transaction.date);
      document.getElementById('time_in').value = formatTimeForInput(transaction.time_in);
      document.getElementById('time_completed').value = formatTimeForInput(transaction.time_completed);
      document.getElementById('status').value = transaction.status;
    }

    // ========== CRUD OPERATIONS ==========

    // Save transaction (Create or Update)
    async function saveTransaction() {
      const formData = new FormData(form);
      const data = Object.fromEntries(formData);

      // Validate required fields
      const required = ['service', 'amount', 'bay', 'car_model', 'date', 'time_in', 'status'];
      for (const field of required) {
        if (!data[field] || data[field].trim() === '') {
          showError(`${field.replace('_', ' ').toUpperCase()} is required`);
          return;
        }
      }

      if (parseFloat(data.amount) < 0) {
        showError('Amount must be greater than or equal to 0');
        return;
      }

      const isEdit = data.id && data.id !== '';
      const url = isEdit ? '/transactions/update' : '/transactions/create';

      saveBtn.disabled = true;
      saveBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Saving...';

      try {
        const response = await fetch(url, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
          },
          body: new URLSearchParams(data)
        });

        const result = await response.json();

        if (result.success) {
          showSuccess(result.message);

          if (isEdit) {
            // Update existing row
            if (result.transaction) {
              updateTransactionRow(result.transaction);
            }
          } else {
            // Add new row
            if (result.transaction) {
              addTransactionRow(result.transaction);
            } else {
              // If no transaction data in response, reload as fallback
              window.location.reload();
            }
          }

          modal.hide();
        } else {
          showError(result.message);
        }
      } catch (error) {
        showError('An error occurred while saving. Please try again.');
        console.error('Error:', error);
      } finally {
        saveBtn.disabled = false;
        saveBtn.innerHTML = '<i class="bi bi-save me-1"></i> Save Transaction';
      }
    }

    // Edit transaction
    async function editTransaction(id) {
      try {
        // Try to get data from existing row first
        const row = document.querySelector(`tr[data-id="${id}"]`);
        if (row) {
          const cells = row.querySelectorAll('td');
          const transaction = {
            id: id,
            service: cells[1].textContent.trim(),
            amount: cells[2].textContent.trim(),
            bay: cells[3].textContent.trim(),
            car_model: cells[4].textContent.trim(),
            date: cells[5].textContent.trim(),
            time_in: cells[6].textContent.trim(),
            time_completed: cells[7].textContent.trim(),
            status: cells[8].textContent.trim()
          };
          populateForm(transaction);
          modalTitle.textContent = 'Edit Transaction';
          modal.show();
        } else {
          showError('Transaction not found');
        }
      } catch (error) {
        showError('Error loading transaction data');
        console.error('Error:', error);
      }
    }

    // Delete transaction
    async function deleteTransaction(id) {
      if (!confirm('Are you sure you want to delete this transaction?')) {
        return;
      }

      try {
        const response = await fetch('/transactions/delete', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
          },
          body: new URLSearchParams({
            id: id
          })
        });

        const result = await response.json();

        if (result.success) {
          showSuccess(result.message);
          deleteTransactionRow(id);
        } else {
          showError(result.message);
        }
      } catch (error) {
        showError('An error occurred while deleting. Please try again.');
        console.error('Error:', error);
      }
    }

    // ========== EVENT LISTENERS ==========

    createBtn.addEventListener('click', function() {
      resetForm();
      modalTitle.textContent = 'Create Transaction';
      modal.show();
    });

    saveBtn.addEventListener('click', saveTransaction);

    // Edit buttons (initial load)
    document.querySelectorAll('.edit-transaction').forEach(btn => {
      btn.addEventListener('click', function() {
        const id = this.dataset.id;
        editTransaction(id);
      });
    });

    // Delete buttons (initial load)
    document.querySelectorAll('.delete-transaction').forEach(btn => {
      btn.addEventListener('click', function() {
        const id = this.dataset.id;
        deleteTransaction(id);
      });
    });

    // Enter key to submit form
    form.addEventListener('keypress', function(e) {
      if (e.key === 'Enter') {
        e.preventDefault();
        saveTransaction();
      }
    });

    // Reset form when modal is hidden
    modalElement.addEventListener('hidden.bs.modal', function() {
      resetForm();
    });

    // Modal animation setup
    modalElement.addEventListener('show.bs.modal', function() {
      modalElement.querySelector('.modal-content').style.opacity = '0';
      void modalElement.querySelector('.modal-content').offsetHeight;
    });

    modalElement.addEventListener('shown.bs.modal', function() {
      modalElement.querySelector('.modal-content').style.opacity = '';
    });
  });
</script>

</html>