<style>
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

  /* ========== RESPONSIVE ========== */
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

    #weekFilter {
      min-width: 130px;
      font-size: 0.7rem;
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
      flex-wrap: wrap;
    }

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

    #weekFilter {
      min-width: 100px;
      font-size: 0.65rem;
      padding: 0.2rem 1.5rem 0.2rem 0.5rem;
    }
  }
</style>