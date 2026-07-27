<?php
require base_path('views/partials/head.php');
require base_path('views/partials/navbar.php');
require base_path('views/partials/sidebar.php');
require base_path('views/user/transactions/styles.php');
?>

<body>
  <!-- Snackbar Container -->
  <div id="snackbarContainer" class="snackbar-container"></div>

  <!-- Service Dropdown Overlay Container - Rendered at body level for proper z-index -->
  <div id="serviceDropdownOverlayContainer" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; pointer-events: none; z-index: 9999999; overflow: visible !important;"></div>

  <!-- Main Content Wrapper -->
  <div class="main-content-wrapper">
    <div class="container-fluid">
      <div class="page-content">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
          <h4 class="text-secondary mb-0">Transaction Management</h4>
          <div class="d-flex gap-2">
            <button class="btn btn-outline-success" id="exportBtn">
              <i class="bi bi-download me-1"></i> Export
            </button>
            <button class="btn btn-outline-secondary" id="filterBtn">
              <i class="bi bi-funnel me-1"></i> Filter
            </button>
            <button class="btn btn-primary" id="createTransactionBtn">
              <i class="bi bi-plus-circle me-1"></i> Create Transaction
            </button>
          </div>
        </div>

        <!-- Transactions Table -->
        <div class="table-responsive">
          <table class="table table-hover transactions-table" id="transactionsTable">
            <thead>
              <tr>
                <th class="text-center">Service Code</th>
                <th class="text-center">Services</th>
                <th class="text-center">Amount</th>
                <th class="text-center">Bay</th>
                <th class="text-center">Car Model</th>
                <th class="text-center">Date In</th>
                <th class="text-center">Time In</th>
                <th class="text-center">Date Completed</th>
                <th class="text-center">Time Completed</th>
                <th class="text-center">Status</th>
                <th class="text-center">Paid</th>
                <th class="text-center">Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($transactions)): ?>
                <tr>
                  <td colspan="12" class="text-center py-4 text-muted">
                    <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                    No transactions found. Click "Create Transaction" to add one.
                  </td>
                </tr>
              <?php else: ?>
                <?php foreach ($transactions as $index => $transaction): ?>
                  <tr data-id="<?= $transaction['id'] ?>" data-service-ids='<?= json_encode($transaction['service_ids'] ?? []) ?>'>
                    <td class="text-center">
                      <span class="service-code-badge"><?= htmlspecialchars($transaction['service_code'] ?? '-') ?></span>
                    </td>
                    <td class="text-center">
                      <?php if (!empty($transaction['services'])): ?>
                        <div class="service-tags-container">
                          <?php foreach ($transaction['services'] as $service): ?>
                            <span class="service-tag"><?= htmlspecialchars($service) ?></span>
                          <?php endforeach; ?>
                        </div>
                      <?php else: ?>
                        <span class="text-muted">-</span>
                      <?php endif; ?>
                    </td>
                    <td>₱<?= htmlspecialchars($transaction['amount']) ?></td>
                    <td><?= htmlspecialchars($transaction['bay']) ?></td>
                    <td><?= htmlspecialchars($transaction['car_model']) ?></td>
                    <td><?= htmlspecialchars($transaction['date_in']) ?></td>
                    <td><?= htmlspecialchars($transaction['time_in']) ?></td>
                    <td><?= $transaction['date_completed'] ? htmlspecialchars($transaction['date_completed']) : '-' ?></td>
                    <td><?= htmlspecialchars($transaction['time_completed'] ?? '-') ?></td>
                    <td>
                      <span class="badge status-badge status-<?= strtolower(str_replace(' ', '-', $transaction['status'])) ?>">
                        <?= htmlspecialchars($transaction['status']) ?>
                      </span>
                    </td>
                    <td>
                      <span class="badge paid-badge paid-<?= strtolower($transaction['paid']) ?>">
                        <?= htmlspecialchars($transaction['paid']) ?>
                      </span>
                    </td>
                    <td>
                      <div class="btn-group btn-group-sm" role="group">
                        <button class="btn btn-outline-primary edit-transaction" data-id="<?= $transaction['id'] ?>" title="Edit">
                          <i class="bi bi-pencil"></i>
                        </button>
                        <?php if (isset($_SESSION['user']['is_admin']) && $_SESSION['user']['is_admin'] === true): ?>
                          <button class="btn btn-outline-danger delete-transaction" data-id="<?= $transaction['id'] ?>" title="Delete">
                            <i class="bi bi-trash"></i>
                          </button>
                        <?php endif; ?>
                      </div>
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>

        <!-- Pagination Controls -->
        <div id="paginationControls" class="d-flex justify-content-between align-items-center flex-wrap gap-3 mt-3">
          <div class="pagination-info">
            <span class="text-muted" id="paginationInfo">
              <?php
              $totalCount = $pagination['total_count'] ?? 0;
              $perPage = $pagination['per_page'] ?? 8;
              $currentPage = $pagination['current_page'] ?? 1;
              $start = $totalCount > 0 ? (($currentPage - 1) * $perPage) + 1 : 0;
              $end = $totalCount > 0 ? min($currentPage * $perPage, $totalCount) : 0;
              ?>
              Showing <?= $start ?> to <?= $end ?> of <?= $totalCount ?> entries
            </span>
          </div>
          <nav aria-label="Transaction pagination">
            <ul class="pagination pagination-sm mb-0" id="paginationList">
              <!-- Prev button -->
              <li class="page-item <?= ($pagination['current_page'] ?? 1) <= 1 ? 'disabled' : '' ?>">
                <a class="page-link" href="#" data-page="<?= ($pagination['current_page'] ?? 1) - 1 ?>" aria-label="Previous">
                  <i class="bi bi-chevron-left"></i>
                </a>
              </li>

              <?php
              $current = $pagination['current_page'] ?? 1;
              $total = $pagination['total_pages'] ?? 1;
              $startPage = max(1, $current - 2);
              $endPage = min($total, $current + 2);

              // Show first page if not in range
              if ($startPage > 1): ?>
                <li class="page-item">
                  <a class="page-link" href="#" data-page="1">1</a>
                </li>
                <?php if ($startPage > 2): ?>
                  <li class="page-item disabled"><span class="page-link">…</span></li>
                <?php endif; ?>
              <?php endif; ?>

              <?php for ($i = $startPage; $i <= $endPage; $i++): ?>
                <li class="page-item <?= $i === $current ? 'active' : '' ?>">
                  <a class="page-link" href="#" data-page="<?= $i ?>"><?= $i ?></a>
                </li>
              <?php endfor; ?>

              <?php if ($endPage < $total): ?>
                <?php if ($endPage < $total - 1): ?>
                  <li class="page-item disabled"><span class="page-link">…</span></li>
                <?php endif; ?>
                <li class="page-item">
                  <a class="page-link" href="#" data-page="<?= $total ?>"><?= $total ?></a>
                </li>
              <?php endif; ?>

              <!-- Next button -->
              <li class="page-item <?= ($pagination['current_page'] ?? 1) >= ($pagination['total_pages'] ?? 1) || ($pagination['total_pages'] ?? 0) == 0 ? 'disabled' : '' ?>">
                <a class="page-link" href="#" data-page="<?= ($pagination['current_page'] ?? 1) + 1 ?>" aria-label="Next">
                  <i class="bi bi-chevron-right"></i>
                </a>
              </li>
            </ul>
          </nav>
        </div>
      </div>
    </div>
  </div>

  <!-- Create/Edit Modal -->
  <div class="modal fade" id="transactionModal" tabindex="-1" aria-labelledby="transactionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="transactionModalLabel">Create Transaction</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="transactionForm">
            <input type="hidden" id="transactionId" name="id">
            <div class="row g-3">
              <!-- Row 1: Services (Multi-select with tags) -->
              <div class="col-md-6">
                <div class="service-label-row">
                  <label for="serviceTagsInput" class="form-label mb-0">
                    Services <span class="text-danger">*</span>
                  </label>
                  <!-- Selected Tags Display - Beside the label -->
                  <div class="service-tags-wrapper" id="serviceTagsWrapper">
                    <div class="service-tags-container" id="serviceTagsContainer">
                      <!-- Tags will be dynamically added here -->
                    </div>
                  </div>
                </div>

                <!-- Search Input Field - Full width like other inputs -->
                <div class="service-search-wrapper">
                  <div class="service-search-display" id="serviceSearchDisplay">
                    <i class="bi bi-search search-icon"></i>
                    <input type="text" class="service-search-input" id="serviceTagsInput"
                      placeholder="Type to search or add services..." autocomplete="off">
                    <i class="bi bi-chevron-down dropdown-arrow"></i>
                  </div>
                  <input type="hidden" id="services" name="services" value="">
                </div>
              </div>

              <!-- Row 2: Amount & Bay -->
              <div class="col-md-6">
                <label for="amount" class="form-label">Amount <span class="text-danger">*</span></label>
                <input type="number" class="form-control" id="amount" name="amount" required step="0.01" min="0" placeholder="0.00">
              </div>
              <div class="col-md-6">
                <label for="bay" class="form-label">Bay <span class="text-danger">*</span></label>
                <select class="form-select" id="bay" name="bay" required>
                  <option value="">Select Bay</option>
                  <option value="Bay 1">Bay 1</option>
                  <option value="Bay 2">Bay 2</option>
                  <option value="Bay 3">Bay 3</option>
                </select>
              </div>

              <!-- Row 3: Car Model -->
              <div class="col-md-6">
                <label for="car_model" class="form-label">Car Model <span class="text-danger">*</span></label>
                <div class="car-input-wrapper">
                  <div class="car-select-container">
                    <!-- Custom Dropdown -->
                    <div class="custom-dropdown-wrapper" id="carDropdown">
                      <div class="custom-dropdown-display" id="carDisplay">
                        <span class="dropdown-placeholder">Select or add car model...</span>
                        <i class="bi bi-chevron-down dropdown-arrow"></i>
                      </div>
                      <!-- HIDDEN CONTAINER - only used for storing options data, NOT displayed -->
                      <div id="carOptions" style="display: none !important;">
                        <div class="dropdown-options-scroll">
                          <?php if (isset($carModels) && !empty($carModels)): ?>
                            <?php foreach ($carModels as $carModel): ?>
                              <div class="dropdown-option" data-value="<?= htmlspecialchars($carModel['name']) ?>" data-car-id="<?= $carModel['id'] ?>">
                                <?= htmlspecialchars($carModel['name']) ?>
                              </div>
                            <?php endforeach; ?>
                          <?php endif; ?>
                          <div class="dropdown-option add-new-option" data-value="__add_new__">
                            ➕ Add new car model...
                          </div>
                        </div>
                      </div>
                      <input type="hidden" id="car_model" name="car_model" value="">
                    </div>
                  </div>

                  <!-- New Car Model Input Container -->
                  <div id="newCarInputContainer" class="new-car-container" style="display: none;">
                    <div class="input-group">
                      <input type="text" class="form-control" id="newCarInput"
                        placeholder="Enter new car model..."
                        autocomplete="off">
                      <button class="btn btn-cancel-car" type="button" id="cancelCarBtn">
                        <i class="bi bi-x"></i> Cancel
                      </button>
                      <button class="btn btn-add-car" type="button" id="addCarBtn">
                        <i class="bi bi-plus"></i> Add Car
                      </button>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Row 4: Date In & Time In -->
              <div class="col-md-6">
                <label for="date_in" class="form-label">Date In <span class="text-danger">*</span></label>
                <input type="date" class="form-control" id="date_in" name="date_in" required>
              </div>
              <div class="col-md-6">
                <label for="time_in" class="form-label">Time In <span class="text-danger">*</span></label>
                <input type="time" class="form-control" id="time_in" name="time_in" required>
              </div>

              <!-- Row 5: Status & Paid -->
              <div class="col-md-6">
                <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                <select class="form-select" id="status" name="status" required>
                  <option value="">Select Status</option>
                  <option value="In Progress">In Progress</option>
                  <option value="Completed">Completed</option>
                </select>
              </div>
              <div class="col-md-6">
                <label for="paid" class="form-label">Paid <span class="text-danger">*</span></label>
                <select class="form-select" id="paid" name="paid" required>
                  <option value="">Select</option>
                  <option value="No">No</option>
                  <option value="Yes">Yes</option>
                </select>
              </div>

              <!-- Hidden fields for date_completed and time_completed -->
              <input type="hidden" id="date_completed" name="date_completed">
              <input type="hidden" id="time_completed" name="time_completed">
            </div>
          </form>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="button" class="btn btn-primary" id="saveTransactionBtn">
            <i class="bi bi-save me-1"></i> Save Transaction
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- Filter Modal -->
  <div class="modal fade" id="filterModal" tabindex="-1" aria-labelledby="filterModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header" style="background: linear-gradient(135deg, #f0f7fe 0%, #e3eef9 100%); border-bottom: 1px solid rgba(90, 169, 230, 0.15);">
          <h5 class="modal-title" id="filterModalLabel">
            <i class="bi bi-funnel me-2"></i> Filter Transactions
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="filterForm">
            <div class="row g-3">
              <!-- Service Code -->
              <div class="col-md-6">
                <label for="filter_service_code" class="form-label">Service Code</label>
                <input type="text" class="form-control" id="filter_service_code" name="service_code" placeholder="e.g. ABCD-1234">
              </div>

              <!-- Bay -->
              <div class="col-md-6">
                <label for="filter_bay" class="form-label">Bay</label>
                <select class="form-select" id="filter_bay" name="bay">
                  <option value="">All Bays</option>
                  <option value="Bay 1">Bay 1</option>
                  <option value="Bay 2">Bay 2</option>
                  <option value="Bay 3">Bay 3</option>
                </select>
              </div>

              <!-- Status -->
              <div class="col-md-6">
                <label for="filter_status" class="form-label">Status</label>
                <select class="form-select" id="filter_status" name="status">
                  <option value="">All Statuses</option>
                  <option value="In Progress">In Progress</option>
                  <option value="Completed">Completed</option>
                </select>
              </div>

              <!-- Paid -->
              <div class="col-md-6">
                <label for="filter_paid" class="form-label">Paid</label>
                <select class="form-select" id="filter_paid" name="paid">
                  <option value="">All</option>
                  <option value="Yes">Yes</option>
                  <option value="No">No</option>
                </select>
              </div>

              <!-- Amount Range -->
              <div class="col-md-6">
                <label class="form-label">Amount Range</label>
                <div class="row g-2">
                  <div class="col-6">
                    <input type="number" class="form-control" id="filter_amount_min" name="amount_min" placeholder="Min" step="0.01" min="0">
                  </div>
                  <div class="col-6">
                    <input type="number" class="form-control" id="filter_amount_max" name="amount_max" placeholder="Max" step="0.01" min="0">
                  </div>
                </div>
              </div>

              <!-- Date In Range -->
              <div class="col-md-6">
                <label class="form-label">Date In Range</label>
                <div class="row g-2">
                  <div class="col-6">
                    <input type="date" class="form-control" id="filter_date_in_from" name="date_in_from" placeholder="From">
                  </div>
                  <div class="col-6">
                    <input type="date" class="form-control" id="filter_date_in_to" name="date_in_to" placeholder="To">
                  </div>
                </div>
              </div>

              <!-- Date Completed Range -->
              <div class="col-md-6">
                <label class="form-label">Date Completed Range</label>
                <div class="row g-2">
                  <div class="col-6">
                    <input type="date" class="form-control" id="filter_date_completed_from" name="date_completed_from" placeholder="From">
                  </div>
                  <div class="col-6">
                    <input type="date" class="form-control" id="filter_date_completed_to" name="date_completed_to" placeholder="To">
                  </div>
                </div>
              </div>
            </div>
          </form>
        </div>
        <div class="modal-footer" style="border-top: 1px solid rgba(90, 169, 230, 0.15);">
          <button type="button" class="btn btn-secondary" id="clearFiltersBtn">
            <i class="bi bi-eraser me-1"></i> Clear Filters
          </button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
            <i class="bi bi-x me-1"></i> Cancel
          </button>
          <button type="button" class="btn btn-primary" id="applyFiltersBtn">
            <i class="bi bi-check me-1"></i> Apply Filters
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- Export Modal -->
  <div class="modal fade" id="exportModal" tabindex="-1" aria-labelledby="exportModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header" style="background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%); border-bottom: 1px solid rgba(34, 197, 94, 0.15);">
          <h5 class="modal-title" id="exportModalLabel">
            <i class="bi bi-download me-2"></i> Export Transactions
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <!-- Export Options -->
          <div id="exportOptionsContainer">
            <div class="text-center mb-4">
              <div style="font-size: 3rem; color: #22c55e;">
                <i class="bi bi-file-earmark-spreadsheet"></i>
              </div>
              <p class="text-muted mt-2">Choose the export format for your transactions data.</p>
            </div>
            <div class="row g-3">
              <div class="col-6">
                <div class="export-option-card" data-format="excel">
                  <div class="text-center p-3">
                    <div style="font-size: 2.5rem; color: #217346;">
                      <i class="bi bi-file-earmark-excel"></i>
                    </div>
                    <h6 class="mt-2 mb-0">Excel</h6>
                    <small class="text-muted">.xlsx format</small>
                  </div>
                </div>
              </div>
              <div class="col-6">
                <div class="export-option-card" data-format="pdf">
                  <div class="text-center p-3">
                    <div style="font-size: 2.5rem; color: #dc3545;">
                      <i class="bi bi-file-earmark-pdf"></i>
                    </div>
                    <h6 class="mt-2 mb-0">PDF</h6>
                    <small class="text-muted">.pdf format</small>
                  </div>
                </div>
              </div>
            </div>
            <div class="mt-3">
              <div class="alert alert-info" role="alert">
                <i class="bi bi-info-circle me-2"></i>
                Exporting <span id="exportCount">all</span> transactions (excluding Actions column).
              </div>
            </div>
          </div>

          <!-- Preview Container -->
          <div id="exportPreviewContainer" style="display: none;">
            <div class="d-flex justify-content-between align-items-center mb-3">
              <h6 class="mb-0">
                <i class="bi bi-eye me-2"></i> Preview - <span id="previewFormatLabel">Excel</span>
              </h6>
              <button type="button" class="btn btn-sm btn-outline-secondary" id="backToOptionsBtn">
                <i class="bi bi-arrow-left me-1"></i> Back
              </button>
            </div>
            <div class="export-preview-wrapper">
              <div id="exportPreviewContent" class="export-preview-content">
                <!-- Preview content will be loaded here -->
                <div class="text-center py-5">
                  <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading preview...</span>
                  </div>
                  <p class="text-muted mt-2">Generating preview...</p>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer" style="border-top: 1px solid rgba(34, 197, 94, 0.1);">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
            <i class="bi bi-x me-1"></i> Cancel
          </button>
          <button type="button" class="btn btn-success" id="confirmExportBtn" disabled>
            <i class="bi bi-download me-1"></i> Download
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- Delete Confirmation Modal -->
  <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header" style="background: linear-gradient(135deg, #fef2f2 0%, #fee2e2 100%); border-bottom: 1px solid rgba(220, 53, 69, 0.15);">
          <h5 class="modal-title" id="deleteModalLabel" style="color: #dc3545;">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> Confirm Delete
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="text-center py-3">
            <div class="mb-3" style="font-size: 3rem; color: #dc3545;">
              <i class="bi bi-trash-fill"></i>
            </div>
            <h5 class="mb-2" id="deleteModalMessage">Are you sure you want to delete this transaction?</h5>
            <div id="deleteModalDetails">
              <p class="text-muted mb-0">This action cannot be undone.</p>
            </div>
          </div>
        </div>
        <div class="modal-footer" style="border-top: 1px solid rgba(220, 53, 69, 0.1);">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
            <i class="bi bi-x me-1"></i> Cancel
          </button>
          <button type="button" class="btn btn-danger" id="confirmDeleteBtn">
            <i class="bi bi-trash me-1"></i> Delete Transaction
          </button>
        </div>
      </div>
    </div>
  </div>
</body>

<?php require base_path('views/user/transactions/footer.php'); ?>