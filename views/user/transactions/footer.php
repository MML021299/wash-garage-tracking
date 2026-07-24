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

    // ========== MULTI-SELECT SERVICE TAGS ==========
    const serviceTagsInput = document.getElementById('serviceTagsInput');
    const serviceTagsContainer = document.getElementById('serviceTagsContainer');
    const servicesHiddenInput = document.getElementById('services');
    const serviceTagsDisplay = document.getElementById('serviceTagsDisplay');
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

    // Insert after the service tags display
    const serviceWrapper = document.querySelector('.service-multi-select-wrapper');
    serviceWrapper.appendChild(newServiceContainer);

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
        placeholder.textContent = 'Type to search or add services...';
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

      if (selectedServices.length > 0) {
        serviceTagsInput.placeholder = 'Add another service...';
      } else {
        serviceTagsInput.placeholder = 'Type to search or add services...';
      }
    }

    function addService(serviceName) {
      const trimmed = serviceName.trim();
      if (!trimmed) return;
      if (selectedServices.includes(trimmed)) {
        showWarning(`"${trimmed}" is already added`);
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

    // ========== SERVICE DROPDOWN OVERLAY - MATCHING CAR MODEL STYLE ==========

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
      const rect = serviceTagsDisplay.getBoundingClientRect();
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
          option.textContent = service.name;
          option.dataset.name = service.name;
          option.style.padding = '10px 14px';
          option.style.fontSize = '0.9rem';
          option.style.color = '#1a1a1a';
          option.style.cursor = 'pointer';
          option.style.transition = 'all 0.15s ease';
          option.style.borderBottom = '1px solid #f3f4f6';
          option.style.minHeight = '44px';
          option.style.display = 'flex';
          option.style.alignItems = 'center';
          option.style.justifyContent = 'space-between';

          // Check if already selected
          if (selectedServices.includes(service.name)) {
            option.style.background = '#4f8cff';
            option.style.color = '#ffffff';
            option.style.fontWeight = '500';
            const checkmark = document.createElement('span');
            checkmark.textContent = '✓';
            checkmark.style.color = '#ffffff';
            checkmark.style.fontWeight = 'bold';
            option.appendChild(checkmark);
          }

          option.addEventListener('mouseenter', function() {
            if (!this.style.background.includes('#4f8cff')) {
              this.style.background = '#f0f7ff';
              this.style.color = '#4f8cff';
            }
          });
          option.addEventListener('mouseleave', function() {
            if (!this.style.background.includes('#4f8cff')) {
              this.style.background = '';
              this.style.color = '';
            }
          });
          option.addEventListener('click', function() {
            addService(this.dataset.name);
          });
          overlay.appendChild(option);
        });
      }

      // Add "Add New" button at the bottom - styled like car model
      const addDiv = document.createElement('div');
      addDiv.style.padding = '8px 12px';
      addDiv.style.borderTop = '2px solid #e2e8f0';
      addDiv.style.background = '#f8faff';
      addDiv.style.position = 'sticky';
      addDiv.style.bottom = '0';
      addDiv.style.display = 'flex';
      addDiv.style.justifyContent = 'flex-end';

      const addBtn = document.createElement('button');
      addBtn.type = 'button';
      addBtn.className = 'btn btn-sm btn-primary';
      addBtn.innerHTML = '<i class="bi bi-plus"></i> Add New Service';
      addBtn.style.fontSize = '0.8rem';
      addBtn.style.padding = '4px 12px';
      addBtn.style.borderRadius = '6px';
      addBtn.style.border = 'none';
      addBtn.style.background = 'linear-gradient(135deg, #4f8cff 0%, #3b6fd4 100%)';
      addBtn.style.color = 'white';
      addBtn.style.fontWeight = '600';
      addBtn.style.cursor = 'pointer';
      addBtn.style.transition = 'all 0.3s ease';

      addBtn.addEventListener('mouseenter', function() {
        this.style.transform = 'translateY(-2px)';
        this.style.boxShadow = '0 6px 20px rgba(79, 140, 255, 0.35)';
      });
      addBtn.addEventListener('mouseleave', function() {
        this.style.transform = 'translateY(0)';
        this.style.boxShadow = 'none';
      });

      addBtn.addEventListener('click', function(e) {
        e.stopPropagation();
        hideServiceDropdown();
        newServiceContainer.style.display = 'block';
        setTimeout(() => newServiceInput.focus(), 100);
      });
      addDiv.appendChild(addBtn);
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

    // ========== SERVICE CRUD (Add New Service) ==========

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

    // Click on the display area - show dropdown on click
    serviceTagsDisplay.addEventListener('click', function(e) {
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
      const wrapper = document.querySelector('.service-multi-select-wrapper');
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

    // ========== CAR MODEL DROPDOWN (unchanged from original) ==========

    // Car Model related elements
    const carDisplay = document.getElementById('carDisplay');
    const carHiddenInput = document.getElementById('car_model');
    const newCarContainer = document.getElementById('newCarInputContainer');
    const newCarInput = document.getElementById('newCarInput');
    const addCarBtn = document.getElementById('addCarBtn');
    const cancelCarBtn = document.getElementById('cancelCarBtn');
    const deleteCarBtn = document.getElementById('deleteCarBtn');
    let selectedCarId = null;
    let selectedCarName = '';
    let carOptionsData = [];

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
            label: opt.textContent.trim()
          });
        }
      });
      options.push({
        value: '__add_new__',
        carId: null,
        label: '➕ Add new car model...',
        isAddNew: true
      });
      return options;
    }

    function renderDropdownOverlay(options, selectedValue, type, displayElement) {
      // Remove existing overlay
      const existingOverlay = dropdownOverlayContainer.querySelector('.dropdown-options-overlay');
      if (existingOverlay) {
        existingOverlay.remove();
      }

      const overlay = document.createElement('div');
      overlay.className = 'dropdown-options-overlay';
      overlay.dataset.type = type;

      // Find the position of the display element
      const rect = displayElement.getBoundingClientRect();
      overlay.style.left = rect.left + 'px';
      overlay.style.top = (rect.bottom + 4) + 'px';
      overlay.style.width = rect.width + 'px';

      options.forEach(opt => {
        const optionEl = document.createElement('div');
        optionEl.className = 'dropdown-option';
        if (opt.value === selectedValue) {
          optionEl.classList.add('selected');
        }
        if (opt.isAddNew) {
          optionEl.classList.add('add-new-option');
        }
        optionEl.dataset.value = opt.value;
        if (opt.carId) optionEl.dataset.carId = opt.carId;
        optionEl.textContent = opt.label;

        optionEl.addEventListener('click', function(e) {
          e.stopPropagation();
          const value = this.dataset.value;
          if (value === '__add_new__') {
            closeDropdownOverlay();
            newCarContainer.style.display = 'block';
            setTimeout(() => newCarInput.focus(), 100);
            return;
          }
          const label = this.textContent.trim();
          const carId = this.dataset.carId || null;
          selectCarOption(value, label, carId);
          closeDropdownOverlay();
        });

        overlay.appendChild(optionEl);
      });

      dropdownOverlayContainer.appendChild(overlay);

      // Trigger show animation
      requestAnimationFrame(() => {
        overlay.classList.add('show');
      });
    }

    function closeDropdownOverlay() {
      const overlay = dropdownOverlayContainer.querySelector('.dropdown-options-overlay');
      if (overlay) {
        overlay.classList.remove('show');
        setTimeout(() => {
          if (overlay.parentNode) {
            overlay.remove();
          }
        }, 200);
      }
    }

    function selectCarOption(value, label, carId) {
      const placeholder = carDisplay.querySelector('.dropdown-placeholder');
      placeholder.textContent = label;
      placeholder.style.color = '#1a1a1a';
      carHiddenInput.value = value;
      selectedCarName = value;
      selectedCarId = carId;

      if (carId) {
        deleteCarBtn.style.display = 'inline-flex';
        deleteCarBtn.dataset.carId = carId;
        deleteCarBtn.dataset.carName = value;
      } else {
        deleteCarBtn.style.display = 'none';
      }

      carDisplay.classList.remove('active');
    }

    // ========== CAR MODEL EVENT LISTENERS ==========

    carDisplay.addEventListener('click', function(e) {
      e.stopPropagation();
      const isOpen = dropdownOverlayContainer.querySelector('.dropdown-options-overlay[data-type="car"]');
      if (isOpen) {
        closeDropdownOverlay();
        this.classList.remove('active');
        return;
      }

      closeDropdownOverlay();
      carOptionsData = buildCarOptions();
      renderDropdownOverlay(carOptionsData, carHiddenInput.value, 'car', this);
      this.classList.add('active');
    });

    // ========== CLOSE DROPDOWN ON OUTSIDE CLICK ==========

    document.addEventListener('click', function(e) {
      const overlay = dropdownOverlayContainer.querySelector('.dropdown-options-overlay');
      if (overlay) {
        const isClickInside = overlay.contains(e.target);
        const isClickOnDisplay = e.target.closest('.custom-dropdown-display');
        if (!isClickInside && !isClickOnDisplay) {
          closeDropdownOverlay();
          document.querySelectorAll('.custom-dropdown-display.active').forEach(el => {
            el.classList.remove('active');
          });
        }
      }
    });

    // ========== CLOSE DROPDOWN ON ESC ==========

    document.addEventListener('keydown', function(e) {
      if (e.key === 'Escape') {
        closeDropdownOverlay();
        document.querySelectorAll('.custom-dropdown-display.active').forEach(el => {
          el.classList.remove('active');
        });
      }
    });

    // ========== CLOSE DROPDOWN ON SCROLL ==========

    document.addEventListener('scroll', function() {
      closeDropdownOverlay();
      document.querySelectorAll('.custom-dropdown-display.active').forEach(el => {
        el.classList.remove('active');
      });
    }, {
      passive: true
    });

    // ========== CAR MODEL CRUD ==========

    cancelCarBtn.addEventListener('click', function() {
      newCarContainer.style.display = 'none';
      newCarInput.value = '';
      deleteCarBtn.style.display = 'none';
      const placeholder = carDisplay.querySelector('.dropdown-placeholder');
      if (!carHiddenInput.value) {
        placeholder.textContent = 'Select or add car model...';
        placeholder.style.color = '#6b7280';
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
          }

          selectCarOption(carName, carName, result.carModel ? result.carModel.id : null);
          newCarContainer.style.display = 'none';
          newCarInput.value = '';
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
          const options = document.querySelectorAll('#carOptions .dropdown-option');
          for (let i = 0; i < options.length; i++) {
            if (options[i].dataset.carId == carId) {
              options[i].remove();
              break;
            }
          }
          carHiddenInput.value = '';
          selectedCarId = null;
          selectedCarName = '';
          const placeholder = carDisplay.querySelector('.dropdown-placeholder');
          placeholder.textContent = 'Select or add car model...';
          placeholder.style.color = '#6b7280';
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

    // ========== EXPORT FUNCTIONALITY ==========
    const exportBtn = document.getElementById('exportBtn');
    const exportModalElement = document.getElementById('exportModal');
    const exportModal = new bootstrap.Modal(exportModalElement, {
      backdrop: 'static',
      keyboard: true,
      focus: true
    });
    const confirmExportBtn = document.getElementById('confirmExportBtn');
    const exportCount = document.getElementById('exportCount');
    let selectedExportFormat = null;

    // Export option cards
    const exportCards = document.querySelectorAll('.export-option-card');

    // Get transaction count
    function updateExportCount() {
      const rows = tableBody.querySelectorAll('tr');
      const hasEmptyMessage = rows.length === 1 && rows[0].querySelector('td[colspan="11"]');
      const actualCount = hasEmptyMessage ? 0 : rows.length;
      exportCount.textContent = actualCount > 0 ? `${actualCount} ` : '0 ';
      return actualCount;
    }

    // Open export modal
    exportBtn.addEventListener('click', function() {
      selectedExportFormat = null;
      confirmExportBtn.disabled = true;
      exportCards.forEach(card => card.classList.remove('selected'));
      updateExportCount();
      exportModal.show();
    });

    // Handle export option card selection
    exportCards.forEach(card => {
      card.addEventListener('click', function() {
        exportCards.forEach(c => c.classList.remove('selected'));
        this.classList.add('selected');
        selectedExportFormat = this.dataset.format;
        confirmExportBtn.disabled = false;
      });
    });

    // Handle export confirmation
    confirmExportBtn.addEventListener('click', function() {
      if (!selectedExportFormat) {
        showError('Please select an export format');
        return;
      }

      // Get all transaction data from the table (excluding actions column)
      const rows = tableBody.querySelectorAll('tr');
      const hasEmptyMessage = rows.length === 1 && rows[0].querySelector('td[colspan="11"]');

      if (hasEmptyMessage || rows.length === 0) {
        showError('No transactions to export');
        return;
      }

      // Collect data from table
      const transactions = [];
      rows.forEach(row => {
        const cells = row.querySelectorAll('td');
        // Skip if it's the empty message row
        if (cells.length === 1 && cells[0].getAttribute('colspan')) {
          return;
        }
        // Get all cells except the last one (Actions column)
        const transactionData = {};
        const headers = ['Services', 'Amount', 'Bay', 'Car Model', 'Date In', 'Time In', 'Date Completed', 'Time Completed', 'Status', 'Paid'];

        for (let i = 0; i < cells.length - 1 && i < headers.length; i++) {
          let cellContent = cells[i].textContent.trim();
          // If it's the Amount column (index 1), remove ₱ symbol
          if (i === 1) {
            cellContent = cellContent.replace(/₱/g, '').trim();
          }
          // If it's Status or Paid columns (indices 8 and 9), get the text from badge
          if (i === 8 || i === 9) {
            const badge = cells[i].querySelector('.badge');
            if (badge) {
              cellContent = badge.textContent.trim();
            }
          }
          transactionData[headers[i]] = cellContent;
        }
        if (Object.keys(transactionData).length > 0) {
          transactions.push(transactionData);
        }
      });

      if (transactions.length === 0) {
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
            exportToExcel(transactions);
          } else if (selectedExportFormat === 'pdf') {
            exportToPDF(transactions);
          }
          exportModal.hide();
          showSuccess(`Successfully exported ${transactions.length} transactions as ${selectedExportFormat.toUpperCase()}`);
        } catch (error) {
          console.error('Export error:', error);
          showError('An error occurred during export. Please try again.');
        } finally {
          confirmExportBtn.disabled = false;
          confirmExportBtn.innerHTML = originalBtnHtml;
        }
      }, 500);
    });

    // Export to Excel using SheetJS (xlsx)
    function exportToExcel(data) {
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

        const headers = ['Services', 'Amount', 'Bay', 'Car Model', 'Date In', 'Time In', 'Date Completed', 'Time Completed', 'Status', 'Paid'];
        const excelData = [headers];
        data.forEach(item => {
          excelData.push([
            item['Services'] || '',
            parseFloat(item['Amount'] || 0),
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
        ws['!cols'] = [{
          wch: 35
        }, {
          wch: 15
        }, {
          wch: 12
        }, {
          wch: 20
        }, {
          wch: 18
        }, {
          wch: 15
        }, {
          wch: 20
        }, {
          wch: 18
        }, {
          wch: 18
        }, {
          wch: 12
        }];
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
      const headers = ['Services', 'Amount', 'Bay', 'Car Model', 'Date In', 'Time In', 'Date Completed', 'Time Completed', 'Status', 'Paid'];
      let csvContent = headers.join(',') + '\n';

      data.forEach(item => {
        const row = [
          `"${item['Services'] || ''}"`,
          item['Amount'] || 0,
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

    // Export to PDF using jsPDF with proper formatting
    function exportToPDF(data) {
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

        const {
          jsPDF
        } = window.jspdf;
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
        const headers = ['Services', 'Amount (₱)', 'Bay', 'Car Model', 'Date In', 'Time In', 'Date Completed', 'Time Completed', 'Status', 'Paid'];

        const rows = data.map(item => [
          item['Services'] || '',
          item['Amount'] || '0.00',
          item['Bay'] || '',
          item['Car Model'] || '',
          item['Date In'] || '',
          item['Time In'] || '',
          item['Date Completed'] || '-',
          item['Time Completed'] || '-',
          item['Status'] || '',
          item['Paid'] || ''
        ]);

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
            0: {
              cellWidth: 35
            }, // Service
            1: {
              cellWidth: 18
            }, // Amount
            2: {
              cellWidth: 15
            }, // Bay
            3: {
              cellWidth: 28
            }, // Car Model
            4: {
              cellWidth: 22
            }, // Date In
            5: {
              cellWidth: 18
            }, // Time In
            6: {
              cellWidth: 25
            }, // Date Completed
            7: {
              cellWidth: 18
            }, // Time Completed
            8: {
              cellWidth: 18
            }, // Status
            9: {
              cellWidth: 15
            } // Paid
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
            @media print { body { padding: 10px; } table { font-size: 10px; } }
          </style>
        </head>
        <body>
          <h1>📊 Transactions Report</h1>
          <p style="color: #666; margin-bottom: 15px;">Generated on: ${new Date().toLocaleString()}</p>
          <table>
            <thead>
              <tr>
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
        const statusClass = (item['Status'] || '').toLowerCase().replace(' ', '-');
        const paidClass = (item['Paid'] || '').toLowerCase();
        tableHtml += `
          <tr>
            <td>${item['Services'] || ''}</td>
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

    // Reset export modal state when hidden
    exportModalElement.addEventListener('hidden.bs.modal', function() {
      selectedExportFormat = null;
      confirmExportBtn.disabled = true;
      exportCards.forEach(card => card.classList.remove('selected'));
    });

    // Keyboard shortcut for export (Ctrl+E)
    document.addEventListener('keydown', function(e) {
      if ((e.ctrlKey || e.metaKey) && e.key === 'e') {
        e.preventDefault();
        exportBtn.click();
      }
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
      applyFilter({});
      filterModal.hide();
      showInfo('Filters cleared');
    });

    async function applyFilter(filters) {
      try {
        // Show loading state
        const rows = tableBody.querySelectorAll('tr');
        const loadingRow = document.createElement('tr');
        loadingRow.id = 'loadingRow';
        loadingRow.innerHTML = `
          <td colspan="11" class="text-center py-4">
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

    // ========== TABLE SORTING FUNCTION ==========

    function sortTableRows() {
      const rows = Array.from(tableBody.querySelectorAll('tr'));
      // Filter out the empty message row if present
      const dataRows = rows.filter(row => !row.querySelector('td[colspan="11"]'));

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
            <td colspan="11" class="text-center py-4 text-muted">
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
      const emptyRow = tableBody.querySelector('tr td[colspan="11"]');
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

      // Sort the table rows
      sortTableRows();

      return row;
    }

    // Update an existing row
    function updateTransactionRow(transaction) {
      const existingRow = document.querySelector(`tr[data-id="${transaction.id}"]`);
      if (existingRow) {
        const cells = existingRow.querySelectorAll('td');
        if (cells.length >= 10) {
          // Update services
          let servicesHtml = '<span class="text-muted">-</span>';
          if (transaction.services && transaction.services.length > 0) {
            servicesHtml = '<div class="service-tags-container">';
            transaction.services.forEach(service => {
              servicesHtml += `<span class="service-tag">${escapeHtml(service)}</span>`;
            });
            servicesHtml += '</div>';
          }
          cells[0].innerHTML = servicesHtml;
          cells[1].textContent = `₱${transaction.amount}`;
          cells[2].textContent = transaction.bay;
          cells[3].textContent = transaction.car_model;
          cells[4].textContent = transaction.date_in;
          cells[5].textContent = transaction.time_in;
          cells[6].textContent = transaction.date_completed || '-';
          cells[7].textContent = transaction.time_completed || '-';
          cells[8].innerHTML = getStatusBadge(transaction.status);
          cells[9].innerHTML = getPaidBadge(transaction.paid);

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
                <td colspan="11" class="text-center py-4 text-muted">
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
        const services = cells[0].textContent.trim() || 'No services';
        const amount = cells[1].textContent.trim();
        const carModel = cells[3].textContent.trim();

        // Set modal message with details
        deleteModalMessage.textContent = `Are you sure you want to delete this transaction?`;
        deleteModalDetails.innerHTML = `
          <div class="mt-2">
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
      const carPlaceholder = carDisplay.querySelector('.dropdown-placeholder');
      carPlaceholder.textContent = 'Select or add car model...';
      carPlaceholder.style.color = '#6b7280';
      deleteCarBtn.style.display = 'none';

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

      // Populate services
      selectedServices = transaction.services || [];
      renderTags();

      // Populate car model
      selectCarOption(transaction.car_model, transaction.car_model, null);

      let amountValue = transaction.amount || '';
      amountValue = amountValue.replace(/[₱,]/g, '').trim();
      const amountFloat = parseFloat(amountValue);
      if (!isNaN(amountFloat)) {
        document.getElementById('amount').value = amountFloat;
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

      const data = Object.fromEntries(formData);

      if (!serviceNames || serviceNames.length === 0) {
        showError('At least one service is required');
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
          let serviceNames = [];
          const serviceCell = cells[0];
          const tagSpans = serviceCell.querySelectorAll('.service-tag');
          tagSpans.forEach(tag => {
            serviceNames.push(tag.textContent.trim());
          });

          // Get raw date/time from row data attributes if available
          const dateInRaw = row.dataset.dateIn || cells[4].textContent.trim();
          const timeInRaw = row.dataset.timeIn || cells[5].textContent.trim();

          const transaction = {
            id: id,
            services: serviceNames,
            amount: cells[1].textContent.trim(),
            bay: cells[2].textContent.trim(),
            car_model: cells[3].textContent.trim(),
            date_in: dateInRaw,
            time_in: timeInRaw,
            date_completed: cells[6].textContent.trim(),
            time_completed: cells[7].textContent.trim(),
            status: cells[8].textContent.trim(),
            paid: cells[9].textContent.trim()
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
      closeDropdownOverlay();
      hideServiceDropdown();
      newServiceContainer.style.display = 'none';
      newServiceInput.value = '';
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
  });
</script>

</html>