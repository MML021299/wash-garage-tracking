<!-- SIDEBAR -->
<style>
  .sidebar-overlay {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.4);
    z-index: 1045;
    backdrop-filter: blur(4px);
  }

  .sidebar-overlay.active {
    display: block;
  }

  .sidebar-wrapper {
    position: fixed;
    top: 0;
    left: 0;
    width: 280px;
    height: 100%;
    background: linear-gradient(180deg, #f0f7fe 0%, #e3eef9 100%);
    z-index: 1046;
    transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: 4px 0 20px rgba(0, 50, 80, 0.12);
    border-right: 1px solid rgba(90, 169, 230, 0.15);
    overflow-y: auto;
    display: flex;
    flex-direction: column;
    transform: translateX(-100%);
  }

  .sidebar-wrapper.open {
    transform: translateX(0);
  }

  /* Sidebar header with logo */
  .sidebar-header {
    padding: 1.5rem 1.2rem 1rem;
    border-bottom: 1px solid rgba(90, 169, 230, 0.2);
    display: flex;
    align-items: center;
    gap: 0.75rem;
    flex-shrink: 0;
    position: relative;
  }

  .sidebar-logo {
    width: 48px;
    height: 48px;
    background: linear-gradient(145deg, #7abff7, #4a9fe0);
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.6rem;
    box-shadow: 0 4px 12px rgba(74, 159, 224, 0.3);
    flex-shrink: 0;
  }

  .sidebar-brand {
    font-weight: 700;
    font-size: 1.3rem;
    color: #0a4b7a;
    letter-spacing: -0.3px;
    line-height: 1.2;
    flex: 1;
  }

  .sidebar-brand small {
    display: block;
    font-weight: 400;
    font-size: 0.7rem;
    color: #4a8ab0;
    letter-spacing: 0.5px;
    text-transform: uppercase;
  }

  /* Close button - visible on all screen sizes */
  .sidebar-close-btn {
    background: none;
    border: none;
    color: #1f6390;
    font-size: 1.3rem;
    padding: 0.3rem;
    cursor: pointer;
    transition: all 0.2s;
    border-radius: 50%;
    width: 36px;
    height: 36px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
  }

  .sidebar-close-btn:hover {
    background: rgba(90, 169, 230, 0.15);
    color: #0a4b7a;
    transform: rotate(90deg);
  }

  .sidebar-close-btn i {
    font-size: 1.2rem;
  }

  /* Sidebar navigation */
  .sidebar-nav {
    padding: 1.2rem 0.8rem;
    flex: 1;
  }

  .sidebar-nav .nav-label {
    font-size: 0.7rem;
    text-transform: uppercase;
    letter-spacing: 0.8px;
    color: #6a9bb8;
    padding: 0.5rem 1rem 0.3rem;
    font-weight: 600;
  }

  .sidebar-nav .nav-item {
    display: flex;
    align-items: center;
    gap: 0.9rem;
    padding: 0.7rem 1rem;
    border-radius: 12px;
    color: #1f6390;
    text-decoration: none;
    transition: all 0.2s;
    cursor: pointer;
    font-weight: 500;
    font-size: 0.95rem;
    margin-bottom: 0.2rem;
    position: relative;
  }

  .sidebar-nav .nav-item:hover {
    background: rgba(90, 169, 230, 0.12);
    color: #0a4b7a;
  }

  .sidebar-nav .nav-item.active {
    background: linear-gradient(135deg, rgba(90, 169, 230, 0.18), rgba(74, 159, 224, 0.08));
    color: #0a4b7a;
    font-weight: 600;
  }

  .sidebar-nav .nav-item.active::before {
    content: '';
    position: absolute;
    left: 0;
    top: 10%;
    height: 80%;
    width: 4px;
    background: linear-gradient(180deg, #5aa9e6, #3d8ed4);
    border-radius: 0 4px 4px 0;
  }

  .sidebar-nav .nav-item i {
    width: 1.4rem;
    font-size: 1.2rem;
    color: #4a8ab0;
    text-align: center;
    flex-shrink: 0;
  }

  .sidebar-nav .nav-item.active i {
    color: #2a7fc9;
  }

  .sidebar-nav .nav-item .badge {
    margin-left: auto;
    background: #5aa9e6;
    color: white;
    font-size: 0.7rem;
    padding: 0.2rem 0.6rem;
    border-radius: 30px;
  }

  /* Sidebar footer */
  .sidebar-footer {
    padding: 1rem 1.2rem;
    border-top: 1px solid rgba(90, 169, 230, 0.15);
    flex-shrink: 0;
  }

  .sidebar-footer .user-info {
    display: flex;
    align-items: center;
    gap: 0.75rem;
  }

  .sidebar-footer .user-avatar {
    width: 36px;
    height: 36px;
    background: linear-gradient(145deg, #7abff7, #5aa9e6);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: 600;
    font-size: 0.9rem;
  }

  .sidebar-footer .user-name {
    font-weight: 500;
    color: #0a4b7a;
    font-size: 0.9rem;
  }

  .sidebar-footer .user-role {
    font-size: 0.7rem;
    color: #6a9bb8;
  }

  /* Mobile responsive */
  @media (max-width: 767px) {
    .sidebar-wrapper {
      width: 280px;
      transform: translateX(-100%);
    }

    .sidebar-wrapper.open {
      transform: translateX(0);
    }

    .sidebar-header {
      padding: 1.2rem 1rem 0.8rem;
    }
  }

  @media (min-width: 768px) {
    .sidebar-wrapper {
      transform: translateX(-100%);
    }

    .sidebar-wrapper.open {
      transform: translateX(0);
    }

    .sidebar-overlay {
      display: none !important;
    }
  }

  @media (max-width: 991px) {
    body.sidebar-open {
      padding-left: 0;
    }
  }

  /* Scrollbar styling */
  .sidebar-wrapper::-webkit-scrollbar {
    width: 4px;
  }

  .sidebar-wrapper::-webkit-scrollbar-track {
    background: transparent;
  }

  .sidebar-wrapper::-webkit-scrollbar-thumb {
    background: rgba(90, 169, 230, 0.3);
    border-radius: 10px;
  }

  .sidebar-wrapper::-webkit-scrollbar-thumb:hover {
    background: rgba(90, 169, 230, 0.5);
  }
</style>

<!-- Sidebar Overlay -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<!-- Sidebar Wrapper -->
<div class="sidebar-wrapper" id="sidebarWrapper">
  <!-- Sidebar Header with Logo and Close Button -->
  <div class="sidebar-header">
    <div class="sidebar-logo">
      <i class="bi bi-droplet"></i>
    </div>
    <div class="sidebar-brand">
      Wash Garage
      <small>Carwash Pro</small>
    </div>
    <!-- Close button - visible on all screen sizes -->
    <button class="sidebar-close-btn" id="sidebarCloseBtn" aria-label="Close sidebar">
      <i class="bi bi-x-lg"></i>
    </button>
  </div>

  <!-- Sidebar Navigation -->
  <nav class="sidebar-nav">
    <div class="nav-label">Main Menu</div>

    <a href="/transactions" class="nav-item <?php echo ($currentPage ?? '') === 'transactions' ? 'active' : ''; ?>" data-page="transactions">
      <i class="bi bi-receipt"></i>
      Transactions
    </a>

    <?php if (isset($_SESSION['user']['is_admin']) && $_SESSION['user']['is_admin']): ?>
      <a href="/analytics" class="nav-item <?php echo ($currentPage ?? '') === 'analytics' ? 'active' : ''; ?>" data-page="analytics">
        <i class="bi bi-graph-up-arrow"></i>
        Analytics
      </a>
      <a href="/users" class="nav-item <?php echo ($currentPage ?? '') === 'users' ? 'active' : ''; ?>" data-page="users">
        <i class="bi bi-people"></i>
        Users Management
      </a>

      <a href="/payroll" class="nav-item <?php echo ($currentPage ?? '') === 'payroll' ? 'active' : ''; ?>" data-page="payroll">
        <i class="bi bi-wallet2"></i>
        Payroll
      </a>
    <?php endif; ?>
  </nav>

  <!-- Sidebar Footer with User Info -->
  <div class="sidebar-footer">
    <div class="user-info">
      <div class="user-avatar" id="sidebarUserAvatar">
        <?php
        $initial = isset($_SESSION['user']['username']) ? strtoupper(substr($_SESSION['user']['username'], 0, 1)) : 'U';
        echo $initial;
        ?>
      </div>
      <div>
        <div class="user-name" id="sidebarUserName">
          <?php echo $_SESSION['user']['username'] ?? 'User'; ?>
          <?php if (isset($_SESSION['user']['is_admin']) && $_SESSION['user']['is_admin']): ?>
            <span class="badge bg-primary ms-1" style="font-size: 0.6rem; padding: 2px 6px;">Admin</span>
          <?php endif; ?>
        </div>
        <div class="user-role">Carwash Pro</div>
      </div>
    </div>
  </div>
</div>

<script>
  (function() {
    // Sidebar elements
    const sidebarWrapper = document.getElementById('sidebarWrapper');
    const sidebarOverlay = document.getElementById('sidebarOverlay');
    const sidebarCloseBtn = document.getElementById('sidebarCloseBtn');

    // Function to toggle sidebar
    window.toggleSidebar = function(forceState) {
      const isOpen = sidebarWrapper.classList.contains('open');
      const newState = forceState !== undefined ? forceState : !isOpen;

      if (newState) {
        sidebarWrapper.classList.add('open');
        if (sidebarOverlay) sidebarOverlay.classList.add('active');
        document.body.classList.add('sidebar-open');
      } else {
        sidebarWrapper.classList.remove('open');
        if (sidebarOverlay) sidebarOverlay.classList.remove('active');
        document.body.classList.remove('sidebar-open');
      }
    };

    // Close sidebar via close button (works on all screen sizes)
    if (sidebarCloseBtn) {
      sidebarCloseBtn.addEventListener('click', function(e) {
        e.stopPropagation();
        window.toggleSidebar(false);
      });
    }

    // Toggle sidebar via overlay (mobile)
    if (sidebarOverlay) {
      sidebarOverlay.addEventListener('click', function() {
        window.toggleSidebar(false);
      });
    }

    // Handle nav item clicks
    document.querySelectorAll('.sidebar-nav .nav-item').forEach(item => {
      item.addEventListener('click', function(e) {
        // Close sidebar on mobile after navigation
        if (window.innerWidth < 768) {
          // Don't prevent default for actual links
          if (this.getAttribute('href') === '#') {
            e.preventDefault();
          }
          window.toggleSidebar(false);
        }
      });
    });

    // Close sidebar when clicking outside (for mobile)
    document.addEventListener('click', function(e) {
      if (window.innerWidth < 768) {
        const isClickInside = sidebarWrapper.contains(e.target) ||
          e.target.closest('#sidebarToggleBtn');
        if (!isClickInside && sidebarWrapper.classList.contains('open')) {
          window.toggleSidebar(false);
        }
      }
    });

    // Handle window resize
    let resizeTimer;
    window.addEventListener('resize', function() {
      clearTimeout(resizeTimer);
      resizeTimer = setTimeout(() => {
        if (window.innerWidth >= 768) {
          // On desktop, ensure overlay is hidden
          if (sidebarOverlay) sidebarOverlay.classList.remove('active');
        }
      }, 250);
    });

    // Keyboard shortcut: Escape to close sidebar
    document.addEventListener('keydown', function(e) {
      if (e.key === 'Escape' && sidebarWrapper.classList.contains('open')) {
        window.toggleSidebar(false);
      }
    });

    // Initialize sidebar state - closed by default on mobile
    if (window.innerWidth < 768) {
      window.toggleSidebar(false);
    } else {
      // On desktop, sidebar starts closed
      window.toggleSidebar(false);
    }
  })();
</script>