<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes">
  <title>Wash Garage · Pro</title>
  <!-- Font Awesome for icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', sans-serif;
    }

    body {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      background: #d4e9ff;
      padding: 1rem;
      position: relative;
    }

    .auth-card {
      background: #e6f2ff;
      width: 100%;
      max-width: 440px;
      padding: 2rem 1.8rem 2.2rem;
      border-radius: 2rem;
      box-shadow: 0 12px 28px rgba(0, 80, 150, 0.15), 0 4px 12px rgba(0, 40, 80, 0.08);
      border: 1px solid rgba(255, 255, 255, 0.6);
    }

    .brand {
      text-align: center;
      margin-bottom: 1.8rem;
    }

    .brand h1 {
      font-size: 2rem;
      font-weight: 600;
      letter-spacing: -0.5px;
      color: #0a4b7a;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 0.4rem;
      flex-wrap: wrap;
    }

    .brand h1 i {
      color: #2a7fc9;
      font-size: 2rem;
    }

    .brand .sub {
      font-size: 0.85rem;
      color: #1f6390;
      background: rgba(42, 127, 201, 0.10);
      padding: 0.3rem 1.2rem;
      border-radius: 30px;
      display: inline-block;
      margin-top: 0.2rem;
      font-weight: 500;
      letter-spacing: 0.3px;
    }

    .form-group {
      margin-bottom: 1.2rem;
    }

    label {
      display: block;
      font-size: 0.85rem;
      font-weight: 500;
      color: #1a5580;
      margin-bottom: 0.2rem;
      letter-spacing: 0.2px;
    }

    .input-wrap {
      display: flex;
      align-items: center;
      background: white;
      border-radius: 60px;
      padding: 0.2rem 1rem;
      border: 1px solid #c2d9ef;
      transition: 0.15s;
      box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.01);
    }

    .input-wrap:focus-within {
      border-color: #3d8ed4;
      box-shadow: 0 0 0 3px rgba(61, 142, 212, 0.2);
    }

    .input-wrap i {
      color: #558bb3;
      font-size: 1rem;
      width: 1.6rem;
      text-align: center;
    }

    .input-wrap input {
      border: none;
      background: transparent;
      padding: 0.8rem 0.2rem 0.8rem 0.2rem;
      width: 100%;
      font-size: 1rem;
      outline: none;
      color: #0b3d5e;
    }

    .input-wrap input::placeholder {
      color: #a0bedb;
      font-weight: 400;
      font-size: 0.95rem;
    }

    .row-duo {
      display: flex;
      gap: 0.8rem;
      flex-wrap: wrap;
    }

    .row-duo .form-group {
      flex: 1 1 calc(50% - 0.4rem);
      min-width: 120px;
    }

    /* register fields hidden by default */
    .register-fields {
      display: none;
      margin-top: 0.2rem;
    }

    .register-fields.show {
      display: block;
    }

    .action-btn {
      width: 100%;
      background: #1c7ec4;
      border: none;
      padding: 0.9rem;
      border-radius: 60px;
      font-size: 1.1rem;
      font-weight: 600;
      color: white;
      margin-top: 0.6rem;
      cursor: pointer;
      transition: 0.2s;
      box-shadow: 0 6px 14px rgba(28, 126, 196, 0.25);
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 0.5rem;
    }

    .action-btn:hover:not(:disabled) {
      background: #1369aa;
      transform: scale(1.01);
      box-shadow: 0 8px 18px rgba(28, 126, 196, 0.3);
    }

    .action-btn:active:not(:disabled) {
      transform: scale(0.97);
    }

    .action-btn:disabled {
      opacity: 0.7;
      cursor: not-allowed;
    }

    .spinner {
      display: inline-block;
      width: 1.2rem;
      height: 1.2rem;
      border: 3px solid rgba(255, 255, 255, 0.3);
      border-radius: 50%;
      border-top-color: #fff;
      animation: spin 0.8s ease-in-out infinite;
    }

    @keyframes spin {
      to {
        transform: rotate(360deg);
      }
    }

    .switch-hint {
      text-align: center;
      margin-top: 1.4rem;
      font-size: 0.9rem;
      color: #256b9c;
    }

    .switch-hint button {
      background: none;
      border: none;
      color: #0d4f7a;
      font-weight: 600;
      cursor: pointer;
      text-decoration: underline;
      text-underline-offset: 3px;
      font-size: 0.95rem;
      padding: 0.2rem 0.6rem;
      border-radius: 30px;
      transition: 0.1s;
    }

    .switch-hint button:hover {
      background: rgba(13, 79, 122, 0.05);
    }

    .switch-hint i {
      margin-right: 4px;
    }

    .form-error {
      color: #b00020;
      font-size: 0.75rem;
      margin-top: 0.2rem;
      margin-left: 0.8rem;
      display: none;
    }

    .form-error.visible {
      display: block;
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

    @media (max-width: 480px) {
      .auth-card {
        padding: 1.5rem 1.2rem;
        border-radius: 1.6rem;
      }

      .brand h1 {
        font-size: 1.8rem;
      }

      .row-duo .form-group {
        flex: 1 1 100%;
      }
    }
  </style>
</head>

<body>
  <!-- Snackbar Container -->
  <div id="snackbarContainer" class="snackbar-container"></div>

  <div class="auth-card" role="main">
    <div class="brand">
      <h1><i class="fas fa-car-wash"></i> Wash Garage</h1>
      <span class="sub"><i class="fas fa-tools"></i> · Pro</span>
    </div>

    <form id="authForm" action="#" method="POST" novalidate>
      <!-- Login fields (always visible) -->
      <div id="loginFields">
        <div class="form-group">
          <label for="username"><i class="fas fa-user"></i> Username</label>
          <div class="input-wrap">
            <i class="fas fa-user-circle"></i>
            <input type="text" id="username" placeholder="Enter username" required>
          </div>
          <div id="usernameError" class="form-error"></div>
        </div>
        <div class="form-group">
          <label for="password"><i class="fas fa-lock"></i> Password</label>
          <div class="input-wrap">
            <i class="fas fa-key"></i>
            <input type="password" id="password" placeholder="Enter password" required>
          </div>
          <div id="passwordError" class="form-error"></div>
        </div>
      </div>

      <!-- Register extra fields (hidden by default) -->
      <div id="registerFields" class="register-fields">
        <!-- First Name & Last Name row -->
        <div class="row-duo">
          <div class="form-group">
            <label for="firstName"><i class="fas fa-user-tag"></i> First name</label>
            <div class="input-wrap">
              <i class="fas fa-id-card"></i>
              <input type="text" id="firstName" placeholder="First name">
            </div>
            <div id="firstNameError" class="form-error"></div>
          </div>
          <div class="form-group">
            <label for="lastName"><i class="fas fa-user-tag"></i> Last name</label>
            <div class="input-wrap">
              <i class="fas fa-id-card"></i>
              <input type="text" id="lastName" placeholder="Last name">
            </div>
            <div id="lastNameError" class="form-error"></div>
          </div>
        </div>

        <!-- Username (single, full width) -->
        <div class="form-group">
          <label for="regUsername"><i class="fas fa-user"></i> Username</label>
          <div class="input-wrap">
            <i class="fas fa-user-circle"></i>
            <input type="text" id="regUsername" placeholder="Choose a username">
          </div>
          <div id="regUsernameError" class="form-error"></div>
        </div>

        <!-- Password & Confirm Password row -->
        <div class="row-duo">
          <div class="form-group">
            <label for="regPassword"><i class="fas fa-lock"></i> Password</label>
            <div class="input-wrap">
              <i class="fas fa-key"></i>
              <input type="password" id="regPassword" placeholder="Password">
            </div>
            <div id="regPasswordError" class="form-error"></div>
          </div>
          <div class="form-group">
            <label for="confirmPassword"><i class="fas fa-check-circle"></i> Confirm</label>
            <div class="input-wrap">
              <i class="fas fa-check"></i>
              <input type="password" id="confirmPassword" placeholder="Confirm">
            </div>
            <div id="confirmPasswordError" class="form-error"></div>
          </div>
        </div>
      </div>

      <button type="submit" class="action-btn" id="submitBtn">
        <i class="fas fa-arrow-right-to-bracket" id="btnIcon"></i>
        <span id="btnLabel">Login</span>
      </button>

      <div class="switch-hint">
        <span id="switchText">Don't have an account?</span>
        <button type="button" id="switchModeBtn"><i class="fas fa-exchange-alt"></i> <span id="switchLabel">Register</span></button>
      </div>
    </form>
  </div>

  <script>
    (function() {
      // ========== SNACKBAR SYSTEM ==========
      function showSnackbar(message, type = 'info', title = '') {
        const container = document.getElementById('snackbarContainer');
        if (!container) return;

        const icons = {
          success: '✅',
          error: '❌',
          warning: '⚠️',
          info: 'ℹ️'
        };

        const titles = {
          success: 'Success',
          error: 'Error',
          warning: 'Warning',
          info: 'Information'
        };

        const finalTitle = title || titles[type] || 'Notification';
        const icon = icons[type] || 'ℹ️';

        const snackbar = document.createElement('div');
        snackbar.className = `snackbar snackbar-${type}`;
        snackbar.innerHTML = `
          <div class="snackbar-icon">${icon}</div>
          <div class="snackbar-content">
            <div class="snackbar-title">${finalTitle}</div>
            <div class="snackbar-message">${message}</div>
          </div>
          <button class="snackbar-close" aria-label="Close notification">&times;</button>
          <div class="snackbar-progress">
            <div class="snackbar-progress-bar" style="width: 100%;"></div>
          </div>
        `;

        container.appendChild(snackbar);

        requestAnimationFrame(() => {
          snackbar.classList.add('show');
        });

        const closeBtn = snackbar.querySelector('.snackbar-close');
        closeBtn.addEventListener('click', function() {
          removeSnackbar(snackbar);
        });

        let timeLeft = 5000;
        const interval = 50;
        const progressBar = snackbar.querySelector('.snackbar-progress-bar');
        const progressInterval = setInterval(() => {
          timeLeft -= interval;
          if (timeLeft <= 0) {
            clearInterval(progressInterval);
            removeSnackbar(snackbar);
          } else {
            const percentage = (timeLeft / 5000) * 100;
            progressBar.style.width = `${percentage}%`;
          }
        }, interval);

        snackbar.dataset.interval = progressInterval;
      }

      function removeSnackbar(snackbar) {
        if (!snackbar || snackbar.dataset.removing === 'true') return;
        snackbar.dataset.removing = 'true';

        if (snackbar.dataset.interval) {
          clearInterval(parseInt(snackbar.dataset.interval));
        }

        snackbar.classList.remove('show');
        snackbar.classList.add('hiding');

        setTimeout(() => {
          if (snackbar.parentNode) {
            snackbar.parentNode.removeChild(snackbar);
          }
        }, 400);
      }

      function showSuccess(message, title = 'Success') {
        showSnackbar(message, 'success', title);
      }

      function showError(message, title = 'Error') {
        showSnackbar(message, 'error', title);
      }

      function showWarning(message, title = 'Warning') {
        showSnackbar(message, 'warning', title);
      }

      function showInfo(message, title = 'Information') {
        showSnackbar(message, 'info', title);
      }

      // DOM refs
      const loginFields = document.getElementById('loginFields');
      const registerFields = document.getElementById('registerFields');
      const submitBtn = document.getElementById('submitBtn');
      const btnLabel = document.getElementById('btnLabel');
      const btnIcon = document.getElementById('btnIcon');
      const switchText = document.getElementById('switchText');
      const switchLabel = document.getElementById('switchLabel');
      const switchModeBtn = document.getElementById('switchModeBtn');
      const authForm = document.getElementById('authForm');

      // input refs
      const username = document.getElementById('username');
      const password = document.getElementById('password');
      const regUsername = document.getElementById('regUsername');
      const regPassword = document.getElementById('regPassword');
      const confirmPassword = document.getElementById('confirmPassword');
      const firstName = document.getElementById('firstName');
      const lastName = document.getElementById('lastName');

      // error containers
      const usernameErr = document.getElementById('usernameError');
      const passwordErr = document.getElementById('passwordError');
      const regUsernameErr = document.getElementById('regUsernameError');
      const regPasswordErr = document.getElementById('regPasswordError');
      const confirmPasswordErr = document.getElementById('confirmPasswordError');
      const firstNameErr = document.getElementById('firstNameError');
      const lastNameErr = document.getElementById('lastNameError');

      function clearErrors() {
        document.querySelectorAll('.form-error').forEach(el => {
          el.textContent = '';
          el.classList.remove('visible');
        });
      }

      function showFieldError(fieldId, message) {
        const el = document.getElementById(fieldId);
        if (el) {
          el.textContent = message;
          el.classList.add('visible');
        }
      }

      let currentMode = 'login';

      function setMode(mode) {
        currentMode = mode;
        clearErrors();
        if (mode === 'login') {
          loginFields.style.display = 'block';
          registerFields.classList.remove('show');
          btnLabel.textContent = 'Login';
          btnIcon.className = 'fas fa-arrow-right-to-bracket';
          switchText.textContent = "Don't have an account?";
          switchLabel.textContent = 'Register';
          username.setAttribute('required', 'required');
          password.setAttribute('required', 'required');
          regUsername.removeAttribute('required');
          regPassword.removeAttribute('required');
          confirmPassword.removeAttribute('required');
          firstName.removeAttribute('required');
          lastName.removeAttribute('required');
          // clear register fields
          regUsername.value = '';
          regPassword.value = '';
          confirmPassword.value = '';
          firstName.value = '';
          lastName.value = '';
        } else {
          loginFields.style.display = 'none'; // hide login-only fields in register mode
          registerFields.classList.add('show');
          btnLabel.textContent = 'Register';
          btnIcon.className = 'fas fa-user-plus';
          switchText.textContent = 'Already a member?';
          switchLabel.textContent = 'Login';
          regUsername.setAttribute('required', 'required');
          regPassword.setAttribute('required', 'required');
          confirmPassword.setAttribute('required', 'required');
          firstName.setAttribute('required', 'required');
          lastName.setAttribute('required', 'required');
          username.removeAttribute('required');
          password.removeAttribute('required');
        }
        submitBtn.disabled = false;
        submitBtn.innerHTML = `<i class="${btnIcon.className}" id="btnIcon"></i> <span id="btnLabel">${btnLabel.textContent}</span>`;
      }

      function setLoading(isLoading) {
        if (isLoading) {
          submitBtn.disabled = true;
          submitBtn.innerHTML = `<span class="spinner"></span> <span id="btnLabel">${currentMode === 'login' ? 'Logging in...' : 'Registering...'}</span>`;
        } else {
          submitBtn.disabled = false;
          submitBtn.innerHTML = `<i class="${btnIcon.className}" id="btnIcon"></i> <span id="btnLabel">${btnLabel.textContent}</span>`;
        }
      }

      // --- BACKEND INTEGRATION ---

      async function performLogin(usernameVal, passwordVal) {
        const response = await fetch('/session', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json'
          },
          body: JSON.stringify({
            username: usernameVal,
            password: passwordVal
          })
        });

        let data;
        try {
          data = await response.json();
        } catch (e) {
          throw new Error('Invalid response from server');
        }

        if (!response.ok) {
          const errorMsg = data.error || data.message || 'Login failed';
          throw new Error(errorMsg);
        }

        return data;
      }

      async function performRegister(payload) {
        const formData = new URLSearchParams();
        for (const [key, val] of Object.entries(payload)) {
          formData.append(key, val);
        }

        const response = await fetch('/register', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
            'Accept': 'application/json'
          },
          body: formData.toString()
        });

        let data;
        try {
          data = await response.json();
        } catch (e) {
          throw new Error('Invalid response from server');
        }

        if (!response.ok) {
          if (response.status === 422 && data.errors) {
            const err = new Error(data.message || 'Validation failed');
            err.errors = data.errors;
            throw err;
          }
          throw new Error(data.message || 'Registration failed');
        }

        return data;
      }

      // --- FORM SUBMIT ---
      authForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        clearErrors();
        setLoading(true);

        try {
          if (currentMode === 'login') {
            const user = username.value.trim();
            const pass = password.value.trim();
            if (!user || !pass) {
              throw new Error('Please fill in both username and password.');
            }

            const result = await performLogin(user, pass);
            showSuccess(result.message || 'Login successful!');

            setTimeout(() => {
              window.location.href = "/home";
            }, 1500);
          } else {
            // register
            const fName = firstName.value.trim();
            const lName = lastName.value.trim();
            const user = regUsername.value.trim();
            const regPass = regPassword.value.trim();
            const confirm = confirmPassword.value.trim();

            if (!fName || !lName || !user || !regPass || !confirm) {
              throw new Error('All fields are required.');
            }
            if (regPass !== confirm) {
              throw new Error('Passwords do not match.');
            }

            const payload = {
              firstName: fName,
              lastName: lName,
              username: user,
              password: regPass,
              confirmPassword: confirm
            };

            const result = await performRegister(payload);

            // Only show one snackbar for registration success
            showSuccess('Registration successful! You can now login.');

            // switch to login after success
            setTimeout(() => {
              setMode('login');
              username.value = user;
              password.value = '';
            }, 1200);
          }
        } catch (err) {
          setLoading(false);
          if (err.errors && typeof err.errors === 'object') {
            for (const [field, msg] of Object.entries(err.errors)) {
              const map = {
                'firstName': 'firstNameError',
                'lastName': 'lastNameError',
                'username': 'regUsernameError',
                'password': 'regPasswordError',
                'confirmPassword': 'confirmPasswordError'
              };
              const targetId = map[field];
              if (targetId) {
                showFieldError(targetId, msg);
              } else {
                showError(msg);
              }
            }
            showError(err.message || 'Please fix the errors.');
          } else {
            showError(err.message || 'An unexpected error occurred.');
          }
        }
      });

      // toggle mode
      switchModeBtn.addEventListener('click', function(e) {
        e.preventDefault();
        clearErrors();
        if (currentMode === 'login') {
          setMode('register');
        } else {
          setMode('login');
        }
      });

      // initial: login mode
      setMode('login');
    })();
  </script>
</body>

</html>