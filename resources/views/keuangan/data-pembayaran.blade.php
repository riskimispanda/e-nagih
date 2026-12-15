@extends('layouts.contentNavbarLayout')

@section('title', 'Data Pembayaran')

@push('head')
  <meta name="csrf-token" content="{{ csrf_token() }}">
@endpush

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
      color: #64748b;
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

    .dp-btn--danger {
      background: var(--dp-danger-text);
      border-color: var(--dp-danger-text);
      color: #ffffff;
    }

    .dp-btn--danger:hover:not(:disabled) {
      background: #9f1239;
      border-color: #9f1239;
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

    .dp-kpi-icon--teal {
      background: var(--dp-teal-soft);
      color: var(--dp-teal);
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

    /* Method Summary Section (3 Cards) */
    .dp-method-card {
      background: var(--dp-bg-card);
      border: 1px solid var(--dp-border);
      border-radius: var(--dp-radius-lg);
      padding: 1.15rem 1.35rem;
      box-shadow: var(--dp-shadow-sm);
      display: flex;
      flex-direction: column;
      gap: 0.9rem;
    }

    .dp-section-head {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 0.5rem;
    }

    .dp-section-title {
      font-size: 0.92rem;
      font-weight: 700;
      color: var(--dp-text-primary);
      margin: 0;
      display: inline-flex;
      align-items: center;
      gap: 0.45rem;
    }

    .dp-method-grid {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 0.9rem;
    }

    @media (max-width: 991.98px) {
      .dp-method-grid {
        grid-template-columns: 1fr;
      }
    }

    .dp-method-item {
      background: var(--dp-bg-subtle);
      border: 1px solid var(--dp-border);
      border-radius: var(--dp-radius-md);
      padding: 0.95rem 1.1rem;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      gap: 0.6rem;
    }

    /* Main Unified Surface Card */
    .dp-surface-card {
      background: var(--dp-bg-card);
      border: 1px solid var(--dp-border);
      border-radius: var(--dp-radius-lg);
      box-shadow: var(--dp-shadow-sm);
      overflow: hidden;
      container-type: inline-size;
    }

    /* Filter Section */
    .dp-filter-section {
      padding: 1.2rem 1.35rem 1.05rem;
      border-bottom: 1px solid var(--dp-border);
      background: var(--dp-bg-card);
    }

    .dp-filter-grid {
      display: grid;
      grid-template-columns: repeat(12, minmax(0, 1fr));
      gap: 0.75rem;
      align-items: end;
    }

    .dp-col-search {
      grid-column: span 4;
    }

    .dp-col-agen {
      grid-column: span 3;
    }

    .dp-col-metode {
      grid-column: span 2;
    }

    .dp-col-bulan {
      grid-column: span 2;
    }

    .dp-col-reset {
      grid-column: span 1;
    }

    @media (max-width: 1199.98px) {
      .dp-col-search {
        grid-column: span 12;
      }

      .dp-col-agen,
      .dp-col-metode {
        grid-column: span 4;
      }

      .dp-col-bulan {
        grid-column: span 3;
      }

      .dp-col-reset {
        grid-column: span 1;
      }
    }

    @media (max-width: 767.98px) {
      .dp-col-agen,
      .dp-col-metode,
      .dp-col-bulan,
      .dp-col-reset {
        grid-column: span 12;
      }
    }

    .dp-field label {
      display: block;
      font-size: 0.74rem;
      font-weight: 700;
      color: var(--dp-text-secondary);
      margin-bottom: 0.35rem;
    }

    .dp-input,
    .dp-select,
    .dp-textarea {
      width: 100%;
      min-height: 38px;
      padding: 0.45rem 0.75rem;
      border: 1px solid var(--dp-border-strong);
      border-radius: 9px;
      background: #ffffff;
      color: var(--dp-text-primary);
      font-size: 0.8125rem;
      transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }

    .dp-input:focus,
    .dp-select:focus,
    .dp-textarea:focus {
      border-color: var(--dp-accent);
      box-shadow: 0 0 0 3px rgba(67, 56, 202, 0.16);
      outline: none;
    }

    .dp-input--readonly {
      background: var(--dp-bg-subtle);
      color: var(--dp-text-secondary);
    }

    .dp-search-wrap {
      position: relative;
    }

    .dp-search-icon {
      position: absolute;
      inset-block: 0;
      inset-inline-start: 0.75rem;
      display: inline-flex;
      align-items: center;
      color: var(--dp-text-muted);
      pointer-events: none;
      font-size: 1rem;
    }

    .dp-input--with-icon {
      padding-inline-start: 2.25rem;
    }

    .ts-wrapper.single .ts-control {
      min-height: 38px;
      border-radius: 9px;
      border-color: var(--dp-border-strong);
      padding: 0.42rem 0.75rem;
      font-size: 0.8125rem;
      box-shadow: none;
    }

    /* Table Header & Toolbar */
    .dp-table-header {
      padding: 1.05rem 1.35rem;
      border-bottom: 1px solid var(--dp-border);
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 0.75rem;
      background: var(--dp-bg-card);
    }

    .dp-table-title-group {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 0.6rem;
    }

    .dp-table-title {
      font-size: 1rem;
      font-weight: 800;
      color: var(--dp-text-primary);
      margin: 0;
    }

    .dp-toolbar {
      padding: 0.85rem 1.35rem;
      border-bottom: 1px solid var(--dp-border);
      background: var(--dp-bg-subtle);
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 0.75rem;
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
      font-weight: 500;
    }

    .dp-entries-select {
      min-height: 32px;
      padding: 0.25rem 1.75rem 0.25rem 0.6rem;
      border-radius: 8px;
      border: 1px solid var(--dp-border-strong);
      font-size: 0.78rem;
      font-weight: 600;
      color: var(--dp-text-primary);
      background-color: #ffffff;
    }

    /* Table Layout */
    .dp-table-wrap {
      width: 100%;
      overflow-x: auto;
    }

    .dp-table {
      width: 100%;
      border-collapse: collapse;
      margin: 0;
    }

    .dp-table thead th {
      background: var(--dp-bg-subtle);
      color: var(--dp-text-muted);
      font-size: 0.7rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.045em;
      padding: 0.82rem 0.9rem;
      border-bottom: 1px solid var(--dp-border);
      white-space: nowrap;
      text-align: left;
    }

    .dp-table thead th.dp-align-end,
    .dp-table tbody td.dp-cell-end {
      text-align: right;
    }

    .dp-table thead th.dp-align-center,
    .dp-table tbody td.dp-cell-center {
      text-align: center;
    }

    .dp-table tbody tr.dp-main-row {
      background: #ffffff;
      transition: background-color 0.14s ease;
    }

    .dp-table tbody tr.dp-main-row:hover {
      background: #f8fafc;
    }

    .dp-table tbody tr.dp-main-row.dp-row-trashed {
      background: #fff5f6;
    }

    .dp-table tbody tr.dp-main-row > th,
    .dp-table tbody tr.dp-main-row > td {
      padding: 0.85rem 0.9rem;
      border-bottom: 1px solid #f1f5f9;
      vertical-align: middle;
      font-size: 0.8125rem;
      color: var(--dp-text-secondary);
      font-weight: 400;
    }

    .dp-cust-wrap {
      display: flex;
      align-items: flex-start;
      gap: 0.55rem;
      min-width: 190px;
    }

    .dp-expand-btn {
      width: 28px;
      height: 28px;
      border-radius: 8px;
      border: 1px solid var(--dp-border);
      background: #ffffff;
      color: var(--dp-text-muted);
      display: inline-flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
      cursor: pointer;
      padding: 0;
      transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
    }

    .dp-expand-btn:hover {
      background: var(--dp-accent-soft);
      border-color: #c7d2fe;
      color: var(--dp-accent);
    }

    .dp-expand-btn:focus-visible {
      outline: 3px solid var(--dp-accent);
      outline-offset: 1px;
    }

    .dp-expand-icon {
      font-size: 1.05rem;
      transition: transform 0.18s ease;
    }

    .dp-expand-btn[aria-expanded="true"] {
      background: var(--dp-accent-soft);
      border-color: #c7d2fe;
      color: var(--dp-accent);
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
      margin-top: 0.14rem;
      line-height: 1.35;
    }

    .dp-amount-val {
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

    .dp-badge--info {
      background: var(--dp-info-bg);
      border-color: var(--dp-info-border);
      color: var(--dp-info-text);
    }

    .dp-badge--neutral {
      background: #f1f5f9;
      border-color: var(--dp-border);
      color: var(--dp-text-secondary);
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

    .dp-method-pill {
      display: inline-flex;
      align-items: center;
      gap: 0.3rem;
      padding: 0.22rem 0.55rem;
      border-radius: 8px;
      background: var(--dp-info-bg);
      border: 1px solid var(--dp-info-border);
      color: var(--dp-info-text);
      font-size: 0.74rem;
      font-weight: 700;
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

    .dp-icon-btn--edit {
      background: var(--dp-warn-bg);
      border-color: var(--dp-warn-border);
      color: var(--dp-warn-text);
    }

    .dp-icon-btn--edit:hover:not(:disabled) {
      background: #fef3c7;
      color: #78350f;
    }

    .dp-icon-btn--wa {
      background: var(--dp-accent-soft);
      border-color: #c7d2fe;
      color: var(--dp-accent);
    }

    .dp-icon-btn--wa:hover:not(:disabled) {
      background: #e0e7ff;
      color: var(--dp-accent-hover);
    }

    .dp-icon-btn--delete {
      background: var(--dp-danger-bg);
      border-color: var(--dp-danger-border);
      color: var(--dp-danger-text);
    }

    .dp-icon-btn--delete:hover:not(:disabled) {
      background: #ffe4e6;
      color: #9f1239;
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
      border-radius: 12px;
      padding: 0.9rem 1rem;
      display: flex;
      flex-direction: column;
      gap: 0.65rem;
    }

    .dp-detail-head {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 0.5rem;
      font-size: 0.78rem;
      font-weight: 700;
      color: var(--dp-text-secondary);
    }

    .dp-kv-grid {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 0.5rem 0.75rem;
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
      font-weight: 700;
      color: var(--dp-text-muted);
      text-transform: uppercase;
      letter-spacing: 0.03em;
    }

    .dp-kv-value {
      font-size: 0.8rem;
      font-weight: 600;
      color: var(--dp-text-primary);
      word-break: break-word;
    }

    /* Empty & Loading States */
    .dp-empty-box {
      padding: 2.5rem 1.25rem;
      text-align: center;
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 0.4rem;
    }

    .dp-empty-icon {
      width: 48px;
      height: 48px;
      border-radius: 14px;
      background: var(--dp-accent-soft);
      color: var(--dp-accent);
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 1.5rem;
      margin-bottom: 0.25rem;
    }

    .dp-loading-wrap {
      padding: 1.25rem 1.35rem;
    }

    .dp-skeleton-row {
      display: grid;
      grid-template-columns: 2.2fr 1.1fr 1.1fr 1.2fr 1.2fr 1fr 1fr;
      gap: 0.75rem;
      padding: 0.7rem 0;
      border-bottom: 1px solid #f1f5f9;
      align-items: center;
    }

    .dp-skeleton-bar {
      height: 14px;
      border-radius: 6px;
      background: linear-gradient(90deg, #f1f5f9 25%, #e2e8f0 50%, #f1f5f9 75%);
      background-size: 200% 100%;
      animation: dpShimmer 1.4s infinite linear;
    }

    @keyframes dpShimmer {
      0% {
        background-position: 200% 0;
      }

      100% {
        background-position: -200% 0;
      }
    }

    /* Pagination Bar */
    .dp-pagination-bar {
      padding: 0.9rem 1.35rem;
      border-top: 1px solid var(--dp-border);
      background: var(--dp-bg-card);
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 0.75rem;
      font-size: 0.78rem;
      color: var(--dp-text-muted);
    }

    .dp-page-list {
      display: inline-flex;
      align-items: center;
      gap: 0.28rem;
      list-style: none;
      margin: 0;
      padding: 0;
    }

    .dp-page-btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      min-width: 32px;
      height: 32px;
      padding: 0 0.55rem;
      border-radius: 8px;
      border: 1px solid var(--dp-border);
      background: #ffffff;
      color: var(--dp-text-secondary);
      font-size: 0.78rem;
      font-weight: 600;
      text-decoration: none;
      cursor: pointer;
    }

    .dp-page-btn:hover:not(.is-disabled):not(.is-active) {
      background: var(--dp-accent-soft);
      border-color: #c7d2fe;
      color: var(--dp-accent);
    }

    .dp-page-btn.is-active {
      background: var(--dp-accent);
      border-color: var(--dp-accent);
      color: #ffffff;
      cursor: default;
    }

    .dp-page-btn.is-disabled {
      opacity: 0.45;
      cursor: not-allowed;
    }

    /* Modals matching data-pendapatan design system */
    .dp-modal-dialog {
      max-width: 560px;
    }

    .dp-modal-content {
      border: 1px solid var(--dp-border);
      border-radius: 16px;
      box-shadow: 0 20px 44px -16px rgba(15, 23, 42, 0.24);
      overflow: hidden;
    }

    .dp-modal-header {
      padding: 1.1rem 1.35rem;
      border-bottom: 1px solid var(--dp-border);
      background: #ffffff;
      display: flex;
      align-items: flex-start;
      justify-content: space-between;
      gap: 0.75rem;
    }

    .dp-modal-title-wrap {
      display: flex;
      align-items: flex-start;
      gap: 0.75rem;
      min-width: 0;
    }

    .dp-modal-icon {
      width: 38px;
      height: 38px;
      border-radius: 10px;
      background: var(--dp-accent-soft);
      color: var(--dp-accent);
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 1.2rem;
      flex-shrink: 0;
    }

    .dp-modal-title {
      margin: 0;
      font-size: 1rem;
      font-weight: 800;
      color: var(--dp-text-primary);
      line-height: 1.3;
    }

    .dp-modal-subtitle {
      margin: 0.15rem 0 0;
      font-size: 0.78rem;
      color: var(--dp-text-muted);
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 0.4rem;
    }

    .dp-modal-close {
      width: 32px;
      height: 32px;
      border-radius: 8px;
      border: 1px solid var(--dp-border);
      background: #ffffff;
      color: var(--dp-text-muted);
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 1.2rem;
      cursor: pointer;
      flex-shrink: 0;
      padding: 0;
    }

    .dp-modal-close:hover {
      background: var(--dp-bg-subtle);
      color: var(--dp-text-primary);
    }

    .dp-modal-body {
      padding: 1.15rem 1.35rem;
      display: flex;
      flex-direction: column;
      gap: 0.95rem;
    }

    .dp-modal-grid {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 0.8rem;
    }

    @media (max-width: 575.98px) {
      .dp-modal-grid {
        grid-template-columns: 1fr;
      }
    }

    .dp-modal-label {
      display: block;
      font-size: 0.76rem;
      font-weight: 700;
      color: var(--dp-text-secondary);
      margin-bottom: 0.35rem;
    }

    .dp-modal-hint {
      font-size: 0.73rem;
      color: var(--dp-text-muted);
      margin-top: 0.3rem;
    }

    .dp-modal-footer {
      padding: 0.95rem 1.35rem;
      border-top: 1px solid var(--dp-border);
      background: var(--dp-bg-subtle);
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: flex-end;
      gap: 0.55rem;
    }

    /* SweetAlert Confirmation Modal System */
    .swal2-container {
      z-index: 99999;
    }

    .dp-swal-popup {
      width: min(500px, calc(100vw - 24px)) !important;
      padding: 0 !important;
      border: 1px solid var(--dp-border) !important;
      border-radius: 16px !important;
      background: #ffffff !important;
      box-shadow: 0 20px 44px -16px rgba(15, 23, 42, 0.26) !important;
      font-family: inherit !important;
      overflow: hidden !important;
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
      background: var(--dp-bg-subtle) !important;
      border-top: 1px solid var(--dp-border) !important;
      justify-content: flex-end !important;
      gap: 0.55rem !important;
      width: 100%;
    }

    .dp-swal-head {
      display: flex;
      align-items: flex-start;
      gap: 0.8rem;
      padding: 1.15rem 1.35rem 0.95rem;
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
      font-size: 1.25rem;
      flex-shrink: 0;
    }

    .dp-swal-icon--danger {
      background: var(--dp-danger-bg);
      border: 1px solid var(--dp-danger-border);
      color: var(--dp-danger-text);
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

    .dp-warn-note {
      display: flex;
      align-items: flex-start;
      gap: 0.55rem;
      padding: 0.75rem 0.9rem;
      border-radius: 10px;
      background: var(--dp-danger-bg);
      border: 1px solid var(--dp-danger-border);
      color: var(--dp-danger-text);
      font-size: 0.8rem;
      font-weight: 600;
    }

    /* Toast & Subtle Loading Overlay */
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
      font-size: 0.8125rem;
      font-weight: 600;
      color: var(--dp-text-primary);
    }

    .dp-toast--success {
      border-inline-start: 4px solid var(--dp-success-text);
    }

    .dp-toast--error {
      border-inline-start: 4px solid var(--dp-danger-text);
    }

    .dp-toast--info {
      border-inline-start: 4px solid var(--dp-accent);
    }

    .dp-loading-overlay {
      position: fixed;
      inset: 0;
      background: rgba(15, 23, 42, 0.35);
      display: flex;
      align-items: center;
      justify-content: center;
      z-index: 9999;
    }

    .dp-loading-box {
      background: #ffffff;
      border: 1px solid var(--dp-border);
      border-radius: var(--dp-radius-md);
      padding: 1.15rem 1.5rem;
      display: flex;
      align-items: center;
      gap: 0.8rem;
      font-weight: 600;
      color: var(--dp-text-primary);
      box-shadow: 0 12px 30px rgba(15, 23, 42, 0.16);
    }

    @media (prefers-reduced-motion: reduce) {
      .dp-skeleton-bar,
      .dp-expand-icon {
        animation: none;
        transition: none;
      }
    }
  </style>
@endsection

@section('content')
  @php
    $monthNames = [
      1 => 'Januari',
      2 => 'Februari',
      3 => 'Maret',
      4 => 'April',
      5 => 'Mei',
      6 => 'Juni',
      7 => 'Juli',
      8 => 'Agustus',
      9 => 'September',
      10 => 'Oktober',
      11 => 'November',
      12 => 'Desember',
    ];
    $activeMonthText = (isset($month) && $month)
      ? ('Bulan ' . ($monthNames[(int) $month] ?? $month))
      : 'Semua Bulan';
  @endphp

  <div class="dp-page">
    <!-- Page Header Card -->
    <header class="dp-header-card">
      <div class="dp-header-main">
        <div class="dp-header-icon" aria-hidden="true">
          <i class="bx bx-wallet-alt"></i>
        </div>
        <div>
          <nav aria-label="Breadcrumb">
            <ol class="dp-breadcrumb">
              <li><a href="{{ route('dashboard') }}">Dashboard</a></li>
              <li class="dp-breadcrumb-sep" aria-hidden="true">/</li>
              <li><a href="/corp/pendapatan">Langganan</a></li>
              <li class="dp-breadcrumb-sep" aria-hidden="true">/</li>
              <li><a href="/data/pendapatan">Personal</a></li>
              <li class="dp-breadcrumb-sep" aria-hidden="true">/</li>
              <li aria-current="page">Data Pembayaran</li>
            </ol>
          </nav>
          <h1 class="dp-page-title">Data Pembayaran</h1>
          <p class="dp-page-subtitle">
            Kelola dan pantau riwayat pembayaran pelanggan, metode transaksi, serta pengajuan koreksi pembayaran.
          </p>
        </div>
      </div>

      <div class="dp-header-actions">
        <a href="/data/pendapatan" class="dp-btn dp-btn--secondary">
          <i class="bx bx-receipt" aria-hidden="true"></i>
          <span>Data Pendapatan</span>
        </a>
        <button type="button" onclick="refreshData()" class="dp-btn dp-btn--secondary">
          <i class="bx bx-refresh" aria-hidden="true"></i>
          <span>Refresh</span>
        </button>
      </div>
    </header>

    <!-- 4 Symmetrical KPI Summary Cards -->
    <section class="dp-kpi-grid" aria-label="Ringkasan pembayaran pelanggan">
      <a href="/pembayaran/daily" class="dp-kpi-card" data-bs-toggle="tooltip" data-bs-placement="bottom"
        title="Lihat detail pembayaran hari ini">
        <div class="dp-kpi-top">
          <span class="dp-kpi-label">Pembayaran Hari Ini</span>
          <span class="dp-kpi-icon dp-kpi-icon--emerald" aria-hidden="true"><i class="bx bx-calendar-check"></i></span>
        </div>
        <div>
          <div class="dp-kpi-value dp-tabular">Rp {{ number_format($todayPayments ?? 0, 0, ',', '.') }}</div>
          <div class="dp-kpi-meta dp-kpi-meta--link">
            <span>{{ $paymentNow ?? 0 }} pelanggan hari ini</span>
            <i class="bx bx-right-arrow-alt" aria-hidden="true"></i>
          </div>
        </div>
      </a>

      <div class="dp-kpi-card">
        <div class="dp-kpi-top">
          <span class="dp-kpi-label">Pembayaran Bulan Ini</span>
          <span class="dp-kpi-icon dp-kpi-icon--indigo" aria-hidden="true"><i class="bx bx-calendar"></i></span>
        </div>
        <div>
          <div id="monthlyPaymentsValue" class="dp-kpi-value dp-tabular">Rp {{ number_format($monthlyPayments ?? 0, 0, ',', '.') }}</div>
          <div class="dp-kpi-meta">Jumlah pelanggan: {{ $totalCustomer ?? 0 }}</div>
        </div>
      </div>

      <div class="dp-kpi-card">
        <div class="dp-kpi-top">
          <span class="dp-kpi-label">Total Transaksi Bulan Ini</span>
          <span class="dp-kpi-icon dp-kpi-icon--teal" aria-hidden="true"><i class="bx bx-receipt"></i></span>
        </div>
        <div>
          <div id="totalTransactionsValue" class="dp-kpi-value dp-tabular">{{ number_format($totalTransactions ?? 0, 0, ',', '.') }}</div>
          <div class="dp-kpi-meta">Total pencatatan pembayaran terverifikasi</div>
        </div>
      </div>

      <a href="/requestEdit/pembayaran" class="dp-kpi-card" data-bs-toggle="tooltip" data-bs-placement="bottom"
        title="Lihat daftar request edit pembayaran">
        <div class="dp-kpi-top">
          <span class="dp-kpi-label">Request Edit</span>
          <span class="dp-kpi-icon dp-kpi-icon--rose" aria-hidden="true"><i class="bx bx-edit-alt"></i></span>
        </div>
        <div>
          <div class="dp-kpi-value dp-tabular">{{ $editPembayaran ?? 0 }}</div>
          <div class="dp-kpi-meta dp-kpi-meta--link">
            <span>Lihat daftar request</span>
            <i class="bx bx-right-arrow-alt" aria-hidden="true"></i>
          </div>
        </div>
      </a>
    </section>

    <!-- 3 Payment Method Breakdown Cards -->
    <section class="dp-method-card" aria-label="Statistik metode pembayaran">
      <div class="dp-section-head">
        <h2 class="dp-section-title">
          <i class="bx bx-credit-card" aria-hidden="true"></i>
          <span>Statistik Metode Pembayaran</span>
        </h2>
        <span class="dp-badge dp-badge--neutral">{{ $activeMonthText }}</span>
      </div>

      <div class="dp-method-grid">
        <div class="dp-method-item">
          <div class="dp-kpi-top">
            <span class="dp-kpi-label">Pembayaran Cash</span>
            <span class="dp-kpi-icon dp-kpi-icon--emerald" aria-hidden="true"><i class="bx bx-money"></i></span>
          </div>
          <div>
            <div class="dp-kpi-value dp-tabular">Rp {{ number_format($cashPayments ?? 0, 0, ',', '.') }}</div>
            <div class="mt-2">
              @if (($cashPayments ?? 0) == 0)
                <span class="dp-badge dp-badge--neutral"><i class="bx bx-info-circle" aria-hidden="true"></i>Belum ada data</span>
              @else
                <span class="dp-badge dp-badge--success"><i class="bx bx-check-circle" aria-hidden="true"></i>{{ $cashCount ?? 0 }} Pembayaran</span>
              @endif
            </div>
          </div>
        </div>

        <div class="dp-method-item">
          <div class="dp-kpi-top">
            <span class="dp-kpi-label">Transfer Bank</span>
            <span class="dp-kpi-icon dp-kpi-icon--indigo" aria-hidden="true"><i class="bx bx-transfer"></i></span>
          </div>
          <div>
            <div class="dp-kpi-value dp-tabular">Rp {{ number_format($transferPayments ?? 0, 0, ',', '.') }}</div>
            <div class="mt-2">
              @if (($transferPayments ?? 0) == 0)
                <span class="dp-badge dp-badge--neutral"><i class="bx bx-info-circle" aria-hidden="true"></i>Belum ada data</span>
              @else
                <span class="dp-badge dp-badge--info"><i class="bx bx-check-circle" aria-hidden="true"></i>{{ $transferCount ?? 0 }} Pembayaran</span>
              @endif
            </div>
          </div>
        </div>

        <div class="dp-method-item">
          <div class="dp-kpi-top">
            <span class="dp-kpi-label">E-Wallet &amp; Online</span>
            <span class="dp-kpi-icon dp-kpi-icon--amber" aria-hidden="true"><i class="bx bx-wallet"></i></span>
          </div>
          <div>
            <div class="dp-kpi-value dp-tabular">Rp {{ number_format($ewalletPayments ?? 0, 0, ',', '.') }}</div>
            <div class="mt-2">
              @if (($ewalletPayments ?? 0) > 0)
                <span class="dp-badge dp-badge--warn"><i class="bx bx-check-circle" aria-hidden="true"></i>{{ $ewalletCount ?? 0 }} Pembayaran</span>
              @else
                <span class="dp-badge dp-badge--neutral"><i class="bx bx-info-circle" aria-hidden="true"></i>Belum ada data</span>
              @endif
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Main Unified Workspace Card -->
    <section class="dp-surface-card" aria-label="Filter dan daftar pembayaran customer">
      <!-- Filter Section -->
      <search class="dp-filter-section" aria-label="Filter daftar pembayaran">
        <form id="filterForm" class="dp-filter-grid">
          <div class="dp-field dp-col-search">
            <label for="searchInput">Pencarian</label>
            <div class="dp-search-wrap">
              <i class="bx bx-search dp-search-icon" aria-hidden="true"></i>
              <input type="search" id="searchInput" name="search" value="{{ $search ?? '' }}"
                placeholder="Cari nama customer, paket, atau metode pembayaran..."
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

          <div class="dp-field dp-col-metode">
            <label for="metodeFilter">Metode Pembayaran</label>
            <select id="metodeFilter" name="metode" class="dp-select">
              <option value="">Semua Metode</option>
              @foreach ($paymentMethods ?? [] as $method)
                <option value="{{ $method }}" {{ ($metode ?? '') == $method ? 'selected' : '' }}>
                  {{ $method }}
                </option>
              @endforeach
            </select>
          </div>

          <div class="dp-field dp-col-bulan">
            <label for="monthFilter">Filter Bulan</label>
            <select id="monthFilter" name="month" class="dp-select" title="Pilih Bulan">
              <option value="">Semua Bulan</option>
              @foreach ($monthNames as $value => $name)
                <option value="{{ $value }}" {{ ($month ?? date('n')) == $value ? 'selected' : '' }}>
                  {{ $name }}
                </option>
              @endforeach
            </select>
          </div>

          <div class="dp-field dp-col-reset">
            <a href="{{ route('pembayaran') }}" class="dp-btn dp-btn--secondary" title="Reset semua filter">
              <i class="bx bx-rotate-left" aria-hidden="true"></i>
              <span>Reset</span>
            </a>
          </div>
        </form>
      </search>

      <!-- Table Title -->
      <div class="dp-table-header">
        <div class="dp-table-title-group">
          <h2 class="dp-table-title">Daftar Pembayaran Customer</h2>
          <span class="dp-badge dp-badge--neutral dp-tabular">{{ number_format($payments->total() ?? 0, 0, ',', '.') }} Transaksi</span>
        </div>
      </div>

      <!-- Operational Toolbar -->
      <div class="dp-toolbar">
        <div class="dp-toolbar-group">
          <div class="dropdown">
            <button type="button" class="dp-btn dp-btn--secondary dp-btn--sm dropdown-toggle" data-bs-toggle="dropdown"
              aria-expanded="false">
              <i class="bx bx-export" aria-hidden="true"></i>
              <span>Export Excel</span>
            </button>
            <ul class="dropdown-menu">
              <li>
                <a class="dropdown-item" href="#" onclick="exportData('harian'); return false;">
                  <i class="bx bx-file me-1"></i>Harian
                </a>
              </li>
              <li>
                <a class="dropdown-item" href="#" onclick="exportData('bulanan'); return false;">
                  <i class="bx bx-file me-1"></i>Bulanan
                </a>
              </li>
              <li>
                <a class="dropdown-item" href="#" onclick="exportData('currentMonth'); return false;">
                  <i class="bx bx-calendar-check me-1"></i>Export Bulan Saat Ini
                </a>
              </li>
              <li>
                <a class="dropdown-item" href="#" onclick="showExportModal(); return false;">
                  <i class="bx bx-calendar me-1"></i>Custom Range
                </a>
              </li>
            </ul>
          </div>
        </div>

        <div class="dp-entries-wrap">
          <label for="entriesPerPage" class="mb-0">Tampilkan:</label>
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

      <!-- Table Content -->
      <div class="dp-table-wrap" id="tableContainer">
        <table class="dp-table">
          <thead>
            <tr>
              <th scope="col">Pelanggan</th>
              <th scope="col">Paket</th>
              <th scope="col" class="dp-align-end">Jumlah Bayar</th>
              <th scope="col">Tanggal Bayar</th>
              <th scope="col">Metode &amp; Petugas</th>
              <th scope="col">Status</th>
              <th scope="col" class="dp-align-center">Aksi</th>
            </tr>
          </thead>
          <tbody id="tableBody">
            @forelse($invoicePay ?? [] as $payment)
              @php
                $isTrashed = $payment->invoice && $payment->invoice->customer && $payment->invoice->customer->trashed();
                $customerName = $payment->invoice->customer->nama_customer ?? 'N/A';
                $customerAddr = $payment->invoice->customer->alamat ?? '';
                $formattedDate = \Carbon\Carbon::parse($payment->tanggal_bayar . ' ' . \Carbon\Carbon::parse($payment->created_at)->format('H:i:s'))->format('d-m-Y H:i:s');
                $tipeLabel = $payment->tipe_pembayaran == 'reguler' ? 'Pembayaran Reguler' : 'Pembayaran Diskon';
              @endphp
              <tr class="dp-main-row {{ $isTrashed ? 'dp-row-trashed' : '' }}">
                <th scope="row">
                  <div class="dp-cust-wrap">
                    <button type="button" class="dp-expand-btn js-toggle-payment"
                      aria-expanded="false" aria-controls="detail-pay-{{ $payment->id }}"
                      title="Lihat rincian pembayaran"
                      aria-label="Lihat rincian pembayaran {{ $customerName }}">
                      <i class="bx bx-chevron-right dp-expand-icon" aria-hidden="true"></i>
                    </button>
                    <div class="min-w-0">
                      <div class="d-flex flex-wrap align-items-center gap-1">
                        <span class="dp-cust-name">{{ $customerName }}</span>
                        @if ($isTrashed)
                          <span class="dp-badge dp-badge--danger">Deaktivasi</span>
                        @endif
                      </div>
                      <div class="dp-subtext">{{ Str::limit($customerAddr ?: '-', 38) }}</div>
                    </div>
                  </div>
                </th>
                <td>
                  <span class="dp-paket-pill">{{ $payment->invoice->paket->nama_paket ?? 'N/A' }}</span>
                </td>
                <td class="dp-cell-end dp-tabular">
                  <div class="dp-amount-val">Rp {{ number_format($payment->jumlah_bayar ?? 0, 0, ',', '.') }}</div>
                  <div class="dp-subtext">{{ $tipeLabel }}</div>
                </td>
                <td class="dp-tabular">
                  <div class="fw-semibold">{{ $formattedDate }}</div>
                </td>
                <td>
                  <div class="d-flex flex-column align-items-start gap-1">
                    <span class="dp-method-pill">
                      <i class="bx bx-credit-card" aria-hidden="true"></i>
                      <span>{{ $payment->metode_bayar }}</span>
                    </span>
                    @if ($payment->user)
                      <span class="dp-badge dp-badge--danger">{{ $payment->user->name }}</span>
                    @else
                      <span class="dp-badge dp-badge--info">Tripay</span>
                    @endif
                  </div>
                </td>
                <td>
                  @if ($payment->status)
                    @if ($payment->status->nama_status == 'Sudah Bayar')
                      <span class="dp-badge dp-badge--success">
                        <i class="bx bx-check-circle" aria-hidden="true"></i>{{ $payment->status->nama_status }}
                      </span>
                    @else
                      <span class="dp-badge dp-badge--neutral">
                        <i class="bx bx-time-five" aria-hidden="true"></i>{{ $payment->status->nama_status }}
                      </span>
                    @endif
                  @else
                    <span class="dp-badge dp-badge--neutral">N/A</span>
                  @endif
                </td>
                <td class="dp-cell-center">
                  @if ($isTrashed)
                    <span class="dp-subtext fw-semibold">-</span>
                  @else
                    <div class="dp-action-group">
                      @if ($payment->status_id == 8)
                        <button type="button" class="dp-icon-btn dp-icon-btn--edit" data-bs-toggle="modal"
                          data-bs-target="#editModal{{ $payment->id }}" title="Edit Pembayaran"
                          aria-label="Edit pembayaran {{ $customerName }}">
                          <i class="bx bx-pencil" aria-hidden="true"></i>
                        </button>
                        <a href="/kirim-ulang/{{ $payment->id }}" class="dp-icon-btn dp-icon-btn--wa"
                          data-bs-toggle="tooltip" data-bs-placement="bottom" title="Kirim Notifikasi Pembayaran Berhasil"
                          aria-label="Kirim notifikasi ulang {{ $customerName }}">
                          <i class="bx bx-message" aria-hidden="true"></i>
                        </a>
                      @else
                        <button type="button" class="dp-icon-btn dp-icon-btn--edit" disabled
                          title="Edit hanya tersedia untuk status Sudah Bayar" aria-label="Edit dinonaktifkan">
                          <i class="bx bx-pencil" aria-hidden="true"></i>
                        </button>
                      @endif
                      <button type="button" class="dp-icon-btn dp-icon-btn--delete btn-delete-payment"
                        data-url="/hapus/transaksi/{{ $payment->id }}"
                        data-customer="{{ $customerName }}"
                        data-amount="{{ number_format($payment->jumlah_bayar, 0, ',', '.') }}"
                        data-metode="{{ $payment->metode_bayar }}"
                        data-tanggal="{{ $formattedDate }}"
                        data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hapus Pembayaran"
                        aria-label="Hapus pembayaran {{ $customerName }}">
                        <i class="bx bx-trash" aria-hidden="true"></i>
                      </button>
                    </div>
                  @endif
                </td>
              </tr>
              <tr id="detail-pay-{{ $payment->id }}" class="dp-detail-row" hidden>
                <td colspan="7" class="dp-detail-cell">
                  <div class="dp-detail-panel">
                    <div class="dp-detail-grid">
                      <div class="dp-detail-card">
                        <div class="dp-detail-head">
                          <span><i class="bx bx-user me-1" aria-hidden="true"></i>Detail Transaksi</span>
                          <span class="dp-badge dp-badge--neutral dp-mono">#{{ $payment->id }}</span>
                        </div>
                        <div class="dp-kv-grid">
                          <div class="dp-kv-item">
                            <span class="dp-kv-label">Pelanggan</span>
                            <span class="dp-kv-value">{{ $customerName }}</span>
                          </div>
                          <div class="dp-kv-item">
                            <span class="dp-kv-label">Petugas / Kanal</span>
                            <span class="dp-kv-value">{{ $payment->user->name ?? 'Tripay' }}</span>
                          </div>
                          <div class="dp-kv-item">
                            <span class="dp-kv-label">Tipe Pembayaran</span>
                            <span class="dp-kv-value">{{ $tipeLabel }}</span>
                          </div>
                          <div class="dp-kv-item">
                            <span class="dp-kv-label">Metode Pembayaran</span>
                            <span class="dp-kv-value">{{ $payment->metode_bayar }}</span>
                          </div>
                          <div class="dp-kv-item dp-kv-item--full">
                            <span class="dp-kv-label">Alamat Lengkap</span>
                            <span class="dp-kv-value">{{ $customerAddr ?: '-' }}</span>
                          </div>
                        </div>
                      </div>
                      <div class="dp-detail-card">
                        <div class="dp-detail-head">
                          <span><i class="bx bx-note me-1" aria-hidden="true"></i>Keterangan Pembayaran</span>
                        </div>
                        <div class="dp-kv-item">
                          <span class="dp-kv-label">Catatan Tercatat</span>
                          <span class="dp-kv-value">{{ $payment->keterangan ?: '-' }}</span>
                        </div>
                      </div>
                    </div>
                  </div>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="7" class="p-0">
                  <div class="dp-empty-box">
                    <div class="dp-empty-icon" aria-hidden="true"><i class="bx bx-money"></i></div>
                    <h3 class="h6 fw-bold text-dark mb-1">Tidak ada data</h3>
                    <p class="dp-subtext mb-0">Belum ada data pembayaran yang tersedia</p>
                  </div>
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      <!-- Pagination -->
      @if (isset($payments) && $payments->hasPages())
        <div class="dp-pagination-bar" id="paginationContainer">
          <div class="dp-tabular">
            Menampilkan <strong>{{ $payments->firstItem() ?? 0 }}</strong> sampai <strong>{{ $payments->lastItem() ?? 0 }}</strong>
            dari <strong>{{ number_format($payments->total() ?? 0, 0, ',', '.') }}</strong> hasil
          </div>
          <nav aria-label="Page navigation">
            <ul class="dp-page-list">
              @if ($payments->onFirstPage())
                <li><span class="dp-page-btn is-disabled">‹ Previous</span></li>
              @else
                <li><a class="dp-page-btn ajax-pagination-old" href="#" data-page="{{ $payments->currentPage() - 1 }}">‹ Previous</a></li>
              @endif

              @php
                $start = max(1, $payments->currentPage() - 2);
                $end = min($payments->lastPage(), $payments->currentPage() + 2);
              @endphp

              @if ($start > 1)
                <li><a class="dp-page-btn ajax-pagination-old" href="#" data-page="1">1</a></li>
                @if ($start > 2)
                  <li class="px-1" aria-hidden="true">...</li>
                @endif
              @endif

              @for ($i = $start; $i <= $end; $i++)
                @if ($i == $payments->currentPage())
                  <li><span class="dp-page-btn is-active" aria-current="page">{{ $i }}</span></li>
                @else
                  <li><a class="dp-page-btn ajax-pagination-old" href="#" data-page="{{ $i }}">{{ $i }}</a></li>
                @endif
              @endfor

              @if ($end < $payments->lastPage())
                @if ($end < $payments->lastPage() - 1)
                  <li class="px-1" aria-hidden="true">...</li>
                @endif
                <li><a class="dp-page-btn ajax-pagination-old" href="#" data-page="{{ $payments->lastPage() }}">{{ $payments->lastPage() }}</a></li>
              @endif

              @if ($payments->hasMorePages())
                <li><a class="dp-page-btn ajax-pagination-old" href="#" data-page="{{ $payments->currentPage() + 1 }}">Next ›</a></li>
              @else
                <li><span class="dp-page-btn is-disabled">Next ›</span></li>
              @endif
            </ul>
          </nav>
        </div>
      @else
        <div class="dp-pagination-bar d-none" id="paginationContainer"></div>
      @endif
    </section>
  </div>

  <!-- Toast Container -->
  <div id="dpToastContainer" class="dp-toast-container" aria-live="polite" aria-atomic="true"></div>

  <!-- Loading Overlay -->
  <div id="loadingOverlay" class="dp-loading-overlay d-none" role="status" aria-live="polite">
    <div class="dp-loading-box">
      <div class="spinner-border spinner-border-sm text-primary" aria-hidden="true"></div>
      <span>Memuat data...</span>
    </div>
  </div>

  <!-- Edit Payment Modals Container (regenerated cleanly on AJAX updates) -->
  <div id="ajaxEditModalsContainer">
    @foreach ($payments as $pembayaran)
      @php
        $invTagihanNet = max(
          (float) ($pembayaran->invoice->tagihan ?? 0)
          - (float) ($pembayaran->invoice->diskon_nominal ?? 0)
          + (float) ($pembayaran->invoice->tunggakan ?? 0)
          + (float) ($pembayaran->invoice->tambahan ?? 0)
          - (float) ($pembayaran->invoice->saldo ?? 0),
          0
        );
      @endphp
      <div class="modal fade" id="editModal{{ $pembayaran->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered dp-modal-dialog">
          <div class="modal-content dp-modal-content">
            <div class="dp-modal-header">
              <div class="dp-modal-title-wrap">
                <span class="dp-modal-icon" aria-hidden="true"><i class="bx bx-edit-alt"></i></span>
                <div class="min-w-0">
                  <h5 class="modal-title dp-modal-title">Edit Pembayaran</h5>
                  <p class="dp-modal-subtitle">
                    <span class="fw-bold">{{ $pembayaran->invoice->customer->nama_customer ?? '-' }}</span>
                    <span class="dp-badge dp-badge--neutral dp-mono">#{{ $pembayaran->id }}</span>
                  </p>
                </div>
              </div>
              <button type="button" class="dp-modal-close" data-bs-dismiss="modal" aria-label="Tutup dialog">
                <i class="bx bx-x" aria-hidden="true"></i>
              </button>
            </div>
            <form action="/edit/pembayaran/{{ $pembayaran->id }}" method="POST" class="editPembayaranForm">
              @csrf
              <div class="dp-modal-body">
                <div class="dp-modal-grid">
                  <div>
                    <label class="dp-modal-label">Nama Customer</label>
                    <input type="text" class="dp-input dp-input--readonly"
                      value="{{ $pembayaran->invoice->customer->nama_customer ?? '-' }}" readonly>
                  </div>
                  <div>
                    <label class="dp-modal-label">Total Tagihan</label>
                    <input type="text" class="dp-input dp-input--readonly dp-tabular"
                      value="Rp {{ number_format($invTagihanNet, 0, ',', '.') }}" readonly>
                  </div>
                </div>

                <div class="dp-modal-grid">
                  <div>
                    <label class="dp-modal-label">Tipe Pembayaran</label>
                    <select name="tipe_pembayaran" class="dp-select" required>
                      <option value="reguler" {{ $pembayaran->tipe_pembayaran == 'reguler' ? 'selected' : '' }}>Pembayaran Reguler</option>
                      <option value="diskon" {{ $pembayaran->tipe_pembayaran == 'diskon' ? 'selected' : '' }}>Pembayaran Diskon</option>
                    </select>
                  </div>
                  <div>
                    <label class="dp-modal-label">Metode Pembayaran</label>
                    <select name="metode_bayar" class="dp-select" required>
                      <option value="Cash" {{ $pembayaran->metode_bayar == 'Cash' ? 'selected' : '' }}>Cash</option>
                      <option value="Transfer" {{ $pembayaran->metode_bayar == 'Transfer' ? 'selected' : '' }}>Transfer</option>
                    </select>
                  </div>
                </div>

                <div>
                  <label class="dp-modal-label" for="jumlah{{ $pembayaran->id }}">Jumlah Bayar</label>
                  <input type="text" name="jumlah" id="jumlah{{ $pembayaran->id }}" class="dp-input dp-tabular"
                    value="{{ $pembayaran->jumlah_bayar ? 'Rp ' . number_format($pembayaran->jumlah_bayar, 0, ',', '.') : 'Rp 0' }}">
                  <input type="hidden" name="jumlahRaw" id="jumlahRaw{{ $pembayaran->id }}"
                    value="{{ $pembayaran->jumlah_bayar ?? 0 }}">
                </div>

                <div>
                  <label class="dp-modal-label">Keterangan Edit</label>
                  <textarea name="keterangan" class="dp-textarea" rows="3"
                    placeholder="Masukkan alasan edit pembayaran..."></textarea>
                </div>
              </div>
              <div class="dp-modal-footer">
                <button type="button" class="dp-btn dp-btn--secondary" data-bs-dismiss="modal">Batal</button>
                <button class="dp-btn dp-btn--primary" type="submit">
                  <i class="bx bx-pencil" aria-hidden="true"></i>
                  <span>Request Edit</span>
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    @endforeach
  </div>

  <!-- Modal Export -->
  <div class="modal fade" id="exportModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered dp-modal-dialog">
      <div class="modal-content dp-modal-content">
        <div class="dp-modal-header">
          <div class="dp-modal-title-wrap">
            <span class="dp-modal-icon" aria-hidden="true"><i class="bx bx-calendar-event"></i></span>
            <div>
              <h5 class="modal-title dp-modal-title">Export Data Custom Range</h5>
              <p class="dp-modal-subtitle">Pilih rentang tanggal pembayaran untuk diunduh ke Excel.</p>
            </div>
          </div>
          <button type="button" class="dp-modal-close" data-bs-dismiss="modal" aria-label="Tutup dialog">
            <i class="bx bx-x" aria-hidden="true"></i>
          </button>
        </div>
        <div class="dp-modal-body">
          <div class="dp-modal-grid">
            <div>
              <label for="exportStartDate" class="dp-modal-label">Tanggal Mulai</label>
              <input type="date" id="exportStartDate" class="dp-input dp-tabular" title="Tanggal Mulai">
            </div>
            <div>
              <label for="exportEndDate" class="dp-modal-label">Tanggal Akhir</label>
              <input type="date" id="exportEndDate" class="dp-input dp-tabular" title="Tanggal Akhir">
            </div>
          </div>
        </div>
        <div class="dp-modal-footer">
          <button type="button" class="dp-btn dp-btn--secondary" data-bs-dismiss="modal">Batal</button>
          <button type="button" class="dp-btn dp-btn--primary" onclick="exportCustomRange()">
            <i class="bx bx-download" aria-hidden="true"></i>
            <span>Export Excel</span>
          </button>
        </div>
      </div>
    </div>
  </div>
@endsection

@section('page-script')
  <script>
    const DP_PEMBAYARAN_CSRF = @json(csrf_token());
    let searchTimeout;
    let isLoading = false;

    function escapeHtml(value) {
      if (value === null || value === undefined) return '';
      return String(value)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
    }

    function initializeTooltips() {
      if (typeof bootstrap === 'undefined') return;
      document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach((el) => {
        const existing = bootstrap.Tooltip.getInstance(el);
        if (existing) existing.dispose();
        new bootstrap.Tooltip(el);
      });
    }

    document.addEventListener('DOMContentLoaded', function () {
      initializeSearch();
      initializeFilters();
      initializeEntriesPerPage();
      initializeTooltips();
      bindJumlahRupiahInputs();

      @if (session('success'))
        Swal.fire({
          title: 'Sukses!',
          text: @json(session('success')),
          icon: 'success',
          timer: 2000,
          showConfirmButton: false,
          topLayer: true
        });
      @elseif (session('error'))
        Swal.fire({
          title: 'Gagal!',
          text: @json(session('error')),
          icon: 'error',
          timer: 3000,
          showConfirmButton: false,
          topLayer: true
        });
      @endif
    });

    function initializeSearch() {
      const searchInput = document.getElementById('searchInput');
      if (searchInput) {
        searchInput.addEventListener('input', function () {
          clearTimeout(searchTimeout);
          searchTimeout = setTimeout(() => {
            applyFiltersAutomatically();
          }, 500);
        });
      }
    }

    function initializeFilters() {
      const metodeFilter = document.getElementById('metodeFilter');
      const monthFilter = document.getElementById('monthFilter');
      const agenSelect = document.getElementById('agen_id');

      [metodeFilter, monthFilter].forEach((element) => {
        if (element) {
          element.addEventListener('change', applyFiltersAutomatically);
        }
      });

      if (agenSelect) {
        if (typeof TomSelect !== 'undefined') {
          new TomSelect('#agen_id', {
            create: false,
            allowEmptyOption: true,
            onChange: function () {
              applyFiltersAutomatically();
            }
          });
        } else {
          agenSelect.addEventListener('change', applyFiltersAutomatically);
        }
      }
    }

    function initializeEntriesPerPage() {
      const entriesSelect = document.getElementById('entriesPerPage');
      if (entriesSelect) {
        entriesSelect.addEventListener('change', function () {
          loadDataWithAjax(this.value);
        });
      }
    }

    function applyFiltersAutomatically() {
      if (isLoading) return;

      const formData = new FormData(document.getElementById('filterForm'));
      const params = new URLSearchParams();

      for (const [key, value] of formData.entries()) {
        if (String(value).trim() !== '') {
          params.append(key, value);
        }
      }

      showLoading();

      const url = new URL(window.location);
      for (const [key, value] of params.entries()) {
        url.searchParams.set(key, value);
      }

      for (const key of Array.from(url.searchParams.keys())) {
        if (!params.has(key)) {
          url.searchParams.delete(key);
        }
      }

      window.location.href = url.toString();
    }

    function loadDataWithAjax(perPage = 10, page = 1) {
      if (isLoading) return;

      showLoading();

      const formData = new FormData(document.getElementById('filterForm'));
      const params = new URLSearchParams();

      for (const [key, value] of formData.entries()) {
        if (String(value).trim() !== '') {
          params.append(key, value);
        }
      }

      params.append('per_page', perPage);
      if (page > 1) {
        params.append('page', page);
      }

      fetch(`{{ route('pembayaran.ajax') }}?${params.toString()}`, {
        method: 'GET',
        headers: {
          'X-Requested-With': 'XMLHttpRequest',
          'Accept': 'application/json',
          'Content-Type': 'application/json',
        }
      })
        .then((response) => {
          if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
          }
          return response.json();
        })
        .then((data) => {
          if (data.success) {
            updateTableWithAjax(data.data.payments, data.data.pagination);
            updateEditModalsWithAjax(data.data.payments);
            updateStatistics(data.data.statistics);
            updatePaginationWithAjax(data.data.pagination, perPage);
            initializeTooltips();

            const totalVisible = perPage === 'all'
              ? data.data.payments.length
              : Math.min(parseInt(perPage, 10), data.data.payments.length);
            showNotification(`Menampilkan ${totalVisible} entri`, 'success');
          } else {
            showNotification(data.message || 'Terjadi kesalahan', 'error');
          }
        })
        .catch((error) => {
          console.error('Error:', error);
          showNotification('Terjadi kesalahan saat memuat data', 'error');
        })
        .finally(() => {
          hideLoading();
        });
    }

    function updateTableWithAjax(payments) {
      const tableBody = document.getElementById('tableBody');
      if (!tableBody) return;

      if (!Array.isArray(payments) || payments.length === 0) {
        tableBody.innerHTML = `
          <tr>
            <td colspan="7" class="p-0">
              <div class="dp-empty-box">
                <div class="dp-empty-icon" aria-hidden="true"><i class="bx bx-money"></i></div>
                <h3 class="h6 fw-bold text-dark mb-1">Tidak ada data</h3>
                <p class="dp-subtext mb-0">Belum ada data pembayaran yang tersedia</p>
              </div>
            </td>
          </tr>
        `;
        return;
      }

      let html = '';
      payments.forEach((payment) => {
        const customer = payment.invoice?.customer || {};
        const isCustomerDeleted = customer.deleted_at !== null && customer.deleted_at !== undefined;
        const customerName = escapeHtml(customer.nama_customer || 'N/A');
        const fullAddr = String(customer.alamat || '-');
        const shortAddr = escapeHtml(fullAddr.length > 38 ? `${fullAddr.slice(0, 38)}...` : fullAddr);
        const paketName = escapeHtml(payment.invoice?.paket?.nama_paket || 'N/A');
        const formattedDate = escapeHtml(formatDateTime(payment.tanggal_bayar, payment.created_at));
        const tipeLabel = payment.tipe_pembayaran === 'reguler' ? 'Pembayaran Reguler' : 'Pembayaran Diskon';
        const metodeName = escapeHtml(payment.metode_bayar || '-');
        const petugasName = payment.user ? escapeHtml(payment.user.name) : 'Tripay';
        const petugasBadge = payment.user
          ? `<span class="dp-badge dp-badge--danger">${petugasName}</span>`
          : `<span class="dp-badge dp-badge--info">Tripay</span>`;

        html += `
          <tr class="dp-main-row ${isCustomerDeleted ? 'dp-row-trashed' : ''}">
            <th scope="row">
              <div class="dp-cust-wrap">
                <button type="button" class="dp-expand-btn js-toggle-payment"
                  aria-expanded="false" aria-controls="detail-pay-${Number(payment.id)}"
                  title="Lihat rincian pembayaran"
                  aria-label="Lihat rincian pembayaran ${customerName}">
                  <i class="bx bx-chevron-right dp-expand-icon" aria-hidden="true"></i>
                </button>
                <div class="min-w-0">
                  <div class="d-flex flex-wrap align-items-center gap-1">
                    <span class="dp-cust-name">${customerName}</span>
                    ${isCustomerDeleted ? '<span class="dp-badge dp-badge--danger">Deaktivasi</span>' : ''}
                  </div>
                  <div class="dp-subtext">${shortAddr}</div>
                </div>
              </div>
            </th>
            <td><span class="dp-paket-pill">${paketName}</span></td>
            <td class="dp-cell-end dp-tabular">
              <div class="dp-amount-val">Rp ${formatNumber(payment.jumlah_bayar || 0)}</div>
              <div class="dp-subtext">${escapeHtml(tipeLabel)}</div>
            </td>
            <td class="dp-tabular"><div class="fw-semibold">${formattedDate}</div></td>
            <td>
              <div class="d-flex flex-column align-items-start gap-1">
                <span class="dp-method-pill">
                  <i class="bx bx-credit-card" aria-hidden="true"></i>
                  <span>${metodeName}</span>
                </span>
                ${petugasBadge}
              </div>
            </td>
            <td>${getStatusBadge(payment.status)}</td>
            <td class="dp-cell-center">${getActionButtons(payment)}</td>
          </tr>
          <tr id="detail-pay-${Number(payment.id)}" class="dp-detail-row" hidden>
            <td colspan="7" class="dp-detail-cell">
              <div class="dp-detail-panel">
                <div class="dp-detail-grid">
                  <div class="dp-detail-card">
                    <div class="dp-detail-head">
                      <span><i class="bx bx-user me-1" aria-hidden="true"></i>Detail Transaksi</span>
                      <span class="dp-badge dp-badge--neutral dp-mono">#${Number(payment.id)}</span>
                    </div>
                    <div class="dp-kv-grid">
                      <div class="dp-kv-item">
                        <span class="dp-kv-label">Pelanggan</span>
                        <span class="dp-kv-value">${customerName}</span>
                      </div>
                      <div class="dp-kv-item">
                        <span class="dp-kv-label">Petugas / Kanal</span>
                        <span class="dp-kv-value">${petugasName}</span>
                      </div>
                      <div class="dp-kv-item">
                        <span class="dp-kv-label">Tipe Pembayaran</span>
                        <span class="dp-kv-value">${escapeHtml(tipeLabel)}</span>
                      </div>
                      <div class="dp-kv-item">
                        <span class="dp-kv-label">Metode Pembayaran</span>
                        <span class="dp-kv-value">${metodeName}</span>
                      </div>
                      <div class="dp-kv-item dp-kv-item--full">
                        <span class="dp-kv-label">Alamat Lengkap</span>
                        <span class="dp-kv-value">${escapeHtml(fullAddr)}</span>
                      </div>
                    </div>
                  </div>
                  <div class="dp-detail-card">
                    <div class="dp-detail-head">
                      <span><i class="bx bx-note me-1" aria-hidden="true"></i>Keterangan Pembayaran</span>
                    </div>
                    <div class="dp-kv-item">
                      <span class="dp-kv-label">Catatan Tercatat</span>
                      <span class="dp-kv-value">${escapeHtml(payment.keterangan || '-')}</span>
                    </div>
                  </div>
                </div>
              </div>
            </td>
          </tr>
        `;
      });

      tableBody.innerHTML = html;
    }

    function updateEditModalsWithAjax(payments) {
      const container = document.getElementById('ajaxEditModalsContainer');
      if (!container || !Array.isArray(payments)) return;

      container.innerHTML = payments.map((p) => {
        const id = Number(p.id);
        const inv = p.invoice || {};
        const custName = escapeHtml(inv.customer?.nama_customer || '-');
        const invNet = Math.max(
          (Number(inv.tagihan || 0) - Number(inv.diskon_nominal || 0))
          + Number(inv.tunggakan || 0)
          + Number(inv.tambahan || 0)
          - Number(inv.saldo || 0),
          0
        );
        const rawAmount = Number(p.jumlah_bayar || 0);
        return `
          <div class="modal fade" id="editModal${id}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered dp-modal-dialog">
              <div class="modal-content dp-modal-content">
                <div class="dp-modal-header">
                  <div class="dp-modal-title-wrap">
                    <span class="dp-modal-icon" aria-hidden="true"><i class="bx bx-edit-alt"></i></span>
                    <div class="min-w-0">
                      <h5 class="modal-title dp-modal-title">Edit Pembayaran</h5>
                      <p class="dp-modal-subtitle">
                        <span class="fw-bold">${custName}</span>
                        <span class="dp-badge dp-badge--neutral dp-mono">#${id}</span>
                      </p>
                    </div>
                  </div>
                  <button type="button" class="dp-modal-close" data-bs-dismiss="modal" aria-label="Tutup dialog">
                    <i class="bx bx-x" aria-hidden="true"></i>
                  </button>
                </div>
                <form action="/edit/pembayaran/${id}" method="POST" class="editPembayaranForm">
                  <input type="hidden" name="_token" value="${escapeHtml(DP_PEMBAYARAN_CSRF)}">
                  <div class="dp-modal-body">
                    <div class="dp-modal-grid">
                      <div>
                        <label class="dp-modal-label">Nama Customer</label>
                        <input type="text" class="dp-input dp-input--readonly" value="${custName}" readonly>
                      </div>
                      <div>
                        <label class="dp-modal-label">Total Tagihan</label>
                        <input type="text" class="dp-input dp-input--readonly dp-tabular" value="Rp ${formatNumber(invNet)}" readonly>
                      </div>
                    </div>
                    <div class="dp-modal-grid">
                      <div>
                        <label class="dp-modal-label">Tipe Pembayaran</label>
                        <select name="tipe_pembayaran" class="dp-select" required>
                          <option value="reguler" ${p.tipe_pembayaran === 'reguler' ? 'selected' : ''}>Pembayaran Reguler</option>
                          <option value="diskon" ${p.tipe_pembayaran === 'diskon' ? 'selected' : ''}>Pembayaran Diskon</option>
                        </select>
                      </div>
                      <div>
                        <label class="dp-modal-label">Metode Pembayaran</label>
                        <select name="metode_bayar" class="dp-select" required>
                          <option value="Cash" ${p.metode_bayar === 'Cash' ? 'selected' : ''}>Cash</option>
                          <option value="Transfer" ${p.metode_bayar === 'Transfer' ? 'selected' : ''}>Transfer</option>
                        </select>
                      </div>
                    </div>
                    <div>
                      <label class="dp-modal-label" for="jumlah${id}">Jumlah Bayar</label>
                      <input type="text" name="jumlah" id="jumlah${id}" class="dp-input dp-tabular" value="Rp ${formatNumber(rawAmount)}">
                      <input type="hidden" name="jumlahRaw" id="jumlahRaw${id}" value="${rawAmount}">
                    </div>
                    <div>
                      <label class="dp-modal-label">Keterangan Edit</label>
                      <textarea name="keterangan" class="dp-textarea" rows="3" placeholder="Masukkan alasan edit pembayaran..."></textarea>
                    </div>
                  </div>
                  <div class="dp-modal-footer">
                    <button type="button" class="dp-btn dp-btn--secondary" data-bs-dismiss="modal">Batal</button>
                    <button class="dp-btn dp-btn--primary" type="submit">
                      <i class="bx bx-pencil" aria-hidden="true"></i>
                      <span>Request Edit</span>
                    </button>
                  </div>
                </form>
              </div>
            </div>
          </div>
        `;
      }).join('');

      bindJumlahRupiahInputs();
    }

    function updatePaginationWithAjax(pagination, perPage) {
      const paginationContainer = document.getElementById('paginationContainer');
      if (!paginationContainer) return;

      if (perPage === 'all') {
        paginationContainer.classList.remove('d-none');
        const totalRecords = pagination ? pagination.total : 0;
        paginationContainer.innerHTML = `<div class="dp-tabular">Menampilkan semua <strong>${formatNumber(totalRecords)}</strong> data</div>`;
        return;
      }

      if (!pagination) {
        paginationContainer.classList.add('d-none');
        return;
      }

      paginationContainer.classList.remove('d-none');
      const fromRecord = pagination.from || 0;
      const toRecord = pagination.to || 0;
      const totalRecords = pagination.total || 0;
      const current = Number(pagination.current_page || 1);
      const last = Number(pagination.last_page || 1);

      let items = '';
      items += current > 1
        ? `<li><a class="dp-page-btn ajax-pagination" href="#" data-page="${current - 1}">‹ Previous</a></li>`
        : '<li><span class="dp-page-btn is-disabled">‹ Previous</span></li>';

      const startPage = Math.max(1, current - 2);
      const endPage = Math.min(last, current + 2);

      if (startPage > 1) {
        items += '<li><a class="dp-page-btn ajax-pagination" href="#" data-page="1">1</a></li>';
        if (startPage > 2) items += '<li class="px-1" aria-hidden="true">...</li>';
      }

      for (let i = startPage; i <= endPage; i++) {
        items += i === current
          ? `<li><span class="dp-page-btn is-active" aria-current="page">${i}</span></li>`
          : `<li><a class="dp-page-btn ajax-pagination" href="#" data-page="${i}">${i}</a></li>`;
      }

      if (endPage < last) {
        if (endPage < last - 1) items += '<li class="px-1" aria-hidden="true">...</li>';
        items += `<li><a class="dp-page-btn ajax-pagination" href="#" data-page="${last}">${last}</a></li>`;
      }

      items += current < last
        ? `<li><a class="dp-page-btn ajax-pagination" href="#" data-page="${current + 1}">Next ›</a></li>`
        : '<li><span class="dp-page-btn is-disabled">Next ›</span></li>';

      paginationContainer.innerHTML = `
        <div class="dp-tabular">
          Menampilkan <strong>${fromRecord}</strong> sampai <strong>${toRecord}</strong> dari <strong>${formatNumber(totalRecords)}</strong> hasil
        </div>
        <nav aria-label="Page navigation">
          <ul class="dp-page-list">${items}</ul>
        </nav>
      `;
    }

    function getCurrentPerPage() {
      const entriesSelect = document.getElementById('entriesPerPage');
      return entriesSelect ? entriesSelect.value : 10;
    }

    function updateStatistics(stats) {
      if (!stats) return;
      const monthlyEl = document.getElementById('monthlyPaymentsValue');
      const totalTxEl = document.getElementById('totalTransactionsValue');
      if (monthlyEl && stats.monthlyPayments !== undefined) {
        monthlyEl.textContent = `Rp ${formatNumber(stats.monthlyPayments || 0)}`;
      }
      if (totalTxEl && stats.totalTransactions !== undefined) {
        totalTxEl.textContent = formatNumber(stats.totalTransactions || 0);
      }
    }

    function formatNumber(number) {
      const num = Number(number || 0);
      return new Intl.NumberFormat('id-ID').format(Number.isFinite(num) ? Math.round(num) : 0);
    }

    function formatDateTime(tanggalBayar, createdAt) {
      if (!tanggalBayar || !createdAt) return '-';
      const date = new Date(tanggalBayar + ' ' + new Date(createdAt).toTimeString().split(' ')[0]);
      if (Number.isNaN(date.getTime())) return '-';
      return date.toLocaleDateString('id-ID', {
        day: '2-digit',
        month: '2-digit',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit'
      });
    }

    function getStatusBadge(status) {
      if (!status) return '<span class="dp-badge dp-badge--neutral">N/A</span>';
      const name = escapeHtml(status.nama_status || 'N/A');
      if (status.nama_status === 'Sudah Bayar') {
        return `<span class="dp-badge dp-badge--success"><i class="bx bx-check-circle" aria-hidden="true"></i>${name}</span>`;
      }
      return `<span class="dp-badge dp-badge--neutral"><i class="bx bx-time-five" aria-hidden="true"></i>${name}</span>`;
    }

    function getActionButtons(payment) {
      const isCustomerDeleted = payment.invoice?.customer?.deleted_at !== null &&
        payment.invoice?.customer?.deleted_at !== undefined;
      if (isCustomerDeleted) {
        return '<span class="dp-subtext fw-semibold">-</span>';
      }

      const custName = escapeHtml(payment.invoice?.customer?.nama_customer || 'N/A');
      const id = Number(payment.id);
      const formattedDate = escapeHtml(formatDateTime(payment.tanggal_bayar, payment.created_at));
      const amountFmt = escapeHtml(formatNumber(payment.jumlah_bayar || 0));
      const metode = escapeHtml(payment.metode_bayar || '-');

      if (Number(payment.status_id) === 8) {
        return `
          <div class="dp-action-group">
            <button type="button" class="dp-icon-btn dp-icon-btn--edit" data-bs-toggle="modal"
              data-bs-target="#editModal${id}" title="Edit Pembayaran" aria-label="Edit pembayaran ${custName}">
              <i class="bx bx-pencil" aria-hidden="true"></i>
            </button>
            <a href="/kirim-ulang/${id}" class="dp-icon-btn dp-icon-btn--wa"
              data-bs-toggle="tooltip" data-bs-placement="bottom" title="Kirim Notifikasi Pembayaran Berhasil"
              aria-label="Kirim notifikasi ulang ${custName}">
              <i class="bx bx-message" aria-hidden="true"></i>
            </a>
            <button type="button" class="dp-icon-btn dp-icon-btn--delete btn-delete-payment"
              data-url="/hapus/transaksi/${id}"
              data-customer="${custName}"
              data-amount="${amountFmt}"
              data-metode="${metode}"
              data-tanggal="${formattedDate}"
              data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hapus Pembayaran"
              aria-label="Hapus pembayaran ${custName}">
              <i class="bx bx-trash" aria-hidden="true"></i>
            </button>
          </div>
        `;
      }

      return `
        <div class="dp-action-group">
          <button type="button" class="dp-icon-btn dp-icon-btn--edit" disabled title="Edit dinonaktifkan">
            <i class="bx bx-pencil" aria-hidden="true"></i>
          </button>
          <button type="button" class="dp-icon-btn dp-icon-btn--delete btn-delete-payment"
            data-url="/hapus/transaksi/${id}"
            data-customer="${custName}"
            data-amount="${amountFmt}"
            data-metode="${metode}"
            data-tanggal="${formattedDate}"
            data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hapus Pembayaran"
            aria-label="Hapus pembayaran ${custName}">
            <i class="bx bx-trash" aria-hidden="true"></i>
          </button>
        </div>
      `;
    }

    function refreshData() {
      if (isLoading) return;
      showLoading();

      const formData = new FormData(document.getElementById('filterForm'));
      const params = new URLSearchParams();

      for (const [key, value] of formData.entries()) {
        if (String(value).trim() !== '') {
          params.append(key, value);
        }
      }

      window.location.href = `{{ route('pembayaran') }}?${params.toString()}`;
    }

    function showLoading() {
      isLoading = true;
      document.getElementById('loadingOverlay')?.classList.remove('d-none');
    }

    function hideLoading() {
      isLoading = false;
      document.getElementById('loadingOverlay')?.classList.add('d-none');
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
      }, 4500);
    }

    function formatRupiah(angka, prefix = 'Rp ') {
      const numberString = String(angka || '').replace(/[^,\d]/g, '');
      const split = numberString.split(',');
      const sisa = split[0].length % 3;
      let rupiah = split[0].substr(0, sisa);
      const ribuan = split[0].substr(sisa).match(/\d{3}/gi);

      if (ribuan) {
        const separator = sisa ? '.' : '';
        rupiah += separator + ribuan.join('.');
      }

      rupiah = split[1] !== undefined ? rupiah + ',' + split[1] : rupiah;
      return prefix + rupiah;
    }

    function bindJumlahRupiahInputs() {
      document.querySelectorAll('[id^="jumlah"]').forEach((jumlahInput) => {
        if (jumlahInput.id.startsWith('jumlahRaw')) return;
        const id = jumlahInput.id.replace('jumlah', '');
        const jumlahRaw = document.getElementById('jumlahRaw' + id);
        if (!jumlahRaw) return;

        const initialValue = jumlahRaw.value || '0';
        jumlahInput.value = formatRupiah(initialValue);
        jumlahRaw.value = initialValue;

        if (!jumlahInput.dataset.boundRupiah) {
          jumlahInput.dataset.boundRupiah = '1';
          jumlahInput.addEventListener('input', function () {
            const value = this.value.replace(/\D/g, '');
            jumlahRaw.value = value;
            this.value = formatRupiah(value);
          });
        }
      });
    }

    // Delegated handlers for collapse rows, pagination, edit submit confirmation, and delete confirmation
    document.addEventListener('click', function (e) {
      const toggleBtn = e.target.closest('.js-toggle-payment');
      if (toggleBtn) {
        const targetId = toggleBtn.getAttribute('aria-controls');
        const detailRow = targetId ? document.getElementById(targetId) : null;
        if (detailRow) {
          const willExpand = detailRow.hidden;
          detailRow.hidden = !willExpand;
          toggleBtn.setAttribute('aria-expanded', willExpand ? 'true' : 'false');
          toggleBtn.setAttribute('title', willExpand ? 'Tutup rincian pembayaran' : 'Lihat rincian pembayaran');
        }
        return;
      }

      const ajaxPageOld = e.target.closest('.ajax-pagination-old');
      if (ajaxPageOld) {
        e.preventDefault();
        const page = ajaxPageOld.getAttribute('data-page');
        if (page) loadDataWithAjax(getCurrentPerPage(), page);
        return;
      }

      const ajaxPageNew = e.target.closest('.ajax-pagination');
      if (ajaxPageNew) {
        e.preventDefault();
        const page = ajaxPageNew.getAttribute('data-page');
        if (page) loadDataWithAjax(getCurrentPerPage(), page);
        return;
      }

      const deleteBtn = e.target.closest('.btn-delete-payment');
      if (deleteBtn) {
        e.preventDefault();
        const deleteUrl = deleteBtn.getAttribute('data-url');
        const customerName = escapeHtml(deleteBtn.getAttribute('data-customer') || 'N/A');
        const amount = escapeHtml(deleteBtn.getAttribute('data-amount') || '0');
        const metode = escapeHtml(deleteBtn.getAttribute('data-metode') || '-');
        const tanggal = escapeHtml(deleteBtn.getAttribute('data-tanggal') || '-');

        Swal.fire({
          html: `
            <div class="dp-swal-head">
              <span class="dp-swal-icon dp-swal-icon--danger" aria-hidden="true">
                <i class="bx bx-trash"></i>
              </span>
              <div>
                <h3 class="dp-swal-title">Hapus Data Pembayaran?</h3>
                <p class="dp-swal-sub">Tindakan ini menghapus pencatatan transaksi dari daftar pembayaran.</p>
              </div>
            </div>
            <div class="dp-swal-body">
              <div class="dp-warn-note">
                <i class="bx bx-error-circle fs-5 flex-shrink-0" aria-hidden="true"></i>
                <span>Tindakan ini tidak dapat dibatalkan. Pastikan data sudah diperiksa dengan benar.</span>
              </div>
              <dl class="dp-confirm-ledger dp-tabular">
                <div class="dp-confirm-row">
                  <dt>Customer</dt>
                  <dd>${customerName}</dd>
                </div>
                <div class="dp-confirm-row">
                  <dt>Jumlah</dt>
                  <dd>Rp ${amount}</dd>
                </div>
                <div class="dp-confirm-row">
                  <dt>Metode</dt>
                  <dd>${metode}</dd>
                </div>
                <div class="dp-confirm-row">
                  <dt>Tanggal</dt>
                  <dd>${tanggal}</dd>
                </div>
              </dl>
            </div>
          `,
          showCancelButton: true,
          reverseButtons: true,
          buttonsStyling: false,
          confirmButtonText: '<i class="bx bx-trash me-1" aria-hidden="true"></i>Ya, Hapus Sekarang',
          cancelButtonText: 'Batal',
          topLayer: true,
          customClass: {
            popup: 'dp-swal-popup',
            htmlContainer: 'dp-swal-html',
            actions: 'dp-swal-actions',
            confirmButton: 'dp-btn dp-btn--danger',
            cancelButton: 'dp-btn dp-btn--secondary',
          }
        }).then((result) => {
          if (result.isConfirmed && deleteUrl) {
            showLoading();
            window.location.href = deleteUrl;
          }
        });
      }
    });

    document.addEventListener('submit', function (e) {
      const editForm = e.target.closest('form.editPembayaranForm');
      if (editForm) {
        e.preventDefault();
        Swal.fire({
          html: `
            <div class="dp-swal-head">
              <span class="dp-swal-icon dp-swal-icon--warn" aria-hidden="true">
                <i class="bx bx-edit-alt"></i>
              </span>
              <div>
                <h3 class="dp-swal-title">Konfirmasi Request Edit</h3>
                <p class="dp-swal-sub">Pengajuan perubahan data pembayaran akan dikirim untuk diproses.</p>
              </div>
            </div>
          `,
          showCancelButton: true,
          reverseButtons: true,
          buttonsStyling: false,
          confirmButtonText: '<i class="bx bx-check-circle me-1" aria-hidden="true"></i>Ya, Update Sekarang',
          cancelButtonText: 'Batal',
          topLayer: true,
          customClass: {
            popup: 'dp-swal-popup',
            htmlContainer: 'dp-swal-html',
            actions: 'dp-swal-actions',
            confirmButton: 'dp-btn dp-btn--primary',
            cancelButton: 'dp-btn dp-btn--secondary',
          }
        }).then((result) => {
          if (result.isConfirmed) {
            editForm.submit();
          }
        });
      }
    });

    function showExportModal() {
      const modal = bootstrap.Modal.getOrCreateInstance(document.getElementById('exportModal'));
      modal.show();
    }

    function exportData(filter) {
      const monthFilter = document.getElementById('monthFilter');
      const currentMonth = monthFilter ? monthFilter.value : '';
      const currentYear = new Date().getFullYear();
      const yearFilter = document.getElementById('yearFilter');
      const selectedYear = yearFilter ? yearFilter.value : currentYear;

      const url = new URL(`{{ route('pembayaran.export', '') }}/${filter}`);
      if (currentMonth) url.searchParams.append('month', currentMonth);
      url.searchParams.append('year', selectedYear);

      const searchValue = document.getElementById('searchInput')?.value;
      if (searchValue) url.searchParams.append('search', searchValue);

      const metodeFilter = document.getElementById('metodeFilter');
      if (metodeFilter && metodeFilter.value) url.searchParams.append('metode', metodeFilter.value);

      const agenFilter = document.getElementById('agen_id');
      if (agenFilter && agenFilter.value) url.searchParams.append('agen_id', agenFilter.value);

      showNotification('Mempersiapkan export data...', 'info');
      window.location.href = url.toString();
    }

    function exportCustomRange() {
      const startDate = document.getElementById('exportStartDate')?.value;
      const endDate = document.getElementById('exportEndDate')?.value;

      if (!startDate || !endDate) {
        showNotification('Silakan pilih rentang tanggal', 'error');
        return;
      }

      if (new Date(startDate) > new Date(endDate)) {
        showNotification('Tanggal mulai tidak boleh lebih besar dari tanggal akhir', 'error');
        return;
      }

      const monthFilter = document.getElementById('monthFilter');
      const currentMonth = monthFilter ? monthFilter.value : '';
      const yearFilter = document.getElementById('yearFilter');
      const selectedYear = yearFilter ? yearFilter.value : new Date().getFullYear();

      const url = new URL(`{{ route('pembayaran.export', 'custom') }}`);
      url.searchParams.append('start_date', startDate);
      url.searchParams.append('end_date', endDate);
      if (currentMonth) url.searchParams.append('month', currentMonth);
      url.searchParams.append('year', selectedYear);

      const searchValue = document.getElementById('searchInput')?.value;
      if (searchValue) url.searchParams.append('search', searchValue);

      const metodeFilter = document.getElementById('metodeFilter');
      if (metodeFilter && metodeFilter.value) url.searchParams.append('metode', metodeFilter.value);

      const agenFilter = document.getElementById('agen_id');
      if (agenFilter && agenFilter.value) url.searchParams.append('agen_id', agenFilter.value);

      showNotification('Mempersiapkan export data custom range...', 'info');
      window.location.href = url.toString();

      const modal = bootstrap.Modal.getInstance(document.getElementById('exportModal'));
      if (modal) modal.hide();
    }
  </script>
@endsection
