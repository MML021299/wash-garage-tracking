<style>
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

  .calendar-day:active {
    transform: scale(0.95);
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
    pointer-events: none;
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

  /* Clickable area for opening modal - covers the entire day */
  .calendar-day .status-click-area {
    position: absolute;
    inset: 0;
    cursor: pointer;
    border-radius: 6px;
    z-index: 2;
  }

  /* Ensure the day number is clickable */
  .calendar-day .day-number {
    pointer-events: none;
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

  /* ========== ATTENDANCE STATUS MODAL ========== */
  /* Modal is now a direct child of body for proper positioning */
  #attendanceStatusModal .modal-content {
    border: none;
    border-radius: 1rem;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
    transform: scale(0.95) translateY(20px);
    opacity: 0;
    transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
  }

  #attendanceStatusModal.show .modal-content {
    transform: scale(1) translateY(0);
    opacity: 1;
  }

  #attendanceStatusModal .modal-header {
    background: linear-gradient(135deg, #f0f7fe 0%, #e3eef9 100%);
    border-radius: 1rem 1rem 0 0;
    border-bottom: 1px solid rgba(90, 169, 230, 0.15);
    padding: 1.2rem 1.5rem;
    transform: translateY(-10px);
    opacity: 0;
    transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1) 0.1s;
  }

  #attendanceStatusModal.show .modal-header {
    transform: translateY(0);
    opacity: 1;
  }

  #attendanceStatusModal .modal-body {
    padding: 1.5rem;
    transform: translateY(10px);
    opacity: 0;
    transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1) 0.15s;
  }

  #attendanceStatusModal.show .modal-body {
    transform: translateY(0);
    opacity: 1;
  }

  #attendanceStatusModal .modal-footer {
    border-top: 1px solid rgba(90, 169, 230, 0.15);
    padding: 0.75rem 1.5rem;
    transform: translateY(10px);
    opacity: 0;
    transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1) 0.2s;
  }

  #attendanceStatusModal.show .modal-footer {
    transform: translateY(0);
    opacity: 1;
  }

  /* Ensure modal is centered on the page, not just the calendar */
  #attendanceStatusModal .modal-dialog {
    display: flex;
    align-items: center;
    min-height: calc(100% - 1rem);
    margin: 0.5rem auto;
    max-width: 380px;
    /* Limit max width */
  }

  #attendanceStatusModal .modal-dialog-centered {
    display: flex;
    align-items: center;
    min-height: calc(100% - 1rem);
  }

  /* Mobile size reduction */
  @media (max-width: 576px) {
    #attendanceStatusModal .modal-dialog {
      max-width: 320px;
      margin: 0.25rem auto;
    }

    #attendanceStatusModal .modal-header {
      padding: 0.8rem 1rem;
    }

    #attendanceStatusModal .modal-header h5 {
      font-size: 0.95rem;
    }

    #attendanceStatusModal .modal-body {
      padding: 0.8rem 1rem;
    }

    #attendanceStatusModal .modal-footer {
      padding: 0.5rem 1rem;
    }

    .status-option-btn {
      padding: 0.5rem 0.7rem;
      font-size: 0.8rem;
    }

    .status-option-btn .status-option-dot {
      width: 12px;
      height: 12px;
    }

    .attendance-date-display h6 {
      font-size: 0.85rem;
    }

    .attendance-date-display {
      padding: 0.4rem 0.8rem;
    }

    .attendance-date-display .text-muted {
      font-size: 0.6rem;
    }

    .attendance-status-options {
      gap: 0.4rem;
    }
  }

  @media (max-width: 400px) {
    #attendanceStatusModal .modal-dialog {
      max-width: 280px;
      margin: 0.15rem auto;
    }

    #attendanceStatusModal .modal-header {
      padding: 0.6rem 0.8rem;
    }

    #attendanceStatusModal .modal-header h5 {
      font-size: 0.85rem;
    }

    #attendanceStatusModal .modal-body {
      padding: 0.6rem 0.8rem;
    }

    #attendanceStatusModal .modal-footer {
      padding: 0.4rem 0.8rem;
    }

    .status-option-btn {
      padding: 0.4rem 0.6rem;
      font-size: 0.75rem;
      gap: 0.5rem;
    }

    .status-option-btn .status-option-dot {
      width: 10px;
      height: 10px;
    }

    .attendance-date-display h6 {
      font-size: 0.8rem;
    }

    .attendance-date-display {
      padding: 0.3rem 0.6rem;
    }

    .attendance-date-display .text-muted {
      font-size: 0.55rem;
    }

    .attendance-status-options {
      gap: 0.3rem;
    }
  }

  /* Date display in modal */
  .attendance-date-display {
    padding: 0.5rem 1rem;
    background: #f8fafc;
    border-radius: 8px;
    border: 1px solid #e5e7eb;
  }

  .attendance-date-display .text-muted {
    font-size: 0.65rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
  }

  .attendance-date-display h6 {
    color: #1a1a2e;
    font-weight: 600;
    margin-top: 2px;
  }

  /* Status option buttons */
  .attendance-status-options {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
    margin-top: 0.5rem;
  }

  .status-option-btn {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.7rem 1rem;
    border: 2px solid #e5e7eb;
    border-radius: 8px;
    background: #ffffff;
    cursor: pointer;
    transition: all 0.2s ease;
    width: 100%;
    font-size: 0.9rem;
    font-weight: 500;
    color: #1a1a2e;
    position: relative;
  }

  .status-option-btn:hover {
    border-color: #4f8cff;
    background: #f8faff;
    transform: translateX(4px);
  }

  .status-option-btn:active {
    transform: scale(0.98);
  }

  .status-option-btn.active {
    border-color: #4f8cff;
    background: #f0f7ff;
    box-shadow: 0 0 0 3px rgba(79, 140, 255, 0.15);
  }

  .status-option-btn .status-option-dot {
    width: 16px;
    height: 16px;
    border-radius: 50%;
    flex-shrink: 0;
    border: 2px solid transparent;
  }

  .status-option-btn .status-option-dot.full-day {
    background: #22c55e;
    border-color: #16a34a;
  }

  .status-option-btn .status-option-dot.half-day {
    background: #f59e0b;
    border-color: #d97706;
  }

  .status-option-btn .status-option-dot.absent {
    background: #ef4444;
    border-color: #dc2626;
  }

  .status-option-btn .status-option-label {
    flex: 1;
    text-align: left;
  }

  .status-option-btn .status-option-check {
    opacity: 0;
    transition: all 0.2s ease;
    color: #4f8cff;
    font-size: 1.1rem;
  }

  .status-option-btn.active .status-option-check {
    opacity: 1;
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
  @media (max-width: 992px) {
    .calendar-day {
      min-height: 44px;
    }

    .calendar-day .day-number {
      font-size: 0.75rem;
    }

    .status-option-btn {
      padding: 0.6rem 0.8rem;
      font-size: 0.85rem;
    }
  }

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
    .d-flex.justify-content-between.align-items-center.flex-wrap {
      flex-direction: column;
      align-items: stretch !important;
      gap: 0.5rem;
    }

    .d-flex.justify-content-between.align-items-center.flex-wrap .d-flex {
      justify-content: center;
    }

    .employee-filter-wrapper .form-select-sm {
      width: 100%;
    }
  }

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

  /* Touch-friendly improvements */
  @media (hover: none) {
    .calendar-day:hover {
      transform: none;
    }

    .calendar-day:active {
      transform: scale(0.92);
    }

    .status-option-btn:hover {
      transform: none;
    }

    .status-option-btn:active {
      transform: scale(0.95);
    }
  }

  /* Backdrop animation - ensure modal is above everything */
  .modal-backdrop {
    opacity: 0;
    transition: opacity 0.3s ease;
    z-index: 1040 !important;
  }

  .modal-backdrop.show {
    opacity: 0.5;
  }

  /* Ensure modal has proper z-index */
  #attendanceStatusModal {
    z-index: 1050 !important;
  }

  #attendanceStatusModal .modal-dialog {
    z-index: 1051 !important;
  }

  /* Focus styles for accessibility */
  .status-option-btn:focus-visible {
    outline: 2px solid #4f8cff;
    outline-offset: 2px;
  }
</style>