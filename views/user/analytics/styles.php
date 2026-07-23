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

  /* Card styling */
  .card {
    border: none !important;
    border-radius: 1rem !important;
    box-shadow: 0 4px 16px rgba(0, 50, 80, 0.06) !important;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
    overflow: hidden;
  }

  .card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 24px rgba(0, 50, 80, 0.1) !important;
  }

  .card-header {
    padding: 1rem 1.25rem !important;
  }

  .card-body {
    padding: 1.25rem !important;
  }

  .card-title {
    font-weight: 600;
    font-size: 1rem;
    color: #1a1a2e;
  }

  /* Stat Cards */
  .stat-card {
    border-radius: 1rem;
    background: #fff;
    box-shadow: 0 4px 16px rgba(0, 50, 80, 0.06);
    transition: transform 0.2s ease, box-shadow 0.2s ease;
    overflow: hidden;
  }

  .stat-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 24px rgba(0, 50, 80, 0.1);
  }

  .stat-card-body {
    display: flex;
    align-items: center;
    padding: 1.25rem;
    gap: 1rem;
  }

  .stat-card-icon {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    flex-shrink: 0;
  }

  .stat-card-primary .stat-card-icon {
    background: rgba(79, 140, 255, 0.12);
    color: #4f8cff;
  }

  .stat-card-success .stat-card-icon {
    background: rgba(34, 197, 94, 0.12);
    color: #22c55e;
  }

  .stat-card-info .stat-card-icon {
    background: rgba(13, 202, 240, 0.12);
    color: #0dcaf0;
  }

  .stat-card-warning .stat-card-icon {
    background: rgba(245, 158, 11, 0.12);
    color: #f59e0b;
  }

  .stat-card-info {
    flex: 1;
    min-width: 0;
  }

  .stat-card-title {
    font-size: 0.8rem;
    color: #6b7280;
    margin: 0;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 0.5px;
  }

  .stat-card-value {
    font-size: 1.75rem;
    font-weight: 700;
    color: #1a1a2e;
    margin: 0;
  }

  /* Chart container */
  .chart-container {
    position: relative;
    height: 350px;
    transition: opacity 0.3s ease;
  }

  @media (max-width: 576px) {
    .chart-container {
      height: 250px;
    }
  }

  /* Progress bars */
  .progress {
    background: #f1f5f9;
    border-radius: 12px;
    height: 8px;
    overflow: hidden;
  }

  .progress-bar {
    transition: width 0.6s ease;
    border-radius: 12px;
  }

  /* Chart summary */
  .chart-summary {
    padding-top: 1rem;
    border-top: 1px solid #e5e7eb;
  }

  .chart-summary strong {
    font-size: 1.1rem;
    color: #1a1a2e;
  }

  /* Button group styling */
  .btn-group .btn-check:checked+.btn-outline-primary {
    background: #4f8cff;
    color: #fff;
    border-color: #4f8cff;
  }

  .btn-group .btn-outline-primary {
    border-color: #4f8cff;
    color: #4f8cff;
  }

  .btn-group .btn-outline-primary:hover {
    background: #4f8cff;
    color: #fff;
  }

  /* Responsive fixes */
  @media (max-width: 576px) {
    .stat-card-value {
      font-size: 1.25rem;
    }

    .stat-card-body {
      padding: 1rem;
    }

    .stat-card-icon {
      width: 40px;
      height: 40px;
      font-size: 1.2rem;
    }

    .card-header .d-flex {
      flex-direction: column;
      align-items: stretch !important;
      gap: 8px;
    }

    .card-header .d-flex .btn-group {
      width: 100%;
    }

    .card-header .d-flex .btn-group .btn {
      flex: 1;
    }

    #chartDate {
      width: 100% !important;
    }
  }

  /* Snackbar styles (reused from transactions) */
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
</style>