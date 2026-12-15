@extends('layouts.contentNavbarLayout')

@section('title', 'Transaksi Tripay')

@section('page-style')
  <style>
    :root {
      --tt-bg-card: #ffffff;
      --tt-bg-subtle: #f8fafc;
      --tt-border: #e2e8f0;
      --tt-border-strong: #cbd5e1;
      --tt-text-primary: #0f172a;
      --tt-text-secondary: #334155;
      --tt-text-muted: #475569;
      --tt-accent: #4338ca;
      --tt-accent-hover: #3730a3;
      --tt-accent-soft: #eef2ff;
      --tt-success-bg: #ecfdf5;
      --tt-success-border: #a7f3d0;
      --tt-success-text: #047857;
      --tt-warn-bg: #fffbeb;
      --tt-warn-border: #fde68a;
      --tt-warn-text: #92400e;
      --tt-danger-bg: #fff1f2;
      --tt-danger-border: #fecdd3;
      --tt-danger-text: #be123c;
      --tt-info-bg: #eff6ff;
      --tt-info-border: #bfdbfe;
      --tt-info-text: #1d4ed8;
      --tt-radius-lg: 16px;
      --tt-radius-md: 12px;
      --tt-radius-sm: 8px;
      --tt-shadow-sm: 0 1px 2px rgba(15, 23, 42, 0.04), 0 1px 3px rgba(15, 23, 42, 0.03);
    }

    .tt-page {
      display: flex;
      flex-direction: column;
      gap: 1.25rem;
      color: var(--tt-text-primary);
    }

    .tt-tabular {
      font-variant-numeric: tabular-nums;
    }

    .tt-mono {
      font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
      font-variant-numeric: tabular-nums;
    }

    /* Header Card */
    .tt-header-card {
      background: var(--tt-bg-card);
      border: 1px solid var(--tt-border);
      border-radius: var(--tt-radius-lg);
      padding: 1.25rem 1.5rem;
      box-shadow: var(--tt-shadow-sm);
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 1rem;
    }

    .tt-header-main {
      display: flex;
      align-items: flex-start;
      gap: 0.9rem;
      min-width: 0;
    }

    .tt-header-icon {
      width: 44px;
      height: 44px;
      border-radius: var(--tt-radius-md);
      background: var(--tt-accent-soft);
      color: var(--tt-accent);
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 1.35rem;
      flex-shrink: 0;
    }

    .tt-title-row {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 0.5rem;
    }

    .tt-page-title {
      font-size: 1.3rem;
      font-weight: 800;
      letter-spacing: -0.02em;
      color: var(--tt-text-primary);
      margin: 0;
      line-height: 1.25;
    }

    .tt-env-pill {
      display: inline-flex;
      align-items: center;
      gap: 0.35rem;
      padding: 0.2rem 0.6rem;
      border-radius: 999px;
      font-size: 0.72rem;
      font-weight: 700;
      letter-spacing: 0.02em;
      border: 1px solid transparent;
    }

    .tt-env-pill--prod {
      background: var(--tt-success-bg);
      border-color: var(--tt-success-border);
      color: var(--tt-success-text);
    }

    .tt-env-pill--sandbox {
      background: var(--tt-warn-bg);
      border-color: var(--tt-warn-border);
      color: var(--tt-warn-text);
    }

    .tt-env-dot {
      width: 6px;
      height: 6px;
      border-radius: 999px;
      background: currentColor;
    }

    .tt-merchant-pill {
      display: inline-flex;
      align-items: center;
      padding: 0.2rem 0.55rem;
      border-radius: 999px;
      background: var(--tt-bg-subtle);
      border: 1px solid var(--tt-border);
      color: var(--tt-text-secondary);
      font-size: 0.72rem;
      font-weight: 600;
    }

    .tt-page-subtitle {
      font-size: 0.84rem;
      color: var(--tt-text-muted);
      margin: 0.3rem 0 0;
      line-height: 1.45;
    }

    .tt-header-actions {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 0.55rem;
    }

    .tt-last-updated {
      font-size: 0.75rem;
      color: var(--tt-text-muted);
      margin-inline-end: 0.25rem;
    }

    /* Buttons */
    .tt-btn {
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
      transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease, box-shadow 0.15s ease;
    }

    .tt-btn:focus-visible {
      outline: 3px solid var(--tt-accent);
      outline-offset: 2px;
    }

    .tt-btn:disabled {
      opacity: 0.6;
      cursor: not-allowed;
    }

    .tt-btn--primary {
      background: var(--tt-accent);
      border-color: var(--tt-accent);
      color: #ffffff;
    }

    .tt-btn--primary:hover:not(:disabled) {
      background: var(--tt-accent-hover);
      border-color: var(--tt-accent-hover);
      color: #ffffff;
    }

    .tt-btn--secondary {
      background: #ffffff;
      border-color: var(--tt-border-strong);
      color: var(--tt-text-secondary);
    }

    .tt-btn--secondary:hover:not(:disabled) {
      background: var(--tt-bg-subtle);
      color: var(--tt-text-primary);
    }

    .tt-btn--accent-outline {
      background: #ffffff;
      border-color: #c7d2fe;
      color: var(--tt-accent);
    }

    .tt-btn--accent-outline:hover:not(:disabled) {
      background: var(--tt-accent-soft);
      border-color: var(--tt-accent);
      color: var(--tt-accent);
    }

    .tt-btn--sm {
      min-height: 32px;
      padding: 0.35rem 0.7rem;
      font-size: 0.76rem;
      border-radius: 8px;
    }

    /* KPI Summary Grid */
    .tt-kpi-grid {
      display: grid;
      grid-template-columns: repeat(4, minmax(0, 1fr));
      gap: 1rem;
    }

    @media (max-width: 1199.98px) {
      .tt-kpi-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
      }
    }

    @media (max-width: 479.98px) {
      .tt-kpi-grid {
        grid-template-columns: 1fr;
      }
    }

    .tt-kpi-card {
      background: var(--tt-bg-card);
      border: 1px solid var(--tt-border);
      border-radius: var(--tt-radius-lg);
      padding: 1rem 1.15rem;
      box-shadow: var(--tt-shadow-sm);
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      gap: 0.6rem;
      transition: border-color 0.15s ease;
    }

    .tt-kpi-card--alert {
      border-color: var(--tt-danger-border);
      background: #fffafa;
    }

    .tt-kpi-top {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 0.5rem;
    }

    .tt-kpi-label {
      font-size: 0.72rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.05em;
      color: var(--tt-text-muted);
    }

    .tt-kpi-icon {
      width: 34px;
      height: 34px;
      border-radius: 10px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 1.1rem;
      flex-shrink: 0;
    }

    .tt-kpi-icon--indigo {
      background: var(--tt-accent-soft);
      color: var(--tt-accent);
    }

    .tt-kpi-icon--emerald {
      background: var(--tt-success-bg);
      color: var(--tt-success-text);
    }

    .tt-kpi-icon--rose {
      background: var(--tt-danger-bg);
      color: var(--tt-danger-text);
    }

    .tt-kpi-icon--slate {
      background: #f1f5f9;
      color: var(--tt-text-primary);
    }

    .tt-kpi-value {
      font-size: 1.45rem;
      font-weight: 800;
      letter-spacing: -0.02em;
      color: var(--tt-text-primary);
      line-height: 1.15;
    }

    .tt-kpi-value--danger {
      color: var(--tt-danger-text);
    }

    .tt-kpi-meta {
      font-size: 0.75rem;
      color: var(--tt-text-muted);
      line-height: 1.35;
    }

    /* Main Workspace Surface */
    .tt-surface-card {
      background: var(--tt-bg-card);
      border: 1px solid var(--tt-border);
      border-radius: var(--tt-radius-lg);
      box-shadow: var(--tt-shadow-sm);
      overflow: hidden;
    }

    /* Filter Area */
    .tt-filter-section {
      display: block;
      padding: 1.15rem 1.35rem;
      border-bottom: 1px solid var(--tt-border);
      background: var(--tt-bg-subtle);
    }

    .tt-status-pills {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 0.4rem;
      margin-bottom: 0.9rem;
    }

    .tt-status-pill {
      display: inline-flex;
      align-items: center;
      min-height: 32px;
      padding: 0.3rem 0.75rem;
      border-radius: 999px;
      border: 1px solid var(--tt-border-strong);
      background: #ffffff;
      color: var(--tt-text-secondary);
      font-size: 0.76rem;
      font-weight: 600;
      cursor: pointer;
      transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
    }

    .tt-status-pill:hover {
      background: #f1f5f9;
      color: var(--tt-text-primary);
    }

    .tt-status-pill[aria-pressed="true"] {
      background: var(--tt-accent);
      border-color: var(--tt-accent);
      color: #ffffff;
    }

    .tt-status-pill:focus-visible {
      outline: 3px solid var(--tt-accent);
      outline-offset: 2px;
    }

    .tt-filter-grid {
      display: grid;
      grid-template-columns: repeat(12, minmax(0, 1fr));
      gap: 0.75rem;
      align-items: end;
    }

    .tt-field {
      display: flex;
      flex-direction: column;
      gap: 0.3rem;
    }

    .tt-field label {
      font-size: 0.75rem;
      font-weight: 600;
      color: var(--tt-text-secondary);
      margin: 0;
    }

    .tt-col-channel { grid-column: span 2; }
    .tt-col-ref { grid-column: span 3; }
    .tt-col-mref { grid-column: span 2; }
    .tt-col-sort { grid-column: span 2; }
    .tt-col-perpage { grid-column: span 1; }
    .tt-col-actions { grid-column: span 2; display: flex; gap: 0.45rem; }

    @media (max-width: 1199.98px) {
      .tt-col-channel { grid-column: span 4; }
      .tt-col-ref { grid-column: span 4; }
      .tt-col-mref { grid-column: span 4; }
      .tt-col-sort { grid-column: span 4; }
      .tt-col-perpage { grid-column: span 3; }
      .tt-col-actions { grid-column: span 5; }
    }

    @media (max-width: 639.98px) {
      .tt-col-channel,
      .tt-col-ref,
      .tt-col-mref,
      .tt-col-sort,
      .tt-col-perpage,
      .tt-col-actions {
        grid-column: span 12;
      }
      .tt-col-actions .tt-btn {
        flex: 1;
      }
    }

    .tt-input,
    .tt-select {
      width: 100%;
      min-height: 36px;
      padding: 0.4rem 0.65rem;
      border-radius: 9px;
      border: 1px solid var(--tt-border-strong);
      background: #ffffff;
      color: var(--tt-text-primary);
      font-size: 0.8125rem;
      transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }

    .tt-input:focus,
    .tt-select:focus {
      outline: none;
      border-color: var(--tt-accent);
      box-shadow: 0 0 0 3px rgba(67, 56, 202, 0.14);
    }

    /* Info / Reconciliation Sub-bar */
    .tt-subbar {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 0.6rem;
      padding: 0.7rem 1.35rem;
      border-bottom: 1px solid var(--tt-border);
      background: #ffffff;
      font-size: 0.78rem;
      color: var(--tt-text-muted);
    }

    .tt-subbar-note {
      display: inline-flex;
      align-items: center;
      gap: 0.4rem;
    }

    .tt-mismatch-pill {
      display: inline-flex;
      align-items: center;
      gap: 0.35rem;
      padding: 0.22rem 0.65rem;
      border-radius: 999px;
      background: var(--tt-warn-bg);
      border: 1px solid var(--tt-warn-border);
      color: var(--tt-warn-text);
      font-weight: 700;
      font-size: 0.75rem;
    }

    /* Responsive Table Container (Modern Web Guidance responsive-table) */
    .tt-table-wrapper {
      overflow: auto;
      max-inline-size: 100%;
      container-type: inline-size;
    }

    .tt-table-wrapper:focus-visible {
      outline: 3px solid var(--tt-accent);
      outline-offset: -3px;
    }

    .tt-table {
      width: 100%;
      border-collapse: separate;
      border-spacing: 0;
      margin: 0;
      font-size: 0.825rem;
      --label-2: "Pelanggan";
      --label-3: "Channel";
      --label-4: "Nominal & Fee";
      --label-5: "Waktu";
      --label-6: "Status Tripay";
      --label-7: "Status NBilling";
      --label-8: "Aksi";
    }

    .tt-table thead {
      position: sticky;
      inset-block-start: 0;
      z-index: 2;
    }

    .tt-table thead th {
      background: var(--tt-bg-subtle);
      color: var(--tt-text-muted);
      font-size: 0.7rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.05em;
      padding: 0.8rem 1rem;
      border-bottom: 1px solid var(--tt-border);
      white-space: nowrap;
      text-align: left;
    }

    .tt-table thead th.tt-align-end {
      text-align: right;
    }

    .tt-table thead th.tt-align-center {
      text-align: center;
    }

    .tt-table tbody th,
    .tt-table tbody td {
      padding: 0.85rem 1rem;
      border-bottom: 1px solid #f1f5f9;
      vertical-align: middle;
      background: #ffffff;
      color: var(--tt-text-primary);
      font-weight: 400;
    }

    .tt-table tbody tr:last-child th,
    .tt-table tbody tr:last-child td {
      border-bottom: 0;
    }

    .tt-table tbody tr:hover th,
    .tt-table tbody tr:hover td {
      background: #f8fafc;
    }

    .tt-table tbody tr.tt-row-missing th,
    .tt-table tbody tr.tt-row-missing td {
      background: #fff7f7;
    }

    .tt-table tbody tr.tt-row-missing:hover th,
    .tt-table tbody tr.tt-row-missing:hover td {
      background: #ffefef;
    }

    .tt-cell-end {
      text-align: right;
    }

    .tt-cell-center {
      text-align: center;
    }

    /* Reference, Collapse Toggle & Copy Button */
    .tt-ref-wrap {
      display: flex;
      align-items: flex-start;
      gap: 0.6rem;
    }

    .tt-expand-btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 30px;
      height: 30px;
      margin-top: 0.05rem;
      border-radius: 8px;
      border: 1px solid var(--tt-border-strong);
      background: #ffffff;
      color: var(--tt-text-secondary);
      cursor: pointer;
      flex-shrink: 0;
      transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
    }

    .tt-expand-btn:hover {
      background: var(--tt-accent-soft);
      border-color: #c7d2fe;
      color: var(--tt-accent);
    }

    .tt-expand-btn[aria-expanded="true"] {
      background: var(--tt-accent-soft);
      border-color: var(--tt-accent);
      color: var(--tt-accent);
    }

    .tt-expand-btn:focus-visible {
      outline: 3px solid var(--tt-accent);
      outline-offset: 1px;
    }

    .tt-expand-icon {
      font-size: 1.15rem;
      line-height: 1;
      transition: transform 0.18s ease;
    }

    .tt-expand-btn[aria-expanded="true"] .tt-expand-icon {
      transform: rotate(90deg);
    }

    @media (prefers-reduced-motion: reduce) {
      .tt-expand-icon {
        transition: none;
      }
    }

    /* Collapsible Invoice Detail Row */
    .tt-table tbody tr.tt-detail-row[hidden] {
      display: none !important;
    }

    .tt-table tbody tr.tt-detail-row:hover td {
      background: var(--tt-bg-subtle);
    }

    .tt-table tbody td.tt-detail-cell {
      padding: 0;
      background: var(--tt-bg-subtle);
      border-bottom: 1px solid var(--tt-border);
    }

    .tt-detail-panel {
      padding: 1rem 1.25rem;
      border-top: 1px solid #e2e8f0;
    }

    .tt-detail-grid {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 0.9rem;
    }

    @media (max-width: 991.98px) {
      .tt-detail-grid {
        grid-template-columns: 1fr;
      }
    }

    .tt-detail-card {
      background: #ffffff;
      border: 1px solid var(--tt-border);
      border-radius: var(--tt-radius-md);
      padding: 0.9rem 1rem;
      display: flex;
      flex-direction: column;
      gap: 0.7rem;
    }

    .tt-detail-card-head {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 0.5rem;
      padding-bottom: 0.55rem;
      border-bottom: 1px solid #f1f5f9;
    }

    .tt-detail-card-title {
      font-size: 0.78rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.04em;
      color: var(--tt-text-secondary);
      display: inline-flex;
      align-items: center;
      gap: 0.35rem;
    }

    .tt-kv-grid {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 0.55rem 0.85rem;
    }

    @media (max-width: 575.98px) {
      .tt-kv-grid {
        grid-template-columns: 1fr;
      }
    }

    .tt-kv-item {
      display: flex;
      flex-direction: column;
      gap: 0.12rem;
      min-width: 0;
    }

    .tt-kv-item--full {
      grid-column: 1 / -1;
    }

    .tt-kv-label {
      font-size: 0.7rem;
      font-weight: 600;
      color: var(--tt-text-muted);
      text-transform: uppercase;
      letter-spacing: 0.03em;
    }

    .tt-kv-value {
      font-size: 0.8rem;
      font-weight: 600;
      color: var(--tt-text-primary);
      word-break: break-word;
    }

    .tt-breakdown-box {
      background: var(--tt-bg-subtle);
      border: 1px solid var(--tt-border);
      border-radius: 9px;
      padding: 0.65rem 0.8rem;
      display: flex;
      flex-direction: column;
      gap: 0.32rem;
      font-size: 0.78rem;
    }

    .tt-breakdown-row {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 0.75rem;
      color: var(--tt-text-secondary);
    }

    .tt-breakdown-row--total {
      margin-top: 0.2rem;
      padding-top: 0.4rem;
      border-top: 1px dashed var(--tt-border-strong);
      color: var(--tt-text-primary);
      font-weight: 700;
      font-size: 0.82rem;
    }

    .tt-detail-divider {
      border: 0;
      border-top: 1px solid #f1f5f9;
      margin: 0.15rem 0;
    }

    .tt-detail-empty {
      padding: 0.85rem;
      border-radius: 9px;
      background: var(--tt-bg-subtle);
      border: 1px dashed var(--tt-border-strong);
      color: var(--tt-text-muted);
      font-size: 0.78rem;
    }

    .tt-ref-line {
      display: inline-flex;
      align-items: center;
      gap: 0.35rem;
    }

    .tt-ref-code {
      font-weight: 700;
      font-size: 0.8rem;
      color: var(--tt-text-primary);
    }

    .tt-copy-btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 26px;
      height: 26px;
      border-radius: 6px;
      border: 1px solid transparent;
      background: transparent;
      color: var(--tt-text-muted);
      cursor: pointer;
      transition: background-color 0.15s ease, color 0.15s ease, border-color 0.15s ease;
    }

    .tt-copy-btn:hover {
      background: var(--tt-accent-soft);
      border-color: #c7d2fe;
      color: var(--tt-accent);
    }

    .tt-copy-btn:focus-visible {
      outline: 2px solid var(--tt-accent);
      outline-offset: 1px;
    }

    .tt-subtext {
      font-size: 0.74rem;
      color: var(--tt-text-muted);
      margin-top: 0.15rem;
      line-height: 1.35;
    }

    .tt-local-link-text {
      font-size: 0.74rem;
      font-weight: 600;
      color: var(--tt-accent);
      margin-top: 0.18rem;
    }

    /* Badges */
    .tt-badge {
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

    .tt-badge--success {
      background: var(--tt-success-bg);
      border-color: var(--tt-success-border);
      color: var(--tt-success-text);
    }

    .tt-badge--warn {
      background: var(--tt-warn-bg);
      border-color: var(--tt-warn-border);
      color: var(--tt-warn-text);
    }

    .tt-badge--danger {
      background: var(--tt-danger-bg);
      border-color: var(--tt-danger-border);
      color: var(--tt-danger-text);
    }

    .tt-badge--info {
      background: var(--tt-info-bg);
      border-color: var(--tt-info-border);
      color: var(--tt-info-text);
    }

    .tt-badge--neutral {
      background: #f1f5f9;
      border-color: var(--tt-border);
      color: var(--tt-text-secondary);
    }

    .tt-channel-pill {
      display: inline-flex;
      align-items: center;
      gap: 0.35rem;
      padding: 0.25rem 0.6rem;
      border-radius: 8px;
      background: var(--tt-bg-subtle);
      border: 1px solid var(--tt-border);
      color: var(--tt-text-secondary);
      font-size: 0.75rem;
      font-weight: 600;
      white-space: nowrap;
    }

    /* Responsive Stacked Card Layout below 780px container width */
    @container (width < 780px) {
      .tt-table,
      .tt-table thead,
      .tt-table tbody,
      .tt-table tr,
      .tt-table th,
      .tt-table td {
        display: block;
      }

      .tt-table thead {
        display: none;
      }

      .tt-table tbody {
        padding: 0.85rem;
        display: flex;
        flex-direction: column;
        gap: 0.85rem;
        background: var(--tt-bg-subtle);
      }

      .tt-table tbody tr.tt-main-row {
        border: 1px solid var(--tt-border);
        border-radius: var(--tt-radius-md);
        overflow: hidden;
        background: #ffffff;
        box-shadow: var(--tt-shadow-sm);
      }

      .tt-table tbody tr.tt-main-row.tt-row-missing {
        border-color: var(--tt-danger-border);
      }

      .tt-table tbody tr.tt-main-row th {
        position: sticky;
        inset-block-start: 0;
        z-index: 1;
        background: #f8fafc;
        border-bottom: 1px solid var(--tt-border);
        padding: 0.75rem 0.9rem;
      }

      .tt-table tbody tr.tt-main-row td {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 0.75rem;
        padding: 0.55rem 0.9rem;
        text-align: right;
        border-bottom: 1px solid #f1f5f9;
      }

      .tt-table tbody tr.tt-main-row td::before {
        font-size: 0.72rem;
        font-weight: 700;
        color: var(--tt-text-muted);
        text-transform: uppercase;
        letter-spacing: 0.03em;
        text-align: left;
        flex-shrink: 0;
      }

      .tt-table tbody tr.tt-main-row td:nth-child(2)::before { content: var(--label-2); }
      .tt-table tbody tr.tt-main-row td:nth-child(3)::before { content: var(--label-3); }
      .tt-table tbody tr.tt-main-row td:nth-child(4)::before { content: var(--label-4); }
      .tt-table tbody tr.tt-main-row td:nth-child(5)::before { content: var(--label-5); }
      .tt-table tbody tr.tt-main-row td:nth-child(6)::before { content: var(--label-6); }
      .tt-table tbody tr.tt-main-row td:nth-child(7)::before { content: var(--label-7); }
      .tt-table tbody tr.tt-main-row td:nth-child(8)::before { content: var(--label-8); }

      .tt-table tbody tr.tt-detail-row {
        margin-top: -0.55rem;
        border: 1px solid #c7d2fe;
        border-radius: var(--tt-radius-md);
        overflow: hidden;
        background: var(--tt-bg-subtle);
      }

      .tt-table tbody tr.tt-detail-row td.tt-detail-cell {
        display: block;
        text-align: left;
        padding: 0;
        border-bottom: 0;
      }

      .tt-table tbody tr.tt-detail-row td.tt-detail-cell::before {
        content: none;
      }

      .tt-detail-panel {
        padding: 0.85rem;
      }

      .tt-cell-center,
      .tt-cell-end {
        text-align: right;
      }
    }

    /* Loading Skeleton */
    .tt-loading-wrap {
      padding: 1.5rem 1.35rem;
    }

    .tt-skeleton-row {
      display: grid;
      grid-template-columns: 2fr 2fr 1.2fr 1.5fr 1.5fr 1fr 1.4fr 1fr;
      gap: 0.85rem;
      padding: 0.85rem 0;
      border-bottom: 1px solid #f1f5f9;
      align-items: center;
    }

    .tt-skeleton-bar {
      height: 14px;
      border-radius: 6px;
      background: #e2e8f0;
      animation: tt-pulse 1.4s ease-in-out infinite;
    }

    @keyframes tt-pulse {
      0%, 100% { opacity: 0.55; }
      50% { opacity: 1; }
    }

    @media (prefers-reduced-motion: reduce) {
      .tt-skeleton-bar {
        animation: none;
        opacity: 0.75;
      }
    }

    /* Empty & Error States */
    .tt-state-box {
      padding: 3rem 1.5rem;
      text-align: center;
    }

    .tt-state-icon {
      width: 52px;
      height: 52px;
      border-radius: 14px;
      background: var(--tt-bg-subtle);
      border: 1px solid var(--tt-border);
      color: var(--tt-text-muted);
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 1.6rem;
      margin-bottom: 0.85rem;
    }

    .tt-error-panel {
      margin: 1.25rem 1.35rem;
      padding: 1rem 1.15rem;
      border-radius: var(--tt-radius-md);
      background: var(--tt-danger-bg);
      border: 1px solid var(--tt-danger-border);
      color: var(--tt-danger-text);
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 0.85rem;
    }

    /* Pagination */
    .tt-pagination-bar {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 0.85rem;
      padding: 0.9rem 1.35rem;
      background: var(--tt-bg-subtle);
      border-top: 1px solid var(--tt-border);
      font-size: 0.78rem;
      color: var(--tt-text-muted);
    }

    .tt-page-list {
      display: inline-flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 0.3rem;
      list-style: none;
      margin: 0;
      padding: 0;
    }

    .tt-page-btn {
      min-width: 34px;
      height: 34px;
      padding: 0 0.65rem;
      border-radius: 8px;
      border: 1px solid var(--tt-border-strong);
      background: #ffffff;
      color: var(--tt-text-secondary);
      font-size: 0.78rem;
      font-weight: 600;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
    }

    .tt-page-btn:hover:not(:disabled):not(.is-active) {
      background: #f1f5f9;
      color: var(--tt-text-primary);
    }

    .tt-page-btn.is-active {
      background: var(--tt-accent);
      border-color: var(--tt-accent);
      color: #ffffff;
      cursor: default;
    }

    .tt-page-btn:disabled {
      opacity: 0.45;
      cursor: not-allowed;
    }

    .tt-page-btn:focus-visible {
      outline: 3px solid var(--tt-accent);
      outline-offset: 1px;
    }

    .tt-page-ellipsis {
      padding: 0 0.35rem;
      color: var(--tt-text-muted);
    }

    /* Toast */
    .tt-toast-container {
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

    .tt-toast {
      pointer-events: auto;
      display: flex;
      align-items: flex-start;
      gap: 0.6rem;
      padding: 0.8rem 1rem;
      border-radius: var(--tt-radius-md);
      background: #ffffff;
      border: 1px solid var(--tt-border);
      box-shadow: 0 10px 25px rgba(15, 23, 42, 0.12);
      font-size: 0.82rem;
      font-weight: 500;
      color: var(--tt-text-primary);
    }

    .tt-toast--success { border-inline-start: 4px solid var(--tt-success-text); }
    .tt-toast--error { border-inline-start: 4px solid var(--tt-danger-text); }
    .tt-toast--info { border-inline-start: 4px solid var(--tt-accent); }
  </style>
@endsection

@section('content')
  <div class="tt-page">
    <!-- Page Header -->
    <header class="tt-header-card">
      <div class="tt-header-main">
        <div class="tt-header-icon" aria-hidden="true">
          <i class="bx bx-transfer-alt"></i>
        </div>
        <div>
          <div class="tt-title-row">
            <h1 class="tt-page-title">Transaksi Tripay</h1>
            <span class="tt-env-pill {{ $isSandbox ? 'tt-env-pill--sandbox' : 'tt-env-pill--prod' }}">
              <span class="tt-env-dot" aria-hidden="true"></span>
              {{ $isSandbox ? 'Sandbox' : 'Production' }}
            </span>
            @if (!empty($merchantCode))
              <span class="tt-merchant-pill tt-mono">{{ $merchantCode }}</span>
            @endif
          </div>
          <p class="tt-page-subtitle">
            Monitoring transaksi langsung dari Tripay, rekonsiliasi otomatis dengan NBilling, dan sinkronisasi manual pembayaran tanpa mengirim notifikasi WhatsApp.
          </p>
        </div>
      </div>

      <div class="tt-header-actions">
        <span id="tripayLastUpdated" class="tt-last-updated tt-tabular d-none"></span>
        <a href="{{ route('pembayaran') }}" class="tt-btn tt-btn--secondary">
          <i class="bx bx-arrow-back" aria-hidden="true"></i>
          <span>Data Pembayaran</span>
        </a>
        <button type="button" id="tripayForceRefreshBtn" class="tt-btn tt-btn--accent-outline"
          title="Ambil data terbaru langsung dari API Tripay tanpa cache">
          <i class="bx bx-refresh" aria-hidden="true"></i>
          <span>Muat Ulang Live</span>
        </button>
      </div>
    </header>

    <!-- KPI Summary Cards -->
    <section class="tt-kpi-grid" aria-label="Ringkasan rekonsiliasi halaman aktif" aria-live="polite">
      <div class="tt-kpi-card">
        <div class="tt-kpi-top">
          <span class="tt-kpi-label">Ditampilkan</span>
          <span class="tt-kpi-icon tt-kpi-icon--indigo" aria-hidden="true"><i class="bx bx-receipt"></i></span>
        </div>
        <div>
          <div id="tripaySumTotal" class="tt-kpi-value tt-tabular">0</div>
          <div class="tt-kpi-meta tt-tabular">Status PAID: <strong id="tripaySumPaid">0</strong> transaksi</div>
        </div>
      </div>

      <div class="tt-kpi-card">
        <div class="tt-kpi-top">
          <span class="tt-kpi-label">Tersinkron NBilling</span>
          <span class="tt-kpi-icon tt-kpi-icon--emerald" aria-hidden="true"><i class="bx bx-check-double"></i></span>
        </div>
        <div>
          <div id="tripaySumSynced" class="tt-kpi-value tt-tabular">0</div>
          <div class="tt-kpi-meta">Sudah cocok di tabel pembayaran lokal</div>
        </div>
      </div>

      <div id="tripayMissingCard" class="tt-kpi-card">
        <div class="tt-kpi-top">
          <span class="tt-kpi-label">Belum Masuk NBilling</span>
          <span class="tt-kpi-icon tt-kpi-icon--rose" aria-hidden="true"><i class="bx bx-error-circle"></i></span>
        </div>
        <div>
          <div id="tripaySumMissing" class="tt-kpi-value tt-tabular">0</div>
          <div class="tt-kpi-meta">Transaksi PAID siap disinkronkan manual</div>
        </div>
      </div>

      <div class="tt-kpi-card">
        <div class="tt-kpi-top">
          <span class="tt-kpi-label">Dana Bersih (PAID)</span>
          <span class="tt-kpi-icon tt-kpi-icon--slate" aria-hidden="true"><i class="bx bx-wallet"></i></span>
        </div>
        <div>
          <div id="tripaySumAmount" class="tt-kpi-value tt-tabular">Rp 0</div>
          <div class="tt-kpi-meta">Total nominal bersih merchant (halaman ini)</div>
        </div>
      </div>
    </section>

    <!-- Main Filter & Table Surface -->
    <section id="tripayWorkspace" class="tt-surface-card" aria-label="Daftar transaksi Tripay">
      <search class="tt-filter-section" aria-label="Filter transaksi Tripay">
        <!-- Quick Status Filter Pills -->
        <div class="tt-status-pills" role="group" aria-label="Filter cepat status Tripay">
          @php
            $initStatus = $initialFilters['status'] ?? '';
            $statusPills = [
              '' => 'Semua Status',
              'PAID' => 'PAID (Lunas)',
              'UNPAID' => 'UNPAID',
              'EXPIRED' => 'EXPIRED',
              'FAILED' => 'FAILED',
              'REFUND' => 'REFUND',
            ];
          @endphp
          @foreach ($statusPills as $val => $label)
            <button type="button"
              class="tt-status-pill js-status-pill"
              data-status="{{ $val }}"
              aria-pressed="{{ $initStatus === $val ? 'true' : 'false' }}">
              {{ $label }}
            </button>
          @endforeach
        </div>

        <!-- Detailed Filter Form -->
        <form id="tripayFilterForm" class="tt-filter-grid">
          <input type="hidden" id="tripayStatusFilter" name="status" value="{{ $initStatus }}">

          <div class="tt-field tt-col-channel">
            <label for="tripayMethodFilter">Channel Pembayaran</label>
            <select id="tripayMethodFilter" name="method" class="tt-select">
              @php $initMethod = $initialFilters['method'] ?? ''; @endphp
              <option value="">Semua Channel</option>
              @foreach ([
                'QRIS' => 'QRIS',
                'QRIS2' => 'QRIS2',
                'BRIVA' => 'BRI Virtual Account',
                'BCAVA' => 'BCA Virtual Account',
                'BNIVA' => 'BNI Virtual Account',
                'MANDIRIVA' => 'Mandiri Virtual Account',
                'PERMATAVA' => 'Permata Virtual Account',
                'DANA' => 'DANA',
                'OVO' => 'OVO',
                'SHOPEEPAY' => 'ShopeePay',
                'ALFAMART' => 'Alfamart',
                'INDOMARET' => 'Indomaret',
                'ALFAMIDI' => 'Alfamidi',
              ] as $code => $channelName)
                <option value="{{ $code }}" {{ $initMethod === $code ? 'selected' : '' }}>{{ $channelName }}</option>
              @endforeach
            </select>
          </div>

          <div class="tt-field tt-col-ref">
            <label for="tripayReferenceInput">Reference Tripay</label>
            <input type="search" id="tripayReferenceInput" name="reference" class="tt-input tt-mono"
              value="{{ $initialFilters['reference'] ?? '' }}"
              placeholder="Contoh: T42423..." autocorrect="off" autocapitalize="none" spellcheck="false">
          </div>

          <div class="tt-field tt-col-mref">
            <label for="tripayMerchantRefInput">Merchant Ref</label>
            <input type="search" id="tripayMerchantRefInput" name="merchant_ref" class="tt-input tt-mono"
              value="{{ $initialFilters['merchant_ref'] ?? '' }}"
              placeholder="Contoh: INV-123-45" autocorrect="off" autocapitalize="none" spellcheck="false">
          </div>

          <div class="tt-field tt-col-sort">
            <label for="tripaySortSelect">Urutkan</label>
            <select id="tripaySortSelect" name="sort" class="tt-select">
              <option value="desc" selected>Terbaru</option>
              <option value="asc">Terlama</option>
            </select>
          </div>

          <div class="tt-field tt-col-perpage">
            <label for="tripayPerPage">Entri</label>
            <select id="tripayPerPage" name="per_page" class="tt-select">
              <option value="10">10</option>
              <option value="25" selected>25</option>
              <option value="50">50</option>
            </select>
          </div>

          <div class="tt-col-actions">
            <button type="submit" class="tt-btn tt-btn--primary">
              <i class="bx bx-search" aria-hidden="true"></i>
              <span>Cari</span>
            </button>
            <button type="button" id="tripayResetBtn" class="tt-btn tt-btn--secondary">
              Reset
            </button>
          </div>
        </form>
      </search>

      <!-- Info / Mismatch Sub-bar -->
      <div class="tt-subbar">
        <div class="tt-subbar-note">
          <i class="bx bx-info-circle" aria-hidden="true"></i>
          <span>Sinkronisasi manual mencatat nominal bersih (<code>amount_received</code>) ke Pembayaran & Kas <strong>tanpa mengirim notifikasi WhatsApp</strong>.</span>
        </div>
        <span id="tripayMismatchBadge" class="tt-mismatch-pill tt-tabular d-none">
          <i class="bx bx-error" aria-hidden="true"></i>
          <span id="tripayMismatchText">0 selisih nominal</span>
        </span>
      </div>

      <!-- Error State -->
      <div id="tripayErrorBox" class="tt-error-panel d-none" role="alert">
        <div>
          <strong>Gagal memuat transaksi Tripay.</strong>
          <div id="tripayErrorText" class="small mt-1"></div>
        </div>
        <button type="button" id="tripayRetryBtn" class="tt-btn tt-btn--secondary tt-btn--sm">
          <i class="bx bx-refresh" aria-hidden="true"></i>
          <span>Coba Lagi</span>
        </button>
      </div>

      <!-- Loading Skeleton State -->
      <div id="tripayLoadingBox" class="tt-loading-wrap" role="status" aria-live="polite">
        <div class="tt-subtext mb-2">Memuat daftar transaksi dari API Tripay...</div>
        @for ($s = 0; $s < 5; $s++)
          <div class="tt-skeleton-row" aria-hidden="true">
            <div class="tt-skeleton-bar"></div>
            <div class="tt-skeleton-bar"></div>
            <div class="tt-skeleton-bar"></div>
            <div class="tt-skeleton-bar"></div>
            <div class="tt-skeleton-bar"></div>
            <div class="tt-skeleton-bar"></div>
            <div class="tt-skeleton-bar"></div>
            <div class="tt-skeleton-bar"></div>
          </div>
        @endfor
      </div>

      <!-- Responsive Table -->
      <div id="tripayTableWrapper" tabindex="0" role="region" aria-labelledby="tripayTableCaption" class="tt-table-wrapper d-none">
        <table id="tripayTransactionsTable" class="tt-table">
          <caption id="tripayTableCaption" class="visually-hidden">
            Daftar transaksi Tripay dan status rekonsiliasi NBilling
          </caption>
          <thead>
            <tr>
              <th scope="col">Reference &amp; Merchant Ref</th>
              <th scope="col">Pelanggan</th>
              <th scope="col">Channel</th>
              <th scope="col" class="tt-align-end">Nominal &amp; Fee</th>
              <th scope="col">Waktu</th>
              <th scope="col">Status Tripay</th>
              <th scope="col">Status NBilling</th>
              <th scope="col" class="tt-align-center">Aksi</th>
            </tr>
          </thead>
          <tbody id="tripayTableBody"></tbody>
        </table>
      </div>

      <!-- Empty State -->
      <div id="tripayEmptyBox" class="tt-state-box d-none">
        <div class="tt-state-icon" aria-hidden="true">
          <i class="bx bx-receipt"></i>
        </div>
        <h2 class="h6 fw-bold text-dark mb-1">Tidak ada transaksi Tripay ditemukan</h2>
        <p class="tt-subtext mb-3">Ubah filter status, channel, atau nomor referensi lalu coba kembali.</p>
        <button type="button" id="tripayEmptyResetBtn" class="tt-btn tt-btn--secondary tt-btn--sm">
          Reset Filter
        </button>
      </div>

      <!-- Pagination Footer -->
      <div id="tripayPaginationContainer" class="tt-pagination-bar d-none"></div>
    </section>
  </div>

  <!-- Accessible Toast Container -->
  <div id="tripayToastContainer" class="tt-toast-container" aria-live="polite" aria-atomic="true"></div>
@endsection

@section('page-script')
  <script>
    (function initStandaloneTripayPage() {
      const TRIPAY_LIST_URL = @json(route('pembayaran.tripay-transactions'));
      const TRIPAY_SYNC_URL = @json(route('pembayaran.tripay-sync'));
      const CSRF_TOKEN = @json(csrf_token());

      const workspace = document.getElementById('tripayWorkspace');
      const filterForm = document.getElementById('tripayFilterForm');
      const statusInput = document.getElementById('tripayStatusFilter');
      const statusPills = Array.from(document.querySelectorAll('.js-status-pill'));
      const methodFilter = document.getElementById('tripayMethodFilter');
      const referenceInput = document.getElementById('tripayReferenceInput');
      const merchantRefInput = document.getElementById('tripayMerchantRefInput');
      const sortSelect = document.getElementById('tripaySortSelect');
      const perPageSelect = document.getElementById('tripayPerPage');
      const resetBtn = document.getElementById('tripayResetBtn');
      const emptyResetBtn = document.getElementById('tripayEmptyResetBtn');
      const forceRefreshBtn = document.getElementById('tripayForceRefreshBtn');
      const retryBtn = document.getElementById('tripayRetryBtn');
      const lastUpdatedEl = document.getElementById('tripayLastUpdated');

      const sumTotal = document.getElementById('tripaySumTotal');
      const sumPaid = document.getElementById('tripaySumPaid');
      const sumSynced = document.getElementById('tripaySumSynced');
      const sumMissing = document.getElementById('tripaySumMissing');
      const sumAmount = document.getElementById('tripaySumAmount');
      const missingCard = document.getElementById('tripayMissingCard');
      const mismatchBadge = document.getElementById('tripayMismatchBadge');
      const mismatchText = document.getElementById('tripayMismatchText');

      const errorBox = document.getElementById('tripayErrorBox');
      const errorText = document.getElementById('tripayErrorText');
      const loadingBox = document.getElementById('tripayLoadingBox');
      const tableWrapper = document.getElementById('tripayTableWrapper');
      const tableBody = document.getElementById('tripayTableBody');
      const emptyBox = document.getElementById('tripayEmptyBox');
      const paginationContainer = document.getElementById('tripayPaginationContainer');
      const toastContainer = document.getElementById('tripayToastContainer');

      let currentPage = 1;
      let activeAbortController = null;

      function escapeHtml(value) {
        if (value === null || value === undefined) return '';
        return String(value)
          .replace(/&/g, '&amp;')
          .replace(/</g, '&lt;')
          .replace(/>/g, '&gt;')
          .replace(/"/g, '&quot;')
          .replace(/'/g, '&#39;');
      }

      function formatNumber(value) {
        const num = Number(value || 0);
        return new Intl.NumberFormat('id-ID').format(Number.isFinite(num) ? Math.round(num) : 0);
      }

      async function parseJsonSafe(response) {
        const text = await response.text();
        if (!text) return null;
        try {
          return JSON.parse(text);
        } catch (_) {
          return null;
        }
      }

      function showToast(message, type) {
        if (!toastContainer) return;
        const variant = type === 'error' ? 'error' : (type === 'success' ? 'success' : 'info');
        const icon = variant === 'error'
          ? 'bx-error-circle text-danger'
          : (variant === 'success' ? 'bx-check-circle text-success' : 'bx-info-circle text-primary');

        const el = document.createElement('div');
        el.className = `tt-toast tt-toast--${variant}`;
        el.setAttribute('role', variant === 'error' ? 'alert' : 'status');
        el.innerHTML = `<i class="bx ${icon} fs-5" aria-hidden="true"></i><span>${escapeHtml(message)}</span>`;
        toastContainer.appendChild(el);

        window.setTimeout(function () {
          el.remove();
        }, 4200);
      }

      function setViewState(state, errorMessage) {
        if (loadingBox) loadingBox.classList.toggle('d-none', state !== 'loading');
        if (errorBox) errorBox.classList.toggle('d-none', state !== 'error');
        if (emptyBox) emptyBox.classList.toggle('d-none', state !== 'empty');
        if (tableWrapper) tableWrapper.classList.toggle('d-none', state !== 'data');
        if (paginationContainer && state !== 'data') paginationContainer.classList.add('d-none');

        if (state === 'error' && errorText) {
          errorText.textContent = errorMessage || 'Terjadi kesalahan saat menghubungi API Tripay.';
        }
      }

      function setActiveStatusPill(statusValue) {
        const normalized = String(statusValue || '').toUpperCase();
        if (statusInput) statusInput.value = normalized;
        statusPills.forEach(function (pill) {
          const pillVal = String(pill.getAttribute('data-status') || '').toUpperCase();
          pill.setAttribute('aria-pressed', pillVal === normalized ? 'true' : 'false');
        });
      }

      function updateSummary(summary) {
        if (!summary) return;
        const total = Number(summary.total_shown || 0);
        const paid = Number(summary.paid_count || 0);
        const synced = Number(summary.synced_count || 0);
        const missing = Number(summary.missing_local_count || 0);
        const mismatch = Number(summary.mismatch_count || 0);
        const netAmount = Number(summary.paid_amount_received || 0);

        if (sumTotal) sumTotal.textContent = formatNumber(total);
        if (sumPaid) sumPaid.textContent = formatNumber(paid);
        if (sumSynced) sumSynced.textContent = formatNumber(synced);
        if (sumMissing) {
          sumMissing.textContent = formatNumber(missing);
          sumMissing.classList.toggle('tt-kpi-value--danger', missing > 0);
        }
        if (missingCard) missingCard.classList.toggle('tt-kpi-card--alert', missing > 0);
        if (sumAmount) sumAmount.textContent = 'Rp ' + formatNumber(netAmount);

        if (mismatchBadge && mismatchText) {
          if (mismatch > 0) {
            mismatchText.textContent = `${formatNumber(mismatch)} transaksi selisih nominal`;
            mismatchBadge.classList.remove('d-none');
          } else {
            mismatchBadge.classList.add('d-none');
          }
        }
      }

      function renderTripayStatusBadge(status) {
        const s = String(status || 'UNKNOWN').toUpperCase();
        if (s === 'PAID') {
          return '<span class="tt-badge tt-badge--success"><i class="bx bx-check-circle" aria-hidden="true"></i>PAID</span>';
        }
        if (s === 'UNPAID') {
          return '<span class="tt-badge tt-badge--warn"><i class="bx bx-time-five" aria-hidden="true"></i>UNPAID</span>';
        }
        if (s === 'EXPIRED') {
          return '<span class="tt-badge tt-badge--neutral"><i class="bx bx-calendar-x" aria-hidden="true"></i>EXPIRED</span>';
        }
        if (s === 'FAILED') {
          return '<span class="tt-badge tt-badge--danger"><i class="bx bx-x-circle" aria-hidden="true"></i>FAILED</span>';
        }
        return `<span class="tt-badge tt-badge--info">${escapeHtml(s)}</span>`;
      }

      function renderSyncStatusBadge(tx) {
        switch (tx.sync_status) {
          case 'synced':
            return '<span class="tt-badge tt-badge--success"><i class="bx bx-check-double" aria-hidden="true"></i>Tersinkron</span>';
          case 'missing_local':
            return '<span class="tt-badge tt-badge--danger"><i class="bx bx-error-circle" aria-hidden="true"></i>Belum Masuk NBilling</span>';
          case 'amount_mismatch':
            return '<span class="tt-badge tt-badge--warn"><i class="bx bx-error" aria-hidden="true"></i>Nominal Selisih</span>' +
              (tx.local_payment ? `<div class="tt-subtext tt-tabular">Lokal: Rp ${formatNumber(tx.local_payment.jumlah_bayar)}</div>` : '');
          case 'invoice_not_found':
            return '<span class="tt-badge tt-badge--neutral">Invoice Lokal Tidak Ditemukan</span>';
          default:
            return '<span class="tt-subtext">Menunggu Lunas</span>';
        }
      }

      function renderActionCell(tx) {
        if (tx.can_sync && tx.reference) {
          const safeRef = escapeHtml(tx.reference);
          const safeCust = escapeHtml(tx.local_invoice?.customer_name || tx.customer_name || '-');
          const safeMethod = escapeHtml(tx.payment_name || tx.payment_method || 'Tripay');
          const safeNet = escapeHtml(String(tx.amount_received || 0));
          return `
            <button type="button" class="tt-btn tt-btn--primary tt-btn--sm js-sync-tripay-btn"
              data-reference="${safeRef}"
              data-customer="${safeCust}"
              data-method="${safeMethod}"
              data-amount="${safeNet}">
              <i class="bx bx-sync" aria-hidden="true"></i>
              <span>Sinkronkan</span>
            </button>
          `;
        }

        if (tx.status === 'UNPAID' && tx.checkout_url && /^https:\/\//i.test(tx.checkout_url)) {
          return `
            <a href="${escapeHtml(tx.checkout_url)}" target="_blank" rel="noopener noreferrer"
              class="tt-btn tt-btn--secondary tt-btn--sm">
              <i class="bx bx-link-external" aria-hidden="true"></i>
              <span>Link Bayar</span>
            </a>
          `;
        }

        return '<span class="tt-subtext">-</span>';
      }

      function renderInvoiceDetailPanel(tx) {
        if (tx.is_bundle && tx.bundle_info) {
          const b = tx.bundle_info;
          const memberListHtml = (b.invoices || []).map(function (inv) {
            const isPaidMember = Number(inv.status_id) === 8;
            return `
              <div class="tt-breakdown-row">
                <span>#${escapeHtml(inv.id)} &middot; ${escapeHtml(inv.periode_label)} (${escapeHtml(inv.paket_name)})</span>
                <span class="d-inline-flex align-items-center gap-2">
                  <span class="tt-badge ${isPaidMember ? 'tt-badge--success' : 'tt-badge--warn'}">${escapeHtml(inv.status_name)}</span>
                  <span class="fw-bold">Rp ${formatNumber(inv.net_tagihan || 0)}</span>
                </span>
              </div>
            `;
          }).join('');

          const orderItemsBundle = Array.isArray(tx.order_items) ? tx.order_items : [];
          const orderItemsBundleHtml = orderItemsBundle.map(function (item) {
            const name = escapeHtml(item.name || item.sku || 'Item');
            const qty = Number(item.quantity || 1);
            const subtotal = Number(item.subtotal ?? (Number(item.price || 0) * qty));
            return `
              <div class="tt-breakdown-row">
                <span>${name} &times; ${formatNumber(qty)}</span>
                <span>Rp ${formatNumber(subtotal)}</span>
              </div>
            `;
          }).join('');

          return `
            <div class="tt-detail-panel">
              <div class="tt-detail-grid">
                <div class="tt-detail-card">
                  <div class="tt-detail-card-head">
                    <span class="tt-detail-card-title">
                      <i class="bx bx-layer" aria-hidden="true"></i>
                      <span>Rincian Gabungan (${formatNumber(b.invoice_count || 0)} Invoice)</span>
                    </span>
                    <span class="tt-badge tt-badge--info tt-mono">#BND-${escapeHtml(b.id)}</span>
                  </div>
                  <div class="tt-kv-grid">
                    <div class="tt-kv-item">
                      <span class="tt-kv-label">Pelanggan</span>
                      <span class="tt-kv-value">${escapeHtml(b.customer_name || '-')}</span>
                    </div>
                    <div class="tt-kv-item">
                      <span class="tt-kv-label">No. HP</span>
                      <span class="tt-kv-value tt-tabular">${escapeHtml(b.customer_phone || '-')}</span>
                    </div>
                    <div class="tt-kv-item tt-kv-item--full">
                      <span class="tt-kv-label">ODP</span>
                      <span class="tt-kv-value">${escapeHtml(b.customer_odp || '-')}</span>
                    </div>
                  </div>
                  <div class="tt-breakdown-box tt-tabular">
                    ${memberListHtml}
                    <div class="tt-breakdown-row tt-breakdown-row--total">
                      <span>Total Tagihan Gabungan</span>
                      <span>Rp ${formatNumber(b.total_expected || 0)}</span>
                    </div>
                  </div>
                </div>
                <div class="tt-detail-card">
                  <div class="tt-detail-card-head">
                    <span class="tt-detail-card-title">
                      <i class="bx bx-receipt" aria-hidden="true"></i>
                      <span>Rincian Transaksi Tripay</span>
                    </span>
                    ${renderSyncStatusBadge(tx)}
                  </div>
                  <div class="tt-breakdown-box tt-tabular">
                    ${orderItemsBundleHtml}
                    <div class="tt-breakdown-row">
                      <span>Total Dibayar Pelanggan (Gross)</span>
                      <span>Rp ${formatNumber(tx.amount || 0)}</span>
                    </div>
                    <div class="tt-breakdown-row">
                      <span>Fee Merchant / Fee Customer</span>
                      <span>Rp ${formatNumber(tx.fee_merchant || 0)} / Rp ${formatNumber(tx.fee_customer || 0)}</span>
                    </div>
                    <div class="tt-breakdown-row tt-breakdown-row--total">
                      <span>Dana Bersih Diterima Merchant</span>
                      <span>Rp ${formatNumber(tx.amount_received || 0)}</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          `;
        }

        const inv = tx.local_invoice;
        const pay = tx.local_payment;

        let invoiceCardBody = '';
        let invoiceBadges = '';

        if (inv) {
          const isPaidInv = Number(inv.status_id) === 8;
          invoiceBadges = `
            <div class="d-flex flex-wrap align-items-center gap-1">
              <span class="tt-badge tt-badge--neutral tt-mono">#${escapeHtml(inv.id)}</span>
              <span class="tt-badge ${isPaidInv ? 'tt-badge--success' : 'tt-badge--warn'}">${escapeHtml(inv.status_name || (isPaidInv ? 'Sudah Bayar' : 'Belum Bayar'))}</span>
              ${inv.customer_trashed ? '<span class="tt-badge tt-badge--danger">Deaktivasi</span>' : ''}
            </div>
          `;

          const identityText = inv.customer_no_identitas
            ? ` <span class="tt-subtext tt-mono">(${escapeHtml(inv.customer_no_identitas)})</span>`
            : '';

          invoiceCardBody = `
            <div class="tt-kv-grid">
              <div class="tt-kv-item">
                <span class="tt-kv-label">Pelanggan</span>
                <span class="tt-kv-value">${escapeHtml(inv.customer_name || '-')}${identityText}</span>
              </div>
              <div class="tt-kv-item">
                <span class="tt-kv-label">Paket Layanan</span>
                <span class="tt-kv-value">${escapeHtml(inv.paket_name || '-')}</span>
              </div>
              <div class="tt-kv-item">
                <span class="tt-kv-label">Jatuh Tempo</span>
                <span class="tt-kv-value tt-tabular">${escapeHtml(inv.jatuh_tempo_formatted || '-')}</span>
              </div>
              <div class="tt-kv-item">
                <span class="tt-kv-label">Tanggal Blokir</span>
                <span class="tt-kv-value tt-tabular">${escapeHtml(inv.tanggal_blokir || '-')}</span>
              </div>
              <div class="tt-kv-item">
                <span class="tt-kv-label">No. HP</span>
                <span class="tt-kv-value tt-tabular">${escapeHtml(inv.customer_phone || '-')}</span>
              </div>
              <div class="tt-kv-item">
                <span class="tt-kv-label">Metode di Invoice</span>
                <span class="tt-kv-value">${escapeHtml(inv.metode_bayar || '-')}</span>
              </div>
              <div class="tt-kv-item tt-kv-item--full">
                <span class="tt-kv-label">ODP</span>
                <span class="tt-kv-value">${escapeHtml(inv.customer_odp || '-')}</span>
              </div>
              ${inv.customer_address ? `
                <div class="tt-kv-item tt-kv-item--full">
                  <span class="tt-kv-label">Alamat</span>
                  <span class="tt-kv-value">${escapeHtml(inv.customer_address)}</span>
                </div>
              ` : ''}
            </div>
            <div class="tt-breakdown-box tt-tabular">
              <div class="tt-breakdown-row">
                <span>Tagihan Pokok</span>
                <span>Rp ${formatNumber(inv.tagihan || 0)}</span>
              </div>
              <div class="tt-breakdown-row">
                <span>Biaya Tambahan</span>
                <span>Rp ${formatNumber(inv.tambahan || 0)}</span>
              </div>
              <div class="tt-breakdown-row">
                <span>Tunggakan</span>
                <span>Rp ${formatNumber(inv.tunggakan || 0)}</span>
              </div>
              <div class="tt-breakdown-row">
                <span>Potongan Saldo</span>
                <span>- Rp ${formatNumber(inv.saldo || 0)}</span>
              </div>
              <div class="tt-breakdown-row tt-breakdown-row--total">
                <span>Total Tagihan Invoice</span>
                <span>Rp ${formatNumber(inv.total_tagihan || 0)}</span>
              </div>
            </div>
          `;
        } else {
          invoiceBadges = '<span class="tt-badge tt-badge--neutral">Tidak Terhubung</span>';
          invoiceCardBody = `
            <div class="tt-detail-empty">
              Tidak ditemukan invoice lokal di NBilling yang cocok dengan reference <span class="tt-mono">${escapeHtml(tx.reference || '-')}</span> atau merchant ref <span class="tt-mono">${escapeHtml(tx.merchant_ref || '-')}</span>.
            </div>
          `;
        }

        let localPaymentHtml = '';
        if (pay) {
          localPaymentHtml = `
            <div class="tt-kv-grid">
              <div class="tt-kv-item">
                <span class="tt-kv-label">ID Pembayaran</span>
                <span class="tt-kv-value tt-mono">#${escapeHtml(pay.id)}</span>
              </div>
              <div class="tt-kv-item">
                <span class="tt-kv-label">Nominal Tercatat</span>
                <span class="tt-kv-value tt-tabular">Rp ${formatNumber(pay.jumlah_bayar || 0)}</span>
              </div>
              <div class="tt-kv-item">
                <span class="tt-kv-label">Tanggal Bayar</span>
                <span class="tt-kv-value tt-tabular">${escapeHtml(pay.tanggal_bayar || '-')}</span>
              </div>
              <div class="tt-kv-item">
                <span class="tt-kv-label">Metode &amp; Tipe</span>
                <span class="tt-kv-value">${escapeHtml(pay.metode_bayar || '-')}${pay.tipe_pembayaran ? ' (' + escapeHtml(pay.tipe_pembayaran) + ')' : ''}</span>
              </div>
              ${pay.keterangan ? `
                <div class="tt-kv-item tt-kv-item--full">
                  <span class="tt-kv-label">Keterangan</span>
                  <span class="tt-kv-value">${escapeHtml(pay.keterangan)}</span>
                </div>
              ` : ''}
            </div>
          `;
        } else {
          localPaymentHtml = `
            <div class="tt-detail-empty">
              Belum tercatat pada tabel Pembayaran NBilling.
            </div>
          `;
        }

        const orderItems = Array.isArray(tx.order_items) ? tx.order_items : [];
        let orderItemsHtml = '';
        if (orderItems.length > 0) {
          orderItemsHtml = orderItems.map(function (item) {
            const name = escapeHtml(item.name || item.sku || 'Item');
            const qty = Number(item.quantity || 1);
            const subtotal = Number(item.subtotal ?? (Number(item.price || 0) * qty));
            return `
              <div class="tt-breakdown-row">
                <span>${name} &times; ${formatNumber(qty)}</span>
                <span>Rp ${formatNumber(subtotal)}</span>
              </div>
            `;
          }).join('');
        }

        const tripayContact = [tx.customer_phone, tx.customer_email].filter(Boolean).map(escapeHtml).join(' &middot; ');

        return `
          <div class="tt-detail-panel">
            <div class="tt-detail-grid">
              <div class="tt-detail-card">
                <div class="tt-detail-card-head">
                  <span class="tt-detail-card-title">
                    <i class="bx bx-file" aria-hidden="true"></i>
                    <span>Informasi Invoice NBilling</span>
                  </span>
                  ${invoiceBadges}
                </div>
                ${invoiceCardBody}
              </div>

              <div class="tt-detail-card">
                <div class="tt-detail-card-head">
                  <span class="tt-detail-card-title">
                    <i class="bx bx-receipt" aria-hidden="true"></i>
                    <span>Pembayaran Lokal &amp; Rincian Tripay</span>
                  </span>
                  ${renderSyncStatusBadge(tx)}
                </div>
                ${localPaymentHtml}
                <hr class="tt-detail-divider">
                <div class="tt-kv-grid">
                  ${tx.pay_code ? `
                    <div class="tt-kv-item">
                      <span class="tt-kv-label">Kode Bayar / VA</span>
                      <span class="tt-kv-value tt-mono">${escapeHtml(tx.pay_code)}</span>
                    </div>
                  ` : ''}
                  ${tripayContact ? `
                    <div class="tt-kv-item ${tx.pay_code ? '' : 'tt-kv-item--full'}">
                      <span class="tt-kv-label">Kontak di Tripay</span>
                      <span class="tt-kv-value">${tripayContact}</span>
                    </div>
                  ` : ''}
                </div>
                <div class="tt-breakdown-box tt-tabular">
                  ${orderItemsHtml}
                  <div class="tt-breakdown-row">
                    <span>Total Dibayar Pelanggan (Gross)</span>
                    <span>Rp ${formatNumber(tx.amount || 0)}</span>
                  </div>
                  <div class="tt-breakdown-row">
                    <span>Fee Merchant / Fee Customer</span>
                    <span>Rp ${formatNumber(tx.fee_merchant || 0)} / Rp ${formatNumber(tx.fee_customer || 0)}</span>
                  </div>
                  <div class="tt-breakdown-row tt-breakdown-row--total">
                    <span>Dana Bersih Diterima Merchant</span>
                    <span>Rp ${formatNumber(tx.amount_received || 0)}</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        `;
      }

      function renderRows(rows) {
        if (!tableBody) return;
        let html = '';

        rows.forEach(function (tx, idx) {
          const safeRef = escapeHtml(tx.reference || '-');
          const safeMRef = escapeHtml(tx.merchant_ref || '-');
          const detailRowId = `tt-detail-${idx}`;
          const copyBtn = tx.reference
            ? `<button type="button" class="tt-copy-btn js-copy-ref" data-ref="${safeRef}" title="Salin reference ${safeRef}" aria-label="Salin reference ${safeRef}"><i class="bx bx-copy" aria-hidden="true"></i></button>`
            : '';

          const localInfo = tx.is_bundle && tx.bundle_info
            ? `<div class="tt-local-link-text">Gabungan (${formatNumber(tx.bundle_info.invoice_count || 0)} Invoice): ${escapeHtml(tx.bundle_info.customer_name)}</div>`
            : (tx.local_invoice
              ? `<div class="tt-local-link-text">NBilling: ${escapeHtml(tx.local_invoice.customer_name)} (${escapeHtml(tx.local_invoice.paket_name)})</div>`
              : '<div class="tt-subtext">Belum terhubung invoice lokal</div>');

          const timeHtml = tx.paid_at
            ? `<div class="fw-semibold tt-tabular">Bayar: ${escapeHtml(tx.paid_at)}</div><div class="tt-subtext tt-tabular">Buat: ${escapeHtml(tx.created_at || '-')}</div>`
            : `<div class="tt-tabular">Buat: ${escapeHtml(tx.created_at || '-')}</div>` +
              (tx.expired_at ? `<div class="tt-subtext tt-tabular">Exp: ${escapeHtml(tx.expired_at)}</div>` : '');

          html += `
            <tr class="tt-main-row ${tx.sync_status === 'missing_local' ? 'tt-row-missing' : ''}">
              <th scope="row">
                <div class="tt-ref-wrap">
                  <button type="button"
                    class="tt-expand-btn js-toggle-invoice"
                    aria-expanded="false"
                    aria-controls="${detailRowId}"
                    title="Lihat informasi invoice"
                    aria-label="Lihat informasi invoice ${safeRef}">
                    <i class="bx bx-chevron-right tt-expand-icon" aria-hidden="true"></i>
                  </button>
                  <div class="min-w-0">
                    <div class="tt-ref-line">
                      <span class="tt-ref-code tt-mono">${safeRef}</span>
                      ${copyBtn}
                    </div>
                    <div class="tt-subtext tt-mono">${safeMRef}</div>
                  </div>
                </div>
              </th>
              <td>
                <div>
                  <div class="fw-semibold">${escapeHtml(tx.customer_name || '-')}</div>
                  ${localInfo}
                </div>
              </td>
              <td>
                <span class="tt-channel-pill">
                  <i class="bx bx-credit-card" aria-hidden="true"></i>
                  <span>${escapeHtml(tx.payment_name || tx.payment_method || '-')}</span>
                </span>
              </td>
              <td class="tt-cell-end tt-tabular">
                <div>
                  <div class="fw-bold">Rp ${formatNumber(tx.amount_received || 0)}</div>
                  <div class="tt-subtext">Total: Rp ${formatNumber(tx.amount || 0)} &middot; Fee: Rp ${formatNumber(tx.total_fee || 0)}</div>
                </div>
              </td>
              <td><div>${timeHtml}</div></td>
              <td>${renderTripayStatusBadge(tx.status)}</td>
              <td><div>${renderSyncStatusBadge(tx)}</div></td>
              <td class="tt-cell-center">${renderActionCell(tx)}</td>
            </tr>
            <tr id="${detailRowId}" class="tt-detail-row" hidden>
              <td colspan="8" class="tt-detail-cell">${renderInvoiceDetailPanel(tx)}</td>
            </tr>
          `;
        });

        tableBody.innerHTML = html;
      }

      function renderPagination(pagination) {
        if (!paginationContainer) return;
        if (!pagination || !pagination.last_page || pagination.last_page <= 1) {
          if (pagination && pagination.total_records !== undefined) {
            paginationContainer.innerHTML = `<div class="tt-tabular">Menampilkan ${formatNumber(pagination.total_records)} transaksi dari Tripay</div>`;
            paginationContainer.classList.remove('d-none');
          } else {
            paginationContainer.classList.add('d-none');
          }
          return;
        }

        const current = Number(pagination.current_page || 1);
        const last = Number(pagination.last_page || 1);
        const total = Number(pagination.total_records || 0);
        const from = pagination.offset?.from ?? 0;
        const to = pagination.offset?.to ?? 0;

        let itemsHtml = '';
        itemsHtml += `<li><button type="button" class="tt-page-btn js-tripay-page" data-page="${current - 1}" ${current <= 1 ? 'disabled' : ''}>‹ Prev</button></li>`;

        const start = Math.max(1, current - 2);
        const end = Math.min(last, current + 2);
        if (start > 1) {
          itemsHtml += `<li><button type="button" class="tt-page-btn js-tripay-page" data-page="1">1</button></li>`;
          if (start > 2) itemsHtml += '<li class="tt-page-ellipsis" aria-hidden="true">...</li>';
        }

        for (let p = start; p <= end; p++) {
          if (p === current) {
            itemsHtml += `<li><button type="button" class="tt-page-btn is-active" aria-current="page" disabled>${p}</button></li>`;
          } else {
            itemsHtml += `<li><button type="button" class="tt-page-btn js-tripay-page" data-page="${p}">${p}</button></li>`;
          }
        }

        if (end < last) {
          if (end < last - 1) itemsHtml += '<li class="tt-page-ellipsis" aria-hidden="true">...</li>';
          itemsHtml += `<li><button type="button" class="tt-page-btn js-tripay-page" data-page="${last}">${last}</button></li>`;
        }

        itemsHtml += `<li><button type="button" class="tt-page-btn js-tripay-page" data-page="${current + 1}" ${current >= last ? 'disabled' : ''}>Next ›</button></li>`;

        paginationContainer.innerHTML = `
          <div class="tt-tabular">
            Menampilkan <strong>${formatNumber(from)}</strong> sampai <strong>${formatNumber(to)}</strong> dari <strong>${formatNumber(total)}</strong> transaksi Tripay
          </div>
          <nav aria-label="Navigasi halaman transaksi Tripay">
            <ul class="tt-page-list">${itemsHtml}</ul>
          </nav>
        `;
        paginationContainer.classList.remove('d-none');
      }

      function markUpdatedTimestamp() {
        if (!lastUpdatedEl) return;
        const now = new Date();
        const hh = String(now.getHours()).padStart(2, '0');
        const mm = String(now.getMinutes()).padStart(2, '0');
        const ss = String(now.getSeconds()).padStart(2, '0');
        lastUpdatedEl.textContent = `Diperbarui ${hh}:${mm}:${ss}`;
        lastUpdatedEl.classList.remove('d-none');
      }

      async function loadTransactions(page, forceRefresh) {
        if (activeAbortController) {
          activeAbortController.abort();
        }
        activeAbortController = new AbortController();
        const controller = activeAbortController;

        currentPage = page || 1;
        if (workspace) workspace.setAttribute('aria-busy', 'true');
        if (forceRefreshBtn) forceRefreshBtn.disabled = true;
        setViewState('loading');

        const params = new URLSearchParams();
        params.set('page', String(currentPage));
        params.set('per_page', perPageSelect ? perPageSelect.value : '25');
        params.set('sort', sortSelect ? sortSelect.value : 'desc');

        if (statusInput && statusInput.value) params.set('status', statusInput.value);
        if (methodFilter && methodFilter.value) params.set('method', methodFilter.value);
        if (referenceInput && referenceInput.value.trim()) params.set('reference', referenceInput.value.trim());
        if (merchantRefInput && merchantRefInput.value.trim()) params.set('merchant_ref', merchantRefInput.value.trim());
        if (forceRefresh) params.set('force_refresh', '1');

        try {
          const response = await fetch(`${TRIPAY_LIST_URL}?${params.toString()}`, {
            method: 'GET',
            headers: {
              'X-Requested-With': 'XMLHttpRequest',
              'Accept': 'application/json',
            },
            signal: controller.signal,
          });
          const payload = await parseJsonSafe(response);

          if (controller !== activeAbortController) return;

          if (!response.ok || !payload || !payload.success) {
            const fallback = response.status === 419
              ? 'Sesi Anda telah berakhir. Silakan muat ulang halaman.'
              : `HTTP ${response.status}`;
            setViewState('error', (payload && payload.message) || fallback);
            return;
          }

          updateSummary(payload.summary);
          markUpdatedTimestamp();

          const rows = Array.isArray(payload.data) ? payload.data : [];
          if (rows.length === 0) {
            setViewState('empty');
            return;
          }

          renderRows(rows);
          renderPagination(payload.pagination);
          setViewState('data');
        } catch (err) {
          if (err && err.name === 'AbortError') return;
          setViewState('error', (err && err.message) || 'Gagal terhubung ke server.');
        } finally {
          if (controller === activeAbortController) {
            activeAbortController = null;
            if (workspace) workspace.setAttribute('aria-busy', 'false');
            if (forceRefreshBtn) forceRefreshBtn.disabled = false;
          }
        }
      }

      async function handleSyncClick(buttonEl) {
        const reference = buttonEl.getAttribute('data-reference') || '';
        const customer = buttonEl.getAttribute('data-customer') || '-';
        const method = buttonEl.getAttribute('data-method') || 'Tripay';
        const amount = Number(buttonEl.getAttribute('data-amount') || 0);

        if (!reference) return;

        let confirmed = false;
        if (typeof Swal !== 'undefined') {
          const modalRes = await Swal.fire({
            title: 'Sinkronkan Transaksi Tripay?',
            icon: 'question',
            html: `
              <div class="text-start small">
                <p class="mb-2">Sistem akan memverifikasi ulang status <strong>PAID</strong> langsung ke Tripay lalu mencatat pembayaran dan kas di NBilling (<strong>tanpa mengirim notifikasi WhatsApp</strong>).</p>
                <div class="p-2 rounded bg-light border">
                  <div><strong>Reference:</strong> <span class="tt-mono">${escapeHtml(reference)}</span></div>
                  <div><strong>Pelanggan:</strong> ${escapeHtml(customer)}</div>
                  <div><strong>Channel:</strong> ${escapeHtml(method)}</div>
                  <div><strong>Nominal Bersih:</strong> Rp ${formatNumber(amount)}</div>
                </div>
              </div>
            `,
            showCancelButton: true,
            confirmButtonColor: '#4338ca',
            confirmButtonText: 'Ya, Sinkronkan',
            cancelButtonText: 'Batal',
          });
          confirmed = modalRes.isConfirmed;
        } else {
          confirmed = window.confirm(`Sinkronkan transaksi ${reference} (${customer}, Rp ${formatNumber(amount)}) ke NBilling tanpa mengirim WhatsApp?`);
        }

        if (!confirmed) return;

        const originalHtml = buttonEl.innerHTML;
        buttonEl.disabled = true;
        buttonEl.textContent = 'Menyinkronkan...';

        try {
          const response = await fetch(TRIPAY_SYNC_URL, {
            method: 'POST',
            headers: {
              'X-Requested-With': 'XMLHttpRequest',
              'Accept': 'application/json',
              'Content-Type': 'application/json',
              'X-CSRF-TOKEN': CSRF_TOKEN,
            },
            body: JSON.stringify({ reference: reference }),
          });
          const payload = await parseJsonSafe(response);

          if (!response.ok || !payload || !payload.success) {
            const fallback = response.status === 419
              ? 'Sesi Anda telah berakhir. Silakan muat ulang halaman.'
              : 'Sinkronisasi gagal.';
            showToast((payload && payload.message) || fallback, 'error');
            buttonEl.disabled = false;
            buttonEl.innerHTML = originalHtml;
            return;
          }

          showToast(payload.message || 'Transaksi berhasil disinkronkan.', 'success');
          await loadTransactions(currentPage, true);
        } catch (_) {
          showToast('Terjadi kesalahan jaringan saat sinkronisasi.', 'error');
          buttonEl.disabled = false;
          buttonEl.innerHTML = originalHtml;
        }
      }

      function resetAllFilters() {
        setActiveStatusPill('');
        if (methodFilter) methodFilter.value = '';
        if (referenceInput) referenceInput.value = '';
        if (merchantRefInput) merchantRefInput.value = '';
        if (sortSelect) sortSelect.value = 'desc';
        if (perPageSelect) perPageSelect.value = '25';
        loadTransactions(1, false);
      }

      statusPills.forEach(function (pill) {
        pill.addEventListener('click', function () {
          setActiveStatusPill(this.getAttribute('data-status') || '');
          loadTransactions(1, false);
        });
      });

      if (filterForm) {
        filterForm.addEventListener('submit', function (event) {
          event.preventDefault();
          loadTransactions(1, false);
        });
      }

      if (methodFilter) methodFilter.addEventListener('change', function () { loadTransactions(1, false); });
      if (sortSelect) sortSelect.addEventListener('change', function () { loadTransactions(1, false); });
      if (perPageSelect) perPageSelect.addEventListener('change', function () { loadTransactions(1, false); });
      if (resetBtn) resetBtn.addEventListener('click', resetAllFilters);
      if (emptyResetBtn) emptyResetBtn.addEventListener('click', resetAllFilters);
      if (forceRefreshBtn) forceRefreshBtn.addEventListener('click', function () { loadTransactions(currentPage, true); });
      if (retryBtn) retryBtn.addEventListener('click', function () { loadTransactions(currentPage, true); });

      document.addEventListener('click', function (event) {
        const toggleBtn = event.target.closest('.js-toggle-invoice');
        if (toggleBtn) {
          const targetId = toggleBtn.getAttribute('aria-controls');
          const detailRow = targetId ? document.getElementById(targetId) : null;
          if (detailRow) {
            const willExpand = detailRow.hidden;
            detailRow.hidden = !willExpand;
            toggleBtn.setAttribute('aria-expanded', willExpand ? 'true' : 'false');
            toggleBtn.setAttribute('title', willExpand ? 'Tutup informasi invoice' : 'Lihat informasi invoice');
          }
          return;
        }

        const pageBtn = event.target.closest('.js-tripay-page');
        if (pageBtn && !pageBtn.disabled) {
          const targetPage = parseInt(pageBtn.getAttribute('data-page') || '1', 10);
          loadTransactions(targetPage, false);
          return;
        }

        const syncBtn = event.target.closest('.js-sync-tripay-btn');
        if (syncBtn) {
          handleSyncClick(syncBtn);
          return;
        }

        const copyBtn = event.target.closest('.js-copy-ref');
        if (copyBtn) {
          const ref = copyBtn.getAttribute('data-ref') || '';
          if (ref && navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(ref).then(function () {
              showToast(`Reference ${ref} disalin.`, 'info');
            }).catch(function () {
              showToast('Gagal menyalin reference.', 'error');
            });
          }
        }
      });

      loadTransactions(1, false);
    })();
  </script>
@endsection
