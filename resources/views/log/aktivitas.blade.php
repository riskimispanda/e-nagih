@extends('layouts.contentNavbarLayout')

@section('title', 'Log Aktivitas Pengguna')

@section('page-style')
<style>
    /* Scope styles to .log-audit-page to avoid leaking into Sneat layout shell */
    .log-audit-page {
        --log-bg-surface: #ffffff;
        --log-bg-subtle: #f8fafc;
        --log-bg-muted: #f1f5f9;
        --log-border: #e2e8f0;
        --log-slate-header: #1e293b;
        --log-text-primary: #0f172a;
        --log-text-secondary: #475569;
        --log-accent: #2563eb;
        --log-accent-hover: #1d4ed8;
        --log-accent-soft: #eff6ff;
        --log-radius-card: 0.75rem;
        --log-radius-control: 0.5rem;
        color: var(--log-text-primary);
    }

    .log-audit-page a[href],
    .log-audit-page button:not(:disabled),
    .log-audit-page select:not(:disabled) {
        cursor: pointer;
    }

    .log-audit-page button:disabled,
    .log-audit-page select:disabled {
        cursor: not-allowed;
    }

    .log-audit-page :is(a, button, input, select):focus-visible {
        outline: 2px solid var(--log-accent);
        outline-offset: 2px;
    }

    .log-tabular {
        font-variant-numeric: tabular-nums;
    }

    /* Breadcrumb */
    .log-breadcrumb {
        padding: 0.25rem 0;
        margin-bottom: 1.25rem;
        font-size: 0.875rem;
    }

    .log-breadcrumb .breadcrumb-item a {
        color: var(--log-text-secondary);
        text-decoration: none;
        transition: color 150ms ease;
    }

    .log-breadcrumb .breadcrumb-item a:hover {
        color: var(--log-accent);
    }

    .log-breadcrumb .breadcrumb-item.active {
        color: var(--log-accent);
        font-weight: 600;
    }

    /* Card base */
    .log-card {
        background-color: var(--log-bg-surface);
        border: 1px solid var(--log-border);
        border-radius: var(--log-radius-card);
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
    }

    .log-card-subhead {
        padding: 1rem 1.25rem;
        border-bottom: 1px solid var(--log-border);
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 0.75rem;
        flex-wrap: wrap;
    }

    .log-card-title {
        font-size: 0.9375rem;
        font-weight: 600;
        color: var(--log-text-primary);
        margin: 0;
        line-height: 1.35;
    }

    .log-card-subtitle {
        font-size: 0.8125rem;
        color: var(--log-text-secondary);
        margin: 0.15rem 0 0;
    }

    .log-range-tag {
        font-size: 0.75rem;
        font-weight: 500;
        color: var(--log-text-secondary);
        background-color: var(--log-bg-muted);
        border: 1px solid var(--log-border);
        border-radius: 0.375rem;
        padding: 0.25rem 0.625rem;
        white-space: nowrap;
    }

    /* Pure CSS 7-Day Bar Chart */
    .log-chart-body {
        padding: 1.25rem;
    }

    .log-chart-bars {
        display: flex;
        align-items: flex-end;
        gap: 0.625rem;
        height: 148px;
        padding-top: 1.25rem;
        border-bottom: 1px solid var(--log-border);
        padding-bottom: 0.25rem;
    }

    .log-bar-col {
        flex: 1;
        min-width: 0;
        height: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: flex-end;
        gap: 0.375rem;
    }

    .log-bar-val {
        font-size: 0.75rem;
        font-weight: 600;
        color: var(--log-text-primary);
        line-height: 1;
    }

    .log-bar-val.is-zero {
        color: var(--log-text-secondary);
        font-weight: 500;
    }

    .log-bar-fill {
        width: 100%;
        max-width: 42px;
        border-radius: 0.375rem 0.375rem 0 0;
        background-color: var(--log-accent);
        min-height: 4px;
        transition: background-color 150ms ease;
    }

    .log-bar-fill:hover {
        background-color: var(--log-accent-hover);
    }

    .log-bar-fill.is-zero {
        background-color: var(--log-border);
    }

    .log-bar-labels {
        display: flex;
        gap: 0.625rem;
        padding-top: 0.5rem;
    }

    .log-bar-label {
        flex: 1;
        min-width: 0;
        text-align: center;
        font-size: 0.75rem;
        color: var(--log-text-secondary);
        font-weight: 500;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    /* Top Users Compact List */
    .log-top-users {
        padding: 0.75rem 1.25rem;
    }

    .log-top-user-item {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0.55rem 0;
    }

    .log-top-user-item + .log-top-user-item {
        border-top: 1px solid var(--log-bg-muted);
    }

    .log-rank-num {
        width: 1.25rem;
        font-size: 0.8125rem;
        font-weight: 600;
        color: var(--log-text-secondary);
        text-align: center;
        flex-shrink: 0;
    }

    .log-avatar-sm {
        width: 32px;
        height: 32px;
        border-radius: 0.5rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.75rem;
        font-weight: 600;
        color: #ffffff;
        flex-shrink: 0;
    }

    .log-top-user-meta {
        flex: 1;
        min-width: 0;
    }

    .log-top-user-row {
        display: flex;
        align-items: baseline;
        justify-content: space-between;
        gap: 0.5rem;
        margin-bottom: 0.3rem;
    }

    .log-top-user-name {
        font-size: 0.8125rem;
        font-weight: 600;
        color: var(--log-text-primary);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .log-top-user-count {
        font-size: 0.75rem;
        font-weight: 600;
        color: var(--log-accent);
        white-space: nowrap;
        flex-shrink: 0;
    }

    .log-progress-track {
        width: 100%;
        height: 4px;
        background-color: var(--log-bg-muted);
        border-radius: 9999px;
        overflow: hidden;
    }

    .log-progress-bar {
        height: 100%;
        background-color: var(--log-accent);
        border-radius: 9999px;
    }

    /* Main Card Header (modeled after data-logistik-enhanced) */
    .log-card-header {
        padding: 1.375rem 1.5rem;
        border-bottom: 1px solid var(--log-border);
        display: flex;
        flex-direction: column;
        gap: 1.25rem;
    }

    @media (min-width: 992px) {
        .log-card-header {
            flex-direction: row;
            align-items: center;
            justify-content: space-between;
        }
    }

    .log-header-identity {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .log-header-icon {
        width: 48px;
        height: 48px;
        border-radius: 10px;
        background-color: var(--log-accent-soft);
        color: var(--log-accent);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        flex-shrink: 0;
        border: 1px solid #dbeafe;
    }

    .log-page-title {
        font-size: 1.25rem;
        font-weight: 600;
        color: var(--log-text-primary);
        margin: 0;
        line-height: 1.25;
    }

    .log-page-desc {
        font-size: 0.875rem;
        color: var(--log-text-secondary);
        margin: 0.2rem 0 0;
    }

    .log-stats-summary {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0.875rem 1.25rem;
        padding-top: 0.75rem;
        border-top: 1px solid var(--log-border);
    }

    @media (min-width: 992px) {
        .log-stats-summary {
            display: flex;
            align-items: center;
            gap: 0;
            padding-top: 0;
            border-top: none;
        }
    }

    .log-stat-item {
        display: flex;
        flex-direction: column;
    }

    @media (min-width: 992px) {
        .log-stat-item {
            padding: 0 1.25rem;
            border-right: 1px solid var(--log-border);
        }
        .log-stat-item:first-child {
            padding-left: 0;
        }
        .log-stat-item:last-child {
            padding-right: 0;
            border-right: none;
        }
    }

    .log-stat-label {
        font-size: 0.75rem;
        color: var(--log-text-secondary);
        font-weight: 500;
        white-space: nowrap;
    }

    .log-stat-value {
        font-size: 1rem;
        font-weight: 700;
        color: var(--log-text-primary);
        margin-top: 0.125rem;
        white-space: nowrap;
    }

    .log-stat-value.is-accent {
        color: var(--log-accent);
    }

    /* Card Body & Role Strip */
    .log-card-body {
        padding: 1.25rem 1.5rem 1.5rem;
    }

    .log-role-strip {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 0.5rem;
        margin-bottom: 1rem;
        padding-bottom: 1rem;
        border-bottom: 1px solid var(--log-bg-muted);
    }

    .log-role-strip-label {
        font-size: 0.75rem;
        font-weight: 600;
        color: var(--log-text-secondary);
        margin-right: 0.25rem;
    }

    .log-role-summary-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.375rem;
        padding: 0.25rem 0.625rem;
        border-radius: 0.375rem;
        background-color: var(--log-bg-subtle);
        border: 1px solid var(--log-border);
        font-size: 0.75rem;
        color: var(--log-text-secondary);
    }

    .log-role-summary-pill strong {
        color: var(--log-text-primary);
        font-weight: 600;
    }

    /* Filter Bar */
    .log-filter-bar {
        background-color: var(--log-bg-subtle);
        border: 1px solid var(--log-border);
        border-radius: var(--log-radius-control);
        padding: 0.875rem;
        margin-bottom: 1rem;
    }

    .log-filter-grid {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
    }

    @media (min-width: 992px) {
        .log-filter-grid {
            flex-direction: row;
            align-items: center;
        }
    }

    .log-field-wrap {
        position: relative;
        width: 100%;
    }

    @media (min-width: 992px) {
        .log-field-search {
            flex: 1 1 auto;
            min-width: 240px;
        }
        .log-field-role {
            width: 190px;
            flex-shrink: 0;
        }
        .log-field-date {
            width: 170px;
            flex-shrink: 0;
        }
    }

    .log-field-icon {
        position: absolute;
        left: 0.75rem;
        top: 50%;
        transform: translateY(-50%);
        color: var(--log-text-secondary);
        font-size: 1.05rem;
        pointer-events: none;
    }

    .log-input,
    .log-select {
        width: 100%;
        height: 40px;
        padding: 0 0.75rem 0 2.35rem;
        font-size: 0.875rem;
        color: var(--log-text-primary);
        background-color: var(--log-bg-surface);
        border: 1px solid #cbd5e1;
        border-radius: var(--log-radius-control);
        transition: border-color 150ms ease;
    }

    .log-input:focus,
    .log-select:focus {
        border-color: var(--log-accent);
        outline: 2px solid var(--log-accent);
        outline-offset: 0;
    }

    .log-input::placeholder {
        color: #64748b;
    }

    .log-filter-actions {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        flex-shrink: 0;
    }

    .log-btn-primary {
        height: 40px;
        padding: 0 1rem;
        border-radius: var(--log-radius-control);
        background-color: var(--log-accent);
        border: 1px solid var(--log-accent);
        color: #ffffff;
        font-size: 0.875rem;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.375rem;
        white-space: nowrap;
        transition: background-color 150ms ease, border-color 150ms ease;
    }

    .log-btn-primary:hover:not(:disabled) {
        background-color: var(--log-accent-hover);
        border-color: var(--log-accent-hover);
        color: #ffffff;
    }

    .log-btn-primary:disabled {
        opacity: 0.7;
    }

    .log-btn-reset {
        height: 40px;
        padding: 0 0.875rem;
        border-radius: var(--log-radius-control);
        background-color: var(--log-bg-surface);
        border: 1px solid #cbd5e1;
        color: var(--log-text-secondary);
        font-size: 0.875rem;
        font-weight: 500;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.375rem;
        white-space: nowrap;
        transition: background-color 150ms ease, color 150ms ease, border-color 150ms ease;
    }

    .log-btn-reset:hover {
        background-color: var(--log-bg-muted);
        color: var(--log-text-primary);
        border-color: #94a3b8;
    }

    @media (max-width: 768px) {
        .log-input,
        .log-select,
        .log-btn-primary,
        .log-btn-reset {
            min-height: 44px;
            height: 44px;
        }
        .log-filter-actions {
            width: 100%;
        }
        .log-filter-actions .log-btn-primary,
        .log-filter-actions .log-btn-reset {
            flex: 1;
        }
    }

    /* Secondary Toolbar */
    .log-toolbar {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
        margin-bottom: 1rem;
    }

    @media (min-width: 768px) {
        .log-toolbar {
            flex-direction: row;
            align-items: center;
            justify-content: space-between;
        }
    }

    .log-toolbar-info {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 0.5rem;
        font-size: 0.8125rem;
        color: var(--log-text-secondary);
    }

    .log-active-filter-tag {
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
        padding: 0.15rem 0.5rem;
        border-radius: 0.375rem;
        background-color: var(--log-accent-soft);
        border: 1px solid #bfdbfe;
        color: var(--log-accent-hover);
        font-size: 0.75rem;
        font-weight: 500;
    }

    .log-perpage-form {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.8125rem;
        color: var(--log-text-secondary);
    }

    .log-perpage-select {
        height: 36px;
        padding: 0 0.5rem;
        font-size: 0.8125rem;
        color: var(--log-text-primary);
        background-color: var(--log-bg-surface);
        border: 1px solid #cbd5e1;
        border-radius: 0.375rem;
    }

    @media (max-width: 768px) {
        .log-perpage-select {
            min-height: 44px;
            height: 44px;
            padding: 0 0.75rem;
        }
    }

    /* Loading Bar */
    .log-loading-bar {
        display: none;
        align-items: center;
        gap: 0.5rem;
        padding: 0.625rem 1rem;
        margin-bottom: 0.75rem;
        background-color: var(--log-accent-soft);
        border: 1px solid #bfdbfe;
        border-radius: var(--log-radius-control);
        color: var(--log-accent-hover);
        font-size: 0.8125rem;
        font-weight: 500;
    }

    .log-loading-bar.is-visible {
        display: flex;
    }

    /* Table Container (Dark Slate Header signature from data-logistik-enhanced) */
    .log-table-container {
        background-color: var(--log-bg-surface);
        border: 1px solid var(--log-border);
        border-radius: 0.625rem;
        overflow: hidden;
    }

    .log-table-wrap {
        width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    .log-table {
        width: 100%;
        border-collapse: collapse;
        margin: 0;
        font-size: 0.875rem;
    }

    .log-table thead {
        background-color: var(--log-slate-header);
    }

    .log-table thead th {
        color: #ffffff;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        padding: 0.875rem 1rem;
        text-align: left;
        border: none;
        white-space: nowrap;
    }

    .log-table tbody tr {
        border-bottom: 1px solid var(--log-bg-muted);
        transition: background-color 150ms ease;
    }

    .log-table tbody tr:nth-child(even) {
        background-color: #fafbfc;
    }

    .log-table tbody tr:hover {
        background-color: var(--log-bg-subtle);
    }

    .log-table tbody tr:hover td:first-child {
        box-shadow: inset 3px 0 0 var(--log-accent);
    }

    .log-table tbody tr:last-child {
        border-bottom: none;
    }

    .log-table tbody td {
        padding: 0.875rem 1rem;
        vertical-align: middle;
        color: var(--log-text-primary);
    }

    /* Cell structures */
    .log-cell-time-date {
        font-weight: 600;
        color: var(--log-text-primary);
        line-height: 1.35;
        white-space: nowrap;
    }

    .log-cell-time-clock {
        font-size: 0.75rem;
        color: var(--log-text-secondary);
        white-space: nowrap;
    }

    .log-cell-user {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .log-avatar-md {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.8125rem;
        font-weight: 600;
        color: #ffffff;
        flex-shrink: 0;
    }

    .log-user-name {
        font-weight: 600;
        color: var(--log-text-primary);
        line-height: 1.35;
        margin: 0;
    }

    .log-user-email {
        font-size: 0.75rem;
        color: var(--log-text-secondary);
        margin: 0;
    }

    /* Role badges (WCAG AA >= 4.5:1) */
    .log-role-badge {
        display: inline-flex;
        align-items: center;
        padding: 0.25rem 0.625rem;
        border-radius: 6px;
        font-size: 0.75rem;
        font-weight: 600;
        line-height: 1.4;
        border: 1px solid;
        white-space: nowrap;
    }

    .log-role-badge.role-superadmin {
        background-color: #eef2ff;
        color: #3730a3;
        border-color: #c7d2fe;
    }

    .log-role-badge.role-admin {
        background-color: #eff6ff;
        color: #1d4ed8;
        border-color: #bfdbfe;
    }

    .log-role-badge.role-noc {
        background-color: #fffbeb;
        color: #92400e;
        border-color: #fde68a;
    }

    .log-role-badge.role-teknisi {
        background-color: #ecfdf5;
        color: #065f46;
        border-color: #a7f3d0;
    }

    .log-role-badge.role-sales {
        background-color: #fdf2f8;
        color: #9d174d;
        border-color: #fbcfe8;
    }

    .log-role-badge.role-default {
        background-color: #f1f5f9;
        color: #334155;
        border-color: #cbd5e1;
    }

    /* Activity cell */
    .log-cell-activity {
        display: flex;
        align-items: flex-start;
        gap: 0.625rem;
        line-height: 1.5;
    }

    .log-activity-chip {
        width: 26px;
        height: 26px;
        border-radius: 6px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.9375rem;
        flex-shrink: 0;
        margin-top: 1px;
    }

    .log-activity-chip.act-login { background-color: #ecfdf5; color: #065f46; }
    .log-activity-chip.act-logout { background-color: #f1f5f9; color: #334155; }
    .log-activity-chip.act-delete { background-color: #fff1f2; color: #9f1239; }
    .log-activity-chip.act-create { background-color: #eff6ff; color: #1d4ed8; }
    .log-activity-chip.act-update { background-color: #fffbeb; color: #92400e; }
    .log-activity-chip.act-default { background-color: #f1f5f9; color: #334155; }

    .log-activity-text {
        color: #1e293b;
        word-break: break-word;
    }

    /* Empty State */
    .log-empty-state {
        padding: 3rem 1.25rem;
        text-align: center;
    }

    .log-empty-icon {
        width: 48px;
        height: 48px;
        border-radius: 0.75rem;
        background-color: var(--log-bg-muted);
        color: var(--log-text-secondary);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        margin-bottom: 0.75rem;
    }

    .log-empty-title {
        font-size: 0.9375rem;
        font-weight: 600;
        color: var(--log-text-primary);
        margin: 0 0 0.25rem;
    }

    .log-empty-desc {
        font-size: 0.8125rem;
        color: var(--log-text-secondary);
        margin: 0;
    }

    /* Pagination Footer */
    .log-pagination-footer {
        margin-top: 1.25rem;
        padding-top: 1rem;
        border-top: 1px solid var(--log-border);
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
        align-items: center;
        justify-content: space-between;
    }

    @media (min-width: 768px) {
        .log-pagination-footer {
            flex-direction: row;
        }
    }

    .log-pagination-summary {
        font-size: 0.8125rem;
        color: var(--log-text-secondary);
    }

    .log-pagination-links .pagination {
        margin-bottom: 0;
        gap: 0.25rem;
        flex-wrap: wrap;
        justify-content: center;
    }

    .log-pagination-links .page-link {
        border-radius: 0.375rem;
        border: 1px solid var(--log-border);
        color: var(--log-text-secondary);
        font-size: 0.8125rem;
        font-weight: 500;
        min-width: 34px;
        height: 34px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0 0.625rem;
        transition: background-color 150ms ease, color 150ms ease, border-color 150ms ease;
    }

    .log-pagination-links .page-link:hover {
        background-color: var(--log-accent-soft);
        border-color: var(--log-accent);
        color: var(--log-accent);
    }

    .log-pagination-links .page-item.active .page-link {
        background-color: var(--log-accent);
        border-color: var(--log-accent);
        color: #ffffff;
    }

    .log-pagination-links .page-item.disabled .page-link {
        background-color: var(--log-bg-subtle);
        color: #94a3b8;
        border-color: var(--log-border);
    }

    /* Fallback styling if Laravel renders default Tailwind pagination markup */
    .log-pagination-links nav[role="navigation"] > div:first-child {
        display: none;
    }

    .log-pagination-links nav[role="navigation"] a,
    .log-pagination-links nav[role="navigation"] span[aria-current="page"] > span,
    .log-pagination-links nav[role="navigation"] span[aria-disabled="true"] > span {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 34px;
        height: 34px;
        padding: 0 0.625rem;
        border-radius: 0.375rem;
        font-size: 0.8125rem;
        font-weight: 500;
        text-decoration: none;
        border: 1px solid var(--log-border);
        margin: 0 2px;
    }

    .log-pagination-links nav[role="navigation"] svg {
        width: 16px;
        height: 16px;
    }

    /* Mobile Stacked Cards (<= 640px) */
    @media (max-width: 640px) {
        .log-card-header,
        .log-card-body {
            padding: 1rem;
        }

        .log-table-container {
            border: none;
            background: transparent;
        }

        .log-table thead {
            display: none;
        }

        .log-table tbody,
        .log-table tbody tr,
        .log-table tbody td {
            display: block;
            width: 100%;
        }

        .log-table tbody tr {
            background-color: var(--log-bg-surface);
            border: 1px solid var(--log-border);
            border-radius: 0.625rem;
            padding: 0.75rem 1rem;
            margin-bottom: 0.75rem;
        }

        .log-table tbody tr:nth-child(even) {
            background-color: var(--log-bg-surface);
        }

        .log-table tbody tr:hover td:first-child {
            box-shadow: none;
        }

        .log-table tbody td {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 0.75rem;
            padding: 0.45rem 0;
            border-bottom: 1px solid var(--log-bg-muted);
        }

        .log-table tbody td:last-child {
            border-bottom: none;
            flex-direction: column;
            align-items: flex-start;
            gap: 0.375rem;
        }

        .log-table tbody td::before {
            content: attr(data-label);
            font-size: 0.75rem;
            font-weight: 600;
            color: var(--log-text-secondary);
            text-transform: uppercase;
            letter-spacing: 0.03em;
            flex-shrink: 0;
        }

        .log-cell-time {
            text-align: right;
        }

        .log-cell-user {
            justify-content: flex-end;
            text-align: right;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .log-audit-page * {
            transition: none !important;
        }
    }
</style>
@endsection

@section('content')
@php
    $chartTotal = $chartData->sum();
    $topUsersMax = max((int) $topUsers->max(), 1);
    $hasFilter = request()->filled('search') || request()->filled('roles') || request()->filled('date');
    $selectedRoleObj = request()->filled('roles')
        ? $role->firstWhere('id', (int) request('roles'))
        : null;
    $avatarPalette = ['#334155', '#2563eb', '#4338ca', '#0f766e', '#1d4ed8'];
@endphp

<div class="log-audit-page">
    <!-- Breadcrumb -->
    <nav aria-label="Breadcrumb" class="log-breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="/">Home</a></li>
            <li class="breadcrumb-item">Log</li>
            <li class="breadcrumb-item active" aria-current="page">Log Aktivitas</li>
        </ol>
    </nav>

    <!-- Section 1: Asymmetric Overview & Insights -->
    <div class="row g-3 mb-4">
        <div class="col-12 col-lg-8">
            <section class="log-card h-100" aria-labelledby="chartHeading">
                <div class="log-card-subhead">
                    <div>
                        <h2 id="chartHeading" class="log-card-title">Aktivitas Harian (7 Hari Terakhir)</h2>
                        <p class="log-card-subtitle log-tabular">{{ number_format($chartTotal) }} aktivitas tercatat dalam periode ini</p>
                    </div>
                    <span class="log-range-tag log-tabular">
                        {{ $chartLabels->first() }} - {{ $chartLabels->last() }}
                    </span>
                </div>
                <div class="log-chart-body">
                    <div class="log-chart-bars" role="img" aria-label="Grafik batang jumlah aktivitas pengguna per hari selama 7 hari terakhir">
                        @foreach($chartData as $i => $val)
                            @php
                                $heightPct = $val > 0 ? max(8, round(($val / $activityMax) * 100)) : 4;
                                $isZero = $val <= 0;
                                $dayLabel = $chartLabels[$i] ?? '';
                            @endphp
                            <div class="log-bar-col">
                                <span class="log-bar-val log-tabular {{ $isZero ? 'is-zero' : '' }}">{{ number_format($val) }}</span>
                                <div class="log-bar-fill {{ $isZero ? 'is-zero' : '' }}"
                                     style="height: {{ $heightPct }}%;"
                                     title="{{ $dayLabel }}: {{ number_format($val) }} aktivitas"></div>
                            </div>
                        @endforeach
                    </div>
                    <div class="log-bar-labels">
                        @foreach($chartLabels as $label)
                            <span class="log-bar-label">{{ $label }}</span>
                        @endforeach
                    </div>
                </div>
            </section>
        </div>

        <div class="col-12 col-lg-4">
            <section class="log-card h-100" aria-labelledby="topUsersHeading">
                <div class="log-card-subhead">
                    <div>
                        <h2 id="topUsersHeading" class="log-card-title">Pengguna Paling Aktif (7 Hari)</h2>
                        <p class="log-card-subtitle">5 akun dengan aktivitas terbanyak</p>
                    </div>
                </div>
                <div class="log-top-users">
                    @forelse($topUsers->take(5) as $name => $count)
                        @php
                            $initial = strtoupper(mb_substr($name, 0, 1) ?: 'U');
                            $barPct = max(6, round(($count / $topUsersMax) * 100));
                            $bgAvatar = $avatarPalette[abs(crc32($name)) % count($avatarPalette)];
                        @endphp
                        <div class="log-top-user-item">
                            <span class="log-rank-num log-tabular">{{ $loop->iteration }}</span>
                            <span class="log-avatar-sm" style="background-color: {{ $bgAvatar }};" aria-hidden="true">{{ $initial }}</span>
                            <div class="log-top-user-meta">
                                <div class="log-top-user-row">
                                    <span class="log-top-user-name" title="{{ $name }}">{{ $name }}</span>
                                    <span class="log-top-user-count log-tabular">{{ number_format($count) }}</span>
                                </div>
                                <div class="log-progress-track" aria-hidden="true">
                                    <div class="log-progress-bar" style="width: {{ $barPct }}%;"></div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="py-4 text-center">
                            <p class="log-empty-desc mb-0">Belum ada aktivitas pengguna dalam 7 hari terakhir.</p>
                        </div>
                    @endforelse
                </div>
            </section>
        </div>
    </div>

    <!-- Section 2: Main Audit Log Card -->
    <section class="log-card" aria-labelledby="mainLogHeading">
        <div class="log-card-header">
            <div class="log-header-identity">
                <div class="log-header-icon" aria-hidden="true">
                    <i class="bx bx-history"></i>
                </div>
                <div>
                    <h1 id="mainLogHeading" class="log-page-title">Log Aktivitas Pengguna</h1>
                    <p class="log-page-desc">Riwayat audit dan pemantauan aktivitas manajemen user</p>
                </div>
            </div>

            <div class="log-stats-summary">
                <div class="log-stat-item">
                    <span class="log-stat-label">Total Log</span>
                    <span class="log-stat-value log-tabular">{{ number_format($logs->total()) }}</span>
                </div>
                <div class="log-stat-item">
                    <span class="log-stat-label">Hari Ini</span>
                    <span class="log-stat-value is-accent log-tabular">{{ number_format($totalToday) }}</span>
                </div>
                <div class="log-stat-item">
                    <span class="log-stat-label">Pengguna Aktif (7h)</span>
                    <span class="log-stat-value log-tabular">{{ number_format($topUsers->count()) }}</span>
                </div>
                <div class="log-stat-item">
                    <span class="log-stat-label">Update Terakhir</span>
                    <span class="log-stat-value">{{ $recentUpdate ? $recentUpdate->created_at->diffForHumans() : 'Belum ada' }}</span>
                </div>
            </div>
        </div>

        <div class="log-card-body">
            <!-- Role Distribution Summary Strip -->
            @if($perRole->isNotEmpty())
                <div class="log-role-strip">
                    <span class="log-role-strip-label">Ringkasan per role:</span>
                    @foreach($perRole as $roleLabel => $roleCount)
                        <span class="log-role-summary-pill">
                            <span>{{ $roleLabel }}</span>
                            <strong class="log-tabular">{{ number_format($roleCount) }}</strong>
                        </span>
                    @endforeach
                </div>
            @endif

            <!-- Filter Bar -->
            <div class="log-filter-bar">
                <form method="GET" id="filterForm" class="log-filter-grid">
                    <div class="log-field-wrap log-field-search">
                        <label for="searchInput" class="visually-hidden">Cari log aktivitas</label>
                        <i class="bx bx-search log-field-icon" aria-hidden="true"></i>
                        <input type="text"
                               id="searchInput"
                               name="search"
                               class="log-input"
                               placeholder="Cari nama pengguna atau deskripsi aktivitas..."
                               value="{{ request('search') }}">
                    </div>

                    <div class="log-field-wrap log-field-role">
                        <label for="filterRole" class="visually-hidden">Filter Role</label>
                        <i class="bx bx-shield-quarter log-field-icon" aria-hidden="true"></i>
                        <select id="filterRole" name="roles" class="log-select" onchange="this.form.submit()">
                            <option value="">Semua Role</option>
                            @foreach($role as $roles)
                                <option value="{{ $roles->id }}" {{ (string) request('roles') === (string) $roles->id ? 'selected' : '' }}>
                                    {{ $roles->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="log-field-wrap log-field-date">
                        <label for="filterDate" class="visually-hidden">Filter Tanggal</label>
                        <i class="bx bx-calendar log-field-icon" aria-hidden="true"></i>
                        <input type="date"
                               id="filterDate"
                               name="date"
                               class="log-input"
                               value="{{ request('date') }}"
                               onchange="this.form.submit()">
                    </div>

                    <div class="log-filter-actions">
                        <button type="submit" id="filterSubmitBtn" class="log-btn-primary">
                            <i class="bx bx-search" aria-hidden="true"></i>
                            <span>Cari</span>
                        </button>
                        <a href="{{ url()->current() }}" class="log-btn-reset">
                            <i class="bx bx-reset" aria-hidden="true"></i>
                            <span>Reset</span>
                        </a>
                    </div>

                    <input type="hidden" name="per_page" value="{{ request('per_page', 10) }}">
                </form>
            </div>

            <!-- Secondary Toolbar -->
            <div class="log-toolbar">
                <div class="log-toolbar-info">
                    <span class="log-tabular">
                        Menampilkan <strong>{{ $logs->firstItem() ?? 0 }}</strong> - <strong>{{ $logs->lastItem() ?? 0 }}</strong> dari <strong>{{ number_format($logs->total()) }}</strong> log
                    </span>

                    @if(request()->filled('search'))
                        <span class="log-active-filter-tag">Kata kunci: "{{ request('search') }}"</span>
                    @endif
                    @if($selectedRoleObj)
                        <span class="log-active-filter-tag">Role: {{ $selectedRoleObj->name }}</span>
                    @endif
                    @if(request()->filled('date'))
                        <span class="log-active-filter-tag">Tanggal: {{ request('date') }}</span>
                    @endif
                </div>

                <form method="GET" id="perPageForm" class="log-perpage-form">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <input type="hidden" name="roles" value="{{ request('roles') }}">
                    <input type="hidden" name="date" value="{{ request('date') }}">
                    <label for="perPageSelect" class="mb-0 fw-medium">Tampilkan</label>
                    <select id="perPageSelect" name="per_page" class="log-perpage-select" onchange="this.form.submit()">
                        @foreach([10, 25, 50, 100, 250, 500] as $size)
                            <option value="{{ $size }}" {{ (int) request('per_page', 10) === $size ? 'selected' : '' }}>{{ $size }}</option>
                        @endforeach
                    </select>
                    <span>baris</span>
                </form>
            </div>

            <!-- Loading State Indicator -->
            <div id="tableLoadingIndicator" class="log-loading-bar" role="status" aria-live="polite">
                <i class="bx bx-loader-alt bx-spin" aria-hidden="true"></i>
                <span>Memuat data log aktivitas...</span>
            </div>

            <!-- Audit Log Table -->
            <div class="log-table-container">
                <div class="log-table-wrap">
                    <table class="log-table">
                        <thead>
                            <tr>
                                <th style="width: 170px;">Waktu</th>
                                <th style="width: 240px;">Pengguna</th>
                                <th style="width: 140px;">Role</th>
                                <th>Aktivitas</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($logs as $log)
                                @php
                                    $causerName = $log->causer->name ?? 'Pengguna Tidak Diketahui';
                                    $causerEmail = $log->causer->email ?? '';
                                    $causerInitial = strtoupper(mb_substr($causerName, 0, 1) ?: 'U');
                                    $avatarColor = $avatarPalette[abs(crc32($causerName)) % count($avatarPalette)];

                                    $roleName = $log->causer->roles->name ?? '-';
                                    $roleClassMap = [
                                        'Super Admin' => 'role-superadmin',
                                        'Admin' => 'role-admin',
                                        'NOC' => 'role-noc',
                                        'Teknisi' => 'role-teknisi',
                                        'Sales' => 'role-sales',
                                    ];
                                    $roleClass = $roleClassMap[$roleName] ?? 'role-default';

                                    $desc = $log->description ?? '-';
                                    if (stripos($desc, 'login') !== false || stripos($desc, 'masuk') !== false) {
                                        $actIcon = 'bx-log-in-circle';
                                        $actClass = 'act-login';
                                    } elseif (stripos($desc, 'logout') !== false || stripos($desc, 'keluar') !== false) {
                                        $actIcon = 'bx-log-out-circle';
                                        $actClass = 'act-logout';
                                    } elseif (stripos($desc, 'hapus') !== false || stripos($desc, 'delete') !== false || stripos($desc, 'remove') !== false) {
                                        $actIcon = 'bx-trash';
                                        $actClass = 'act-delete';
                                    } elseif (stripos($desc, 'tambah') !== false || stripos($desc, 'buat') !== false || stripos($desc, 'create') !== false || stripos($desc, 'store') !== false) {
                                        $actIcon = 'bx-plus-circle';
                                        $actClass = 'act-create';
                                    } elseif (stripos($desc, 'ubah') !== false || stripos($desc, 'edit') !== false || stripos($desc, 'update') !== false || stripos($desc, 'ganti') !== false) {
                                        $actIcon = 'bx-edit-alt';
                                        $actClass = 'act-update';
                                    } else {
                                        $actIcon = 'bx-file';
                                        $actClass = 'act-default';
                                    }
                                @endphp
                                <tr>
                                    <td data-label="Waktu">
                                        <div class="log-cell-time">
                                            <div class="log-cell-time-date log-tabular">{{ $log->created_at->format('d M Y') }}</div>
                                            <div class="log-cell-time-clock log-tabular">{{ $log->created_at->format('H:i') }} WIB</div>
                                        </div>
                                    </td>
                                    <td data-label="Pengguna">
                                        <div class="log-cell-user">
                                            <span class="log-avatar-md" style="background-color: {{ $avatarColor }};" aria-hidden="true">{{ $causerInitial }}</span>
                                            <div class="min-w-0">
                                                <p class="log-user-name text-truncate">{{ $causerName }}</p>
                                                @if($causerEmail !== '')
                                                    <p class="log-user-email text-truncate">{{ $causerEmail }}</p>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td data-label="Role">
                                        <span class="log-role-badge {{ $roleClass }}">{{ $roleName }}</span>
                                    </td>
                                    <td data-label="Aktivitas">
                                        <div class="log-cell-activity">
                                            <span class="log-activity-chip {{ $actClass }}" aria-hidden="true">
                                                <i class="bx {{ $actIcon }}"></i>
                                            </span>
                                            <span class="log-activity-text">{{ $desc }}</span>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4">
                                        <div class="log-empty-state">
                                            <div class="log-empty-icon" aria-hidden="true">
                                                <i class="bx bx-receipt"></i>
                                            </div>
                                            @if($hasFilter)
                                                <p class="log-empty-title">Tidak ada log yang cocok dengan filter saat ini</p>
                                                <p class="log-empty-desc">Ubah kata kunci, role, atau tanggal, atau reset filter untuk melihat semua aktivitas.</p>
                                                <a href="{{ url()->current() }}" class="btn btn-sm btn-primary mt-3">Reset Filter</a>
                                            @else
                                                <p class="log-empty-title">Belum ada log aktivitas tercatat</p>
                                                <p class="log-empty-desc">Aktivitas pengguna akan muncul di sini secara otomatis saat ada perubahan di sistem.</p>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Pagination Footer -->
            @if($logs->hasPages())
                <div class="log-pagination-footer">
                    <div class="log-pagination-summary log-tabular">
                        Menampilkan <strong>{{ $logs->firstItem() }}</strong> - <strong>{{ $logs->lastItem() }}</strong> dari <strong>{{ number_format($logs->total()) }}</strong> data
                    </div>
                    <div class="log-pagination-links">
                        {{ $logs->links() }}
                    </div>
                </div>
            @endif
        </div>
    </section>
</div>
@endsection

@section('page-script')
<script>
(function () {
    var filterForm = document.getElementById('filterForm');
    var perPageForm = document.getElementById('perPageForm');
    var searchInput = document.getElementById('searchInput');
    var submitBtn = document.getElementById('filterSubmitBtn');
    var loadingBar = document.getElementById('tableLoadingIndicator');
    var debounceTimer = null;

    function showLoadingState() {
        if (loadingBar) {
            loadingBar.classList.add('is-visible');
        }
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="bx bx-loader-alt bx-spin" aria-hidden="true"></i><span>Memuat...</span>';
        }
    }

    function resetLoadingState() {
        if (loadingBar) {
            loadingBar.classList.remove('is-visible');
        }
        if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="bx bx-search" aria-hidden="true"></i><span>Cari</span>';
        }
    }

    if (searchInput && filterForm) {
        searchInput.addEventListener('keydown', function (event) {
            if (event.key === 'Enter') {
                event.preventDefault();
                clearTimeout(debounceTimer);
                showLoadingState();
                filterForm.submit();
            }
        });

        searchInput.addEventListener('input', function () {
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(function () {
                showLoadingState();
                filterForm.submit();
            }, 500);
        });
    }

    if (filterForm) {
        filterForm.addEventListener('submit', showLoadingState);
    }

    if (perPageForm) {
        perPageForm.addEventListener('submit', showLoadingState);
    }

    window.addEventListener('pageshow', function (event) {
        if (event.persisted) {
            resetLoadingState();
        }
    });
})();
</script>
@endsection
