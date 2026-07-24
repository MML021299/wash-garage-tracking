<style>
  .navbar-clay {
    background: rgba(255, 255, 255, 0.98);
    backdrop-filter: blur(12px);
    box-shadow: 0 8px 20px rgba(0, 50, 80, 0.08);
    padding: 0.5rem 1rem;
    border-bottom: 1px solid rgba(90, 169, 230, 0.2);
  }

  @media (min-width: 768px) {
    .navbar-clay {
      padding: 0.7rem 1.8rem;
    }

    body {
      padding-top: 80px;
    }
  }

  /* Navbar left section: Competitions label styling */
  .navbar-competitions {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-weight: 600;
    font-size: 1.1rem;
    color: #1f6390;
    text-decoration: none;
  }

  .navbar-competitions i {
    font-size: 1.2rem;
    color: #5aa9e6;
  }

  @media (min-width: 576px) {
    .navbar-competitions {
      font-size: 1.25rem;
      gap: 0.6rem;
    }

    .navbar-competitions i {
      font-size: 1.35rem;
    }
  }

  .navbar-competitions:hover {
    color: #0f4b6e;
  }

  .avatar-circle {
    width: 38px;
    height: 38px;
    background: linear-gradient(145deg, #7abff7, #5aa9e6);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: 600;
    font-size: 1rem;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    transition: transform 0.2s;
    cursor: pointer;
  }

  @media (min-width: 768px) {
    .avatar-circle {
      width: 42px;
      height: 42px;
      font-size: 1.1rem;
    }
  }

  .avatar-circle:hover {
    transform: scale(1.02);
  }

  /* Profile dropdown */
  .profile-dropdown .dropdown-menu {
    min-width: 200px;
    padding: 0.5rem 0;
  }

  .profile-dropdown .dropdown-item {
    padding: 0.6rem 1.2rem;
    color: #1f6390;
    transition: all 0.2s;
  }

  .profile-dropdown .dropdown-item:hover {
    background: rgba(90, 169, 230, 0.08);
    color: #0a4b7a;
  }

  .profile-dropdown .dropdown-item i {
    font-size: 1.1rem;
  }

  /* Responsive adjustments */
  @media (max-width: 575px) {
    .navbar-competitions span {
      display: none;
    }

    .navbar-competitions i {
      font-size: 1.3rem;
    }
  }
</style>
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
      <a href="/home" class="navbar-competitions">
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