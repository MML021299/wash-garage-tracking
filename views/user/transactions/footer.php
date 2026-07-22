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

    // Filter Modal Elements
    const filterModalElement = document.getElementById('filterModal');
    const filterModal = new bootstrap.Modal(filterModalElement, {
      backdrop: 'static',
      keyboard: true,
      focus: true
    });
    const filterBtn = document.getElementById('filterBtn');
    const applyFiltersBtn = document.getElementById('applyFiltersBtn');
    const clearFiltersBtn = document.getElementById('clearFiltersBtn');
    const filterForm = document.getElementById('filterForm');

    // Service related elements
    const serviceSelect = document.getElementById('service');
    const newServiceContainer = document.getElementById('newServiceInputContainer');
    const newServiceInput = document.getElementById('newServiceInput');
    const addServiceBtn = document.getElementById('addServiceBtn');
    const cancelServiceBtn = document.getElementById('cancelServiceBtn');
    const deleteServiceBtn = document.getElementById('deleteServiceBtn');

    // Car Model related elements
    const carSelect = document.getElementById('car_model');
    const newCarContainer = document.getElementById('newCarInputContainer');
    const newCarInput = document.getElementById('newCarInput');
    const addCarBtn = document.getElementById('addCarBtn');
    const cancelCarBtn = document.getElementById('cancelCarBtn');
    const deleteCarBtn = document.getElementById('deleteCarBtn');

    // Status and completion fields
    const statusSelect = document.getElementById('status');
    const dateCompletedInput = document.getElementById('date_completed');
    const timeCompletedInput = document.getElementById('time_completed');

    // ========== DELETE TRANSACTION MODAL ==========
    const deleteModalElement = document.getElementById('deleteModal');
    const deleteModal = new bootstrap.Modal(deleteModalElement, {
      backdrop: 'static',
      keyboard: true,
      focus: true
    });
    const deleteModalMessage = document.getElementById('deleteModalMessage');
    const deleteModalDetails = document.getElementById('deleteModalDetails');
    const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');
    let pendingDeleteId = null;

    // ========== FILTER FUNCTIONALITY ==========

    // Current filter values
    let currentFilters = {};

    // Open filter modal
    filterBtn.addEventListener('click', function() {
      filterModal.show();
    });

    // Apply filters
    applyFiltersBtn.addEventListener('click', function() {
      const formData = new FormData(filterForm);
      const filters = Object.fromEntries(formData);

      // Remove empty values
      Object.keys(filters).forEach(key => {
        if (filters[key] === '' || filters[key] === null || filters[key] === undefined) {
          delete filters[key];
        }
      });

      currentFilters = filters;
      applyFilter(filters);
      filterModal.hide();
    });

    // Clear filters
    clearFiltersBtn.addEventListener('click', function() {
      filterForm.reset();
      // Also clear any hidden or additional filter inputs
      document.querySelectorAll('#filterForm input, #filterForm select').forEach(el => {
        if (el.type !== 'submit' && el.type !== 'button') {
          el.value = '';
        }
      });
      currentFilters = {};
      applyFilter({});
      filterModal.hide();
      showInfo('Filters cleared');
    });

    // Reset filter form when modal is hidden
    filterModalElement.addEventListener('hidden.bs.modal', function() {
      // Don't reset automatically - keep the values
    });

    // Apply filter to table
    async function applyFilter(filters) {
      try {
        // Show loading state
        const rows = tableBody.querySelectorAll('tr');
        const loadingRow = document.createElement('tr');
        loadingRow.id = 'loadingRow';
        loadingRow.innerHTML = `
          <td colspan="12" class="text-center py-4">
            <div class="spinner-border text-primary" role="status">
              <span class="visually-hidden">Loading...</span>
            </div>
            <p class="mt-2 text-muted">Filtering transactions...</p>
          </td>
        `;

        // Remove existing loading row if any
        const existingLoading = document.getElementById('loadingRow');
        if (existingLoading) existingLoading.remove();

        // Add loading row
        tableBody.appendChild(loadingRow);

        // Build query string
        const params = new URLSearchParams();
        Object.keys(filters).forEach(key => {
          if (filters[key] !== '' && filters[key] !== null && filters[key] !== undefined) {
            params.append(key, filters[key]);
          }
        });

        const url = `/transactions/filter?${params.toString()}`;
        const response = await fetch(url);

        if (!response.ok) {
          throw new Error('Failed to fetch filtered transactions');
        }

        const result = await response.json();

        // Remove loading row
        const loadingRowElement = document.getElementById('loadingRow');
        if (loadingRowElement) loadingRowElement.remove();

        if (result.success) {
          updateTable(result.transactions);
          const count = result.transactions.length;
          showInfo(`Found ${count} transaction${count !== 1 ? 's' : ''}`);
        } else {
          showError(result.message || 'Failed to apply filters');
        }
      } catch (error) {
        console.error('Error applying filters:', error);
        const loadingRowElement = document.getElementById('loadingRow');
        if (loadingRowElement) loadingRowElement.remove();
        showError('An error occurred while applying filters');
      }
    }

    // Update table with filtered data
    function updateTable(transactions) {
      // Clear table body
      tableBody.innerHTML = '';

      if (!transactions || transactions.length === 0) {
        tableBody.innerHTML = `
          <tr>
            <td colspan="12" class="text-center py-4 text-muted">
              <i class="bi bi-inbox fs-1 d-block mb-2"></i>
              No transactions found matching the filters.
            </td>
          </tr>
        `;
        return;
      }

      // Add rows
      transactions.forEach((transaction, index) => {
        const row = document.createElement('tr');
        row.dataset.id = transaction.id;
        row.style.opacity = '0';
        row.style.transform = 'translateY(-20px)';
        row.style.transition = 'all 0.3s ease';

        row.innerHTML = `
          <td class="text-center">${index + 1}</td>
          <td class="text-center">${escapeHtml(transaction.service)}</td>
          <td class="text-center">₱${escapeHtml(transaction.amount)}</td>
          <td class="text-center">${escapeHtml(transaction.bay)}</td>
          <td class="text-center">${escapeHtml(transaction.car_model)}</td>
          <td class="text-center">${escapeHtml(transaction.date_in)}</td>
          <td class="text-center">${escapeHtml(transaction.time_in)}</td>
          <td class="text-center">${escapeHtml(transaction.date_completed || '-')}</td>
          <td class="text-center">${escapeHtml(transaction.time_completed || '-')}</td>
          <td class="text-center">${getStatusBadge(transaction.status)}</td>
          <td class="text-center">${getPaidBadge(transaction.paid)}</td>
          <td class="text-center">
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
          confirmDeleteTransaction(id);
        });

        tableBody.appendChild(row);

        // Trigger reflow for animation
        void row.offsetHeight;
        row.style.opacity = '1';
        row.style.transform = 'translateY(0)';
      });
    }

    // Get status badge HTML
    function getStatusBadge(status) {
      const statusClass = status.toLowerCase().replace(' ', '-');
      return `<span class="badge status-badge status-${statusClass}">${status}</span>`;
    }

    // Get paid badge HTML
    function getPaidBadge(paid) {
      const paidClass = paid.toLowerCase();
      return `<span class="badge paid-badge paid-${paidClass}">${paid}</span>`;
    }

    // Escape HTML to prevent XSS
    function escapeHtml(text) {
      if (!text) return '';
      const div = document.createElement('div');
      div.textContent = text;
      return div.innerHTML;
    }

    // ========== AUTO-COMPLETE DATE & TIME COMPLETED ==========
    // When status changes, auto-set or clear date_completed and time_completed
    statusSelect.addEventListener('change', function() {
      const now = new Date();

      if (this.value === 'Completed') {
        // Set date_completed to today
        const year = now.getFullYear();
        const month = String(now.getMonth() + 1).padStart(2, '0');
        const day = String(now.getDate()).padStart(2, '0');
        dateCompletedInput.value = `${year}-${month}-${day}`;

        // Set time_completed to current time
        const hours = String(now.getHours()).padStart(2, '0');
        const minutes = String(now.getMinutes()).padStart(2, '0');
        timeCompletedInput.value = `${hours}:${minutes}`;
      } else {
        // Clear date_completed and time_completed
        dateCompletedInput.value = '';
        timeCompletedInput.value = '';
      }
    });

    // ========== SERVICE MANAGEMENT ==========

    // Show/hide new service input and delete button
    serviceSelect.addEventListener('change', function() {
      if (this.value === '__add_new__') {
        newServiceContainer.style.display = 'block';
        setTimeout(() => {
          newServiceInput.focus();
        }, 100);
        // Reset select to previous value or empty
        const options = this.options;
        for (let i = 0; i < options.length; i++) {
          if (options[i].value && options[i].value !== '__add_new__') {
            this.value = options[i].value;
            break;
          }
        }
        deleteServiceBtn.style.display = 'none';
      } else {
        newServiceContainer.style.display = 'none';
        newServiceInput.value = '';

        // Show delete button if a valid service is selected
        const selectedOption = this.options[this.selectedIndex];
        const serviceId = selectedOption ? selectedOption.dataset.serviceId : null;
        const isAddNew = this.value === '__add_new__';
        const hasValue = this.value && this.value !== '';

        if (serviceId && !isAddNew && hasValue) {
          deleteServiceBtn.style.display = 'inline-flex';
          deleteServiceBtn.dataset.serviceId = serviceId;
          deleteServiceBtn.dataset.serviceName = this.value;
        } else {
          deleteServiceBtn.style.display = 'none';
        }
      }
    });

    // Cancel adding new service
    cancelServiceBtn.addEventListener('click', function() {
      newServiceContainer.style.display = 'none';
      newServiceInput.value = '';
      // Reset select to first option
      const options = serviceSelect.options;
      if (options.length > 0 && options[0].value === '') {
        serviceSelect.selectedIndex = 0;
      }
      deleteServiceBtn.style.display = 'none';
    });

    // Add new service
    addServiceBtn.addEventListener('click', async function() {
      const serviceName = newServiceInput.value.trim();
      if (!serviceName) {
        showError('Please enter a service name');
        newServiceInput.focus();
        newServiceInput.style.borderColor = '#dc3545';
        setTimeout(() => {
          newServiceInput.style.borderColor = '';
        }, 2000);
        return;
      }

      // Check if service already exists in dropdown (case insensitive)
      const options = serviceSelect.options;
      for (let i = 0; i < options.length; i++) {
        if (options[i].value.toLowerCase() === serviceName.toLowerCase()) {
          serviceSelect.value = options[i].value;
          showInfo('Service already exists in the list', 'Info');
          newServiceContainer.style.display = 'none';
          newServiceInput.value = '';
          // Trigger change event to show delete button
          const event = new Event('change');
          serviceSelect.dispatchEvent(event);
          return;
        }
      }

      // Disable button and show loading state
      addServiceBtn.disabled = true;
      const originalBtnHtml = addServiceBtn.innerHTML;
      addServiceBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Adding...';

      try {
        // Save service to database
        const response = await fetch('/services/create', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
          },
          body: new URLSearchParams({
            name: serviceName
          })
        });

        const result = await response.json();

        if (result.success) {
          if (result.exists) {
            // Service already exists in database
            showInfo(`Service "${serviceName}" already exists`);
          } else {
            // Add new service to dropdown
            const newOption = document.createElement('option');
            newOption.value = result.service.name;
            newOption.textContent = result.service.name;
            newOption.dataset.serviceId = result.service.id;
            // Insert before the "Add new service" option
            serviceSelect.insertBefore(newOption, serviceSelect.options[serviceSelect.options.length - 1]);

            showSuccess(`Service "${serviceName}" added successfully`);
          }

          // Select the service
          serviceSelect.value = serviceName;

          // Hide the new service input with animation
          newServiceContainer.style.display = 'none';
          newServiceInput.value = '';

          // Trigger change event to show delete button
          const event = new Event('change');
          serviceSelect.dispatchEvent(event);
        } else {
          showError(result.message);
        }
      } catch (error) {
        showError('An error occurred while adding the service. Please try again.');
        console.error('Error:', error);
      } finally {
        // Re-enable button
        addServiceBtn.disabled = false;
        addServiceBtn.innerHTML = originalBtnHtml;
      }
    });

    // Allow Enter key in new service input
    newServiceInput.addEventListener('keypress', function(e) {
      if (e.key === 'Enter') {
        e.preventDefault();
        addServiceBtn.click();
      }
    });

    // Escape key to cancel
    newServiceInput.addEventListener('keydown', function(e) {
      if (e.key === 'Escape') {
        cancelServiceBtn.click();
      }
    });

    // ========== SERVICE DELETE ==========

    // Delete service button click - DIRECT DELETE WITHOUT CONFIRMATION
    deleteServiceBtn.addEventListener('click', function() {
      const serviceId = this.dataset.serviceId;
      const serviceName = this.dataset.serviceName;

      if (!serviceId) {
        showError('No service selected');
        return;
      }

      // Direct delete without confirmation
      executeServiceDelete(serviceId, serviceName);
    });

    // Execute service delete
    async function executeServiceDelete(serviceId, serviceName) {
      // Disable button and show loading state
      deleteServiceBtn.disabled = true;
      const originalBtnHtml = deleteServiceBtn.innerHTML;
      deleteServiceBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Deleting...';

      try {
        const response = await fetch('/services/delete', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
          },
          body: new URLSearchParams({
            id: serviceId
          })
        });

        const result = await response.json();

        if (result.success) {
          showSuccess(result.message);

          // Remove the service from dropdown
          const options = serviceSelect.options;
          for (let i = 0; i < options.length; i++) {
            if (options[i].dataset && options[i].dataset.serviceId == serviceId) {
              serviceSelect.remove(i);
              break;
            }
          }

          // Reset select to first option
          if (serviceSelect.options.length > 0) {
            serviceSelect.selectedIndex = 0;
          }

          // Hide delete button
          deleteServiceBtn.style.display = 'none';
        } else {
          showError(result.message);
        }
      } catch (error) {
        showError('An error occurred while deleting the service. Please try again.');
        console.error('Error:', error);
      } finally {
        // Re-enable button
        deleteServiceBtn.disabled = false;
        deleteServiceBtn.innerHTML = originalBtnHtml;
      }
    }

    // ========== CAR MODEL MANAGEMENT ==========

    carSelect.addEventListener('change', function() {
      if (this.value === '__add_new__') {
        newCarContainer.style.display = 'block';
        setTimeout(() => {
          newCarInput.focus();
        }, 100);
        const options = this.options;
        for (let i = 0; i < options.length; i++) {
          if (options[i].value && options[i].value !== '__add_new__') {
            this.value = options[i].value;
            break;
          }
        }
        deleteCarBtn.style.display = 'none';
      } else {
        newCarContainer.style.display = 'none';
        newCarInput.value = '';

        const selectedOption = this.options[this.selectedIndex];
        const carId = selectedOption ? selectedOption.dataset.carId : null;
        const isAddNew = this.value === '__add_new__';
        const hasValue = this.value && this.value !== '';

        if (carId && !isAddNew && hasValue) {
          deleteCarBtn.style.display = 'inline-flex';
          deleteCarBtn.dataset.carId = carId;
          deleteCarBtn.dataset.carName = this.value;
        } else {
          deleteCarBtn.style.display = 'none';
        }
      }
    });

    cancelCarBtn.addEventListener('click', function() {
      newCarContainer.style.display = 'none';
      newCarInput.value = '';
      const options = carSelect.options;
      if (options.length > 0 && options[0].value === '') {
        carSelect.selectedIndex = 0;
      }
      deleteCarBtn.style.display = 'none';
    });

    addCarBtn.addEventListener('click', async function() {
      const carName = newCarInput.value.trim();
      if (!carName) {
        showError('Please enter a car model');
        newCarInput.focus();
        newCarInput.style.borderColor = '#dc3545';
        setTimeout(() => {
          newCarInput.style.borderColor = '';
        }, 2000);
        return;
      }

      const options = carSelect.options;
      for (let i = 0; i < options.length; i++) {
        if (options[i].value.toLowerCase() === carName.toLowerCase()) {
          carSelect.value = options[i].value;
          showInfo('Car model already exists in the list', 'Info');
          newCarContainer.style.display = 'none';
          newCarInput.value = '';
          const event = new Event('change');
          carSelect.dispatchEvent(event);
          return;
        }
      }

      addCarBtn.disabled = true;
      const originalBtnHtml = addCarBtn.innerHTML;
      addCarBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Adding...';

      try {
        const response = await fetch('/car-models/create', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
          },
          body: new URLSearchParams({
            name: carName
          })
        });

        const result = await response.json();

        if (result.success) {
          if (result.exists) {
            showInfo(`Car model "${carName}" already exists`);
          } else {
            const newOption = document.createElement('option');
            newOption.value = result.carModel.name;
            newOption.textContent = result.carModel.name;
            newOption.dataset.carId = result.carModel.id;
            carSelect.insertBefore(newOption, carSelect.options[carSelect.options.length - 1]);
            showSuccess(`Car model "${carName}" added successfully`);
          }

          carSelect.value = carName;
          newCarContainer.style.display = 'none';
          newCarInput.value = '';
          const event = new Event('change');
          carSelect.dispatchEvent(event);
        } else {
          showError(result.message);
        }
      } catch (error) {
        showError('An error occurred while adding the car model. Please try again.');
        console.error('Error:', error);
      } finally {
        addCarBtn.disabled = false;
        addCarBtn.innerHTML = originalBtnHtml;
      }
    });

    newCarInput.addEventListener('keypress', function(e) {
      if (e.key === 'Enter') {
        e.preventDefault();
        addCarBtn.click();
      }
    });

    newCarInput.addEventListener('keydown', function(e) {
      if (e.key === 'Escape') {
        cancelCarBtn.click();
      }
    });

    deleteCarBtn.addEventListener('click', function() {
      const carId = this.dataset.carId;
      const carName = this.dataset.carName;

      if (!carId) {
        showError('No car model selected');
        return;
      }

      executeCarDelete(carId, carName);
    });

    async function executeCarDelete(carId, carName) {
      deleteCarBtn.disabled = true;
      const originalBtnHtml = deleteCarBtn.innerHTML;
      deleteCarBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Deleting...';

      try {
        const response = await fetch('/car-models/delete', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
          },
          body: new URLSearchParams({
            id: carId
          })
        });

        const result = await response.json();

        if (result.success) {
          showSuccess(result.message);

          const options = carSelect.options;
          for (let i = 0; i < options.length; i++) {
            if (options[i].dataset && options[i].dataset.carId == carId) {
              carSelect.remove(i);
              break;
            }
          }

          if (carSelect.options.length > 0) {
            carSelect.selectedIndex = 0;
          }

          deleteCarBtn.style.display = 'none';
        } else {
          showError(result.message);
        }
      } catch (error) {
        showError('An error occurred while deleting the car model. Please try again.');
        console.error('Error:', error);
      } finally {
        deleteCarBtn.disabled = false;
        deleteCarBtn.innerHTML = originalBtnHtml;
      }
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

    function addTransactionRow(transaction) {
      const emptyRow = tableBody.querySelector('tr td[colspan="12"]');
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
        <td class="text-center">${rowCount + 1}</td>
        <td class="text-center">${escapeHtml(transaction.service)}</td>
        <td class="text-center">₱${escapeHtml(transaction.amount)}</td>
        <td class="text-center">${escapeHtml(transaction.bay)}</td>
        <td class="text-center">${escapeHtml(transaction.car_model)}</td>
        <td class="text-center">${escapeHtml(transaction.date_in)}</td>
        <td class="text-center">${escapeHtml(transaction.time_in)}</td>
        <td class="text-center">${escapeHtml(transaction.date_completed || '-')}</td>
        <td class="text-center">${escapeHtml(transaction.time_completed || '-')}</td>
        <td class="text-center">${getStatusBadge(transaction.status)}</td>
        <td class="text-center">${getPaidBadge(transaction.paid)}</td>
        <td class="text-center">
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
        confirmDeleteTransaction(id);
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
        if (cells.length >= 11) {
          cells[1].textContent = transaction.service;
          cells[2].textContent = `₱${transaction.amount}`;
          cells[3].textContent = transaction.bay;
          cells[4].textContent = transaction.car_model;
          cells[5].textContent = transaction.date_in;
          cells[6].textContent = transaction.time_in;
          cells[7].textContent = transaction.date_completed || '-';
          cells[8].textContent = transaction.time_completed || '-';
          cells[9].innerHTML = getStatusBadge(transaction.status);
          cells[10].innerHTML = getPaidBadge(transaction.paid);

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
                <td colspan="12" class="text-center py-4 text-muted">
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

    // ========== DELETE TRANSACTION CONFIRMATION ==========

    // Delete transaction - shows modal instead of alert
    function confirmDeleteTransaction(id) {
      // Get transaction details for the modal
      const row = document.querySelector(`tr[data-id="${id}"]`);
      if (row) {
        const cells = row.querySelectorAll('td');
        const service = cells[1].textContent.trim();
        const amount = cells[2].textContent.trim();
        const carModel = cells[4].textContent.trim();

        // Set modal message with details
        deleteModalMessage.textContent = `Are you sure you want to delete this transaction?`;
        deleteModalDetails.innerHTML = `
          <div class="mt-2">
            <span class="badge bg-light text-dark me-1">Service: ${service}</span>
            <span class="badge bg-light text-dark me-1">Amount: ${amount}</span>
            <span class="badge bg-light text-dark">Car: ${carModel}</span>
          </div>
          <small class="text-muted d-block mt-2">This action cannot be undone.</small>
        `;

        // Store the ID for confirmation
        pendingDeleteId = id;

        // Show the modal
        deleteModal.show();
      } else {
        showError('Transaction not found');
      }
    }

    // Execute delete after confirmation
    async function executeDelete() {
      if (!pendingDeleteId) return;

      // Disable button and show loading state
      confirmDeleteBtn.disabled = true;
      const originalBtnHtml = confirmDeleteBtn.innerHTML;
      confirmDeleteBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Deleting...';

      try {
        const response = await fetch('/transactions/delete', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
          },
          body: new URLSearchParams({
            id: pendingDeleteId
          })
        });

        const result = await response.json();

        if (result.success) {
          showSuccess(result.message);
          deleteTransactionRow(pendingDeleteId);
          deleteModal.hide();
        } else {
          showError(result.message);
        }
      } catch (error) {
        showError('An error occurred while deleting. Please try again.');
        console.error('Error:', error);
      } finally {
        // Re-enable button
        confirmDeleteBtn.disabled = false;
        confirmDeleteBtn.innerHTML = originalBtnHtml;
        pendingDeleteId = null;
      }
    }

    // Reset delete modal state when hidden
    deleteModalElement.addEventListener('hidden.bs.modal', function() {
      pendingDeleteId = null;
      confirmDeleteBtn.disabled = false;
      confirmDeleteBtn.innerHTML = '<i class="bi bi-trash me-1"></i> Delete Transaction';
    });

    // Confirm delete button click
    confirmDeleteBtn.addEventListener('click', executeDelete);

    // ========== FORM FUNCTIONS ==========

    // Format date for input
    function formatDateForInput(dateStr) {
      if (!dateStr || dateStr === '-') return '';

      try {
        // Try to parse the date string
        let dateObj;

        // If it's already in YYYY-MM-DD format
        if (dateStr.match(/^\d{4}-\d{2}-\d{2}$/)) {
          // Create date object in local timezone without timezone offset issues
          const parts = dateStr.split('-').map(Number);
          dateObj = new Date(parts[0], parts[1] - 1, parts[2]);
        } else {
          // Try to parse as MMM DD, YYYY or other formats
          dateObj = new Date(dateStr);
        }

        // Check if date is valid
        if (isNaN(dateObj.getTime())) {
          console.warn('Invalid date string:', dateStr);
          return '';
        }

        // Format as YYYY-MM-DD for input field
        const year = dateObj.getFullYear();
        const month = String(dateObj.getMonth() + 1).padStart(2, '0');
        const day = String(dateObj.getDate()).padStart(2, '0');
        return `${year}-${month}-${day}`;
      } catch (e) {
        console.error('Error parsing date:', dateStr, e);
        return '';
      }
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
      // If it's already in 24h format, return as is
      if (timeStr.match(/^\d{2}:\d{2}$/)) {
        return timeStr;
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
      document.getElementById('date_in').value = '';
      document.getElementById('time_in').value = '';
      document.getElementById('status').value = '';
      document.getElementById('paid').value = '';
      dateCompletedInput.value = '';
      timeCompletedInput.value = '';

      // Reset service dropdown
      const serviceOptions = serviceSelect.options;
      if (serviceOptions.length > 0 && serviceOptions[0].value === '') {
        serviceSelect.selectedIndex = 0;
      }

      // Hide new service input
      newServiceContainer.style.display = 'none';
      newServiceInput.value = '';

      // Hide delete service button
      deleteServiceBtn.style.display = 'none';
      deleteServiceBtn.disabled = false;

      // Reset car dropdown
      const carOptions = carSelect.options;
      if (carOptions.length > 0 && carOptions[0].value === '') {
        carSelect.selectedIndex = 0;
      }
      newCarContainer.style.display = 'none';
      newCarInput.value = '';
      deleteCarBtn.style.display = 'none';
      deleteCarBtn.disabled = false;

      const today = new Date();
      document.getElementById('date_in').value = today.toISOString().split('T')[0];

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

      // Set service select
      const serviceOptions = serviceSelect.options;
      let serviceFound = false;
      for (let i = 0; i < serviceOptions.length; i++) {
        if (serviceOptions[i].value === transaction.service) {
          serviceSelect.value = serviceOptions[i].value;
          serviceFound = true;
          // Trigger change event to show delete button
          const event = new Event('change');
          serviceSelect.dispatchEvent(event);
          break;
        }
      }
      // If service not found in dropdown, add it temporarily
      if (!serviceFound && transaction.service) {
        const newOption = document.createElement('option');
        newOption.value = transaction.service;
        newOption.textContent = transaction.service;
        serviceSelect.insertBefore(newOption, serviceSelect.options[serviceSelect.options.length - 1]);
        serviceSelect.value = transaction.service;
        // Trigger change event to show delete button
        const event = new Event('change');
        serviceSelect.dispatchEvent(event);
      }

      // Set car model select
      const carOptions = carSelect.options;
      let carFound = false;
      for (let i = 0; i < carOptions.length; i++) {
        if (carOptions[i].value === transaction.car_model) {
          carSelect.value = carOptions[i].value;
          carFound = true;
          const event = new Event('change');
          carSelect.dispatchEvent(event);
          break;
        }
      }
      if (!carFound && transaction.car_model) {
        const newOption = document.createElement('option');
        newOption.value = transaction.car_model;
        newOption.textContent = transaction.car_model;
        carSelect.insertBefore(newOption, carSelect.options[carSelect.options.length - 1]);
        carSelect.value = transaction.car_model;
        const event = new Event('change');
        carSelect.dispatchEvent(event);
      }

      let amountValue = transaction.amount || '';
      amountValue = amountValue.replace(/[₱,]/g, '').trim();
      const amountFloat = parseFloat(amountValue);
      if (!isNaN(amountFloat)) {
        document.getElementById('amount').value = amountFloat;
      } else {
        document.getElementById('amount').value = '';
      }

      document.getElementById('bay').value = transaction.bay;
      document.getElementById('date_in').value = formatDateForInput(transaction.date_in);
      document.getElementById('time_in').value = formatTimeForInput(transaction.time_in);
      document.getElementById('status').value = transaction.status;
      document.getElementById('paid').value = transaction.paid || 'No';

      // Set date_completed and time_completed based on status
      if (transaction.status === 'Completed') {
        // If transaction has date_completed and time_completed, use them
        if (transaction.date_completed && transaction.date_completed !== '-') {
          document.getElementById('date_completed').value = formatDateForInput(transaction.date_completed);
        } else {
          // Otherwise set to current date
          const now = new Date();
          const year = now.getFullYear();
          const month = String(now.getMonth() + 1).padStart(2, '0');
          const day = String(now.getDate()).padStart(2, '0');
          dateCompletedInput.value = `${year}-${month}-${day}`;
        }

        if (transaction.time_completed && transaction.time_completed !== '-') {
          timeCompletedInput.value = formatTimeForInput(transaction.time_completed);
        } else {
          // Otherwise set to current time
          const now = new Date();
          const hours = String(now.getHours()).padStart(2, '0');
          const minutes = String(now.getMinutes()).padStart(2, '0');
          timeCompletedInput.value = `${hours}:${minutes}`;
        }
      } else {
        dateCompletedInput.value = '';
        timeCompletedInput.value = '';
      }

      // Hide new service input
      newServiceContainer.style.display = 'none';
      newServiceInput.value = '';
      newCarContainer.style.display = 'none';
      newCarInput.value = '';
    }

    // ========== CRUD OPERATIONS ==========

    // Save transaction (Create or Update)
    async function saveTransaction() {
      const formData = new FormData(form);
      const data = Object.fromEntries(formData);

      // Validate required fields
      const required = ['service', 'amount', 'bay', 'car_model', 'date_in', 'time_in', 'status', 'paid'];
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

      // If status is Completed, ensure date_completed and time_completed are set
      if (data.status === 'Completed') {
        if (!data.date_completed) {
          const now = new Date();
          const year = now.getFullYear();
          const month = String(now.getMonth() + 1).padStart(2, '0');
          const day = String(now.getDate()).padStart(2, '0');
          data.date_completed = `${year}-${month}-${day}`;
        }
        if (!data.time_completed) {
          const now = new Date();
          const hours = String(now.getHours()).padStart(2, '0');
          const minutes = String(now.getMinutes()).padStart(2, '0');
          data.time_completed = `${hours}:${minutes}`;
        }
      } else {
        // If status is not Completed, clear date_completed and time_completed
        data.date_completed = '';
        data.time_completed = '';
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

          // If a new service was created, add it to the dropdown
          if (result.newService) {
            const options = serviceSelect.options;
            let exists = false;
            for (let i = 0; i < options.length; i++) {
              if (options[i].value === result.newService.name) {
                exists = true;
                break;
              }
            }
            if (!exists) {
              const newOption = document.createElement('option');
              newOption.value = result.newService.name;
              newOption.textContent = result.newService.name;
              newOption.dataset.serviceId = result.newService.id;
              serviceSelect.insertBefore(newOption, serviceSelect.options[serviceSelect.options.length - 1]);
            }
          }

          if (result.newCarModel) {
            const options = carSelect.options;
            let exists = false;
            for (let i = 0; i < options.length; i++) {
              if (options[i].value === result.newCarModel.name) {
                exists = true;
                break;
              }
            }
            if (!exists) {
              const newOption = document.createElement('option');
              newOption.value = result.newCarModel.name;
              newOption.textContent = result.newCarModel.name;
              newOption.dataset.carId = result.newCarModel.id;
              carSelect.insertBefore(newOption, carSelect.options[carSelect.options.length - 1]);
            }
          }

          // Check if filters are active and refresh filtered view
          if (Object.keys(currentFilters).length > 0) {
            applyFilter(currentFilters);
          } else if (isEdit) {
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
            date_in: cells[5].textContent.trim(),
            time_in: cells[6].textContent.trim(),
            date_completed: cells[7].textContent.trim(),
            time_completed: cells[8].textContent.trim(),
            status: cells[9].textContent.trim(),
            paid: cells[10].textContent.trim()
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
        confirmDeleteTransaction(id);
      });
    });

    // Enter key to submit form
    form.addEventListener('keypress', function(e) {
      if (e.key === 'Enter') {
        if (document.activeElement === newServiceInput || document.activeElement === newCarInput) {
          return;
        }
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

    // Filter modal animation
    filterModalElement.addEventListener('show.bs.modal', function() {
      filterModalElement.querySelector('.modal-content').style.opacity = '0';
      void filterModalElement.querySelector('.modal-content').offsetHeight;
    });

    filterModalElement.addEventListener('shown.bs.modal', function() {
      filterModalElement.querySelector('.modal-content').style.opacity = '';
    });
  });
</script>

</html>