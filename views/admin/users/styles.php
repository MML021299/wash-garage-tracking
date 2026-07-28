<style>
  * {
    font-family: "Inter", system-ui, -apple-system, "Segoe UI", Roboto,
      sans-serif;
  }

  body {
    background: linear-gradient(135deg, #eef5fc 0%, #e0f0fa 100%);
    min-height: 100vh;
    margin: 0;
    padding-top: 70px;
    padding-bottom: 1rem;
    transition: padding-left 0.3s cubic-bezier(0.4, 0, 0.2, 1);
  }

  /* Main content wrapper - will be pushed when sidebar is open on desktop */
  .main-content-wrapper {
    transition: margin-left 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    padding: 1rem;
  }

  @media (min-width: 768px) {
    body.sidebar-open .main-content-wrapper {
      margin-left: 280px;
    }
  }

  /* Page content area */
  .page-content {
    padding: 1.5rem;
    background: rgba(255, 255, 255, 0.6);
    backdrop-filter: blur(4px);
    border-radius: 1.5rem;
    border: 1px solid rgba(255, 255, 255, 0.7);
    box-shadow: 0 4px 16px rgba(0, 50, 80, 0.06);
    min-height: 60vh;
  }

  @media (max-width: 767px) {
    .page-content {
      padding: 1rem;
      border-radius: 1rem;
    }
  }

  /* Status badges - matching Transactions page style */
  .status-badge {
    padding: 0.4rem 0.8rem;
    border-radius: 30px;
    font-weight: 500;
    font-size: 0.75rem;
    letter-spacing: 0.3px;
  }

  .status-active {
    background: #d4edda;
    color: #155724;
  }

  .status-inactive {
    background: #f8d7da;
    color: #721c24;
  }

  /* Role badges - matching Transactions page style */
  .role-badge {
    padding: 0.4rem 0.8rem;
    border-radius: 30px;
    font-weight: 500;
    font-size: 0.75rem;
    letter-spacing: 0.3px;
  }

  .role-admin {
    background: #cce5ff;
    color: #004085;
  }

  .role-user {
    background: #e2e3e5;
    color: #383d41;
  }

  /* Table styling - matching Transactions page */
  .users-table {
    font-size: 0.9rem;
  }

  .users-table thead th {
    background: #f8f9fa;
    color: #495057;
    font-weight: 600;
    border-bottom: 2px solid #dee2e6;
    padding: 0.75rem 0.5rem;
    white-space: nowrap;
    text-align: center;
  }

  .users-table tbody td {
    padding: 0.75rem 0.5rem;
    vertical-align: middle;
    text-align: center;
  }

  .users-table tbody tr:hover {
    background: #f8f9fa;
  }

  /* Center the badges in their cells */
  .users-table tbody td .badge {
    display: inline-block;
    margin: 0 auto;
  }

  /* Center the action buttons */
  .users-table tbody td .btn-group {
    display: inline-flex;
    justify-content: center;
  }

  /* ========== MODAL STYLES - Matching Transactions page ========== */

  .modal-content {
    border: none;
    border-radius: 1rem;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
    transform: scale(0.95) translateY(20px);
    opacity: 0;
    transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
  }

  .modal.show .modal-content {
    transform: scale(1) translateY(0);
    opacity: 1;
  }

  .modal-body {
    padding: 1.5rem;
    transform: translateY(10px);
    opacity: 0;
    transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1) 0.15s;
    position: relative;
    max-height: calc(90vh - 140px);
    overflow-y: auto;
  }

  .modal.show .modal-body {
    transform: translateY(0);
    opacity: 1;
  }

  .modal-header {
    background: linear-gradient(135deg, #f0f7fe 0%, #e3eef9 100%);
    border-radius: 1rem 1rem 0 0;
    border-bottom: 1px solid rgba(90, 169, 230, 0.15);
    padding: 1.5rem;
    transform: translateY(-10px);
    opacity: 0;
    transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1) 0.1s;
    flex-shrink: 0;
  }

  .modal.show .modal-header {
    transform: translateY(0);
    opacity: 1;
  }

  .modal-footer {
    border-top: 1px solid rgba(90, 169, 230, 0.15);
    padding: 1rem 1.5rem;
    transform: translateY(10px);
    opacity: 0;
    transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1) 0.2s;
    flex-shrink: 0;
  }

  .modal.show .modal-footer {
    transform: translateY(0);
    opacity: 1;
  }

  /* Modal backdrop animation */
  .modal-backdrop {
    opacity: 0;
    transition: opacity 0.3s ease;
  }

  .modal-backdrop.show {
    opacity: 0.5;
  }

  /* Form fields staggered animation */
  .modal-body .row .col-md-6,
  .modal-body .row .col-md-4,
  .modal-body .row .col-md-12 {
    opacity: 0;
    transform: translateX(-15px);
    transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
  }

  .modal.show .modal-body .row .col-md-6,
  .modal.show .modal-body .row .col-md-4,
  .modal.show .modal-body .row .col-md-12 {
    opacity: 1;
    transform: translateX(0);
  }

  /* Staggered delays for form fields */
  .modal.show .modal-body .row .col-md-6:nth-child(1) {
    transition-delay: 0.15s;
  }

  .modal.show .modal-body .row .col-md-6:nth-child(2) {
    transition-delay: 0.2s;
  }

  .modal.show .modal-body .row .col-md-6:nth-child(3) {
    transition-delay: 0.25s;
  }

  .modal.show .modal-body .row .col-md-6:nth-child(4) {
    transition-delay: 0.3s;
  }

  .modal.show .modal-body .row .col-md-6:nth-child(5) {
    transition-delay: 0.35s;
  }

  .modal.show .modal-body .row .col-md-12 {
    transition-delay: 0.4s;
  }

  /* Responsive modal adjustments */
  @media (max-width: 576px) {
    .modal-body {
      padding: 1rem;
      max-height: calc(90vh - 120px);
    }

    .modal-header {
      padding: 1rem;
    }

    .modal-footer {
      padding: 0.75rem 1rem;
    }

    .form-label {
      font-size: 0.8rem;
    }

    .form-control,
    .form-select {
      font-size: 0.85rem;
    }

    .modal-dialog {
      margin: 0.5rem;
    }
  }

  /* Loading spinner */
  .spinner-border-sm {
    width: 1rem;
    height: 1rem;
    border-width: 0.15em;
  }

  /* ========== SNACKBAR STYLES ========== */
  .snackbar-container {
    position: fixed;
    top: 20px;
    right: 20px;
    z-index: 9999;
    display: flex;
    flex-direction: column;
    gap: 12px;
    max-width: 450px;
    width: 100%;
    pointer-events: none;
  }

  .snackbar {
    pointer-events: auto;
    padding: 16px 20px;
    border-radius: 12px;
    background: #ffffff;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15), 0 2px 8px rgba(0, 0, 0, 0.08);
    display: flex;
    align-items: flex-start;
    gap: 12px;
    transform: translateX(120%);
    opacity: 0;
    transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
    border-left: 5px solid #0d6efd;
    position: relative;
    overflow: hidden;
  }

  .snackbar.show {
    transform: translateX(0);
    opacity: 1;
  }

  .snackbar.hiding {
    transform: translateX(120%);
    opacity: 0;
  }

  /* Snackbar variants */
  .snackbar-success {
    border-left-color: #198754;
  }

  .snackbar-success .snackbar-icon {
    color: #198754;
  }

  .snackbar-error {
    border-left-color: #dc3545;
  }

  .snackbar-error .snackbar-icon {
    color: #dc3545;
  }

  .snackbar-warning {
    border-left-color: #ffc107;
  }

  .snackbar-warning .snackbar-icon {
    color: #856404;
  }

  .snackbar-info {
    border-left-color: #0dcaf0;
  }

  .snackbar-info .snackbar-icon {
    color: #055160;
  }

  /* Snackbar icon */
  .snackbar-icon {
    flex-shrink: 0;
    font-size: 1.5rem;
    line-height: 1;
    margin-top: 2px;
  }

  /* Snackbar content */
  .snackbar-content {
    flex: 1;
    min-width: 0;
  }

  .snackbar-title {
    font-weight: 600;
    font-size: 0.95rem;
    color: #1a1a1a;
    margin-bottom: 2px;
  }

  .snackbar-message {
    font-size: 0.9rem;
    color: #4a4a4a;
    line-height: 1.4;
    word-wrap: break-word;
  }

  /* Snackbar close button */
  .snackbar-close {
    flex-shrink: 0;
    background: none;
    border: none;
    color: #999;
    font-size: 1.2rem;
    cursor: pointer;
    padding: 4px;
    margin: -4px -4px -4px 0;
    transition: color 0.2s ease;
    line-height: 1;
  }

  .snackbar-close:hover {
    color: #333;
  }

  /* Snackbar progress bar */
  .snackbar-progress {
    position: absolute;
    bottom: 0;
    left: 0;
    height: 3px;
    background: rgba(13, 110, 253, 0.3);
    width: 100%;
  }

  .snackbar-progress-bar {
    height: 100%;
    background: #0d6efd;
    width: 100%;
    transition: width 0.1s linear;
  }

  .snackbar-success .snackbar-progress-bar {
    background: #198754;
  }

  .snackbar-error .snackbar-progress-bar {
    background: #dc3545;
  }

  .snackbar-warning .snackbar-progress-bar {
    background: #ffc107;
  }

  .snackbar-info .snackbar-progress-bar {
    background: #0dcaf0;
  }

  /* Responsive snackbar */
  @media (max-width: 576px) {
    .snackbar-container {
      top: 10px;
      right: 10px;
      left: 10px;
      max-width: none;
      width: auto;
    }

    .snackbar {
      padding: 14px 16px;
      font-size: 0.9rem;
    }

    .snackbar-icon {
      font-size: 1.3rem;
    }

    .snackbar-title {
      font-size: 0.9rem;
    }

    .snackbar-message {
      font-size: 0.85rem;
    }
  }

  /* ========== RESPONSIVE TABLE ADJUSTMENTS ========== */

  @media (max-width: 767px) {
    .users-table {
      font-size: 0.8rem;
    }

    .users-table thead th,
    .users-table tbody td {
      padding: 0.5rem 0.3rem;
      white-space: normal;
      min-width: 80px;
      text-align: center;
    }

    .users-table tbody td:last-child {
      min-width: 70px;
    }

    .btn-group-sm .btn {
      padding: 0.2rem 0.4rem;
      font-size: 0.7rem;
    }

    .status-badge,
    .role-badge {
      font-size: 0.65rem;
      padding: 0.2rem 0.5rem;
    }
  }

  @media (max-width: 576px) {
    .users-table {
      font-size: 0.7rem;
    }

    .users-table thead th,
    .users-table tbody td {
      padding: 0.3rem 0.2rem;
      min-width: 60px;
      text-align: center;
    }

    .status-badge,
    .role-badge {
      padding: 0.2rem 0.5rem;
      font-size: 0.65rem;
    }

    /* Mobile responsive create button */
    .d-flex.justify-content-between.align-items-center {
      flex-direction: column;
      align-items: stretch !important;
      gap: 10px;
    }

    .d-flex.justify-content-between.align-items-center .d-flex {
      width: 100%;
    }

    #createUserBtn {
      width: 100%;
    }
  }

  @media (max-width: 400px) {
    .users-table {
      font-size: 0.6rem;
    }

    .users-table thead th,
    .users-table tbody td {
      padding: 0.2rem 0.1rem;
      min-width: 45px;
    }

    .status-badge,
    .role-badge {
      padding: 0.15rem 0.3rem;
      font-size: 0.55rem;
    }
  }
</style>