<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    // Check if user is admin
    const isAdmin = <?= isset($_SESSION['user']['is_admin']) && $_SESSION['user']['is_admin'] ? 'true' : 'false' ?>;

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

    // ========== PAGINATION ==========

    // DOM Elements for pagination
    const paginationList = document.getElementById('paginationList');
    const paginationInfo = document.getElementById('paginationInfo');
    let currentPage = <?= $pagination['current_page'] ?? 1 ?>;
    let totalPages = <?= $pagination['total_pages'] ?? 1 ?>;
    let totalCount = <?= $pagination['total_count'] ?? 0 ?>;
    const perPage = <?= $pagination['per_page'] ?? 6 ?>;

    // Function to update pagination info
    function updatePaginationInfo(page, total, count) {
      const start = count > 0 ? (page - 1) * perPage + 1 : 0;
      const end = count > 0 ? Math.min(page * perPage, count) : 0;
      if (count === 0) {
        paginationInfo.textContent = 'Showing 0 of 0 entries';
      } else {
        paginationInfo.textContent = `Showing ${start} to ${end} of ${count} entries`;
      }
    }

    // Function to render pagination
    function renderPagination(page, total) {
      if (total <= 0) {
        paginationList.innerHTML = `
          <li class="page-item disabled">
            <a class="page-link" href="#"><i class="bi bi-chevron-left"></i></a>
          </li>
          <li class="page-item disabled">
            <span class="page-link">No pages</span>
          </li>
          <li class="page-item disabled">
            <a class="page-link" href="#"><i class="bi bi-chevron-right"></i></a>
          </li>
        `;
        return;
      }

      let html = '';
      // Prev button
      html += `<li class="page-item ${page <= 1 ? 'disabled' : ''}">
        <a class="page-link" href="#" data-page="${page - 1}" aria-label="Previous">
          <i class="bi bi-chevron-left"></i>
        </a>
      </li>`;

      const start = Math.max(1, page - 2);
      const end = Math.min(total, page + 2);

      if (start > 1) {
        html += `<li class="page-item"><a class="page-link" href="#" data-page="1">1</a></li>`;
        if (start > 2) {
          html += `<li class="page-item disabled"><span class="page-link">…</span></li>`;
        }
      }

      for (let i = start; i <= end; i++) {
        html += `<li class="page-item ${i === page ? 'active' : ''}">
          <a class="page-link" href="#" data-page="${i}">${i}</a>
        </li>`;
      }

      if (end < total) {
        if (end < total - 1) {
          html += `<li class="page-item disabled"><span class="page-link">…</span></li>`;
        }
        html += `<li class="page-item"><a class="page-link" href="#" data-page="${total}">${total}</a></li>`;
      }

      // Next button
      html += `<li class="page-item ${page >= total ? 'disabled' : ''}">
        <a class="page-link" href="#" data-page="${page + 1}" aria-label="Next">
          <i class="bi bi-chevron-right"></i>
        </a>
      </li>`;

      paginationList.innerHTML = html;

      // Update info
      updatePaginationInfo(page, total, totalCount);
    }

    // Function to load a page
    async function loadPage(page) {
      // Allow loading the current page to refresh data
      if (page < 1 || page > totalPages) {
        return;
      }

      // If page is the same as current, we still want to refresh the data
      if (page !== currentPage) {
        currentPage = page;
      }

      // Check if filters are active
      const hasFilters = Object.keys(currentFilters).length > 0;

      try {
        // Show loading state
        const loadingRow = document.createElement('tr');
        loadingRow.id = 'loadingRow';
        loadingRow.innerHTML = `
          <td colspan="12" class="text-center py-4">
            <div class="spinner-border text-primary" role="status">
              <span class="visually-hidden">Loading...</span>
            </div>
            <p class="mt-2 text-muted">Loading page ${currentPage}...</p>
          </td>
        `;

        const existingLoading = document.getElementById('loadingRow');
        if (existingLoading) existingLoading.remove();

        // Keep only the loading row
        tableBody.innerHTML = '';
        tableBody.appendChild(loadingRow);

        let url;
        if (hasFilters) {
          // Use filter endpoint with page parameter
          const params = new URLSearchParams(currentFilters);
          params.set('page', currentPage);
          url = `/transactions/filter?${params.toString()}`;
        } else {
          // Use index endpoint with page parameter - ensure we get JSON
          url = `/transactions?page=${currentPage}`;
        }

        const response = await fetch(url, {
          headers: {
            'Accept': 'application/json'
          }
        });

        if (!response.ok) {
          throw new Error('Failed to load page');
        }

        const result = await response.json();

        // Remove loading row
        const loadingRowElement = document.getElementById('loadingRow');
        if (loadingRowElement) loadingRowElement.remove();

        if (result.success) {
          // Update table with new data
          updateTable(result.transactions);

          // Update pagination info
          if (result.pagination) {
            totalPages = result.pagination.total_pages;
            totalCount = result.pagination.total_count;
            currentPage = result.pagination.current_page;
            renderPagination(currentPage, totalPages);
            updatePaginationInfo(currentPage, totalPages, totalCount);
          }

          // Scroll to top of table
          const tableResponsive = document.querySelector('.table-responsive');
          if (tableResponsive) {
            tableResponsive.scrollIntoView({
              behavior: 'smooth',
              block: 'start'
            });
          }
        } else {
          showError(result.message || 'Failed to load page');
        }
      } catch (error) {
        console.error('Error loading page:', error);
        showError('An error occurred while loading the page');
      }
    }

    // ========== CURRENCY FORMATTING FOR AMOUNT FIELD ==========
    const amountInput = document.getElementById('amount');

    // Ensure the input is type="text" for selection support
    amountInput.type = 'text';
    amountInput.inputMode = 'decimal';
    amountInput.autocomplete = 'off';

    // ========== SERVICE LIMIT VALIDATION ==========
    const MAX_SERVICES = 6;

    // Add this function to check service limit
    function getSelectedServicesCount() {
      return selectedServices.length;
    }

    function isServiceLimitReached() {
      return getSelectedServicesCount() >= MAX_SERVICES;
    }

    function showServiceLimitWarning() {
      showWarning(`Maximum of ${MAX_SERVICES} services allowed. You have already selected ${getSelectedServicesCount()}.`);
    }

    // Function to format number with commas and peso sign (without forcing decimals)
    function formatCurrency(value, showDecimals = false) {
      // Remove all non-digit characters except decimal point
      let cleanValue = value.replace(/[^\d.]/g, '');

      // Handle empty or invalid input
      if (cleanValue === '' || cleanValue === '.') {
        return '';
      }

      // Parse as float
      let num = parseFloat(cleanValue);
      if (isNaN(num)) {
        return '';
      }

      // Split into integer and decimal parts
      let parts = cleanValue.split('.');
      let integerPart = parts[0];
      let decimalPart = parts.length > 1 ? parts[1] : '';

      // Limit decimal part to 2 digits
      if (decimalPart.length > 2) {
        decimalPart = decimalPart.substring(0, 2);
      }

      // Add commas to integer part
      integerPart = integerPart.replace(/\B(?=(\d{3})+(?!\d))/g, ',');

      // Format with or without decimals based on user input
      let formatted = `₱${integerPart}`;

      // Show decimals only if user has typed a decimal point or explicitly wants to show them
      if (showDecimals || cleanValue.includes('.')) {
        // If decimal part exists, use it; otherwise show empty
        if (decimalPart !== '') {
          formatted += `.${decimalPart}`;
        } else if (showDecimals) {
          formatted += '.';
        }
      }

      return formatted;
    }

    // Function to get clean number value
    function getCleanNumber(value) {
      return value.replace(/[₱,]/g, '').trim();
    }

    // Format amount on input with cursor position preservation
    amountInput.addEventListener('input', function(e) {
      // Store current cursor position
      const cursorPos = this.selectionStart;
      const oldLength = this.value.length;

      // Get raw value without formatting
      let rawValue = this.value.replace(/[₱,]/g, '').trim();

      // Allow only digits and decimal point
      rawValue = rawValue.replace(/[^\d.]/g, '');

      // Prevent multiple decimal points
      const decimalCount = (rawValue.match(/\./g) || []).length;
      if (decimalCount > 1) {
        // Keep only first decimal point
        const firstDecimalIndex = rawValue.indexOf('.');
        rawValue = rawValue.substring(0, firstDecimalIndex + 1) +
          rawValue.substring(firstDecimalIndex + 1).replace(/\./g, '');
      }

      // Limit decimal places to 2 digits
      if (rawValue.includes('.')) {
        const parts = rawValue.split('.');
        if (parts[1].length > 2) {
          // Only keep first 2 decimal digits
          rawValue = parts[0] + '.' + parts[1].substring(0, 2);
          // Set cursor at the end to prevent further typing
          setTimeout(() => {
            try {
              this.setSelectionRange(this.value.length, this.value.length);
            } catch (e) {
              this.selectionStart = this.selectionEnd = this.value.length;
            }
          }, 0);
        }
      }

      // Handle decimal input - allow typing decimal point
      if (rawValue === '.') {
        this.value = '₱0.';
        // Position cursor after the decimal
        try {
          this.setSelectionRange(this.value.length, this.value.length);
        } catch (e) {
          this.selectionStart = this.selectionEnd = this.value.length;
        }
        return;
      }

      // If empty, set to empty
      if (rawValue === '' || rawValue === '0') {
        this.value = '';
        return;
      }

      // Parse as float for validation
      let num = parseFloat(rawValue);
      if (isNaN(num) || num < 0) {
        return;
      }

      // Check if user has typed a decimal point
      const hasDecimal = rawValue.includes('.');

      // Format the value
      let formatted = formatCurrency(rawValue, hasDecimal);
      this.value = formatted;

      // Calculate new cursor position
      const newLength = this.value.length;
      const lengthDiff = newLength - oldLength;
      let newPos = cursorPos + lengthDiff;

      // Adjust for peso sign and commas
      if (newPos > 0 && this.value[newPos - 1] === ',') {
        newPos--;
      }
      if (newPos > 0 && this.value[newPos - 1] === '₱') {
        newPos--;
      }

      // Clamp cursor position
      newPos = Math.max(0, Math.min(newPos, this.value.length));

      // Set cursor position
      try {
        this.setSelectionRange(newPos, newPos);
      } catch (e) {
        this.selectionStart = this.selectionEnd = newPos;
      }
    });

    // Handle blur - ensure proper formatting with 2 decimal places
    amountInput.addEventListener('blur', function() {
      const value = this.value.replace(/[₱,]/g, '').trim();
      if (value === '' || value === '.' || value === '0') {
        this.value = '';
        return;
      }
      const num = parseFloat(value);
      if (!isNaN(num) && num > 0) {
        // On blur, format with 2 decimal places
        let cleanValue = value;
        if (!cleanValue.includes('.')) {
          cleanValue += '.00';
        } else {
          const parts = cleanValue.split('.');
          if (parts[1].length === 1) {
            cleanValue += '0';
          } else if (parts[1].length === 0) {
            cleanValue += '00';
          } else if (parts[1].length > 2) {
            // Truncate to 2 decimal places
            cleanValue = parts[0] + '.' + parts[1].substring(0, 2);
          }
        }
        this.value = formatCurrency(cleanValue, true);
      }
    });

    // Handle focus - select all text for easy editing
    amountInput.addEventListener('focus', function() {
      // When focusing, select all for easy editing
      try {
        this.select();
      } catch (e) {
        this.selectionStart = 0;
        this.selectionEnd = this.value.length;
      }
    });

    // Handle paste event to clean pasted content
    amountInput.addEventListener('paste', function(e) {
      e.preventDefault();
      const pastedText = (e.clipboardData || window.clipboardData).getData('text');
      // Remove any non-digit characters except decimal point
      let cleanValue = pastedText.replace(/[^\d.]/g, '');
      // Remove multiple decimal points
      const parts = cleanValue.split('.');
      if (parts.length > 2) {
        cleanValue = parts[0] + '.' + parts.slice(1).join('');
      }
      // Limit decimal places to 2
      if (cleanValue.includes('.')) {
        const splitParts = cleanValue.split('.');
        if (splitParts[1].length > 2) {
          cleanValue = splitParts[0] + '.' + splitParts[1].substring(0, 2);
        }
      }
      // Insert cleaned value
      const start = this.selectionStart;
      const end = this.selectionEnd;
      const currentValue = this.value.replace(/[₱,]/g, '').trim();
      const newValue = currentValue.substring(0, start) + cleanValue + currentValue.substring(end);
      this.value = newValue;
      this.dispatchEvent(new Event('input'));
      // Set cursor after pasted content
      const newPos = start + cleanValue.length;
      try {
        this.setSelectionRange(newPos, newPos);
      } catch (e) {
        this.selectionStart = this.selectionEnd = newPos;
      }
    });

    // Handle keydown for special keys
    amountInput.addEventListener('keydown', function(e) {
      // Allow navigation keys
      const allowedKeys = [
        'Backspace', 'Delete', 'Tab', 'Escape', 'Enter',
        'ArrowLeft', 'ArrowRight', 'ArrowUp', 'ArrowDown',
        'Home', 'End', 'Insert'
      ];

      if (allowedKeys.includes(e.key)) {
        return;
      }

      // Allow numbers, decimal point
      if (!/^[\d.]$/.test(e.key) && e.key !== 'Decimal') {
        e.preventDefault();
      }

      // Prevent typing more than 2 decimal places
      if (e.key === '.' || e.key === 'Decimal') {
        const value = this.value.replace(/[₱,]/g, '').trim();
        if (value.includes('.')) {
          e.preventDefault();
          return;
        }
      }

      // Check if we're already at 2 decimal places and prevent typing more digits
      const value = this.value.replace(/[₱,]/g, '').trim();
      if (value.includes('.')) {
        const parts = value.split('.');
        if (parts[1].length >= 2 && /^\d$/.test(e.key)) {
          // Check if cursor is after the decimal point
          const cursorPos = this.selectionStart;
          const decimalIndex = this.value.indexOf('.');
          // Convert cursor position to raw value position
          const rawValueBeforeCursor = this.value.substring(0, cursorPos).replace(/[₱,]/g, '').length;
          if (rawValueBeforeCursor > value.indexOf('.') + 1) {
            e.preventDefault();
            return;
          }
        }
      }
    });

    // ========== MULTI-SELECT SERVICE TAGS ==========
    const serviceTagsInput = document.getElementById('serviceTagsInput');
    const serviceTagsContainer = document.getElementById('serviceTagsContainer');
    const servicesHiddenInput = document.getElementById('services');
    const serviceSearchDisplay = document.getElementById('serviceSearchDisplay');
    const serviceDropdownOverlayContainer = document.getElementById('serviceDropdownOverlayContainer');

    // Service "Add New" container elements
    const newServiceContainer = document.createElement('div');
    newServiceContainer.className = 'new-service-container';
    newServiceContainer.style.display = 'none';
    newServiceContainer.style.marginTop = '12px';
    newServiceContainer.style.padding = '14px 16px';
    newServiceContainer.style.background = 'linear-gradient(135deg, #f8faff 0%, #f0f7ff 100%)';
    newServiceContainer.style.borderRadius = '12px';
    newServiceContainer.style.border = '2px dashed #4f8cff';
    newServiceContainer.style.animation = 'slideDown 0.3s cubic-bezier(0.34, 1.56, 0.64, 1)';
    newServiceContainer.style.position = 'relative';

    // Insert after the service search display
    const serviceSearchWrapper = document.querySelector('.service-search-wrapper');
    serviceSearchWrapper.appendChild(newServiceContainer);

    // New service input and buttons
    const newServiceInput = document.createElement('input');
    newServiceInput.type = 'text';
    newServiceInput.className = 'form-control';
    newServiceInput.id = 'newServiceInput';
    newServiceInput.placeholder = 'Enter new service name...';
    newServiceInput.autocomplete = 'off';
    newServiceInput.style.flex = '1';
    newServiceInput.style.borderRadius = '8px';
    newServiceInput.style.border = '2px solid #e2e8f0';
    newServiceInput.style.padding = '0.5rem 0.8rem';
    newServiceInput.style.fontSize = '0.9rem';
    newServiceInput.style.transition = 'all 0.3s ease';
    newServiceInput.style.height = '38px';

    const addServiceBtn = document.createElement('button');
    addServiceBtn.type = 'button';
    addServiceBtn.className = 'btn btn-add-service';
    addServiceBtn.innerHTML = '<i class="bi bi-plus"></i> Add Service';
    addServiceBtn.style.background = 'linear-gradient(135deg, #4f8cff 0%, #3b6fd4 100%)';
    addServiceBtn.style.color = 'white';
    addServiceBtn.style.border = 'none';
    addServiceBtn.style.padding = '0.3rem 0.8rem';
    addServiceBtn.style.borderRadius = '6px';
    addServiceBtn.style.fontWeight = '600';
    addServiceBtn.style.fontSize = '0.8rem';
    addServiceBtn.style.transition = 'all 0.3s ease';
    addServiceBtn.style.height = '34px';
    addServiceBtn.style.minWidth = '70px';
    addServiceBtn.style.whiteSpace = 'nowrap';
    addServiceBtn.style.display = 'flex';
    addServiceBtn.style.alignItems = 'center';
    addServiceBtn.style.justifyContent = 'center';
    addServiceBtn.style.gap = '4px';
    addServiceBtn.style.cursor = 'pointer';

    const cancelServiceBtn = document.createElement('button');
    cancelServiceBtn.type = 'button';
    cancelServiceBtn.className = 'btn btn-cancel-service';
    cancelServiceBtn.innerHTML = '<i class="bi bi-x"></i> Cancel';
    cancelServiceBtn.style.background = 'transparent';
    cancelServiceBtn.style.border = '2px solid #e2e8f0';
    cancelServiceBtn.style.color = '#6b7280';
    cancelServiceBtn.style.padding = '0.3rem 0.7rem';
    cancelServiceBtn.style.borderRadius = '6px';
    cancelServiceBtn.style.fontWeight = '500';
    cancelServiceBtn.style.fontSize = '0.8rem';
    cancelServiceBtn.style.transition = 'all 0.3s ease';
    cancelServiceBtn.style.height = '34px';
    cancelServiceBtn.style.minWidth = '60px';
    cancelServiceBtn.style.whiteSpace = 'nowrap';
    cancelServiceBtn.style.display = 'flex';
    cancelServiceBtn.style.alignItems = 'center';
    cancelServiceBtn.style.justifyContent = 'center';
    cancelServiceBtn.style.gap = '4px';
    cancelServiceBtn.style.cursor = 'pointer';

    const inputGroupDiv = document.createElement('div');
    inputGroupDiv.className = 'input-group';
    inputGroupDiv.style.display = 'flex';
    inputGroupDiv.style.gap = '8px';
    inputGroupDiv.style.alignItems = 'center';
    inputGroupDiv.appendChild(newServiceInput);
    inputGroupDiv.appendChild(cancelServiceBtn);
    inputGroupDiv.appendChild(addServiceBtn);

    newServiceContainer.appendChild(inputGroupDiv);

    // Add styles for animations
    const serviceStyles = document.createElement('style');
    serviceStyles.textContent = `
      @keyframes slideDown {
        from {
          opacity: 0;
          transform: translateY(-10px) scale(0.95);
        }
        to {
          opacity: 1;
          transform: translateY(0) scale(1);
        }
      }
      .new-service-container .form-control:focus {
        border-color: #4f8cff;
        box-shadow: 0 0 0 4px rgba(79, 140, 255, 0.15);
        outline: none;
      }
      .btn-add-service:hover:not(:disabled) {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(79, 140, 255, 0.35);
        background: linear-gradient(135deg, #3b6fd4 0%, #2a5ab8 100%);
      }
      .btn-add-service:active:not(:disabled) {
        transform: translateY(0px);
      }
      .btn-add-service:disabled {
        opacity: 0.7;
        cursor: not-allowed;
      }
      .btn-add-service i {
        font-size: 0.9rem;
      }
      .btn-cancel-service:hover {
        background: #f3f4f6;
        border-color: #d1d5db;
      }
      .btn-cancel-service i {
        font-size: 0.85rem;
      }
      @media (max-width: 576px) {
        .new-service-container {
          padding: 12px;
          margin-top: 8px;
        }
        .new-service-container .input-group {
          flex-direction: row;
          gap: 6px;
          flex-wrap: wrap;
        }
        .new-service-container .form-control {
          flex: 1;
          min-width: 120px;
          height: 34px;
          font-size: 0.85rem;
          padding: 0.4rem 0.6rem;
        }
        .btn-add-service {
          height: 34px;
          font-size: 0.78rem;
          padding: 0.25rem 0.6rem;
          min-width: 60px;
        }
        .btn-cancel-service {
          height: 34px;
          font-size: 0.78rem;
          padding: 0.25rem 0.6rem;
          min-width: 50px;
        }
      }
      @media (max-width: 400px) {
        .new-service-container .input-group {
          flex-direction: column;
          gap: 6px;
        }
        .new-service-container .form-control {
          width: 100%;
          min-width: unset;
        }
        .btn-add-service {
          width: 100%;
        }
        .btn-cancel-service {
          width: 100%;
        }
      }
    `;
    document.head.appendChild(serviceStyles);

    // All available services from PHP
    let allServices = [];
    <?php if (isset($services) && !empty($services)): ?>
      allServices = <?= json_encode(array_map(function ($s) {
                      return ['id' => $s['id'], 'name' => $s['name']];
                    }, $services)) ?>;
    <?php endif; ?>

    // Selected services (array of names)
    let selectedServices = [];

    // ========== SERVICE TAGS FUNCTIONS ==========

    function renderTags() {
      serviceTagsContainer.innerHTML = '';
      if (selectedServices.length === 0) {
        const placeholder = document.createElement('span');
        placeholder.className = 'service-tags-placeholder';
        placeholder.textContent = 'No services selected';
        serviceTagsContainer.appendChild(placeholder);
      } else {
        selectedServices.forEach((service, index) => {
          const tag = document.createElement('span');
          tag.className = 'service-tag';
          tag.innerHTML = `
                ${escapeHtml(service)}
                <span class="service-tag-remove" data-index="${index}" title="Remove service">&times;</span>
            `;
          serviceTagsContainer.appendChild(tag);
        });
      }

      servicesHiddenInput.value = JSON.stringify(selectedServices);

      // Update placeholder and show limit status
      const count = selectedServices.length;
      if (count >= MAX_SERVICES) {
        serviceTagsInput.placeholder = `Maximum ${MAX_SERVICES} services reached`;
        serviceTagsInput.disabled = true;
        serviceTagsInput.style.opacity = '0.6';
      } else {
        serviceTagsInput.placeholder = count > 0 ? `Add another service (${count}/${MAX_SERVICES})...` : 'Type to search or add services...';
        serviceTagsInput.disabled = false;
        serviceTagsInput.style.opacity = '1';
      }
    }

    function addService(serviceName) {
      const trimmed = serviceName.trim();
      if (!trimmed) return;

      // Check if service already selected
      if (selectedServices.includes(trimmed)) {
        showWarning(`"${trimmed}" is already added`);
        return;
      }

      // Check maximum service limit
      if (isServiceLimitReached()) {
        showServiceLimitWarning();
        return;
      }

      selectedServices.push(trimmed);
      renderTags();
      serviceTagsInput.value = '';
      hideServiceDropdown();
      const exists = allServices.some(s => s.name.toLowerCase() === trimmed.toLowerCase());
      if (!exists) {
        allServices.push({
          id: null,
          name: trimmed
        });
      }
      serviceTagsInput.focus();

      // Update dropdown options to show limit reached
      if (isServiceLimitReached()) {
        const query = serviceTagsInput.value.trim();
        showServiceDropdown(query);
      }
    }

    function removeService(index) {
      selectedServices.splice(index, 1);
      renderTags();
      serviceTagsInput.focus();
    }

    function getFilteredServices(query) {
      const q = query.toLowerCase().trim();
      if (!q) return allServices.slice(0, 20);
      return allServices.filter(s => s.name.toLowerCase().includes(q));
    }

    // ========== SERVICE DROPDOWN OVERLAY ==========

    function renderServiceDropdownOverlay(options, query) {
      const existingOverlay = serviceDropdownOverlayContainer.querySelector('.service-options-overlay');
      if (existingOverlay) {
        existingOverlay.remove();
      }

      if (options.length === 0 && !query.trim()) {
        serviceDropdownOverlayContainer.style.display = 'none';
        return;
      }

      const overlay = document.createElement('div');
      overlay.className = 'service-options-overlay';
      overlay.style.position = 'fixed';
      overlay.style.background = '#ffffff';
      overlay.style.borderRadius = '8px';
      overlay.style.border = '2px solid #e2e8f0';
      overlay.style.boxShadow = '0 8px 40px rgba(0, 0, 0, 0.25)';
      overlay.style.opacity = '0';
      overlay.style.visibility = 'hidden';
      overlay.style.transform = 'translateY(-8px) scale(0.98)';
      overlay.style.transition = 'all 0.2s cubic-bezier(0.34, 1.56, 0.64, 1)';
      overlay.style.pointerEvents = 'none';
      overlay.style.overflow = 'hidden';
      overlay.style.maxHeight = '300px';
      overlay.style.overflowY = 'auto';
      overlay.style.zIndex = '9999999';

      // Position the overlay
      const rect = serviceSearchDisplay.getBoundingClientRect();
      overlay.style.left = rect.left + 'px';
      overlay.style.top = (rect.bottom + 4) + 'px';
      overlay.style.width = rect.width + 'px';
      overlay.style.minWidth = '280px';

      // Custom scrollbar styling
      overlay.style.scrollbarWidth = 'thin';
      overlay.style.scrollbarColor = '#4f8cff #f1f1f1';

      if (options.length === 0 && query.trim()) {
        const empty = document.createElement('div');
        empty.className = 'service-option-empty';
        empty.textContent = 'No matching services found. Press Enter to add new.';
        empty.style.padding = '12px 14px';
        empty.style.fontSize = '0.9rem';
        empty.style.color = '#6b7280';
        empty.style.textAlign = 'center';
        empty.style.minHeight = '44px';
        empty.style.display = 'flex';
        empty.style.alignItems = 'center';
        empty.style.justifyContent = 'center';
        overlay.appendChild(empty);
      } else {
        options.forEach(service => {
          const option = document.createElement('div');
          option.className = 'service-option';
          option.dataset.name = service.name;
          option.dataset.serviceId = service.id || null;
          option.style.padding = '10px 14px';
          option.style.fontSize = '0.9rem';
          option.style.color = '#1a1a1a';
          option.style.cursor = 'default';
          option.style.transition = 'all 0.15s ease';
          option.style.borderBottom = '1px solid #f3f4f6';
          option.style.minHeight = '44px';
          option.style.display = 'flex';
          option.style.alignItems = 'center';
          option.style.justifyContent = 'space-between';
          option.style.gap = '8px';

          // Service name
          const nameSpan = document.createElement('span');
          nameSpan.textContent = service.name;
          nameSpan.style.flex = '1';
          nameSpan.style.cursor = 'pointer';
          nameSpan.style.padding = '2px 0';

          // Check if already selected
          if (selectedServices.includes(service.name)) {
            nameSpan.style.color = '#4f8cff';
            nameSpan.style.fontWeight = '500';
          }

          nameSpan.addEventListener('click', function(e) {
            e.stopPropagation();
            // Check limit before adding
            if (isServiceLimitReached()) {
              showServiceLimitWarning();
              return;
            }
            addService(this.textContent.trim());
          });

          nameSpan.addEventListener('mouseenter', function() {
            if (!selectedServices.includes(service.name)) {
              this.style.color = '#4f8cff';
            }
          });
          nameSpan.addEventListener('mouseleave', function() {
            if (!selectedServices.includes(service.name)) {
              this.style.color = '';
            }
          });

          option.appendChild(nameSpan);

          // Delete button (only for services that exist in database)
          if (service.id) {
            const deleteBtn = document.createElement('button');
            deleteBtn.className = 'service-delete-btn';
            deleteBtn.innerHTML = '<i class="bi bi-trash"></i>';
            deleteBtn.style.background = 'transparent';
            deleteBtn.style.border = 'none';
            deleteBtn.style.color = '#dc3545';
            deleteBtn.style.cursor = 'pointer';
            deleteBtn.style.padding = '4px 8px';
            deleteBtn.style.borderRadius = '4px';
            deleteBtn.style.transition = 'all 0.2s ease';
            deleteBtn.style.fontSize = '0.9rem';
            deleteBtn.style.display = 'flex';
            deleteBtn.style.alignItems = 'center';
            deleteBtn.style.justifyContent = 'center';
            deleteBtn.style.opacity = '0.6';
            deleteBtn.title = 'Delete this service';

            deleteBtn.addEventListener('mouseenter', function() {
              this.style.background = '#dc3545';
              this.style.color = '#ffffff';
              this.style.opacity = '1';
            });
            deleteBtn.addEventListener('mouseleave', function() {
              this.style.background = 'transparent';
              this.style.color = '#dc3545';
              this.style.opacity = '0.6';
            });

            deleteBtn.addEventListener('click', function(e) {
              e.stopPropagation();
              const serviceName = option.dataset.name;
              const serviceId = option.dataset.serviceId;
              if (serviceId) {
                // Direct delete - no confirmation
                directDeleteService(serviceId, serviceName, option);
              }
            });

            option.appendChild(deleteBtn);
          } else {
            // For services without ID (temporary/newly added), show a badge
            const tempBadge = document.createElement('span');
            tempBadge.textContent = 'new';
            tempBadge.style.fontSize = '0.6rem';
            tempBadge.style.color = '#6b7280';
            tempBadge.style.background = '#f3f4f6';
            tempBadge.style.padding = '2px 8px';
            tempBadge.style.borderRadius = '12px';
            tempBadge.style.fontWeight = '500';
            option.appendChild(tempBadge);
          }

          // Hover effect for the whole option
          option.addEventListener('mouseenter', function() {
            if (!selectedServices.includes(service.name)) {
              this.style.background = '#f8faff';
            }
          });
          option.addEventListener('mouseleave', function() {
            if (!selectedServices.includes(service.name)) {
              this.style.background = '';
            }
          });

          overlay.appendChild(option);
        });
      }

      // Add "Add New Service" as a dropdown option (styled like car model's "Add new car model...")
      const addDiv = document.createElement('div');
      addDiv.className = 'dropdown-option add-new-option';
      addDiv.style.padding = '10px 14px';
      addDiv.style.fontSize = '0.9rem';
      addDiv.style.color = '#4f8cff';
      addDiv.style.fontWeight = '600';
      addDiv.style.background = '#f8faff';
      addDiv.style.borderTop = '2px solid #e2e8f0';
      addDiv.style.cursor = 'pointer';
      addDiv.style.transition = 'all 0.15s ease';
      addDiv.style.minHeight = '44px';
      addDiv.style.display = 'flex';
      addDiv.style.alignItems = 'center';
      addDiv.style.justifyContent = 'center';
      addDiv.style.gap = '6px';
      addDiv.style.borderBottom = 'none';
      addDiv.style.position = 'sticky';
      addDiv.style.bottom = '0';
      addDiv.innerHTML = '➕ Add new service...';

      addDiv.addEventListener('mouseenter', function() {
        this.style.background = '#e8f0fe';
        this.style.color = '#2a5ab8';
      });
      addDiv.addEventListener('mouseleave', function() {
        this.style.background = '#f8faff';
        this.style.color = '#4f8cff';
      });

      addDiv.addEventListener('click', function(e) {
        e.stopPropagation();
        hideServiceDropdown();
        newServiceContainer.style.display = 'block';
        setTimeout(() => newServiceInput.focus(), 100);
      });

      overlay.appendChild(addDiv);

      // Add scrollbar styles via style element
      const styleEl = document.createElement('style');
      styleEl.textContent = `
        .service-options-overlay::-webkit-scrollbar {
          width: 6px;
        }
        .service-options-overlay::-webkit-scrollbar-track {
          background: #f1f1f1;
          border-radius: 3px;
        }
        .service-options-overlay::-webkit-scrollbar-thumb {
          background: #4f8cff;
          border-radius: 3px;
        }
        .service-options-overlay::-webkit-scrollbar-thumb:hover {
          background: #3b6fd4;
        }
        .service-option:last-child {
          border-bottom: none;
        }
        .service-delete-btn {
          flex-shrink: 0;
        }
        .service-delete-btn:hover {
          transform: scale(1.1);
        }
      `;
      overlay.appendChild(styleEl);

      serviceDropdownOverlayContainer.innerHTML = '';
      serviceDropdownOverlayContainer.appendChild(overlay);
      serviceDropdownOverlayContainer.style.display = 'block';
      serviceDropdownOverlayContainer.style.position = 'fixed';
      serviceDropdownOverlayContainer.style.top = '0';
      serviceDropdownOverlayContainer.style.left = '0';
      serviceDropdownOverlayContainer.style.width = '100%';
      serviceDropdownOverlayContainer.style.height = '100%';
      serviceDropdownOverlayContainer.style.pointerEvents = 'none';
      serviceDropdownOverlayContainer.style.zIndex = '9999999';
      serviceDropdownOverlayContainer.style.overflow = 'visible !important';

      // Trigger animation
      requestAnimationFrame(() => {
        overlay.style.opacity = '1';
        overlay.style.visibility = 'visible';
        overlay.style.transform = 'translateY(0) scale(1)';
        overlay.style.pointerEvents = 'auto';
      });
    }

    function showServiceDropdown(query) {
      const filtered = getFilteredServices(query);
      renderServiceDropdownOverlay(filtered, query);
    }

    function hideServiceDropdown() {
      const overlay = serviceDropdownOverlayContainer.querySelector('.service-options-overlay');
      if (overlay) {
        overlay.style.opacity = '0';
        overlay.style.visibility = 'hidden';
        overlay.style.transform = 'translateY(-8px) scale(0.98)';
        overlay.style.pointerEvents = 'none';
        setTimeout(() => {
          if (overlay.parentNode) {
            overlay.remove();
          }
          serviceDropdownOverlayContainer.style.display = 'none';
        }, 200);
      } else {
        serviceDropdownOverlayContainer.style.display = 'none';
      }
    }

    // ========== SERVICE CRUD (Direct Delete - No Confirmation) ==========

    // Direct delete service without confirmation
    function directDeleteService(serviceId, serviceName, optionElement) {
      if (!serviceId) {
        showError('Service ID is required');
        return;
      }

      // Add loading state to the delete button
      const deleteBtn = optionElement.querySelector('.service-delete-btn');
      if (deleteBtn) {
        deleteBtn.disabled = true;
        deleteBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true" style="width:14px;height:14px;"></span>';
        deleteBtn.style.opacity = '1';
      }

      // Execute delete immediately without confirmation
      executeServiceDelete(serviceId, serviceName, null, optionElement);
    }

    // Execute service delete
    async function executeServiceDelete(serviceId, serviceName, confirmModal, optionElement) {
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

          // Remove from allServices
          allServices = allServices.filter(s => s.id !== parseInt(serviceId));

          // Remove from selected services if selected
          if (selectedServices.includes(serviceName)) {
            const index = selectedServices.indexOf(serviceName);
            if (index > -1) {
              selectedServices.splice(index, 1);
              renderTags();
            }
          }

          // Remove the option from the dropdown
          if (optionElement) {
            optionElement.remove();
          } else {
            // If optionElement not provided, find and remove by service name
            const overlay = serviceDropdownOverlayContainer.querySelector('.service-options-overlay');
            if (overlay) {
              const options = overlay.querySelectorAll('.service-option');
              for (let i = 0; i < options.length; i++) {
                if (options[i].dataset.name === serviceName) {
                  options[i].remove();
                  break;
                }
              }
            }
          }

          // Close dropdown and refresh if open
          hideServiceDropdown();
          const query = serviceTagsInput.value.trim();
          if (serviceDropdownOverlayContainer.style.display === 'block') {
            showServiceDropdown(query);
          }

          // Remove any modals
          if (confirmModal) confirmModal.remove();

          // Remove any delete confirm modals
          document.querySelectorAll('.service-delete-confirm-modal').forEach(el => el.remove());
        } else {
          showError(result.message);
          // Revert delete button state
          if (optionElement) {
            const btn = optionElement.querySelector('.service-delete-btn');
            if (btn) {
              btn.disabled = false;
              btn.innerHTML = '<i class="bi bi-trash"></i>';
              btn.style.opacity = '0.6';
            }
          }
        }
      } catch (error) {
        showError('An error occurred while deleting the service. Please try again.');
        console.error('Error:', error);
        // Revert delete button state
        if (optionElement) {
          const btn = optionElement.querySelector('.service-delete-btn');
          if (btn) {
            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-trash"></i>';
            btn.style.opacity = '0.6';
          }
        }
      }
    }

    // Cancel adding new service
    cancelServiceBtn.addEventListener('click', function() {
      newServiceContainer.style.display = 'none';
      newServiceInput.value = '';
      newServiceInput.style.borderColor = '';
    });

    // Add new service button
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

      // Check if service already exists
      const exists = allServices.some(s => s.name.toLowerCase() === serviceName.toLowerCase());
      if (exists) {
        showWarning(`Service "${serviceName}" already exists`);
        addService(serviceName);
        newServiceContainer.style.display = 'none';
        newServiceInput.value = '';
        return;
      }

      addServiceBtn.disabled = true;
      const originalBtnHtml = addServiceBtn.innerHTML;
      addServiceBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Adding...';

      try {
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
          // Add to allServices
          const newService = {
            id: result.service.id,
            name: result.service.name
          };
          allServices.push(newService);

          // Add to selected services
          addService(serviceName);

          showSuccess(`Service "${serviceName}" added successfully`);
          newServiceContainer.style.display = 'none';
          newServiceInput.value = '';
        } else {
          showError(result.message || 'Failed to add service');
        }
      } catch (error) {
        showError('An error occurred while adding the service. Please try again.');
        console.error('Error:', error);
      } finally {
        addServiceBtn.disabled = false;
        addServiceBtn.innerHTML = originalBtnHtml;
      }
    });

    // Enter key on new service input
    newServiceInput.addEventListener('keypress', function(e) {
      if (e.key === 'Enter') {
        e.preventDefault();
        addServiceBtn.click();
      }
    });

    // Escape key on new service input
    newServiceInput.addEventListener('keydown', function(e) {
      if (e.key === 'Escape') {
        cancelServiceBtn.click();
      }
    });

    // ========== SERVICE TAGS EVENT LISTENERS ==========

    // Click on the search display area - show dropdown on click
    serviceSearchDisplay.addEventListener('click', function(e) {
      if (!e.target.closest('.service-tag-remove')) {
        serviceTagsInput.focus();
        // Toggle dropdown visibility
        const isOpen = serviceDropdownOverlayContainer.style.display === 'block' &&
          serviceDropdownOverlayContainer.querySelector('.service-options-overlay');
        if (isOpen) {
          hideServiceDropdown();
        } else {
          // Hide new service container if open
          newServiceContainer.style.display = 'none';
          newServiceInput.value = '';
          // Show dropdown with current input value or show all services
          const query = serviceTagsInput.value.trim();
          showServiceDropdown(query);
        }
      }
    });

    // Input event - show dropdown when user starts typing
    serviceTagsInput.addEventListener('input', function() {
      if (this.value.trim()) {
        showServiceDropdown(this.value);
      } else {
        // When input is empty, show all services
        showServiceDropdown('');
      }
    });

    serviceTagsInput.addEventListener('keydown', function(e) {
      if (e.key === 'Enter') {
        e.preventDefault();
        const value = this.value.trim();
        if (value) {
          addService(value);
        }
      }
      if (e.key === 'Escape') {
        hideServiceDropdown();
        this.blur();
      }
      // Don't handle Backspace to remove tags from input - use tag remove buttons instead
      if (e.key === 'Backspace' && this.value === '' && selectedServices.length > 0) {
        removeService(selectedServices.length - 1);
      }
      // Show dropdown on arrow down if there are services
      if (e.key === 'ArrowDown' && serviceDropdownOverlayContainer.style.display !== 'block') {
        e.preventDefault();
        showServiceDropdown(this.value);
      }
    });

    // Close dropdown when clicking outside
    document.addEventListener('click', function(e) {
      const wrapper = document.querySelector('.service-search-wrapper');
      const overlay = document.getElementById('serviceDropdownOverlayContainer');
      const newServiceContainerEl = document.querySelector('.new-service-container');

      if (wrapper && !wrapper.contains(e.target) && overlay) {
        hideServiceDropdown();
      }

      // Don't close new service container if clicking inside it
      if (newServiceContainerEl && !newServiceContainerEl.contains(e.target) && !wrapper.contains(e.target)) {
        // Only close if clicking outside the wrapper entirely
        if (!wrapper.contains(e.target)) {
          newServiceContainerEl.style.display = 'none';
          newServiceInput.value = '';
        }
      }
    });

    // Handle scroll to close dropdown
    document.addEventListener('scroll', function() {
      hideServiceDropdown();
    }, {
      passive: true
    });

    // Handle window resize to reposition dropdown
    let resizeTimeout;
    window.addEventListener('resize', function() {
      clearTimeout(resizeTimeout);
      resizeTimeout = setTimeout(function() {
        if (serviceDropdownOverlayContainer.style.display === 'block') {
          const query = serviceTagsInput.value.trim();
          showServiceDropdown(query);
        }
      }, 200);
    });

    // Handle click on remove buttons (delegated)
    serviceTagsContainer.addEventListener('click', function(e) {
      const removeBtn = e.target.closest('.service-tag-remove');
      if (removeBtn) {
        const index = parseInt(removeBtn.dataset.index);
        if (!isNaN(index)) {
          removeService(index);
        }
      }
    });

    // ========== CAR MODEL DROPDOWN WITH SEARCH ==========

    // Car Model related elements
    const carDisplay = document.getElementById('carDisplay');
    const carHiddenInput = document.getElementById('car_model');
    const newCarContainer = document.getElementById('newCarInputContainer');
    const newCarInput = document.getElementById('newCarInput');
    const addCarBtn = document.getElementById('addCarBtn');
    const cancelCarBtn = document.getElementById('cancelCarBtn');
    let selectedCarId = null;
    let selectedCarName = '';
    let carOptionsData = [];
    let currentCarSearchQuery = '';

    // Create car search input
    const carSearchInput = document.createElement('input');
    carSearchInput.type = 'text';
    carSearchInput.className = 'car-search-input';
    carSearchInput.placeholder = 'Type to search or add car model...';
    carSearchInput.autocomplete = 'off';
    carSearchInput.style.flex = '1';
    carSearchInput.style.border = 'none';
    carSearchInput.style.outline = 'none';
    carSearchInput.style.padding = '4px 0';
    carSearchInput.style.fontSize = '0.95rem';
    carSearchInput.style.background = 'transparent';
    carSearchInput.style.color = '#1a1a2e';
    carSearchInput.style.minWidth = '80px';

    // Add search icon and dropdown arrow to car display
    const carSearchIcon = document.createElement('i');
    carSearchIcon.className = 'bi bi-search search-icon';
    carSearchIcon.style.color = '#9ca3af';
    carSearchIcon.style.fontSize = '1rem';
    carSearchIcon.style.marginRight = '8px';
    carSearchIcon.style.flexShrink = '0';

    const carDropdownArrow = document.createElement('i');
    carDropdownArrow.className = 'bi bi-chevron-down dropdown-arrow';
    carDropdownArrow.style.position = 'absolute';
    carDropdownArrow.style.right = '1rem';
    carDropdownArrow.style.top = '50%';
    carDropdownArrow.style.transform = 'translateY(-50%)';
    carDropdownArrow.style.color = '#6b7280';
    carDropdownArrow.style.fontSize = '0.8rem';
    carDropdownArrow.style.pointerEvents = 'none';
    carDropdownArrow.style.transition = 'transform 0.3s ease';

    // Clear the car display and rebuild with search input
    carDisplay.innerHTML = '';
    carDisplay.style.display = 'flex';
    carDisplay.style.alignItems = 'center';
    carDisplay.style.paddingRight = '2.5rem';
    carDisplay.style.position = 'relative';
    carDisplay.style.cursor = 'text';
    carDisplay.appendChild(carSearchIcon);
    carDisplay.appendChild(carSearchInput);
    carDisplay.appendChild(carDropdownArrow);

    // ========== DROPDOWN OVERLAY SYSTEM (for car model) ==========

    const dropdownOverlayContainer = document.createElement('div');
    dropdownOverlayContainer.className = 'dropdown-overlay-container';
    dropdownOverlayContainer.id = 'dropdownOverlayContainer';
    document.body.appendChild(dropdownOverlayContainer);

    function buildCarOptions() {
      const options = [];
      const phpOptions = document.querySelectorAll('#carOptions .dropdown-option');
      phpOptions.forEach(opt => {
        if (opt.dataset.value !== '__add_new__') {
          options.push({
            value: opt.dataset.value,
            carId: opt.dataset.carId || null,
            label: opt.textContent.trim(),
            element: opt // Store reference to the original element
          });
        }
      });
      return options;
    }

    function getFilteredCarOptions(query) {
      const q = query.toLowerCase().trim();
      const allOptions = buildCarOptions();
      if (!q) return allOptions.slice(0, 20);
      return allOptions.filter(opt => opt.label.toLowerCase().includes(q));
    }

    function renderCarDropdownOverlay(options, query, displayElement) {
      // Remove existing overlay
      const existingOverlay = dropdownOverlayContainer.querySelector('.dropdown-options-overlay');
      if (existingOverlay) {
        existingOverlay.remove();
      }

      if (options.length === 0 && !query.trim()) {
        dropdownOverlayContainer.style.display = 'none';
        return;
      }

      const overlay = document.createElement('div');
      overlay.className = 'dropdown-options-overlay';
      overlay.dataset.type = 'car';

      // Find the position of the display element
      const rect = displayElement.getBoundingClientRect();
      overlay.style.left = rect.left + 'px';
      overlay.style.top = (rect.bottom + 4) + 'px';
      overlay.style.width = rect.width + 'px';
      overlay.style.minWidth = '280px';
      overlay.style.maxHeight = '300px';
      overlay.style.overflowY = 'auto';

      if (options.length === 0 && query.trim()) {
        const empty = document.createElement('div');
        empty.className = 'dropdown-option-empty';
        empty.textContent = 'No matching car models found. Press Enter to add new.';
        empty.style.padding = '12px 14px';
        empty.style.fontSize = '0.9rem';
        empty.style.color = '#6b7280';
        empty.style.textAlign = 'center';
        empty.style.minHeight = '44px';
        empty.style.display = 'flex';
        empty.style.alignItems = 'center';
        empty.style.justifyContent = 'center';
        overlay.appendChild(empty);
      } else {
        options.forEach(opt => {
          const optionEl = document.createElement('div');
          optionEl.className = 'dropdown-option';
          if (opt.value === carHiddenInput.value) {
            optionEl.classList.add('selected');
          }
          optionEl.dataset.value = opt.value;
          if (opt.carId) optionEl.dataset.carId = opt.carId;
          optionEl.style.padding = '10px 14px';
          optionEl.style.fontSize = '0.9rem';
          optionEl.style.color = '#1a1a1a';
          optionEl.style.cursor = 'pointer';
          optionEl.style.transition = 'all 0.15s ease';
          optionEl.style.borderBottom = '1px solid #f3f4f6';
          optionEl.style.minHeight = '44px';
          optionEl.style.display = 'flex';
          optionEl.style.alignItems = 'center';
          optionEl.style.justifyContent = 'space-between';
          optionEl.style.gap = '8px';

          // Car model name
          const nameSpan = document.createElement('span');
          nameSpan.textContent = opt.label;
          nameSpan.style.flex = '1';
          nameSpan.style.cursor = 'pointer';
          nameSpan.style.padding = '2px 0';

          // Click handler for selecting the car model
          nameSpan.addEventListener('click', function(e) {
            e.stopPropagation();
            const value = optionEl.dataset.value;
            const label = this.textContent.trim();
            const carId = optionEl.dataset.carId || null;
            selectCarOption(value, label, carId);
            closeCarDropdown();
            // Update the search input to show the selected value
            carSearchInput.value = label;
            carSearchInput.style.color = '#1a1a1a';
            carDisplay.classList.remove('active');
            carDropdownArrow.style.transform = 'translateY(-50%)';
          });

          nameSpan.addEventListener('mouseenter', function() {
            if (optionEl.dataset.value !== carHiddenInput.value) {
              this.style.color = '#4f8cff';
            }
          });
          nameSpan.addEventListener('mouseleave', function() {
            if (optionEl.dataset.value !== carHiddenInput.value) {
              this.style.color = '';
            }
          });

          optionEl.appendChild(nameSpan);

          // Delete button
          if (opt.carId) {
            const deleteBtn = document.createElement('button');
            deleteBtn.className = 'car-delete-btn';
            deleteBtn.innerHTML = '<i class="bi bi-trash"></i>';
            deleteBtn.style.background = 'transparent';
            deleteBtn.style.border = 'none';
            deleteBtn.style.color = '#dc3545';
            deleteBtn.style.cursor = 'pointer';
            deleteBtn.style.padding = '4px 8px';
            deleteBtn.style.borderRadius = '4px';
            deleteBtn.style.transition = 'all 0.2s ease';
            deleteBtn.style.fontSize = '0.9rem';
            deleteBtn.style.display = 'flex';
            deleteBtn.style.alignItems = 'center';
            deleteBtn.style.justifyContent = 'center';
            deleteBtn.style.opacity = '0.6';
            deleteBtn.style.flexShrink = '0';
            deleteBtn.title = 'Delete this car model';

            deleteBtn.addEventListener('mouseenter', function() {
              this.style.background = '#dc3545';
              this.style.color = '#ffffff';
              this.style.opacity = '1';
            });
            deleteBtn.addEventListener('mouseleave', function() {
              this.style.background = 'transparent';
              this.style.color = '#dc3545';
              this.style.opacity = '0.6';
            });

            deleteBtn.addEventListener('click', function(e) {
              e.stopPropagation();
              const carId = optionEl.dataset.carId;
              const carName = optionEl.dataset.value;
              if (carId) {
                // Direct delete - no confirmation
                directDeleteCarModel(carId, carName, optionEl);
              }
            });

            optionEl.appendChild(deleteBtn);
          }

          // Hover effect for the whole option
          optionEl.addEventListener('mouseenter', function() {
            if (this.dataset.value !== carHiddenInput.value) {
              this.style.background = '#f8faff';
            }
          });
          optionEl.addEventListener('mouseleave', function() {
            if (this.dataset.value !== carHiddenInput.value) {
              this.style.background = '';
            }
          });

          overlay.appendChild(optionEl);
        });
      }

      // Add "Add New Car Model" option
      const addDiv = document.createElement('div');
      addDiv.className = 'dropdown-option add-new-option';
      addDiv.style.padding = '10px 14px';
      addDiv.style.fontSize = '0.9rem';
      addDiv.style.color = '#4f8cff';
      addDiv.style.fontWeight = '600';
      addDiv.style.background = '#f8faff';
      addDiv.style.borderTop = '2px solid #e2e8f0';
      addDiv.style.cursor = 'pointer';
      addDiv.style.transition = 'all 0.15s ease';
      addDiv.style.minHeight = '44px';
      addDiv.style.display = 'flex';
      addDiv.style.alignItems = 'center';
      addDiv.style.justifyContent = 'center';
      addDiv.style.gap = '6px';
      addDiv.style.borderBottom = 'none';
      addDiv.style.position = 'sticky';
      addDiv.style.bottom = '0';
      addDiv.innerHTML = '➕ Add new car model...';

      addDiv.addEventListener('mouseenter', function() {
        this.style.background = '#e8f0fe';
        this.style.color = '#2a5ab8';
      });
      addDiv.addEventListener('mouseleave', function() {
        this.style.background = '#f8faff';
        this.style.color = '#4f8cff';
      });

      addDiv.addEventListener('click', function(e) {
        e.stopPropagation();
        closeCarDropdown();
        newCarContainer.style.display = 'block';
        setTimeout(() => newCarInput.focus(), 100);
      });

      overlay.appendChild(addDiv);

      // Add scrollbar styles
      const styleEl = document.createElement('style');
      styleEl.textContent = `
        .dropdown-overlay-container .dropdown-options-overlay::-webkit-scrollbar {
          width: 6px;
        }
        .dropdown-overlay-container .dropdown-options-overlay::-webkit-scrollbar-track {
          background: #f1f1f1;
          border-radius: 3px;
        }
        .dropdown-overlay-container .dropdown-options-overlay::-webkit-scrollbar-thumb {
          background: #4f8cff;
          border-radius: 3px;
        }
        .dropdown-overlay-container .dropdown-options-overlay::-webkit-scrollbar-thumb:hover {
          background: #3b6fd4;
        }
        .dropdown-overlay-container .dropdown-options-overlay .car-delete-btn {
          flex-shrink: 0;
        }
        .dropdown-overlay-container .dropdown-options-overlay .car-delete-btn:hover {
          transform: scale(1.1);
        }
        .dropdown-overlay-container .dropdown-options-overlay .dropdown-option:last-child {
          border-bottom: none;
        }
        .dropdown-overlay-container .dropdown-options-overlay .dropdown-option {
          justify-content: space-between;
        }
        .dropdown-overlay-container .dropdown-options-overlay .dropdown-option.add-new-option {
          justify-content: center !important;
        }
        .dropdown-overlay-container .dropdown-options-overlay .dropdown-option-empty {
          justify-content: center !important;
        }
      `;
      overlay.appendChild(styleEl);

      dropdownOverlayContainer.innerHTML = '';
      dropdownOverlayContainer.appendChild(overlay);
      dropdownOverlayContainer.style.display = 'block';
      dropdownOverlayContainer.style.position = 'fixed';
      dropdownOverlayContainer.style.top = '0';
      dropdownOverlayContainer.style.left = '0';
      dropdownOverlayContainer.style.width = '100%';
      dropdownOverlayContainer.style.height = '100%';
      dropdownOverlayContainer.style.pointerEvents = 'none';
      dropdownOverlayContainer.style.zIndex = '9999999';
      dropdownOverlayContainer.style.overflow = 'visible !important';

      // Trigger show animation
      requestAnimationFrame(() => {
        overlay.classList.add('show');
        overlay.style.pointerEvents = 'auto';
      });
    }

    function showCarDropdown(query) {
      currentCarSearchQuery = query || '';
      const filtered = getFilteredCarOptions(query || '');
      renderCarDropdownOverlay(filtered, query || '', carDisplay);
    }

    function closeCarDropdown() {
      const overlay = dropdownOverlayContainer.querySelector('.dropdown-options-overlay');
      if (overlay) {
        overlay.classList.remove('show');
        overlay.style.pointerEvents = 'none';
        setTimeout(() => {
          if (overlay.parentNode) {
            overlay.remove();
          }
          dropdownOverlayContainer.style.display = 'none';
        }, 200);
      } else {
        dropdownOverlayContainer.style.display = 'none';
      }
    }

    function selectCarOption(value, label, carId) {
      carHiddenInput.value = value;
      selectedCarName = value;
      selectedCarId = carId;

      // Update the search input display
      carSearchInput.value = label;
      carSearchInput.style.color = '#1a1a1a';

      carDisplay.classList.remove('active');
      carDropdownArrow.style.transform = 'translateY(-50%)';
    }

    // ========== CAR MODEL CRUD (Direct Delete - No Confirmation) ==========

    // Direct delete car model without confirmation
    function directDeleteCarModel(carId, carName, optionElement) {
      if (!carId) {
        showError('Car model ID is required');
        return;
      }

      // Add loading state to the delete button
      const deleteBtn = optionElement.querySelector('.car-delete-btn');
      if (deleteBtn) {
        deleteBtn.disabled = true;
        deleteBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true" style="width:14px;height:14px;"></span>';
        deleteBtn.style.opacity = '1';
      }

      // Execute delete immediately without confirmation
      executeCarDeleteDirect(carId, carName, optionElement);
    }

    // Execute car model delete (direct version)
    async function executeCarDeleteDirect(carId, carName, optionElement) {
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

          // Remove the option from the dropdown
          if (optionElement) {
            optionElement.remove();
          } else {
            // If optionElement not provided, find and remove by car id
            const overlay = dropdownOverlayContainer.querySelector('.dropdown-options-overlay');
            if (overlay) {
              const options = overlay.querySelectorAll('.dropdown-option');
              for (let i = 0; i < options.length; i++) {
                if (options[i].dataset.carId == carId) {
                  options[i].remove();
                  break;
                }
              }
            }
          }

          // Also remove from the hidden PHP options container
          const phpOptions = document.querySelectorAll('#carOptions .dropdown-option');
          for (let i = 0; i < phpOptions.length; i++) {
            if (phpOptions[i].dataset.carId == carId) {
              phpOptions[i].remove();
              break;
            }
          }

          // If the deleted car model was selected, clear selection
          if (selectedCarId == carId) {
            carHiddenInput.value = '';
            selectedCarId = null;
            selectedCarName = '';
            carSearchInput.value = '';
            carSearchInput.placeholder = 'Type to search or add car model...';
            carSearchInput.style.color = '#6b7280';
          }

          // Close dropdown and refresh if open
          closeCarDropdown();

          // If dropdown was open, refresh with current search query
          if (dropdownOverlayContainer.style.display === 'block') {
            const query = carSearchInput.value.trim();
            showCarDropdown(query);
          }
        } else {
          showError(result.message);
          // Revert delete button state
          if (optionElement) {
            const btn = optionElement.querySelector('.car-delete-btn');
            if (btn) {
              btn.disabled = false;
              btn.innerHTML = '<i class="bi bi-trash"></i>';
              btn.style.opacity = '0.6';
            }
          }
        }
      } catch (error) {
        showError('An error occurred while deleting the car model. Please try again.');
        console.error('Error:', error);
        // Revert delete button state
        if (optionElement) {
          const btn = optionElement.querySelector('.car-delete-btn');
          if (btn) {
            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-trash"></i>';
            btn.style.opacity = '0.6';
          }
        }
      }
    }

    // ========== CAR MODEL EVENT LISTENERS ==========

    // Click on car display to focus/search
    carDisplay.addEventListener('click', function(e) {
      e.stopPropagation();
      // Don't toggle if clicking on delete button or inside new car container
      if (e.target.closest('.car-delete-btn') || e.target.closest('.new-car-container')) {
        return;
      }

      const isOpen = dropdownOverlayContainer.querySelector('.dropdown-options-overlay[data-type="car"]');
      if (isOpen) {
        closeCarDropdown();
        this.classList.remove('active');
        carDropdownArrow.style.transform = 'translateY(-50%)';
        return;
      }

      // Focus the search input
      carSearchInput.focus();

      // Show dropdown with current search query
      const query = carSearchInput.value.trim();
      showCarDropdown(query);
      this.classList.add('active');
      carDropdownArrow.style.transform = 'translateY(-50%) rotate(180deg)';
    });

    // Car search input events
    carSearchInput.addEventListener('input', function() {
      if (this.value.trim()) {
        showCarDropdown(this.value);
        carDisplay.classList.add('active');
        carDropdownArrow.style.transform = 'translateY(-50%) rotate(180deg)';
      } else {
        // When input is empty, show all car models
        showCarDropdown('');
        carDisplay.classList.add('active');
        carDropdownArrow.style.transform = 'translateY(-50%) rotate(180deg)';
      }
    });

    carSearchInput.addEventListener('keydown', function(e) {
      if (e.key === 'Enter') {
        e.preventDefault();
        const value = this.value.trim();
        if (value) {
          // Check if the value matches an existing car model
          const matchedOptions = getFilteredCarOptions(value);
          if (matchedOptions.length > 0) {
            // Select the first match
            const firstMatch = matchedOptions[0];
            selectCarOption(firstMatch.value, firstMatch.label, firstMatch.carId);
            closeCarDropdown();
            this.value = firstMatch.label;
            this.style.color = '#1a1a1a';
            carDisplay.classList.remove('active');
            carDropdownArrow.style.transform = 'translateY(-50%)';
          } else {
            // No match found - show add new car model container
            closeCarDropdown();
            newCarContainer.style.display = 'block';
            newCarInput.value = value;
            setTimeout(() => newCarInput.focus(), 100);
          }
        }
      }
      if (e.key === 'Escape') {
        closeCarDropdown();
        this.blur();
        carDisplay.classList.remove('active');
        carDropdownArrow.style.transform = 'translateY(-50%)';
      }
      // Show dropdown on arrow down
      if (e.key === 'ArrowDown' && dropdownOverlayContainer.style.display !== 'block') {
        e.preventDefault();
        showCarDropdown(this.value);
        carDisplay.classList.add('active');
        carDropdownArrow.style.transform = 'translateY(-50%) rotate(180deg)';
      }
    });

    // Close dropdown when clicking outside
    document.addEventListener('click', function(e) {
      const wrapper = document.querySelector('.car-input-wrapper');
      const overlay = document.getElementById('dropdownOverlayContainer');
      const newCarContainerEl = document.querySelector('.new-car-container');

      if (wrapper && !wrapper.contains(e.target) && overlay) {
        closeCarDropdown();
        carDisplay.classList.remove('active');
        carDropdownArrow.style.transform = 'translateY(-50%)';
      }

      // Don't close new car container if clicking inside it
      if (newCarContainerEl && !newCarContainerEl.contains(e.target) && !wrapper.contains(e.target)) {
        if (!wrapper.contains(e.target)) {
          // Don't auto-close if there's a value in the input
        }
      }
    });

    // Handle scroll to close dropdown
    document.addEventListener('scroll', function() {
      closeCarDropdown();
      carDisplay.classList.remove('active');
      carDropdownArrow.style.transform = 'translateY(-50%)';
    }, {
      passive: true
    });

    // Handle window resize to reposition dropdown
    let carResizeTimeout;
    window.addEventListener('resize', function() {
      clearTimeout(carResizeTimeout);
      carResizeTimeout = setTimeout(function() {
        if (dropdownOverlayContainer.style.display === 'block') {
          const query = carSearchInput.value.trim();
          showCarDropdown(query);
        }
      }, 200);
    });

    // ========== CLOSE DROPDOWN ON ESC (global) ==========

    document.addEventListener('keydown', function(e) {
      if (e.key === 'Escape') {
        closeCarDropdown();
        carDisplay.classList.remove('active');
        carDropdownArrow.style.transform = 'translateY(-50%)';
      }
    });

    // ========== CAR MODEL CRUD (Add New) ==========

    cancelCarBtn.addEventListener('click', function() {
      newCarContainer.style.display = 'none';
      newCarInput.value = '';
      if (!carHiddenInput.value) {
        carSearchInput.value = '';
        carSearchInput.placeholder = 'Type to search or add car model...';
        carSearchInput.style.color = '#6b7280';
      }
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
            // Select the existing car model
            selectCarOption(carName, carName, result.carModel.id);
          } else {
            const phpOptionsContainer = document.querySelector('#carOptions .dropdown-options-scroll');
            const newOption = document.createElement('div');
            newOption.className = 'dropdown-option';
            newOption.dataset.value = result.carModel.name;
            newOption.dataset.carId = result.carModel.id;
            newOption.textContent = result.carModel.name;
            const addNewOption = phpOptionsContainer.querySelector('.add-new-option');
            phpOptionsContainer.insertBefore(newOption, addNewOption);
            showSuccess(`Car model "${carName}" added successfully`);
            selectCarOption(carName, carName, result.carModel.id);
          }
          newCarContainer.style.display = 'none';
          newCarInput.value = '';

          // The selectCarOption function already updates the search input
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

    // ========== STATUS AND COMPLETION FIELDS ==========

    const statusSelect = document.getElementById('status');
    const dateCompletedInput = document.getElementById('date_completed');
    const timeCompletedInput = document.getElementById('time_completed');

    statusSelect.addEventListener('change', function() {
      const now = new Date();

      if (this.value === 'Completed') {
        const year = now.getFullYear();
        const month = String(now.getMonth() + 1).padStart(2, '0');
        const day = String(now.getDate()).padStart(2, '0');
        dateCompletedInput.value = `${year}-${month}-${day}`;

        const hours = String(now.getHours()).padStart(2, '0');
        const minutes = String(now.getMinutes()).padStart(2, '0');
        timeCompletedInput.value = `${hours}:${minutes}`;
      } else {
        dateCompletedInput.value = '';
        timeCompletedInput.value = '';
      }
    });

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

    // ========== EXPORT TO EXCEL FUNCTION ==========
    async function exportToExcel(data) {
      // Include SheetJS library dynamically
      const script = document.createElement('script');
      script.src = 'https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js';
      script.onload = function() {
        generateExcelFile(data);
      };
      script.onerror = function() {
        // Fallback to CSV if SheetJS fails to load
        exportToCSV(data);
      };
      document.head.appendChild(script);
    }

    function generateExcelFile(data) {
      try {
        // Check if XLSX is available
        if (typeof XLSX === 'undefined') {
          throw new Error('XLSX library not loaded');
        }

        const headers = ['Service Code', 'Services', 'Amount', 'Bay', 'Car Model', 'Date In', 'Time In', 'Date Completed', 'Time Completed', 'Status', 'Paid'];
        const excelData = [headers];
        data.forEach(item => {
          // Ensure Services is properly formatted
          let servicesValue = item['Services'] || '';
          // If it's still an array (shouldn't be, but just in case)
          if (Array.isArray(servicesValue)) {
            servicesValue = servicesValue.join(', ');
          }

          // Get amount as a number - ensure it's a proper numeric value
          let amountValue = item['Amount'];
          // If amount is a string with currency symbol, clean it
          if (typeof amountValue === 'string') {
            amountValue = parseFloat(amountValue.replace(/[₱,]/g, '').trim()) || 0;
          }
          // If it's already a number, use it directly
          if (typeof amountValue !== 'number') {
            amountValue = parseFloat(amountValue) || 0;
          }

          excelData.push([
            item['Service Code'] || '-',
            servicesValue,
            amountValue,
            item['Bay'] || '',
            item['Car Model'] || '',
            item['Date In'] || '',
            item['Time In'] || '',
            item['Date Completed'] || '-',
            item['Time Completed'] || '-',
            item['Status'] || '',
            item['Paid'] || ''
          ]);
        });

        // Create workbook
        const wb = XLSX.utils.book_new();
        const ws = XLSX.utils.aoa_to_sheet(excelData);

        // Set column widths
        ws['!cols'] = [
          { wch: 18 }, // Service Code
          { wch: 40 }, // Services
          { wch: 15 }, // Amount
          { wch: 12 }, // Bay
          { wch: 20 }, // Car Model
          { wch: 18 }, // Date In
          { wch: 15 }, // Time In
          { wch: 20 }, // Date Completed
          { wch: 18 }, // Time Completed
          { wch: 18 }, // Status
          { wch: 12 }  // Paid
        ];

        // Add number formatting to the Amount column (column C, index 2)
        const range = XLSX.utils.decode_range(ws['!ref']);
        for (let row = range.s.r + 1; row <= range.e.r; row++) {
          const cellAddress = XLSX.utils.encode_cell({
            r: row,
            c: 2
          });
          if (ws[cellAddress]) {
            // Ensure the cell value is a number
            if (typeof ws[cellAddress].v === 'string') {
              ws[cellAddress].v = parseFloat(ws[cellAddress].v.replace(/[₱,]/g, '')) || 0;
            }
            // Set number format for the cell
            ws[cellAddress].t = 'n'; // Set type to number
            ws[cellAddress].z = '#,##0.00'; // Number format with 2 decimal places
          }
        }

        // Add to workbook
        XLSX.utils.book_append_sheet(wb, ws, 'Transactions');

        // Generate file and download
        const timestamp = new Date().toISOString().slice(0, 10);
        XLSX.writeFile(wb, `transactions_${timestamp}.xlsx`);
      } catch (error) {
        console.error('Excel generation error:', error);
        // Fallback to CSV
        exportToCSV(data);
      }
    }

    // Fallback: Export to CSV
    function exportToCSV(data) {
      const headers = ['Service Code', 'Services', 'Amount', 'Bay', 'Car Model', 'Date In', 'Time In', 'Date Completed', 'Time Completed', 'Status', 'Paid'];
      let csvContent = headers.join(',') + '\n';

      data.forEach(item => {
        let servicesValue = item['Services'] || '';
        if (Array.isArray(servicesValue)) {
          servicesValue = servicesValue.join(', ');
        }

        // Get amount as a clean number
        let amountValue = item['Amount'];
        if (typeof amountValue === 'string') {
          amountValue = parseFloat(amountValue.replace(/[₱,]/g, '').trim()) || 0;
        }
        if (typeof amountValue !== 'number') {
          amountValue = parseFloat(amountValue) || 0;
        }

        const row = [
          `"${item['Service Code'] || '-'}"`,
          `"${servicesValue}"`,
          amountValue.toFixed(2),
          `"${item['Bay'] || ''}"`,
          `"${item['Car Model'] || ''}"`,
          `"${item['Date In'] || ''}"`,
          `"${item['Time In'] || ''}"`,
          `"${item['Date Completed'] || '-'}"`,
          `"${item['Time Completed'] || '-'}"`,
          `"${item['Status'] || ''}"`,
          `"${item['Paid'] || ''}"`
        ];
        csvContent += row.join(',') + '\n';
      });

      const blob = new Blob(['\uFEFF' + csvContent], {
        type: 'text/csv;charset=utf-8;'
      });
      const link = document.createElement('a');
      const url = URL.createObjectURL(blob);
      link.setAttribute('href', url);
      const timestamp = new Date().toISOString().slice(0, 10);
      link.setAttribute('download', `transactions_${timestamp}.csv`);
      document.body.appendChild(link);
      link.click();
      document.body.removeChild(link);
      URL.revokeObjectURL(url);
    }

    // ========== EXPORT TO PDF FUNCTION ==========
    async function exportToPDF(data) {
      // Include jsPDF and autoTable libraries dynamically
      const script1 = document.createElement('script');
      script1.src = 'https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js';
      script1.onload = function() {
        const script2 = document.createElement('script');
        script2.src = 'https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.31/jspdf.plugin.autotable.min.js';
        script2.onload = function() {
          generatePDFFile(data);
        };
        script2.onerror = function() {
          // Fallback: Open print window
          openPrintWindow(data);
        };
        document.head.appendChild(script2);
      };
      script1.onerror = function() {
        // Fallback: Open print window
        openPrintWindow(data);
      };
      document.head.appendChild(script1);
    }

    function generatePDFFile(data) {
      try {
        // Check if jsPDF is available
        if (typeof window.jspdf === 'undefined') {
          throw new Error('jsPDF library not loaded');
        }

        const { jsPDF } = window.jspdf;
        const doc = new jsPDF('landscape', 'mm', 'a4');

        // Add title
        doc.setFontSize(16);
        doc.setFont('helvetica', 'bold');
        doc.text('Transactions Report', 14, 15);

        // Add date
        doc.setFontSize(10);
        doc.setFont('helvetica', 'normal');
        doc.text(`Generated on: ${new Date().toLocaleString()}`, 14, 22);

        // Prepare data for the table
        const headers = ['Service Code', 'Services', 'Amount', 'Bay', 'Car Model', 'Date In', 'Time In', 'Date Completed', 'Time Completed', 'Status', 'Paid'];

        const rows = data.map(item => {
          let servicesValue = item['Services'] || '';
          if (Array.isArray(servicesValue)) {
            servicesValue = servicesValue.join(', ');
          }
          return [
            item['Service Code'] || '-',
            servicesValue,
            item['Amount'] || '0.00',
            item['Bay'] || '',
            item['Car Model'] || '',
            item['Date In'] || '',
            item['Time In'] || '',
            item['Date Completed'] || '-',
            item['Time Completed'] || '-',
            item['Status'] || '',
            item['Paid'] || ''
          ];
        });

        // Generate table
        doc.autoTable({
          head: [headers],
          body: rows,
          startY: 28,
          styles: {
            fontSize: 7,
            cellPadding: 2,
            overflow: 'linebreak',
            halign: 'center'
          },
          headStyles: {
            fillColor: [79, 140, 255],
            textColor: [255, 255, 255],
            fontSize: 8,
            fontStyle: 'bold',
            halign: 'center'
          },
          columnStyles: {
            0: { cellWidth: 20 },  // Service Code
            1: { cellWidth: 45 },  // Services - wider
            2: { cellWidth: 18 },  // Amount
            3: { cellWidth: 15 },  // Bay
            4: { cellWidth: 28 },  // Car Model
            5: { cellWidth: 22 },  // Date In
            6: { cellWidth: 18 },  // Time In
            7: { cellWidth: 25 },  // Date Completed
            8: { cellWidth: 18 },  // Time Completed
            9: { cellWidth: 18 },  // Status
            10: { cellWidth: 15 }  // Paid
          }
        });

        // Add footer
        const pageCount = doc.internal.getNumberOfPages();
        for (let i = 1; i <= pageCount; i++) {
          doc.setPage(i);
          doc.setFontSize(8);
          doc.setTextColor(100);
          doc.text(`Total Transactions: ${data.length} | Exported from Transaction Management System`, 14, doc.internal.pageSize.height - 5);
          doc.text(`Page ${i} of ${pageCount}`, doc.internal.pageSize.width - 30, doc.internal.pageSize.height - 5);
        }

        // Download PDF
        const timestamp = new Date().toISOString().slice(0, 10);
        doc.save(`transactions_${timestamp}.pdf`);
      } catch (error) {
        console.error('PDF generation error:', error);
        // Fallback: Open print window
        openPrintWindow(data);
      }
    }

    // Fallback: Open print window (for PDF export when jsPDF fails)
    function openPrintWindow(data) {
      // Build HTML table for print
      let tableHtml = `
        <html>
        <head>
          <title>Transactions Export</title>
          <style>
            body { font-family: Arial, sans-serif; padding: 20px; }
            h1 { color: #333; font-size: 20px; margin-bottom: 20px; }
            table { width: 100%; border-collapse: collapse; font-size: 11px; }
            th { background: #4f8cff; color: white; padding: 8px 6px; text-align: left; font-weight: 600; }
            td { padding: 6px; border-bottom: 1px solid #e2e8f0; text-align: left; }
            tr:nth-child(even) { background: #f8f9fa; }
            .status-badge { display: inline-block; padding: 2px 10px; border-radius: 20px; font-size: 10px; font-weight: 500; }
            .status-in-progress { background: #cce5ff; color: #004085; }
            .status-completed { background: #d4edda; color: #155724; }
            .paid-yes { background: #d4edda; color: #155724; }
            .paid-no { background: #f8d7da; color: #721c24; }
            .footer { margin-top: 20px; color: #666; font-size: 10px; text-align: center; border-top: 1px solid #e2e8f0; padding-top: 15px; }
            .amount { font-weight: 600; }
            .service-code { font-family: 'Courier New', monospace; font-weight: bold; background: #f0f4ff; padding: 2px 8px; border-radius: 4px; }
            @media print { body { padding: 10px; } table { font-size: 10px; } }
          </style>
        </head>
        <body>
          <h1>📊 Transactions Report</h1>
          <p style="color: #666; margin-bottom: 15px;">Generated on: ${new Date().toLocaleString()}</p>
          <table>
            <thead>
              <tr>
                <th>Service Code</th>
                <th>Services</th>
                <th>Amount (₱)</th>
                <th>Bay</th>
                <th>Car Model</th>
                <th>Date In</th>
                <th>Time In</th>
                <th>Date Completed</th>
                <th>Time Completed</th>
                <th>Status</th>
                <th>Paid</th>
              </tr>
            </thead>
            <tbody>
      `;

      data.forEach(item => {
        let servicesValue = item['Services'] || '';
        if (Array.isArray(servicesValue)) {
          servicesValue = servicesValue.join(', ');
        }
        const statusClass = (item['Status'] || '').toLowerCase().replace(' ', '-');
        const paidClass = (item['Paid'] || '').toLowerCase();
        tableHtml += `
          <tr>
            <td><span class="service-code">${item['Service Code'] || '-'}</span></td>
            <td>${servicesValue}</td>
            <td class="amount">₱${item['Amount'] || '0.00'}</td>
            <td>${item['Bay'] || ''}</td>
            <td>${item['Car Model'] || ''}</td>
            <td>${item['Date In'] || ''}</td>
            <td>${item['Time In'] || ''}</td>
            <td>${item['Date Completed'] || '-'}</td>
            <td>${item['Time Completed'] || '-'}</td>
            <td><span class="status-badge status-${statusClass}">${item['Status'] || ''}</span></td>
            <td><span class="paid-badge paid-${paidClass}">${item['Paid'] || ''}</span></td>
          </tr>
        `;
      });

      tableHtml += `
            </tbody>
          </table>
          <div class="footer">Total Transactions: ${data.length} | Exported from Transaction Management System</div>
          <script>
            window.onload = function() {
              window.print();
              setTimeout(function() { window.close(); }, 2000);
            };
          <\/script>
        </body>
        </html>
      `;

      const printWindow = window.open('', '_blank', 'width=1024,height=768');
      if (!printWindow) {
        showError('Please allow popups for PDF export');
        return;
      }
      printWindow.document.write(tableHtml);
      printWindow.document.close();
    }

    // ========== FETCH ALL TRANSACTIONS FOR EXPORT ==========
    async function fetchAllTransactionsForExport() {
      try {
        const hasFilters = Object.keys(currentFilters).length > 0;

        let url;
        if (hasFilters) {
          // Use filter endpoint with export flag to get all matching records
          const params = new URLSearchParams(currentFilters);
          params.set('export', 'true');
          url = `/transactions/filter?${params.toString()}`;
        } else {
          // Use dedicated export endpoint
          url = `/transactions/export`;
        }

        const response = await fetch(url, {
          headers: {
            'Accept': 'application/json'
          }
        });

        if (!response.ok) {
          throw new Error('Failed to fetch transactions for export');
        }

        const result = await response.json();

        if (result.success) {
          return result.transactions;
        } else {
          throw new Error(result.message || 'Failed to fetch transactions');
        }
      } catch (error) {
        console.error('Error fetching transactions for export:', error);
        throw error;
      }
    }

    // ========== EXPORT FUNCTIONALITY WITH PREVIEW ==========
    const exportBtn = document.getElementById('exportBtn');
    const exportModalElement = document.getElementById('exportModal');
    const exportModal = new bootstrap.Modal(exportModalElement, {
      backdrop: 'static',
      keyboard: true,
      focus: true
    });
    const confirmExportBtn = document.getElementById('confirmExportBtn');
    const exportCount = document.getElementById('exportCount');
    const exportOptionsContainer = document.getElementById('exportOptionsContainer');
    const exportPreviewContainer = document.getElementById('exportPreviewContainer');
    const exportPreviewContent = document.getElementById('exportPreviewContent');
    const previewFormatLabel = document.getElementById('previewFormatLabel');
    const backToOptionsBtn = document.getElementById('backToOptionsBtn');
    let selectedExportFormat = null;
    let currentPreviewData = null;
    let currentTransactionsData = [];

    // Export option cards
    const exportCards = document.querySelectorAll('.export-option-card');

    // Helper function to format services array for export
    function formatServicesForExport(services) {
      if (!services) return '';
      if (Array.isArray(services)) {
        return services.join(', ');
      }
      // If it's a string, try to parse it
      try {
        const parsed = JSON.parse(services);
        if (Array.isArray(parsed)) {
          return parsed.join(', ');
        }
        return services;
      } catch (e) {
        return services;
      }
    }

    // Update export count - fetches actual count from server
    async function updateExportCount() {
      try {
        const hasFilters = Object.keys(currentFilters).length > 0;
        let url;
        if (hasFilters) {
          const params = new URLSearchParams(currentFilters);
          params.set('count_only', 'true');
          url = `/transactions/filter?${params.toString()}`;
        } else {
          url = `/transactions/export?count_only=true`;
        }

        const response = await fetch(url, {
          headers: {
            'Accept': 'application/json'
          }
        });

        if (!response.ok) {
          throw new Error('Failed to get count');
        }

        const result = await response.json();
        if (result.success) {
          const count = result.count || 0;
          exportCount.textContent = count > 0 ? `${count} ` : '0 ';
          return count;
        } else {
          throw new Error(result.message || 'Failed to get count');
        }
      } catch (error) {
        console.error('Error getting export count:', error);
        // Fallback to table row count
        const rows = tableBody.querySelectorAll('tr');
        const hasEmptyMessage = rows.length === 1 && rows[0].querySelector('td[colspan="12"]');
        const actualCount = hasEmptyMessage ? 0 : rows.length;
        exportCount.textContent = actualCount > 0 ? `${actualCount} ` : '0 ';
        return actualCount;
      }
    }

    // Open export modal
    exportBtn.addEventListener('click', function() {
      selectedExportFormat = null;
      confirmExportBtn.disabled = true;
      confirmExportBtn.innerHTML = '<i class="bi bi-download me-1"></i> Download';
      exportCards.forEach(card => card.classList.remove('selected'));
      showExportOptionsView();
      // Update count with actual total
      updateExportCount();
      exportModal.show();
    });

    // Handle export option card selection
    exportCards.forEach(card => {
      card.addEventListener('click', function() {
        exportCards.forEach(c => c.classList.remove('selected'));
        this.classList.add('selected');
        selectedExportFormat = this.dataset.format;
        // Generate preview
        generatePreview(selectedExportFormat);
      });
    });

    // Generate preview - fetches all data from server
    async function generatePreview(format) {
      // Show preview container, hide options
      exportOptionsContainer.style.display = 'none';
      exportPreviewContainer.style.display = 'block';

      // Update label
      previewFormatLabel.textContent = format === 'excel' ? 'Excel (.xlsx)' : 'PDF (.pdf)';

      // Show loading state
      exportPreviewContent.innerHTML = `
        <div class="text-center py-5">
          <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Loading preview...</span>
          </div>
          <p class="text-muted mt-2">Loading all transactions...</p>
        </div>
      `;

      try {
        // Fetch all transactions for export
        const transactions = await fetchAllTransactionsForExport();

        if (!transactions || transactions.length === 0) {
          exportPreviewContent.innerHTML = `
            <div class="text-center py-5 text-muted">
              <i class="bi bi-inbox fs-1 d-block mb-3"></i>
              <p>No transactions to export</p>
            </div>
          `;
          confirmExportBtn.disabled = true;
          return;
        }

        // Store the data for export
        currentTransactionsData = transactions;

        // Update count
        exportCount.textContent = `${transactions.length} `;

        // Generate preview based on format
        if (format === 'excel') {
          generateExcelPreview(transactions);
        } else if (format === 'pdf') {
          generatePDFPreview(transactions);
        }
        confirmExportBtn.disabled = false;
      } catch (error) {
        console.error('Preview generation error:', error);
        exportPreviewContent.innerHTML = `
          <div class="text-center py-5 text-danger">
            <i class="bi bi-exclamation-triangle-fill fs-1 d-block mb-3"></i>
            <p>Error loading transactions. Please try again.</p>
            <p class="small text-muted">${error.message}</p>
          </div>
        `;
        confirmExportBtn.disabled = true;
      }
    }

    // Generate Excel preview - shows realistic Excel-like preview
    function generateExcelPreview(data) {
      // Show Excel-like preview with proper formatting
      let html = `
        <div class="excel-preview-container">
          <div class="excel-preview-toolbar">
            <span class="excel-preview-title">
              <i class="bi bi-file-earmark-excel" style="color: #217346;"></i>
              Transactions.xlsx
            </span>
            <span class="excel-preview-sheet">Sheet1</span>
          </div>
          <div class="excel-preview-body">
            <div class="table-responsive">
              <table class="table table-bordered table-sm excel-preview-table">
                <thead>
                  <tr>
                    <th style="background: #e2e8f0; font-weight: 700; color: #1a1a2e; text-align: center; padding: 6px 4px; font-size: 0.7rem; border: 1px solid #cbd5e1;">#</th>
                    <th style="background: #e2e8f0; font-weight: 700; color: #1a1a2e; text-align: center; padding: 6px 4px; font-size: 0.7rem; border: 1px solid #cbd5e1;">Service Code</th>
                    <th style="background: #e2e8f0; font-weight: 700; color: #1a1a2e; text-align: center; padding: 6px 4px; font-size: 0.7rem; border: 1px solid #cbd5e1;">Services</th>
                    <th style="background: #e2e8f0; font-weight: 700; color: #1a1a2e; text-align: center; padding: 6px 4px; font-size: 0.7rem; border: 1px solid #cbd5e1;">Amount (₱)</th>
                    <th style="background: #e2e8f0; font-weight: 700; color: #1a1a2e; text-align: center; padding: 6px 4px; font-size: 0.7rem; border: 1px solid #cbd5e1;">Bay</th>
                    <th style="background: #e2e8f0; font-weight: 700; color: #1a1a2e; text-align: center; padding: 6px 4px; font-size: 0.7rem; border: 1px solid #cbd5e1;">Car Model</th>
                    <th style="background: #e2e8f0; font-weight: 700; color: #1a1a2e; text-align: center; padding: 6px 4px; font-size: 0.7rem; border: 1px solid #cbd5e1;">Date In</th>
                    <th style="background: #e2e8f0; font-weight: 700; color: #1a1a2e; text-align: center; padding: 6px 4px; font-size: 0.7rem; border: 1px solid #cbd5e1;">Time In</th>
                    <th style="background: #e2e8f0; font-weight: 700; color: #1a1a2e; text-align: center; padding: 6px 4px; font-size: 0.7rem; border: 1px solid #cbd5e1;">Date Completed</th>
                    <th style="background: #e2e8f0; font-weight: 700; color: #1a1a2e; text-align: center; padding: 6px 4px; font-size: 0.7rem; border: 1px solid #cbd5e1;">Time Completed</th>
                    <th style="background: #e2e8f0; font-weight: 700; color: #1a1a2e; text-align: center; padding: 6px 4px; font-size: 0.7rem; border: 1px solid #cbd5e1;">Status</th>
                    <th style="background: #e2e8f0; font-weight: 700; color: #1a1a2e; text-align: center; padding: 6px 4px; font-size: 0.7rem; border: 1px solid #cbd5e1;">Paid</th>
                  </tr>
                </thead>
                <tbody>
      `;

      // Show all data in preview (but limit to 100 rows for performance)
      const previewData = data.slice(0, 100);
      previewData.forEach((item, index) => {
        let servicesValue = item['Services'] || '';
        if (Array.isArray(servicesValue)) {
          servicesValue = servicesValue.join(', ');
        }
        // Alternate row colors for Excel-like feel
        const rowColor = index % 2 === 0 ? '#ffffff' : '#f8fafc';
        html += `
          <tr style="background: ${rowColor};">
            <td style="text-align: center; padding: 4px 4px; font-size: 0.7rem; border: 1px solid #e2e8f0; color: #64748b;">${index + 1}</td>
            <td style="text-align: center; padding: 4px 4px; font-size: 0.7rem; border: 1px solid #e2e8f0;"><span class="service-code-badge">${escapeHtml(item['Service Code'] || '-')}</span></td>
            <td style="text-align: left; padding: 4px 4px; font-size: 0.7rem; border: 1px solid #e2e8f0;">${escapeHtml(servicesValue)}</td>
            <td style="text-align: right; padding: 4px 4px; font-size: 0.7rem; border: 1px solid #e2e8f0; font-weight: 600;">${escapeHtml(item['Amount'] || '0.00')}</td>
            <td style="text-align: center; padding: 4px 4px; font-size: 0.7rem; border: 1px solid #e2e8f0;">${escapeHtml(item['Bay'] || '')}</td>
            <td style="text-align: left; padding: 4px 4px; font-size: 0.7rem; border: 1px solid #e2e8f0;">${escapeHtml(item['Car Model'] || '')}</td>
            <td style="text-align: center; padding: 4px 4px; font-size: 0.7rem; border: 1px solid #e2e8f0;">${escapeHtml(item['Date In'] || '')}</td>
            <td style="text-align: center; padding: 4px 4px; font-size: 0.7rem; border: 1px solid #e2e8f0;">${escapeHtml(item['Time In'] || '')}</td>
            <td style="text-align: center; padding: 4px 4px; font-size: 0.7rem; border: 1px solid #e2e8f0;">${escapeHtml(item['Date Completed'] || '-')}</td>
            <td style="text-align: center; padding: 4px 4px; font-size: 0.7rem; border: 1px solid #e2e8f0;">${escapeHtml(item['Time Completed'] || '-')}</td>
            <td style="text-align: center; padding: 4px 4px; font-size: 0.7rem; border: 1px solid #e2e8f0;">${getStatusBadge(item['Status'] || '')}</td>
            <td style="text-align: center; padding: 4px 4px; font-size: 0.7rem; border: 1px solid #e2e8f0;">${getPaidBadge(item['Paid'] || '')}</td>
          </tr>
        `;
      });

      // Add summary row at bottom (like Excel footer)
      const totalAmount = previewData.reduce((sum, item) => sum + parseFloat(item['Amount'] || 0), 0);
      html += `
                </tbody>
                <tfoot>
                  <tr style="background: #e2e8f0; font-weight: 600;">
                    <td colspan="3" style="text-align: right; padding: 6px 4px; font-size: 0.7rem; border: 1px solid #cbd5e1;">TOTAL:</td>
                    <td style="text-align: right; padding: 6px 4px; font-size: 0.7rem; border: 1px solid #cbd5e1; font-weight: 700; color: #1a1a2e;">₱${totalAmount.toFixed(2)}</td>
                    <td colspan="8" style="padding: 6px 4px; font-size: 0.7rem; border: 1px solid #cbd5e1; text-align: right; color: #64748b;">
                      Total Rows: ${data.length}
                    </td>
                  </tr>
                </tfoot>
              </table>
            </div>
          </div>
          <div class="excel-preview-footer">
            <span class="text-muted small">
              <i class="bi bi-info-circle me-1"></i>
              ${data.length > 100 ? `Showing first 100 of ${data.length} rows. ` : ''}
              Full Excel file will contain all ${data.length} transaction${data.length !== 1 ? 's' : ''}.
            </span>
          </div>
        </div>
      `;

      exportPreviewContent.innerHTML = html;
    }

    // Generate PDF preview - shows realistic PDF-like preview
    function generatePDFPreview(data) {
      const now = new Date();
      const formattedDate = now.toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
      });

      const totalAmount = data.reduce((sum, item) => sum + parseFloat(item['Amount'] || 0), 0);
      const previewData = data.slice(0, 30); // Show max 30 rows in PDF preview

      let html = `
        <div class="pdf-preview-container">
          <!-- PDF Header -->
          <div class="pdf-preview-header">
            <div class="pdf-header-top">
              <div class="pdf-header-title">
                <h5 class="mb-0">📊 Transactions Report</h5>
              </div>
              <div class="pdf-header-meta">
                <span class="badge bg-primary">PDF Preview</span>
              </div>
            </div>
            <div class="pdf-header-divider"></div>
            <div class="pdf-header-info">
              <div class="row">
                <div class="col-6">
                  <small class="text-muted">
                    <strong>Generated:</strong> ${formattedDate}
                  </small>
                </div>
                <div class="col-6 text-end">
                  <small class="text-muted">
                    <strong>Total Records:</strong> ${data.length}
                  </small>
                </div>
              </div>
            </div>
          </div>
          
          <!-- PDF Table -->
          <div class="pdf-preview-body">
            <div class="table-responsive">
              <table class="table table-bordered table-sm pdf-preview-table">
                <thead>
                  <tr>
                    <th style="background: #4f8cff; color: #ffffff; font-weight: 600; text-align: center; padding: 6px 4px; font-size: 0.65rem; border: 1px solid #4f8cff;">#</th>
                    <th style="background: #4f8cff; color: #ffffff; font-weight: 600; text-align: center; padding: 6px 4px; font-size: 0.65rem; border: 1px solid #4f8cff;">Service Code</th>
                    <th style="background: #4f8cff; color: #ffffff; font-weight: 600; text-align: center; padding: 6px 4px; font-size: 0.65rem; border: 1px solid #4f8cff;">Services</th>
                    <th style="background: #4f8cff; color: #ffffff; font-weight: 600; text-align: center; padding: 6px 4px; font-size: 0.65rem; border: 1px solid #4f8cff;">Amount</th>
                    <th style="background: #4f8cff; color: #ffffff; font-weight: 600; text-align: center; padding: 6px 4px; font-size: 0.65rem; border: 1px solid #4f8cff;">Bay</th>
                    <th style="background: #4f8cff; color: #ffffff; font-weight: 600; text-align: center; padding: 6px 4px; font-size: 0.65rem; border: 1px solid #4f8cff;">Car Model</th>
                    <th style="background: #4f8cff; color: #ffffff; font-weight: 600; text-align: center; padding: 6px 4px; font-size: 0.65rem; border: 1px solid #4f8cff;">Date In</th>
                    <th style="background: #4f8cff; color: #ffffff; font-weight: 600; text-align: center; padding: 6px 4px; font-size: 0.65rem; border: 1px solid #4f8cff;">Time In</th>
                    <th style="background: #4f8cff; color: #ffffff; font-weight: 600; text-align: center; padding: 6px 4px; font-size: 0.65rem; border: 1px solid #4f8cff;">Status</th>
                    <th style="background: #4f8cff; color: #ffffff; font-weight: 600; text-align: center; padding: 6px 4px; font-size: 0.65rem; border: 1px solid #4f8cff;">Paid</th>
                  </tr>
                </thead>
                <tbody>
      `;

      previewData.forEach((item, index) => {
        let servicesValue = item['Services'] || '';
        if (Array.isArray(servicesValue)) {
          servicesValue = servicesValue.join(', ');
        }
        const rowBg = index % 2 === 0 ? '#ffffff' : '#f8fafc';
        html += `
          <tr style="background: ${rowBg};">
            <td style="text-align: center; padding: 4px 4px; font-size: 0.65rem; border: 1px solid #e2e8f0; color: #64748b;">${index + 1}</td>
            <td style="text-align: center; padding: 4px 4px; font-size: 0.65rem; border: 1px solid #e2e8f0;"><span class="service-code-badge">${escapeHtml(item['Service Code'] || '-')}</span></td>
            <td style="text-align: left; padding: 4px 4px; font-size: 0.65rem; border: 1px solid #e2e8f0;">${escapeHtml(servicesValue)}</td>
            <td style="text-align: right; padding: 4px 4px; font-size: 0.65rem; border: 1px solid #e2e8f0; font-weight: 600;">₱${escapeHtml(item['Amount'] || '0.00')}</td>
            <td style="text-align: center; padding: 4px 4px; font-size: 0.65rem; border: 1px solid #e2e8f0;">${escapeHtml(item['Bay'] || '')}</td>
            <td style="text-align: left; padding: 4px 4px; font-size: 0.65rem; border: 1px solid #e2e8f0;">${escapeHtml(item['Car Model'] || '')}</td>
            <td style="text-align: center; padding: 4px 4px; font-size: 0.65rem; border: 1px solid #e2e8f0;">${escapeHtml(item['Date In'] || '')}</td>
            <td style="text-align: center; padding: 4px 4px; font-size: 0.65rem; border: 1px solid #e2e8f0;">${escapeHtml(item['Time In'] || '')}</td>
            <td style="text-align: center; padding: 4px 4px; font-size: 0.65rem; border: 1px solid #e2e8f0;">${getStatusBadge(item['Status'] || '')}</td>
            <td style="text-align: center; padding: 4px 4px; font-size: 0.65rem; border: 1px solid #e2e8f0;">${getPaidBadge(item['Paid'] || '')}</td>
          </tr>
        `;
      });

      // Show message if there are more rows
      if (data.length > 30) {
        html += `
          <tr>
            <td colspan="10" style="text-align: center; padding: 8px 4px; font-size: 0.7rem; border: 1px solid #e2e8f0; color: #64748b; font-style: italic;">
              ... and ${data.length - 30} more rows
            </td>
          </tr>
        `;
      }

      html += `
                </tbody>
              </table>
            </div>
          </div>
          
          <!-- PDF Footer -->
          <div class="pdf-preview-footer">
            <div class="row">
              <div class="col-6">
                <small class="text-muted">
                  <strong>Total Transactions:</strong> ${data.length}
                </small>
              </div>
              <div class="col-6 text-end">
                <small class="text-muted">
                  <strong>Total Amount:</strong> ₱${totalAmount.toFixed(2)}
                </small>
              </div>
            </div>
            <div class="pdf-footer-divider"></div>
            <div class="text-center">
              <small class="text-muted" style="font-size: 0.6rem;">
                ${data.length > 30 ? `Showing first 30 of ${data.length} rows. ` : ''}
                Exported from Transaction Management System
              </small>
            </div>
          </div>
        </div>
      `;

      exportPreviewContent.innerHTML = html;
    }

    // Show export options view
    function showExportOptionsView() {
      exportOptionsContainer.style.display = 'block';
      exportPreviewContainer.style.display = 'none';
      confirmExportBtn.innerHTML = '<i class="bi bi-download me-1"></i> Download';
      confirmExportBtn.disabled = true;
    }

    // Back to options
    function backToOptions() {
      showExportOptionsView();
      exportCards.forEach(c => c.classList.remove('selected'));
      selectedExportFormat = null;
      currentTransactionsData = [];
    }

    backToOptionsBtn.addEventListener('click', backToOptions);

    // Handle export confirmation (Download)
    confirmExportBtn.addEventListener('click', function() {
      if (!selectedExportFormat) {
        showError('Please select an export format');
        return;
      }

      if (currentTransactionsData.length === 0) {
        showError('No transactions to export');
        return;
      }

      // Disable button and show loading state
      confirmExportBtn.disabled = true;
      const originalBtnHtml = confirmExportBtn.innerHTML;
      confirmExportBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Generating...';

      // Determine export type and call the appropriate function
      setTimeout(() => {
        try {
          if (selectedExportFormat === 'excel') {
            exportToExcel(currentTransactionsData);
          } else if (selectedExportFormat === 'pdf') {
            exportToPDF(currentTransactionsData);
          }
          exportModal.hide();
          showSuccess(`Successfully exported ${currentTransactionsData.length} transactions as ${selectedExportFormat.toUpperCase()}`);
          // Reset after export
          setTimeout(() => {
            backToOptions();
          }, 500);
        } catch (error) {
          console.error('Export error:', error);
          showError('An error occurred during export. Please try again.');
        } finally {
          confirmExportBtn.disabled = false;
          confirmExportBtn.innerHTML = originalBtnHtml;
        }
      }, 500);
    });

    // Reset export modal state when hidden
    exportModalElement.addEventListener('hidden.bs.modal', function() {
      selectedExportFormat = null;
      confirmExportBtn.disabled = true;
      confirmExportBtn.innerHTML = '<i class="bi bi-download me-1"></i> Download';
      exportCards.forEach(card => card.classList.remove('selected'));
      currentTransactionsData = [];
      showExportOptionsView();
    });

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

      // Reset to page 1 and reload
      currentPage = 1;
      loadPage(1);

      filterModal.hide();
      showInfo('Filters cleared');
    });

    async function applyFilter(filters) {
      try {
        // Reset to page 1 when applying filters
        currentPage = 1;

        const params = new URLSearchParams(filters);
        params.set('page', currentPage);

        // Show loading state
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

          if (result.pagination) {
            totalPages = result.pagination.total_pages;
            totalCount = result.pagination.total_count;
            currentPage = result.pagination.current_page;
            renderPagination(currentPage, totalPages);
            updatePaginationInfo(currentPage, totalPages, totalCount);
          }

          const count = result.transactions.length;
          showInfo(`Found ${count} transaction${count !== 1 ? 's' : ''}`);

          // Scroll to top of table
          const tableResponsive = document.querySelector('.table-responsive');
          if (tableResponsive) {
            tableResponsive.scrollIntoView({
              behavior: 'smooth',
              block: 'start'
            });
          }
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

    // ========== TABLE SORTING FUNCTION ==========

    function sortTableRows() {
      const rows = Array.from(tableBody.querySelectorAll('tr'));
      // Filter out the empty message row if present
      const dataRows = rows.filter(row => !row.querySelector('td[colspan="12"]'));

      if (dataRows.length === 0) return;

      // Sort rows by date_in (descending) and then by time_in (descending)
      dataRows.sort((a, b) => {
        const dateA = a.dataset.dateIn || '';
        const dateB = b.dataset.dateIn || '';
        const timeA = a.dataset.timeIn || '';
        const timeB = b.dataset.timeIn || '';

        // Compare dates first
        if (dateA !== dateB) {
          return dateB.localeCompare(dateA); // Descending
        }
        // If dates are equal, compare times
        return timeB.localeCompare(timeA); // Descending
      });

      // Re-append rows in sorted order
      dataRows.forEach(row => {
        tableBody.appendChild(row);
      });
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
        // Store raw date/time for sorting (use the original format from database)
        row.dataset.dateIn = transaction.date_in_raw || transaction.date_in;
        row.dataset.timeIn = transaction.time_in_raw || transaction.time_in;
        row.style.opacity = '0';
        row.style.transform = 'translateY(-20px)';
        row.style.transition = 'all 0.3s ease';

        // Build services HTML
        let servicesHtml = '<span class="text-muted">-</span>';
        if (transaction.services && transaction.services.length > 0) {
          servicesHtml = '<div class="service-tags-container">';
          transaction.services.forEach(service => {
            servicesHtml += `<span class="service-tag">${escapeHtml(service)}</span>`;
          });
          servicesHtml += '</div>';
        }

        row.innerHTML = `
          <td class="text-center"><span class="service-code-badge">${escapeHtml(transaction.service_code || '-')}</span></td>
          <td class="text-center">${servicesHtml}</td>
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
              ${isAdmin ? `<button class="btn btn-outline-danger delete-transaction" data-id="${transaction.id}" title="Delete">
                <i class="bi bi-trash"></i>
              </button>` : ''}
            </div>
          </td>
        `;

        // Add event listeners to the new buttons
        row.querySelector('.edit-transaction').addEventListener('click', function() {
          const id = this.dataset.id;
          editTransaction(id);
        });

        if (isAdmin) {
          row.querySelector('.delete-transaction').addEventListener('click', function() {
            const id = this.dataset.id;
            confirmDeleteTransaction(id);
          });
        }

        tableBody.appendChild(row);

        // Trigger reflow for animation
        void row.offsetHeight;
        row.style.opacity = '1';
        row.style.transform = 'translateY(0)';
      });

      // Ensure rows are sorted after rendering
      sortTableRows();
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

    // ========== TABLE MANAGEMENT FUNCTIONS ==========

    function addTransactionRow(transaction) {
      const emptyRow = tableBody.querySelector('tr td[colspan="12"]');
      if (emptyRow) {
        tableBody.innerHTML = '';
      }

      const row = document.createElement('tr');
      row.dataset.id = transaction.id;
      row.dataset.dateIn = transaction.date_in_raw || transaction.date_in;
      row.dataset.timeIn = transaction.time_in_raw || transaction.time_in;
      row.style.opacity = '0';
      row.style.transform = 'translateY(-20px)';
      row.style.transition = 'all 0.3s ease';

      // Build services HTML
      let servicesHtml = '<span class="text-muted">-</span>';
      if (transaction.services && transaction.services.length > 0) {
        servicesHtml = '<div class="service-tags-container">';
        transaction.services.forEach(service => {
          servicesHtml += `<span class="service-tag">${escapeHtml(service)}</span>`;
        });
        servicesHtml += '</div>';
      }

      row.innerHTML = `
        <td class="text-center"><span class="service-code-badge">${escapeHtml(transaction.service_code || '-')}</span></td>
        <td class="text-center">${servicesHtml}</td>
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
            ${isAdmin ? `<button class="btn btn-outline-danger delete-transaction" data-id="${transaction.id}" title="Delete">
              <i class="bi bi-trash"></i>
            </button>` : ''}
          </div>
        </td>
      `;

      // Add event listeners to the new buttons
      row.querySelector('.edit-transaction').addEventListener('click', function() {
        const id = this.dataset.id;
        editTransaction(id);
      });

      if (isAdmin) {
        row.querySelector('.delete-transaction').addEventListener('click', function() {
          const id = this.dataset.id;
          confirmDeleteTransaction(id);
        });
      }

      // Append row and trigger animation
      tableBody.appendChild(row);

      // Trigger reflow for animation
      void row.offsetHeight;
      row.style.opacity = '1';
      row.style.transform = 'translateY(0)';

      // Sort the table rows
      sortTableRows();

      return row;
    }

    // Update an existing row
    function updateTransactionRow(transaction) {
      const existingRow = document.querySelector(`tr[data-id="${transaction.id}"]`);
      if (existingRow) {
        const cells = existingRow.querySelectorAll('td');
        if (cells.length >= 11) {
          // Update service code
          cells[0].innerHTML = `<span class="service-code-badge">${escapeHtml(transaction.service_code || '-')}</span>`;

          // Update services
          let servicesHtml = '<span class="text-muted">-</span>';
          if (transaction.services && transaction.services.length > 0) {
            servicesHtml = '<div class="service-tags-container">';
            transaction.services.forEach(service => {
              servicesHtml += `<span class="service-tag">${escapeHtml(service)}</span>`;
            });
            servicesHtml += '</div>';
          }
          cells[1].innerHTML = servicesHtml;
          cells[2].textContent = `₱${transaction.amount}`;
          cells[3].textContent = transaction.bay;
          cells[4].textContent = transaction.car_model;
          cells[5].textContent = transaction.date_in;
          cells[6].textContent = transaction.time_in;
          cells[7].textContent = transaction.date_completed || '-';
          cells[8].textContent = transaction.time_completed || '-';
          cells[9].innerHTML = getStatusBadge(transaction.status);
          cells[10].innerHTML = getPaidBadge(transaction.paid);

          // Update sorting data attributes
          existingRow.dataset.dateIn = transaction.date_in_raw || transaction.date_in;
          existingRow.dataset.timeIn = transaction.time_in_raw || transaction.time_in;

          // Highlight the updated row
          existingRow.style.transition = 'all 0.3s ease';
          existingRow.style.backgroundColor = '#d4edda';
          setTimeout(() => {
            existingRow.style.backgroundColor = '';
          }, 2000);

          // Re-sort the table
          sortTableRows();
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

    // ========== DELETE TRANSACTION CONFIRMATION ==========

    // Delete transaction - shows modal instead of alert
    function confirmDeleteTransaction(id) {
      // Get transaction details for the modal
      const row = document.querySelector(`tr[data-id="${id}"]`);
      if (row) {
        const cells = row.querySelectorAll('td');
        const serviceCode = cells[0].textContent.trim() || '-';
        const services = cells[1].textContent.trim() || 'No services';
        const amount = cells[2].textContent.trim();
        const carModel = cells[4].textContent.trim();

        // Set modal message with details
        deleteModalMessage.textContent = `Are you sure you want to delete this transaction?`;
        deleteModalDetails.innerHTML = `
          <div class="mt-2">
            <span class="badge bg-light text-dark me-1">Code: ${serviceCode}</span>
            <span class="badge bg-light text-dark me-1">Services: ${services}</span>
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

          // Update pagination after deletion
          totalCount--;
          const newTotalPages = Math.max(1, Math.ceil(totalCount / perPage));
          if (newTotalPages !== totalPages) {
            totalPages = newTotalPages;
          }

          // Check if current page has no rows and we're not on page 1
          const rows = tableBody.querySelectorAll('tr');
          const hasEmptyMessage = rows.length === 1 && rows[0].querySelector('td[colspan="12"]');
          if (hasEmptyMessage && currentPage > 1) {
            // Go to previous page
            loadPage(currentPage - 1);
          } else {
            renderPagination(currentPage, totalPages);
            updatePaginationInfo(currentPage, totalPages, totalCount);
          }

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

      // Reset services
      selectedServices = [];
      renderTags();
      serviceTagsInput.value = '';
      hideServiceDropdown();
      newServiceContainer.style.display = 'none';
      newServiceInput.value = '';

      // Reset car model
      carHiddenInput.value = '';
      selectedCarId = null;
      selectedCarName = '';
      carSearchInput.value = '';
      carSearchInput.placeholder = 'Type to search or add car model...';
      carSearchInput.style.color = '#6b7280';

      document.getElementById('amount').value = '';
      document.getElementById('bay').value = '';
      document.getElementById('date_in').value = '';
      document.getElementById('time_in').value = '';
      document.getElementById('status').value = '';
      document.getElementById('paid').value = '';
      dateCompletedInput.value = '';
      timeCompletedInput.value = '';

      newCarContainer.style.display = 'none';
      newCarInput.value = '';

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

      // Populate services
      selectedServices = transaction.services || [];
      renderTags();

      // Populate car model
      selectCarOption(transaction.car_model, transaction.car_model, null);

      let amountValue = transaction.amount || '';
      amountValue = amountValue.replace(/[₱,]/g, '').trim();
      const amountFloat = parseFloat(amountValue);
      if (!isNaN(amountFloat) && amountFloat > 0) {
        // Format with proper currency formatting
        const cleanValue = amountValue;
        if (!cleanValue.includes('.')) {
          document.getElementById('amount').value = formatCurrency(cleanValue + '.00', true);
        } else {
          const parts = cleanValue.split('.');
          let decimalPart = parts[1] || '';
          if (decimalPart.length === 1) {
            decimalPart += '0';
          } else if (decimalPart.length === 0) {
            decimalPart = '00';
          } else if (decimalPart.length > 2) {
            decimalPart = decimalPart.substring(0, 2);
          }
          document.getElementById('amount').value = formatCurrency(parts[0] + '.' + decimalPart, true);
        }
      } else {
        document.getElementById('amount').value = '';
      }

      document.getElementById('bay').value = transaction.bay;

      // Handle date_in - try to parse from various formats
      let dateInValue = transaction.date_in;
      if (dateInValue) {
        // If it's already in YYYY-MM-DD format, use it directly
        if (dateInValue.match(/^\d{4}-\d{2}-\d{2}$/)) {
          document.getElementById('date_in').value = dateInValue;
        } else {
          // Try to parse and format
          const formatted = formatDateForInput(dateInValue);
          document.getElementById('date_in').value = formatted;
        }
      }

      // Handle time_in
      let timeInValue = transaction.time_in;
      if (timeInValue) {
        // If it's already in HH:MM format, use it directly
        if (timeInValue.match(/^\d{2}:\d{2}$/)) {
          document.getElementById('time_in').value = timeInValue;
        } else {
          const formatted = formatTimeForInput(timeInValue);
          document.getElementById('time_in').value = formatted;
        }
      }

      document.getElementById('status').value = transaction.status;
      document.getElementById('paid').value = transaction.paid || 'No';

      // Set date_completed and time_completed based on status
      if (transaction.status === 'Completed') {
        // If transaction has date_completed and time_completed, use them
        if (transaction.date_completed && transaction.date_completed !== '-') {
          const formatted = formatDateForInput(transaction.date_completed);
          document.getElementById('date_completed').value = formatted;
        } else {
          // Otherwise set to current date
          const now = new Date();
          const year = now.getFullYear();
          const month = String(now.getMonth() + 1).padStart(2, '0');
          const day = String(now.getDate()).padStart(2, '0');
          dateCompletedInput.value = `${year}-${month}-${day}`;
        }

        if (transaction.time_completed && transaction.time_completed !== '-') {
          const formatted = formatTimeForInput(transaction.time_completed);
          timeCompletedInput.value = formatted;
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

      newCarContainer.style.display = 'none';
      newCarInput.value = '';
    }

    // ========== CRUD OPERATIONS ==========

    // Save transaction (Create or Update)
    async function saveTransaction() {
      const serviceNames = selectedServices;
      const carValue = carHiddenInput.value;

      const formData = new FormData(form);
      formData.set('services', JSON.stringify(serviceNames));
      formData.set('car_model', carValue);

      // Get amount value - parse the formatted value to clean number
      const amountField = document.getElementById('amount');
      let amountValue = amountField.value.replace(/[₱,]/g, '').trim();
      if (amountValue === '' || amountValue === '.') {
        amountValue = '0';
      }
      formData.set('amount', amountValue);

      const data = Object.fromEntries(formData);

      if (!serviceNames || serviceNames.length === 0) {
        showError('At least one service is required');
        return;
      }

      // Validate service limit
      if (serviceNames.length > MAX_SERVICES) {
        showError(`Maximum of ${MAX_SERVICES} services allowed. You selected ${serviceNames.length}.`);
        return;
      }

      const required = ['amount', 'bay', 'car_model', 'date_in', 'time_in', 'status', 'paid'];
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

          // Add new services to dropdown if any
          if (result.newServices && result.newServices.length > 0) {
            result.newServices.forEach(newService => {
              const exists = allServices.some(s => s.name === newService.name);
              if (!exists) {
                allServices.push({
                  id: newService.id,
                  name: newService.name
                });
              }
            });
          }

          if (result.newCarModel) {
            const phpOptionsContainer = document.querySelector('#carOptions .dropdown-options-scroll');
            const options = phpOptionsContainer.querySelectorAll('.dropdown-option');
            let exists = false;
            for (let i = 0; i < options.length; i++) {
              if (options[i].dataset.value === result.newCarModel.name) {
                exists = true;
                break;
              }
            }
            if (!exists) {
              const newOption = document.createElement('div');
              newOption.className = 'dropdown-option';
              newOption.dataset.value = result.newCarModel.name;
              newOption.dataset.carId = result.newCarModel.id;
              newOption.textContent = result.newCarModel.name;
              const addNewOption = phpOptionsContainer.querySelector('.add-new-option');
              phpOptionsContainer.insertBefore(newOption, addNewOption);
            }
          }

          // Close modal first
          modal.hide();

          // Update pagination and refresh view
          if (Object.keys(currentFilters).length > 0) {
            // If filters are active, re-apply them
            await applyFilter(currentFilters);
          } else {
            // For both edit and create, refresh the current page
            // This will update the pagination info and the table data
            await loadPage(currentPage);
          }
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
          // Service Code is at index 0, Services at index 1
          const serviceCode = cells[0].textContent.trim() || '-';
          const serviceCell = cells[1];
          let serviceNames = [];
          const tagSpans = serviceCell.querySelectorAll('.service-tag');
          tagSpans.forEach(tag => {
            serviceNames.push(tag.textContent.trim());
          });

          // Get raw date/time from row data attributes if available
          const dateInRaw = row.dataset.dateIn || cells[5].textContent.trim();
          const timeInRaw = row.dataset.timeIn || cells[6].textContent.trim();

          const transaction = {
            id: id,
            service_code: serviceCode,
            services: serviceNames,
            amount: cells[2].textContent.trim(),
            bay: cells[3].textContent.trim(),
            car_model: cells[4].textContent.trim(),
            date_in: dateInRaw,
            time_in: timeInRaw,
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
    if (isAdmin) {
      document.querySelectorAll('.delete-transaction').forEach(btn => {
        btn.addEventListener('click', function() {
          const id = this.dataset.id;
          confirmDeleteTransaction(id);
        });
      });
    }

    // Enter key to submit form
    form.addEventListener('keypress', function(e) {
      if (e.key === 'Enter') {
        if (document.activeElement === serviceTagsInput || document.activeElement === newCarInput || document.activeElement === newServiceInput) {
          return;
        }
        e.preventDefault();
        saveTransaction();
      }
    });

    // Reset form when modal is hidden
    modalElement.addEventListener('hidden.bs.modal', function() {
      resetForm();
      closeCarDropdown();
      hideServiceDropdown();
      newServiceContainer.style.display = 'none';
      newServiceInput.value = '';
      carDisplay.classList.remove('active');
      carDropdownArrow.style.transform = 'translateY(-50%)';
    });

    // Modal animation setup
    modalElement.addEventListener('show.bs.modal', function() {
      modalElement.querySelector('.modal-content').style.opacity = '0';
      void modalElement.querySelector('.modal-content').offsetHeight;
    });

    modalElement.addEventListener('shown.bs.modal', function() {
      modalElement.querySelector('.modal-content').style.opacity = '';
      setTimeout(() => {
        serviceTagsInput.focus();
      }, 300);
    });

    // Filter modal animation
    filterModalElement.addEventListener('show.bs.modal', function() {
      filterModalElement.querySelector('.modal-content').style.opacity = '0';
      void filterModalElement.querySelector('.modal-content').offsetHeight;
    });

    filterModalElement.addEventListener('shown.bs.modal', function() {
      filterModalElement.querySelector('.modal-content').style.opacity = '';
    });

    // ========== PAGINATION EVENT LISTENER (Delegated) ==========

    paginationList.addEventListener('click', function(e) {
      const link = e.target.closest('a.page-link');
      if (!link) return;

      e.preventDefault();

      const page = parseInt(link.dataset.page);
      if (isNaN(page)) return;

      // Check if the parent li is disabled
      const parentLi = link.closest('li');
      if (parentLi && parentLi.classList.contains('disabled')) return;

      loadPage(page);
    });

    // ========== INITIALIZE PAGINATION ==========

    renderPagination(currentPage, totalPages);
    updatePaginationInfo(currentPage, totalPages, totalCount);

  });
</script>

</html>