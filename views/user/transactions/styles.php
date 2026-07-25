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

  /* ========== SERVICE LABEL ROW - Tags beside label ========== */

  .service-label-row {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 8px;
    flex-wrap: wrap;
  }

  .service-label-row .form-label {
    flex-shrink: 0;
    margin-bottom: 0;
  }

  .service-tags-wrapper {
    flex: 1;
    min-width: 150px;
    padding: 4px 8px;
    background: #f8faff;
    border-radius: 6px;
    border: 1px solid #e2e8f0;
    min-height: 32px;
    transition: all 0.3s ease;
  }

  .service-tags-wrapper:focus-within {
    border-color: #4f8cff;
    box-shadow: 0 0 0 3px rgba(79, 140, 255, 0.1);
  }

  .service-tags-wrapper .service-tags-container {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 4px;
    width: 100%;
  }

  .service-tags-wrapper .service-tags-container .service-tag {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 2px 8px 2px 10px;
    background: linear-gradient(135deg, #e8f0fe 0%, #dce8fa 100%);
    color: #1a3a6b;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 500;
    animation: tagPop 0.2s cubic-bezier(0.34, 1.56, 0.64, 1);
    border: 1px solid rgba(79, 140, 255, 0.2);
    white-space: nowrap;
  }

  .service-tags-wrapper .service-tags-container .service-tag:last-child {
    margin-right: 4px;
  }

  @keyframes tagPop {
    from {
      transform: scale(0.8);
      opacity: 0;
    }

    to {
      transform: scale(1);
      opacity: 1;
    }
  }

  .service-tags-wrapper .service-tags-container .service-tag-remove {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 16px;
    height: 16px;
    border-radius: 50%;
    font-size: 12px;
    line-height: 1;
    color: #4a6a8a;
    cursor: pointer;
    transition: all 0.2s ease;
    background: rgba(79, 140, 255, 0.1);
    user-select: none;
  }

  .service-tags-wrapper .service-tags-container .service-tag-remove:hover {
    background: #dc3545;
    color: #fff;
    transform: rotate(90deg);
  }

  .service-tags-wrapper .service-tags-container .service-tags-placeholder {
    color: #6b7280;
    font-size: 0.8rem;
    flex: 1;
  }

  /* ========== SERVICE LIMIT BADGE ========== */
  .service-limit-badge {
    display: inline-block;
    font-size: 0.7rem;
    color: #4f8cff;
    font-weight: 600;
    background: rgba(79, 140, 255, 0.1);
    padding: 1px 10px;
    border-radius: 12px;
    flex-shrink: 0;
    margin-left: auto;
    margin-right: 2px;
    white-space: nowrap;
  }

  /* ========== SERVICE SEARCH INPUT - Full width like other inputs ========== */

  .service-search-wrapper {
    position: relative;
    width: 100%;
  }

  .service-search-display {
    display: flex;
    align-items: center;
    width: 100%;
    height: 46px;
    padding: 0.6rem 1rem;
    padding-right: 2.5rem;
    border-radius: 8px;
    border: 2px solid #e2e8f0;
    background-color: #fff;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    cursor: text;
    position: relative;
  }

  .service-search-display:focus-within {
    border-color: #4f8cff;
    box-shadow: 0 0 0 4px rgba(79, 140, 255, 0.15);
  }

  /* Disabled state for service search */
  .service-search-display:has(.service-search-input:disabled) {
    border-color: #d1d5db;
    background: #f9fafb;
    cursor: not-allowed;
  }

  .service-search-display .search-icon {
    color: #9ca3af;
    font-size: 1rem;
    margin-right: 8px;
    flex-shrink: 0;
  }

  .service-search-display .dropdown-arrow {
    position: absolute;
    right: 1rem;
    top: 50%;
    transform: translateY(-50%);
    color: #6b7280;
    font-size: 0.8rem;
    pointer-events: none;
    transition: transform 0.3s ease;
  }

  .service-search-display:focus-within .dropdown-arrow {
    transform: translateY(-50%) rotate(180deg);
  }

  .service-search-input {
    flex: 1;
    border: none;
    outline: none;
    padding: 4px 0;
    font-size: 0.95rem;
    background: transparent;
    color: #1a1a2e;
    min-width: 80px;
  }

  .service-search-input::placeholder {
    color: #9ca3af;
  }

  .service-search-input:disabled {
    background: transparent;
    cursor: not-allowed;
    opacity: 0.6;
  }

  .service-search-input:disabled::placeholder {
    color: #6b7280;
  }

  /* Service options overlay styles - rendered at body level */
  .service-options-overlay .service-options-scroll {
    max-height: 230px;
    overflow-y: auto;
    padding: 4px 0;
  }

  .service-options-overlay .service-options-scroll::-webkit-scrollbar {
    width: 6px;
  }

  .service-options-overlay .service-options-scroll::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 3px;
  }

  .service-options-overlay .service-options-scroll::-webkit-scrollbar-thumb {
    background: #4f8cff;
    border-radius: 3px;
  }

  .service-options-overlay .service-options-scroll::-webkit-scrollbar-thumb:hover {
    background: #3b6fd4;
  }

  .service-options-overlay .service-option {
    padding: 8px 14px;
    font-size: 0.9rem;
    color: #1a1a2e;
    cursor: pointer;
    transition: all 0.15s ease;
    display: flex;
    align-items: center;
    justify-content: space-between;
  }

  .service-options-overlay .service-option:hover {
    background: #f0f7ff;
    color: #4f8cff;
  }

  .service-options-overlay .service-option-empty {
    padding: 12px 14px;
    font-size: 0.9rem;
    color: #6b7280;
    text-align: center;
  }

  /* Service dropdown limit indicator */
  .service-options-overlay .service-limit-indicator {
    padding: 8px 14px;
    font-size: 0.75rem;
    color: #6b7280;
    background: #f8faff;
    border-bottom: 1px solid #e2e8f0;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-shrink: 0;
    position: sticky;
    top: 0;
    z-index: 1;
    border-radius: 8px 8px 0 0;
  }

  .service-options-overlay .service-limit-indicator strong {
    color: #1a1a1a;
  }

  .service-options-overlay .service-limit-indicator .limit-reached {
    color: #dc3545;
    font-weight: 600;
  }

  /* Service delete button in dropdown */
  .service-options-overlay .service-option .service-delete-btn {
    flex-shrink: 0;
    background: transparent;
    border: none;
    color: #dc3545;
    cursor: pointer;
    padding: 4px 8px;
    border-radius: 4px;
    transition: all 0.2s ease;
    font-size: 0.9rem;
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0.6;
  }

  .service-options-overlay .service-option .service-delete-btn:hover {
    background: #dc3545;
    color: #ffffff;
    opacity: 1;
    transform: scale(1.1);
  }

  .service-options-overlay .service-option .service-delete-btn i {
    pointer-events: none;
  }

  /* Service option hover - show delete button more prominently */
  .service-options-overlay .service-option:hover .service-delete-btn {
    opacity: 1;
  }

  /* Responsive adjustments for service delete button */
  @media (max-width: 576px) {
    .service-options-overlay .service-option .service-delete-btn {
      padding: 3px 6px;
      font-size: 0.8rem;
    }
  }

  /* Service tags in table */
  .transactions-table .service-tags-container {
    display: flex;
    flex-wrap: wrap;
    gap: 4px;
    justify-content: center;
    max-width: 200px;
    margin: 0 auto;
  }

  .transactions-table .service-tags-container .service-tag {
    display: inline-flex;
    align-items: center;
    padding: 2px 10px 2px 10px;
    background: linear-gradient(135deg, #e8f0fe 0%, #dce8fa 100%);
    color: #1a3a6b;
    border-radius: 20px;
    font-size: 0.7rem;
    font-weight: 500;
    border: 1px solid rgba(79, 140, 255, 0.2);
    white-space: nowrap;
    max-width: 100%;
    overflow: hidden;
    text-overflow: ellipsis;
  }

  /* For many services, reduce font size slightly */
  .transactions-table .service-tags-container .service-tag {
    font-size: 0.7rem;
  }

  /* For 4+ services, make tags slightly smaller */
  .transactions-table tr .service-tags-container .service-tag {
    font-size: 0.65rem;
    padding: 1px 8px;
  }

  /* For 5-6 services, even smaller */
  .transactions-table tr .service-tags-container:has(.service-tag:nth-child(4)) .service-tag {
    font-size: 0.6rem;
    padding: 1px 6px;
  }

  /* Ensure the services column doesn't break the table */
  .transactions-table td:nth-child(2) {
    min-width: 120px;
    max-width: 200px;
    width: 15%;
  }

  /* Service Code column styling */
  .transactions-table td:first-child {
    min-width: 110px;
    max-width: 150px;
    width: 10%;
  }

  /* Responsive adjustments for services column */
  @media (max-width: 992px) {
    .transactions-table td:nth-child(2) {
      min-width: 100px;
      max-width: 150px;
      width: 12%;
    }

    .transactions-table .service-tags-container .service-tag {
      font-size: 0.65rem;
      padding: 1px 8px;
    }

    .transactions-table td:first-child {
      min-width: 90px;
      max-width: 120px;
      width: 8%;
    }
  }

  @media (max-width: 768px) {
    .transactions-table td:nth-child(2) {
      min-width: 80px;
      max-width: 120px;
      width: 10%;
    }

    .transactions-table .service-tags-container {
      gap: 3px;
    }

    .transactions-table .service-tags-container .service-tag {
      font-size: 0.6rem;
      padding: 1px 6px;
    }

    .transactions-table td:first-child {
      min-width: 70px;
      max-width: 100px;
      width: 7%;
    }

    /* Responsive for service tags wrapper */
    .service-label-row {
      flex-direction: column;
      align-items: stretch;
      gap: 6px;
    }

    .service-tags-wrapper {
      min-width: unset;
      min-height: 28px;
    }
  }

  @media (max-width: 576px) {
    .transactions-table td:nth-child(2) {
      min-width: 60px;
      max-width: 90px;
      width: 8%;
    }

    .transactions-table .service-tags-container .service-tag {
      font-size: 0.55rem;
      padding: 1px 4px;
    }

    .transactions-table td:first-child {
      min-width: 55px;
      max-width: 80px;
      width: 6%;
    }

    .service-tags-wrapper {
      padding: 3px 6px;
      min-height: 26px;
    }

    .service-tags-wrapper .service-tags-container .service-tag {
      font-size: 0.7rem;
      padding: 2px 6px 2px 8px;
    }

    .service-tags-wrapper .service-tags-container .service-tag-remove {
      width: 14px;
      height: 14px;
      font-size: 10px;
    }

    .service-search-display {
      height: 42px;
      padding: 0.5rem 0.8rem;
      padding-right: 2rem;
    }

    .service-search-input {
      font-size: 0.85rem;
      min-width: 60px;
    }

    .service-search-display .search-icon {
      font-size: 0.85rem;
      margin-right: 6px;
    }

    .transactions-table .service-tags-container .service-tag {
      font-size: 0.6rem;
      padding: 1px 6px;
    }

    .service-limit-badge {
      font-size: 0.65rem;
      padding: 1px 8px;
    }
  }

  @media (max-width: 400px) {
    .service-tags-wrapper {
      padding: 2px 4px;
      min-height: 22px;
    }

    .service-tags-wrapper .service-tags-container .service-tag {
      font-size: 0.65rem;
      padding: 1px 5px;
    }

    .service-search-display {
      height: 38px;
      padding: 0.4rem 0.6rem;
      padding-right: 1.8rem;
    }

    .service-search-input {
      font-size: 0.8rem;
      min-width: 50px;
    }

    .transactions-table .service-tags-container .service-tag {
      font-size: 0.5rem;
      padding: 1px 3px;
    }

    .transactions-table td:first-child {
      min-width: 45px;
      max-width: 65px;
      width: 5%;
    }
  }

  /* ========== CUSTOM DROPDOWN STYLES (for Car Model) ========== */

  .custom-dropdown-wrapper {
    position: relative;
    width: 100%;
  }

  /* Dropdown display (the visible part) */
  .custom-dropdown-display {
    display: flex;
    align-items: center;
    justify-content: space-between;
    width: 100%;
    height: 46px;
    padding: 0.6rem 1rem;
    padding-right: 2.5rem;
    border-radius: 8px;
    border: 2px solid #e2e8f0;
    background-color: #fff;
    cursor: pointer;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    user-select: none;
    position: relative;
  }

  .custom-dropdown-display:hover {
    border-color: #4f8cff;
    background-color: #f8faff;
  }

  .custom-dropdown-display.active {
    border-color: #4f8cff;
    box-shadow: 0 0 0 4px rgba(79, 140, 255, 0.15);
  }

  .custom-dropdown-display .dropdown-placeholder {
    color: #6b7280;
    font-size: 0.95rem;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }

  .custom-dropdown-display .dropdown-arrow {
    color: #6b7280;
    font-size: 0.8rem;
    transition: transform 0.3s ease;
    position: absolute;
    right: 1rem;
  }

  .custom-dropdown-display.active .dropdown-arrow {
    transform: rotate(180deg);
  }

  /* ========== DROPDOWN OVERLAY - RENDERED AT BODY LEVEL ========== */
  .dropdown-overlay-container {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    pointer-events: none;
    z-index: 9999999;
    overflow: visible !important;
  }

  .dropdown-overlay-container .dropdown-options-overlay {
    position: absolute;
    background: #ffffff;
    border-radius: 8px;
    border: 2px solid #e2e8f0;
    box-shadow: 0 8px 40px rgba(0, 0, 0, 0.25);
    opacity: 0;
    visibility: hidden;
    transform: translateY(-8px) scale(0.98);
    transition: all 0.2s cubic-bezier(0.34, 1.56, 0.64, 1);
    pointer-events: none;
    overflow: hidden;
    min-width: 280px;
    max-height: 300px;
    overflow-y: auto;
  }

  .dropdown-overlay-container .dropdown-options-overlay.show {
    opacity: 1;
    visibility: visible;
    transform: translateY(0) scale(1);
    pointer-events: auto;
  }

  .dropdown-overlay-container .dropdown-options-overlay .dropdown-option {
    padding: 10px 14px;
    font-size: 0.9rem;
    color: #1a1a1a;
    cursor: pointer;
    transition: all 0.15s ease;
    border-bottom: 1px solid #f3f4f6;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    min-height: 44px;
    display: flex;
    align-items: center;
  }

  .dropdown-overlay-container .dropdown-options-overlay .dropdown-option:last-child {
    border-bottom: none;
  }

  .dropdown-overlay-container .dropdown-options-overlay .dropdown-option:hover {
    background: #f0f7ff;
    color: #4f8cff;
  }

  .dropdown-overlay-container .dropdown-options-overlay .dropdown-option.selected {
    background: #4f8cff;
    color: #ffffff;
    font-weight: 500;
  }

  .dropdown-overlay-container .dropdown-options-overlay .dropdown-option.selected:hover {
    background: #3b6fd4;
  }

  /* Update the add-new-option to center text */
  .dropdown-overlay-container .dropdown-options-overlay .dropdown-option.add-new-option {
    color: #4f8cff;
    font-weight: 600;
    background: #f8faff;
    border-top: 2px solid #e2e8f0;
    border-bottom: none;
    position: sticky;
    bottom: 0;
    justify-content: center !important;
    text-align: center !important;
  }

  .dropdown-overlay-container .dropdown-options-overlay .dropdown-option.add-new-option:hover {
    background: #e8f0fe;
    color: #2a5ab8;
  }

  /* Also ensure regular dropdown options are left-aligned */
  .dropdown-overlay-container .dropdown-options-overlay .dropdown-option:not(.add-new-option) {
    justify-content: space-between;
    text-align: left;
  }

  /* Custom scrollbar for overlay dropdown */
  .dropdown-overlay-container .dropdown-options-overlay::-webkit-scrollbar {
    width: 6px;
  }

  .dropdown-overlay-container .dropdown-options-overlay::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 3px;
  }

  .dropdown-overlay-container .dropdown-options-overlay::-webkit-scrollbar-thumb {
    background: #4f8cff;
    border-radius: 3px;
  }

  .dropdown-overlay-container .dropdown-options-overlay::-webkit-scrollbar-thumb:hover {
    background: #3b6fd4;
  }

  .dropdown-overlay-container .dropdown-options-overlay {
    scrollbar-width: thin;
    scrollbar-color: #4f8cff #f1f1f1;
  }

  /* ========== ENHANCED CAR MODEL INPUT STYLING ========== */

  .car-input-wrapper {
    position: relative;
    overflow: visible !important;
  }

  .car-select-container {
    display: flex;
    align-items: center;
    gap: 8px;
    position: relative;
    overflow: visible !important;
  }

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

  .car-select-container .delete-car-btn:hover {
    background: #dc3545;
    color: #fff;
    border-color: #dc3545;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(220, 53, 69, 0.3);
  }

  .car-select-container .delete-car-btn:active {
    transform: translateY(0);
  }

  .car-select-container .delete-car-btn i {
    font-size: 1rem;
  }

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

  .new-car-container .input-group {
    display: flex;
    gap: 8px;
    align-items: center;
  }

  .new-car-container .form-control {
    flex: 1;
    border-radius: 8px;
    border: 2px solid #e2e8f0;
    padding: 0.5rem 0.8rem;
    font-size: 0.9rem;
    transition: all 0.3s ease;
    height: 38px;
  }

  .new-car-container .form-control:focus {
    border-color: #4f8cff;
    box-shadow: 0 0 0 4px rgba(79, 140, 255, 0.15);
    outline: none;
  }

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

  .new-car-container .btn-add-car:hover:not(:disabled) {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(79, 140, 255, 0.35);
    background: linear-gradient(135deg, #3b6fd4 0%, #2a5ab8 100%);
  }

  .new-car-container .btn-add-car:active:not(:disabled) {
    transform: translateY(0px);
  }

  .new-car-container .btn-add-car:disabled {
    opacity: 0.7;
    cursor: not-allowed;
  }

  .new-car-container .btn-add-car i {
    font-size: 0.9rem;
  }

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

  .new-car-container .btn-cancel-car:hover {
    background: #f3f4f6;
    border-color: #d1d5db;
  }

  .new-car-container .btn-cancel-car i {
    font-size: 0.85rem;
  }

  /* Responsive adjustments */
  @media (max-width: 576px) {
    .custom-dropdown-display {
      height: 42px;
      padding: 0.5rem 0.8rem;
      padding-right: 2rem;
      font-size: 0.85rem;
    }

    .custom-dropdown-display .dropdown-placeholder {
      font-size: 0.85rem;
    }

    .dropdown-overlay-container .dropdown-options-overlay .dropdown-option {
      padding: 8px 12px;
      font-size: 0.85rem;
      min-height: 40px;
    }

    .dropdown-overlay-container .dropdown-options-overlay {
      min-width: 220px;
      max-height: 240px;
    }

    .car-select-container .delete-car-btn {
      height: 42px;
      padding: 0.3rem 0.5rem;
      font-size: 0.85rem;
    }

    .new-car-container {
      padding: 12px;
      margin-top: 8px;
    }

    .new-car-container .input-group {
      flex-direction: row;
      gap: 6px;
      flex-wrap: wrap;
    }

    .new-car-container .form-control {
      flex: 1;
      min-width: 120px;
      height: 34px;
      font-size: 0.85rem;
      padding: 0.4rem 0.6rem;
    }

    .new-car-container .btn-add-car {
      height: 34px;
      font-size: 0.78rem;
      padding: 0.25rem 0.6rem;
      min-width: 60px;
    }

    .new-car-container .btn-cancel-car {
      height: 34px;
      font-size: 0.78rem;
      padding: 0.25rem 0.6rem;
      min-width: 50px;
    }
  }

  @media (max-width: 400px) {
    .dropdown-overlay-container .dropdown-options-overlay {
      min-width: 180px;
      max-height: 210px;
    }

    .new-car-container .input-group {
      flex-direction: column;
      gap: 6px;
    }

    .new-car-container .form-control {
      width: 100%;
      min-width: unset;
      height: 34px;
      font-size: 0.8rem;
      padding: 0.3rem 0.6rem;
    }

    .new-car-container .btn-add-car {
      width: 100%;
      height: 34px;
      font-size: 0.78rem;
      padding: 0.25rem 0.6rem;
      min-width: unset;
    }

    .new-car-container .btn-cancel-car {
      width: 100%;
      height: 34px;
      font-size: 0.78rem;
      padding: 0.25rem 0.6rem;
      min-width: unset;
    }

    .car-select-container .delete-car-btn {
      height: 38px;
      padding: 0.2rem 0.4rem;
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

  /* ========== SERVICE CODE BADGE STYLES ========== */
  .service-code-badge {
    display: inline-block;
    font-family: 'Courier New', monospace;
    font-weight: 700;
    font-size: 0.75rem;
    padding: 4px 10px;
    background: linear-gradient(135deg, #f0f4ff 0%, #e8edf5 100%);
    color: #1a2a4a;
    border-radius: 6px;
    border: 1px solid rgba(79, 140, 255, 0.2);
    letter-spacing: 0.5px;
    white-space: nowrap;
  }

  /* Responsive adjustments for service code */
  @media (max-width: 768px) {
    .service-code-badge {
      font-size: 0.65rem;
      padding: 3px 8px;
      letter-spacing: 0.3px;
    }
  }

  @media (max-width: 576px) {
    .service-code-badge {
      font-size: 0.6rem;
      padding: 2px 6px;
      letter-spacing: 0.2px;
    }
  }

  /* ========== EXPORT PREVIEW STYLES ========== */
  .export-preview-wrapper {
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    background: #ffffff;
    max-height: 450px;
    overflow-y: auto;
    position: relative;
  }

  .export-preview-wrapper::-webkit-scrollbar {
    width: 6px;
  }

  .export-preview-wrapper::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 3px;
  }

  .export-preview-wrapper::-webkit-scrollbar-thumb {
    background: #4f8cff;
    border-radius: 3px;
  }

  .export-preview-wrapper::-webkit-scrollbar-thumb:hover {
    background: #3b6fd4;
  }

  .export-preview-content {
    padding: 1rem;
    min-height: 200px;
  }

  .export-preview-table {
    font-size: 0.75rem;
    margin-bottom: 0;
  }

  .export-preview-table thead th {
    background: #f8f9fa;
    color: #495057;
    font-weight: 600;
    padding: 0.4rem 0.3rem;
    border-bottom: 2px solid #dee2e6;
    font-size: 0.7rem;
    white-space: nowrap;
    position: sticky;
    top: 0;
    z-index: 10;
  }

  .export-preview-table tbody td {
    padding: 0.3rem 0.3rem;
    vertical-align: middle;
    font-size: 0.7rem;
  }

  .export-preview-table tbody tr:hover {
    background: #f8f9fa;
  }

  .export-preview-table .service-code-badge {
    font-size: 0.6rem;
    padding: 2px 6px;
  }

  .export-preview-table .status-badge,
  .export-preview-table .paid-badge {
    font-size: 0.6rem;
    padding: 2px 8px;
  }

  .export-preview-table .text-end {
    text-align: right !important;
  }

  /* PDF Preview specific styles */
  .export-pdf-preview {
    background: #ffffff;
    padding: 0.5rem;
  }

  .export-pdf-preview .pdf-preview-header {
    padding-bottom: 0.5rem;
    border-bottom: 2px solid #4f8cff;
    margin-bottom: 0.5rem;
  }

  .export-pdf-preview .pdf-preview-header h5 {
    color: #1a1a2e;
    font-weight: 600;
  }

  /* Responsive preview */
  @media (max-width: 768px) {
    .export-preview-wrapper {
      max-height: 350px;
    }

    .export-preview-content {
      padding: 0.5rem;
    }

    .export-preview-table {
      font-size: 0.65rem;
    }

    .export-preview-table thead th,
    .export-preview-table tbody td {
      padding: 0.2rem 0.2rem;
    }

    .export-preview-table .service-code-badge {
      font-size: 0.55rem;
      padding: 1px 4px;
    }

    .export-preview-table .status-badge,
    .export-preview-table .paid-badge {
      font-size: 0.55rem;
      padding: 1px 6px;
    }
  }

  @media (max-width: 576px) {
    .export-preview-wrapper {
      max-height: 280px;
    }

    .export-preview-table {
      font-size: 0.55rem;
    }

    .export-preview-table thead th,
    .export-preview-table tbody td {
      padding: 0.15rem 0.15rem;
      min-width: 40px;
    }

    .export-preview-table .service-code-badge {
      font-size: 0.5rem;
      padding: 1px 3px;
    }

    .export-preview-table .status-badge,
    .export-preview-table .paid-badge {
      font-size: 0.5rem;
      padding: 1px 4px;
    }
  }

  /* Modal body max-height for export modal */
  #exportModal .modal-body {
    max-height: calc(90vh - 160px);
    overflow-y: auto;
  }

  /* Animation for preview container */
  #exportPreviewContainer {
    animation: fadeSlideIn 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
  }

  @keyframes fadeSlideIn {
    from {
      opacity: 0;
      transform: translateY(10px) scale(0.98);
    }

    to {
      opacity: 1;
      transform: translateY(0) scale(1);
    }
  }

  /* Back button styles */
  #backToOptionsBtn {
    transition: all 0.3s ease;
  }

  #backToOptionsBtn:hover {
    transform: translateX(-2px);
    background: #f3f4f6;
  }

  /* ========== EXCEL PREVIEW STYLES ========== */
  .excel-preview-container {
    background: #ffffff;
    border: 1px solid #d1d5db;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
  }

  .excel-preview-toolbar {
    background: #f1f5f9;
    padding: 8px 14px;
    border-bottom: 2px solid #d1d5db;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 6px;
  }

  .excel-preview-toolbar .excel-preview-title {
    font-weight: 600;
    font-size: 0.85rem;
    color: #1a1a2e;
    display: flex;
    align-items: center;
    gap: 6px;
  }

  .excel-preview-toolbar .excel-preview-title i {
    font-size: 1.1rem;
  }

  .excel-preview-toolbar .excel-preview-sheet {
    background: #e2e8f0;
    padding: 2px 12px;
    border-radius: 4px;
    font-size: 0.7rem;
    color: #475569;
    font-weight: 500;
  }

  .excel-preview-body {
    padding: 8px;
    overflow-x: auto;
  }

  .excel-preview-table {
    font-size: 0.7rem;
    margin-bottom: 0;
    border-collapse: collapse;
    width: 100%;
  }

  .excel-preview-table thead th {
    background: #e2e8f0;
    font-weight: 700;
    color: #1a1a2e;
    text-align: center;
    padding: 6px 4px;
    font-size: 0.7rem;
    border: 1px solid #cbd5e1;
    white-space: nowrap;
  }

  .excel-preview-table tbody td {
    padding: 4px 4px;
    font-size: 0.7rem;
    border: 1px solid #e2e8f0;
    vertical-align: middle;
  }

  .excel-preview-table tbody tr:hover {
    background: #f1f5f9 !important;
  }

  .excel-preview-table tfoot td {
    background: #e2e8f0;
    font-weight: 600;
    padding: 6px 4px;
    font-size: 0.7rem;
    border: 1px solid #cbd5e1;
  }

  .excel-preview-footer {
    padding: 8px 14px;
    background: #f8fafc;
    border-top: 1px solid #e2e8f0;
  }

  /* ========== PDF PREVIEW STYLES ========== */
  .pdf-preview-container {
    background: #ffffff;
    border: 2px solid #d1d5db;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
  }

  .pdf-preview-header {
    background: #f8fafc;
    padding: 16px 20px;
    border-bottom: 2px solid #4f8cff;
  }

  .pdf-header-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 8px;
    flex-wrap: wrap;
    gap: 8px;
  }

  .pdf-header-title h5 {
    color: #1a1a2e;
    font-weight: 700;
    font-size: 1.1rem;
  }

  .pdf-header-meta .badge {
    font-size: 0.65rem;
    padding: 4px 12px;
  }

  .pdf-header-divider {
    height: 2px;
    background: linear-gradient(to right, #4f8cff, #e2e8f0);
    margin: 8px 0;
  }

  .pdf-header-info {
    font-size: 0.7rem;
    color: #475569;
  }

  .pdf-header-info strong {
    color: #1a1a2e;
  }

  .pdf-preview-body {
    padding: 12px 16px;
    overflow-x: auto;
  }

  .pdf-preview-table {
    font-size: 0.65rem;
    margin-bottom: 0;
    border-collapse: collapse;
    width: 100%;
  }

  .pdf-preview-table thead th {
    background: #4f8cff;
    color: #ffffff;
    font-weight: 600;
    text-align: center;
    padding: 6px 4px;
    font-size: 0.65rem;
    border: 1px solid #4f8cff;
    white-space: nowrap;
  }

  .pdf-preview-table tbody td {
    padding: 4px 4px;
    font-size: 0.65rem;
    border: 1px solid #e2e8f0;
    vertical-align: middle;
  }

  .pdf-preview-table tbody tr:hover {
    background: #f1f5f9 !important;
  }

  .pdf-preview-footer {
    background: #f8fafc;
    padding: 12px 20px;
    border-top: 2px solid #e2e8f0;
  }

  .pdf-preview-footer .row {
    margin-bottom: 6px;
  }

  .pdf-preview-footer strong {
    color: #1a1a2e;
  }

  .pdf-footer-divider {
    height: 1px;
    background: #e2e8f0;
    margin: 6px 0 8px 0;
  }

  /* Responsive adjustments for previews */
  @media (max-width: 768px) {
    .excel-preview-table {
      font-size: 0.6rem;
    }

    .excel-preview-table thead th,
    .excel-preview-table tbody td {
      padding: 3px 2px;
      font-size: 0.6rem;
    }

    .pdf-preview-table {
      font-size: 0.55rem;
    }

    .pdf-preview-table thead th,
    .pdf-preview-table tbody td {
      padding: 3px 2px;
      font-size: 0.55rem;
    }

    .pdf-preview-header {
      padding: 12px 14px;
    }

    .pdf-header-title h5 {
      font-size: 0.95rem;
    }

    .excel-preview-toolbar {
      padding: 6px 10px;
    }

    .excel-preview-toolbar .excel-preview-title {
      font-size: 0.75rem;
    }
  }

  @media (max-width: 576px) {

    .excel-preview-table thead th,
    .excel-preview-table tbody td {
      font-size: 0.5rem;
      padding: 2px 2px;
    }

    .pdf-preview-table thead th,
    .pdf-preview-table tbody td {
      font-size: 0.5rem;
      padding: 2px 2px;
    }

    .pdf-preview-body {
      padding: 8px;
    }

    .excel-preview-body {
      padding: 4px;
    }

    .pdf-preview-footer {
      padding: 8px 12px;
    }

    .pdf-preview-footer .row {
      flex-direction: column;
      text-align: center;
    }

    .pdf-preview-footer .col-6 {
      width: 100%;
      text-align: center !important;
    }
  }
</style>