<?php
require base_path('views/partials/head.php');
require base_path('views/partials/navbar.php');
require base_path('views/partials/sidebar.php');
require base_path('views/admin/users/styles.php');
?>

<body>
  <!-- Snackbar Container -->
  <div id="snackbarContainer" class="snackbar-container"></div>

  <!-- Main Content Wrapper -->
  <div class="main-content-wrapper">
    <div class="container-fluid">
      <div class="page-content">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
          <h4 class="text-secondary mb-0">
            <i class="bi bi-people me-2"></i>User Management
          </h4>
          <!-- Removed Add User button -->
        </div>

        <!-- Users Table -->
        <div class="table-responsive">
          <table class="table table-hover users-table" id="usersTable">
            <thead>
              <tr>
                <th class="text-center">#</th>
                <th class="text-center">First Name</th>
                <th class="text-center">Last Name</th>
                <th class="text-center">Username</th>
                <th class="text-center">Active</th>
                <th class="text-center">Admin</th>
                <th class="text-center">Created At</th>
                <th class="text-center">Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($users)): ?>
                <tr>
                  <td colspan="8" class="text-center py-4 text-muted">
                    <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                    No users found.
                  </td>
                </tr>
              <?php else: ?>
                <?php foreach ($users as $index => $user): ?>
                  <tr data-id="<?= $user['id'] ?>">
                    <td class="text-center"><?= (($pagination['current_page'] - 1) * $pagination['per_page']) + $index + 1 ?></td>
                    <td class="text-center"><?= htmlspecialchars($user['first_name']) ?></td>
                    <td class="text-center"><?= htmlspecialchars($user['last_name']) ?></td>
                    <td class="text-center"><?= htmlspecialchars($user['username']) ?></td>
                    <td class="text-center">
                      <span class="badge status-badge status-<?= $user['is_active'] ? 'active' : 'inactive' ?>">
                        <?= $user['is_active'] ? 'Yes' : 'No' ?>
                      </span>
                    </td>
                    <td class="text-center">
                      <span class="badge role-badge role-<?= $user['is_admin'] ? 'admin' : 'user' ?>">
                        <?= $user['is_admin'] ? 'Yes' : 'No' ?>
                      </span>
                    </td>
                    <td class="text-center"><?= date('M d, Y', strtotime($user['created_at'])) ?></td>
                    <td class="text-center">
                      <div class="btn-group btn-group-sm" role="group">
                        <button class="btn btn-outline-primary edit-user" data-id="<?= $user['id'] ?>" title="Edit">
                          <i class="bi bi-pencil"></i>
                        </button>
                        <?php if ($user['id'] !== $_SESSION['user']['user_id']): ?>
                          <button class="btn btn-outline-danger delete-user" data-id="<?= $user['id'] ?>" title="Delete">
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
              $perPage = $pagination['per_page'] ?? 6;
              $currentPage = $pagination['current_page'] ?? 1;
              $start = $totalCount > 0 ? (($currentPage - 1) * $perPage) + 1 : 0;
              $end = $totalCount > 0 ? min($currentPage * $perPage, $totalCount) : 0;
              ?>
              Showing <?= $start ?> to <?= $end ?> of <?= $totalCount ?> users
            </span>
          </div>
          <nav aria-label="User pagination">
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

  <!-- Edit User Modal -->
  <div class="modal fade" id="userModal" tabindex="-1" aria-labelledby="userModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="userModalLabel">Edit User</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="userForm">
            <input type="hidden" id="userId" name="id">
            <div class="row g-3">
              <div class="col-md-6">
                <label for="first_name" class="form-label">First Name <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="first_name" name="first_name" required>
              </div>
              <div class="col-md-6">
                <label for="last_name" class="form-label">Last Name <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="last_name" name="last_name" required>
              </div>
              <div class="col-md-12">
                <label for="username" class="form-label">Username <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="username" name="username" required>
              </div>
              <div class="col-md-12" id="passwordFields">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password">
                <small class="text-muted">Leave blank to keep current password</small>
              </div>
              <div class="col-md-6">
                <label for="is_admin" class="form-label">Admin Role</label>
                <select class="form-select" id="is_admin" name="is_admin">
                  <option value="0">No</option>
                  <option value="1">Yes</option>
                </select>
              </div>
              <div class="col-md-6">
                <label for="is_active" class="form-label">Active Status</label>
                <select class="form-select" id="is_active" name="is_active">
                  <option value="1">Yes</option>
                  <option value="0">No</option>
                </select>
              </div>
            </div>
          </form>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="button" class="btn btn-primary" id="saveUserBtn">
            <i class="bi bi-save me-1"></i> Save User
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
            <h5 class="mb-2" id="deleteModalMessage">Are you sure you want to delete this user?</h5>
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
            <i class="bi bi-trash me-1"></i> Delete User
          </button>
        </div>
      </div>
    </div>
  </div>
</body>

<?php require base_path('views/admin/users/footer.php'); ?>