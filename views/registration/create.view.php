<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta
    name="viewport"
    content="width=device-width, initial-scale=1.0, user-scalable=yes" />
  <title>Register | Light Blue Theme</title>
  <!-- Bootstrap 5.3 (latest stable) + Icons + Google Fonts -->
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
    rel="stylesheet" />
  <link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />
  <link
    href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&display=swap"
    rel="stylesheet" />
  <style>
    * {
      font-family: "Inter", system-ui, -apple-system, "Segoe UI", Roboto,
        sans-serif;
    }

    body {
      background: linear-gradient(135deg, #e0f2fe 0%, #b8e1fc 100%);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 1.5rem;
      margin: 0;
      position: relative;
    }

    .auth-card {
      border: none;
      border-radius: 1.75rem;
      backdrop-filter: blur(2px);
      background: rgba(255, 255, 255, 0.98);
      box-shadow: 0 20px 35px -10px rgba(0, 100, 150, 0.2),
        0 5px 12px rgba(0, 0, 0, 0.05);
      transition: transform 0.25s ease, box-shadow 0.2s;
      overflow: hidden;
    }

    .auth-card:hover {
      transform: translateY(-3px);
      box-shadow: 0 25px 40px -12px rgba(0, 120, 180, 0.25);
    }

    .auth-header {
      background: transparent;
      border-bottom: 1px solid rgba(0, 100, 150, 0.08);
      padding: 1.4rem 1.8rem 0.9rem 1.8rem;
    }

    .auth-body {
      padding: 1.6rem 1.8rem 1.8rem 1.8rem;
    }

    /* Light blue theme for form controls */
    .form-floating>label {
      font-weight: 500;
      color: #2c6e9e;
      padding-left: 1rem;
    }

    .form-control,
    .form-floating .form-control {
      border-radius: 1rem;
      border: 1px solid #cde5f5;
      background-color: #ffffff;
      transition: all 0.2s;
      padding: 1rem 0.75rem;
      height: calc(3.6rem + 2px);
    }

    .form-control:focus {
      border-color: #7abff7;
      box-shadow: 0 0 0 4px rgba(100, 180, 250, 0.2);
      background-color: #fff;
    }

    /* Error styling for fields - red border */
    .form-control.is-invalid {
      border-color: #dc8c8c;
      background-image: none;
      padding-right: 0.75rem;
    }

    .form-control.is-invalid:focus {
      border-color: #dc8c8c;
      box-shadow: 0 0 0 4px rgba(220, 140, 140, 0.2);
    }

    /* Hide default invalid feedback text */
    .invalid-feedback {
      display: none !important;
    }

    /* Light blue button */
    .btn-light-blue-success {
      background: linear-gradient(105deg, #7abff7, #5aa9e6);
      border: none;
      font-weight: 600;
      padding: 0.75rem 1.5rem;
      border-radius: 40px;
      transition: all 0.25s;
      box-shadow: 0 6px 14px rgba(90, 169, 230, 0.3);
      color: white;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 0.5rem;
    }

    .btn-light-blue-success:hover:not(:disabled) {
      transform: scale(0.98);
      background: linear-gradient(105deg, #5aa9e6, #4794d1);
      box-shadow: 0 3px 8px rgba(0, 0, 0, 0.1);
    }

    .btn-light-blue-success:disabled {
      opacity: 0.7;
      cursor: not-allowed;
    }

    .btn-outline-light-blue {
      border-radius: 40px;
      font-weight: 500;
      padding: 0.65rem 1.2rem;
      border: 1.5px solid #7abff7;
      background: white;
      color: #2c6e9e;
      transition: all 0.2s;
    }

    .btn-outline-light-blue:hover {
      background-color: #eef6fe;
      border-color: #5aa9e6;
      color: #1a5a8a;
      transform: translateY(-1px);
    }

    .divider-custom {
      display: flex;
      align-items: center;
      text-align: center;
      color: #5f8db0;
      font-size: 0.8rem;
      margin: 1rem 0;
    }

    .divider-custom::before,
    .divider-custom::after {
      content: "";
      flex: 1;
      border-bottom: 1px solid #cde5f5;
    }

    .divider-custom::before {
      margin-right: 1rem;
    }

    .divider-custom::after {
      margin-left: 1rem;
    }

    .icon-circle {
      background: rgba(90, 169, 230, 0.12);
      width: 52px;
      height: 52px;
      display: flex;
      align-items: center;
      justify-content: center;
      border-radius: 60px;
      margin: 0 auto 0.4rem auto;
    }

    .spinner-border-sm {
      width: 1.2rem;
      height: 1.2rem;
      border-width: 0.2em;
    }

    /* Snackbar styles - Upper Right Corner */
    .snackbar-container {
      position: fixed;
      top: 20px;
      right: 20px;
      z-index: 9999;
      display: flex;
      flex-direction: column;
      gap: 12px;
      max-width: 380px;
      min-width: 280px;
      pointer-events: none;
    }

    .snackbar {
      pointer-events: auto;
      background: #1e293b;
      backdrop-filter: blur(12px);
      background: rgba(30, 41, 59, 0.95);
      color: white;
      border-radius: 12px;
      padding: 0.9rem 1.2rem;
      display: flex;
      align-items: center;
      gap: 12px;
      box-shadow: 0 10px 20px -5px rgba(0, 0, 0, 0.2),
        0 2px 4px rgba(0, 0, 0, 0.05);
      animation: slideInRight 0.3s cubic-bezier(0.2, 0.9, 0.4, 1.1);
      border-left: 4px solid;
      font-size: 0.9rem;
      font-weight: 500;
    }

    .snackbar-success {
      border-left-color: #10b981;
      background: rgba(16, 185, 129, 0.92);
      backdrop-filter: blur(8px);
    }

    .snackbar-error {
      border-left-color: #ef4444;
      background: rgba(239, 68, 68, 0.92);
    }

    .snackbar-info {
      border-left-color: #5aa9e6;
      background: rgba(90, 169, 230, 0.92);
    }

    .snackbar-icon {
      font-size: 1.3rem;
      flex-shrink: 0;
    }

    .snackbar-message {
      flex: 1;
      line-height: 1.4;
    }

    .snackbar-close {
      background: transparent;
      border: none;
      color: rgba(255, 255, 255, 0.7);
      cursor: pointer;
      font-size: 1.1rem;
      padding: 0;
      margin-left: 8px;
      display: flex;
      align-items: center;
      transition: color 0.2s;
    }

    .snackbar-close:hover {
      color: white;
    }

    @keyframes slideInRight {
      from {
        transform: translateX(100%);
        opacity: 0;
      }

      to {
        transform: translateX(0);
        opacity: 1;
      }
    }

    @keyframes slideOutRight {
      from {
        transform: translateX(0);
        opacity: 1;
      }

      to {
        transform: translateX(100%);
        opacity: 0;
      }
    }

    .snackbar-hide {
      animation: slideOutRight 0.2s ease forwards;
    }

    /* Responsive */
    @media (max-width: 576px) {
      .auth-body {
        padding: 1.2rem;
      }

      .auth-header {
        padding: 1.2rem 1.2rem 0.6rem 1.2rem;
      }

      .auth-card {
        border-radius: 1.5rem;
      }

      .snackbar-container {
        max-width: calc(100% - 32px);
        right: 16px;
        top: 16px;
      }

      .snackbar {
        padding: 0.7rem 1rem;
      }
    }
  </style>
</head>

<body>
  <div id="snackbarContainer" class="snackbar-container"></div>

  <div class="container" style="max-width: 620px">
    <div class="row justify-content-center">
      <div class="col-12">
        <div class="auth-card">
          <div class="auth-header text-center">
            <div class="icon-circle mx-auto">
              <i class="bi bi-pencil-square fs-2" style="color: #5aa9e6"></i>
            </div>
            <h2 class="fw-bold mt-1 mb-0" style="color: #1f6390">
              Create account
            </h2>
            <p class="text-muted small mt-1 mb-0">Join our community</p>
          </div>
          <div class="auth-body">
            <form id="registrationForm" action="#" method="post" novalidate>
              <!-- Row 1: First Name | Last Name | Username -->
              <div class="row g-2 mb-2">
                <div class="col-md-4 col-12">
                  <div class="form-floating">
                    <input
                      type="text"
                      class="form-control"
                      id="regFirstName"
                      placeholder="First name"
                      autocomplete="given-name" />
                    <label><i class="bi bi-person me-2"></i>First Name *</label>
                  </div>
                </div>
                <div class="col-md-4 col-12">
                  <div class="form-floating">
                    <input
                      type="text"
                      class="form-control"
                      id="regLastName"
                      placeholder="Last name"
                      autocomplete="family-name" />
                    <label><i class="bi bi-person-badge me-2"></i>Last Name
                      *</label>
                  </div>
                </div>
                <div class="col-md-4 col-12">
                  <div class="form-floating">
                    <input
                      type="text"
                      class="form-control"
                      id="regUsername"
                      placeholder="Username"
                      autocomplete="off" />
                    <label><i class="bi bi-at me-2"></i>Username *</label>
                  </div>
                </div>
              </div>

              <!-- Row 2: Password | Confirm Password -->
              <div class="row g-2 mb-3">
                <div class="col-md-6 col-12">
                  <div class="form-floating">
                    <input
                      type="password"
                      class="form-control"
                      id="regPassword"
                      placeholder="Password"
                      autocomplete="new-password" />
                    <label><i class="bi bi-lock me-2"></i>Password *</label>
                  </div>
                </div>
                <div class="col-md-6 col-12">
                  <div class="form-floating">
                    <input
                      type="password"
                      class="form-control"
                      id="regConfirmPassword"
                      placeholder="Confirm password"
                      autocomplete="off" />
                    <label><i class="bi bi-shield-check me-2"></i>Confirm Password
                      *</label>
                  </div>
                </div>
              </div>

              <button
                type="submit"
                id="registerSubmitBtn"
                class="btn btn-light-blue-success w-100 mb-3">
                <i class="bi bi-person-plus-fill me-2"></i>Register
              </button>

              <div class="divider-custom">
                <span>already registered?</span>
              </div>

              <button
                type="button"
                id="backToLoginBtn"
                class="btn btn-outline-light-blue w-100">
                <i class="bi bi-arrow-return-left me-2"></i>Back to Sign In
              </button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script>
    (function() {
      // Snackbar System
      const snackbarContainer = document.getElementById("snackbarContainer");

      function showSnackbar(message, type = "info", duration = 4000) {
        if (!snackbarContainer) return;

        // Remove existing snackbars if needed (optional)
        const snackbar = document.createElement("div");
        snackbar.className = `snackbar snackbar-${type}`;

        let iconClass = "bi bi-info-circle-fill";
        if (type === "success") iconClass = "bi bi-check-circle-fill";
        if (type === "error") iconClass = "bi bi-exclamation-triangle-fill";

        snackbar.innerHTML = `
            <div class="snackbar-icon">
              <i class="${iconClass}"></i>
            </div>
            <div class="snackbar-message">${escapeHtml(message)}</div>
            <button class="snackbar-close" aria-label="Close">&times;</button>
          `;

        snackbarContainer.appendChild(snackbar);

        const closeBtn = snackbar.querySelector(".snackbar-close");
        let timeoutId = setTimeout(() => removeSnackbar(snackbar), duration);

        closeBtn.addEventListener("click", () => {
          clearTimeout(timeoutId);
          removeSnackbar(snackbar);
        });

        snackbar.addEventListener("mouseenter", () =>
          clearTimeout(timeoutId)
        );
        snackbar.addEventListener("mouseleave", () => {
          timeoutId = setTimeout(() => removeSnackbar(snackbar), duration);
        });
      }

      function removeSnackbar(snackbar) {
        if (!snackbar.parentNode) return;
        snackbar.classList.add("snackbar-hide");
        snackbar.addEventListener("animationend", () => {
          if (snackbar.parentNode) snackbar.parentNode.removeChild(snackbar);
        });
      }

      function escapeHtml(str) {
        const div = document.createElement("div");
        div.textContent = str;
        return div.innerHTML;
      }

      // DOM Elements
      const registrationForm = document.getElementById("registrationForm");
      const registerSubmitBtn = document.getElementById("registerSubmitBtn");
      const backToLoginBtn = document.getElementById("backToLoginBtn");

      const firstNameInput = document.getElementById("regFirstName");
      const lastNameInput = document.getElementById("regLastName");
      const usernameInput = document.getElementById("regUsername");
      const passwordInput = document.getElementById("regPassword");
      const confirmInput = document.getElementById("regConfirmPassword");

      // Clear all field error styles (red borders)
      function clearFieldErrors() {
        [
          firstNameInput,
          lastNameInput,
          usernameInput,
          passwordInput,
          confirmInput,
        ].forEach((field) => {
          if (field) field.classList.remove("is-invalid");
        });
      }

      // Add error style to specific field
      function markFieldError(field) {
        if (field) field.classList.add("is-invalid");
      }

      // Set loading state on button
      function setRegisterButtonLoading(isLoading) {
        if (!registerSubmitBtn) return;
        if (isLoading) {
          registerSubmitBtn.disabled = true;
          registerSubmitBtn.innerHTML = `<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Creating account...`;
        } else {
          registerSubmitBtn.disabled = false;
          registerSubmitBtn.innerHTML = `<i class="bi bi-person-plus-fill me-2"></i>Register`;
        }
      }

      // Back to login
      if (backToLoginBtn) {
        backToLoginBtn.addEventListener("click", (e) => {
          e.preventDefault();
          window.location.href = "/";
        });
      }

      // Real-time validation helpers
      function setupRealtimeValidation() {
        if (confirmInput && passwordInput) {
          const checkMatch = () => {
            if (
              passwordInput.value &&
              confirmInput.value &&
              passwordInput.value !== confirmInput.value
            ) {
              confirmInput.classList.add("is-invalid");
            } else if (
              passwordInput.value &&
              confirmInput.value &&
              passwordInput.value === confirmInput.value
            ) {
              confirmInput.classList.remove("is-invalid");
            } else if (!confirmInput.value) {
              confirmInput.classList.remove("is-invalid");
            }
          };
          passwordInput.addEventListener("input", checkMatch);
          confirmInput.addEventListener("input", checkMatch);
        }

        usernameInput.addEventListener("input", () => {
          if (usernameInput.value.trim().length >= 3) {
            usernameInput.classList.remove("is-invalid");
          }
        });

        passwordInput.addEventListener("input", () => {
          if (passwordInput.value.length >= 6) {
            passwordInput.classList.remove("is-invalid");
          }
        });
      }

      // Handle form submission with AJAX
      if (registrationForm) {
        registrationForm.addEventListener("submit", async (e) => {
          e.preventDefault();

          // Clear previous error styles
          clearFieldErrors();

          // Get form data
          const firstName = firstNameInput.value.trim();
          const lastName = lastNameInput.value.trim();
          const username = usernameInput.value.trim();
          const password = passwordInput.value;
          const confirmPassword = confirmInput.value;

          // Client-side validation before sending to server
          let hasError = false;

          if (!firstName) {
            markFieldError(firstNameInput);
            hasError = true;
          }

          if (!lastName) {
            markFieldError(lastNameInput);
            hasError = true;
          }

          if (!username) {
            markFieldError(usernameInput);
            hasError = true;
          } else if (username.length < 3) {
            markFieldError(usernameInput);
            hasError = true;
          }

          if (!password) {
            markFieldError(passwordInput);
            hasError = true;
          } else if (password.length < 6) {
            markFieldError(passwordInput);
            hasError = true;
          }

          if (!confirmPassword) {
            markFieldError(confirmInput);
            hasError = true;
          } else if (password !== confirmPassword) {
            markFieldError(confirmInput);
            hasError = true;
          }

          if (hasError) {
            showSnackbar("Please fill in all required fields correctly", "error", 4000);
            return;
          }

          // Set loading state
          setRegisterButtonLoading(true);

          try {
            // Prepare form data for POST
            const formData = new URLSearchParams();
            formData.append('firstName', firstName);
            formData.append('lastName', lastName);
            formData.append('username', username);
            formData.append('password', password);
            formData.append('confirmPassword', confirmPassword);

            // Send AJAX request to /register
            const response = await fetch('/register', {
              method: 'POST',
              headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
              },
              body: formData.toString()
            });

            const result = await response.json();

            if (result.success) {
              // Registration successful
              showSnackbar(result.message, "success", 2500);

              // Store user info in session storage (optional)
              sessionStorage.setItem("registeredUser", username);

              // Redirect to login page after 2 seconds
              setTimeout(() => {
                window.location.href = "/";
              }, 2000);
            } else {
              // Registration failed - display errors
              setRegisterButtonLoading(false);

              if (result.errors) {
                // Display field-specific errors
                if (result.errors.firstName) markFieldError(firstNameInput);
                if (result.errors.lastName) markFieldError(lastNameInput);
                if (result.errors.username) markFieldError(usernameInput);
                if (result.errors.password) markFieldError(passwordInput);
                if (result.errors.confirmPassword) markFieldError(confirmInput);

                // Show first error message
                const firstError = Object.values(result.errors)[0];
                showSnackbar(firstError, "error", 5000);
              } else {
                showSnackbar(result.message || "Registration failed. Please try again.", "error", 5000);
              }
            }
          } catch (error) {
            console.error("Registration error:", error);
            setRegisterButtonLoading(false);
            showSnackbar("Network error. Please check your connection and try again.", "error", 5000);
          }
        });
      }

      // Initialize
      setupRealtimeValidation();

      // Clean up on page load
      window.addEventListener("load", () => {
        if (registerSubmitBtn && registerSubmitBtn.disabled) {
          setRegisterButtonLoading(false);
        }
        clearFieldErrors();
      });

      console.log("Registration form ready with PHP backend integration");
    })();
  </script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>