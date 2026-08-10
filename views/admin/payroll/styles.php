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

  .main-content-wrapper {
    transition: margin-left 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    padding: 1rem;
  }

  @media (min-width: 768px) {
    body.sidebar-open .main-content-wrapper {
      margin-left: 280px;
    }
  }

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

  /* ========== NAVIGATION TABS ========== */
  .payroll-tabs {
    border-bottom: 2px solid #e2e8f0;
    gap: 0.25rem;
  }

  .payroll-tabs .nav-link {
    border: none;
    border-radius: 8px 8px 0 0;
    padding: 0.6rem 1.5rem;
    font-weight: 500;
    color: #6b7280;
    background: transparent;
    transition: all 0.3s ease;
    position: relative;
    font-size: 0.9rem;
  }

  .payroll-tabs .nav-link:hover {
    color: #1a1a2e;
    background: rgba(79, 140, 255, 0.05);
  }

  .payroll-tabs .nav-link.active {
    color: #4f8cff;
    background: transparent;
    font-weight: 600;
  }

  .payroll-tabs .nav-link.active::after {
    content: '';
    position: absolute;
    bottom: -2px;
    left: 0;
    width: 100%;
    height: 3px;
    background: linear-gradient(90deg, #4f8cff, #3b6fd4);
    border-radius: 3px 3px 0 0;
  }

  .payroll-tabs .nav-link i {
    font-size: 1rem;
  }

  @media (max-width: 576px) {
    .payroll-tabs .nav-link {
      padding: 0.5rem 0.75rem;
      font-size: 0.8rem;
    }

    .payroll-tabs .nav-link i {
      font-size: 0.85rem;
    }

    .payroll-tabs .nav-link span {
      display: none;
    }
  }

  /* Tab content animation */
  .tab-pane.fade {
    transition: opacity 0.25s ease, transform 0.25s ease;
    transform: translateY(8px);
  }

  .tab-pane.fade.show {
    transform: translateY(0);
  }

  .tab-pane.fade.active.show {
    transform: translateY(0);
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

  .snackbar-icon {
    flex-shrink: 0;
    font-size: 1.5rem;
    line-height: 1;
    margin-top: 2px;
  }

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

  /* ========== MODAL STYLES ========== */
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

  .modal-backdrop {
    opacity: 0;
    transition: opacity 0.3s ease;
  }

  .modal-backdrop.show {
    opacity: 0.5;
  }

  @media (max-width: 576px) {
    .modal-body {
      padding: 1rem;
    }

    .modal-header {
      padding: 1rem;
    }

    .modal-footer {
      padding: 0.75rem 1rem;
    }

    .modal-dialog {
      margin: 0.5rem;
    }
  }

  .spinner-border-sm {
    width: 1rem;
    height: 1rem;
    border-width: 0.15em;
  }

  /* ========== RESPONSIVE ========== */
  @media (max-width: 576px) {
    .d-flex.justify-content-between.align-items-center {
      flex-direction: column;
      align-items: stretch !important;
      gap: 10px;
    }

    .d-flex.justify-content-between.align-items-center .d-flex {
      width: 100%;
    }

    #addEmployeeBtn {
      width: 100%;
    }
  }
</style>