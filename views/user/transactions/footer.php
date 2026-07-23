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

    // ========== DROPDOWN OVERLAY SYSTEM ==========
    // Create a single overlay container at the body level
    const dropdownOverlayContainer = document.createElement('div');
    dropdownOverlayContainer.className = 'dropdown-overlay-container';
    dropdownOverlayContainer.id = 'dropdownOverlayContainer';
    document.body.appendChild(dropdownOverlayContainer);

    // Service related elements
    const serviceDisplay = document.getElementById('serviceDisplay');
    const serviceHiddenInput = document.getElementById('service');
    const newServiceContainer = document.getElementById('newServiceInputContainer');
    const newServiceInput = document.getElementById('newServiceInput');
    const addServiceBtn = document.getElementById('addServiceBtn');
    const cancelServiceBtn = document.getElementById('cancelServiceBtn');
    const deleteServiceBtn = document.getElementById('deleteServiceBtn');
    let selectedServiceId = null;
    let selectedServiceName = '';
    let serviceOptionsData = [];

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

    // Status and completion fields
    const statusSelect = document.getElementById('status');
    const dateCompletedInput = document.getElementById('date_completed');
    const timeCompletedInput = document.getElementById('time_completed');

    // ========== HELPER FUNCTIONS FOR OVERLAY DROPDOWN ==========

    function buildServiceOptions() {
      const options = [];
      // Get options from PHP rendered options
      const phpOptions = document.querySelectorAll('#serviceOptions .dropdown-option');
      phpOptions.forEach(opt => {
        if (opt.dataset.value !== '__add_new__') {
          options.push({
            value: opt.dataset.value,
            serviceId: opt.dataset.serviceId || null,
            label: opt.textContent.trim()
          });
        }
      });
      // Add the "Add new" option
      options.push({
        value: '__add_new__',
        serviceId: null,
        label: '➕ Add new service...',
        isAddNew: true
      });
      return options;
    }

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
        if (opt.serviceId) optionEl.dataset.serviceId = opt.serviceId;
        if (opt.carId) optionEl.dataset.carId = opt.carId;
        optionEl.textContent = opt.label;

        optionEl.addEventListener('click', function(e) {
          e.stopPropagation();
          const value = this.dataset.value;
          if (type === 'service') {
            if (value === '__add_new__') {
              closeDropdownOverlay();
              newServiceContainer.style.display = 'block';
              setTimeout(() => newServiceInput.focus(), 100);
              return;
            }
            const label = this.textContent.trim();
            const serviceId = this.dataset.serviceId || null;
            selectServiceOption(value, label, serviceId);
          } else {
            if (value === '__add_new__') {
              closeDropdownOverlay();
              newCarContainer.style.display = 'block';
              setTimeout(() => newCarInput.focus(), 100);
              return;
            }
            const label = this.textContent.trim();
            const carId = this.dataset.carId || null;
            selectCarOption(value, label, carId);
          }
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

    function selectServiceOption(value, label, serviceId) {
      const placeholder = serviceDisplay.querySelector('.dropdown-placeholder');
      placeholder.textContent = label;
      placeholder.style.color = '#1a1a1a';
      serviceHiddenInput.value = value;
      selectedServiceName = value;
      selectedServiceId = serviceId;

      if (serviceId) {
        deleteServiceBtn.style.display = 'inline-flex';
        deleteServiceBtn.dataset.serviceId = serviceId;
        deleteServiceBtn.dataset.serviceName = value;
      } else {
        deleteServiceBtn.style.display = 'none';
      }

      serviceDisplay.classList.remove('active');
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

    // ========== SERVICE DROPDOWN HANDLERS ==========

    serviceDisplay.addEventListener('click', function(e) {
      e.stopPropagation();
      const isOpen = dropdownOverlayContainer.querySelector('.dropdown-options-overlay[data-type="service"]');
      if (isOpen) {
        closeDropdownOverlay();
        this.classList.remove('active');
        return;
      }

      closeDropdownOverlay();
      serviceOptionsData = buildServiceOptions();
      renderDropdownOverlay(serviceOptionsData, serviceHiddenInput.value, 'service', this);
      this.classList.add('active');
    });

    // ========== CAR DROPDOWN HANDLERS ==========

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
        const headers = ['Service', 'Amount', 'Bay', 'Car Model', 'Date In', 'Time In', 'Date Completed', 'Time Completed', 'Status', 'Paid'];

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

        // Get headers
        const headers = ['Service', 'Amount', 'Bay', 'Car Model', 'Date In', 'Time In', 'Date Completed', 'Time Completed', 'Status', 'Paid'];

        // Prepare data for Excel
        const excelData = [headers];
        data.forEach(item => {
          excelData.push([
            item['Service'] || '',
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
            wch: 25
          }, // Service
          {
            wch: 15
          }, // Amount
          {
            wch: 12
          }, // Bay
          {
            wch: 20
          }, // Car Model
          {
            wch: 18
          }, // Date In
          {
            wch: 15
          }, // Time In
          {
            wch: 20
          }, // Date Completed
          {
            wch: 18
          }, // Time Completed
          {
            wch: 18
          }, // Status
          {
            wch: 12
          } // Paid
        ];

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
      const headers = ['Service', 'Amount', 'Bay', 'Car Model', 'Date In', 'Time In', 'Date Completed', 'Time Completed', 'Status', 'Paid'];
      let csvContent = headers.join(',') + '\n';

      data.forEach(item => {
        const row = [
          `"${item['Service'] || ''}"`,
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
        const headers = ['Service', 'Amount (₱)', 'Bay', 'Car Model', 'Date In', 'Time In', 'Date Completed', 'Time Completed', 'Status', 'Paid'];

        const rows = data.map(item => [
          item['Service'] || '',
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
              cellWidth: 28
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
          },
          didParseCell: function(data) {
            // Highlight status and paid columns
            if (data.section === 'body') {
              if (data.column.index === 8) { // Status column
                const status = data.cell.raw;
                if (status === 'Completed') {
                  data.cell.styles.fillColor = [212, 237, 218];
                  data.cell.styles.textColor = [21, 87, 36];
                } else if (status === 'In Progress') {
                  data.cell.styles.fillColor = [204, 229, 255];
                  data.cell.styles.textColor = [0, 64, 133];
                }
              }
              if (data.column.index === 9) { // Paid column
                const paid = data.cell.raw;
                if (paid === 'Yes') {
                  data.cell.styles.fillColor = [212, 237, 218];
                  data.cell.styles.textColor = [21, 87, 36];
                } else if (paid === 'No') {
                  data.cell.styles.fillColor = [248, 215, 218];
                  data.cell.styles.textColor = [114, 28, 36];
                }
              }
            }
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
            table { 
              width: 100%; 
              border-collapse: collapse; 
              font-size: 11px;
            }
            th { 
              background: #4f8cff; 
              color: white; 
              padding: 8px 6px; 
              text-align: left;
              font-weight: 600;
            }
            td { 
              padding: 6px; 
              border-bottom: 1px solid #e2e8f0;
              text-align: left;
            }
            tr:nth-child(even) { background: #f8f9fa; }
            .status-badge {
              display: inline-block;
              padding: 2px 10px;
              border-radius: 20px;
              font-size: 10px;
              font-weight: 500;
            }
            .status-in-progress { background: #cce5ff; color: #004085; }
            .status-completed { background: #d4edda; color: #155724; }
            .paid-yes { background: #d4edda; color: #155724; }
            .paid-no { background: #f8d7da; color: #721c24; }
            .footer { 
              margin-top: 20px; 
              color: #666; 
              font-size: 10px;
              text-align: center;
              border-top: 1px solid #e2e8f0;
              padding-top: 15px;
            }
            .amount { font-weight: 600; }
            @media print {
              body { padding: 10px; }
              table { font-size: 10px; }
            }
          </style>
        </head>
        <body>
          <h1>📊 Transactions Report</h1>
          <p style="color: #666; margin-bottom: 15px;">Generated on: ${new Date().toLocaleString()}</p>
          <table>
            <thead>
              <tr>
                <th>Service</th>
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
            <td>${item['Service'] || ''}</td>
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
          <div class="footer">
            Total Transactions: ${data.length} | Exported from Transaction Management System
          </div>
          <script>
            window.onload = function() {
              window.print();
              setTimeout(function() {
                window.close();
              }, 2000);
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
        row.style.opacity = '0';
        row.style.transform = 'translateY(-20px)';
        row.style.transition = 'all 0.3s ease';

        row.innerHTML = `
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

    cancelServiceBtn.addEventListener('click', function() {
      newServiceContainer.style.display = 'none';
      newServiceInput.value = '';
      deleteServiceBtn.style.display = 'none';
      const placeholder = serviceDisplay.querySelector('.dropdown-placeholder');
      if (!serviceHiddenInput.value) {
        placeholder.textContent = 'Select or add service...';
        placeholder.style.color = '#6b7280';
      }
    });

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
            const phpOptionsContainer = document.querySelector('#serviceOptions .dropdown-options-scroll');
            const newOption = document.createElement('div');
            newOption.className = 'dropdown-option';
            newOption.dataset.value = result.service.name;
            newOption.dataset.serviceId = result.service.id;
            newOption.textContent = result.service.name;
            const addNewOption = phpOptionsContainer.querySelector('.add-new-option');
            phpOptionsContainer.insertBefore(newOption, addNewOption);

            showSuccess(`Service "${serviceName}" added successfully`);
          }

          selectServiceOption(serviceName, serviceName, result.service ? result.service.id : null);

          newServiceContainer.style.display = 'none';
          newServiceInput.value = '';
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
          const options = document.querySelectorAll('#serviceOptions .dropdown-option');
          for (let i = 0; i < options.length; i++) {
            if (options[i].dataset.serviceId == serviceId) {
              options[i].remove();
              break;
            }
          }

          serviceHiddenInput.value = '';
          selectedServiceId = null;
          selectedServiceName = '';
          const placeholder = serviceDisplay.querySelector('.dropdown-placeholder');
          placeholder.textContent = 'Select or add service...';
          placeholder.style.color = '#6b7280';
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

    function addTransactionRow(transaction) {
      const emptyRow = tableBody.querySelector('tr td[colspan="11"]');
      if (emptyRow) {
        tableBody.innerHTML = '';
      }

      const row = document.createElement('tr');
      row.dataset.id = transaction.id;
      row.style.opacity = '0';
      row.style.transform = 'translateY(-20px)';
      row.style.transition = 'all 0.3s ease';

      row.innerHTML = `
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
        if (cells.length >= 10) {
          cells[0].textContent = transaction.service;
          cells[1].textContent = `₱${transaction.amount}`;
          cells[2].textContent = transaction.bay;
          cells[3].textContent = transaction.car_model;
          cells[4].textContent = transaction.date_in;
          cells[5].textContent = transaction.time_in;
          cells[6].textContent = transaction.date_completed || '-';
          cells[7].textContent = transaction.time_completed || '-';
          cells[8].innerHTML = getStatusBadge(transaction.status);
          cells[9].innerHTML = getPaidBadge(transaction.paid);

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
        const service = cells[0].textContent.trim();
        const amount = cells[1].textContent.trim();
        const carModel = cells[3].textContent.trim();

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

      serviceHiddenInput.value = '';
      selectedServiceId = null;
      selectedServiceName = '';
      const servicePlaceholder = serviceDisplay.querySelector('.dropdown-placeholder');
      servicePlaceholder.textContent = 'Select or add service...';
      servicePlaceholder.style.color = '#6b7280';
      deleteServiceBtn.style.display = 'none';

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

      // Hide new service input
      newServiceContainer.style.display = 'none';
      newServiceInput.value = '';
      deleteServiceBtn.disabled = false;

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

      selectServiceOption(transaction.service, transaction.service, null);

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
      const serviceValue = serviceHiddenInput.value;
      const carValue = carHiddenInput.value;

      const formData = new FormData(form);
      formData.set('service', serviceValue);
      formData.set('car_model', carValue);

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
            const phpOptionsContainer = document.querySelector('#serviceOptions .dropdown-options-scroll');
            const options = phpOptionsContainer.querySelectorAll('.dropdown-option');
            let exists = false;
            for (let i = 0; i < options.length; i++) {
              if (options[i].dataset.value === result.newService.name) {
                exists = true;
                break;
              }
            }
            if (!exists) {
              const newOption = document.createElement('div');
              newOption.className = 'dropdown-option';
              newOption.dataset.value = result.newService.name;
              newOption.dataset.serviceId = result.newService.id;
              newOption.textContent = result.newService.name;
              const addNewOption = phpOptionsContainer.querySelector('.add-new-option');
              phpOptionsContainer.insertBefore(newOption, addNewOption);
            }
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
          const transaction = {
            id: id,
            service: cells[0].textContent.trim(),
            amount: cells[1].textContent.trim(),
            bay: cells[2].textContent.trim(),
            car_model: cells[3].textContent.trim(),
            date_in: cells[4].textContent.trim(),
            time_in: cells[5].textContent.trim(),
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
      closeDropdownOverlay();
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