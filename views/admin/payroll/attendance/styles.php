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
  @media (max-width: 992px) {
    .calendar-day {
      min-height: 44px;
    }

    .calendar-day .day-number {
      font-size: 0.75rem;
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
</style>