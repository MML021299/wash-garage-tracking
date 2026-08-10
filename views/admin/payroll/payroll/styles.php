<style>
  /* ========== PAYROLL TABLE STYLES ========== */

  /* Payroll Container */
  .payroll-container {
    position: relative;
    overflow: hidden;
  }

  .payroll-container .table-responsive {
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
    margin: 0 -0.5rem;
    padding: 0 0.5rem;
  }

  .payroll-container .table-responsive::-webkit-scrollbar {
    height: 4px;
  }

  .payroll-container .table-responsive::-webkit-scrollbar-track {
    background: #f1f5f9;
    border-radius: 4px;
  }

  .payroll-container .table-responsive::-webkit-scrollbar-thumb {
    background: #4f8cff;
    border-radius: 4px;
  }

  /* Payroll Table */
  .payroll-table {
    font-size: 0.85rem;
    margin-bottom: 0;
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

  /* Payroll Filter Wrapper - Scoped */
  .payroll-filter-wrapper {
    gap: 0.75rem !important;
  }

  .payroll-filter-wrapper .payroll-info-wrapper {
    flex-shrink: 0;
  }

  .payroll-filter-wrapper .payroll-date-wrapper {
    gap: 0.5rem !important;
    flex-wrap: wrap;
  }

  /* Date inputs - scoped to payroll */
  .payroll-filter-wrapper #payrollDateFrom,
  .payroll-filter-wrapper #payrollDateTo {
    font-size: 0.8rem;
    padding: 0.3rem 0.75rem;
    border-radius: 6px;
    border-color: #d1d5db;
    background-color: #fff;
    transition: all 0.2s ease;
    min-width: 150px;
    height: 38px;
  }

  .payroll-filter-wrapper #payrollDateFrom:hover,
  .payroll-filter-wrapper #payrollDateTo:hover {
    border-color: #4f8cff;
  }

  .payroll-filter-wrapper #payrollDateFrom:focus,
  .payroll-filter-wrapper #payrollDateTo:focus {
    border-color: #4f8cff;
    box-shadow: 0 0 0 3px rgba(79, 140, 255, 0.15);
  }

  .payroll-filter-wrapper .date-input-wrapper {
    gap: 0.25rem !important;
  }

  .payroll-filter-wrapper .date-input-wrapper label {
    font-size: 0.75rem;
    margin-bottom: 0 !important;
    white-space: nowrap;
  }

  .payroll-filter-wrapper .btn-wrapper {
    gap: 0.25rem !important;
  }

  /* Empty state - scoped */
  .payroll-empty-state .fs-1 {
    font-size: 3rem !important;
  }

  .payroll-empty-state .text-muted {
    font-size: 0.9rem;
  }

  .payroll-empty-state .small {
    font-size: 0.8rem;
  }

  /* ========== RESPONSIVE ========== */
  @media (max-width: 992px) {
    .payroll-table {
      font-size: 0.75rem;
    }

    .payroll-table thead th,
    .payroll-table tbody td {
      padding: 0.3rem 0.2rem;
    }

    .payroll-table .total-column {
      min-width: 90px;
    }

    .payroll-filter-wrapper #payrollDateFrom,
    .payroll-filter-wrapper #payrollDateTo {
      min-width: 120px;
      font-size: 0.75rem;
    }
  }

  @media (max-width: 768px) {
    .payroll-table {
      font-size: 0.7rem;
      min-width: 500px;
    }

    .payroll-table thead th {
      padding: 0.4rem 0.3rem;
      font-size: 0.65rem;
      white-space: nowrap;
    }

    .payroll-table tbody td {
      padding: 0.35rem 0.25rem;
      font-size: 0.7rem;
    }

    .payroll-table .employee-name {
      font-size: 0.75rem;
      padding-left: 0.5rem !important;
      min-width: 80px;
    }

    .payroll-table .total-column {
      min-width: 80px;
    }

    .payroll-table .present-count,
    .payroll-table .half-day-count,
    .payroll-table .absent-count {
      min-width: 40px;
    }

    .payroll-table .total-amount {
      font-size: 0.8rem;
    }

    .payroll-table tfoot td {
      padding: 0.4rem 0.25rem;
      font-size: 0.7rem;
    }

    .payroll-table tfoot .grand-total {
      font-size: 0.85rem;
    }
  }

  @media (max-width: 576px) {
    /* Payroll filter - stack vertically */
    .payroll-filter-wrapper {
      flex-direction: column !important;
      align-items: stretch !important;
      gap: 0.75rem !important;
    }

    .payroll-filter-wrapper .payroll-info-wrapper {
      justify-content: center;
      width: 100%;
    }

    .payroll-filter-wrapper .payroll-info-wrapper .text-muted {
      font-size: 0.7rem !important;
      text-align: center;
    }

    .payroll-filter-wrapper .payroll-date-wrapper {
      flex-direction: column !important;
      align-items: stretch !important;
      gap: 0.5rem !important;
      width: 100%;
    }

    .payroll-filter-wrapper .date-input-wrapper {
      flex-direction: column !important;
      align-items: stretch !important;
      gap: 0.25rem !important;
      width: 100%;
    }

    .payroll-filter-wrapper .date-input-wrapper label {
      font-size: 0.7rem;
    }

    .payroll-filter-wrapper #payrollDateFrom,
    .payroll-filter-wrapper #payrollDateTo {
      min-width: 100% !important;
      width: 100% !important;
      font-size: 0.75rem;
      padding: 0.35rem 0.6rem;
      height: 38px;
    }

    .payroll-filter-wrapper .btn-wrapper {
      flex-direction: row !important;
      gap: 0.5rem !important;
      width: 100%;
    }

    .payroll-filter-wrapper .btn-wrapper .btn-sm {
      flex: 1;
      min-width: 60px;
      padding: 0.35rem 0.5rem;
      font-size: 0.7rem;
      height: 38px;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .payroll-table {
      font-size: 0.6rem;
      min-width: 420px;
    }

    .payroll-table thead th {
      padding: 0.3rem 0.2rem;
      font-size: 0.55rem;
    }

    .payroll-table tbody td {
      padding: 0.3rem 0.15rem;
      font-size: 0.6rem;
    }

    .payroll-table .employee-name {
      font-size: 0.65rem;
      padding-left: 0.3rem !important;
      min-width: 60px;
    }

    .payroll-table .total-column {
      min-width: 60px;
    }

    .payroll-table .present-count,
    .payroll-table .half-day-count,
    .payroll-table .absent-count {
      min-width: 30px;
      font-size: 0.6rem;
    }

    .payroll-table .total-amount {
      font-size: 0.7rem;
    }

    .payroll-table .total-amount strong {
      font-size: 0.7rem;
    }

    .payroll-table tfoot td {
      padding: 0.3rem 0.15rem;
      font-size: 0.6rem;
    }

    .payroll-table tfoot .grand-total {
      font-size: 0.75rem;
    }

    .payroll-table tfoot .grand-total strong {
      font-size: 0.75rem;
    }

    /* Empty state */
    .payroll-empty-state .fs-1 {
      font-size: 2.5rem !important;
    }

    .payroll-empty-state .text-muted {
      font-size: 0.8rem !important;
    }

    .payroll-empty-state .small {
      font-size: 0.7rem !important;
    }
  }

  @media (max-width: 400px) {
    .payroll-table {
      font-size: 0.55rem;
      min-width: 350px;
    }

    .payroll-table thead th {
      padding: 0.25rem 0.15rem;
      font-size: 0.5rem;
    }

    .payroll-table tbody td {
      padding: 0.25rem 0.1rem;
      font-size: 0.55rem;
    }

    .payroll-table .employee-name {
      font-size: 0.6rem;
      min-width: 50px;
    }

    .payroll-table .total-column {
      min-width: 50px;
    }

    .payroll-table .present-count,
    .payroll-table .half-day-count,
    .payroll-table .absent-count {
      min-width: 25px;
      font-size: 0.55rem;
    }

    .payroll-table .total-amount {
      font-size: 0.6rem;
    }

    .payroll-table .total-amount strong {
      font-size: 0.6rem;
    }

    .payroll-table tfoot .grand-total {
      font-size: 0.65rem;
    }

    .payroll-table tfoot .grand-total strong {
      font-size: 0.65rem;
    }

    .payroll-filter-wrapper #payrollDateFrom,
    .payroll-filter-wrapper #payrollDateTo {
      font-size: 0.65rem;
      padding: 0.25rem 0.4rem;
      height: 34px;
    }

    .payroll-filter-wrapper .btn-wrapper .btn-sm {
      font-size: 0.6rem;
      padding: 0.25rem 0.4rem;
      height: 34px;
      min-width: 50px;
    }
  }

  /* Touch-friendly improvements - scoped */
  @media (hover: none) and (max-width: 768px) {
    .payroll-table tbody tr {
      cursor: default;
    }

    .payroll-table tbody tr:active {
      background: #f1f5f9;
    }

    .payroll-filter-wrapper #payrollDateFrom,
    .payroll-filter-wrapper #payrollDateTo {
      font-size: 16px !important;
      /* Prevents zoom on iOS */
      min-height: 44px;
    }

    .payroll-filter-wrapper .btn-wrapper .btn-sm {
      min-height: 44px;
      min-width: 60px;
    }
  }

  /* Landscape phone optimization - scoped */
  @media (max-width: 768px) and (orientation: landscape) {
    .payroll-table {
      font-size: 0.65rem;
      min-width: 480px;
    }

    .payroll-table thead th {
      padding: 0.3rem 0.2rem;
      font-size: 0.6rem;
    }

    .payroll-table tbody td {
      padding: 0.25rem 0.15rem;
      font-size: 0.65rem;
    }

    .payroll-filter-wrapper #payrollDateFrom,
    .payroll-filter-wrapper #payrollDateTo {
      min-width: 120px !important;
      width: auto !important;
    }

    .payroll-filter-wrapper .payroll-date-wrapper {
      flex-direction: row !important;
      flex-wrap: wrap !important;
    }

    .payroll-filter-wrapper .date-input-wrapper {
      flex-direction: row !important;
      flex-wrap: wrap !important;
    }

    .payroll-filter-wrapper .btn-wrapper {
      flex: 0 1 auto;
    }
  }

  /* Print styles - scoped */
  @media print {
    .payroll-container .table-responsive {
      overflow: visible !important;
    }

    .payroll-table {
      font-size: 8pt !important;
    }

    .payroll-table thead th {
      background: #f0f0f0 !important;
      color: #000 !important;
    }

    .payroll-table tbody tr:nth-child(even) {
      background: #f9f9f9 !important;
    }
  }
</style>