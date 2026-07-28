<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    // Initialize sidebar state - ensure it's closed on mobile
    if (window.innerWidth < 768 && typeof window.toggleSidebar === 'function') {
      window.toggleSidebar(false);
    }

    // DOM Elements
    const modal = new bootstrap.Modal(document.getElementById('userModal'), {
      backdrop: 'static',
      keyboard: true,
      focus: true
    });
    const form = document.getElementById('userForm');
    const saveBtn = document.getElementById('saveUserBtn');
    const userId = document.getElementById('userId');
    const modalTitle = document.getElementById('userModalLabel');
    const modalElement = document.getElementById('userModal');
    const tableBody = document.querySelector('#usersTable tbody');

    // Delete Modal Elements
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

    // Pagination Elements
    const paginationList = document.getElementById('paginationList');
    const paginationInfo = document.getElementById('paginationInfo');
    let currentPage = <?= $pagination['current_page'] ?? 1 ?>;
    let totalPages = <?= $pagination['total_pages'] ?? 1 ?>;
    let totalCount = <?= $pagination['total_count'] ?? 0 ?>;
    const perPage = <?= $pagination['per_page'] ?? 6 ?>;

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

    // ========== PAGINATION FUNCTIONS ==========

    function updatePaginationInfo(page, total, count) {
      const start = count > 0 ? (page - 1) * perPage + 1 : 0;
      const end = count > 0 ? Math.min(page * perPage, count) : 0;
      if (count === 0) {
        paginationInfo.textContent = 'Showing 0 of 0 users';
      } else {
        paginationInfo.textContent = `Showing ${start} to ${end} of ${count} users`;
      }
    }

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

      html += `<li class="page-item ${page >= total ? 'disabled' : ''}">
        <a class="page-link" href="#" data-page="${page + 1}" aria-label="Next">
          <i class="bi bi-chevron-right"></i>
        </a>
      </li>`;

      paginationList.innerHTML = html;
      updatePaginationInfo(page, total, totalCount);
    }

    async function loadPage(page) {
      if (page < 1 || page > totalPages) {
        return;
      }

      currentPage = page;

      try {
        // Show loading state
        const loadingRow = document.createElement('tr');
        loadingRow.id = 'loadingRow';
        loadingRow.innerHTML = `
          <td colspan="8" class="text-center py-4">
            <div class="spinner-border text-primary" role="status">
              <span class="visually-hidden">Loading...</span>
            </div>
            <p class="mt-2 text-muted">Loading page ${currentPage}...</p>
          </td>
        `;

        const existingLoading = document.getElementById('loadingRow');
        if (existingLoading) existingLoading.remove();

        tableBody.innerHTML = '';
        tableBody.appendChild(loadingRow);

        const url = `/users?page=${currentPage}`;
        const response = await fetch(url, {
          headers: {
            'Accept': 'application/json'
          }
        });

        if (!response.ok) {
          throw new Error('Failed to load page');
        }

        const result = await response.json();

        const loadingRowElement = document.getElementById('loadingRow');
        if (loadingRowElement) loadingRowElement.remove();

        if (result.success) {
          updateTable(result.users);

          if (result.pagination) {
            totalPages = result.pagination.total_pages;
            totalCount = result.pagination.total_count;
            currentPage = result.pagination.current_page;
            renderPagination(currentPage, totalPages);
            updatePaginationInfo(currentPage, totalPages, totalCount);
          }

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
        const loadingRowElement = document.getElementById('loadingRow');
        if (loadingRowElement) loadingRowElement.remove();
        showError('An error occurred while loading the page');
      }
    }

    // ========== TABLE FUNCTIONS ==========

    function escapeHtml(text) {
      if (!text) return '';
      const div = document.createElement('div');
      div.textContent = text;
      return div.innerHTML;
    }

    function getStatusBadge(isActive) {
      const statusClass = isActive ? 'active' : 'inactive';
      const label = isActive ? 'Yes' : 'No';
      return `<span class="badge status-badge status-${statusClass}">${label}</span>`;
    }

    function getRoleBadge(isAdmin) {
      const roleClass = isAdmin ? 'admin' : 'user';
      const label = isAdmin ? 'Yes' : 'No';
      return `<span class="badge role-badge role-${roleClass}">${label}</span>`;
    }

    function updateTable(users) {
      tableBody.innerHTML = '';

      if (!users || users.length === 0) {
        tableBody.innerHTML = `
          <tr>
            <td colspan="8" class="text-center py-4 text-muted">
              <i class="bi bi-inbox fs-1 d-block mb-2"></i>
              No users found.
            </td>
          </tr>
        `;
        return;
      }

      const currentUserId = <?= $_SESSION['user']['user_id'] ?? 0 ?>;

      users.forEach((user, index) => {
        const row = document.createElement('tr');
        row.dataset.id = user.id;
        row.style.opacity = '0';
        row.style.transform = 'translateY(-20px)';
        row.style.transition = 'all 0.3s ease';

        const rowNumber = (currentPage - 1) * perPage + index + 1;
        const canDelete = user.id !== currentUserId;

        row.innerHTML = `
          <td class="text-center">${rowNumber}</td>
          <td class="text-center">${escapeHtml(user.first_name)}</td>
          <td class="text-center">${escapeHtml(user.last_name)}</td>
          <td class="text-center">${escapeHtml(user.username)}</td>
          <td class="text-center">${getStatusBadge(user.is_active)}</td>
          <td class="text-center">${getRoleBadge(user.is_admin)}</td>
          <td class="text-center">${user.created_at ? new Date(user.created_at).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' }) : '-'}</td>
          <td class="text-center">
            <div class="btn-group btn-group-sm" role="group">
              <button class="btn btn-outline-primary edit-user" data-id="${user.id}" title="Edit">
                <i class="bi bi-pencil"></i>
              </button>
              ${canDelete ? `<button class="btn btn-outline-danger delete-user" data-id="${user.id}" title="Delete">
                <i class="bi bi-trash"></i>
              </button>` : ''}
            </div>
          </td>
        `;

        row.querySelector('.edit-user').addEventListener('click', function() {
          const id = this.dataset.id;
          editUser(id);
        });

        if (canDelete) {
          row.querySelector('.delete-user').addEventListener('click', function() {
            const id = this.dataset.id;
            confirmDeleteUser(id);
          });
        }

        tableBody.appendChild(row);

        void row.offsetHeight;
        row.style.opacity = '1';
        row.style.transform = 'translateY(0)';
      });
    }

    // ========== USER CRUD OPERATIONS ==========

    function resetForm() {
      form.reset();
      userId.value = '';
      document.getElementById('password').value = '';
      document.getElementById('password').placeholder = 'Enter new password (optional)';
      document.getElementById('password').removeAttribute('required');
      document.getElementById('passwordFields').querySelector('small').textContent = 'Leave blank to keep current password';
      document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
      document.querySelectorAll('.invalid-feedback').forEach(el => el.remove());
    }

    function populateForm(user) {
      userId.value = user.id;
      document.getElementById('first_name').value = user.first_name;
      document.getElementById('last_name').value = user.last_name;
      document.getElementById('username').value = user.username;
      document.getElementById('is_admin').value = user.is_admin ? '1' : '0';
      document.getElementById('is_active').value = user.is_active ? '1' : '0';
      document.getElementById('password').value = '';
      document.getElementById('password').removeAttribute('required');
      document.getElementById('password').placeholder = 'Enter new password (optional)';
      document.getElementById('passwordFields').querySelector('small').textContent = 'Leave blank to keep current password';
    }

    async function editUser(id) {
      try {
        const row = document.querySelector(`tr[data-id="${id}"]`);
        if (!row) {
          showError('User not found');
          return;
        }

        const cells = row.querySelectorAll('td');
        const user = {
          id: id,
          first_name: cells[1].textContent.trim(),
          last_name: cells[2].textContent.trim(),
          username: cells[3].textContent.trim(),
          is_active: cells[4].querySelector('.status-badge')?.textContent.trim() === 'Yes',
          is_admin: cells[5].querySelector('.role-badge')?.textContent.trim() === 'Yes'
        };

        populateForm(user);
        modalTitle.textContent = 'Edit User';
        modal.show();
      } catch (error) {
        showError('Error loading user data');
        console.error('Error:', error);
      }
    }

    async function saveUser() {
      const formData = new FormData(form);
      const data = Object.fromEntries(formData);

      // Convert checkbox values
      data.is_admin = data.is_admin === '1' ? '1' : '0';
      data.is_active = data.is_active === '1' ? '1' : '0';

      const isEdit = data.id && data.id !== '';

      // Validate required fields
      if (!data.first_name || !data.last_name || !data.username) {
        showError('First name, last name, and username are required');
        return;
      }

      const url = '/users/update';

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
          modal.hide();
          await loadPage(currentPage);
        } else {
          showError(result.message);
        }
      } catch (error) {
        showError('An error occurred while saving. Please try again.');
        console.error('Error:', error);
      } finally {
        saveBtn.disabled = false;
        saveBtn.innerHTML = '<i class="bi bi-save me-1"></i> Save User';
      }
    }

    function confirmDeleteUser(id) {
      const row = document.querySelector(`tr[data-id="${id}"]`);
      if (row) {
        const cells = row.querySelectorAll('td');
        const firstName = cells[1].textContent.trim();
        const lastName = cells[2].textContent.trim();
        const username = cells[3].textContent.trim();

        deleteModalMessage.textContent = `Are you sure you want to delete user "${username}"?`;
        deleteModalDetails.innerHTML = `
          <div class="mt-2">
            <span class="badge bg-light text-dark me-1">Name: ${firstName} ${lastName}</span>
            <span class="badge bg-light text-dark">Username: ${username}</span>
          </div>
          <small class="text-muted d-block mt-2">This action cannot be undone.</small>
        `;

        pendingDeleteId = id;
        deleteModal.show();
      } else {
        showError('User not found');
      }
    }

    async function executeDelete() {
      if (!pendingDeleteId) return;

      confirmDeleteBtn.disabled = true;
      const originalBtnHtml = confirmDeleteBtn.innerHTML;
      confirmDeleteBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Deleting...';

      try {
        const response = await fetch('/users/delete', {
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
          deleteModal.hide();
          await loadPage(currentPage);
        } else {
          showError(result.message);
        }
      } catch (error) {
        showError('An error occurred while deleting. Please try again.');
        console.error('Error:', error);
      } finally {
        confirmDeleteBtn.disabled = false;
        confirmDeleteBtn.innerHTML = originalBtnHtml;
        pendingDeleteId = null;
      }
    }

    // ========== MODAL ANIMATION SETUP ==========

    modalElement.addEventListener('show.bs.modal', function() {
      modalElement.querySelector('.modal-content').style.opacity = '0';
      void modalElement.querySelector('.modal-content').offsetHeight;
    });

    modalElement.addEventListener('shown.bs.modal', function() {
      modalElement.querySelector('.modal-content').style.opacity = '';
      setTimeout(() => {
        document.getElementById('first_name').focus();
      }, 300);
    });

    // ========== EVENT LISTENERS ==========

    saveBtn.addEventListener('click', saveUser);

    form.addEventListener('keypress', function(e) {
      if (e.key === 'Enter') {
        e.preventDefault();
        saveUser();
      }
    });

    modalElement.addEventListener('hidden.bs.modal', function() {
      resetForm();
    });

    deleteModalElement.addEventListener('hidden.bs.modal', function() {
      pendingDeleteId = null;
      confirmDeleteBtn.disabled = false;
      confirmDeleteBtn.innerHTML = '<i class="bi bi-trash me-1"></i> Delete User';
    });

    confirmDeleteBtn.addEventListener('click', executeDelete);

    // ========== PAGINATION EVENT LISTENER ==========

    paginationList.addEventListener('click', function(e) {
      const link = e.target.closest('a.page-link');
      if (!link) return;

      e.preventDefault();

      const page = parseInt(link.dataset.page);
      if (isNaN(page)) return;

      const parentLi = link.closest('li');
      if (parentLi && parentLi.classList.contains('disabled')) return;

      loadPage(page);
    });

    // ========== INITIALIZE ==========

    renderPagination(currentPage, totalPages);
    updatePaginationInfo(currentPage, totalPages, totalCount);

    // Edit buttons (initial load)
    document.querySelectorAll('.edit-user').forEach(btn => {
      btn.addEventListener('click', function() {
        const id = this.dataset.id;
        editUser(id);
      });
    });

    // Delete buttons (initial load)
    document.querySelectorAll('.delete-user').forEach(btn => {
      btn.addEventListener('click', function() {
        const id = this.dataset.id;
        confirmDeleteUser(id);
      });
    });
  });
</script>