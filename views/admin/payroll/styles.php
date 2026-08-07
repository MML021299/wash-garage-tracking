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

  /* Card styling */
  .card {
    border: none !important;
    border-radius: 1rem !important;
    box-shadow: 0 4px 16px rgba(0, 50, 80, 0.06) !important;
    overflow: hidden;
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

  /* Employee filter in header */
  .employee-filter-wrapper {
    display: inline-flex;
    align-items: center;
  }

  .employee-filter-wrapper .form-select-sm {
    font-size: 0.8rem;
    padding: 0.25rem 2rem 0.25rem 0.75rem;
    border-radius: 6px;
    border-color: #d1d5db;
    background-color: #fff;
    cursor: pointer;
    transition: all 0.2s ease;
    min-width: 160px;
  }

  .employee-filter-wrapper .form-select-sm:hover {
    border-color: #4f8cff;
  }

  .employee-filter-wrapper .form-select-sm:focus {
    border-color: #4f8cff;
    box-shadow: 0 0 0 3px rgba(79, 140, 255, 0.15);
  }

  /* ========== ATTENDANCE CALENDAR ========== */
  .attendance-calendar {
    position: relative;
  }

  /* Calendar grid header */
  .calendar-header {
    display: grid;
    grid-template-columns: repeat(7, 1fr);
    gap: 2px;
    margin-bottom: 2px;
  }

  .calendar-header .day-label {
    text-align: center;
    font-size: 0.7rem;
    font-weight: 600;
    color: #6b7280;
    padding: 0.4rem 0.2rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    background: #f8fafc;
    border-radius: 4px;
  }

  .calendar-header .day-label.weekend {
    color: #ef4444;
  }

  /* Calendar grid */
  .calendar-grid {
    display: grid;
    grid-template-columns: repeat(7, 1fr);
    gap: 2px;
  }

  /* Calendar day cell - now fully colored based on status */
  .calendar-day {
    aspect-ratio: 1 / 1;
    min-height: 50px;
    border-radius: 6px;
    position: relative;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    padding: 2px;
    transition: all 0.2s ease;
    border: 2px solid #e5e7eb;
    background: #ffffff;
  }

  .calendar-day:hover {
    transform: scale(1.03);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    z-index: 2;
    border-color: #4f8cff;
  }

  .calendar-day.empty {
    background: transparent;
    border: 2px solid transparent;
    cursor: default;
  }

  .calendar-day.empty:hover {
    transform: none;
    box-shadow: none;
    border-color: transparent;
  }

  /* Status-based coloring - light and subtle */
  .calendar-day.status-full-day {
    background: #e8f5e9;
    border-color: #a5d6a7;
  }

  .calendar-day.status-half-day {
    background: #fff3e0;
    border-color: #ffcc80;
  }

  .calendar-day.status-absent {
    background: #ffebee;
    border-color: #ef9a9a;
  }

  .calendar-day.status-full-day:hover {
    background: #c8e6c9;
    border-color: #66bb6a;
  }

  .calendar-day.status-half-day:hover {
    background: #ffe0b2;
    border-color: #ffa726;
  }

  .calendar-day.status-absent:hover {
    background: #ffcdd2;
    border-color: #e57373;
  }

  .calendar-day .day-number {
    font-size: 0.85rem;
    font-weight: 600;
    color: #1a1a2e;
    line-height: 1;
    position: relative;
    z-index: 1;
  }

  .calendar-day.weekend .day-number {
    color: #ef4444;
  }

  .calendar-day.today {
    border-color: #4f8cff;
    box-shadow: 0 0 0 2px rgba(79, 140, 255, 0.3);
  }

  .calendar-day.today .day-number {
    color: #4f8cff;
    font-weight: 700;
  }

  .calendar-day.today::after {
    content: '';
    position: absolute;
    bottom: 4px;
    left: 50%;
    transform: translateX(-50%);
    width: 5px;
    height: 5px;
    background: #4f8cff;
    border-radius: 50%;
  }

  /* Status dropdown for changing status */
  .calendar-day .status-dropdown {
    position: absolute;
    bottom: calc(100% + 8px);
    left: 50%;
    transform: translateX(-50%) scale(0.9);
    background: #ffffff;
    border-radius: 8px;
    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.2);
    padding: 4px;
    min-width: 90px;
    opacity: 0;
    visibility: hidden;
    transition: all 0.2s cubic-bezier(0.34, 1.56, 0.64, 1);
    z-index: 100;
    pointer-events: none;
    border: 1px solid #e5e7eb;
  }

  .calendar-day .status-dropdown.show {
    opacity: 1;
    visibility: visible;
    transform: translateX(-50%) scale(1);
    pointer-events: auto;
  }

  .calendar-day .status-dropdown .dropdown-item {
    display: flex;
    align-items: center;
    gap: 6px;
    padding: 4px 10px;
    border-radius: 4px;
    font-size: 0.7rem;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.15s ease;
    border: none;
    background: transparent;
    width: 100%;
    color: #1a1a2e;
  }

  .calendar-day .status-dropdown .dropdown-item:hover {
    background: #f3f4f6;
  }

  .calendar-day .status-dropdown .dropdown-item .dot {
    width: 10px;
    height: 10px;
    border-radius: 50%;
    flex-shrink: 0;
  }

  .calendar-day .status-dropdown .dropdown-item .dot.full-day {
    background: #22c55e;
  }

  .calendar-day .status-dropdown .dropdown-item .dot.half-day {
    background: #f59e0b;
  }

  .calendar-day .status-dropdown .dropdown-item .dot.absent {
    background: #ef4444;
  }

  .calendar-day .status-dropdown .dropdown-item.active {
    background: #f0f7ff;
    font-weight: 600;
  }

  /* Clickable area for status change */
  .calendar-day .status-click-area {
    position: absolute;
    inset: 0;
    cursor: pointer;
    border-radius: 6px;
    z-index: 0;
  }

  /* Legend */
  .calendar-legend {
    display: flex;
    gap: 1rem;
    justify-content: center;
    flex-wrap: wrap;
    margin-top: 0.75rem;
    padding-top: 0.75rem;
    border-top: 1px solid #e5e7eb;
  }

  .calendar-legend .legend-item {
    display: flex;
    align-items: center;
    gap: 4px;
    font-size: 0.65rem;
    color: #6b7280;
  }

  .calendar-legend .legend-item .dot {
    width: 12px;
    height: 12px;
    border-radius: 4px;
    flex-shrink: 0;
  }

  .calendar-legend .legend-item .dot.full-day {
    background: #a5d6a7;
    border: 1px solid #66bb6a;
  }

  .calendar-legend .legend-item .dot.half-day {
    background: #ffcc80;
    border: 1px solid #ffa726;
  }

  .calendar-legend .legend-item .dot.absent {
    background: #ef9a9a;
    border: 1px solid #e57373;
  }

  .calendar-legend .legend-item .dot.no-status {
    background: #ffffff;
    border: 1px solid #d1d5db;
  }

  /* ========== SUMMARY STATS - Compact ========== */
  .attendance-summary {
    padding-top: 0.75rem;
    border-top: 1px solid #e5e7eb;
    margin-top: 0.75rem;
  }

  .summary-item {
    text-align: center;
    padding: 0.4rem 0.3rem;
    border-radius: 6px;
    background: #f8fafc;
    transition: transform 0.2s ease;
  }

  .summary-item:hover {
    transform: translateY(-2px);
  }

  .summary-label {
    display: block;
    font-size: 0.6rem;
    color: #6b7280;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 0.3px;
  }

  .summary-count {
    display: block;
    font-size: 1.1rem;
    font-weight: 700;
    color: #1a1a2e;
  }

  .summary-full-day .summary-count {
    color: #22c55e;
  }

  .summary-half-day .summary-count {
    color: #f59e0b;
  }

  .summary-absent .summary-count {
    color: #ef4444;
  }

  .summary-total .summary-count {
    color: #4f8cff;
  }

  .summary-present .summary-count {
    color: #22c55e;
  }

  /* ========== RESPONSIVE ========== */

  /* Tablet */
  @media (max-width: 992px) {
    .card-header .d-flex {
      flex-direction: column;
      align-items: stretch !important;
      gap: 0.5rem;
    }

    .card-header .d-flex .d-flex.align-items-center {
      justify-content: space-between;
      width: 100%;
    }

    .employee-filter-wrapper {
      width: 100%;
    }

    .employee-filter-wrapper .form-select-sm {
      width: 100%;
      min-width: unset;
    }

    .calendar-day {
      min-height: 44px;
    }

    .calendar-day .day-number {
      font-size: 0.75rem;
    }
  }

  /* Mobile */
  @media (max-width: 768px) {
    .calendar-day {
      min-height: 38px;
      border-radius: 4px;
      border-width: 1.5px;
    }

    .calendar-day .day-number {
      font-size: 0.65rem;
    }

    .calendar-header .day-label {
      font-size: 0.55rem;
      padding: 0.2rem 0.1rem;
    }

    .calendar-legend .legend-item {
      font-size: 0.55rem;
    }

    .calendar-legend .legend-item .dot {
      width: 10px;
      height: 10px;
    }

    .summary-count {
      font-size: 0.95rem;
    }

    .summary-label {
      font-size: 0.55rem;
    }

    .calendar-day.today::after {
      width: 4px;
      height: 4px;
      bottom: 3px;
    }
  }

  @media (max-width: 576px) {
    .card-header .d-flex .d-flex.align-items-center {
      flex-direction: column;
      align-items: stretch !important;
      gap: 0.5rem;
    }

    .card-header .d-flex .d-flex.align-items-center h5 {
      text-align: center;
    }
  }

  /* Small mobile */
  @media (max-width: 480px) {
    .calendar-day {
      min-height: 32px;
      border-radius: 3px;
      padding: 2px;
      border-width: 1.5px;
    }

    .calendar-day .day-number {
      font-size: 0.55rem;
    }

    .calendar-header .day-label {
      font-size: 0.45rem;
      padding: 0.15rem 0.05rem;
    }

    .calendar-grid {
      gap: 1.5px;
    }

    .calendar-header {
      gap: 1.5px;
    }

    .summary-item {
      padding: 0.3rem 0.2rem;
    }

    .summary-count {
      font-size: 0.85rem;
    }

    .summary-label {
      font-size: 0.5rem;
    }

    .calendar-day.today::after {
      width: 3px;
      height: 3px;
      bottom: 2px;
    }

    .calendar-legend .legend-item .dot {
      width: 8px;
      height: 8px;
    }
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

  /* Modal styles */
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

  /* ========== PAYROLL TABLE STYLES ========== */

  .payroll-table {
    font-size: 0.85rem;
  }

  .payroll-table thead th {
    background: #f8f9fa;
    color: #495057;
    font-weight: 600;
    border-bottom: 2px solid #dee2e6;
    padding: 0.6rem 0.4rem;
    white-space: nowrap;
    text-align: center;
    font-size: 0.75rem;
  }

  .payroll-table tbody td {
    padding: 0.5rem 0.3rem;
    vertical-align: middle;
    text-align: center;
    font-size: 0.85rem;
  }

  .payroll-table tbody tr:hover {
    background: #f8f9fa;
  }

  .payroll-table .employee-name {
    font-weight: 600;
    color: #1a1a2e;
    text-align: left !important;
    padding-left: 0.75rem !important;
  }

  .payroll-table .present-count {
    color: #22c55e;
    font-weight: 600;
  }

  .payroll-table .half-day-count {
    color: #f59e0b;
    font-weight: 600;
  }

  .payroll-table .absent-count {
    color: #ef4444;
    font-weight: 600;
  }

  .payroll-table .week-amount {
    font-weight: 500;
    color: #1a1a2e;
  }

  .payroll-table .week-amount.has-amount {
    color: #0d6efd;
  }

  .payroll-table .total-amount {
    font-weight: 700;
    font-size: 0.95rem;
  }

  .payroll-table .total-amount .text-primary {
    color: #0d6efd !important;
  }

  .payroll-table tfoot td {
    font-weight: 600;
    padding: 0.6rem 0.3rem;
    background: #f8f9fa;
    border-top: 2px solid #dee2e6;
  }

  .payroll-table tfoot .week-total {
    color: #0d6efd;
    font-weight: 700;
  }

  .payroll-table tfoot .grand-total {
    font-size: 1rem;
  }

  .payroll-table tfoot .grand-total .text-success {
    color: #198754 !important;
  }

  /* Week column header styling */
  .payroll-table .week-column {
    background: #f8faff;
    font-size: 0.7rem;
    min-width: 90px;
  }

  .payroll-table .total-column {
    background: #e8f0fe;
    min-width: 100px;
  }

  /* ========== DAILY SALES REFERENCE ========== */

  .daily-sales-reference {
    border-top: 1px solid #e5e7eb;
    padding-top: 0.75rem;
  }

  .daily-sales-reference .btn-link {
    color: #4f8cff;
    font-size: 0.85rem;
  }

  .daily-sales-reference .btn-link:hover {
    color: #3b6fd4;
  }

  .daily-sales-reference .btn-link .bi-chevron-right {
    transition: transform 0.3s ease;
  }

  .daily-sales-reference .btn-link[aria-expanded="true"] .bi-chevron-right {
    transform: rotate(90deg);
  }

  .daily-sales-table {
    font-size: 0.75rem;
  }

  .daily-sales-table thead th {
    background: #f8f9fa;
    font-weight: 600;
    font-size: 0.65rem;
    padding: 0.3rem 0.2rem;
    text-align: center;
    border-bottom: 2px solid #dee2e6;
  }

  .daily-sales-table tbody td {
    padding: 0.25rem 0.2rem;
    vertical-align: middle;
    font-size: 0.7rem;
  }

  .daily-sales-table .weekend-row {
    background: #fafafa;
  }

  .daily-sales-table .weekend-row td {
    color: #6b7280;
  }

  /* ========== RESPONSIVE PAYROLL TABLE ========== */

  @media (max-width: 992px) {
    .payroll-table {
      font-size: 0.75rem;
    }

    .payroll-table thead th,
    .payroll-table tbody td {
      padding: 0.3rem 0.2rem;
    }

    .payroll-table .week-column {
      min-width: 70px;
      font-size: 0.6rem;
    }

    .payroll-table .total-column {
      min-width: 80px;
    }
  }

  @media (max-width: 768px) {
    .payroll-table {
      font-size: 0.7rem;
    }

    .payroll-table thead th,
    .payroll-table tbody td {
      padding: 0.2rem 0.15rem;
    }

    .payroll-table .employee-name {
      font-size: 0.75rem;
    }

    .payroll-table .week-column {
      min-width: 55px;
      font-size: 0.5rem;
    }

    .payroll-table .total-column {
      min-width: 65px;
    }

    .daily-sales-table {
      font-size: 0.6rem;
    }

    .daily-sales-table thead th,
    .daily-sales-table tbody td {
      padding: 0.15rem 0.1rem;
      font-size: 0.55rem;
    }
  }

  @media (max-width: 576px) {
    .payroll-table {
      font-size: 0.6rem;
    }

    .payroll-table thead th,
    .payroll-table tbody td {
      padding: 0.15rem 0.1rem;
    }

    .payroll-table .week-column {
      min-width: 40px;
      font-size: 0.45rem;
    }

    .payroll-table .total-column {
      min-width: 50px;
    }

    .payroll-table .employee-name {
      font-size: 0.65rem;
    }

    .daily-sales-table {
      font-size: 0.5rem;
    }

    .daily-sales-table thead th,
    .daily-sales-table tbody td {
      padding: 0.1rem 0.05rem;
      font-size: 0.45rem;
    }
  }

  /* Payroll summary card spacing */
  .card-body .payroll-container {
    margin-top: 0;
  }

  /* Total payroll badge */
  #payrollMonthDisplay {
    font-size: 0.8rem;
    padding: 0.3rem 0.8rem;
  }

  /* Smooth transitions for payroll updates */
  .payroll-table tbody tr {
    transition: background-color 0.2s ease;
  }

  .payroll-table .week-amount {
    transition: color 0.3s ease;
  }

  /* Payroll loading state */
  .payroll-table.loading {
    opacity: 0.6;
    transition: opacity 0.3s ease;
  }

  /* ========== WEEKLY PAYROLL STYLES ========== */

  /* Week filter styling */
  #weekFilter {
    min-width: 200px;
    font-size: 0.8rem;
    padding: 0.3rem 2rem 0.3rem 0.75rem;
    border-radius: 6px;
    border-color: #d1d5db;
    background-color: #fff;
    cursor: pointer;
    transition: all 0.2s ease;
  }

  #weekFilter:hover {
    border-color: #4f8cff;
  }

  #weekFilter:focus {
    border-color: #4f8cff;
    box-shadow: 0 0 0 3px rgba(79, 140, 255, 0.15);
  }

  /* Payroll table - updated for weekly view */
  .payroll-table {
    font-size: 0.85rem;
  }

  .payroll-table thead th {
    background: #f8f9fa;
    color: #495057;
    font-weight: 600;
    border-bottom: 2px solid #dee2e6;
    padding: 0.6rem 0.4rem;
    white-space: nowrap;
    text-align: center;
    font-size: 0.75rem;
  }

  .payroll-table tbody td {
    padding: 0.5rem 0.3rem;
    vertical-align: middle;
    text-align: center;
    font-size: 0.85rem;
  }

  .payroll-table tbody tr:hover {
    background: #f8f9fa;
  }

  .payroll-table .employee-name {
    font-weight: 600;
    color: #1a1a2e;
    text-align: left !important;
    padding-left: 0.75rem !important;
  }

  .payroll-table .present-count {
    color: #22c55e;
    font-weight: 600;
  }

  .payroll-table .half-day-count {
    color: #f59e0b;
    font-weight: 600;
  }

  .payroll-table .absent-count {
    color: #ef4444;
    font-weight: 600;
  }

  .payroll-table .total-amount {
    font-weight: 700;
    font-size: 0.95rem;
  }

  .payroll-table .total-amount .text-primary {
    color: #0d6efd !important;
  }

  .payroll-table .week-column {
    background: #f8faff;
    font-size: 0.7rem;
    min-width: 120px;
  }

  .payroll-table .total-column {
    background: #e8f0fe;
    min-width: 120px;
  }

  .payroll-table tfoot td {
    font-weight: 600;
    padding: 0.6rem 0.3rem;
    background: #f8f9fa;
    border-top: 2px solid #dee2e6;
  }

  .payroll-table tfoot .grand-total {
    font-size: 1rem;
  }

  .payroll-table tfoot .grand-total .text-success {
    color: #198754 !important;
  }

  /* Weekly breakdown table */
  .weekly-breakdown-table {
    font-size: 0.75rem;
  }

  .weekly-breakdown-table thead th {
    background: #f8f9fa;
    font-weight: 600;
    font-size: 0.65rem;
    padding: 0.3rem 0.2rem;
    text-align: center;
    border-bottom: 2px solid #dee2e6;
  }

  .weekly-breakdown-table tbody td {
    padding: 0.25rem 0.2rem;
    vertical-align: middle;
    font-size: 0.7rem;
  }

  .weekly-breakdown-table .employee-name {
    font-weight: 600;
    color: #1a1a2e;
    text-align: left !important;
    padding-left: 0.5rem !important;
  }

  .weekly-breakdown-table .total-amount {
    font-weight: 700;
  }

  .weekly-breakdown-table .grand-total {
    font-size: 0.85rem;
  }

  .weekly-breakdown-table .grand-total .text-success {
    color: #198754 !important;
  }

  .weekly-breakdown-table tfoot td {
    font-weight: 600;
    padding: 0.4rem 0.2rem;
    background: #f8f9fa;
    border-top: 2px solid #dee2e6;
  }

  /* Daily sales table - updated */
  .daily-sales-table .no-attendance-row {
    opacity: 0.5;
  }

  /* Responsive */
  @media (max-width: 992px) {
    .payroll-table {
      font-size: 0.75rem;
    }

    .payroll-table thead th,
    .payroll-table tbody td {
      padding: 0.3rem 0.2rem;
    }

    .payroll-table .week-column {
      min-width: 90px;
      font-size: 0.6rem;
    }

    .payroll-table .total-column {
      min-width: 90px;
    }

    #weekFilter {
      min-width: 160px;
      font-size: 0.75rem;
    }
  }

  @media (max-width: 768px) {
    .payroll-table {
      font-size: 0.7rem;
    }

    .payroll-table thead th,
    .payroll-table tbody td {
      padding: 0.2rem 0.15rem;
    }

    .payroll-table .employee-name {
      font-size: 0.75rem;
    }

    .payroll-table .week-column {
      min-width: 70px;
      font-size: 0.5rem;
    }

    .payroll-table .total-column {
      min-width: 70px;
    }

    .weekly-breakdown-table {
      font-size: 0.6rem;
    }

    .weekly-breakdown-table thead th,
    .weekly-breakdown-table tbody td {
      padding: 0.15rem 0.1rem;
      font-size: 0.55rem;
    }

    #weekFilter {
      min-width: 130px;
      font-size: 0.7rem;
    }
  }

  @media (max-width: 576px) {
    .payroll-table {
      font-size: 0.6rem;
    }

    .payroll-table thead th,
    .payroll-table tbody td {
      padding: 0.15rem 0.1rem;
    }

    .payroll-table .week-column {
      min-width: 50px;
      font-size: 0.45rem;
    }

    .payroll-table .total-column {
      min-width: 55px;
    }

    .payroll-table .employee-name {
      font-size: 0.65rem;
    }

    .weekly-breakdown-table {
      font-size: 0.5rem;
    }

    .weekly-breakdown-table thead th,
    .weekly-breakdown-table tbody td {
      padding: 0.1rem 0.05rem;
      font-size: 0.45rem;
    }

    #weekFilter {
      min-width: 100px;
      font-size: 0.65rem;
      padding: 0.2rem 1.5rem 0.2rem 0.5rem;
    }
  }

  /* Collapsible toggle icons */
  #weeklyBreakdownToggleIcon,
  #dailySalesToggleIcon {
    transition: transform 0.3s ease;
  }

  [aria-expanded="true"] #weeklyBreakdownToggleIcon,
  [aria-expanded="true"] #dailySalesToggleIcon {
    transform: rotate(90deg);
  }
</style>