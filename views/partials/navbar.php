<!-- NAVBAR: Left side now has toggle button and brand -->
<nav class="navbar navbar-expand navbar-clay fixed-top">
  <div class="container-fluid px-3 px-sm-4">
    <!-- Left side: toggle button + brand -->
    <div class="d-flex align-items-center gap-2">
      <!-- Sidebar Toggle Button - Only ONE instance, using inline styles to prevent duplication -->
      <button
        id="sidebarToggleBtn"
        aria-label="Toggle sidebar"
        style="
          background: none;
          border: none;
          color: #1f6390;
          font-size: 1.5rem;
          padding: 0.2rem 0.3rem;
          cursor: pointer;
          transition: color 0.2s;
          display: flex;
          align-items: center;
          justify-content: center;
          line-height: 1;
        "
        onmouseover="this.style.color='#0a4b7a'"
        onmouseout="this.style.color='#1f6390'">
        <i class="bi bi-list"></i>
      </button>

      <!-- Brand / Competitions label -->
      <a href="#" class="navbar-competitions">
        <i class="bi bi-droplet"></i>
        <span>Wash Garage</span>
      </a>
    </div>

    <!-- Right side: profile dropdown only -->
    <div class="d-flex align-items-center gap-2 gap-sm-3 ms-auto">
      <div class="dropdown profile-dropdown">
        <div
          class="avatar-circle"
          id="userAvatarDropdown"
          data-bs-toggle="dropdown"
          aria-expanded="false"
          role="button">
          <span id="userInitials">U</span>
        </div>
        <ul
          class="dropdown-menu dropdown-menu-end shadow-sm border-0 rounded-4 mt-2">
          <li class="px-3 py-2 text-muted small" id="profileUserName">
            Logged in as
          </li>
          <li>
            <hr class="dropdown-divider" />
          </li>
          <a class="dropdown-item" id="logoutBtn"><i class="bi bi-box-arrow-right me-2"></i>Sign Out</a>
        </ul>
      </div>
    </div>
  </div>
</nav>

<script>
  (function() {
    const logoutBtn = document.getElementById('logoutBtn');

    if (logoutBtn) {
      logoutBtn.addEventListener('click', function(e) {
        e.preventDefault();
        e.stopPropagation();

        // Simple form submission method (most reliable)
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '/session';
        form.style.display = 'none';

        // Add method spoofing for DELETE
        const methodInput = document.createElement('input');
        methodInput.type = 'hidden';
        methodInput.name = '_method';
        methodInput.value = 'DELETE';
        form.appendChild(methodInput);

        // Add CSRF token if available
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
        if (csrfToken) {
          const csrfInput = document.createElement('input');
          csrfInput.type = 'hidden';
          csrfInput.name = '_token';
          csrfInput.value = csrfToken;
          form.appendChild(csrfInput);
        }

        // Submit the form
        document.body.appendChild(form);
        form.submit();
      });
    }

    // Check authentication
    let currentUser = `<?= $_SESSION['user']['username'] ?? '' ?>`;
    if (!currentUser) {
      window.location.href = "/";
      return;
    }

    // Set user display
    document.getElementById("userInitials").innerText = currentUser
      .charAt(0)
      .toUpperCase();
    document.getElementById(
      "profileUserName"
    ).innerHTML = `<i class="bi bi-person-circle me-1"></i> ${currentUser}`;

    // Sidebar toggle - single instance with inline event
    const toggleBtn = document.getElementById('sidebarToggleBtn');
    if (toggleBtn) {
      toggleBtn.addEventListener('click', function(e) {
        e.stopPropagation();
        if (typeof window.toggleSidebar === 'function') {
          window.toggleSidebar();
        }
      });
    }
  })();
</script>