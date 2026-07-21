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

  /* Remove the .sidebar-toggle-btn class from CSS since we're using inline styles */
  /* This prevents any duplicate button from appearing */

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