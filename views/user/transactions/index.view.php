<?php
require base_path('views/partials/head.php');
require base_path('views/partials/navbar.php');
require base_path('views/partials/sidebar.php');
require base_path('views/user/transactions/styles.php');
?>

<body>
  <!-- Snackbar Container -->
  <div id="snackbarContainer" class="snackbar-container"></div>

  <!-- Main Content Wrapper -->
  <div class="main-content-wrapper">
    <div class="container-fluid">
      <div class="page-content">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
          <h4 class="text-secondary mb-0">Transaction Management</h4>
          <button class="btn btn-primary" id="createTransactionBtn">
            <i class="bi bi-plus-circle me-1"></i> Create Transaction
          </button>
        </div>

        <!-- Transactions Table -->
        <div class="table-responsive">
          <table class="table table-hover transactions-table" id="transactionsTable">
            <thead>
              <tr>
                <th>#</th>
                <th>Service</th>
                <th>Amount</th>
                <th>Bay</th>
                <th>Car Model</th>
                <th>Date</th>
                <th>Time In</th>
                <th>Time Completed</th>
                <th>Status</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($transactions)): ?>
                <tr>
                  <td colspan="10" class="text-center py-4 text-muted">
                    <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                    No transactions found. Click "Create Transaction" to add one.
                  </td>
                </tr>
              <?php else: ?>
                <?php foreach ($transactions as $index => $transaction): ?>
                  <tr data-id="<?= $transaction['id'] ?>">
                    <td><?= $index + 1 ?></td>
                    <td><?= htmlspecialchars($transaction['service']) ?></td>
                    <td>₱<?= htmlspecialchars($transaction['amount']) ?></td>
                    <td><?= htmlspecialchars($transaction['bay']) ?></td>
                    <td><?= htmlspecialchars($transaction['car_model']) ?></td>
                    <td><?= date('M d, Y', strtotime($transaction['date'])) ?></td>
                    <td><?= htmlspecialchars($transaction['time_in']) ?></td>
                    <td><?= htmlspecialchars($transaction['time_completed']) ?></td>
                    <td>
                      <span class="badge status-badge status-<?= strtolower(str_replace(' ', '-', $transaction['status'])) ?>">
                        <?= htmlspecialchars($transaction['status']) ?>
                      </span>
                    </td>
                    <td>
                      <div class="btn-group btn-group-sm" role="group">
                        <button class="btn btn-outline-primary edit-transaction" data-id="<?= $transaction['id'] ?>" title="Edit">
                          <i class="bi bi-pencil"></i>
                        </button>
                        <button class="btn btn-outline-danger delete-transaction" data-id="<?= $transaction['id'] ?>" title="Delete">
                          <i class="bi bi-trash"></i>
                        </button>
                      </div>
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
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
              <div class="col-md-6">
                <label for="service" class="form-label">Service <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="service" name="service" required placeholder="e.g., Basic Wash, Premium Wash">
              </div>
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
              <div class="col-md-6">
                <label for="car_model" class="form-label">Car Model <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="car_model" name="car_model" required placeholder="e.g., Toyota Vios, Honda Civic">
              </div>
              <div class="col-md-4">
                <label for="date" class="form-label">Date <span class="text-danger">*</span></label>
                <input type="date" class="form-control" id="date" name="date" required>
              </div>
              <div class="col-md-4">
                <label for="time_in" class="form-label">Time In <span class="text-danger">*</span></label>
                <input type="time" class="form-control" id="time_in" name="time_in" required>
              </div>
              <div class="col-md-4">
                <label for="time_completed" class="form-label">Time Completed</label>
                <input type="time" class="form-control" id="time_completed" name="time_completed">
              </div>
              <div class="col-md-12">
                <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                <select class="form-select" id="status" name="status" required>
                  <option value="">Select Status</option>
                  <option value="Pending">Pending</option>
                  <option value="In Progress">In Progress</option>
                  <option value="Completed">Completed</option>
                </select>
              </div>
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
</body>

<?php require base_path('views/user/transactions/footer.php'); ?>