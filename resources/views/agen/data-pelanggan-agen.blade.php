@extends('layouts.contentNavbarLayout')
@section('title', 'Data Pelanggan Agen')

@section('page-style')
  <style>
    :root {
      --dp-bg-card: #ffffff;
      --dp-bg-subtle: #f8fafc;
      --dp-border: #e2e8f0;
      --dp-border-strong: #cbd5e1;
      --dp-text-primary: #0f172a;
      --dp-text-secondary: #334155;
      --dp-text-muted: #475569;
      --dp-accent: #4338ca;
      --dp-accent-hover: #3730a3;
      --dp-accent-soft: #eef2ff;
      --dp-success-bg: #ecfdf5;
      --dp-success-border: #a7f3d0;
      --dp-success-text: #047857;
      --dp-warn-bg: #fffbeb;
      --dp-warn-border: #fde68a;
      --dp-warn-text: #92400e;
      --dp-danger-bg: #fff1f2;
      --dp-danger-border: #fecdd3;
      --dp-danger-text: #be123c;
      --dp-radius-lg: 16px;
      --dp-radius-md: 12px;
      --dp-radius-sm: 8px;
      --dp-shadow-sm: 0 1px 2px rgba(15, 23, 42, 0.04), 0 1px 3px rgba(15, 23, 42, 0.03);
    }

    .dp-page {
      display: flex;
      flex-direction: column;
      gap: 1.25rem;
      color: var(--dp-text-primary);
    }

    .dp-tabular {
      font-variant-numeric: tabular-nums;
    }

    .dp-mono {
      font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
      font-variant-numeric: tabular-nums;
    }

    /* Header Card */
    .dp-header-card {
      background: var(--dp-bg-card);
      border: 1px solid var(--dp-border);
      border-radius: var(--dp-radius-lg);
      padding: 1.25rem 1.5rem;
      box-shadow: var(--dp-shadow-sm);
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 1rem;
    }

    .dp-header-main {
      display: flex;
      align-items: flex-start;
      gap: 0.9rem;
      min-width: 0;
    }

    .dp-header-icon {
      width: 44px;
      height: 44px;
      border-radius: var(--dp-radius-md);
      background: var(--dp-accent-soft);
      color: var(--dp-accent);
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 1.35rem;
      flex-shrink: 0;
    }

    .dp-breadcrumb {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 0.35rem;
      list-style: none;
      margin: 0 0 0.25rem;
      padding: 0;
      font-size: 0.74rem;
      color: var(--dp-text-muted);
    }

    .dp-breadcrumb a {
      color: var(--dp-text-muted);
      text-decoration: none;
      font-weight: 500;
    }

    .dp-breadcrumb a:hover {
      color: var(--dp-accent);
    }

    .dp-breadcrumb-sep {
      color: #94a3b8;
    }

    .dp-page-title {
      font-size: 1.3rem;
      font-weight: 800;
      letter-spacing: -0.02em;
      color: var(--dp-text-primary);
      margin: 0;
      line-height: 1.25;
    }

    .dp-page-subtitle {
      font-size: 0.84rem;
      color: var(--dp-text-muted);
      margin: 0.25rem 0 0;
      line-height: 1.45;
    }

    /* Unified Button System */
    .dp-btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 0.4rem;
      min-height: 36px;
      padding: 0.45rem 0.9rem;
      border-radius: 10px;
      font-size: 0.8125rem;
      font-weight: 600;
      line-height: 1.2;
      text-decoration: none;
      cursor: pointer;
      border: 1px solid transparent;
      white-space: nowrap;
      transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
    }

    .dp-btn:focus-visible {
      outline: 3px solid var(--dp-accent);
      outline-offset: 2px;
    }

    .dp-btn:disabled {
      opacity: 0.55;
      cursor: not-allowed;
    }

    .dp-btn--primary {
      background: var(--dp-accent);
      border-color: var(--dp-accent);
      color: #ffffff;
    }

    .dp-btn--primary:hover:not(:disabled) {
      background: var(--dp-accent-hover);
      border-color: var(--dp-accent-hover);
      color: #ffffff;
    }

    .dp-btn--secondary {
      background: #ffffff;
      border-color: var(--dp-border-strong);
      color: var(--dp-text-secondary);
    }

    .dp-btn--secondary:hover:not(:disabled) {
      background: var(--dp-bg-subtle);
      color: var(--dp-text-primary);
    }

    .dp-btn--sm {
      min-height: 32px;
      padding: 0.35rem 0.7rem;
      font-size: 0.76rem;
      border-radius: 8px;
    }

    /* 3 Symmetrical KPI Cards */
    .dp-kpi-grid {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 1rem;
    }

    @media (max-width: 991.98px) {
      .dp-kpi-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
      }
    }

    @media (max-width: 575.98px) {
      .dp-kpi-grid {
        grid-template-columns: 1fr;
      }
    }

    .dp-kpi-card {
      background: var(--dp-bg-card);
      border: 1px solid var(--dp-border);
      border-radius: var(--dp-radius-lg);
      padding: 1.05rem 1.2rem;
      box-shadow: var(--dp-shadow-sm);
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      gap: 0.65rem;
      min-height: 128px;
    }

    .dp-kpi-top {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 0.5rem;
    }

    .dp-kpi-label {
      font-size: 0.72rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.05em;
      color: var(--dp-text-muted);
    }

    .dp-kpi-icon {
      width: 34px;
      height: 34px;
      border-radius: 10px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 1.1rem;
      flex-shrink: 0;
    }

    .dp-kpi-icon--emerald {
      background: var(--dp-success-bg);
      color: var(--dp-success-text);
    }

    .dp-kpi-icon--rose {
      background: var(--dp-danger-bg);
      color: var(--dp-danger-text);
    }

    .dp-kpi-icon--indigo {
      background: var(--dp-accent-soft);
      color: var(--dp-accent);
    }

    .dp-kpi-value {
      font-size: 1.38rem;
      font-weight: 800;
      letter-spacing: -0.02em;
      color: var(--dp-text-primary);
      line-height: 1.2;
      margin: 0;
    }

    .dp-kpi-meta {
      font-size: 0.75rem;
      color: var(--dp-text-muted);
      line-height: 1.35;
      margin-top: 0.25rem;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 0.5rem;
    }

    .dp-kpi-progress {
      height: 5px;
      border-radius: 999px;
      background: #f1f5f9;
      margin-top: 0.5rem;
      overflow: hidden;
    }

    /* Main Workspace Surface */
    .dp-surface-card {
      background: var(--dp-bg-card);
      border: 1px solid var(--dp-border);
      border-radius: var(--dp-radius-lg);
      box-shadow: var(--dp-shadow-sm);
      overflow: hidden;
    }

    /* Filter Toolbar */
    .dp-filter-section {
      display: block;
      padding: 1.15rem 1.35rem 1rem;
      border-bottom: 1px solid var(--dp-border);
      background: var(--dp-bg-subtle);
    }

    .dp-filter-grid {
      display: grid;
      grid-template-columns: repeat(12, minmax(0, 1fr));
      gap: 0.75rem;
      align-items: end;
    }

    .dp-field {
      display: flex;
      flex-direction: column;
      gap: 0.3rem;
      min-width: 0;
    }

    .dp-field label {
      font-size: 0.75rem;
      font-weight: 600;
      color: var(--dp-text-secondary);
      margin: 0;
    }

    .dp-col-search { grid-column: span 4; }
    .dp-col-status { grid-column: span 2; }
    .dp-col-bulan { grid-column: span 2; }
    .dp-col-tahun { grid-column: span 2; }
    .dp-col-reset { grid-column: span 2; }

    @media (max-width: 1199.98px) {
      .dp-col-search { grid-column: span 6; }
      .dp-col-status { grid-column: span 6; }
      .dp-col-bulan { grid-column: span 4; }
      .dp-col-tahun { grid-column: span 4; }
      .dp-col-reset { grid-column: span 4; }
    }

    @media (max-width: 639.98px) {
      .dp-col-search,
      .dp-col-status,
      .dp-col-bulan,
      .dp-col-tahun,
      .dp-col-reset {
        grid-column: span 12;
      }
      .dp-col-reset .dp-btn {
        width: 100%;
      }
    }

    .dp-input,
    .dp-select {
      width: 100%;
      min-height: 38px;
      padding: 0.42rem 0.7rem;
      border-radius: 9px;
      border: 1px solid var(--dp-border-strong);
      background: #ffffff;
      color: var(--dp-text-primary);
      font-size: 0.8125rem;
      transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }

    .dp-input:focus,
    .dp-select:focus {
      outline: none;
      border-color: var(--dp-accent);
      box-shadow: 0 0 0 3px rgba(67, 56, 202, 0.14);
    }

    .dp-search-wrap {
      position: relative;
    }

    .dp-search-icon {
      position: absolute;
      inset-inline-start: 0.7rem;
      inset-block-start: 50%;
      transform: translateY(-50%);
      color: var(--dp-text-muted);
      font-size: 1rem;
      pointer-events: none;
    }

    .dp-input--with-icon {
      padding-inline-start: 2.15rem;
    }

    .dp-search-hint {
      margin-top: 0.7rem;
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 0.5rem;
      font-size: 0.75rem;
      color: var(--dp-text-muted);
      line-height: 1.45;
    }

    /* Table Header & Toolbar */
    .dp-table-header {
      padding: 1rem 1.35rem;
      border-bottom: 1px solid var(--dp-border);
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 0.75rem;
      background: #ffffff;
    }

    .dp-table-title-group {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 0.65rem;
    }

    .dp-table-title {
      font-size: 0.98rem;
      font-weight: 700;
      color: var(--dp-text-primary);
      margin: 0;
    }

    .dp-estimasi-chip {
      display: inline-flex;
      align-items: center;
      gap: 0.35rem;
      padding: 0.28rem 0.7rem;
      border-radius: 999px;
      background: var(--dp-accent-soft);
      border: 1px solid #c7d2fe;
      color: var(--dp-accent);
      font-size: 0.75rem;
      font-weight: 700;
    }

    .dp-entries-wrap {
      display: inline-flex;
      align-items: center;
      gap: 0.45rem;
      font-size: 0.78rem;
      color: var(--dp-text-muted);
    }

    .dp-entries-select {
      min-height: 34px;
      padding: 0.25rem 1.8rem 0.25rem 0.65rem;
      border-radius: 8px;
      border: 1px solid var(--dp-border-strong);
      background-color: #ffffff;
      color: var(--dp-text-primary);
      font-size: 0.78rem;
      font-weight: 600;
    }

    /* Data Table */
    .dp-table-wrapper {
      overflow: auto;
      max-inline-size: 100%;
    }

    .dp-table {
      width: 100%;
      border-collapse: separate;
      border-spacing: 0;
      margin: 0;
      font-size: 0.825rem;
    }

    .dp-table thead th {
      background: var(--dp-bg-subtle);
      color: var(--dp-text-muted);
      font-size: 0.7rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.05em;
      padding: 0.8rem 0.9rem;
      border-bottom: 1px solid var(--dp-border);
      white-space: nowrap;
      text-align: left;
    }

    .dp-table thead th.dp-align-end {
      text-align: right;
    }

    .dp-table thead th.dp-align-center {
      text-align: center;
    }

    .dp-table tbody tr.dp-main-row th,
    .dp-table tbody tr.dp-main-row td {
      padding: 0.85rem 0.9rem;
      border-bottom: 1px solid #f1f5f9;
      vertical-align: middle;
      background: #ffffff;
      color: var(--dp-text-primary);
      font-weight: 400;
    }

    .dp-table tbody tr.dp-main-row:hover th,
    .dp-table tbody tr.dp-main-row:hover td {
      background: #f8fafc;
    }

    .dp-table tbody tr.dp-row-trashed th,
    .dp-table tbody tr.dp-row-trashed td {
      background: #fff7f7;
    }

    .dp-table tbody tr.dp-row-trashed:hover th,
    .dp-table tbody tr.dp-row-trashed:hover td {
      background: #ffefef;
    }

    .dp-cell-center {
      text-align: center;
    }

    .dp-cust-name {
      font-weight: 700;
      color: var(--dp-text-primary);
      font-size: 0.84rem;
      line-height: 1.3;
    }

    .dp-subtext {
      font-size: 0.74rem;
      color: var(--dp-text-muted);
      margin-top: 0.15rem;
      line-height: 1.35;
    }

    /* Adjustment Pills */
    .dp-adj-list {
      display: flex;
      flex-wrap: wrap;
      gap: 0.3rem;
      margin-top: 0.3rem;
    }

    .dp-adj-pill {
      display: inline-flex;
      align-items: center;
      padding: 0.12rem 0.45rem;
      border-radius: 6px;
      font-size: 0.69rem;
      font-weight: 700;
      line-height: 1.25;
      border: 1px solid transparent;
    }

    .dp-adj-pill--add {
      background: var(--dp-warn-bg);
      border-color: var(--dp-warn-border);
      color: var(--dp-warn-text);
    }

    .dp-adj-pill--arrears {
      background: var(--dp-danger-bg);
      border-color: var(--dp-danger-border);
      color: var(--dp-danger-text);
    }

    .dp-adj-pill--saldo {
      background: var(--dp-success-bg);
      border-color: var(--dp-success-border);
      color: var(--dp-success-text);
    }

    .dp-adj-pill--discount {
      background: #ecfdf5;
      border-color: #a7f3d0;
      color: #065f46;
    }

    .dp-adj-pill--recurring {
      background: #eef2ff;
      border-color: #c7d2fe;
      color: #3730a3;
    }

    .dp-total-net {
      font-size: 0.875rem;
      font-weight: 800;
      color: var(--dp-text-primary);
      white-space: nowrap;
    }

    /* Badges */
    .dp-badge {
      display: inline-flex;
      align-items: center;
      gap: 0.3rem;
      padding: 0.24rem 0.6rem;
      border-radius: 999px;
      font-size: 0.72rem;
      font-weight: 700;
      line-height: 1.2;
      white-space: nowrap;
      border: 1px solid transparent;
    }

    .dp-badge--success {
      background: var(--dp-success-bg);
      border-color: var(--dp-success-border);
      color: var(--dp-success-text);
    }

    .dp-badge--danger {
      background: var(--dp-danger-bg);
      border-color: var(--dp-danger-border);
      color: var(--dp-danger-text);
    }

    .dp-badge--neutral {
      background: #f1f5f9;
      border-color: var(--dp-border);
      color: var(--dp-text-secondary);
    }

    .dp-badge--info {
      background: var(--dp-accent-soft);
      border-color: #c7d2fe;
      color: var(--dp-accent);
    }

    .dp-paket-pill {
      display: inline-flex;
      align-items: center;
      padding: 0.24rem 0.6rem;
      border-radius: 8px;
      background: var(--dp-accent-soft);
      border: 1px solid #c7d2fe;
      color: var(--dp-accent);
      font-size: 0.74rem;
      font-weight: 600;
      white-space: nowrap;
    }

    /* Action Icon Buttons */
    .dp-action-group {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 0.35rem;
    }

    .dp-icon-btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 32px;
      height: 32px;
      border-radius: 8px;
      border: 1px solid transparent;
      font-size: 1rem;
      text-decoration: none;
      cursor: pointer;
      transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
    }

    .dp-icon-btn.disabled,
    .dp-icon-btn:disabled {
      opacity: 0.42;
      pointer-events: none;
      cursor: not-allowed;
    }

    .dp-icon-btn--pay {
      background: var(--dp-success-bg);
      border-color: var(--dp-success-border);
      color: var(--dp-success-text);
    }

    .dp-icon-btn--pay:hover:not(:disabled) {
      background: #d1fae5;
      color: var(--dp-success-text);
    }

    .dp-icon-btn--history {
      background: var(--dp-bg-subtle);
      border-color: var(--dp-border-strong);
      color: var(--dp-text-secondary);
    }

    .dp-icon-btn--history:hover {
      background: #e2e8f0;
      color: var(--dp-text-primary);
    }

    /* Empty State & Loading Overlay */
    .dp-empty-box {
      padding: 3rem 1.5rem;
      text-align: center;
    }

    .dp-empty-icon {
      width: 52px;
      height: 52px;
      border-radius: 14px;
      background: var(--dp-bg-subtle);
      border: 1px solid var(--dp-border);
      color: var(--dp-text-muted);
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 1.6rem;
      margin-bottom: 0.8rem;
    }

    .dp-pagination-bar {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 0.85rem;
      padding: 0.9rem 1.35rem;
      background: var(--dp-bg-subtle);
      border-top: 1px solid var(--dp-border);
      font-size: 0.78rem;
      color: var(--dp-text-muted);
    }

    /* Modals matching data-pendapatan */
    .dp-modal-dialog {
      max-width: 560px;
    }

    .dp-modal-content {
      border: 1px solid var(--dp-border);
      border-radius: var(--dp-radius-lg);
      background: #ffffff;
      box-shadow: 0 24px 48px -16px rgba(15, 23, 42, 0.24);
      display: flex;
      flex-direction: column;
      max-height: calc(100dvh - 2rem);
    }

    .dp-modal-header {
      display: flex;
      align-items: flex-start;
      justify-content: space-between;
      gap: 0.85rem;
      padding: 1.15rem 1.35rem;
      border-bottom: 1px solid var(--dp-border);
      background: #ffffff;
      border-radius: var(--dp-radius-lg) var(--dp-radius-lg) 0 0;
      flex-shrink: 0;
    }

    .dp-modal-title-wrap {
      display: flex;
      align-items: flex-start;
      gap: 0.8rem;
      min-width: 0;
    }

    .dp-modal-icon {
      width: 40px;
      height: 40px;
      border-radius: 11px;
      background: var(--dp-accent-soft);
      border: 1px solid #c7d2fe;
      color: var(--dp-accent);
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 1.25rem;
      flex-shrink: 0;
    }

    .dp-modal-title {
      font-size: 1rem;
      font-weight: 800;
      letter-spacing: -0.01em;
      color: var(--dp-text-primary);
      margin: 0;
      line-height: 1.3;
    }

    .dp-modal-subtitle {
      font-size: 0.78rem;
      color: var(--dp-text-muted);
      margin: 0.2rem 0 0;
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 0.35rem;
      line-height: 1.4;
    }

    .dp-modal-customer {
      font-weight: 700;
      color: var(--dp-accent);
    }

    .dp-modal-close {
      width: 36px;
      height: 36px;
      margin: -2px -4px 0 0;
      border-radius: 9px;
      border: 1px solid transparent;
      background: transparent;
      color: var(--dp-text-muted);
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 1.35rem;
      line-height: 1;
      cursor: pointer;
      flex-shrink: 0;
      transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
    }

    .dp-modal-close:hover {
      background: #f1f5f9;
      border-color: var(--dp-border);
      color: var(--dp-text-primary);
    }

    .dp-modal-form {
      display: flex;
      flex-direction: column;
      min-height: 0;
      flex: 1 1 auto;
    }

    .dp-modal-body {
      padding: 1.2rem 1.35rem;
      overflow-y: auto;
      flex: 1 1 auto;
      display: flex;
      flex-direction: column;
      gap: 1rem;
    }

    .dp-modal-grid {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 0.85rem;
    }

    @media (max-width: 575.98px) {
      .dp-modal-grid {
        grid-template-columns: 1fr;
      }
    }

    .dp-modal-label {
      display: block;
      font-size: 0.76rem;
      font-weight: 600;
      color: var(--dp-text-secondary);
      margin-bottom: 0.32rem;
    }

    .dp-modal-hint {
      font-size: 0.72rem;
      color: var(--dp-text-muted);
      margin-top: 0.25rem;
    }

    .dp-input--readonly {
      background: var(--dp-bg-subtle);
      color: var(--dp-text-secondary);
    }

    .dp-check-head {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 0.5rem;
      margin-bottom: 0.45rem;
    }

    .dp-check-grid {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 0.6rem;
    }

    @media (max-width: 575.98px) {
      .dp-check-grid {
        grid-template-columns: 1fr;
      }
    }

    .dp-check-tile {
      display: flex;
      align-items: flex-start;
      gap: 0.6rem;
      padding: 0.7rem 0.8rem;
      border-radius: 10px;
      border: 1px solid var(--dp-border);
      background: var(--dp-bg-subtle);
      cursor: pointer;
      margin: 0;
      transition: border-color 0.15s ease, background-color 0.15s ease;
    }

    .dp-check-tile:hover {
      border-color: #a5b4fc;
      background: #ffffff;
    }

    .dp-check-tile:has(input:checked) {
      border-color: var(--dp-accent);
      background: var(--dp-accent-soft);
    }

    .dp-check-tile--zero .dp-check-tile-val {
      color: var(--dp-text-muted);
      font-weight: 600;
    }

    .dp-check-tile-label {
      font-size: 0.72rem;
      font-weight: 600;
      color: var(--dp-text-muted);
      display: block;
      line-height: 1.25;
    }

    .dp-check-tile-val {
      font-size: 0.85rem;
      font-weight: 700;
      color: var(--dp-text-primary);
      display: block;
      margin-top: 0.12rem;
    }

    .dp-modal-total-box {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 0.75rem;
      padding: 0.85rem 1rem;
      border-radius: 12px;
      background: var(--dp-accent-soft);
      border: 1px solid #c7d2fe;
    }

    .dp-modal-total-label {
      font-size: 0.74rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.04em;
      color: var(--dp-accent);
      display: block;
    }

    .dp-modal-total-sub {
      font-size: 0.72rem;
      color: var(--dp-text-muted);
    }

    .dp-modal-total-right {
      display: flex;
      align-items: center;
      gap: 0.55rem;
    }

    .dp-modal-total-input {
      width: 165px;
      border: 0;
      background: transparent;
      color: var(--dp-accent);
      font-size: 1.15rem;
      font-weight: 800;
      text-align: right;
      padding: 0;
    }

    .dp-modal-total-input:focus {
      outline: none;
    }

    .dp-modal-footer {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: flex-end;
      gap: 0.55rem;
      padding: 0.9rem 1.35rem;
      border-top: 1px solid var(--dp-border);
      background: var(--dp-bg-subtle);
      border-radius: 0 0 var(--dp-radius-lg) var(--dp-radius-lg);
      flex-shrink: 0;
    }

    .loading-overlay {
      position: fixed;
      inset: 0;
      background: rgba(15, 23, 42, 0.32);
      z-index: 9999;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .loading-spinner {
      background: #ffffff;
      border: 1px solid var(--dp-border);
      padding: 1.5rem 2rem;
      border-radius: var(--dp-radius-md);
      text-align: center;
      box-shadow: 0 12px 28px rgba(15, 23, 42, 0.16);
    }
  </style>
@endsection

@section('content')
  @php
    $allMonths = [
      '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April',
      '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
      '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
    ];
  @endphp

  <div class="dp-page">
    <!-- Page Header Card -->
    <header class="dp-header-card">
      <div class="dp-header-main">
        <div class="dp-header-icon" aria-hidden="true">
          <i class="bx bx-receipt"></i>
        </div>
        <div>
          <nav aria-label="Breadcrumb">
            <ol class="dp-breadcrumb">
              <li><a href="{{ route('dashboard') }}">Dashboard</a></li>
              <li class="dp-breadcrumb-sep" aria-hidden="true">/</li>
              <li>Agen</li>
              <li class="dp-breadcrumb-sep" aria-hidden="true">/</li>
              <li aria-current="page">Data Tagihan Pelanggan</li>
            </ol>
          </nav>
          <h1 class="dp-page-title">
            Data Pembayaran Pelanggan
            @if($selectedMonth !== 'all' && $selectedYear !== 'all')
              - {{ $selectedMonthName }} {{ $selectedYear }}
            @elseif($selectedMonth !== 'all')
              - {{ $selectedMonthName }}
            @elseif($selectedYear !== 'all')
              - Tahun {{ $selectedYear }}
            @else
              - Semua Periode
            @endif
          </h1>
          <p class="dp-page-subtitle">
            Kelola tagihan pelanggan di bawah PIC/Agen {{ $users->name ?? '-' }}, pantau potongan diskon, dan kirim konfirmasi pembayaran.
          </p>
        </div>
      </div>
    </header>

    <!-- 3 Symmetrical KPI Summary Cards -->
    <section class="dp-kpi-grid" aria-label="Ringkasan tagihan pelanggan agen">
      <div class="dp-kpi-card">
        <div class="dp-kpi-top">
          <span class="dp-kpi-label">Sudah Bayar</span>
          <span class="dp-kpi-icon dp-kpi-icon--emerald" aria-hidden="true"><i class="bx bx-check-circle"></i></span>
        </div>
        <div>
          <div class="dp-kpi-value dp-tabular" id="stat-paid-amount">
            Rp {{ number_format($statistics['total_paid'] ?? 0, 0, ',', '.') }}
          </div>
          <div class="dp-kpi-progress">
            <div class="progress-bar bg-success" id="stat-paid-progress" role="progressbar"
              style="width: {{ $statistics['percentage_paid'] ?? 0 }}%"
              aria-valuenow="{{ $statistics['percentage_paid'] ?? 0 }}" aria-valuemin="0" aria-valuemax="100"></div>
          </div>
          <div class="dp-kpi-meta">
            <span id="stat-paid-count">{{ $statistics['count_paid'] ?? 0 }} Invoice</span>
            <span id="stat-paid-percentage">{{ $statistics['percentage_paid'] ?? 0 }}% dari total</span>
          </div>
        </div>
      </div>

      <div class="dp-kpi-card">
        <div class="dp-kpi-top">
          <span class="dp-kpi-label">Belum Bayar</span>
          <span class="dp-kpi-icon dp-kpi-icon--rose" aria-hidden="true"><i class="bx bx-time-five"></i></span>
        </div>
        <div>
          <div class="dp-kpi-value dp-tabular" id="stat-unpaid-amount">
            Rp {{ number_format($statistics['total_unpaid'] ?? 0, 0, ',', '.') }}
          </div>
          <div class="dp-kpi-progress">
            <div class="progress-bar bg-danger" id="stat-unpaid-progress" role="progressbar"
              style="width: {{ $statistics['percentage_unpaid'] ?? 0 }}%"
              aria-valuenow="{{ $statistics['percentage_unpaid'] ?? 0 }}" aria-valuemin="0" aria-valuemax="100"></div>
          </div>
          <div class="dp-kpi-meta">
            <span id="stat-unpaid-count">{{ $statistics['count_unpaid'] ?? 0 }} Invoice</span>
            <span id="stat-unpaid-percentage">{{ $statistics['percentage_unpaid'] ?? 0 }}% dari total</span>
          </div>
        </div>
      </div>

      <div class="dp-kpi-card">
        <div class="dp-kpi-top">
          <span class="dp-kpi-label">Total Keseluruhan</span>
          <span class="dp-kpi-icon dp-kpi-icon--indigo" aria-hidden="true"><i class="bx bx-wallet"></i></span>
        </div>
        <div>
          <div class="dp-kpi-value dp-tabular" id="stat-total-amount">
            Rp {{ number_format($statistics['total_amount'] ?? 0, 0, ',', '.') }}
          </div>
          <div class="dp-kpi-progress">
            <div class="progress-bar bg-primary" role="progressbar" style="width: 100%" aria-valuenow="100"
              aria-valuemin="0" aria-valuemax="100"></div>
          </div>
          <div class="dp-kpi-meta">
            <span id="stat-total-count">{{ $statistics['count_total'] ?? 0 }} Invoice</span>
            <span>Termasuk potongan diskon</span>
          </div>
        </div>
      </div>
    </section>

    <!-- Main Unified Workspace Card -->
    <section class="dp-surface-card" aria-label="Filter dan daftar tagihan pelanggan agen">
      <!-- Filter Section -->
      <search class="dp-filter-section" aria-label="Filter tagihan pelanggan">
        <div class="dp-filter-grid">
          <div class="dp-field dp-col-search">
            <label for="searchCustomer">Pencarian Pelanggan</label>
            <div class="dp-search-wrap">
              <i class="bx bx-search dp-search-icon" aria-hidden="true"></i>
              <input type="search" id="searchCustomer" class="dp-input dp-input--with-icon"
                placeholder="Cari nama, alamat, nomor HP, atau paket..." autocomplete="off">
            </div>
          </div>

          <div class="dp-field dp-col-status">
            <label for="statusTagihan">Status Tagihan</label>
            <select name="status_tagihan" id="statusTagihan" class="dp-select">
              <option value="" selected>Semua Status</option>
              <option value="Belum Bayar">Belum Bayar</option>
              <option value="Sudah Bayar">Sudah Bayar</option>
            </select>
          </div>

          <div class="dp-field dp-col-bulan">
            <label for="bulan">Bulan</label>
            <select name="bulan" id="bulan" class="dp-select">
              <option value="all">Semua Bulan</option>
              @foreach ($allMonths as $monthNum => $monthName)
                <option value="{{ $monthNum }}" {{ $selectedMonth == $monthNum ? 'selected' : '' }}>
                  {{ isset($availableMonths[$monthNum]) ? '● ' . $monthName : '○ ' . $monthName }}
                </option>
              @endforeach
            </select>
          </div>

          <div class="dp-field dp-col-tahun">
            <label for="tahun">Tahun</label>
            <select name="tahun" id="tahun" class="dp-select">
              <option value="all">Semua Tahun</option>
              @php
                $currentYear = date('Y');
                $startYear = $currentYear - 5;
              @endphp
              @for ($year = $currentYear; $year >= $startYear; $year--)
                <option value="{{ $year }}" {{ ($selectedYear ?? $currentYear) == $year ? 'selected' : '' }}>
                  {{ $year }}
                </option>
              @endfor
            </select>
          </div>

          <div class="dp-field dp-col-reset">
            <button type="button" id="resetFilters" class="dp-btn dp-btn--secondary" title="Kembalikan filter awal">
              <i class="bx bx-rotate-left" aria-hidden="true"></i>
              <span>Reset</span>
            </button>
          </div>
        </div>

        <div class="dp-search-hint">
          <div>
            <i class="bx bx-info-circle me-1 text-primary" aria-hidden="true"></i>
            @if(isset($availableMonths) && count($availableMonths) > 0)
              <span><strong>{{ count($availableMonths) }}</strong> bulan tersedia: {{ implode(', ', array_values($availableMonths)) }}</span>
            @else
              <span>Belum ada data invoice untuk agen ini.</span>
            @endif
          </div>
          <span class="dp-estimasi-chip dp-tabular" id="searchResults">
            Menampilkan&nbsp;<strong id="visibleCount">{{ $invoices->count() }}</strong>&nbsp;dari&nbsp;<strong id="totalCount">{{ $invoices->total() }}</strong>&nbsp;data
          </span>
        </div>
      </search>

      <!-- Table Header -->
      <div class="dp-table-header">
        <div class="dp-table-title-group">
          <h2 class="dp-table-title">Daftar Invoice Pelanggan</h2>
          <span class="dp-badge dp-badge--info" id="filter-info">
            @if($selectedMonth !== 'all' && $selectedYear !== 'all')
              {{ $selectedMonthName }} {{ $selectedYear }}
            @elseif($selectedMonth !== 'all')
              {{ $selectedMonthName }}
            @elseif($selectedYear !== 'all')
              Tahun {{ $selectedYear }}
            @else
              Semua Periode
            @endif
          </span>
        </div>

        <div class="dp-entries-wrap">
          <label for="perPage" class="mb-0">Tampilkan</label>
          <select name="per_page" id="perPage" class="dp-entries-select">
            <option value="10" @if($invoices->perPage() == 10) selected @endif>10 data</option>
            <option value="25" @if($invoices->perPage() == 25) selected @endif>25 data</option>
            <option value="50" @if($invoices->perPage() == 50) selected @endif>50 data</option>
            <option value="100" @if($invoices->perPage() == 100) selected @endif>100 data</option>
            <option value="all" @if($invoices->perPage() == -1) selected @endif>Semua data</option>
          </select>
        </div>
      </div>

      <!-- Table -->
      <div class="dp-table-wrapper">
        <table class="dp-table" id="customerTable">
          <thead>
            <tr>
              <th class="dp-align-center" style="width: 54px;">No</th>
              <th>Pelanggan</th>
              <th>No. HP</th>
              <th>Paket</th>
              <th class="dp-align-end">Total Tagihan</th>
              <th class="dp-align-center">Status</th>
              <th class="dp-align-center">Jatuh Tempo</th>
              <th class="dp-align-center">Tanggal Bayar</th>
              <th class="dp-align-center">Aksi</th>
              <th class="dp-align-center">Customer</th>
              <th>Keterangan</th>
            </tr>
          </thead>
          <tbody id="customerTableBody">
            @include('agen.partials.customer-table-rows', ['invoices' => $invoices, 'is_ajax' => true])
          </tbody>
        </table>
      </div>

      <!-- Pagination -->
      <div id="paginationContainer" class="dp-pagination-bar">
        @if($invoices->hasPages())
          {{ $invoices->links('vendor.pagination.datatable') }}
        @else
          <span>Menampilkan seluruh data pada halaman ini</span>
        @endif
      </div>
    </section>
  </div>

  {{-- Container for modals loaded via AJAX --}}
  <div id="modal-container">
    @include('agen.partials.payment-modal', ['invoices' => $invoices])
  </div>

  {{-- Loading overlay --}}
  <div id="loadingOverlay" class="loading-overlay" style="display: none;">
    <div class="loading-spinner">
      <div class="spinner-border text-primary" role="status">
        <span class="visually-hidden">Loading...</span>
      </div>
      <p class="mt-2 mb-0 small text-muted">Memuat data...</p>
    </div>
  </div>
@endsection

@section('page-script')
  <script>
    (function () {
      'use strict';

      const config = {
        searchRoute: "{{ route('data-pelanggan-agen-search') }}",
        selectedMonth: '{{ $selectedMonth }}',
        selectedYear: '{{ $selectedYear }}',
        initialPerPage: '{{ $invoices->perPage() == -1 ? "all" : $invoices->perPage() }}'
      };

      let searchTimeout;

      $(document).ready(function () {
        initializeFilters();
        setupEventListeners();
        setupPaginationLinks();
        initializeTooltips();
      });

      function initializeFilters() {
        $('#bulan').val(config.selectedMonth);
        $('#tahun').val(config.selectedYear);
        $('#perPage').val(config.initialPerPage);
      }

      function setupEventListeners() {
        $('#searchCustomer').on('input', function () {
          clearTimeout(searchTimeout);
          searchTimeout = setTimeout(() => {
            fetchData(1, $(this).val(), $('#bulan').val(), $('#perPage').val(), $('#statusTagihan').val(), $('#tahun').val());
          }, 400);
        });

        $('#bulan, #tahun, #statusTagihan, #perPage').on('change', function () {
          fetchData(1, $('#searchCustomer').val(), $('#bulan').val(), $('#perPage').val(), $('#statusTagihan').val(), $('#tahun').val());
        });

        $('#resetFilters').on('click', function () {
          resetFilters();
        });
      }

      function fetchData(page = 1, search = '', month = '', perPage = '10', status = '', year = '') {
        showLoading(true);

        const url = new URL(config.searchRoute);
        url.searchParams.append('page', page);
        if (search) url.searchParams.append('search', search);
        if (month) url.searchParams.append('month', month);
        if (year) url.searchParams.append('year', year);
        url.searchParams.append('per_page', perPage === 'all' ? '10000' : perPage);
        if (status) url.searchParams.append('status', status);

        fetch(url, {
          headers: {
            'X-Requested-With': 'XMLHttpRequest'
          }
        })
          .then(response => {
            if (!response.ok) {
              throw new Error('Network response was not ok');
            }
            return response.json();
          })
          .then(data => {
            updateTableContent(data);
            updateStatistics(data.statistics);
            updateCounts(data.visible_count, data.total_count);
            initializeTooltips();
            showLoading(false);
          })
          .catch(error => {
            console.error('Error fetching data:', error);
            showError();
            showLoading(false);
          });
      }

      function updateTableContent(data) {
        $('#customerTableBody').html(data.table_html);
        $('#modal-container').html(data.modals_html);

        if (data.selected_month_name || data.selected_year) {
          $('#filter-info').text(`${data.selected_month_name || ''} ${data.selected_year || ''}`.trim());
        }

        if (data.pagination_html) {
          $('#paginationContainer').html(data.pagination_html);
          setupPaginationLinks();
        } else {
          $('#paginationContainer').html('<span>Menampilkan seluruh data pada halaman ini</span>');
        }
      }

      function updateStatistics(stats) {
        if (!stats) return;

        $('#stat-paid-count').text(stats.count_paid + ' Invoice');
        $('#stat-paid-amount').text('Rp ' + formatNumber(stats.total_paid || 0));
        $('#stat-paid-progress').css('width', stats.percentage_paid + '%');
        $('#stat-paid-percentage').text(stats.percentage_paid + '% dari total');

        $('#stat-unpaid-count').text(stats.count_unpaid + ' Invoice');
        $('#stat-unpaid-amount').text('Rp ' + formatNumber(stats.total_unpaid || 0));
        $('#stat-unpaid-progress').css('width', stats.percentage_unpaid + '%');
        $('#stat-unpaid-percentage').text(stats.percentage_unpaid + '% dari total');

        $('#stat-total-count').text(stats.count_total + ' Invoice');
        $('#stat-total-amount').text('Rp ' + formatNumber(stats.total_amount || 0));
      }

      function updateCounts(visible, total) {
        $('#visibleCount').text(visible);
        $('#totalCount').text(total);
      }

      function initializeTooltips() {
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function (tooltipTriggerEl) {
          return new bootstrap.Tooltip(tooltipTriggerEl);
        });
      }

      function resetFilters() {
        const currentDate = new Date();
        const currentMonth = String(currentDate.getMonth() + 1).padStart(2, '0');
        const currentYear = String(currentDate.getFullYear());

        $('#searchCustomer').val('');
        $('#statusTagihan').val('');
        $('#perPage').val('10');
        $('#bulan').val(currentMonth);
        $('#tahun').val(currentYear);

        fetchData(1, '', currentMonth, '10', '', currentYear);
      }

      function showLoading(show) {
        if (show) {
          $('#loadingOverlay').fadeIn(150);
        } else {
          $('#loadingOverlay').fadeOut(150);
        }
      }

      function showError() {
        $('#customerTableBody').html(
          '<tr><td colspan="11">' +
          '<div class="dp-empty-box text-danger">' +
          '<div class="dp-empty-icon"><i class="bx bx-error-circle"></i></div>' +
          '<div class="fw-bold mb-1">Gagal memuat data</div>' +
          '<div class="dp-subtext">Silakan muat ulang halaman atau coba beberapa saat lagi.</div>' +
          '</div></td></tr>'
        );
      }

      function formatNumber(num) {
        return new Intl.NumberFormat('id-ID').format(num);
      }

      function setupPaginationLinks() {
        $('#paginationContainer').off('click', 'a.page-link').on('click', 'a.page-link', function (e) {
          e.preventDefault();

          const url = $(this).attr('href');
          if (!url || url === '#') return;

          const urlParams = new URLSearchParams(url.split('?')[1]);
          const page = urlParams.get('page') || 1;

          fetchData(
            page,
            $('#searchCustomer').val(),
            $('#bulan').val(),
            $('#perPage').val(),
            $('#statusTagihan').val(),
            $('#tahun').val()
          );

          $('html, body').animate({
            scrollTop: $('#customerTable').offset().top - 100
          }, 300);
        });
      }

      window.DataPelangganAgen = {
        fetchData: fetchData,
        resetFilters: resetFilters
      };
    })();
  </script>

  <script>
    (function () {
      'use strict';

      window.formatRupiah = function (el, id) {
        let angka = el.value.replace(/[^0-9]/g, '');
        let number = parseInt(angka, 10) || 0;

        if (number > 0) {
          el.value = number.toLocaleString('id-ID', {
            style: 'currency',
            currency: 'IDR',
            minimumFractionDigits: 0
          });
        } else {
          el.value = '';
        }

        const rawInput = document.getElementById('raw' + id);
        if (rawInput) {
          rawInput.value = number;
        }
      };

      document.addEventListener('submit', function (e) {
        const form = e.target;
        if (!form.matches('form[action*="/request/pembayaran/agen/"]')) return;

        const submitButton = form.querySelector('button[type="submit"]');
        if (submitButton) {
          submitButton.disabled = true;
          submitButton.innerHTML = '<i class="bx bx-loader-alt bx-spin me-1"></i>Mengirim...';
        }
      });
    })();
  </script>

  <script>
    (function () {
      'use strict';

      function toRupiah(n) {
        return "Rp " + (n || 0).toLocaleString("id-ID");
      }

      function recalcTotal(invoiceId) {
        let total = 0;

        document.querySelectorAll(`#konfirmasiPembayaran${invoiceId} .pilihan:checked:not([data-type="saldo"])`).forEach(function (item) {
          const amount = parseInt(item.getAttribute("data-amount")) || 0;
          total += amount;
        });

        const saldoCb = document.querySelector(`#konfirmasiPembayaran${invoiceId} .pilihan[data-type="saldo"]`);
        if (saldoCb && saldoCb.checked) {
          const saldoAmount = parseInt(saldoCb.getAttribute("data-amount")) || parseInt(saldoCb.value) || 0;
          total = Math.max(total - saldoAmount, 0);
        }

        const totalInput = document.getElementById("total" + invoiceId);
        if (totalInput) {
          totalInput.value = toRupiah(total);
        }
      }

      document.addEventListener('change', function (event) {
        if (event.target.matches('.pilihan')) {
          const invoiceId = event.target.getAttribute('data-id');
          if (invoiceId) {
            recalcTotal(invoiceId);
          }
        }
      });

      window.recalcTotal = recalcTotal;
    })();
  </script>
@endsection
