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
    cursor: pointer;
  }

  .card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 24px rgba(0, 50, 80, 0.1) !important;
  }

  .card-body {
    padding: 1.5rem !important;
  }

  .card-title {
    font-weight: 600;
    margin-bottom: 0.75rem;
  }

  .card-text {
    margin-bottom: 0;
  }

  /* Ensure the anchor tag doesn't affect card styling */
  a.text-decoration-none {
    display: block;
    height: 100%;
  }

  a.text-decoration-none .card {
    height: 100%;
  }

  /* Card color variants - matching Transactions page style */
  .card-title.text-primary {
    color: #0d6efd !important;
  }

  .card-title.text-info {
    color: #0dcaf0 !important;
  }

  .card-title.text-success {
    color: #198754 !important;
  }

  .card-title.text-warning {
    color: #ffc107 !important;
  }

  .card-title.text-danger {
    color: #dc3545 !important;
  }

  /* Responsive adjustments */
  @media (max-width: 576px) {
    .page-content {
      padding: 0.75rem;
    }

    .card-body {
      padding: 1rem !important;
    }

    .card-title {
      font-size: 1rem;
    }

    .card-text {
      font-size: 0.85rem;
    }
  }
</style>