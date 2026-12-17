@extends('layouts.contentNavbarLayout')

@section('title', 'Data Pendapatan')

@push('head')
  <meta name="csrf-token" content="{{ csrf_token() }}">
@endpush

@section('page-style')
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/driver.js@1.0.1/dist/driver.css" />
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
      --dp-teal: #0f766e;
      --dp-teal-hover: #115e59;
      --dp-teal-soft: #f0fdfa;
      --dp-teal-border: #99f6e4;
      --dp-success-bg: #ecfdf5;
      --dp-success-border: #a7f3d0;
      --dp-success-text: #047857;
      --dp-warn-bg: #fffbeb;
      --dp-warn-border: #fde68a;
      --dp-warn-text: #92400e;
      --dp-danger-bg: #fff1f2;
      --dp-danger-border: #fecdd3;
      --dp-danger-text: #be123c;
      --dp-info-bg: #eff6ff;
      --dp-info-border: #bfdbfe;
      --dp-info-text: #1d4ed8;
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

    .dp-header-actions {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 0.55rem;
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

    .dp-btn:disabled,
    .dp-btn[aria-disabled="true"] {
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

    .dp-btn--teal {
      background: var(--dp-teal-soft);
      border-color: var(--dp-teal-border);
      color: var(--dp-teal);
    }

    .dp-btn--teal:hover:not(:disabled) {
      background: #ccfbf1;
      border-color: var(--dp-teal);
      color: var(--dp-teal-hover);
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

    /* 4 Symmetrical KPI Cards */
    .dp-kpi-grid {
      display: grid;
      grid-template-columns: repeat(4, minmax(0, 1fr));
      gap: 1rem;
    }

    @media (max-width: 1199.98px) {
      .dp-kpi-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
      }
    }

    @media (max-width: 479.98px) {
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
      min-height: 122px;
      text-decoration: none;
      color: inherit;
      transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }

    a.dp-kpi-card:hover {
      border-color: #a5b4fc;
      box-shadow: 0 4px 12px rgba(67, 56, 202, 0.08);
      color: inherit;
    }

    a.dp-kpi-card:focus-visible {
      outline: 3px solid var(--dp-accent);
      outline-offset: 2px;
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

    .dp-kpi-icon--indigo {
      background: var(--dp-accent-soft);
      color: var(--dp-accent);
    }

    .dp-kpi-icon--amber {
      background: var(--dp-warn-bg);
      color: var(--dp-warn-text);
    }

    .dp-kpi-icon--rose {
      background: var(--dp-danger-bg);
      color: var(--dp-danger-text);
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
      margin-top: 0.2rem;
      display: inline-flex;
      align-items: center;
      gap: 0.25rem;
    }

    .dp-kpi-meta--link {
      color: var(--dp-accent);
      font-weight: 600;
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
    .dp-col-agen { grid-column: span 3; }
    .dp-col-bulan { grid-column: span 2; }
    .dp-col-tahun { grid-column: span 2; }
    .dp-col-reset { grid-column: span 1; }

    @media (max-width: 1199.98px) {
      .dp-col-search { grid-column: span 6; }
      .dp-col-agen { grid-column: span 6; }
      .dp-col-bulan { grid-column: span 4; }
      .dp-col-tahun { grid-column: span 4; }
      .dp-col-reset { grid-column: span 4; }
    }

    @media (max-width: 639.98px) {
      .dp-col-search,
      .dp-col-agen,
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

    /* Harmonize TomSelect with dp-input */
    .dp-filter-section .ts-wrapper.single .ts-control {
      min-height: 38px;
      padding: 0.4rem 0.7rem;
      border-radius: 9px;
      border: 1px solid var(--dp-border-strong);
      background: #ffffff;
      font-size: 0.8125rem;
      color: var(--dp-text-primary);
      box-shadow: none;
    }

    .dp-filter-section .ts-wrapper.focus .ts-control {
      border-color: var(--dp-accent);
      box-shadow: 0 0 0 3px rgba(67, 56, 202, 0.14);
    }

    .dp-search-hint {
      margin-top: 0.7rem;
      display: flex;
      align-items: flex-start;
      gap: 0.4rem;
      font-size: 0.76rem;
      color: var(--dp-text-muted);
      line-height: 1.45;
    }

    .dp-search-hint i {
      color: var(--dp-accent);
      font-size: 0.95rem;
      margin-top: 0.1rem;
      flex-shrink: 0;
    }

    /* Table Header & Action Bar */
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

    .dp-toolbar {
      padding: 0.85rem 1.35rem;
      border-bottom: 1px solid var(--dp-border);
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 0.75rem;
      background: #ffffff;
    }

    .dp-toolbar-group {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 0.5rem;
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

    /* Responsive Data Table (Modern Web Guidance responsive-table) */
    .dp-table-wrapper {
      overflow: auto;
      max-inline-size: 100%;
      container-type: inline-size;
    }

    .dp-table-wrapper:focus-visible {
      outline: 3px solid var(--dp-accent);
      outline-offset: -3px;
    }

    .dp-table {
      width: 100%;
      border-collapse: separate;
      border-spacing: 0;
      margin: 0;
      font-size: 0.825rem;
      --label-2: "Paket";
      --label-3: "Tagihan & Penyesuaian";
      --label-4: "Total Tagihan";
      --label-5: "Periode";
      --label-6: "Status";
      --label-7: "Aksi";
    }

    .dp-table thead {
      position: sticky;
      inset-block-start: 0;
      z-index: 2;
    }

    .dp-table thead th {
      background: var(--dp-bg-subtle);
      color: var(--dp-text-muted);
      font-size: 0.7rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.05em;
      padding: 0.8rem 1rem;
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
      padding: 0.85rem 1rem;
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

    .dp-cell-end {
      text-align: right;
    }

    .dp-cell-center {
      text-align: center;
    }

    /* Leading Customer Cell with Expand Toggle */
    .dp-cust-wrap {
      display: flex;
      align-items: flex-start;
      gap: 0.65rem;
    }

    .dp-expand-btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 30px;
      height: 30px;
      margin-top: 0.05rem;
      border-radius: 8px;
      border: 1px solid var(--dp-border-strong);
      background: #ffffff;
      color: var(--dp-text-secondary);
      cursor: pointer;
      flex-shrink: 0;
      transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
    }

    .dp-expand-btn:hover {
      background: var(--dp-accent-soft);
      border-color: #c7d2fe;
      color: var(--dp-accent);
    }

    .dp-expand-btn[aria-expanded="true"] {
      background: var(--dp-accent-soft);
      border-color: var(--dp-accent);
      color: var(--dp-accent);
    }

    .dp-expand-btn:focus-visible {
      outline: 3px solid var(--dp-accent);
      outline-offset: 1px;
    }

    .dp-expand-icon {
      font-size: 1.15rem;
      line-height: 1;
      transition: transform 0.18s ease;
    }

    .dp-expand-btn[aria-expanded="true"] .dp-expand-icon {
      transform: rotate(90deg);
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

    /* Adjustment Pills (Opsi A) */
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

    .dp-badge--warn {
      background: var(--dp-warn-bg);
      border-color: var(--dp-warn-border);
      color: var(--dp-warn-text);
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

    .dp-icon-btn:focus-visible {
      outline: 3px solid var(--dp-accent);
      outline-offset: 1px;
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

    .dp-icon-btn--pay:hover {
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

    .dp-icon-btn--wa {
      background: var(--dp-warn-bg);
      border-color: var(--dp-warn-border);
      color: var(--dp-warn-text);
    }

    .dp-icon-btn--wa:hover {
      background: #fef3c7;
      color: var(--dp-warn-text);
    }

    .dp-icon-btn--sync {
      background: var(--dp-accent-soft);
      border-color: #c7d2fe;
      color: var(--dp-accent);
    }

    .dp-icon-btn--sync:hover {
      background: #e0e7ff;
      color: var(--dp-accent-hover);
    }

    .dp-icon-btn--discount {
      background: #f5f3ff;
      border-color: #ddd6fe;
      color: #5b21b6;
    }

    .dp-icon-btn--discount:hover {
      background: #ede9fe;
      color: #4c1d95;
    }

    .dp-icon-btn--bundle {
      background: #ecfeff;
      border-color: #a5f3fc;
      color: #0e7490;
    }

    .dp-icon-btn--bundle:hover {
      background: #cffafe;
      color: #155e75;
    }

    .dp-bundle-list {
      display: flex;
      flex-direction: column;
      gap: 0.5rem;
      max-height: 280px;
      overflow-y: auto;
    }

    .dp-bundle-item {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 0.75rem;
      padding: 0.65rem 0.85rem;
      border-radius: 10px;
      border: 1px solid var(--dp-border);
      background: var(--dp-bg-card);
      cursor: pointer;
    }

    .dp-bundle-item:hover {
      border-color: #a5b4fc;
      background: #f8fafc;
    }

    .dp-discount-presets {
      display: flex;
      flex-wrap: wrap;
      gap: 0.4rem;
      margin-top: 0.45rem;
    }

    .dp-preset-btn {
      padding: 0.3rem 0.65rem;
      border-radius: 999px;
      border: 1px solid #cbd5e1;
      background: #f8fafc;
      color: #1e293b;
      font-size: 0.75rem;
      font-weight: 700;
      cursor: pointer;
      transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
    }

    .dp-preset-btn:hover {
      background: #eef2ff;
      border-color: #a5b4fc;
      color: #3730a3;
    }

    .dp-preset-btn.is-active {
      background: #4f46e5;
      border-color: #4f46e5;
      color: #ffffff;
    }

    .dp-preset-btn:focus-visible {
      outline: 3px solid var(--dp-accent);
      outline-offset: 1px;
    }

    .dp-check-inline {
      display: flex;
      align-items: flex-start;
      gap: 0.55rem;
      padding: 0.75rem 0.9rem;
      border-radius: 10px;
      border: 1px solid var(--dp-border);
      background: var(--dp-bg-subtle);
      cursor: pointer;
    }

    .dp-check-inline-title {
      display: block;
      font-size: 0.8125rem;
      font-weight: 700;
      color: var(--dp-text-primary);
    }

    .dp-check-inline-sub {
      display: block;
      font-size: 0.74rem;
      color: var(--dp-text-muted);
      margin-top: 0.15rem;
      line-height: 1.4;
    }

    /* Collapsible Detail Row */
    .dp-table tbody tr.dp-detail-row[hidden] {
      display: none !important;
    }

    .dp-table tbody td.dp-detail-cell {
      padding: 0;
      background: var(--dp-bg-subtle);
      border-bottom: 1px solid var(--dp-border);
    }

    .dp-detail-panel {
      padding: 1rem 1.25rem;
      border-top: 1px solid var(--dp-border);
    }

    .dp-detail-grid {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 0.9rem;
    }

    @media (max-width: 991.98px) {
      .dp-detail-grid {
        grid-template-columns: 1fr;
      }
    }

    .dp-detail-card {
      background: #ffffff;
      border: 1px solid var(--dp-border);
      border-radius: var(--dp-radius-md);
      padding: 0.9rem 1rem;
      display: flex;
      flex-direction: column;
      gap: 0.65rem;
    }

    .dp-detail-head {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 0.5rem;
      padding-bottom: 0.5rem;
      border-bottom: 1px solid #f1f5f9;
      font-size: 0.74rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.04em;
      color: var(--dp-text-secondary);
    }

    .dp-kv-grid {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 0.5rem 0.85rem;
    }

    @media (max-width: 575.98px) {
      .dp-kv-grid {
        grid-template-columns: 1fr;
      }
    }

    .dp-kv-item {
      display: flex;
      flex-direction: column;
      gap: 0.1rem;
      min-width: 0;
    }

    .dp-kv-item--full {
      grid-column: 1 / -1;
    }

    .dp-kv-label {
      font-size: 0.69rem;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.03em;
      color: var(--dp-text-muted);
    }

    .dp-kv-value {
      font-size: 0.8rem;
      font-weight: 600;
      color: var(--dp-text-primary);
      word-break: break-word;
    }

    .dp-breakdown {
      background: var(--dp-bg-subtle);
      border: 1px solid var(--dp-border);
      border-radius: 9px;
      padding: 0.65rem 0.8rem;
      display: flex;
      flex-direction: column;
      gap: 0.3rem;
      font-size: 0.78rem;
    }

    .dp-breakdown-row {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 0.75rem;
      color: var(--dp-text-secondary);
    }

    .dp-breakdown-row--total {
      margin-top: 0.2rem;
      padding-top: 0.4rem;
      border-top: 1px dashed var(--dp-border-strong);
      color: var(--dp-text-primary);
      font-weight: 800;
      font-size: 0.82rem;
    }

    .dp-link-row {
      display: flex;
      align-items: center;
      gap: 0.4rem;
    }

    /* Stacked Mobile Card Table below 820px container width */
    @container (width < 820px) {
      .dp-table,
      .dp-table thead,
      .dp-table tbody,
      .dp-table tr,
      .dp-table th,
      .dp-table td {
        display: block;
      }

      .dp-table thead {
        display: none;
      }

      .dp-table tbody {
        padding: 0.85rem;
        display: flex;
        flex-direction: column;
        gap: 0.85rem;
        background: var(--dp-bg-subtle);
      }

      .dp-table tbody tr.dp-main-row {
        border: 1px solid var(--dp-border);
        border-radius: var(--dp-radius-md);
        overflow: hidden;
        background: #ffffff;
        box-shadow: var(--dp-shadow-sm);
      }

      .dp-table tbody tr.dp-main-row.dp-row-trashed {
        border-color: var(--dp-danger-border);
      }

      .dp-table tbody tr.dp-main-row th {
        position: sticky;
        inset-block-start: 0;
        z-index: 1;
        background: #f8fafc;
        border-bottom: 1px solid var(--dp-border);
        padding: 0.75rem 0.9rem;
      }

      .dp-table tbody tr.dp-main-row td {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 0.75rem;
        padding: 0.55rem 0.9rem;
        text-align: right;
        border-bottom: 1px solid #f1f5f9;
      }

      .dp-table tbody tr.dp-main-row td::before {
        font-size: 0.7rem;
        font-weight: 700;
        color: var(--dp-text-muted);
        text-transform: uppercase;
        letter-spacing: 0.03em;
        text-align: left;
        flex-shrink: 0;
      }

      .dp-table tbody tr.dp-main-row td:nth-child(2)::before { content: var(--label-2); }
      .dp-table tbody tr.dp-main-row td:nth-child(3)::before { content: var(--label-3); }
      .dp-table tbody tr.dp-main-row td:nth-child(4)::before { content: var(--label-4); }
      .dp-table tbody tr.dp-main-row td:nth-child(5)::before { content: var(--label-5); }
      .dp-table tbody tr.dp-main-row td:nth-child(6)::before { content: var(--label-6); }
      .dp-table tbody tr.dp-main-row td:nth-child(7)::before { content: var(--label-7); }

      .dp-adj-list {
        justify-content: flex-end;
      }

      .dp-table tbody tr.dp-detail-row {
        margin-top: -0.55rem;
        border: 1px solid #c7d2fe;
        border-radius: var(--dp-radius-md);
        overflow: hidden;
        background: var(--dp-bg-subtle);
      }

      .dp-table tbody tr.dp-detail-row td.dp-detail-cell {
        display: block;
        text-align: left;
        padding: 0;
        border-bottom: 0;
      }

      .dp-table tbody tr.dp-detail-row td.dp-detail-cell::before {
        content: none;
      }

      .dp-detail-panel {
        padding: 0.85rem;
      }

      .dp-cell-center,
      .dp-cell-end {
        text-align: right;
      }
    }

    /* Loading Skeleton */
    .dp-loading-wrap {
      padding: 1.15rem 1.35rem;
    }

    .dp-skeleton-row {
      display: grid;
      grid-template-columns: 2.4fr 1.2fr 1.6fr 1.2fr 1fr 1fr 1.2fr;
      gap: 0.85rem;
      padding: 0.85rem 0;
      border-bottom: 1px solid #f1f5f9;
      align-items: center;
    }

    .dp-skeleton-bar {
      height: 14px;
      border-radius: 6px;
      background: #e2e8f0;
      animation: dp-pulse 1.4s ease-in-out infinite;
    }

    @keyframes dp-pulse {
      0%, 100% { opacity: 0.55; }
      50% { opacity: 1; }
    }

    /* Empty State */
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

    /* Pagination Footer */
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

    .dp-page-list {
      display: inline-flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 0.3rem;
      list-style: none;
      margin: 0;
      padding: 0;
    }

    .dp-page-btn {
      min-width: 34px;
      height: 34px;
      padding: 0 0.65rem;
      border-radius: 8px;
      border: 1px solid var(--dp-border-strong);
      background: #ffffff;
      color: var(--dp-text-secondary);
      font-size: 0.78rem;
      font-weight: 600;
      text-decoration: none;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
    }

    .dp-page-btn:hover:not(.is-disabled):not(.is-active) {
      background: #f1f5f9;
      color: var(--dp-text-primary);
    }

    .dp-page-btn.is-active {
      background: var(--dp-accent);
      border-color: var(--dp-accent);
      color: #ffffff;
      cursor: default;
    }

    .dp-page-btn.is-disabled {
      opacity: 0.45;
      pointer-events: none;
    }

    .dp-page-ellipsis {
      padding: 0 0.35rem;
      color: var(--dp-text-muted);
    }

    /* Payment Confirmation & Export Modals (Immune to Sneat .btn-close offset) */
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

    .dp-modal-close:focus-visible {
      outline: 3px solid var(--dp-accent);
      outline-offset: 1px;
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

    .dp-textarea {
      width: 100%;
      padding: 0.55rem 0.75rem;
      border-radius: 9px;
      border: 1px solid var(--dp-border-strong);
      background: #ffffff;
      color: var(--dp-text-primary);
      font-size: 0.8125rem;
      line-height: 1.5;
      resize: vertical;
      transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }

    .dp-textarea:focus {
      outline: none;
      border-color: var(--dp-accent);
      box-shadow: 0 0 0 3px rgba(67, 56, 202, 0.14);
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

    .dp-check-tile.is-checked,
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
      width: 145px;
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

    .dp-modal-footer > * {
      margin: 0 !important;
    }

    @media (max-width: 575.98px) {
      .dp-modal-footer {
        flex-direction: column-reverse;
        align-items: stretch;
      }

      .dp-modal-footer .dp-btn {
        width: 100%;
      }
    }

    /* Unified SweetAlert2 Dialog Styling (Matches dp-modal-* & reminder-dialog) */
    .dp-swal-popup {
      border-radius: var(--dp-radius-lg) !important;
      border: 1px solid var(--dp-border) !important;
      padding: 0 !important;
      width: min(490px, calc(100vw - 24px)) !important;
      box-shadow: 0 24px 48px -16px rgba(15, 23, 42, 0.28) !important;
      overflow: hidden !important;
      background: #ffffff !important;
      color: var(--dp-text-primary) !important;
    }

    .dp-swal-html {
      margin: 0 !important;
      padding: 0 !important;
      text-align: left !important;
      color: var(--dp-text-primary) !important;
    }

    .dp-swal-actions {
      margin: 0 !important;
      padding: 0.9rem 1.35rem !important;
      width: 100% !important;
      justify-content: flex-end !important;
      gap: 0.55rem !important;
      background: var(--dp-bg-subtle) !important;
      border-top: 1px solid var(--dp-border) !important;
    }

    .dp-swal-head {
      display: flex;
      align-items: flex-start;
      gap: 0.85rem;
      padding: 1.15rem 1.35rem 1rem;
      border-bottom: 1px solid var(--dp-border);
      background: #ffffff;
    }

    .dp-swal-icon {
      width: 40px;
      height: 40px;
      border-radius: 11px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 1.3rem;
      flex-shrink: 0;
    }

    .dp-swal-icon--indigo {
      background: var(--dp-accent-soft);
      border: 1px solid #c7d2fe;
      color: var(--dp-accent);
    }

    .dp-swal-icon--warn {
      background: var(--dp-warn-bg);
      border: 1px solid var(--dp-warn-border);
      color: var(--dp-warn-text);
    }

    .dp-swal-title {
      font-size: 1rem;
      font-weight: 800;
      color: var(--dp-text-primary);
      margin: 0;
      line-height: 1.3;
    }

    .dp-swal-sub {
      font-size: 0.78rem;
      color: var(--dp-text-muted);
      margin: 0.2rem 0 0;
      line-height: 1.45;
    }

    .dp-swal-body {
      padding: 1.1rem 1.35rem;
      display: flex;
      flex-direction: column;
      gap: 0.85rem;
    }

    .dp-confirm-ledger {
      margin: 0;
      padding: 0.8rem 0.95rem;
      border-radius: 10px;
      background: var(--dp-bg-subtle);
      border: 1px solid var(--dp-border);
      display: flex;
      flex-direction: column;
      gap: 0.45rem;
    }

    .dp-confirm-row {
      display: flex;
      align-items: baseline;
      justify-content: space-between;
      gap: 0.85rem;
      font-size: 0.8125rem;
      line-height: 1.4;
    }

    .dp-confirm-row dt {
      font-weight: 500;
      color: var(--dp-text-muted);
      margin: 0;
      flex-shrink: 0;
    }

    .dp-confirm-row dd {
      font-weight: 600;
      color: var(--dp-text-primary);
      margin: 0;
      text-align: right;
      word-break: break-word;
    }

    .dp-confirm-row dd.is-muted {
      color: var(--dp-text-muted);
      font-weight: 500;
    }

    .dp-confirm-row dd.is-credit {
      color: var(--dp-success-text);
    }

    .dp-confirm-total {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 0.75rem;
      padding: 0.85rem 1rem;
      border-radius: 10px;
      background: var(--dp-accent-soft);
      border: 1px solid #c7d2fe;
    }

    .dp-confirm-total-label {
      font-size: 0.78rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.04em;
      color: var(--dp-accent);
    }

    .dp-confirm-total-val {
      font-size: 1.15rem;
      font-weight: 800;
      color: var(--dp-accent);
    }

    @media (max-width: 575.98px) {
      .dp-swal-actions {
        flex-direction: column-reverse !important;
        align-items: stretch !important;
      }

      .dp-swal-actions .dp-btn {
        width: 100%;
      }
    }

    /* Toast Notification */
    .dp-toast-container {
      position: fixed;
      inset-block-start: 1.25rem;
      inset-inline-end: 1.25rem;
      z-index: 1090;
      display: flex;
      flex-direction: column;
      gap: 0.5rem;
      max-width: min(380px, calc(100vw - 2rem));
      pointer-events: none;
    }

    .dp-toast {
      pointer-events: auto;
      display: flex;
      align-items: flex-start;
      gap: 0.6rem;
      padding: 0.8rem 1rem;
      border-radius: var(--dp-radius-md);
      background: #ffffff;
      border: 1px solid var(--dp-border);
      box-shadow: 0 10px 25px rgba(15, 23, 42, 0.12);
      font-size: 0.82rem;
      font-weight: 500;
      color: var(--dp-text-primary);
    }

    .dp-toast--success { border-inline-start: 4px solid var(--dp-success-text); }
    .dp-toast--error { border-inline-start: 4px solid var(--dp-danger-text); }
    .dp-toast--info { border-inline-start: 4px solid var(--dp-accent); }

    /* Native modal Broadcast Reminder: dial ENERGY 1 / RHYTHM 2 / MOTION 1 */
    .reminder-dialog {
      margin: auto;
      padding: 0;
      border: 1px solid #CBD5E1;
      border-radius: 14px;
      width: min(540px, calc(100vw - 24px));
      max-width: 100%;
      max-height: calc(100dvh - 32px);
      background: #FFFFFF;
      color: #1E293B;
      box-shadow: 0 20px 44px -16px rgba(15, 23, 42, 0.24);
      overflow: hidden;
    }

    .reminder-dialog[open] {
      display: flex;
      flex-direction: column;
    }

    .reminder-dialog:modal {
      overscroll-behavior: contain;
    }

    .reminder-dialog::backdrop {
      background: rgba(15, 23, 42, 0.52);
      overflow: hidden;
      overscroll-behavior: contain;
    }

    .reminder-dialog__header {
      display: flex;
      align-items: flex-start;
      justify-content: space-between;
      gap: 12px;
      padding: 18px 20px 14px;
      border-bottom: 1px solid #E2E8F0;
      background: #FFFFFF;
    }

    .reminder-dialog__title-wrap {
      display: flex;
      align-items: flex-start;
      gap: 12px;
      min-width: 0;
    }

    .reminder-dialog__icon {
      width: 40px;
      height: 40px;
      flex-shrink: 0;
      border-radius: 10px;
      background: #F0FDFA;
      border: 1px solid #99F6E4;
      color: #0F766E;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 1.25rem;
    }

    .reminder-dialog__title {
      margin: 0;
      font-size: 1.05rem;
      font-weight: 700;
      line-height: 1.35;
      color: #1E293B;
    }

    .reminder-dialog__subtitle {
      margin: 2px 0 0;
      font-size: 0.8125rem;
      line-height: 1.45;
      color: #475569;
    }

    .reminder-dialog__close {
      min-width: 44px;
      min-height: 44px;
      margin: -6px -8px -6px 0;
      border: 1px solid transparent;
      border-radius: 8px;
      background: transparent;
      color: #475569;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 1.35rem;
      cursor: pointer;
      transition: background-color 0.15s ease, color 0.15s ease;
    }

    .reminder-dialog__close:hover {
      background: #F1F5F9;
      color: #1E293B;
    }

    .reminder-dialog__close[aria-disabled="true"] {
      opacity: 0.4;
      cursor: not-allowed;
    }

    .reminder-dialog__body {
      padding: 18px 20px;
      overflow-y: auto;
      overflow-x: hidden;
      flex: 1 1 auto;
    }

    .reminder-dialog__footer {
      display: flex;
      align-items: center;
      justify-content: flex-end;
      gap: 10px;
      padding: 14px 20px;
      border-top: 1px solid #E2E8F0;
      background: #F8FAFC;
    }

    .reminder-dialog :is(button, a, summary):focus-visible {
      outline: 3px solid #0F766E;
      outline-offset: 2px;
    }

    .reminder-btn {
      min-height: 44px;
      padding: 0 18px;
      border-radius: 8px;
      font-size: 0.875rem;
      font-weight: 600;
      line-height: 1.2;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      cursor: pointer;
      text-decoration: none;
      transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
    }

    .reminder-btn--primary {
      background: #0F766E;
      border: 1px solid #0F766E;
      color: #FFFFFF;
    }

    .reminder-btn--primary:hover {
      background: #115E59;
      border-color: #115E59;
      color: #FFFFFF;
    }

    .reminder-btn--secondary {
      background: #FFFFFF;
      border: 1px solid #64748B;
      color: #1E293B;
    }

    .reminder-btn--secondary:hover {
      background: #F1F5F9;
      color: #1E293B;
    }

    .reminder-btn--ghost {
      background: #F1F5F9;
      border: 1px solid #CBD5E1;
      color: #1E293B;
    }

    .reminder-btn--ghost:hover {
      background: #E2E8F0;
      color: #1E293B;
    }

    .reminder-hero-stat {
      padding: 16px 18px;
      border-radius: 10px;
      background: #F0FDFA;
      border: 1px solid #99F6E4;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 14px;
      margin-bottom: 12px;
    }

    .reminder-hero-stat__label {
      font-size: 0.8125rem;
      font-weight: 600;
      color: #0F766E;
      margin-bottom: 2px;
    }

    .reminder-hero-stat__value {
      font-size: 1.5rem;
      font-weight: 700;
      line-height: 1.2;
      color: #1E293B;
      font-variant-numeric: tabular-nums;
    }

    .reminder-hero-stat__meta {
      font-size: 0.75rem;
      font-weight: 600;
      color: #0F766E;
      background: #FFFFFF;
      border: 1px solid #99F6E4;
      border-radius: 6px;
      padding: 6px 10px;
      white-space: nowrap;
    }

    .reminder-substats {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 10px;
      margin-bottom: 14px;
    }

    .reminder-substat {
      padding: 10px 12px;
      border-radius: 8px;
      background: #F8FAFC;
      border: 1px solid #E2E8F0;
    }

    .reminder-substat__label {
      font-size: 0.75rem;
      color: #475569;
      margin-bottom: 2px;
    }

    .reminder-substat__value {
      font-size: 1rem;
      font-weight: 700;
      color: #1E293B;
      font-variant-numeric: tabular-nums;
    }

    .reminder-ledger {
      margin: 0 0 14px;
      padding: 12px 14px;
      border-radius: 8px;
      background: #F8FAFC;
      border: 1px solid #E2E8F0;
      display: flex;
      flex-direction: column;
      gap: 8px;
    }

    .reminder-ledger__row {
      display: flex;
      justify-content: space-between;
      align-items: baseline;
      gap: 12px;
      font-size: 0.8125rem;
    }

    .reminder-ledger__row dt {
      font-weight: 500;
      color: #475569;
      margin: 0;
      flex-shrink: 0;
    }

    .reminder-ledger__row dd {
      font-weight: 600;
      color: #1E293B;
      margin: 0;
      text-align: right;
      word-break: break-word;
    }

    .reminder-preview {
      border: 1px solid #E2E8F0;
      border-radius: 8px;
      background: #FFFFFF;
    }

    .reminder-preview summary {
      padding: 10px 14px;
      font-size: 0.8125rem;
      font-weight: 600;
      color: #1E293B;
      cursor: pointer;
      list-style: none;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 8px;
      min-height: 44px;
    }

    .reminder-preview summary::-webkit-details-marker {
      display: none;
    }

    .reminder-preview summary::after {
      content: '\ea4a';
      font-family: 'boxicons';
      font-size: 1.1rem;
      color: #475569;
      transition: transform 0.15s ease;
    }

    .reminder-preview[open] summary::after {
      transform: rotate(180deg);
    }

    .reminder-preview__body {
      padding: 12px 14px;
      border-top: 1px solid #E2E8F0;
      background: #F8FAFC;
      font-size: 0.8125rem;
      line-height: 1.55;
      color: #1E293B;
    }

    .reminder-preview__vars {
      color: #0F766E;
      font-weight: 600;
    }

    .reminder-state-panel {
      text-align: center;
      padding: 16px 8px;
    }

    .reminder-state-panel__badge {
      width: 48px;
      height: 48px;
      margin: 0 auto 12px;
      border-radius: 12px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 1.5rem;
    }

    .reminder-state-panel__badge--info { background: #F1F5F9; color: #1E293B; }
    .reminder-state-panel__badge--error { background: #FEF2F2; color: #B91C1C; }
    .reminder-state-panel__badge--success { background: #F0FDF4; color: #15803D; }
    .reminder-state-panel__badge--warning { background: #FFFBEB; color: #92400E; }

    .reminder-state-panel__heading {
      font-size: 1rem;
      font-weight: 700;
      color: #1E293B;
      margin: 0 0 6px;
    }

    .reminder-state-panel__desc {
      font-size: 0.875rem;
      line-height: 1.5;
      color: #475569;
      margin: 0 auto;
      max-width: 42ch;
    }

    .reminder-spinner {
      width: 36px;
      height: 36px;
      margin: 0 auto 14px;
      border: 3px solid #E2E8F0;
      border-top-color: #0F766E;
      border-radius: 50%;
      animation: reminder-spin 0.8s linear infinite;
    }

    @keyframes reminder-spin {
      to { transform: rotate(360deg); }
    }

    .reminder-progress-head {
      display: flex;
      justify-content: space-between;
      align-items: baseline;
      gap: 12px;
      margin-bottom: 8px;
      font-size: 0.875rem;
      color: #1E293B;
      font-variant-numeric: tabular-nums;
    }

    .reminder-progress-track {
      height: 10px;
      border-radius: 999px;
      background: #E2E8F0;
      overflow: hidden;
      margin-bottom: 16px;
    }

    .reminder-progress-fill {
      height: 100%;
      width: 0%;
      background: #0F766E;
      border-radius: 999px;
      transition: width 0.25s ease;
    }

    .reminder-metrics-3 {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 10px;
      margin-top: 14px;
    }

    .reminder-metric-pill {
      padding: 10px;
      border-radius: 8px;
      border: 1px solid transparent;
      text-align: left;
    }

    .reminder-metric-pill--sent { background: #F0FDF4; border-color: #BBF7D0; color: #15803D; }
    .reminder-metric-pill--skipped { background: #FFFBEB; border-color: #FDE68A; color: #92400E; }
    .reminder-metric-pill--failed { background: #FEF2F2; border-color: #FECACA; color: #B91C1C; }

    .reminder-metric-pill__label {
      display: flex;
      align-items: center;
      gap: 4px;
      font-size: 0.75rem;
      font-weight: 600;
      margin-bottom: 2px;
    }

    .reminder-metric-pill__val {
      font-size: 1.15rem;
      font-weight: 700;
      font-variant-numeric: tabular-nums;
    }

    .reminder-notice {
      margin: 14px 0 0;
      padding: 10px 12px;
      border-radius: 8px;
      background: #F8FAFC;
      border: 1px solid #E2E8F0;
      font-size: 0.8125rem;
      color: #475569;
      display: flex;
      align-items: flex-start;
      gap: 8px;
    }

    @media (max-width: 576px) {
      #btnBroadcastReminder {
        min-height: 44px;
      }

      .reminder-dialog {
        width: calc(100vw - 16px);
        max-height: calc(100dvh - 20px);
      }

      .reminder-dialog__header,
      .reminder-dialog__body,
      .reminder-dialog__footer {
        padding-left: 16px;
        padding-right: 16px;
      }

      .reminder-hero-stat {
        flex-direction: column;
        align-items: flex-start;
      }

      .reminder-substats,
      .reminder-metrics-3 {
        grid-template-columns: 1fr;
      }

      .reminder-dialog__footer {
        flex-direction: column-reverse;
        align-items: stretch;
      }

      .reminder-btn {
        width: 100%;
      }
    }

    @media (prefers-reduced-motion: reduce) {
      .dp-skeleton-bar {
        animation: none;
        opacity: 0.75;
      }

      .dp-expand-icon,
      .reminder-spinner,
      .reminder-progress-fill,
      .reminder-preview summary::after,
      .reminder-btn,
      .reminder-dialog__close {
        animation: none;
        transition: none;
      }
    }
  </style>
@endsection

@section('content')
  @php
    if (function_exists('setlocale')) {
      setlocale(LC_TIME, 'id_ID.UTF-8', 'id_ID', 'id');
    }
    $currentMonthNum = (int) date('n');
    $currentYearNum = (int) date('Y');
    $monthsMap = [
      '01' => 'Januari',
      '02' => 'Februari',
      '03' => 'Maret',
      '04' => 'April',
      '05' => 'Mei',
      '06' => 'Juni',
      '07' => 'Juli',
      '08' => 'Agustus',
      '09' => 'September',
      '10' => 'Oktober',
      '11' => 'November',
      '12' => 'Desember',
    ];
    $activeMonthLabel = !empty($bulan)
      ? \Carbon\Carbon::create()->month((int) $bulan)->locale('id')->translatedFormat('F')
      : null;
    $currentMonthLabel = \Carbon\Carbon::now()->locale('id')->translatedFormat('F');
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
              <li><a href="/corp/pendapatan">Langganan</a></li>
              <li class="dp-breadcrumb-sep" aria-hidden="true">/</li>
              <li aria-current="page">Personal</li>
            </ol>
          </nav>
          <h1 class="dp-page-title">Data Pendapatan Langganan</h1>
          <p class="dp-page-subtitle">
            Kelola daftar tagihan pelanggan aktif, konfirmasi pembayaran, dan kirim pengingat tagihan WhatsApp.
          </p>
        </div>
      </div>

      <div class="dp-header-actions">
        <a href="/data/pembayaran" class="dp-btn dp-btn--secondary">
          <i class="bx bx-wallet-alt" aria-hidden="true"></i>
          <span>Data Pembayaran</span>
        </a>
        <button type="button" class="dp-btn dp-btn--secondary" id="btn-tutorial-wa"
          data-bs-toggle="tooltip" data-bs-placement="bottom" title="Panduan Kirim WhatsApp">
          <i class="bx bx-help-circle" aria-hidden="true"></i>
          <span>Panduan WA</span>
        </button>
      </div>
    </header>

    <!-- 4 Symmetrical KPI Summary Cards -->
    <section class="dp-kpi-grid" aria-label="Ringkasan pendapatan langganan">
      <div class="dp-kpi-card">
        <div class="dp-kpi-top">
          <span class="dp-kpi-label">Total Pendapatan</span>
          <span class="dp-kpi-icon dp-kpi-icon--emerald" aria-hidden="true"><i class="bx bx-trending-up"></i></span>
        </div>
        <div>
          <div class="dp-kpi-value dp-tabular">Rp {{ number_format($pembayaran ?? 0, 0, ',', '.') }}</div>
          <div class="dp-kpi-meta">Akumulasi langganan tahun {{ $currentYearNum }}</div>
        </div>
      </div>

      <a href="/data/pembayaran" class="dp-kpi-card" data-bs-toggle="tooltip" data-bs-placement="bottom"
        title="Buka halaman detail pembayaran">
        <div class="dp-kpi-top">
          <span class="dp-kpi-label">Jumlah Pembayaran</span>
          <span class="dp-kpi-icon dp-kpi-icon--indigo" aria-hidden="true"><i class="bx bx-calendar-check"></i></span>
        </div>
        <div>
          <div id="monthlyRevenueValue" class="dp-kpi-value dp-tabular">Rp {{ number_format($monthlyRevenue ?? 0, 0, ',', '.') }}</div>
          <div class="dp-kpi-meta dp-kpi-meta--link">
            <span>Lihat detail pembayaran</span>
            <i class="bx bx-right-arrow-alt" aria-hidden="true"></i>
          </div>
        </div>
      </a>

      <div class="dp-kpi-card">
        <div class="dp-kpi-top">
          <span class="dp-kpi-label">Pendapatan Tertunda</span>
          <span class="dp-kpi-icon dp-kpi-icon--amber" aria-hidden="true"><i class="bx bx-time-five"></i></span>
        </div>
        <div>
          <div id="pendingRevenueValue" class="dp-kpi-value dp-tabular">Rp {{ number_format($pendingRevenue ?? 0, 0, ',', '.') }}</div>
          <div class="dp-kpi-meta">Total invoice berstatus belum bayar</div>
        </div>
      </div>

      <div class="dp-kpi-card">
        <div class="dp-kpi-top">
          <span class="dp-kpi-label">Pelanggan Belum Bayar</span>
          <span class="dp-kpi-icon dp-kpi-icon--rose" aria-hidden="true"><i class="bx bx-user-check"></i></span>
        </div>
        <div>
          <div class="dp-kpi-value dp-tabular">{{ number_format($countInvoiceAll ?? 0, 0, ',', '.') }}</div>
          <div class="dp-kpi-meta">Pelanggan aktif belum lunas tahun {{ $currentYearNum }}</div>
        </div>
      </div>
    </section>

    <!-- Main Unified Workspace Card -->
    <section class="dp-surface-card" id="invoiceTable" aria-label="Filter dan daftar invoice langganan">
      <!-- Filter Section -->
      <search class="dp-filter-section" aria-label="Filter daftar invoice pelanggan">
        <form id="filterForm" class="dp-filter-grid">
          <div class="dp-field dp-col-search">
            <label for="searchInput">Pencarian Pelanggan</label>
            <div class="dp-search-wrap">
              <i class="bx bx-search dp-search-icon" aria-hidden="true"></i>
              <input type="search" id="searchInput" name="search" value="{{ $search ?? '' }}"
                placeholder="Cari NIK, nama customer, HP, alamat, atau paket..."
                class="dp-input dp-input--with-icon" autocomplete="off">
            </div>
          </div>

          <div class="dp-field dp-col-agen">
            <label for="agen_id">Agen</label>
            <select name="agen_id" id="agen_id" class="dp-select">
              <option value="">Semua Agen</option>
              @foreach ($agents as $agent)
                <option value="{{ $agent->id }}" {{ (isset($agen_id) && $agen_id == $agent->id) ? 'selected' : '' }}>
                  {{ $agent->name }}
                </option>
              @endforeach
            </select>
          </div>

          <div class="dp-field dp-col-bulan">
            <label for="bulan">Bulan</label>
            <select name="bulan" id="bulan" class="dp-select">
              <option value="">Semua Bulan</option>
              @for ($i = 1; $i <= 12; $i++)
                <option value="{{ $i }}" {{ (isset($bulan) && $bulan == $i) ? 'selected' : (($bulan === null || $bulan === '') && $i == $currentMonthNum ? 'selected' : '') }}>
                  {{ \Carbon\Carbon::create()->month($i)->locale('id')->translatedFormat('F') }}
                </option>
              @endfor
            </select>
          </div>

          <div class="dp-field dp-col-tahun">
            <label for="tahun">Tahun</label>
            <select name="tahun" id="tahun" class="dp-select">
              <option value="">Semua Tahun</option>
              @for ($i = $currentYearNum + 1; $i >= $currentYearNum - 5; $i--)
                <option value="{{ $i }}" {{ (isset($tahun) && $tahun == $i) ? 'selected' : (($tahun === null || $tahun === '') && $i == $currentYearNum ? 'selected' : '') }}>
                  {{ $i }}
                </option>
              @endfor
            </select>
          </div>

          <div class="dp-field dp-col-reset">
            <button type="button" id="btnResetFilter" class="dp-btn dp-btn--secondary" title="Kembalikan filter awal">
              <i class="bx bx-rotate-left" aria-hidden="true"></i>
              <span>Reset</span>
            </button>
          </div>
        </form>

        <div class="dp-search-hint">
          <i class="bx bx-info-circle" aria-hidden="true"></i>
          <span>Tips pencarian paling akurat: ketik sebagian atau seluruh <strong>Nomor Identitas (NIK)</strong> pelanggan. Pencarian nama, HP, atau alamat bisa memunculkan beberapa data serupa.</span>
        </div>
      </search>

      <!-- Table Title & Estimasi Chip -->
      <div class="dp-table-header">
        <div class="dp-table-title-group">
          <h2 class="dp-table-title" id="invoice-title">
            Daftar Invoice Customer{{ $activeMonthLabel ? ' - ' . $activeMonthLabel : '' }}
          </h2>
          <span class="dp-estimasi-chip dp-tabular">
            <i class="bx bx-bar-chart-alt-2" aria-hidden="true"></i>
            <span>Estimasi Bulan {{ $currentMonthLabel }}: Rp {{ number_format($totalEstimasi ?? 0, 0, ',', '.') }}</span>
          </span>
        </div>
      </div>

      <!-- Operational Toolbar -->
      <div class="dp-toolbar">
        <div class="dp-toolbar-group" id="tutorial-wa-container">
          <button type="button" class="dp-btn dp-btn--primary dp-btn--sm" id="btnKirimGlobal"
            data-bs-toggle="tooltip" data-bs-placement="bottom" title="Kirim Manual Invoice Global">
            <i class="bx bx-message" aria-hidden="true"></i>
            <span>Kirim WhatsApp</span>
          </button>
          <button type="button" class="dp-btn dp-btn--teal dp-btn--sm" id="btnBroadcastReminder"
            data-bs-toggle="tooltip" data-bs-placement="bottom" title="Kirim Broadcast Reminder Pembayaran">
            <i class="bx bx-bell" aria-hidden="true"></i>
            <span>Broadcast Reminder</span>
          </button>
        </div>

        <div class="dp-toolbar-group">
          <div class="dropdown">
            <button class="dp-btn dp-btn--secondary dp-btn--sm dropdown-toggle" type="button"
              data-bs-toggle="dropdown" aria-expanded="false">
              <i class="bx bx-file" aria-hidden="true"></i>
              <span>Export Excel</span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end" style="max-height: 320px; overflow-y: auto;">
              <li><h6 class="dropdown-header">Export Semua Data</h6></li>
              <li>
                <a class="dropdown-item" href="/unpaid">
                  <i class="bx bx-download me-1"></i>Semua Pelanggan
                </a>
              </li>
              <li>
                <button type="button" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#customDateModal">
                  <i class="bx bx-calendar-event me-1"></i>Rentang Tanggal...
                </button>
              </li>
              <li><hr class="dropdown-divider"></li>
              <li><h6 class="dropdown-header">Export Berdasarkan Bulan ({{ $currentYearNum }})</h6></li>
              @foreach ($monthsMap as $num => $name)
                <li>
                  <a class="dropdown-item" href="{{ route('unpaid.bulan', ['month' => $num, 'year' => $currentYearNum]) }}">
                    <i class="bx bx-calendar me-1"></i>{{ $name }} {{ $currentYearNum }}
                  </a>
                </li>
              @endforeach
            </ul>
          </div>

          <div class="dp-entries-wrap">
            <label for="entriesPerPage" class="mb-0">Tampilkan</label>
            <select id="entriesPerPage" class="form-select dp-entries-select" style="width: auto;">
              <option value="10" selected>10</option>
              <option value="25">25</option>
              <option value="50">50</option>
              <option value="100">100</option>
              <option value="all">Semua</option>
            </select>
            <span>Entri</span>
          </div>
        </div>
      </div>

      <!-- Loading Skeleton (shown during AJAX updates) -->
      <div id="dpLoadingBox" class="dp-loading-wrap d-none" role="status" aria-live="polite">
        <div class="dp-subtext mb-2">Memuat daftar invoice pelanggan...</div>
        @for ($s = 0; $s < 5; $s++)
          <div class="dp-skeleton-row" aria-hidden="true">
            <div class="dp-skeleton-bar"></div>
            <div class="dp-skeleton-bar"></div>
            <div class="dp-skeleton-bar"></div>
            <div class="dp-skeleton-bar"></div>
            <div class="dp-skeleton-bar"></div>
            <div class="dp-skeleton-bar"></div>
            <div class="dp-skeleton-bar"></div>
          </div>
        @endfor
      </div>

      <!-- Responsive Table (Opsi A: 7 Clean Columns) -->
      <div id="tableContainer" tabindex="0" role="region" aria-labelledby="dpTableCaption" class="dp-table-wrapper">
        <table class="dp-table">
          <caption id="dpTableCaption" class="visually-hidden">
            Daftar invoice langganan pelanggan beserta rincian tagihan, periode, status, dan aksi pembayaran
          </caption>
          <thead>
            <tr>
              <th scope="col">Pelanggan</th>
              <th scope="col">Paket</th>
              <th scope="col">Tagihan &amp; Penyesuaian</th>
              <th scope="col" class="dp-align-end">Total Tagihan</th>
              <th scope="col">Periode</th>
              <th scope="col">Status</th>
              <th scope="col" class="dp-align-center">Aksi</th>
            </tr>
          </thead>
          <tbody id="tableBody">
            @forelse ($invoices ?? [] as $index => $invoice)
              @php
                $isTrashed = $invoice->customer && $invoice->customer->trashed();
                $tagihan = (float) ($invoice->tagihan ?? 0);
                $diskonPersen = (float) ($invoice->diskon_persen ?? 0);
                $diskonNominal = (float) ($invoice->diskon_nominal ?? 0);
                $diskonPersenLabel = rtrim(rtrim(number_format($diskonPersen, 2, '.', ''), '0'), '.');
                $customerDiskonPersen = (float) ($invoice->customer->diskon_persen ?? 0);
                $tambahan = (float) ($invoice->tambahan ?? 0);
                $tunggakan = (float) ($invoice->tunggakan ?? 0);
                $saldo = (float) ($invoice->saldo ?? 0);
                $totalNet = max($tagihan - $diskonNominal + $tambahan + $tunggakan - $saldo, 0);
                $periodeBulan = \Carbon\Carbon::parse($invoice->jatuh_tempo)->locale('id')->translatedFormat('F');
                $jatuhTempoFormatted = \Carbon\Carbon::parse($invoice->jatuh_tempo)->format('d-m-Y');
                $paymentUrl = url('/payment/invoice/' . encrypt($invoice->customer_id));
              @endphp
              <tr class="dp-main-row {{ $isTrashed ? 'dp-row-trashed' : '' }}">
                <th scope="row">
                  <div class="dp-cust-wrap">
                    <button type="button" class="dp-expand-btn js-toggle-invoice"
                      aria-expanded="false" aria-controls="detail-{{ $invoice->id }}"
                      title="Lihat rincian invoice"
                      aria-label="Lihat rincian invoice {{ $invoice->customer->nama_customer ?? 'Pelanggan' }}">
                      <i class="bx bx-chevron-right dp-expand-icon" aria-hidden="true"></i>
                    </button>
                    <div class="min-w-0">
                      <div class="d-flex flex-wrap align-items-center gap-1">
                        <span class="dp-cust-name">{{ $invoice->customer->nama_customer ?? 'N/A' }}</span>
                        @if ($isTrashed)
                          <span class="dp-badge dp-badge--danger">Deaktivasi</span>
                        @endif
                      </div>
                      <div class="dp-subtext">{{ Str::limit($invoice->customer->alamat ?? '-', 42) }}</div>
                    </div>
                  </div>
                </th>
                <td>
                  <span class="dp-paket-pill">{{ $invoice->paket->nama_paket ?? 'N/A' }}</span>
                </td>
                <td class="dp-tabular">
                  <div>
                    <div class="fw-semibold">Rp {{ number_format($tagihan, 0, ',', '.') }}</div>
                    @if ($diskonNominal > 0 || $tambahan > 0 || $tunggakan > 0 || $saldo > 0 || $customerDiskonPersen > 0)
                      <div class="dp-adj-list">
                        @if ($diskonNominal > 0)
                          <span class="dp-adj-pill dp-adj-pill--discount">-Diskon {{ $diskonPersenLabel }}% (Rp {{ number_format($diskonNominal, 0, ',', '.') }})</span>
                        @endif
                        @if ($customerDiskonPersen > 0)
                          <span class="dp-adj-pill dp-adj-pill--recurring" title="Diskon default pelanggan aktif untuk invoice bulan berikutnya">Berulang {{ rtrim(rtrim(number_format($customerDiskonPersen, 2, '.', ''), '0'), '.') }}%</span>
                        @endif
                        @if ($tambahan > 0)
                          <span class="dp-adj-pill dp-adj-pill--add">+Tambahan Rp {{ number_format($tambahan, 0, ',', '.') }}</span>
                        @endif
                        @if ($tunggakan > 0)
                          <span class="dp-adj-pill dp-adj-pill--arrears">+Tunggakan Rp {{ number_format($tunggakan, 0, ',', '.') }}</span>
                        @endif
                        @if ($saldo > 0)
                          <span class="dp-adj-pill dp-adj-pill--saldo">-Saldo Rp {{ number_format($saldo, 0, ',', '.') }}</span>
                        @endif
                      </div>
                    @else
                      <div class="dp-subtext">Tanpa penyesuaian</div>
                    @endif
                  </div>
                </td>
                <td class="dp-cell-end dp-tabular">
                  <div class="dp-total-net">Rp {{ number_format($totalNet, 0, ',', '.') }}</div>
                </td>
                <td class="dp-tabular">
                  <div>
                    <div class="fw-semibold">{{ $periodeBulan }}</div>
                    <div class="dp-subtext">JT: {{ $jatuhTempoFormatted }}</div>
                  </div>
                </td>
                <td>
                  @if ($invoice->status)
                    @if ($invoice->status->nama_status == 'Sudah Bayar')
                      <span class="dp-badge dp-badge--success">
                        <i class="bx bx-check-circle" aria-hidden="true"></i>{{ $invoice->status->nama_status }}
                      </span>
                    @elseif ($invoice->status->nama_status == 'Belum Bayar')
                      <span class="dp-badge dp-badge--danger">
                        <i class="bx bx-x-circle" aria-hidden="true"></i>{{ $invoice->status->nama_status }}
                      </span>
                    @elseif ($invoice->status->nama_status == 'Menunggu')
                      <span class="dp-badge dp-badge--warn">
                        <i class="bx bx-time-five" aria-hidden="true"></i>{{ $invoice->status->nama_status }}
                      </span>
                    @else
                      <span class="dp-badge dp-badge--neutral">{{ $invoice->status->nama_status }}</span>
                    @endif
                  @else
                    <span class="dp-badge dp-badge--neutral">N/A</span>
                  @endif
                </td>
                <td class="dp-cell-center">
                  <div class="dp-action-group">
                    @if ($invoice->status && $invoice->status->nama_status == 'Belum Bayar')
                      <button type="button"
                        class="dp-icon-btn dp-icon-btn--pay {{ $isTrashed ? 'disabled' : '' }}"
                        data-bs-target="#konfirmasiPembayaran{{ $invoice->id }}" data-bs-toggle="modal"
                        data-bs-placement="bottom" title="Konfirmasi Pembayaran"
                        aria-label="Konfirmasi pembayaran {{ $invoice->customer->nama_customer ?? '' }}"
                        {{ $isTrashed ? 'disabled' : '' }}>
                        <i class="bx bx-money" aria-hidden="true"></i>
                      </button>
                      <button type="button"
                        class="dp-icon-btn dp-icon-btn--discount js-open-discount-modal {{ $isTrashed ? 'disabled' : '' }}"
                        data-invoice-id="{{ $invoice->id }}"
                        data-customer-name="{{ $invoice->customer->nama_customer ?? 'N/A' }}"
                        data-paket-name="{{ $invoice->paket->nama_paket ?? 'N/A' }}"
                        data-tagihan="{{ $tagihan }}"
                        data-tambahan="{{ $tambahan }}"
                        data-tunggakan="{{ $tunggakan }}"
                        data-saldo="{{ $saldo }}"
                        data-diskon-persen="{{ $diskonPersen }}"
                        data-catatan-diskon="{{ $invoice->catatan_diskon ?? '' }}"
                        data-customer-diskon-persen="{{ $customerDiskonPersen }}"
                        data-bs-toggle="tooltip" data-bs-placement="bottom" title="Atur Diskon (%)"
                        aria-label="Atur diskon {{ $invoice->customer->nama_customer ?? '' }}"
                        {{ $isTrashed ? 'disabled' : '' }}>
                        <i class="bx bx-purchase-tag-alt" aria-hidden="true"></i>
                      </button>
                      <button type="button"
                        class="dp-icon-btn dp-icon-btn--bundle js-open-bundle-modal {{ $isTrashed ? 'disabled' : '' }}"
                        data-customer-id="{{ $invoice->customer_id }}"
                        data-invoice-id="{{ $invoice->id }}"
                        data-customer-name="{{ $invoice->customer->nama_customer ?? 'N/A' }}"
                        data-bs-toggle="tooltip" data-bs-placement="bottom" title="Gabung Invoice (1 Link)"
                        aria-label="Gabung invoice {{ $invoice->customer->nama_customer ?? '' }}"
                        {{ $isTrashed ? 'disabled' : '' }}>
                        <i class="bx bx-layer-plus" aria-hidden="true"></i>
                      </button>
                      <a href="/riwayatPembayaran/{{ $invoice->customer_id }}"
                        class="dp-icon-btn dp-icon-btn--history {{ $isTrashed ? 'disabled' : '' }}"
                        data-bs-toggle="tooltip" data-bs-placement="bottom"
                        title="Riwayat Pembayaran {{ $invoice->customer->nama_customer ?? '' }}"
                        aria-label="Riwayat pembayaran {{ $invoice->customer->nama_customer ?? '' }}"
                        @if ($isTrashed) onclick="return false;" aria-disabled="true" @endif>
                        <i class="bx bx-history" aria-hidden="true"></i>
                      </a>
                    @endif

                    <a href="/kirim/invoice/{{ $invoice->id }}"
                      class="dp-icon-btn dp-icon-btn--wa {{ $isTrashed ? 'disabled' : '' }}"
                      data-bs-toggle="tooltip" data-bs-placement="bottom" title="Kirim Invoice WhatsApp"
                      aria-label="Kirim invoice WhatsApp {{ $invoice->customer->nama_customer ?? '' }}"
                      @if ($isTrashed) onclick="return false;" aria-disabled="true" @endif>
                      <i class="bx bx-send" aria-hidden="true"></i>
                    </a>

                    <form action="{{ url('/tripay/sync-payment/' . $invoice->id) }}" method="POST" class="d-inline">
                      @csrf
                      <button type="submit"
                        class="dp-icon-btn dp-icon-btn--sync {{ $isTrashed ? 'disabled' : '' }}"
                        data-bs-toggle="tooltip" data-bs-placement="bottom" title="Sync Status Pembayaran Tripay"
                        aria-label="Sync pembayaran Tripay {{ $invoice->customer->nama_customer ?? '' }}"
                        {{ $isTrashed ? 'disabled' : '' }}>
                        <i class="bx bx-sync" aria-hidden="true"></i>
                      </button>
                    </form>
                  </div>
                </td>
              </tr>
              <tr id="detail-{{ $invoice->id }}" class="dp-detail-row" hidden>
                <td colspan="7" class="dp-detail-cell">
                  <div class="dp-detail-panel">
                    <div class="dp-detail-grid">
                      <div class="dp-detail-card">
                        <div class="dp-detail-head">
                          <span><i class="bx bx-file me-1" aria-hidden="true"></i>Ringkasan Tagihan</span>
                          <span class="dp-badge dp-badge--neutral dp-mono">#{{ $invoice->id }}</span>
                        </div>
                        <div class="dp-kv-grid">
                          <div class="dp-kv-item">
                            <span class="dp-kv-label">Pelanggan</span>
                            <span class="dp-kv-value">{{ $invoice->customer->nama_customer ?? '-' }}</span>
                          </div>
                          <div class="dp-kv-item">
                            <span class="dp-kv-label">No. Identitas (NIK)</span>
                            <span class="dp-kv-value dp-mono">{{ $invoice->customer->no_identitas ?? '-' }}</span>
                          </div>
                          <div class="dp-kv-item">
                            <span class="dp-kv-label">No. HP</span>
                            <span class="dp-kv-value dp-tabular">{{ $invoice->customer->no_hp ?? '-' }}</span>
                          </div>
                          <div class="dp-kv-item">
                            <span class="dp-kv-label">Jatuh Tempo</span>
                            <span class="dp-kv-value dp-tabular">{{ $jatuhTempoFormatted }}</span>
                          </div>
                          <div class="dp-kv-item dp-kv-item--full">
                            <span class="dp-kv-label">Alamat Lengkap</span>
                            <span class="dp-kv-value">{{ $invoice->customer->alamat ?? '-' }}</span>
                          </div>
                        </div>
                        <div class="dp-breakdown dp-tabular">
                          <div class="dp-breakdown-row">
                            <span>Tagihan Pokok</span>
                            <span>Rp {{ number_format($tagihan, 0, ',', '.') }}</span>
                          </div>
                          @if ($diskonNominal > 0)
                            <div class="dp-breakdown-row">
                              <span>Diskon ({{ $diskonPersenLabel }}%)</span>
                              <span>- Rp {{ number_format($diskonNominal, 0, ',', '.') }}</span>
                            </div>
                          @endif
                          <div class="dp-breakdown-row">
                            <span>Biaya Tambahan</span>
                            <span>Rp {{ number_format($tambahan, 0, ',', '.') }}</span>
                          </div>
                          <div class="dp-breakdown-row">
                            <span>Tunggakan</span>
                            <span>Rp {{ number_format($tunggakan, 0, ',', '.') }}</span>
                          </div>
                          <div class="dp-breakdown-row">
                            <span>Potongan Saldo</span>
                            <span>- Rp {{ number_format($saldo, 0, ',', '.') }}</span>
                          </div>
                          <div class="dp-breakdown-row dp-breakdown-row--total">
                            <span>Total Tagihan Bersih</span>
                            <span>Rp {{ number_format($totalNet, 0, ',', '.') }}</span>
                          </div>
                        </div>
                      </div>

                      <div class="dp-detail-card">
                        <div class="dp-detail-head">
                          <span><i class="bx bx-link-alt me-1" aria-hidden="true"></i>Link Pembayaran &amp; Catatan</span>
                        </div>
                        @php
                          $unpaidCount = (int) ($unpaidCountsByCustomer[$invoice->customer_id] ?? 0);
                        @endphp
                        <div class="dp-kv-item">
                          <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                            <span class="dp-kv-label">Link Halaman Bayar Pelanggan</span>
                            @if ($unpaidCount >= 2)
                              <span class="dp-badge dp-badge--info">
                                <i class="bx bx-layer" aria-hidden="true"></i>Otomatis Gabung ({{ $unpaidCount }} Tagihan)
                              </span>
                            @endif
                          </div>
                          <div class="dp-link-row mt-1">
                            <input type="text" class="dp-input dp-mono" value="{{ $paymentUrl }}"
                              id="paymentLink{{ $invoice->id }}" readonly aria-label="Link pembayaran pelanggan">
                            <button type="button" class="dp-btn dp-btn--primary dp-btn--sm"
                              onclick="copyToClipboard('paymentLink{{ $invoice->id }}')"
                              title="Salin Link Pembayaran">
                              <i class="bx bx-copy" aria-hidden="true"></i>
                              <span>Salin</span>
                            </button>
                            <a href="{{ $paymentUrl }}" target="_blank" rel="noopener noreferrer"
                              class="dp-btn dp-btn--secondary dp-btn--sm" title="Buka halaman pembayaran">
                              <i class="bx bx-link-external" aria-hidden="true"></i>
                            </a>
                          </div>
                          @if ($unpaidCount >= 2)
                            <div class="dp-subtext mt-1">Link ini otomatis membuka pembayaran gabungan untuk {{ $unpaidCount }} tagihan belum bayar.</div>
                          @endif
                        </div>
                        @if (!empty($invoice->catatan_diskon))
                          <div class="dp-kv-item mt-1">
                            <span class="dp-kv-label">Catatan Diskon</span>
                            <span class="dp-kv-value">{{ $invoice->catatan_diskon }}</span>
                          </div>
                        @endif
                        @if (!empty($invoice->keterangan))
                          <div class="dp-kv-item mt-1">
                            <span class="dp-kv-label">Keterangan Invoice</span>
                            <span class="dp-kv-value">{{ $invoice->keterangan }}</span>
                          </div>
                        @endif
                      </div>
                    </div>
                  </div>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="7" class="p-0">
                  <div class="dp-empty-box">
                    <div class="dp-empty-icon" aria-hidden="true"><i class="bx bx-receipt"></i></div>
                    <h3 class="h6 fw-bold text-dark mb-1">Tidak ada data invoice</h3>
                    <p class="dp-subtext mb-0">Belum ada data invoice langganan sesuai filter saat ini.</p>
                  </div>
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      <!-- Pagination Footer -->
      <div id="dpPaginationContainer" class="dp-pagination-bar">
        <div class="dp-tabular">
          Menampilkan data <strong>{{ $invoices->firstItem() ?? 0 }}</strong> sampai
          <strong>{{ $invoices->lastItem() ?? ($invoices->count() ?? 0) }}</strong> dari
          <strong>{{ number_format($invoices->total() ?? $invoices->count() ?? 0, 0, ',', '.') }}</strong> data
        </div>
        <nav aria-label="Navigasi halaman daftar invoice">
          <ul class="dp-page-list">
            @if ($invoices->onFirstPage())
              <li><span class="dp-page-btn is-disabled">‹ Prev</span></li>
            @else
              <li><a class="dp-page-btn ajax-pagination" href="#" data-page="{{ $invoices->currentPage() - 1 }}">‹ Prev</a></li>
            @endif

            @php
              $start = max(1, $invoices->currentPage() - 2);
              $end = min($invoices->lastPage(), $invoices->currentPage() + 2);
            @endphp

            @if ($start > 1)
              <li><a class="dp-page-btn ajax-pagination" href="#" data-page="1">1</a></li>
              @if ($start > 2)
                <li class="dp-page-ellipsis" aria-hidden="true">...</li>
              @endif
            @endif

            @for ($i = $start; $i <= $end; $i++)
              @if ($i == $invoices->currentPage())
                <li><span class="dp-page-btn is-active" aria-current="page">{{ $i }}</span></li>
              @else
                <li><a class="dp-page-btn ajax-pagination" href="#" data-page="{{ $i }}">{{ $i }}</a></li>
              @endif
            @endfor

            @if ($end < $invoices->lastPage())
              @if ($end < $invoices->lastPage() - 1)
                <li class="dp-page-ellipsis" aria-hidden="true">...</li>
              @endif
              <li><a class="dp-page-btn ajax-pagination" href="#" data-page="{{ $invoices->lastPage() }}">{{ $invoices->lastPage() }}</a></li>
            @endif

            @if ($invoices->hasMorePages())
              <li><a class="dp-page-btn ajax-pagination" href="#" data-page="{{ $invoices->currentPage() + 1 }}">Next ›</a></li>
            @else
              <li><span class="dp-page-btn is-disabled">Next ›</span></li>
            @endif
          </ul>
        </nav>
      </div>
    </section>
  </div>

  <!-- Payment Confirmation Modals Container (regenerated cleanly on AJAX updates without duplicate IDs) -->
  <div id="ajaxModalsContainer">
    @foreach ($invoices as $invoice)
      @php
        $mTagihan = (float) ($invoice->tagihan ?? 0);
        $mDiskonPersen = (float) ($invoice->diskon_persen ?? 0);
        $mDiskonNominal = (float) ($invoice->diskon_nominal ?? 0);
        $mTagihanNet = max($mTagihan - $mDiskonNominal, 0);
        $mDiskonPersenLabel = rtrim(rtrim(number_format($mDiskonPersen, 2, '.', ''), '0'), '.');
        $mTambahan = (float) ($invoice->tambahan ?? 0);
        $mTunggakan = (float) ($invoice->tunggakan ?? 0);
        $mSaldo = (float) ($invoice->saldo ?? 0);
      @endphp
      <div class="modal fade" id="konfirmasiPembayaran{{ $invoice->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered dp-modal-dialog" role="document">
          <div class="modal-content dp-modal-content">
            <div class="dp-modal-header">
              <div class="dp-modal-title-wrap">
                <span class="dp-modal-icon" aria-hidden="true"><i class="bx bx-wallet-alt"></i></span>
                <div class="min-w-0">
                  <h5 class="modal-title dp-modal-title">Konfirmasi Pembayaran</h5>
                  <p class="dp-modal-subtitle">
                    <span class="dp-modal-customer fw-bold" data-customer-name>{{ $invoice->customer->nama_customer ?? 'N/A' }}</span>
                    <span class="dp-badge dp-badge--neutral dp-mono">#{{ $invoice->id }}</span>
                    @if (!empty($invoice->paket?->nama_paket))
                      <span>{{ $invoice->paket->nama_paket }}</span>
                    @endif
                  </p>
                </div>
              </div>
              <button type="button" class="dp-modal-close" data-bs-dismiss="modal" aria-label="Tutup dialog">
                <i class="bx bx-x" aria-hidden="true"></i>
              </button>
            </div>
            <form action="/request/pembayaran/{{ $invoice->id }}" method="POST" enctype="multipart/form-data" class="dp-modal-form">
              @csrf
              <div class="dp-modal-body">
                <input type="hidden" name="invoice_id" value="{{ $invoice->id }}">

                <div class="dp-modal-grid">
                  <div>
                    <label class="dp-modal-label">Tanggal Jatuh Tempo</label>
                    <input type="date" class="dp-input dp-input--readonly dp-tabular"
                      value="{{ \Carbon\Carbon::parse($invoice->jatuh_tempo)->format('Y-m-d') }}" readonly>
                  </div>
                  <div>
                    <label class="dp-modal-label">Tipe Pembayaran</label>
                    <select name="tipe_pembayaran" class="dp-select" required>
                      <option value="">Pilih Tipe Pembayaran</option>
                      <option value="reguler" {{ $mDiskonNominal <= 0 ? '' : '' }}>Pembayaran Reguler</option>
                      <option value="diskon" {{ $mDiskonNominal > 0 ? 'selected' : '' }}>Pembayaran Diskon</option>
                    </select>
                  </div>
                </div>

                <div>
                  <div class="dp-check-head">
                    <span class="dp-modal-label mb-0">Komponen Tagihan</span>
                    <span class="dp-modal-hint mt-0">Centang komponen yang dibayarkan</span>
                  </div>
                  <div class="dp-check-grid">
                    <label class="dp-check-tile {{ $mTagihanNet <= 0 ? 'dp-check-tile--zero' : '' }}">
                      <input type="checkbox" class="form-check-input pilihan mt-1" name="bayar[]" value="tagihan"
                        data-amount="{{ $mTagihanNet }}" data-id="{{ $invoice->id }}">
                      <span>
                        <span class="dp-check-tile-label">
                          Tagihan Pokok{{ $mDiskonNominal > 0 ? ' (Diskon ' . $mDiskonPersenLabel . '%)' : '' }}
                        </span>
                        <span class="dp-check-tile-val dp-tabular">Rp {{ number_format($mTagihanNet, 0, ',', '.') }}</span>
                        @if ($mDiskonNominal > 0)
                          <span class="dp-modal-hint mt-0 dp-tabular">Normal Rp {{ number_format($mTagihan, 0, ',', '.') }} (-Rp {{ number_format($mDiskonNominal, 0, ',', '.') }})</span>
                        @endif
                      </span>
                    </label>
                    <label class="dp-check-tile {{ $mTambahan <= 0 ? 'dp-check-tile--zero' : '' }}">
                      <input type="checkbox" class="form-check-input pilihan mt-1" name="bayar[]" value="tambahan"
                        data-amount="{{ $mTambahan }}" data-id="{{ $invoice->id }}">
                      <span>
                        <span class="dp-check-tile-label">Biaya Tambahan</span>
                        <span class="dp-check-tile-val dp-tabular">Rp {{ number_format($mTambahan, 0, ',', '.') }}</span>
                      </span>
                    </label>
                    <label class="dp-check-tile {{ $mTunggakan <= 0 ? 'dp-check-tile--zero' : '' }}">
                      <input type="checkbox" class="form-check-input pilihan mt-1" name="bayar[]" value="tunggakan"
                        data-amount="{{ $mTunggakan }}" data-id="{{ $invoice->id }}">
                      <span>
                        <span class="dp-check-tile-label">Tunggakan</span>
                        <span class="dp-check-tile-val dp-tabular">Rp {{ number_format($mTunggakan, 0, ',', '.') }}</span>
                      </span>
                    </label>
                    <label class="dp-check-tile {{ $mSaldo <= 0 ? 'dp-check-tile--zero' : '' }}">
                      <input type="checkbox" class="form-check-input pilihan mt-1" name="saldo" value="{{ $mSaldo }}"
                        data-amount="{{ $mSaldo }}" data-id="{{ $invoice->id }}" data-type="saldo">
                      <span>
                        <span class="dp-check-tile-label">Potong Sisa Saldo</span>
                        <span class="dp-check-tile-val dp-tabular">Rp {{ number_format($mSaldo, 0, ',', '.') }}</span>
                      </span>
                    </label>
                  </div>
                </div>

                <div class="dp-modal-total-box">
                  <div>
                    <span class="dp-modal-total-label">Total Terhitung</span>
                    <span class="dp-modal-total-sub">Otomatis dari komponen terpilih</span>
                  </div>
                  <div class="dp-modal-total-right">
                    <input type="text" id="total{{ $invoice->id }}" class="dp-modal-total-input dp-tabular"
                      name="total" value="Rp 0" readonly aria-label="Total terhitung">
                    <button type="button" class="dp-btn dp-btn--secondary dp-btn--sm js-apply-total"
                      data-id="{{ $invoice->id }}" data-raw-total="0"
                      title="Salin nominal total ke kolom Jumlah Bayar">
                      Pakai
                    </button>
                  </div>
                </div>

                <div class="dp-modal-grid">
                  <div>
                    <label for="revenueAmount{{ $invoice->id }}" class="dp-modal-label">Jumlah Bayar</label>
                    <input type="text" class="dp-input dp-tabular" id="revenueAmount{{ $invoice->id }}"
                      name="revenueAmount" oninput="formatRupiah(this, {{ $invoice->id }})"
                      placeholder="Masukkan jumlah bayar" required>
                    <input type="hidden" id="raw{{ $invoice->id }}" name="jumlah_bayar">
                  </div>
                  <div>
                    <label class="dp-modal-label">Metode Pembayaran</label>
                    <select name="metode_id" class="dp-select">
                      <option value="" selected disabled>Pilih Metode Pembayaran</option>
                      @foreach ($metode as $item)
                        <option value="{{ $item->nama_metode }}">{{ $item->nama_metode }}</option>
                      @endforeach
                    </select>
                  </div>
                </div>

                <div>
                  <label class="dp-modal-label">Bukti Pembayaran <span class="fw-normal text-muted">(Opsional)</span></label>
                  <input type="file" class="dp-input" name="bukti_pembayaran">
                </div>

                <div>
                  <label for="keteranganPembayaran{{ $invoice->id }}" class="dp-modal-label">
                    Keterangan Pembayaran <span class="fw-normal text-muted">(Opsional)</span>
                  </label>
                  <textarea class="dp-textarea" id="keteranganPembayaran{{ $invoice->id }}"
                    name="keterangan" rows="3" maxlength="500"
                    placeholder="Masukkan keterangan pembayaran jika diperlukan"></textarea>
                  <div class="dp-modal-hint">Maksimal 500 karakter.</div>
                </div>
              </div>

              <div class="dp-modal-footer">
                <button type="button" class="dp-btn dp-btn--secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="dp-btn dp-btn--primary" id="submitBtn{{ $invoice->id }}">
                  <i class="bx bx-check-circle" aria-hidden="true"></i>
                  <span>Konfirmasi Pembayaran</span>
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    @endforeach
  </div>

  <!-- Single Reusable Discount Modal (outside loop, no duplicate ID) -->
  <div class="modal fade" id="modalAturDiskon" tabindex="-1" aria-labelledby="modalAturDiskonLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered dp-modal-dialog" role="document">
      <div class="modal-content dp-modal-content">
        <div class="dp-modal-header">
          <div class="dp-modal-title-wrap">
            <span class="dp-modal-icon" aria-hidden="true"><i class="bx bx-purchase-tag-alt"></i></span>
            <div class="min-w-0">
              <h5 class="modal-title dp-modal-title" id="modalAturDiskonLabel">Atur Persentase Diskon</h5>
              <p class="dp-modal-subtitle">
                <span id="discountModalCustomerName" class="dp-modal-customer fw-bold">-</span>
                <span id="discountModalInvoiceBadge" class="dp-badge dp-badge--neutral dp-mono">#0</span>
                <span id="discountModalPaketName"></span>
              </p>
            </div>
          </div>
          <button type="button" class="dp-modal-close" data-bs-dismiss="modal" aria-label="Tutup dialog">
            <i class="bx bx-x" aria-hidden="true"></i>
          </button>
        </div>
        <form id="formAturDiskon" class="dp-modal-form" novalidate>
          <div class="dp-modal-body">
            <input type="hidden" id="discountInvoiceId" name="invoice_id" value="">

            <div>
              <label for="discountPercentInput" class="dp-modal-label">Persentase Diskon (%) dari Tagihan Pokok</label>
              <input type="number" id="discountPercentInput" name="diskon_persen" class="dp-input dp-tabular"
                min="0" max="100" step="0.01" placeholder="Contoh: 20 atau 12.5" required>
              <div class="dp-discount-presets" aria-label="Preset persentase diskon">
                <button type="button" class="dp-preset-btn js-discount-preset" data-percent="0">0% (Normal)</button>
                <button type="button" class="dp-preset-btn js-discount-preset" data-percent="10">10%</button>
                <button type="button" class="dp-preset-btn js-discount-preset" data-percent="25">25%</button>
                <button type="button" class="dp-preset-btn js-discount-preset" data-percent="50">50%</button>
                <button type="button" class="dp-preset-btn js-discount-preset" data-percent="100">100%</button>
              </div>
              <div class="dp-modal-hint">Isi 0 untuk menghapus diskon. Biaya tambahan dan tunggakan tidak ikut terdiskon.</div>
            </div>

            <div class="dp-breakdown dp-tabular" aria-live="polite">
              <div class="dp-breakdown-row">
                <span>Tagihan Pokok Paket</span>
                <span id="discountPreviewTagihan">Rp 0</span>
              </div>
              <div class="dp-breakdown-row">
                <span>Potongan Diskon (<span id="discountPreviewPercentLabel">0</span>%)</span>
                <span id="discountPreviewNominal" class="text-success fw-bold">- Rp 0</span>
              </div>
              <div class="dp-breakdown-row">
                <span>Tambahan + Tunggakan - Saldo</span>
                <span id="discountPreviewAdj">Rp 0</span>
              </div>
              <div class="dp-breakdown-row dp-breakdown-row--total">
                <span>Total Tagihan Bersih Baru</span>
                <span id="discountPreviewTotal">Rp 0</span>
              </div>
            </div>

            <div>
              <label for="discountNoteInput" class="dp-modal-label">
                Catatan Diskon <span class="fw-normal text-muted">(Opsional)</span>
              </label>
              <input type="text" id="discountNoteInput" name="catatan_diskon" class="dp-input" maxlength="255"
                placeholder="Contoh: Promo retensi, kendala gangguan, atau diskon sosial">
            </div>

            <label class="dp-check-inline">
              <input type="checkbox" id="discountApplyToCustomer" name="apply_to_customer" class="form-check-input mt-1" value="1">
              <span>
                <span class="dp-check-inline-title">Terapkan juga untuk tagihan bulan-bulan berikutnya</span>
                <span class="dp-check-inline-sub">
                  Persentase diskon ini akan disimpan pada profil pelanggan dan otomatis diterapkan saat invoice bulan baru diterbitkan.
                </span>
              </span>
            </label>
          </div>
          <div class="dp-modal-footer">
            <button type="button" class="dp-btn dp-btn--secondary" data-bs-dismiss="modal">Batal</button>
            <button type="submit" id="discountSubmitBtn" class="dp-btn dp-btn--primary">
              <i class="bx bx-save" aria-hidden="true"></i>
              <span>Simpan Diskon</span>
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Single Reusable Multi-Invoice Bundle Modal (outside loop, no duplicate ID) -->
  <div class="modal fade" id="modalGabungInvoice" tabindex="-1" aria-labelledby="modalGabungInvoiceLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered dp-modal-dialog" role="document">
      <div class="modal-content dp-modal-content">
        <div class="dp-modal-header">
          <div class="dp-modal-title-wrap">
            <span class="dp-modal-icon" aria-hidden="true"><i class="bx bx-layer-plus"></i></span>
            <div class="min-w-0">
              <h5 class="modal-title dp-modal-title" id="modalGabungInvoiceLabel">Gabung Invoice dalam 1 Link</h5>
              <p class="dp-modal-subtitle">
                <span id="bundleModalCustomerName" class="dp-modal-customer fw-bold">-</span>
                <span>Pilih 2 atau lebih tagihan belum bayar (lintas bulan/tahun)</span>
              </p>
            </div>
          </div>
          <button type="button" class="dp-modal-close" data-bs-dismiss="modal" aria-label="Tutup dialog">
            <i class="bx bx-x" aria-hidden="true"></i>
          </button>
        </div>
        <div class="dp-modal-body">
          <input type="hidden" id="bundleCustomerId" value="">
          <div id="bundleLoadingState" class="text-center py-3 d-none">
            <span class="spinner-border spinner-border-sm text-primary me-1" role="status" aria-hidden="true"></span>
            <span>Memuat daftar tagihan belum bayar...</span>
          </div>
          <div id="bundleErrorBox" class="alert alert-danger py-2 px-3 small d-none" role="alert"></div>
          <div id="bundleInvoicesContainer" class="dp-bundle-list"></div>

          <div class="dp-breakdown dp-tabular" id="bundleSummaryBox">
            <div class="dp-breakdown-row">
              <span>Invoice Dipilih</span>
              <span id="bundleSelectedCount">0 invoice</span>
            </div>
            <div class="dp-breakdown-row dp-breakdown-row--total">
              <span>Total Tagihan Gabungan</span>
              <span id="bundleSelectedTotal">Rp 0</span>
            </div>
          </div>

          <div id="bundleResultBox" class="dp-breakdown d-none">
            <span class="dp-modal-label mb-1">Link Pembayaran Gabungan Siap Dikirim</span>
            <div class="dp-link-row">
              <input type="text" id="bundleGeneratedLink" class="dp-input dp-mono" readonly aria-label="Link pembayaran gabungan">
              <button type="button" id="bundleCopyLinkBtn" class="dp-btn dp-btn--primary dp-btn--sm">
                <i class="bx bx-copy" aria-hidden="true"></i>
                <span>Salin</span>
              </button>
              <a href="#" id="bundleOpenLinkBtn" target="_blank" rel="noopener noreferrer" class="dp-btn dp-btn--secondary dp-btn--sm" title="Buka link gabungan">
                <i class="bx bx-link-external" aria-hidden="true"></i>
              </a>
            </div>
          </div>
        </div>
        <div class="dp-modal-footer">
          <button type="button" class="dp-btn dp-btn--secondary" data-bs-dismiss="modal">Tutup</button>
          <button type="button" id="bundleCreateSubmitBtn" class="dp-btn dp-btn--primary">
            <i class="bx bx-link" aria-hidden="true"></i>
            <span>Buat Link Gabungan</span>
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- Single Export Custom Date Range Modal (outside loop, no duplicate ID) -->
  <div class="modal fade" id="customDateModal" tabindex="-1" aria-labelledby="customDateModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered dp-modal-dialog">
      <div class="modal-content dp-modal-content">
        <div class="dp-modal-header">
          <div class="dp-modal-title-wrap">
            <span class="dp-modal-icon" aria-hidden="true"><i class="bx bx-calendar-event"></i></span>
            <div>
              <h5 class="modal-title dp-modal-title" id="customDateModalLabel">Export Invoice Belum Bayar</h5>
              <p class="dp-modal-subtitle">Pilih rentang tanggal jatuh tempo untuk diunduh ke Excel.</p>
            </div>
          </div>
          <button type="button" class="dp-modal-close" data-bs-dismiss="modal" aria-label="Tutup dialog">
            <i class="bx bx-x" aria-hidden="true"></i>
          </button>
        </div>
        <form action="{{ route('unpaid.range') }}" method="GET" class="dp-modal-form">
          <div class="dp-modal-body">
            <div class="dp-modal-grid">
              <div>
                <label for="startDate" class="dp-modal-label">Tanggal Mulai</label>
                <input type="date" name="start_date" id="startDate" class="dp-input dp-tabular" required>
              </div>
              <div>
                <label for="endDate" class="dp-modal-label">Tanggal Selesai</label>
                <input type="date" name="end_date" id="endDate" class="dp-input dp-tabular" required>
              </div>
            </div>
          </div>
          <div class="dp-modal-footer">
            <button type="button" class="dp-btn dp-btn--secondary" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="dp-btn dp-btn--primary">
              <i class="bx bx-download" aria-hidden="true"></i>
              <span>Export Excel</span>
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  {{-- Native Dialog: Broadcast Reminder Pembayaran --}}
  <dialog id="broadcastReminderDialog" class="reminder-dialog" aria-labelledby="reminderDialogTitle">
    <div class="reminder-dialog__header">
      <div class="reminder-dialog__title-wrap">
        <span class="reminder-dialog__icon" aria-hidden="true">
          <i class="bx bx-bell"></i>
        </span>
        <div>
          <h2 id="reminderDialogTitle" class="reminder-dialog__title">Broadcast Reminder Pembayaran</h2>
          <p id="reminderDialogSubtitle" class="reminder-dialog__subtitle">
            Kirim pengingat tagihan WhatsApp via Mekari Qontak
          </p>
        </div>
      </div>
      <button type="button" id="reminderCloseBtn" class="reminder-dialog__close" aria-label="Tutup dialog">
        <i class="bx bx-x" aria-hidden="true"></i>
      </button>
    </div>

    <div class="reminder-dialog__body">
      {{-- State 1: Loading --}}
      <div id="reminderStateLoading" class="reminder-state-panel" hidden>
        <div class="reminder-spinner" aria-hidden="true"></div>
        <h3 class="reminder-state-panel__heading">Menghitung penerima broadcast</h3>
        <p class="reminder-state-panel__desc">
          Memeriksa pelanggan aktif yang belum bayar dan riwayat reminder hari ini sesuai filter Anda.
        </p>
      </div>

      {{-- State 2: Empty / Already Sent --}}
      <div id="reminderStateEmpty" class="reminder-state-panel" hidden>
        <div class="reminder-state-panel__badge reminder-state-panel__badge--info" aria-hidden="true">
          <i class="bx bx-info-circle"></i>
        </div>
        <h3 id="reminderEmptyTitle" class="reminder-state-panel__heading">Tidak Ada Penerima</h3>
        <p id="reminderEmptyDesc" class="reminder-state-panel__desc"></p>
      </div>

      {{-- State 3: Error --}}
      <div id="reminderStateError" class="reminder-state-panel" hidden>
        <div class="reminder-state-panel__badge reminder-state-panel__badge--error" aria-hidden="true">
          <i class="bx bx-error-circle"></i>
        </div>
        <h3 id="reminderErrorTitle" class="reminder-state-panel__heading">Gagal Memuat Antrean</h3>
        <p id="reminderErrorDesc" class="reminder-state-panel__desc"></p>
      </div>

      {{-- State 4: Confirm --}}
      <div id="reminderStateConfirm" hidden>
        <div class="reminder-hero-stat">
          <div>
            <div class="reminder-hero-stat__label">Siap Dikirim Sekarang</div>
            <div class="reminder-hero-stat__value">
              <span id="reminderToSendCount">0</span> Pelanggan
            </div>
          </div>
          <div class="reminder-hero-stat__meta">
            Template: reminder_pembayaran
          </div>
        </div>

        <div class="reminder-substats">
          <div class="reminder-substat">
            <div class="reminder-substat__label">Total cocok filter</div>
            <div class="reminder-substat__value"><span id="reminderTotalCount">0</span> pelanggan</div>
          </div>
          <div class="reminder-substat">
            <div class="reminder-substat__label">Dilewati (terkirim hari ini)</div>
            <div class="reminder-substat__value"><span id="reminderSkippedTodayCount">0</span> pelanggan</div>
          </div>
        </div>

        <dl class="reminder-ledger">
          <div class="reminder-ledger__row">
            <dt>Periode</dt>
            <dd id="reminderFilterPeriode">-</dd>
          </div>
          <div class="reminder-ledger__row">
            <dt>Agen</dt>
            <dd id="reminderFilterAgen">Semua Agen</dd>
          </div>
          <div class="reminder-ledger__row" id="reminderFilterSearchRow" hidden>
            <dt>Pencarian</dt>
            <dd id="reminderFilterSearch">-</dd>
          </div>
        </dl>

        <details class="reminder-preview">
          <summary>Lihat isi pesan template reminder_pembayaran</summary>
          <div class="reminder-preview__body">
            Yth. Bapak/Ibu <strong>Pelanggan Niscala Media Network</strong>,<br><br>
            Kami ingin mengingatkan tagihan internet bulan ini yang belum tercatat pembayarannya.<br><br>
            <strong>Detail Layanan:</strong><br>
            Nama: <span class="reminder-preview__vars">@{{Nama Pelanggan}}</span><br>
            Alamat: <span class="reminder-preview__vars">@{{Alamat}}</span><br>
            Tagihan: <strong>Rp <span class="reminder-preview__vars">@{{Nominal}}</span>/bulan</strong><br>
            Link Pembayaran: <span class="reminder-preview__vars">@{{Link Invoice}}</span>
          </div>
        </details>
      </div>

      {{-- State 5: Progress --}}
      <div id="reminderStateProgress" hidden>
        <div class="reminder-progress-head">
          <span id="reminderProgressText">Memproses <strong>0</strong> dari <strong>0</strong> pelanggan</span>
          <strong id="reminderProgressPercent">0%</strong>
        </div>
        <div class="reminder-progress-track">
          <div id="reminderProgressBar" class="reminder-progress-fill" role="progressbar"
            aria-labelledby="reminderProgressText" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
        </div>

        <div class="reminder-metrics-3">
          <div class="reminder-metric-pill reminder-metric-pill--sent">
            <div class="reminder-metric-pill__label"><i class="bx bx-check-circle" aria-hidden="true"></i> Terkirim</div>
            <div id="reminderSentCount" class="reminder-metric-pill__val">0</div>
          </div>
          <div class="reminder-metric-pill reminder-metric-pill--skipped">
            <div class="reminder-metric-pill__label"><i class="bx bx-skip-next-circle" aria-hidden="true"></i> Dilewati</div>
            <div id="reminderSkippedCount" class="reminder-metric-pill__val">0</div>
          </div>
          <div class="reminder-metric-pill reminder-metric-pill--failed">
            <div class="reminder-metric-pill__label"><i class="bx bx-error-circle" aria-hidden="true"></i> Gagal</div>
            <div id="reminderFailedCount" class="reminder-metric-pill__val">0</div>
          </div>
        </div>

        <p id="reminderBatchStatus" class="small fw-semibold text-warning mb-2" role="status" aria-live="polite" hidden></p>

        <p class="reminder-notice">
          <i class="bx bx-info-circle mt-1" aria-hidden="true"></i>
          <span>Pengiriman berlangsung bertahap per 5 pelanggan dengan pemulihan otomatis bila koneksi melambat. Jangan menutup halaman sampai selesai.</span>
        </p>
      </div>

      {{-- State 6: Done --}}
      <div id="reminderStateDone" hidden>
        <div class="reminder-state-panel">
          <div id="reminderDoneBadge" class="reminder-state-panel__badge reminder-state-panel__badge--success" aria-hidden="true">
            <i id="reminderDoneIcon" class="bx bx-check-circle"></i>
          </div>
          <h3 id="reminderDoneTitle" class="reminder-state-panel__heading">Broadcast Reminder Selesai</h3>
          <p id="reminderDoneDesc" class="reminder-state-panel__desc"></p>
        </div>

        <div class="reminder-metrics-3">
          <div class="reminder-metric-pill reminder-metric-pill--sent">
            <div class="reminder-metric-pill__label"><i class="bx bx-check-circle" aria-hidden="true"></i> Terkirim</div>
            <div id="reminderDoneSent" class="reminder-metric-pill__val">0</div>
          </div>
          <div class="reminder-metric-pill reminder-metric-pill--skipped">
            <div class="reminder-metric-pill__label"><i class="bx bx-skip-next-circle" aria-hidden="true"></i> Dilewati</div>
            <div id="reminderDoneSkipped" class="reminder-metric-pill__val">0</div>
          </div>
          <div class="reminder-metric-pill reminder-metric-pill--failed">
            <div class="reminder-metric-pill__label"><i class="bx bx-error-circle" aria-hidden="true"></i> Gagal</div>
            <div id="reminderDoneFailed" class="reminder-metric-pill__val">0</div>
          </div>
        </div>
      </div>
    </div>

    <div id="reminderDialogFooter" class="reminder-dialog__footer" hidden>
      <button type="button" id="reminderCancelBtn" class="reminder-btn reminder-btn--secondary" autofocus>Batal</button>
      <button type="button" id="reminderRetryBtn" class="reminder-btn reminder-btn--primary" hidden>Coba Lagi</button>
      <a href="{{ route('qontak.whats-log') }}" id="reminderLogsLink" class="reminder-btn reminder-btn--ghost" hidden>
        Lihat Log WhatsApp
      </a>
      <button type="button" id="reminderConfirmSendBtn" class="reminder-btn reminder-btn--primary" hidden>
        <i class="bx bx-send" aria-hidden="true"></i>
        <span id="reminderConfirmBtnLabel">Kirim Reminder</span>
      </button>
    </div>
  </dialog>

  <div id="dpToastContainer" class="dp-toast-container" aria-live="polite" aria-atomic="true"></div>
@endsection

@section('page-script')
  <script>
    const DP_METODE_OPTIONS = @json($metode->pluck('nama_metode')->values());
    const DP_AJAX_URL = @json(route('pendapatan.ajax'));
    const DP_DISCOUNT_URL_TEMPLATE = @json(route('pendapatan.invoice.diskon', ['id' => '__INVOICE_ID__']));
    const DP_CUSTOMER_UNPAID_URL_TEMPLATE = @json(route('pendapatan.customer.unpaid-invoices', ['customerId' => '__CUSTOMER_ID__']));
    const DP_BUNDLE_CREATE_URL = @json(route('pendapatan.invoice-bundle.create'));
    const DP_CSRF_TOKEN = @json(csrf_token());
    const DP_DEFAULT_MONTH = @json((string) date('n'));
    const DP_DEFAULT_YEAR = @json((string) date('Y'));

    let searchTimeout;
    let activeAjaxController = null;
    let tsAgen = null;
    let dpCurrentPage = 1;
    let activeDiscountContext = null;

    function showLoadingOverlay() {
      // Dipertahankan untuk kompatibilitas callback submit
    }

    function escapeHtml(value) {
      if (value === null || value === undefined) return '';
      return String(value)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
    }

    function formatNumber(number) {
      const num = Number(number || 0);
      return new Intl.NumberFormat('id-ID').format(Number.isFinite(num) ? Math.round(num) : 0);
    }

    function formatPercentLabel(percent) {
      const num = Number(percent || 0);
      if (!Number.isFinite(num) || num <= 0) return '0';
      return String(Number(num.toFixed(2)));
    }

    function formatMonthName(dateString) {
      if (!dateString) return '-';
      const date = new Date(dateString);
      if (Number.isNaN(date.getTime())) return '-';
      return date.toLocaleDateString('id-ID', { month: 'long' });
    }

    function formatShortDate(dateString) {
      if (!dateString) return '-';
      const date = new Date(dateString);
      if (Number.isNaN(date.getTime())) return '-';
      const d = String(date.getDate()).padStart(2, '0');
      const m = String(date.getMonth() + 1).padStart(2, '0');
      const y = date.getFullYear();
      return `${d}-${m}-${y}`;
    }

    function showNotification(message, type = 'info') {
      const container = document.getElementById('dpToastContainer');
      if (!container) return;
      const variant = type === 'error' ? 'error' : (type === 'success' ? 'success' : 'info');
      const icon = variant === 'error'
        ? 'bx-error-circle text-danger'
        : (variant === 'success' ? 'bx-check-circle text-success' : 'bx-info-circle text-primary');

      const toast = document.createElement('div');
      toast.className = `dp-toast dp-toast--${variant}`;
      toast.setAttribute('role', variant === 'error' ? 'alert' : 'status');
      toast.innerHTML = `<i class="bx ${icon} fs-5" aria-hidden="true"></i><span>${escapeHtml(message)}</span>`;
      container.appendChild(toast);

      window.setTimeout(() => {
        toast.remove();
      }, 4000);
    }

    function setTableLoading(loading) {
      const loadingBox = document.getElementById('dpLoadingBox');
      const tableContainer = document.getElementById('tableContainer');
      const workspace = document.getElementById('invoiceTable');
      if (workspace) workspace.setAttribute('aria-busy', loading ? 'true' : 'false');
      if (loadingBox) loadingBox.classList.toggle('d-none', !loading);
      if (tableContainer) tableContainer.classList.toggle('d-none', loading);
    }

    function initializeTooltips() {
      if (typeof bootstrap === 'undefined') return;
      document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach((el) => {
        const existing = bootstrap.Tooltip.getInstance(el);
        if (existing) existing.dispose();
        new bootstrap.Tooltip(el);
      });
    }

    function getCurrentPerPage() {
      const entriesSelect = document.getElementById('entriesPerPage');
      return entriesSelect ? entriesSelect.value : '10';
    }

    function updateInvoiceHeading() {
      const bulanSelect = document.getElementById('bulan');
      const tahunSelect = document.getElementById('tahun');
      const invoiceTitle = document.getElementById('invoice-title');
      if (!bulanSelect || !tahunSelect || !invoiceTitle) return;

      const selectedMonth = bulanSelect.options[bulanSelect.selectedIndex];
      const selectedYear = tahunSelect.options[tahunSelect.selectedIndex];
      const parts = [];
      if (selectedMonth && selectedMonth.value) parts.push(selectedMonth.text);
      if (selectedYear && selectedYear.value) parts.push(selectedYear.text);

      invoiceTitle.textContent = parts.length > 0
        ? `Daftar Invoice Customer - ${parts.join(' ')}`
        : 'Daftar Invoice Customer';
    }

    function generateMetodeOptionsHtml() {
      return DP_METODE_OPTIONS.map((name) => {
        const safe = escapeHtml(name);
        return `<option value="${safe}">${safe}</option>`;
      }).join('');
    }

    function createModalHTML(invoice) {
      const jatuhTempo = invoice.jatuh_tempo ? String(invoice.jatuh_tempo).slice(0, 10) : '';
      const customerName = escapeHtml(invoice.customer?.nama_customer || 'N/A');
      const paketName = invoice.paket?.nama_paket ? `<span>${escapeHtml(invoice.paket.nama_paket)}</span>` : '';
      const id = Number(invoice.id);
      const tagihan = Number(invoice.tagihan || 0);
      const diskonPersen = Number(invoice.diskon_persen || 0);
      const diskonNominal = Number(invoice.diskon_nominal || 0);
      const tagihanNet = Math.max(tagihan - diskonNominal, 0);
      const diskonLabel = formatPercentLabel(diskonPersen);
      const tambahan = Number(invoice.tambahan || 0);
      const tunggakan = Number(invoice.tunggakan || 0);
      const saldo = Number(invoice.saldo || 0);

      return `
        <div class="modal fade" id="konfirmasiPembayaran${id}" tabindex="-1" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered dp-modal-dialog" role="document">
            <div class="modal-content dp-modal-content">
              <div class="dp-modal-header">
                <div class="dp-modal-title-wrap">
                  <span class="dp-modal-icon" aria-hidden="true"><i class="bx bx-wallet-alt"></i></span>
                  <div class="min-w-0">
                    <h5 class="modal-title dp-modal-title">Konfirmasi Pembayaran</h5>
                    <p class="dp-modal-subtitle">
                      <span class="dp-modal-customer fw-bold" data-customer-name>${customerName}</span>
                      <span class="dp-badge dp-badge--neutral dp-mono">#${id}</span>
                      ${paketName}
                    </p>
                  </div>
                </div>
                <button type="button" class="dp-modal-close" data-bs-dismiss="modal" aria-label="Tutup dialog">
                  <i class="bx bx-x" aria-hidden="true"></i>
                </button>
              </div>
              <form action="/request/pembayaran/${id}" method="POST" enctype="multipart/form-data" class="dp-modal-form">
                <input type="hidden" name="_token" value="${escapeHtml(DP_CSRF_TOKEN)}">
                <div class="dp-modal-body">
                  <input type="hidden" name="invoice_id" value="${id}">

                  <div class="dp-modal-grid">
                    <div>
                      <label class="dp-modal-label">Tanggal Jatuh Tempo</label>
                      <input type="date" class="dp-input dp-input--readonly dp-tabular" value="${escapeHtml(jatuhTempo)}" readonly>
                    </div>
                    <div>
                      <label class="dp-modal-label">Tipe Pembayaran</label>
                      <select name="tipe_pembayaran" class="dp-select" required>
                        <option value="">Pilih Tipe Pembayaran</option>
                        <option value="reguler">Pembayaran Reguler</option>
                        <option value="diskon" ${diskonNominal > 0 ? 'selected' : ''}>Pembayaran Diskon</option>
                      </select>
                    </div>
                  </div>

                  <div>
                    <div class="dp-check-head">
                      <span class="dp-modal-label mb-0">Komponen Tagihan</span>
                      <span class="dp-modal-hint mt-0">Centang komponen yang dibayarkan</span>
                    </div>
                    <div class="dp-check-grid">
                      <label class="dp-check-tile ${tagihanNet <= 0 ? 'dp-check-tile--zero' : ''}">
                        <input type="checkbox" class="form-check-input pilihan mt-1" name="bayar[]" value="tagihan" data-amount="${tagihanNet}" data-id="${id}">
                        <span>
                          <span class="dp-check-tile-label">Tagihan Pokok${diskonNominal > 0 ? ` (Diskon ${diskonLabel}%)` : ''}</span>
                          <span class="dp-check-tile-val dp-tabular">Rp ${formatNumber(tagihanNet)}</span>
                          ${diskonNominal > 0 ? `<span class="dp-modal-hint mt-0 dp-tabular">Normal Rp ${formatNumber(tagihan)} (-Rp ${formatNumber(diskonNominal)})</span>` : ''}
                        </span>
                      </label>
                      <label class="dp-check-tile ${tambahan <= 0 ? 'dp-check-tile--zero' : ''}">
                        <input type="checkbox" class="form-check-input pilihan mt-1" name="bayar[]" value="tambahan" data-amount="${tambahan}" data-id="${id}">
                        <span>
                          <span class="dp-check-tile-label">Biaya Tambahan</span>
                          <span class="dp-check-tile-val dp-tabular">Rp ${formatNumber(tambahan)}</span>
                        </span>
                      </label>
                      <label class="dp-check-tile ${tunggakan <= 0 ? 'dp-check-tile--zero' : ''}">
                        <input type="checkbox" class="form-check-input pilihan mt-1" name="bayar[]" value="tunggakan" data-amount="${tunggakan}" data-id="${id}">
                        <span>
                          <span class="dp-check-tile-label">Tunggakan</span>
                          <span class="dp-check-tile-val dp-tabular">Rp ${formatNumber(tunggakan)}</span>
                        </span>
                      </label>
                      <label class="dp-check-tile ${saldo <= 0 ? 'dp-check-tile--zero' : ''}">
                        <input type="checkbox" class="form-check-input pilihan mt-1" name="saldo" value="${saldo}" data-amount="${saldo}" data-id="${id}" data-type="saldo">
                        <span>
                          <span class="dp-check-tile-label">Potong Sisa Saldo</span>
                          <span class="dp-check-tile-val dp-tabular">Rp ${formatNumber(saldo)}</span>
                        </span>
                      </label>
                    </div>
                  </div>

                  <div class="dp-modal-total-box">
                    <div>
                      <span class="dp-modal-total-label">Total Terhitung</span>
                      <span class="dp-modal-total-sub">Otomatis dari komponen terpilih</span>
                    </div>
                    <div class="dp-modal-total-right">
                      <input type="text" id="total${id}" class="dp-modal-total-input dp-tabular" name="total" value="Rp 0" readonly aria-label="Total terhitung">
                      <button type="button" class="dp-btn dp-btn--secondary dp-btn--sm js-apply-total"
                        data-id="${id}" data-raw-total="0"
                        title="Salin nominal total ke kolom Jumlah Bayar">
                        Pakai
                      </button>
                    </div>
                  </div>

                  <div class="dp-modal-grid">
                    <div>
                      <label for="revenueAmount${id}" class="dp-modal-label">Jumlah Bayar</label>
                      <input type="text" class="dp-input dp-tabular" id="revenueAmount${id}" name="revenueAmount" oninput="formatRupiah(this, ${id})" placeholder="Masukkan jumlah bayar" required>
                      <input type="hidden" id="raw${id}" name="jumlah_bayar">
                    </div>
                    <div>
                      <label class="dp-modal-label">Metode Pembayaran</label>
                      <select name="metode_id" class="dp-select">
                        <option value="" selected disabled>Pilih Metode Pembayaran</option>
                        ${generateMetodeOptionsHtml()}
                      </select>
                    </div>
                  </div>

                  <div>
                    <label class="dp-modal-label">Bukti Pembayaran <span class="fw-normal text-muted">(Opsional)</span></label>
                    <input type="file" class="dp-input" name="bukti_pembayaran">
                  </div>

                  <div>
                    <label for="keteranganPembayaran${id}" class="dp-modal-label">
                      Keterangan Pembayaran <span class="fw-normal text-muted">(Opsional)</span>
                    </label>
                    <textarea class="dp-textarea" id="keteranganPembayaran${id}" name="keterangan" rows="3" maxlength="500" placeholder="Masukkan keterangan pembayaran jika diperlukan"></textarea>
                    <div class="dp-modal-hint">Maksimal 500 karakter.</div>
                  </div>
                </div>

                <div class="dp-modal-footer">
                  <button type="button" class="dp-btn dp-btn--secondary" data-bs-dismiss="modal">Batal</button>
                  <button type="submit" class="dp-btn dp-btn--primary" id="submitBtn${id}">
                    <i class="bx bx-check-circle" aria-hidden="true"></i>
                    <span>Konfirmasi Pembayaran</span>
                  </button>
                </div>
              </form>
            </div>
          </div>
        </div>
      `;
    }

    function generateModalsFromAjaxData(invoices) {
      const modalContainer = document.getElementById('ajaxModalsContainer');
      if (!modalContainer) return;
      modalContainer.innerHTML = invoices.map(createModalHTML).join('');
    }

    function recalcTotalModal(invoiceId) {
      let total = 0;
      const modal = document.getElementById(`konfirmasiPembayaran${invoiceId}`);
      if (!modal) return;

      modal.querySelectorAll('.pilihan:checked:not([data-type="saldo"])').forEach((item) => {
        total += parseFloat(item.getAttribute('data-amount')) || 0;
      });

      const saldoCb = modal.querySelector('.pilihan[data-type="saldo"]:checked');
      if (saldoCb) {
        const saldoAmount = parseFloat(saldoCb.getAttribute('data-amount')) || parseFloat(saldoCb.value) || 0;
        total = Math.max(total - saldoAmount, 0);
      }

      const totalInput = document.getElementById(`total${invoiceId}`);
      if (totalInput) totalInput.value = `Rp ${formatNumber(total)}`;

      const applyBtn = modal.querySelector(`.js-apply-total[data-id="${invoiceId}"]`);
      if (applyBtn) applyBtn.setAttribute('data-raw-total', String(Math.round(total)));
    }

    function getStatusBadge(status) {
      if (!status || !status.nama_status) {
        return '<span class="dp-badge dp-badge--neutral">N/A</span>';
      }
      const name = escapeHtml(status.nama_status);
      if (status.nama_status === 'Sudah Bayar') {
        return `<span class="dp-badge dp-badge--success"><i class="bx bx-check-circle" aria-hidden="true"></i>${name}</span>`;
      }
      if (status.nama_status === 'Belum Bayar') {
        return `<span class="dp-badge dp-badge--danger"><i class="bx bx-x-circle" aria-hidden="true"></i>${name}</span>`;
      }
      if (status.nama_status === 'Menunggu') {
        return `<span class="dp-badge dp-badge--warn"><i class="bx bx-time-five" aria-hidden="true"></i>${name}</span>`;
      }
      return `<span class="dp-badge dp-badge--neutral">${name}</span>`;
    }

    function getActionButtons(invoice, isCustomerDeleted) {
      const id = Number(invoice.id);
      const customerId = Number(invoice.customer_id);
      const custName = escapeHtml(invoice.customer?.nama_customer || '');
      const disabledClass = isCustomerDeleted ? 'disabled' : '';
      const disabledAttr = isCustomerDeleted ? 'disabled' : '';
      const blockClickAttr = isCustomerDeleted ? 'onclick="return false;" aria-disabled="true"' : '';
      const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || DP_CSRF_TOKEN;

      let buttons = '';
      if (invoice.status && invoice.status.nama_status === 'Belum Bayar') {
        const diskonPersen = Number(invoice.diskon_persen || 0);
        const customerDiskonPersen = Number(invoice.customer?.diskon_persen || 0);
        const catatanDiskon = escapeHtml(invoice.catatan_diskon || '');
        const paketName = escapeHtml(invoice.paket?.nama_paket || 'N/A');
        const tagihan = Number(invoice.tagihan || 0);
        const tambahan = Number(invoice.tambahan || 0);
        const tunggakan = Number(invoice.tunggakan || 0);
        const saldo = Number(invoice.saldo || 0);

        buttons += `
          <button type="button" class="dp-icon-btn dp-icon-btn--pay ${disabledClass}"
            data-bs-target="#konfirmasiPembayaran${id}" data-bs-toggle="modal"
            data-bs-placement="bottom" title="Konfirmasi Pembayaran"
            aria-label="Konfirmasi pembayaran ${custName}" ${disabledAttr}>
            <i class="bx bx-money" aria-hidden="true"></i>
          </button>
          <button type="button" class="dp-icon-btn dp-icon-btn--discount js-open-discount-modal ${disabledClass}"
            data-invoice-id="${id}"
            data-customer-name="${custName || 'N/A'}"
            data-paket-name="${paketName}"
            data-tagihan="${tagihan}"
            data-tambahan="${tambahan}"
            data-tunggakan="${tunggakan}"
            data-saldo="${saldo}"
            data-diskon-persen="${diskonPersen}"
            data-catatan-diskon="${catatanDiskon}"
            data-customer-diskon-persen="${customerDiskonPersen}"
            data-bs-toggle="tooltip" data-bs-placement="bottom" title="Atur Diskon (%)"
            aria-label="Atur diskon ${custName}" ${disabledAttr}>
            <i class="bx bx-purchase-tag-alt" aria-hidden="true"></i>
          </button>
          <button type="button" class="dp-icon-btn dp-icon-btn--bundle js-open-bundle-modal ${disabledClass}"
            data-customer-id="${customerId}"
            data-invoice-id="${id}"
            data-customer-name="${custName || 'N/A'}"
            data-bs-toggle="tooltip" data-bs-placement="bottom" title="Gabung Invoice (1 Link)"
            aria-label="Gabung invoice ${custName}" ${disabledAttr}>
            <i class="bx bx-layer-plus" aria-hidden="true"></i>
          </button>
          <a href="/riwayatPembayaran/${customerId}" class="dp-icon-btn dp-icon-btn--history ${disabledClass}"
            data-bs-toggle="tooltip" data-bs-placement="bottom" title="Riwayat Pembayaran ${custName}"
            aria-label="Riwayat pembayaran ${custName}" ${blockClickAttr}>
            <i class="bx bx-history" aria-hidden="true"></i>
          </a>
        `;
      }

      buttons += `
        <a href="/kirim/invoice/${id}" class="dp-icon-btn dp-icon-btn--wa ${disabledClass}"
          data-bs-toggle="tooltip" data-bs-placement="bottom" title="Kirim Invoice WhatsApp"
          aria-label="Kirim invoice WhatsApp ${custName}" ${blockClickAttr}>
          <i class="bx bx-send" aria-hidden="true"></i>
        </a>
        <form action="/tripay/sync-payment/${id}" method="POST" class="d-inline">
          <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}">
          <button type="submit" class="dp-icon-btn dp-icon-btn--sync ${disabledClass}"
            data-bs-toggle="tooltip" data-bs-placement="bottom" title="Sync Status Pembayaran Tripay"
            aria-label="Sync pembayaran Tripay ${custName}" ${disabledAttr}>
            <i class="bx bx-sync" aria-hidden="true"></i>
          </button>
        </form>
      `;

      return buttons;
    }

    function updateTableWithAjax(invoices, pagination) {
      const tableBody = document.getElementById('tableBody');
      if (!tableBody) return;

      if (!Array.isArray(invoices) || invoices.length === 0) {
        tableBody.innerHTML = `
          <tr>
            <td colspan="7" class="p-0">
              <div class="dp-empty-box">
                <div class="dp-empty-icon" aria-hidden="true"><i class="bx bx-receipt"></i></div>
                <h3 class="h6 fw-bold text-dark mb-1">Tidak ada data invoice</h3>
                <p class="dp-subtext mb-0">Coba ubah filter pencarian, agen, bulan, atau tahun lalu periksa kembali.</p>
              </div>
            </td>
          </tr>
        `;
        return;
      }

      let html = '';
      invoices.forEach((invoice) => {
        const customer = invoice.customer || {};
        const customerName = escapeHtml(customer.nama_customer || 'N/A');
        const fullAddress = String(customer.alamat || '-');
        const shortAddress = escapeHtml(fullAddress.length > 42 ? `${fullAddress.slice(0, 42)}...` : fullAddress);
        const isCustomerDeleted = customer.deleted_at !== null && customer.deleted_at !== undefined;
        const packageName = escapeHtml(invoice.paket?.nama_paket || 'N/A');
        const id = Number(invoice.id);

        const tagihan = Number(invoice.tagihan || 0);
        const diskonPersen = Number(invoice.diskon_persen || 0);
        const diskonNominal = Number(invoice.diskon_nominal || 0);
        const diskonLabel = formatPercentLabel(diskonPersen);
        const customerDiskonPersen = Number(customer.diskon_persen || 0);
        const customerDiskonLabel = formatPercentLabel(customerDiskonPersen);
        const tambahan = Number(invoice.tambahan || 0);
        const tunggakan = Number(invoice.tunggakan || 0);
        const saldo = Number(invoice.saldo || 0);
        const totalNet = Math.max(tagihan - diskonNominal + tambahan + tunggakan - saldo, 0);

        const adjPills = [];
        if (diskonNominal > 0) adjPills.push(`<span class="dp-adj-pill dp-adj-pill--discount">-Diskon ${diskonLabel}% (Rp ${formatNumber(diskonNominal)})</span>`);
        if (customerDiskonPersen > 0) adjPills.push(`<span class="dp-adj-pill dp-adj-pill--recurring" title="Diskon default pelanggan aktif untuk invoice bulan berikutnya">Berulang ${customerDiskonLabel}%</span>`);
        if (tambahan > 0) adjPills.push(`<span class="dp-adj-pill dp-adj-pill--add">+Tambahan Rp ${formatNumber(tambahan)}</span>`);
        if (tunggakan > 0) adjPills.push(`<span class="dp-adj-pill dp-adj-pill--arrears">+Tunggakan Rp ${formatNumber(tunggakan)}</span>`);
        if (saldo > 0) adjPills.push(`<span class="dp-adj-pill dp-adj-pill--saldo">-Saldo Rp ${formatNumber(saldo)}</span>`);

        const adjHtml = adjPills.length > 0
          ? `<div class="dp-adj-list">${adjPills.join('')}</div>`
          : '<div class="dp-subtext">Tanpa penyesuaian</div>';

        const paymentUrl = `${window.location.origin}/payment/invoice/${encodeURIComponent(invoice.encrypted_customer_id || invoice.customer_id)}`;
        const safePaymentUrl = escapeHtml(paymentUrl);
        const periodeBulan = escapeHtml(formatMonthName(invoice.jatuh_tempo));
        const jtFormatted = escapeHtml(formatShortDate(invoice.jatuh_tempo));
        const unpaidCount = Number(invoice.unpaid_invoice_count || 0);
        const autoBundleBadgeHtml = unpaidCount >= 2
          ? `<span class="dp-badge dp-badge--info"><i class="bx bx-layer" aria-hidden="true"></i>Otomatis Gabung (${unpaidCount} Tagihan)</span>`
          : '';
        const autoBundleNoteHtml = unpaidCount >= 2
          ? `<div class="dp-subtext mt-1">Link ini otomatis membuka pembayaran gabungan untuk ${unpaidCount} tagihan belum bayar.</div>`
          : '';

        html += `
          <tr class="dp-main-row ${isCustomerDeleted ? 'dp-row-trashed' : ''}">
            <th scope="row">
              <div class="dp-cust-wrap">
                <button type="button" class="dp-expand-btn js-toggle-invoice"
                  aria-expanded="false" aria-controls="detail-${id}"
                  title="Lihat rincian invoice" aria-label="Lihat rincian invoice ${customerName}">
                  <i class="bx bx-chevron-right dp-expand-icon" aria-hidden="true"></i>
                </button>
                <div class="min-w-0">
                  <div class="d-flex flex-wrap align-items-center gap-1">
                    <span class="dp-cust-name">${customerName}</span>
                    ${isCustomerDeleted ? '<span class="dp-badge dp-badge--danger">Deaktivasi</span>' : ''}
                  </div>
                  <div class="dp-subtext">${shortAddress}</div>
                </div>
              </div>
            </th>
            <td><span class="dp-paket-pill">${packageName}</span></td>
            <td class="dp-tabular">
              <div>
                <div class="fw-semibold">Rp ${formatNumber(tagihan)}</div>
                ${adjHtml}
              </div>
            </td>
            <td class="dp-cell-end dp-tabular">
              <div class="dp-total-net">Rp ${formatNumber(totalNet)}</div>
            </td>
            <td class="dp-tabular">
              <div>
                <div class="fw-semibold">${periodeBulan}</div>
                <div class="dp-subtext">JT: ${jtFormatted}</div>
              </div>
            </td>
            <td>${getStatusBadge(invoice.status)}</td>
            <td class="dp-cell-center">
              <div class="dp-action-group">${getActionButtons(invoice, isCustomerDeleted)}</div>
            </td>
          </tr>
          <tr id="detail-${id}" class="dp-detail-row" hidden>
            <td colspan="7" class="dp-detail-cell">
              <div class="dp-detail-panel">
                <div class="dp-detail-grid">
                  <div class="dp-detail-card">
                    <div class="dp-detail-head">
                      <span><i class="bx bx-file me-1" aria-hidden="true"></i>Ringkasan Tagihan</span>
                      <span class="dp-badge dp-badge--neutral dp-mono">#${id}</span>
                    </div>
                    <div class="dp-kv-grid">
                      <div class="dp-kv-item">
                        <span class="dp-kv-label">Pelanggan</span>
                        <span class="dp-kv-value">${customerName}</span>
                      </div>
                      <div class="dp-kv-item">
                        <span class="dp-kv-label">No. Identitas (NIK)</span>
                        <span class="dp-kv-value dp-mono">${escapeHtml(customer.no_identitas || '-')}</span>
                      </div>
                      <div class="dp-kv-item">
                        <span class="dp-kv-label">No. HP</span>
                        <span class="dp-kv-value dp-tabular">${escapeHtml(customer.no_hp || '-')}</span>
                      </div>
                      <div class="dp-kv-item">
                        <span class="dp-kv-label">Jatuh Tempo</span>
                        <span class="dp-kv-value dp-tabular">${jtFormatted}</span>
                      </div>
                      <div class="dp-kv-item dp-kv-item--full">
                        <span class="dp-kv-label">Alamat Lengkap</span>
                        <span class="dp-kv-value">${escapeHtml(fullAddress)}</span>
                      </div>
                    </div>
                    <div class="dp-breakdown dp-tabular">
                      <div class="dp-breakdown-row">
                        <span>Tagihan Pokok</span>
                        <span>Rp ${formatNumber(tagihan)}</span>
                      </div>
                      ${diskonNominal > 0 ? `
                        <div class="dp-breakdown-row">
                          <span>Diskon (${diskonLabel}%)</span>
                          <span>- Rp ${formatNumber(diskonNominal)}</span>
                        </div>
                      ` : ''}
                      <div class="dp-breakdown-row">
                        <span>Biaya Tambahan</span>
                        <span>Rp ${formatNumber(tambahan)}</span>
                      </div>
                      <div class="dp-breakdown-row">
                        <span>Tunggakan</span>
                        <span>Rp ${formatNumber(tunggakan)}</span>
                      </div>
                      <div class="dp-breakdown-row">
                        <span>Potongan Saldo</span>
                        <span>- Rp ${formatNumber(saldo)}</span>
                      </div>
                      <div class="dp-breakdown-row dp-breakdown-row--total">
                        <span>Total Tagihan Bersih</span>
                        <span>Rp ${formatNumber(totalNet)}</span>
                      </div>
                    </div>
                  </div>

                  <div class="dp-detail-card">
                    <div class="dp-detail-head">
                      <span><i class="bx bx-link-alt me-1" aria-hidden="true"></i>Link Pembayaran &amp; Catatan</span>
                    </div>
                    <div class="dp-kv-item">
                      <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <span class="dp-kv-label">Link Halaman Bayar Pelanggan</span>
                        ${autoBundleBadgeHtml}
                      </div>
                      <div class="dp-link-row mt-1">
                        <input type="text" class="dp-input dp-mono" value="${safePaymentUrl}"
                          id="paymentLink${id}" readonly aria-label="Link pembayaran pelanggan">
                        <button type="button" class="dp-btn dp-btn--primary dp-btn--sm"
                          onclick="copyToClipboard('paymentLink${id}')" title="Salin Link Pembayaran">
                          <i class="bx bx-copy" aria-hidden="true"></i>
                          <span>Salin</span>
                        </button>
                        <a href="${safePaymentUrl}" target="_blank" rel="noopener noreferrer"
                          class="dp-btn dp-btn--secondary dp-btn--sm" title="Buka halaman pembayaran">
                          <i class="bx bx-link-external" aria-hidden="true"></i>
                        </a>
                      </div>
                      ${autoBundleNoteHtml}
                    </div>
                    ${invoice.catatan_diskon ? `
                      <div class="dp-kv-item mt-1">
                        <span class="dp-kv-label">Catatan Diskon</span>
                        <span class="dp-kv-value">${escapeHtml(invoice.catatan_diskon)}</span>
                      </div>
                    ` : ''}
                    ${invoice.keterangan ? `
                      <div class="dp-kv-item mt-1">
                        <span class="dp-kv-label">Keterangan Invoice</span>
                        <span class="dp-kv-value">${escapeHtml(invoice.keterangan)}</span>
                      </div>
                    ` : ''}
                  </div>
                </div>
              </div>
            </td>
          </tr>
        `;
      });

      tableBody.innerHTML = html;
      initializeTooltips();
    }

    function updatePaginationWithAjax(pagination, perPage) {
      const container = document.getElementById('dpPaginationContainer');
      if (!container) return;

      if (perPage === 'all') {
        const total = pagination ? pagination.total : 0;
        container.classList.remove('d-none');
        container.innerHTML = `<div class="dp-tabular">Menampilkan semua <strong>${formatNumber(total)}</strong> data</div>`;
        return;
      }

      if (!pagination) {
        container.classList.add('d-none');
        return;
      }

      container.classList.remove('d-none');
      const fromRecord = pagination.from || 0;
      const toRecord = pagination.to || 0;
      const totalRecords = pagination.total || 0;
      const current = Number(pagination.current_page || 1);
      const last = Number(pagination.last_page || 1);

      let items = '';
      items += current > 1
        ? `<li><a class="dp-page-btn ajax-pagination" href="#" data-page="${current - 1}">‹ Prev</a></li>`
        : '<li><span class="dp-page-btn is-disabled">‹ Prev</span></li>';

      const startPage = Math.max(1, current - 2);
      const endPage = Math.min(last, current + 2);

      if (startPage > 1) {
        items += '<li><a class="dp-page-btn ajax-pagination" href="#" data-page="1">1</a></li>';
        if (startPage > 2) items += '<li class="dp-page-ellipsis" aria-hidden="true">...</li>';
      }

      for (let i = startPage; i <= endPage; i++) {
        items += i === current
          ? `<li><span class="dp-page-btn is-active" aria-current="page">${i}</span></li>`
          : `<li><a class="dp-page-btn ajax-pagination" href="#" data-page="${i}">${i}</a></li>`;
      }

      if (endPage < last) {
        if (endPage < last - 1) items += '<li class="dp-page-ellipsis" aria-hidden="true">...</li>';
        items += `<li><a class="dp-page-btn ajax-pagination" href="#" data-page="${last}">${last}</a></li>`;
      }

      items += current < last
        ? `<li><a class="dp-page-btn ajax-pagination" href="#" data-page="${current + 1}">Next ›</a></li>`
        : '<li><span class="dp-page-btn is-disabled">Next ›</span></li>';

      container.innerHTML = `
        <div class="dp-tabular">
          Menampilkan data <strong>${formatNumber(fromRecord)}</strong> sampai <strong>${formatNumber(toRecord)}</strong> dari <strong>${formatNumber(totalRecords)}</strong> data
        </div>
        <nav aria-label="Navigasi halaman daftar invoice">
          <ul class="dp-page-list">${items}</ul>
        </nav>
      `;
    }

    function updateStatistics(stats) {
      if (!stats) return;
      const monthlyRevenueElement = document.getElementById('monthlyRevenueValue');
      if (monthlyRevenueElement) {
        monthlyRevenueElement.textContent = `Rp ${formatNumber(stats.monthlyRevenue || 0)}`;
      }
      const pendingRevenueElement = document.getElementById('pendingRevenueValue');
      if (pendingRevenueElement) {
        pendingRevenueElement.textContent = `Rp ${formatNumber(stats.pendingRevenue || 0)}`;
      }
    }

    async function loadDataWithAjax(perPage = '10', page = 1, options = {}) {
      dpCurrentPage = Number(page) || 1;
      if (activeAjaxController) {
        activeAjaxController.abort();
      }
      activeAjaxController = new AbortController();
      const controller = activeAjaxController;
      const showSkeleton = options.silent !== true;

      if (showSkeleton) setTableLoading(true);

      const form = document.getElementById('filterForm');
      const formData = form ? new FormData(form) : new FormData();
      const params = new URLSearchParams();

      for (const [key, value] of formData.entries()) {
        if (String(value).trim() !== '') {
          params.append(key, String(value).trim());
        }
      }

      params.append('per_page', perPage);
      if (Number(page) > 1) {
        params.append('page', String(page));
      }

      try {
        const response = await fetch(`${DP_AJAX_URL}?${params.toString()}`, {
          method: 'GET',
          headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json',
          },
          signal: controller.signal,
        });

        const rawText = await response.text();
        let data = null;
        try {
          data = rawText ? JSON.parse(rawText) : null;
        } catch (_) {
          data = null;
        }

        if (controller !== activeAjaxController) return;

        if (!response.ok || !data || !data.success) {
          const msg = response.status === 419
            ? 'Sesi Anda telah berakhir. Silakan muat ulang halaman.'
            : ((data && data.message) || `Terjadi kesalahan (HTTP ${response.status}).`);
          showNotification(msg, 'error');
          return;
        }

        updateTableWithAjax(data.data.invoices, data.data.pagination);
        updateStatistics(data.data.statistics);
        updatePaginationWithAjax(data.data.pagination, perPage);
        updateInvoiceHeading();
        generateModalsFromAjaxData(data.data.invoices);
      } catch (err) {
        if (err && err.name === 'AbortError') return;
        showNotification(`Terjadi kesalahan saat memuat data: ${err?.message || 'Koneksi gagal'}`, 'error');
      } finally {
        if (controller === activeAjaxController) {
          activeAjaxController = null;
          if (showSkeleton) setTableLoading(false);
        }
      }
    }

    function formatRupiah(el, id) {
      const angka = el.value.replace(/[^0-9]/g, '');
      const number = parseInt(angka, 10) || 0;

      el.value = number.toLocaleString('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0,
      });

      const rawInput = document.getElementById(`raw${id}`);
      if (rawInput) rawInput.value = number;
    }

    function copyToClipboard(elementId) {
      const input = document.getElementById(elementId);
      if (!input) return;
      const textToCopy = input.value;

      function onCopied() {
        showNotification('Link pembayaran berhasil disalin.', 'success');
      }

      if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(textToCopy).then(onCopied).catch(() => fallbackCopy(input, onCopied));
      } else {
        fallbackCopy(input, onCopied);
      }
    }

    function fallbackCopy(input, onSuccess) {
      input.select();
      input.setSelectionRange(0, 99999);
      try {
        document.execCommand('copy');
        onSuccess();
      } catch (_) {
        showNotification('Gagal menyalin link pembayaran.', 'error');
      }
      if (window.getSelection) window.getSelection().removeAllRanges();
      input.blur();
    }

    document.addEventListener('DOMContentLoaded', function () {
      const searchInput = document.getElementById('searchInput');
      const bulanSelect = document.getElementById('bulan');
      const tahunSelect = document.getElementById('tahun');
      const agenSelect = document.getElementById('agen_id');
      const entriesSelect = document.getElementById('entriesPerPage');
      const resetBtn = document.getElementById('btnResetFilter');
      const filterForm = document.getElementById('filterForm');

      if (filterForm) {
        filterForm.addEventListener('submit', function (e) {
          e.preventDefault();
          loadDataWithAjax(getCurrentPerPage(), 1);
        });
      }

      if (searchInput) {
        searchInput.addEventListener('input', function () {
          clearTimeout(searchTimeout);
          searchTimeout = setTimeout(() => {
            loadDataWithAjax(getCurrentPerPage(), 1);
          }, 500);
        });
      }

      if (bulanSelect) {
        bulanSelect.addEventListener('change', () => loadDataWithAjax(getCurrentPerPage(), 1));
      }

      if (tahunSelect) {
        tahunSelect.addEventListener('change', () => loadDataWithAjax(getCurrentPerPage(), 1));
      }

      if (agenSelect) {
        if (typeof TomSelect !== 'undefined') {
          tsAgen = new TomSelect('#agen_id', {
            create: false,
            allowEmptyOption: true,
            onChange: () => loadDataWithAjax(getCurrentPerPage(), 1),
          });
        } else {
          agenSelect.addEventListener('change', () => loadDataWithAjax(getCurrentPerPage(), 1));
        }
      }

      if (entriesSelect) {
        entriesSelect.addEventListener('change', () => loadDataWithAjax(entriesSelect.value, 1));
      }

      if (resetBtn) {
        resetBtn.addEventListener('click', function () {
          if (searchInput) searchInput.value = '';
          if (bulanSelect) bulanSelect.value = DP_DEFAULT_MONTH;
          if (tahunSelect) tahunSelect.value = DP_DEFAULT_YEAR;
          if (tsAgen) {
            tsAgen.setValue('', true);
          } else if (agenSelect) {
            agenSelect.value = '';
          }
          loadDataWithAjax(getCurrentPerPage(), 1);
        });
      }

      initializeTooltips();
      loadDataWithAjax(getCurrentPerPage(), 1, { silent: true });
    });

    // Event delegation: collapse detail row, pagination, checkbox total, and payment confirm modal
    document.addEventListener('change', function (e) {
      const checkbox = e.target.closest('.pilihan');
      if (checkbox) {
        const tile = checkbox.closest('.dp-check-tile');
        if (tile) tile.classList.toggle('is-checked', checkbox.checked);
        const invoiceId = checkbox.getAttribute('data-id');
        if (invoiceId) recalcTotalModal(invoiceId);
      }
    });

    document.addEventListener('click', function (e) {
      const applyTotalBtn = e.target.closest('.js-apply-total');
      if (applyTotalBtn) {
        const invoiceId = applyTotalBtn.getAttribute('data-id');
        const rawTotal = applyTotalBtn.getAttribute('data-raw-total') || '0';
        const amountInput = invoiceId ? document.getElementById(`revenueAmount${invoiceId}`) : null;
        if (amountInput) {
          amountInput.value = rawTotal;
          formatRupiah(amountInput, invoiceId);
        }
        return;
      }

      const openDiscountBtn = e.target.closest('.js-open-discount-modal');
      if (openDiscountBtn) {
        openDiscountModalFromTrigger(openDiscountBtn);
        return;
      }

      const openBundleBtn = e.target.closest('.js-open-bundle-modal');
      if (openBundleBtn) {
        openBundleModalFromTrigger(openBundleBtn);
        return;
      }

      const presetBtn = e.target.closest('.js-discount-preset');
      if (presetBtn) {
        const percentInput = document.getElementById('discountPercentInput');
        if (percentInput) {
          percentInput.value = presetBtn.getAttribute('data-percent') || '0';
          updateDiscountModalPreview();
        }
        return;
      }

      const toggleBtn = e.target.closest('.js-toggle-invoice');
      if (toggleBtn) {
        const targetId = toggleBtn.getAttribute('aria-controls');
        const detailRow = targetId ? document.getElementById(targetId) : null;
        if (detailRow) {
          const willExpand = detailRow.hidden;
          detailRow.hidden = !willExpand;
          toggleBtn.setAttribute('aria-expanded', willExpand ? 'true' : 'false');
          toggleBtn.setAttribute('title', willExpand ? 'Tutup rincian invoice' : 'Lihat rincian invoice');
        }
        return;
      }

      const pageLink = e.target.closest('.ajax-pagination');
      if (pageLink) {
        e.preventDefault();
        const page = pageLink.getAttribute('data-page');
        if (page) loadDataWithAjax(getCurrentPerPage(), page);
        return;
      }

      const submitBtn = e.target.closest('button[type="submit"]');
      if (submitBtn) {
        const form = submitBtn.closest('form');
        if (form && form.action.includes('/request/pembayaran/')) {
          e.preventDefault();

          if (typeof form.reportValidity === 'function' && !form.reportValidity()) {
            return;
          }

          const modal = form.closest('.modal');
          const invoiceId = modal ? modal.id.replace('konfirmasiPembayaran', '') : '';
          const customerNameEl = modal
            ? (modal.querySelector('[data-customer-name]') || modal.querySelector('.modal-title .fw-bold'))
            : null;
          const customerName = customerNameEl ? customerNameEl.textContent : 'Customer';

          const paymentPeriodEl = form.querySelector('input[type="date"]');
          const paymentPeriod = paymentPeriodEl && paymentPeriodEl.value
            ? new Date(paymentPeriodEl.value).toLocaleDateString('id-ID', { month: 'long', year: 'numeric' })
            : 'N/A';

          const paymentAmountInput = form.querySelector(`#raw${invoiceId}`);
          const paymentAmount = paymentAmountInput ? paymentAmountInput.value : '0';

          const paymentTypeSelect = form.querySelector('select[name="tipe_pembayaran"]');
          const paymentType = paymentTypeSelect && paymentTypeSelect.selectedIndex >= 0
            ? paymentTypeSelect.options[paymentTypeSelect.selectedIndex].text
            : '-';

          const metodeSelect = form.querySelector('select[name="metode_id"]');
          const metodeBayar = metodeSelect && metodeSelect.value
            ? metodeSelect.options[metodeSelect.selectedIndex].text
            : 'Belum dipilih';

          let billAmount = 0;
          let additionalAmount = 0;
          let arrearsAmount = 0;
          let balanceUsed = 0;

          const tagihanCb = form.querySelector('input[value="tagihan"]:checked');
          if (tagihanCb) billAmount = parseFloat(tagihanCb.dataset.amount) || 0;

          const tambahanCb = form.querySelector('input[value="tambahan"]:checked');
          if (tambahanCb) additionalAmount = parseFloat(tambahanCb.dataset.amount) || 0;

          const tunggakanCb = form.querySelector('input[value="tunggakan"]:checked');
          if (tunggakanCb) arrearsAmount = parseFloat(tunggakanCb.dataset.amount) || 0;

          const saldoCb = form.querySelector('input[name="saldo"]:checked');
          if (saldoCb) balanceUsed = parseFloat(saldoCb.dataset.amount) || 0;

          const toRupiah = (num) => `Rp ${formatNumber(num)}`;

          const confirmationHtml = `
            <div class="dp-swal-head">
              <span class="dp-swal-icon dp-swal-icon--indigo" aria-hidden="true">
                <i class="bx bx-check-shield"></i>
              </span>
              <div>
                <h3 class="dp-swal-title">Konfirmasi Proses Pembayaran</h3>
                <p class="dp-swal-sub">Periksa kembali rincian pembayaran sebelum dicatat ke NBilling.</p>
              </div>
            </div>
            <div class="dp-swal-body">
              <dl class="dp-confirm-ledger">
                <div class="dp-confirm-row">
                  <dt>Nama Pelanggan</dt>
                  <dd>${escapeHtml(customerName)}</dd>
                </div>
                <div class="dp-confirm-row">
                  <dt>Tipe Pembayaran</dt>
                  <dd>${escapeHtml(paymentType)}</dd>
                </div>
                <div class="dp-confirm-row">
                  <dt>Metode Pembayaran</dt>
                  <dd>${escapeHtml(metodeBayar)}</dd>
                </div>
                <div class="dp-confirm-row">
                  <dt>Periode Bayar</dt>
                  <dd class="dp-tabular">${escapeHtml(paymentPeriod)}</dd>
                </div>
              </dl>

              <dl class="dp-confirm-ledger dp-tabular">
                <div class="dp-confirm-row">
                  <dt>Tagihan Pokok</dt>
                  <dd class="${billAmount > 0 ? '' : 'is-muted'}">${toRupiah(billAmount)}</dd>
                </div>
                <div class="dp-confirm-row">
                  <dt>Biaya Tambahan</dt>
                  <dd class="${additionalAmount > 0 ? '' : 'is-muted'}">${toRupiah(additionalAmount)}</dd>
                </div>
                <div class="dp-confirm-row">
                  <dt>Tunggakan</dt>
                  <dd class="${arrearsAmount > 0 ? '' : 'is-muted'}">${toRupiah(arrearsAmount)}</dd>
                </div>
                <div class="dp-confirm-row">
                  <dt>Potongan Saldo</dt>
                  <dd class="${balanceUsed > 0 ? 'is-credit' : 'is-muted'}">${balanceUsed > 0 ? '- ' : ''}${toRupiah(balanceUsed)}</dd>
                </div>
              </dl>

              <div class="dp-confirm-total">
                <span class="dp-confirm-total-label">Jumlah Bayar</span>
                <span class="dp-confirm-total-val dp-tabular">${toRupiah(paymentAmount)}</span>
              </div>
            </div>
          `;

          Swal.fire({
            html: confirmationHtml,
            showCancelButton: true,
            reverseButtons: true,
            buttonsStyling: false,
            confirmButtonText: '<i class="bx bx-check-circle me-1" aria-hidden="true"></i>Ya, Proses Pembayaran',
            cancelButtonText: 'Batal',
            topLayer: true,
            customClass: {
              popup: 'dp-swal-popup',
              htmlContainer: 'dp-swal-html',
              actions: 'dp-swal-actions',
              confirmButton: 'dp-btn dp-btn--primary',
              cancelButton: 'dp-btn dp-btn--secondary',
            },
          }).then((result) => {
            if (result.isConfirmed) {
              showLoadingOverlay('Memproses pembayaran...');
              form.submit();
            }
          });
        }
      }
    });

    // Pengaturan Diskon Persentase per Pelanggan (/data/pendapatan/invoice/{id}/diskon)
    function updateDiscountModalPreview() {
      if (!activeDiscountContext) return;
      const percentInput = document.getElementById('discountPercentInput');
      const rawVal = parseFloat(percentInput ? percentInput.value : '0');
      const percent = Number.isFinite(rawVal) ? Math.max(0, Math.min(100, rawVal)) : 0;
      const tagihan = activeDiscountContext.tagihan || 0;
      const adj = (activeDiscountContext.tambahan || 0) + (activeDiscountContext.tunggakan || 0) - (activeDiscountContext.saldo || 0);
      const diskonNominal = Math.round(Math.max(tagihan, 0) * (percent / 100));
      const newTotal = Math.max(tagihan - diskonNominal + adj, 0);

      const percentLabelEl = document.getElementById('discountPreviewPercentLabel');
      const tagihanEl = document.getElementById('discountPreviewTagihan');
      const nominalEl = document.getElementById('discountPreviewNominal');
      const adjEl = document.getElementById('discountPreviewAdj');
      const totalEl = document.getElementById('discountPreviewTotal');

      if (percentLabelEl) percentLabelEl.textContent = formatPercentLabel(percent);
      if (tagihanEl) tagihanEl.textContent = `Rp ${formatNumber(tagihan)}`;
      if (nominalEl) nominalEl.textContent = `- Rp ${formatNumber(diskonNominal)}`;
      if (adjEl) adjEl.textContent = `${adj < 0 ? '- ' : ''}Rp ${formatNumber(Math.abs(adj))}`;
      if (totalEl) totalEl.textContent = `Rp ${formatNumber(newTotal)}`;

      document.querySelectorAll('.js-discount-preset').forEach((btn) => {
        const btnPercent = parseFloat(btn.getAttribute('data-percent') || '0');
        btn.classList.toggle('is-active', Math.abs(btnPercent - percent) < 0.001);
      });
    }

    function openDiscountModalFromTrigger(triggerBtn) {
      const modalEl = document.getElementById('modalAturDiskon');
      if (!modalEl) return;

      const invoiceId = triggerBtn.getAttribute('data-invoice-id') || '';
      const customerName = triggerBtn.getAttribute('data-customer-name') || 'N/A';
      const paketName = triggerBtn.getAttribute('data-paket-name') || '';
      const tagihan = parseFloat(triggerBtn.getAttribute('data-tagihan') || '0') || 0;
      const tambahan = parseFloat(triggerBtn.getAttribute('data-tambahan') || '0') || 0;
      const tunggakan = parseFloat(triggerBtn.getAttribute('data-tunggakan') || '0') || 0;
      const saldo = parseFloat(triggerBtn.getAttribute('data-saldo') || '0') || 0;
      const diskonPersen = parseFloat(triggerBtn.getAttribute('data-diskon-persen') || '0') || 0;
      const catatanDiskon = triggerBtn.getAttribute('data-catatan-diskon') || '';
      const customerDiskonPersen = parseFloat(triggerBtn.getAttribute('data-customer-diskon-persen') || '0') || 0;

      activeDiscountContext = { invoiceId, tagihan, tambahan, tunggakan, saldo };

      const idInput = document.getElementById('discountInvoiceId');
      const custEl = document.getElementById('discountModalCustomerName');
      const badgeEl = document.getElementById('discountModalInvoiceBadge');
      const paketEl = document.getElementById('discountModalPaketName');
      const percentInput = document.getElementById('discountPercentInput');
      const noteInput = document.getElementById('discountNoteInput');
      const applyCheckbox = document.getElementById('discountApplyToCustomer');

      if (idInput) idInput.value = invoiceId;
      if (custEl) custEl.textContent = customerName;
      if (badgeEl) badgeEl.textContent = `#${invoiceId}`;
      if (paketEl) paketEl.textContent = paketName;
      if (percentInput) percentInput.value = diskonPersen > 0 ? formatPercentLabel(diskonPersen) : '0';
      if (noteInput) noteInput.value = catatanDiskon;
      if (applyCheckbox) applyCheckbox.checked = customerDiskonPersen > 0;

      updateDiscountModalPreview();

      if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
        bootstrap.Modal.getOrCreateInstance(modalEl).show();
      }
    }

    document.addEventListener('DOMContentLoaded', function () {
      const percentInput = document.getElementById('discountPercentInput');
      const discountForm = document.getElementById('formAturDiskon');
      const discountSubmitBtn = document.getElementById('discountSubmitBtn');
      const modalEl = document.getElementById('modalAturDiskon');

      if (percentInput) {
        percentInput.addEventListener('input', updateDiscountModalPreview);
      }

      if (discountForm) {
        discountForm.addEventListener('submit', async function (e) {
          e.preventDefault();
          const invoiceId = document.getElementById('discountInvoiceId')?.value;
          if (!invoiceId) return;

          const percentRaw = parseFloat(percentInput ? percentInput.value : '0');
          if (!Number.isFinite(percentRaw) || percentRaw < 0 || percentRaw > 100) {
            showNotification('Persentase diskon harus berada di antara 0 sampai 100%.', 'error');
            return;
          }

          const url = DP_DISCOUNT_URL_TEMPLATE.replace('__INVOICE_ID__', encodeURIComponent(invoiceId));
          const payload = {
            diskon_persen: percentRaw,
            catatan_diskon: document.getElementById('discountNoteInput')?.value || '',
            apply_to_customer: Boolean(document.getElementById('discountApplyToCustomer')?.checked),
          };

          if (discountSubmitBtn) discountSubmitBtn.disabled = true;

          try {
            const response = await fetch(url, {
              method: 'POST',
              headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || DP_CSRF_TOKEN,
                'X-Requested-With': 'XMLHttpRequest',
              },
              body: JSON.stringify(payload),
            });

            const text = await response.text();
            let result = null;
            try {
              result = text ? JSON.parse(text) : null;
            } catch (_) {
              result = null;
            }

            if (!response.ok || !result || !result.success) {
              const errMsg = result?.message || result?.errors?.diskon_persen?.[0] || `Gagal menyimpan diskon (HTTP ${response.status}).`;
              showNotification(errMsg, 'error');
              return;
            }

            if (modalEl && typeof bootstrap !== 'undefined' && bootstrap.Modal) {
              bootstrap.Modal.getOrCreateInstance(modalEl).hide();
            }

            showNotification(result.message || 'Diskon berhasil disimpan.', 'success');
            await loadDataWithAjax(getCurrentPerPage(), dpCurrentPage, { silent: true });
          } catch (err) {
            showNotification(`Gagal menghubungi server: ${err?.message || 'Koneksi gagal'}`, 'error');
          } finally {
            if (discountSubmitBtn) discountSubmitBtn.disabled = false;
          }
        });
      }
    });

    // Pengaturan Gabung Invoice (/data/pendapatan/invoice-bundle)
    function updateBundleSelectionSummary() {
      const checkboxes = Array.from(document.querySelectorAll('.js-bundle-invoice-cb'));
      let count = 0;
      let total = 0;
      checkboxes.forEach((cb) => {
        if (cb.checked) {
          count++;
          total += parseFloat(cb.getAttribute('data-net') || '0') || 0;
        }
      });

      const countEl = document.getElementById('bundleSelectedCount');
      const totalEl = document.getElementById('bundleSelectedTotal');
      const submitBtn = document.getElementById('bundleCreateSubmitBtn');

      if (countEl) countEl.textContent = `${count} invoice`;
      if (totalEl) totalEl.textContent = `Rp ${formatNumber(total)}`;
      if (submitBtn) submitBtn.disabled = count < 2;
    }

    async function openBundleModalFromTrigger(triggerBtn) {
      const modalEl = document.getElementById('modalGabungInvoice');
      if (!modalEl) return;

      const customerId = triggerBtn.getAttribute('data-customer-id') || '';
      const customerName = triggerBtn.getAttribute('data-customer-name') || 'Pelanggan';

      document.getElementById('bundleCustomerId').value = customerId;
      document.getElementById('bundleModalCustomerName').textContent = customerName;
      document.getElementById('bundleInvoicesContainer').innerHTML = '';
      document.getElementById('bundleResultBox').classList.add('d-none');
      document.getElementById('bundleErrorBox').classList.add('d-none');
      document.getElementById('bundleLoadingState').classList.remove('d-none');
      updateBundleSelectionSummary();

      if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
        bootstrap.Modal.getOrCreateInstance(modalEl).show();
      }

      try {
        const url = DP_CUSTOMER_UNPAID_URL_TEMPLATE.replace('__CUSTOMER_ID__', encodeURIComponent(customerId));
        const response = await fetch(url, {
          method: 'GET',
          headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
        });
        const json = await response.json();
        document.getElementById('bundleLoadingState').classList.add('d-none');

        if (!response.ok || !json || !json.success) {
          const errEl = document.getElementById('bundleErrorBox');
          errEl.textContent = json?.message || 'Gagal memuat daftar tagihan pelanggan.';
          errEl.classList.remove('d-none');
          return;
        }

        const invoices = json.data?.invoices || [];
        if (invoices.length < 2) {
          const errEl = document.getElementById('bundleErrorBox');
          errEl.textContent = 'Pelanggan ini hanya memiliki 1 tagihan belum bayar. Minimal dibutuhkan 2 tagihan untuk membuat link gabungan.';
          errEl.classList.remove('d-none');
        }

        const container = document.getElementById('bundleInvoicesContainer');
        container.innerHTML = invoices.map((inv) => {
          const diskonInfo = Number(inv.diskon_nominal || 0) > 0
            ? ` &middot; Diskon ${formatPercentLabel(inv.diskon_persen)}%`
            : '';
          return `
            <label class="dp-bundle-item">
              <div class="d-flex align-items-start gap-2">
                <input type="checkbox" class="form-check-input js-bundle-invoice-cb mt-1" value="${Number(inv.id)}" data-net="${Number(inv.net_tagihan || 0)}" checked>
                <div>
                  <div class="fw-bold text-dark">${escapeHtml(inv.periode_label)} <span class="dp-subtext dp-mono">#${Number(inv.id)}</span></div>
                  <div class="dp-subtext">${escapeHtml(inv.paket_name)} &middot; JT: ${escapeHtml(inv.jatuh_tempo_formatted)}${diskonInfo}</div>
                </div>
              </div>
              <div class="fw-bold dp-tabular text-dark">Rp ${formatNumber(inv.net_tagihan || 0)}</div>
            </label>
          `;
        }).join('');

        container.querySelectorAll('.js-bundle-invoice-cb').forEach((cb) => {
          cb.addEventListener('change', updateBundleSelectionSummary);
        });
        updateBundleSelectionSummary();
      } catch (err) {
        document.getElementById('bundleLoadingState').classList.add('d-none');
        const errEl = document.getElementById('bundleErrorBox');
        errEl.textContent = `Gagal menghubungi server: ${err?.message || 'Koneksi gagal'}`;
        errEl.classList.remove('d-none');
      }
    }

    document.addEventListener('DOMContentLoaded', function () {
      const bundleCreateBtn = document.getElementById('bundleCreateSubmitBtn');
      const bundleCopyBtn = document.getElementById('bundleCopyLinkBtn');

      if (bundleCopyBtn) {
        bundleCopyBtn.addEventListener('click', function () {
          copyToClipboard('bundleGeneratedLink');
        });
      }

      if (bundleCreateBtn) {
        bundleCreateBtn.addEventListener('click', async function () {
          const customerId = document.getElementById('bundleCustomerId')?.value;
          const invoiceIds = Array.from(document.querySelectorAll('.js-bundle-invoice-cb:checked')).map((cb) => Number(cb.value));
          if (!customerId || invoiceIds.length < 2) return;

          bundleCreateBtn.disabled = true;
          document.getElementById('bundleErrorBox').classList.add('d-none');

          try {
            const response = await fetch(DP_BUNDLE_CREATE_URL, {
              method: 'POST',
              headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || DP_CSRF_TOKEN,
                'X-Requested-With': 'XMLHttpRequest',
              },
              body: JSON.stringify({ customer_id: Number(customerId), invoice_ids: invoiceIds }),
            });
            const json = await response.json();
            if (!response.ok || !json || !json.success) {
              const errEl = document.getElementById('bundleErrorBox');
              errEl.textContent = json?.message || 'Gagal membuat link gabungan.';
              errEl.classList.remove('d-none');
              return;
            }

            const bundleUrl = json.data?.bundle_url || '';
            document.getElementById('bundleGeneratedLink').value = bundleUrl;
            document.getElementById('bundleOpenLinkBtn').href = bundleUrl;
            document.getElementById('bundleResultBox').classList.remove('d-none');
            showNotification('Link pembayaran gabungan berhasil dibuat.', 'success');
          } catch (err) {
            const errEl = document.getElementById('bundleErrorBox');
            errEl.textContent = `Gagal menghubungi server: ${err?.message || 'Koneksi gagal'}`;
            errEl.classList.remove('d-none');
          } finally {
            updateBundleSelectionSummary();
          }
        });
      }
    });

    // Helper bersama untuk fetch JSON dengan HTTP status check, timeout, dan auto-retry transient
    window.broadcastFetchWithRetry = async function (url, fetchOptions = {}, retryConfig = {}) {
      const maxRetries = retryConfig.maxRetries ?? 3;
      const timeoutMs = retryConfig.timeoutMs ?? 60000;
      const onRetry = typeof retryConfig.onRetry === 'function' ? retryConfig.onRetry : null;
      const retryableStatuses = new Set([408, 429, 500, 502, 503, 504, 520, 522, 524]);

      const waitMs = (ms) => new Promise((resolve) => setTimeout(resolve, ms));

      const createTimeoutSignal = () => {
        if (typeof AbortSignal !== 'undefined' && typeof AbortSignal.timeout === 'function') {
          return { signal: AbortSignal.timeout(timeoutMs), cleanup: () => {} };
        }
        const controller = new AbortController();
        const timerId = setTimeout(() => controller.abort(), timeoutMs);
        return { signal: controller.signal, cleanup: () => clearTimeout(timerId) };
      };

      for (let attempt = 0; attempt <= maxRetries; attempt++) {
        const { signal, cleanup } = createTimeoutSignal();

        try {
          const response = await fetch(url, { ...fetchOptions, signal });
          cleanup();

          const rawText = await response.text();
          let data = null;
          if (rawText.trim() !== '') {
            try {
              data = JSON.parse(rawText);
            } catch (_) {
              data = null;
            }
          }

          if (!response.ok) {
            const isAuthExpired = response.status === 401 || response.status === 419;
            const isRetryable = !isAuthExpired && retryableStatuses.has(response.status);
            let message = (data && typeof data.message === 'string' && data.message.trim() !== '')
              ? data.message.trim()
              : `Server merespons HTTP ${response.status}.`;

            if (isAuthExpired) {
              message = `Sesi login atau token keamanan berakhir (HTTP ${response.status}). Silakan refresh halaman lalu login kembali.`;
            }

            let delayOverrideMs = null;
            if (response.status === 429) {
              const retryAfter = parseInt(response.headers.get('Retry-After') || '', 10);
              if (!Number.isNaN(retryAfter) && retryAfter > 0) {
                delayOverrideMs = Math.min(retryAfter * 1000, 15000);
              }
            }

            if (isRetryable && attempt < maxRetries) {
              const delayMs = delayOverrideMs ?? (2000 * Math.pow(2, attempt));
              if (onRetry) {
                onRetry({ attempt: attempt + 1, maxRetries, delayMs, message });
              }
              await waitMs(delayMs);
              continue;
            }

            const httpErr = new Error(message);
            httpErr.status = response.status;
            httpErr.retryable = !isAuthExpired && response.status !== 422 && response.status !== 403;
            throw httpErr;
          }

          if (!data || typeof data !== 'object') {
            const invalidErr = new Error(
              response.redirected
                ? 'Sesi login kemungkinan berakhir (halaman dialihkan). Silakan refresh halaman lalu login kembali.'
                : 'Respons server bukan JSON yang valid.'
            );
            invalidErr.status = response.status;
            invalidErr.retryable = !response.redirected;
            throw invalidErr;
          }

          if (data.status !== 'success') {
            const appErr = new Error(data.message || 'Permintaan gagal diproses oleh server.');
            appErr.status = response.status;
            appErr.retryable = false;
            throw appErr;
          }

          return data;
        } catch (err) {
          cleanup();

          const isTimeout = err instanceof DOMException && (err.name === 'TimeoutError' || err.name === 'AbortError');
          const isNetwork = err instanceof TypeError;
          const shouldRetry = (isTimeout || isNetwork) && attempt < maxRetries;

          if (shouldRetry) {
            const delayMs = 2000 * Math.pow(2, attempt);
            const reason = isTimeout
              ? 'Koneksi ke server melewati batas waktu.'
              : 'Gangguan koneksi jaringan ke server.';
            if (onRetry) {
              onRetry({ attempt: attempt + 1, maxRetries, delayMs, message: reason });
            }
            await waitMs(delayMs);
            continue;
          }

          if (isTimeout) {
            const timeoutErr = new Error('Server terlalu lama merespons (timeout). Sisa antrean dapat dilanjutkan.', { cause: err });
            timeoutErr.retryable = true;
            throw timeoutErr;
          }

          if (isNetwork) {
            const netErr = new Error('Terjadi gangguan jaringan ke server. Sisa antrean dapat dilanjutkan.', { cause: err });
            netErr.retryable = true;
            throw netErr;
          }

          throw err;
        }
      }
    };

    // Handle tombol Kirim Manual Invoice Global
    document.addEventListener('DOMContentLoaded', function () {
      const btnKirimGlobal = document.getElementById('btnKirimGlobal');
      if (!btnKirimGlobal) return;

      const GLOBAL_BATCH_LIMIT = 5;
      const endpointBase = @json(route('global-invoice'));

      function getTodayKey() {
        const now = new Date();
        return `${now.getFullYear()}-${String(now.getMonth() + 1).padStart(2, '0')}-${String(now.getDate()).padStart(2, '0')}`;
      }

      function getCheckpointKey(bulan, tahun) {
        return `global_invoice_checkpoint_${bulan}_${tahun}`;
      }

      function loadCheckpoint(bulan, tahun) {
        try {
          const raw = sessionStorage.getItem(getCheckpointKey(bulan, tahun));
          if (!raw) return null;
          const parsed = JSON.parse(raw);
          if (!parsed || parsed.date !== getTodayKey() || !parsed.afterId) {
            return null;
          }
          return parsed;
        } catch (_) {
          return null;
        }
      }

      function saveCheckpoint(state) {
        try {
          sessionStorage.setItem(getCheckpointKey(state.bulan, state.tahun), JSON.stringify({
            date: getTodayKey(),
            bulan: state.bulan,
            tahun: state.tahun,
            afterId: state.afterId,
            offset: state.offset,
            processed: state.processed,
            total: state.total,
            totalSent: state.totalSent,
            totalSkipped: state.totalSkipped,
            totalFailed: state.totalFailed,
          }));
        } catch (_) {
          // Abaikan jika sessionStorage tidak tersedia
        }
      }

      function clearCheckpoint(bulan, tahun) {
        try {
          sessionStorage.removeItem(getCheckpointKey(bulan, tahun));
        } catch (_) {
          // Abaikan
        }
      }

      function buildGlobalInvoiceUrl(paramsObj) {
        const params = new URLSearchParams();
        Object.entries(paramsObj).forEach(([key, val]) => {
          if (val !== null && val !== undefined && val !== '') {
            params.set(key, String(val));
          }
        });
        return `${endpointBase}?${params.toString()}`;
      }

      function updateGlobalProgressModal(state, retryNote = '') {
        const safeProcessed = Math.min(state.processed, state.total);
        const progress = state.total > 0 ? Math.min(100, Math.round((safeProcessed / state.total) * 100)) : 0;
        const progressBar = document.getElementById('swal-progress-bar');
        const progressText = document.getElementById('swal-progress-text');
        const sentCount = document.getElementById('swal-sent-count');
        const skippedCount = document.getElementById('swal-skipped-count');
        const failedCount = document.getElementById('swal-failed-count');
        const retryNoteEl = document.getElementById('swal-retry-note');

        if (progressBar) {
          progressBar.style.width = `${progress}%`;
          progressBar.setAttribute('aria-valuenow', String(progress));
          progressBar.textContent = `${progress}%`;
        }
        if (progressText) {
          progressText.innerHTML = `Memproses: <b>${safeProcessed}</b> dari <b>${state.total}</b> pelanggan`;
        }
        if (sentCount) sentCount.textContent = String(state.totalSent);
        if (skippedCount) skippedCount.textContent = String(state.totalSkipped);
        if (failedCount) failedCount.textContent = String(state.totalFailed);
        if (retryNoteEl) {
          retryNoteEl.textContent = retryNote;
          retryNoteEl.hidden = retryNote === '';
        }
      }

      function openGlobalProgressModal(state) {
        Swal.fire({
          title: 'Mengirim WhatsApp...',
          html: `
            <div class="progress mb-3" style="height: 20px;">
              <div id="swal-progress-bar" class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" style="width: 0%" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">0%</div>
            </div>
            <p id="swal-progress-text" class="mb-2">Memproses: <b>${state.processed}</b> dari <b>${state.total}</b> pelanggan</p>
            <div class="small mb-2">
              <span class="text-success">Berhasil: <strong id="swal-sent-count">${state.totalSent}</strong></span> |
              <span class="text-secondary">Dilewati: <strong id="swal-skipped-count">${state.totalSkipped}</strong></span> |
              <span class="text-danger">Gagal: <strong id="swal-failed-count">${state.totalFailed}</strong></span>
            </div>
            <p id="swal-retry-note" class="small text-warning fw-semibold mb-0" hidden></p>
          `,
          topLayer: true,
          allowOutsideClick: false,
          showConfirmButton: false,
          didOpen: () => updateGlobalProgressModal(state),
        });
      }

      async function processBatch(state, reopenModal = false) {
        if (reopenModal || !document.getElementById('swal-progress-bar')) {
          openGlobalProgressModal(state);
        } else {
          updateGlobalProgressModal(state);
        }

        try {
          const url = buildGlobalInvoiceUrl({
            bulan: state.bulan,
            tahun: state.tahun,
            mode: 'process',
            offset: state.offset,
            after_id: state.afterId,
            limit: GLOBAL_BATCH_LIMIT,
          });

          const data = await window.broadcastFetchWithRetry(
            url,
            { headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' } },
            {
              maxRetries: 3,
              timeoutMs: 60000,
              onRetry: ({ attempt, maxRetries, delayMs }) => {
                const sec = Math.ceil(delayMs / 1000);
                updateGlobalProgressModal(
                  state,
                  `Koneksi melambat, mencoba ulang otomatis (${attempt}/${maxRetries}) dalam ${sec} detik...`
                );
              },
            }
          );

          const batchProcessed = data.processed || 0;
          const nextState = {
            ...state,
            processed: state.processed + batchProcessed,
            offset: data.offset_next ?? (state.offset + batchProcessed),
            afterId: data.last_id ?? state.afterId,
            totalSent: state.totalSent + (data.sent || 0),
            totalSkipped: state.totalSkipped + (data.skipped || 0),
            totalFailed: state.totalFailed + (data.failed || 0),
          };

          saveCheckpoint(nextState);
          updateGlobalProgressModal(nextState, '');

          const hasMore = data.has_more !== undefined
            ? Boolean(data.has_more)
            : (nextState.offset < nextState.total && batchProcessed > 0);

          if (hasMore && batchProcessed > 0) {
            const nextDelayMs = (data.sent || 0) === 0 && (data.failed || 0) === 0 ? 50 : 1000;
            setTimeout(() => {
              processBatch(nextState, false);
            }, nextDelayMs);
            return;
          }

          clearCheckpoint(nextState.bulan, nextState.tahun);
          const progressBar = document.getElementById('swal-progress-bar');
          if (progressBar) {
            progressBar.style.width = '100%';
            progressBar.textContent = '100%';
          }

          setTimeout(() => {
            Swal.fire({
              title: 'Selesai!',
              text: `Proses massal selesai. Diproses: ${nextState.processed}. Berhasil: ${nextState.totalSent}, Dilewati: ${nextState.totalSkipped}, Gagal: ${nextState.totalFailed}.`,
              icon: 'success',
              topLayer: true,
            });
          }, 400);
        } catch (error) {
          saveCheckpoint(state);
          const canResume = error?.retryable !== false;
          const detailMsg = error?.message || 'Terjadi gangguan jaringan atau server.';

          Swal.fire({
            title: 'Terhenti!',
            text: `${detailMsg} Progres sementara: ${state.processed} dari ${state.total} pelanggan (Terkirim: ${state.totalSent}, Dilewati: ${state.totalSkipped}, Gagal: ${state.totalFailed}).`,
            icon: 'warning',
            showCancelButton: canResume,
            confirmButtonText: canResume ? 'Lanjutkan Sisa Antrean' : 'OK',
            cancelButtonText: 'Tutup',
            topLayer: true,
          }).then((res) => {
            if (canResume && res.isConfirmed) {
              processBatch(state, true);
            }
          });
        }
      }

      async function confirmMassSend(bulan, tahun) {
        Swal.fire({
          title: 'Menyiapkan Data...',
          text: 'Menghitung total antrean pelanggan...',
          topLayer: true,
          allowOutsideClick: false,
          didOpen: () => {
            Swal.showLoading();
          },
        });

        try {
          const data = await window.broadcastFetchWithRetry(
            buildGlobalInvoiceUrl({ bulan, tahun, mode: 'count' }),
            { headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' } },
            { maxRetries: 1, timeoutMs: 30000 }
          );

          const total = data.total || 0;
          const toSend = data.to_send ?? total;
          if (total === 0) {
            clearCheckpoint(bulan, tahun);
            Swal.fire({ title: 'Kosong', text: 'Tidak ada tagihan belum bayar untuk periode ini.', icon: 'info', topLayer: true });
            return;
          }

          if (toSend === 0) {
            clearCheckpoint(bulan, tahun);
            Swal.fire({
              title: 'Sudah Terkirim Semua',
              text: `Seluruh ${total} pelanggan yang cocok pada periode ini sudah dikirimi invoice.`,
              icon: 'info',
              topLayer: true,
            });
            return;
          }

          const checkpoint = loadCheckpoint(bulan, tahun);
          if (checkpoint && checkpoint.afterId && checkpoint.processed < total) {
            const resumePrompt = await Swal.fire({
              title: 'Lanjutkan Antrean Terakhir?',
              text: `Ditemukan progres sebelumnya (${checkpoint.processed} dari ${total} pelanggan sudah diperiksa). Ingin melanjutkan dari titik terakhir atau mulai dari awal?`,
              icon: 'question',
              showDenyButton: true,
              showCancelButton: true,
              confirmButtonText: 'Lanjutkan Sisa Antrean',
              denyButtonText: 'Mulai dari Awal',
              cancelButtonText: 'Batal',
              topLayer: true,
            });

            if (resumePrompt.isConfirmed) {
              processBatch({
                ...checkpoint,
                bulan,
                tahun,
                total,
              }, true);
              return;
            }
            if (!resumePrompt.isDenied) {
              return;
            }
            clearCheckpoint(bulan, tahun);
          }

          processBatch({
            bulan,
            tahun,
            total,
            offset: 0,
            afterId: null,
            processed: 0,
            totalSent: 0,
            totalSkipped: 0,
            totalFailed: 0,
          }, true);
        } catch (err) {
          Swal.fire({
            title: 'Gagal!',
            text: err?.message || 'Gagal mengambil data antrean.',
            icon: 'error',
            topLayer: true,
          });
        }
      }

      btnKirimGlobal.addEventListener('click', function (e) {
        e.preventDefault();

        const bulanEl = document.getElementById('bulan');
        const tahunEl = document.getElementById('tahun');
        const bulan = bulanEl.value;
        const tahun = tahunEl.value;

        const bulanText = bulanEl.options[bulanEl.selectedIndex].text;
        const tahunText = tahunEl.options[tahunEl.selectedIndex].text;

        Swal.fire({
          html: `
            <div class="dp-swal-head">
              <span class="dp-swal-icon dp-swal-icon--warn" aria-hidden="true">
                <i class="bx bx-message-dots"></i>
              </span>
              <div>
                <h3 class="dp-swal-title">Kirim Invoice Massal?</h3>
                <p class="dp-swal-sub">Konfirmasi pengiriman pesan tagihan WhatsApp via Mekari Qontak.</p>
              </div>
            </div>
            <div class="dp-swal-body">
              <dl class="dp-confirm-ledger">
                <div class="dp-confirm-row">
                  <dt>Target Status</dt>
                  <dd>Belum Bayar</dd>
                </div>
                <div class="dp-confirm-row">
                  <dt>Periode Filter</dt>
                  <dd class="dp-tabular">${escapeHtml(bulanText)} ${escapeHtml(tahunText)}</dd>
                </div>
              </dl>
              <p class="dp-modal-hint m-0">Sistem akan menghitung jumlah antrean terlebih dahulu sebelum mulai mengirim per batch.</p>
            </div>
          `,
          showCancelButton: true,
          reverseButtons: true,
          buttonsStyling: false,
          confirmButtonText: '<i class="bx bx-send me-1" aria-hidden="true"></i>Ya, Kirim Sekarang',
          cancelButtonText: 'Batal',
          topLayer: true,
          customClass: {
            popup: 'dp-swal-popup',
            htmlContainer: 'dp-swal-html',
            actions: 'dp-swal-actions',
            confirmButton: 'dp-btn dp-btn--primary',
            cancelButton: 'dp-btn dp-btn--secondary',
          },
        }).then((result) => {
          if (result.isConfirmed) {
            confirmMassSend(bulan, tahun);
          }
        });
      });
    });

    // Handle Native Dialog Broadcast Reminder Pembayaran
    document.addEventListener('DOMContentLoaded', function () {
      const btnBroadcastReminder = document.getElementById('btnBroadcastReminder');
      const dialog = document.getElementById('broadcastReminderDialog');
      if (!btnBroadcastReminder || !dialog) return;

      const reminderEndpoint = @json(route('pendapatan.broadcast-reminder'));
      const closeBtn = document.getElementById('reminderCloseBtn');
      const cancelBtn = document.getElementById('reminderCancelBtn');
      const retryBtn = document.getElementById('reminderRetryBtn');
      const batchStatusEl = document.getElementById('reminderBatchStatus');
      const logsLink = document.getElementById('reminderLogsLink');
      const confirmSendBtn = document.getElementById('reminderConfirmSendBtn');
      const confirmBtnLabel = document.getElementById('reminderConfirmBtnLabel');
      const dialogFooter = document.getElementById('reminderDialogFooter');

      const statePanels = {
        loading: document.getElementById('reminderStateLoading'),
        empty: document.getElementById('reminderStateEmpty'),
        error: document.getElementById('reminderStateError'),
        confirm: document.getElementById('reminderStateConfirm'),
        progress: document.getElementById('reminderStateProgress'),
        done: document.getElementById('reminderStateDone'),
      };

      let isBroadcastingReminder = false;
      let isSendingBatch = false;
      let currentSession = null;

      function setTriggerBusy(busy) {
        isBroadcastingReminder = busy;
        if (busy) {
          btnBroadcastReminder.setAttribute('aria-disabled', 'true');
          btnBroadcastReminder.classList.add('opacity-50');
        } else {
          btnBroadcastReminder.removeAttribute('aria-disabled');
          btnBroadcastReminder.classList.remove('opacity-50');
        }
      }

      function setCloseControlsLocked(locked) {
        isSendingBatch = locked;
        if (locked) {
          closeBtn.setAttribute('aria-disabled', 'true');
        } else {
          closeBtn.removeAttribute('aria-disabled');
        }
      }

      function showDialogState(stateName) {
        Object.entries(statePanels).forEach(([key, panel]) => {
          if (panel) panel.hidden = key !== stateName;
        });

        retryBtn.hidden = true;
        logsLink.hidden = true;
        confirmSendBtn.hidden = true;
        cancelBtn.hidden = false;

        if (stateName === 'loading' || stateName === 'progress') {
          dialogFooter.hidden = true;
        } else if (stateName === 'empty') {
          dialogFooter.hidden = false;
          cancelBtn.textContent = 'Tutup';
        } else if (stateName === 'error') {
          dialogFooter.hidden = false;
          cancelBtn.textContent = 'Tutup';
          retryBtn.textContent = currentSession?.resumeState ? 'Lanjutkan Sisa Antrean' : 'Coba Lagi';
          retryBtn.hidden = false;
        } else if (stateName === 'confirm') {
          dialogFooter.hidden = false;
          cancelBtn.textContent = 'Batal';
          confirmSendBtn.hidden = false;
        } else if (stateName === 'done') {
          dialogFooter.hidden = false;
          cancelBtn.textContent = 'Selesai';
          logsLink.hidden = false;
        }
      }

      function getActiveFilters() {
        const bulanSelect = document.getElementById('bulan');
        const tahunSelect = document.getElementById('tahun');
        const agenSelect = document.getElementById('agen_id');
        const searchInput = document.getElementById('searchInput');

        const bulan = bulanSelect ? bulanSelect.value : '';
        const tahun = tahunSelect ? tahunSelect.value : '';
        const agenId = typeof tsAgen !== 'undefined' && tsAgen
          ? tsAgen.getValue()
          : (agenSelect ? agenSelect.value : '');
        const search = searchInput ? searchInput.value.trim() : '';

        const bulanText = bulanSelect && bulanSelect.selectedIndex >= 0
          ? bulanSelect.options[bulanSelect.selectedIndex].text
          : 'Semua Bulan';
        const tahunText = tahunSelect && tahunSelect.selectedIndex >= 0
          ? tahunSelect.options[tahunSelect.selectedIndex].text
          : 'Semua Tahun';
        const agenText = agenSelect && agenSelect.selectedIndex >= 0
          ? agenSelect.options[agenSelect.selectedIndex].text
          : 'Semua Agen';

        return {
          payload: {
            bulan: bulan !== '' ? bulan : null,
            tahun: tahun !== '' ? tahun : null,
            agen_id: agenId !== '' ? agenId : null,
            search: search !== '' ? search : null,
          },
          labels: {
            periode: `${bulanText} / ${tahunText}`,
            agen: agenId !== '' ? agenText : 'Semua Agen',
            search,
          },
        };
      }

      function setReminderBatchStatus(message = '') {
        if (!batchStatusEl) return;
        batchStatusEl.textContent = message;
        batchStatusEl.hidden = message === '';
      }

      async function postBroadcastReminder(bodyPayload, retryConfig = {}) {
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        return window.broadcastFetchWithRetry(
          reminderEndpoint,
          {
            method: 'POST',
            headers: {
              'Content-Type': 'application/json',
              'Accept': 'application/json',
              'X-CSRF-TOKEN': csrfToken,
              'X-Requested-With': 'XMLHttpRequest',
            },
            body: JSON.stringify(bodyPayload),
          },
          retryConfig
        );
      }

      function updateProgressUI(offset, total, sent, skipped, failed) {
        const progress = total > 0 ? Math.min(100, Math.round((offset / total) * 100)) : 0;
        const bar = document.getElementById('reminderProgressBar');
        const percentEl = document.getElementById('reminderProgressPercent');
        const textEl = document.getElementById('reminderProgressText');

        if (bar) {
          bar.style.width = `${progress}%`;
          bar.setAttribute('aria-valuenow', String(progress));
        }
        if (percentEl) percentEl.textContent = `${progress}%`;
        if (textEl) textEl.innerHTML = `Memproses <strong>${offset}</strong> dari <strong>${total}</strong> pelanggan`;

        document.getElementById('reminderSentCount').textContent = String(sent);
        document.getElementById('reminderSkippedCount').textContent = String(skipped);
        document.getElementById('reminderFailedCount').textContent = String(failed);
      }

      function renderDoneUI(total, sent, skipped, failed) {
        const badge = document.getElementById('reminderDoneBadge');
        const icon = document.getElementById('reminderDoneIcon');
        const title = document.getElementById('reminderDoneTitle');
        const desc = document.getElementById('reminderDoneDesc');

        const hasPartialFailure = failed > 0 && sent === 0;
        badge.className = `reminder-state-panel__badge ${hasPartialFailure ? 'reminder-state-panel__badge--warning' : 'reminder-state-panel__badge--success'}`;
        icon.className = `bx ${hasPartialFailure ? 'bx-error' : 'bx-check-circle'}`;
        title.textContent = hasPartialFailure ? 'Broadcast Selesai dengan Kendala' : 'Broadcast Reminder Selesai';
        desc.textContent = `Sebanyak ${total} pelanggan pada antrean telah diperiksa.`;

        document.getElementById('reminderDoneSent').textContent = String(sent);
        document.getElementById('reminderDoneSkipped').textContent = String(skipped);
        document.getElementById('reminderDoneFailed').textContent = String(failed);

        setCloseControlsLocked(false);
        setTriggerBusy(false);
        showDialogState('done');
        cancelBtn.focus();
      }

      async function runReminderBatch(filterPayload, offset, total, totalSent, totalSkipped, totalFailed, afterId = null) {
        if ((offset === 0 && afterId === null) || statePanels.progress.hidden) {
          setCloseControlsLocked(true);
          showDialogState('progress');
        }
        setReminderBatchStatus('');
        updateProgressUI(offset, total, totalSent, totalSkipped, totalFailed);

        const activeState = {
          filterPayload,
          offset,
          afterId,
          total,
          totalSent,
          totalSkipped,
          totalFailed,
        };

        try {
          const data = await postBroadcastReminder(
            {
              ...filterPayload,
              mode: 'process',
              offset,
              after_id: afterId,
              limit: 5,
            },
            {
              maxRetries: 3,
              timeoutMs: 60000,
              onRetry: ({ attempt, maxRetries, delayMs }) => {
                const sec = Math.ceil(delayMs / 1000);
                setReminderBatchStatus(
                  `Koneksi ke server melambat, mencoba ulang otomatis (${attempt}/${maxRetries}) dalam ${sec} detik...`
                );
              },
            }
          );

          const batchProcessed = data.processed || 0;
          const newProcessed = offset + batchProcessed;
          const newSent = totalSent + (data.sent || 0);
          const newSkipped = totalSkipped + (data.skipped || 0);
          const newFailed = totalFailed + (data.failed || 0);
          const nextAfterId = data.last_id ?? afterId;

          if (currentSession) {
            currentSession.resumeState = {
              filterPayload,
              offset: newProcessed,
              afterId: nextAfterId,
              total,
              totalSent: newSent,
              totalSkipped: newSkipped,
              totalFailed: newFailed,
            };
          }

          const hasMore = data.has_more !== undefined
            ? Boolean(data.has_more)
            : (newProcessed < total && batchProcessed > 0);

          if (hasMore && batchProcessed > 0) {
            updateProgressUI(newProcessed, total, newSent, newSkipped, newFailed);
            const nextDelayMs = (data.sent || 0) === 0 && (data.failed || 0) === 0 ? 50 : 1000;
            setTimeout(() => {
              runReminderBatch(filterPayload, newProcessed, total, newSent, newSkipped, newFailed, nextAfterId);
            }, nextDelayMs);
          } else {
            if (currentSession) {
              currentSession.resumeState = null;
            }
            updateProgressUI(Math.max(newProcessed, total), Math.max(newProcessed, total), newSent, newSkipped, newFailed);
            setTimeout(() => {
              renderDoneUI(Math.max(newProcessed, total), newSent, newSkipped, newFailed);
            }, 350);
          }
        } catch (err) {
          setReminderBatchStatus('');
          setCloseControlsLocked(false);
          setTriggerBusy(false);
          if (currentSession) {
            currentSession.resumeState = activeState;
          }
          document.getElementById('reminderErrorTitle').textContent = 'Pengiriman Terhenti';
          document.getElementById('reminderErrorDesc').textContent =
            `${err.message || 'Terjadi gangguan saat mengirim reminder.'} Progres terakhir: ${offset} dari ${total} pelanggan.`;
          showDialogState('error');
          if (err.retryable === false && retryBtn) {
            retryBtn.hidden = true;
          }
          cancelBtn.focus();
        }
      }

      async function loadQueueSummary() {
        const { payload, labels } = getActiveFilters();
        currentSession = { payload, labels, total: 0, resumeState: null };

        const previewEl = dialog.querySelector('.reminder-preview');
        if (previewEl) previewEl.open = false;

        setTriggerBusy(true);
        setCloseControlsLocked(false);
        setReminderBatchStatus('');
        showDialogState('loading');
        if (!dialog.open) {
          dialog.showModal();
        }

        try {
          const countData = await postBroadcastReminder(
            {
              ...payload,
              mode: 'count',
            },
            { maxRetries: 1, timeoutMs: 30000 }
          );

          const total = countData.total || 0;
          const alreadySentToday = countData.already_sent_today || 0;
          const toSend = countData.to_send || 0;

          if (total === 0) {
            setTriggerBusy(false);
            document.getElementById('reminderEmptyTitle').textContent = 'Tidak Ada Penerima';
            document.getElementById('reminderEmptyDesc').textContent =
              'Tidak ada pelanggan aktif berstatus Belum Bayar yang sesuai dengan filter saat ini.';
            showDialogState('empty');
            cancelBtn.focus();
            return;
          }

          if (toSend === 0) {
            setTriggerBusy(false);
            document.getElementById('reminderEmptyTitle').textContent = 'Sudah Terkirim Hari Ini';
            document.getElementById('reminderEmptyDesc').textContent =
              `Seluruh ${total} pelanggan yang cocok dengan filter sudah dikirimi reminder pembayaran hari ini.`;
            showDialogState('empty');
            cancelBtn.focus();
            return;
          }

          currentSession.total = total;
          document.getElementById('reminderToSendCount').textContent = String(toSend);
          document.getElementById('reminderTotalCount').textContent = String(total);
          document.getElementById('reminderSkippedTodayCount').textContent = String(alreadySentToday);
          document.getElementById('reminderFilterPeriode').textContent = labels.periode;
          document.getElementById('reminderFilterAgen').textContent = labels.agen;

          const searchRow = document.getElementById('reminderFilterSearchRow');
          if (labels.search) {
            document.getElementById('reminderFilterSearch').textContent = labels.search;
            searchRow.hidden = false;
          } else {
            searchRow.hidden = true;
          }

          confirmBtnLabel.textContent = `Kirim ke ${toSend} Pelanggan`;
          showDialogState('confirm');
          cancelBtn.focus();
        } catch (err) {
          setTriggerBusy(false);
          document.getElementById('reminderErrorTitle').textContent = 'Gagal Memuat Antrean';
          document.getElementById('reminderErrorDesc').textContent =
            err.message || 'Gagal menghitung data penerima broadcast reminder.';
          showDialogState('error');
          cancelBtn.focus();
        }
      }

      btnBroadcastReminder.addEventListener('click', function (e) {
        e.preventDefault();
        if (isBroadcastingReminder || btnBroadcastReminder.getAttribute('aria-disabled') === 'true') {
          return;
        }
        loadQueueSummary();
      });

      confirmSendBtn.addEventListener('click', function () {
        if (!currentSession || isSendingBatch) return;
        runReminderBatch(currentSession.payload, 0, currentSession.total, 0, 0, 0, null);
      });

      retryBtn.addEventListener('click', function () {
        if (isSendingBatch) return;
        const resume = currentSession?.resumeState;
        if (resume) {
          setTriggerBusy(true);
          runReminderBatch(
            resume.filterPayload,
            resume.offset,
            resume.total,
            resume.totalSent,
            resume.totalSkipped,
            resume.totalFailed,
            resume.afterId
          );
          return;
        }
        loadQueueSummary();
      });

      function requestDialogClose() {
        if (isSendingBatch) return;
        dialog.close();
      }

      closeBtn.addEventListener('click', requestDialogClose);
      cancelBtn.addEventListener('click', requestDialogClose);

      dialog.addEventListener('cancel', function (e) {
        if (isSendingBatch) {
          e.preventDefault();
        }
      });

      dialog.addEventListener('close', function () {
        if (!isSendingBatch) {
          setTriggerBusy(false);
        }
      });

      const isOutsideDialog = (e) => {
        const rect = dialog.getBoundingClientRect();
        return e.clientX < rect.left || e.clientX > rect.right || e.clientY < rect.top || e.clientY > rect.bottom;
      };
      let pressedOutside = false;
      dialog.addEventListener('pointerdown', (e) => {
        pressedOutside = isOutsideDialog(e);
      });
      dialog.addEventListener('pointerup', (e) => {
        if (!isSendingBatch && pressedOutside && isOutsideDialog(e)) {
          dialog.close();
        }
      });
    });
  </script>

  <script src="https://cdn.jsdelivr.net/npm/driver.js@1.0.1/dist/driver.js.iife.js"></script>
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      if (typeof window.driver !== 'undefined') {
        const driver = window.driver.js.driver;
        const driverObjWA = driver({
          showProgress: true,
          nextBtnText: 'Lanjut &rarr;',
          prevBtnText: '&larr; Kembali',
          doneBtnText: 'Selesai',
          steps: [
            { element: '#tutorial-wa-container', popover: { title: 'Fitur Kirim WhatsApp', description: 'Gunakan fitur ini untuk mengirimkan tagihan atau reminder pembayaran ke pelanggan yang berstatus "Belum Bayar" pada filter terpilih.', side: 'bottom', align: 'start' } },
            { element: '#btnKirimGlobal', popover: { title: 'Kirim Invoice Global', description: 'Klik tombol ini untuk mengirim invoice massal satu per satu melalui Mekari Qontak (template payment_invoice). Jangan menutup halaman sebelum proses selesai.', side: 'bottom', align: 'start' } },
            { element: '#btnBroadcastReminder', popover: { title: 'Broadcast Reminder Pembayaran', description: 'Klik tombol ini untuk mengirim pengingat pembayaran (template reminder_pembayaran) sesuai filter Bulan, Tahun, Agen, dan Pencarian aktif. Maksimal 1x per hari per pelanggan.', side: 'bottom', align: 'start' } },
            { element: '#filterForm', popover: { title: 'Filter Data', description: 'Pesan WhatsApp akan dikirimkan kepada pelanggan pada filter Bulan, Tahun, Agen, dan Pencarian yang sedang Anda pilih di atas ini.', side: 'bottom', align: 'start' } },
          ],
        });

        const tutorialBtn = document.getElementById('btn-tutorial-wa');
        if (tutorialBtn) {
          tutorialBtn.addEventListener('click', function () {
            driverObjWA.drive();
          });
        }
      }
    });
  </script>
@endsection
