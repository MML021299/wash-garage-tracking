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

  /* Status badges */
  .status-badge {
    padding: 0.4rem 0.8rem;
    border-radius: 30px;
    font-weight: 500;
    font-size: 0.75rem;
    letter-spacing: 0.3px;
  }

  .status-in-progress {
    background: #cce5ff;
    color: #004085;
  }

  .status-completed {
    background: #d4edda;
    color: #155724;
  }

  /* Paid badges */
  .paid-badge {
    padding: 0.4rem 0.8rem;
    border-radius: 30px;
    font-weight: 500;
    font-size: 0.75rem;
    letter-spacing: 0.3px;
  }

  .paid-yes {
    background: #d4edda;
    color: #155724;
  }

  .paid-no {
    background: #f8d7da;
    color: #721c24;
  }

  /* Table styling */
  .transactions-table {
    font-size: 0.9rem;
  }

  .transactions-table thead th {
    background: #f8f9fa;
    color: #495057;
    font-weight: 600;
    border-bottom: 2px solid #dee2e6;
    padding: 0.75rem 0.5rem;
    white-space: nowrap;
    text-align: center;
  }

  .transactions-table tbody td {
    padding: 0.75rem 0.5rem;
    vertical-align: middle;
    text-align: center;
  }

  .transactions-table tbody tr:hover {
    background: #f8f9fa;
  }

  /* Center the badges in their cells */
  .transactions-table tbody td .badge {
    display: inline-block;
    margin: 0 auto;
  }

  /* Center the action buttons */
  .transactions-table tbody td .btn-group {
    display: inline-flex;
    justify-content: center;
  }

  /* Responsive table */
  @media (max-width: 767px) {
    .transactions-table {
      font-size: 0.8rem;
    }

    .transactions-table thead th,
    .transactions-table tbody td {
      padding: 0.5rem 0.3rem;
      white-space: normal;
      min-width: 80px;
      text-align: center;
    }

    .transactions-table tbody td:last-child {
      min-width: 70px;
    }

    .btn-group-sm .btn {
      padding: 0.2rem 0.4rem;
      font-size: 0.7rem;
    }
  }

  @media (max-width: 576px) {
    .transactions-table {
      font-size: 0.7rem;
    }

    .transactions-table thead th,
    .transactions-table tbody td {
      padding: 0.3rem 0.2rem;
      min-width: 60px;
      text-align: center;
    }

    .status-badge,
    .paid-badge {
      padding: 0.2rem 0.5rem;
      font-size: 0.65rem;
    }
  }

  /* ========== ENHANCED SERVICE & CAR MODEL INPUT STYLING ========== */

  /* Service and Car input group containers */
  .service-input-wrapper,
  .car-input-wrapper {
    position: relative;
  }

  /* Service and Car select containers with delete button */
  .service-select-container,
  .car-select-container {
    display: flex;
    align-items: center;
    gap: 8px;
    position: relative;
  }

  .service-select-container .service-select-enhanced,
  .car-select-container .car-select-enhanced {
    flex: 1;
  }

  .service-select-container .delete-service-btn,
  .car-select-container .delete-car-btn {
    flex-shrink: 0;
    padding: 0.4rem 0.6rem;
    height: 46px;
    border-radius: 8px;
    border: 2px solid #e2e8f0;
    color: #dc3545;
    transition: all 0.3s ease;
    background: #fff;
    display: none;
    align-items: center;
    justify-content: center;
    cursor: pointer;
  }

  .service-select-container .delete-service-btn:hover,
  .car-select-container .delete-car-btn:hover {
    background: #dc3545;
    color: #fff;
    border-color: #dc3545;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(220, 53, 69, 0.3);
  }

  .service-select-container .delete-service-btn:active,
  .car-select-container .delete-car-btn:active {
    transform: translateY(0);
  }

  .service-select-container .delete-service-btn i,
  .car-select-container .delete-car-btn i {
    font-size: 1rem;
  }

  .service-select-container .delete-service-btn.show,
  .car-select-container .delete-car-btn.show {
    display: flex;
  }

  /* Enhanced service and car select styling */
  .service-select-enhanced,
  .car-select-enhanced {
    border-radius: 8px;
    border: 2px solid #e2e8f0;
    padding: 0.6rem 1rem;
    font-size: 0.95rem;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    background-color: #fff;
    cursor: pointer;
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%236b7280' d='M6 8L1 3h10z'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 1rem center;
    padding-right: 2.5rem;
    width: 100%;
    height: 46px;
  }

  .service-select-enhanced:focus,
  .car-select-enhanced:focus {
    border-color: #4f8cff;
    box-shadow: 0 0 0 4px rgba(79, 140, 255, 0.15);
    outline: none;
  }

  .service-select-enhanced:hover,
  .car-select-enhanced:hover {
    border-color: #4f8cff;
    background-color: #f8faff;
  }

  .service-select-enhanced option,
  .car-select-enhanced option {
    padding: 8px 12px;
  }

  .service-select-enhanced option:checked,
  .car-select-enhanced option:checked {
    background: #4f8cff;
    color: white;
  }

  .service-select-enhanced option.add-new-option,
  .car-select-enhanced option.add-new-option {
    color: #4f8cff;
    font-weight: 600;
    background: #f0f7ff;
    border-top: 2px solid #e2e8f0;
  }

  /* New service and car container */
  .new-service-container,
  .new-car-container {
    margin-top: 12px;
    padding: 14px 16px;
    background: linear-gradient(135deg, #f8faff 0%, #f0f7ff 100%);
    border-radius: 12px;
    border: 2px dashed #4f8cff;
    animation: slideDown 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
    position: relative;
  }

  @keyframes slideDown {
    from {
      opacity: 0;
      transform: translateY(-10px) scale(0.95);
    }

    to {
      opacity: 1;
      transform: translateY(0) scale(1);
    }
  }

  .new-service-container .input-group,
  .new-car-container .input-group {
    display: flex;
    gap: 8px;
    align-items: center;
  }

  .new-service-container .form-control,
  .new-car-container .form-control {
    flex: 1;
    border-radius: 8px;
    border: 2px solid #e2e8f0;
    padding: 0.5rem 0.8rem;
    font-size: 0.9rem;
    transition: all 0.3s ease;
    height: 38px;
  }

  .new-service-container .form-control:focus,
  .new-car-container .form-control:focus {
    border-color: #4f8cff;
    box-shadow: 0 0 0 4px rgba(79, 140, 255, 0.15);
    outline: none;
  }

  .new-service-container .btn-add-service,
  .new-car-container .btn-add-car {
    background: linear-gradient(135deg, #4f8cff 0%, #3b6fd4 100%);
    color: white;
    border: none;
    padding: 0.3rem 0.8rem;
    border-radius: 6px;
    font-weight: 600;
    font-size: 0.8rem;
    transition: all 0.3s ease;
    height: 34px;
    min-width: 70px;
    white-space: nowrap;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 4px;
  }

  .new-service-container .btn-add-service:hover:not(:disabled),
  .new-car-container .btn-add-car:hover:not(:disabled) {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(79, 140, 255, 0.35);
    background: linear-gradient(135deg, #3b6fd4 0%, #2a5ab8 100%);
  }

  .new-service-container .btn-add-service:active:not(:disabled),
  .new-car-container .btn-add-car:active:not(:disabled) {
    transform: translateY(0px);
  }

  .new-service-container .btn-add-service:disabled,
  .new-car-container .btn-add-car:disabled {
    opacity: 0.7;
    cursor: not-allowed;
  }

  .new-service-container .btn-add-service i,
  .new-car-container .btn-add-car i {
    font-size: 0.9rem;
  }

  .new-service-container .btn-cancel-service,
  .new-car-container .btn-cancel-car {
    background: transparent;
    border: 2px solid #e2e8f0;
    color: #6b7280;
    padding: 0.3rem 0.7rem;
    border-radius: 6px;
    font-weight: 500;
    font-size: 0.8rem;
    transition: all 0.3s ease;
    height: 34px;
    min-width: 60px;
    white-space: nowrap;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 4px;
  }

  .new-service-container .btn-cancel-service:hover,
  .new-car-container .btn-cancel-car:hover {
    background: #f3f4f6;
    border-color: #d1d5db;
  }

  .new-service-container .btn-cancel-service i,
  .new-car-container .btn-cancel-car i {
    font-size: 0.85rem;
  }

  .new-service-helper,
  .new-car-helper {
    margin-top: 8px;
    color: #6b7280;
    font-size: 0.78rem;
    display: flex;
    align-items: center;
    gap: 6px;
  }

  .new-service-helper i,
  .new-car-helper i {
    font-size: 0.85rem;
    color: #4f8cff;
  }

  /* Responsive adjustments */
  @media (max-width: 576px) {

    .service-select-enhanced,
    .car-select-enhanced {
      font-size: 0.85rem;
      padding: 0.5rem 0.8rem;
      height: 42px;
      padding-right: 2rem;
    }

    .service-select-container .delete-service-btn,
    .car-select-container .delete-car-btn {
      height: 42px;
      padding: 0.3rem 0.5rem;
      font-size: 0.85rem;
    }

    .service-select-container .delete-service-btn i,
    .car-select-container .delete-car-btn i {
      font-size: 0.9rem;
    }

    .new-service-container,
    .new-car-container {
      padding: 12px;
      margin-top: 8px;
    }

    .new-service-container .input-group,
    .new-car-container .input-group {
      flex-direction: row;
      gap: 6px;
      flex-wrap: wrap;
    }

    .new-service-container .form-control,
    .new-car-container .form-control {
      flex: 1;
      min-width: 120px;
      height: 34px;
      font-size: 0.85rem;
      padding: 0.4rem 0.6rem;
    }

    .new-service-container .btn-add-service,
    .new-car-container .btn-add-car {
      height: 34px;
      font-size: 0.78rem;
      padding: 0.25rem 0.6rem;
      min-width: 60px;
    }

    .new-service-container .btn-cancel-service,
    .new-car-container .btn-cancel-car {
      height: 34px;
      font-size: 0.78rem;
      padding: 0.25rem 0.6rem;
      min-width: 50px;
    }

    .new-service-helper,
    .new-car-helper {
      font-size: 0.7rem;
    }
  }

  @media (max-width: 400px) {

    .new-service-container .input-group,
    .new-car-container .input-group {
      flex-direction: column;
      gap: 6px;
    }

    .new-service-container .form-control,
    .new-car-container .form-control {
      width: 100%;
      min-width: unset;
      height: 34px;
      font-size: 0.8rem;
      padding: 0.3rem 0.6rem;
    }

    .new-service-container .btn-add-service,
    .new-car-container .btn-add-car {
      width: 100%;
      height: 34px;
      font-size: 0.78rem;
      padding: 0.25rem 0.6rem;
      min-width: unset;
    }

    .new-service-container .btn-cancel-service,
    .new-car-container .btn-cancel-car {
      width: 100%;
      height: 34px;
      font-size: 0.78rem;
      padding: 0.25rem 0.6rem;
      min-width: unset;
    }

    .service-select-container .delete-service-btn,
    .car-select-container .delete-car-btn {
      height: 38px;
      padding: 0.2rem 0.4rem;
    }
  }

  /* Modal styling with animations */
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

  /* Modal backdrop animation */
  .modal-backdrop {
    opacity: 0;
    transition: opacity 0.3s ease;
  }

  .modal-backdrop.show {
    opacity: 0.5;
  }

  /* Modal content parts animation */
  .modal-header {
    background: linear-gradient(135deg, #f0f7fe 0%, #e3eef9 100%);
    border-radius: 1rem 1rem 0 0;
    border-bottom: 1px solid rgba(90, 169, 230, 0.15);
    padding: 1.5rem;
    transform: translateY(-10px);
    opacity: 0;
    transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1) 0.1s;
  }

  .modal.show .modal-header {
    transform: translateY(0);
    opacity: 1;
  }

  .modal-body {
    padding: 1.5rem;
    transform: translateY(10px);
    opacity: 0;
    transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1) 0.15s;
  }

  .modal.show .modal-body {
    transform: translateY(0);
    opacity: 1;
  }

  .modal-footer {
    border-top: 1px solid rgba(90, 169, 230, 0.15);
    padding: 1rem 1.5rem;
    transform: translateY(10px);
    opacity: 0;
    transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1) 0.2s;
  }

  .modal.show .modal-footer {
    transform: translateY(0);
    opacity: 1;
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

  .modal.show .modal-body .row .col-md-6:nth-child(6) {
    transition-delay: 0.4s;
  }

  .modal.show .modal-body .row .col-md-6:nth-child(7) {
    transition-delay: 0.45s;
  }

  .modal.show .modal-body .row .col-md-6:nth-child(8) {
    transition-delay: 0.5s;
  }

  .modal.show .modal-body .row .col-md-12 {
    transition-delay: 0.5s;
  }

  /* Responsive modal adjustments */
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

    .form-label {
      font-size: 0.8rem;
    }

    .form-control,
    .form-select {
      font-size: 0.85rem;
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

  /* ========== FILTER MODAL STYLES ========== */
  #filterModal .modal-content {
    border: none;
    border-radius: 1rem;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
    transform: scale(0.95) translateY(20px);
    opacity: 0;
    transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
  }

  #filterModal.show .modal-content {
    transform: scale(1) translateY(0);
    opacity: 1;
  }

  #filterModal .modal-header {
    transform: translateY(-10px);
    opacity: 0;
    transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1) 0.1s;
  }

  #filterModal.show .modal-header {
    transform: translateY(0);
    opacity: 1;
  }

  #filterModal .modal-body {
    transform: translateY(10px);
    opacity: 0;
    transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1) 0.15s;
  }

  #filterModal.show .modal-body {
    transform: translateY(0);
    opacity: 1;
  }

  #filterModal .modal-footer {
    transform: translateY(10px);
    opacity: 0;
    transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1) 0.2s;
  }

  #filterModal.show .modal-footer {
    transform: translateY(0);
    opacity: 1;
  }

  /* Filter form fields staggered animation */
  #filterModal .modal-body .row .col-md-6 {
    opacity: 0;
    transform: translateX(-15px);
    transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
  }

  #filterModal.show .modal-body .row .col-md-6 {
    opacity: 1;
    transform: translateX(0);
  }

  #filterModal.show .modal-body .row .col-md-6:nth-child(1) {
    transition-delay: 0.15s;
  }

  #filterModal.show .modal-body .row .col-md-6:nth-child(2) {
    transition-delay: 0.2s;
  }

  #filterModal.show .modal-body .row .col-md-6:nth-child(3) {
    transition-delay: 0.25s;
  }

  #filterModal.show .modal-body .row .col-md-6:nth-child(4) {
    transition-delay: 0.3s;
  }

  #filterModal.show .modal-body .row .col-md-6:nth-child(5) {
    transition-delay: 0.35s;
  }

  #filterModal.show .modal-body .row .col-md-6:nth-child(6) {
    transition-delay: 0.4s;
  }

  /* Filter button hover effect */
  #filterBtn {
    transition: all 0.3s ease;
  }

  #filterBtn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
  }

  #filterBtn:active {
    transform: translateY(0);
  }

  /* Clear filters button */
  #clearFiltersBtn {
    transition: all 0.3s ease;
  }

  #clearFiltersBtn:hover {
    background-color: #f8f9fa;
    border-color: #dc3545;
    color: #dc3545;
  }

  /* Responsive filter modal */
  @media (max-width: 576px) {
    #filterModal .modal-body {
      padding: 1rem;
    }

    #filterModal .modal-header {
      padding: 1rem;
    }

    #filterModal .modal-footer {
      padding: 0.75rem 1rem;
      flex-wrap: wrap;
      gap: 8px;
    }

    #filterModal .modal-footer .btn {
      flex: 1;
      min-width: 80px;
    }

    #filterModal .modal-body .row .col-md-6 {
      padding: 0 6px;
    }
  }

  /* Mobile responsive filter button */
  @media (max-width: 576px) {
    .d-flex.justify-content-between.align-items-center {
      flex-direction: column;
      align-items: stretch !important;
      gap: 10px;
    }

    .d-flex.justify-content-between.align-items-center .d-flex {
      width: 100%;
    }

    .d-flex.justify-content-between.align-items-center .d-flex .btn {
      flex: 1;
    }

    #filterBtn {
      flex: 1;
    }

    #createTransactionBtn {
      flex: 2;
    }
  }

  /* ========== EXPORT OPTION CARDS ========== */
  .export-option-card {
    border: 2px solid #e2e8f0;
    border-radius: 12px;
    cursor: pointer;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    background: #fff;
    position: relative;
    overflow: hidden;
  }

  .export-option-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
    border-color: #22c55e;
  }

  .export-option-card.selected {
    border-color: #22c55e;
    background: #f0fdf4;
    box-shadow: 0 0 0 4px rgba(34, 197, 94, 0.15);
  }

  .export-option-card.selected::after {
    content: '✓';
    position: absolute;
    top: 8px;
    right: 12px;
    color: #22c55e;
    font-size: 1.2rem;
    font-weight: bold;
  }

  .export-option-card .bi {
    transition: transform 0.3s ease;
  }

  .export-option-card:hover .bi {
    transform: scale(1.1);
  }

  /* Export button hover effect */
  #exportBtn {
    transition: all 0.3s ease;
  }

  #exportBtn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(34, 197, 94, 0.2);
  }

  #exportBtn:active {
    transform: translateY(0);
  }

  /* Responsive adjustments for export modal */
  @media (max-width: 576px) {
    .export-option-card .bi {
      font-size: 2rem !important;
    }

    .export-option-card h6 {
      font-size: 0.9rem;
    }

    .export-option-card small {
      font-size: 0.75rem;
    }
  }

  /* Mobile responsive export button */
  @media (max-width: 576px) {
    #exportBtn {
      flex: 1;
    }
  }
</style>