@extends('layouts.contentNavbarLayout')

@section('title', 'Data Pendapatan')

@push('head')
  <meta name="csrf-token" content="{{ csrf_token() }}">
@endpush

@section('page-style')
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/driver.js@1.0.1/dist/driver.css" />
  <style>
    /* Tambahkan di section style */
    .form-select {
      border-radius: 8px;
      border: 1px solid #d0d7de;
      padding: 0.75rem 1rem;
      font-size: 0.875rem;
      transition: all 0.2s ease;
    }

    .form-select:focus {
      border-color: #0d6efd;
      box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
      outline: none;
    }

    .revenue-card {
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
      border: 1px solid #e9ecef;
      transition: all 0.3s ease;
    }

    .revenue-card:hover {
      transform: translateY(-2px);
      box-shadow: 0 4px 16px rgba(0, 0, 0, 0.12);
    }

    .stat-icon {
      width: 48px;
      height: 48px;
      border-radius: 10px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.25rem;
    }

    .search-card {
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
      border: 1px solid #e9ecef;
    }

    /* Card informasi cara pencarian paling akurat (warning) */
    .search-tip {
      background: #fff3cd;
      border: 1px solid #ffe69c;
      border-left: 4px solid #ffc107;
      border-radius: 8px;
      padding: 0.75rem 1rem;
      color: #664d03;
      font-size: 0.8125rem;
      line-height: 1.5;
    }

    .search-tip .search-tip-title {
      font-weight: 700;
    }

    .search-tip i {
      flex-shrink: 0;
      font-size: 1.25rem;
      color: #e0a800;
      margin-top: 1px;
    }

    .table-card {
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
      border: 1px solid #e9ecef;
      overflow: hidden;
    }

    .search-input {
      border-radius: 8px;
      border: 1px solid #d0d7de;
      padding: 0.75rem 1rem 0.75rem 2.5rem;
      font-size: 0.875rem;
      transition: all 0.2s ease;
    }

    .search-input:focus {
      border-color: #0d6efd;
      box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
      outline: none;
    }

    .btn-modern {
      border-radius: 8px;
      font-weight: 500;
      padding: 0.75rem 1.5rem;
      font-size: 0.875rem;
      transition: all 0.2s ease;
      border: none;
    }

    .btn-modern:hover {
      transform: translateY(-1px);
    }

    .status-badge {
      padding: 0.375rem 0.75rem;
      border-radius: 8px;
      font-size: 0.75rem;
      font-weight: 600;
      display: inline-flex;
      align-items: center;
      gap: 0.25rem;
    }

    .action-btn {
      padding: 0.375rem 0.75rem;
      border-radius: 6px;
      font-size: 0.75rem;
      font-weight: 500;
      border: none;
      transition: all 0.2s ease;
    }

    .action-btn:hover {
      transform: translateY(-1px);
    }

    .table-responsive {
      border-radius: 0;
    }

    .table th {
      background-color: whitesmoke;
      border-bottom: 2px solid #dee2e6;
      font-weight: 800;
      font-size: 0.65rem;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      color: black;
      padding: 1rem 1.5rem;
    }

    .table td {
      padding: 1rem 1rem;
      vertical-align: middle;
      border-bottom: 1px solid #f1f3f4;
      font-size: 12px;
    }

    .table tbody tr:hover {
      background-color: #f8f9fa;
    }

    .customer-avatar {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1rem;
    }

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

    .reminder-state-panel__badge--info {
      background: #F1F5F9;
      color: #1E293B;
    }

    .reminder-state-panel__badge--error {
      background: #FEF2F2;
      color: #B91C1C;
    }

    .reminder-state-panel__badge--success {
      background: #F0FDF4;
      color: #15803D;
    }

    .reminder-state-panel__badge--warning {
      background: #FFFBEB;
      color: #92400E;
    }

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
      to {
        transform: rotate(360deg);
      }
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

    .reminder-metric-pill--sent {
      background: #F0FDF4;
      border-color: #BBF7D0;
      color: #15803D;
    }

    .reminder-metric-pill--skipped {
      background: #FFFBEB;
      border-color: #FDE68A;
      color: #92400E;
    }

    .reminder-metric-pill--failed {
      background: #FEF2F2;
      border-color: #FECACA;
      color: #B91C1C;
    }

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
      .reminder-spinner {
        animation: none;
      }

      .reminder-progress-fill,
      .reminder-preview summary::after,
      .reminder-btn,
      .reminder-dialog__close {
        transition: none;
      }
    }
  </style>
@endsection

@section('content')
  <nav aria-label="breadcrumb" class="mb-4">
    <ol class="breadcrumb">
      <li class="breadcrumb-item">
        <a href="{{ route('dashboard') }}" class="text-decoration-none">
          <i class="bx bx-home-alt me-1"></i>Dashboard
        </a>
      </li>
      <li class="breadcrumb-item">
        <a href="/corp/pendapatan" class="text-decoration-none">Langganan</a>
      </li>
      <li class="breadcrumb-item">
        <a href="#" class="text-decoration-none">Personal</a>
      </li>
    </ol>
  </nav>

  <!-- Header Section -->
  <div class="row mb-4">
    <div class="col-12">
      <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
        <div>
          <h4 class="fw-bold text-dark mb-2">Data Pendapatan Langganan</h4>
          <p class="text-muted mb-0">Kelola dan pantau data pendapatan perusahaan</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Statistics Cards -->
  <div class="row g-4 mb-4">
    <!-- Total Revenue -->
    <div class="col-12 col-sm-6 col-lg-3">
      <div class="revenue-card p-4">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <p class="text-muted small mb-1 fw-medium">Total Pendapatan</p>
            <h5 class="fw-bold text-dark mb-3">Rp {{ number_format($pembayaran ?? 0, 0, ',', '.') }}</h5>
            <small class="text-muted">Total pendapatan langganan tahun ini</small>
          </div>
          <div class="stat-icon bg-success bg-opacity-10 text-success">
            <i class="bx bx-trending-up"></i>
          </div>
        </div>
      </div>
    </div>

    <!-- Monthly Revenue -->
    <div class="col-12 col-sm-6 col-lg-3">
      <a href="/data/pembayaran" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Lihat detail pembayaran">
        <div class="revenue-card p-4">
          <div class="d-flex justify-content-between align-items-center">
            <div>
              <p class="text-muted small mb-1 fw-medium">Jumlah Pembayaran</p>
              <h5 id="monthlyRevenueValue" class="fw-bold text-dark mb-0">Rp
                {{ number_format($monthlyRevenue ?? 0, 0, ',', '.') }}
              </h5>
            </div>
            <div class="stat-icon bg-info bg-opacity-10 text-info">
              <i class="bx bx-calendar"></i>
            </div>
          </div>
        </div>
      </a>
    </div>

    <!-- Pending Revenue -->
    <div class="col-12 col-sm-6 col-lg-3">
      <div class="revenue-card p-4">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <p class="text-muted small mb-1 fw-medium">Pendapatan Tertunda</p>
            <h5 id="pendingRevenueValue" class="fw-bold text-dark mb-0">Rp
              {{ number_format($pendingRevenue ?? 0, 0, ',', '.') }}
            </h5>
          </div>
          <div class="stat-icon bg-warning bg-opacity-10 text-warning">
            <i class="bx bx-time"></i>
          </div>
        </div>
      </div>
    </div>

    <!-- Total Invoices -->
    <div class="col-12 col-sm-6 col-lg-3">
      <div class="revenue-card p-4">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <p class="text-muted small mb-1 fw-medium">Jumlah Pelanggan</p>
            <h5 id="" class="fw-bold text-dark mb-0">{{$countInvoiceAll}}</h5>
          </div>
          <div class="stat-icon bg-danger bg-opacity-10 text-danger">
            <i class="bx bxs-user"></i>
          </div>
        </div>
      </div>
    </div>

  </div>

  <!-- Search and Filter Section -->
  <div class="search-card p-4 mb-4">
    {{-- Card informasi: cara pencarian paling akurat --}}
    <div class="search-tip d-flex align-items-start gap-2 mb-3" role="alert">
      <i class="bx bx-error"></i>
      <div>
        <span class="search-tip-title d-block">Pencarian Paling Akurat: Nomor Identitas Pelanggan</span>
        Ketik sebagian atau seluruh <strong>Nomor Identitas (NIK)</strong> pelanggan pada kolom pencarian agar hasil langsung tepat.
        Pencarian memakai nama, nomor HP, atau alamat bisa memunculkan beberapa data yang mirip.
      </div>
    </div>

    <form id="filterForm">
      <div class="row g-3">
        <!-- Search Input -->
        <div class="col-12 col-lg-3">
          <label class="form-label fw-medium text-dark">Pencarian</label>
          <div class="position-relative">
            <input type="text" id="searchInput" name="search" value="{{ $search ?? '' }}"
              placeholder="Cari nama customer, no. identitas, atau paket..." class="form-control">
          </div>
        </div>

        <div class="col-12 col-lg-3">
          <label class="form-label">Agen</label>
          <select name="agen_id" id="agen_id" class="form-select">
            <option value="">Semua Agen</option>
            @foreach ($agents as $agent)
              <option value="{{ $agent->id }}" {{ (isset($agen_id) && $agen_id == $agent->id) ? 'selected' : '' }}>
                {{ $agent->name }}
              </option>
            @endforeach
          </select>
        </div>

        {{-- Set Carbon locale untuk translasi bulan ke bahasa Indonesia --}}
        @php
          // Pastikan locale sudah diset dengan benar
          if (function_exists('setlocale')) {
            setlocale(LC_TIME, 'id_ID.UTF-8', 'id_ID', 'id');
          }
        @endphp

        <div class="col-12 col-lg-3">
          <label class="form-label">Bulan</label>
          <select name="bulan" id="bulan" class="form-select">
            <option value="">Semua Bulan</option>
            @php
              $currentMonth = date('n'); // Bulan sekarang (1-12)
            @endphp
            @for ($i = 1; $i <= 12; $i++)
              <option value="{{ $i }}" {{ (isset($bulan) && $bulan == $i) ? 'selected' : (($bulan === null || $bulan === '') && $i == $currentMonth ? 'selected' : '') }}>
                {{ \Carbon\Carbon::create()->month($i)->translatedFormat('F') }}
              </option>
            @endfor
          </select>
        </div>

        <div class="col-12 col-lg-3">
          <label class="form-label">Tahun</label>
          <select name="tahun" id="tahun" class="form-select">
            <option value="">Semua Tahun</option>
            @php
              $currentYear = date('Y'); // Tahun sekarang
              $startYear = $currentYear - 5; // Mulai 5 tahun ke belakang
              $endYear = $currentYear + 1; // Sampai 1 tahun ke depan
            @endphp
            @for ($i = $endYear; $i >= $startYear; $i--)
              <option value="{{ $i }}" {{ (isset($tahun) && $tahun == $i) ? 'selected' : (($tahun === null || $tahun === '') && $i == $currentYear ? 'selected' : '') }}>
                {{ $i }}
              </option>
            @endfor
          </select>
        </div>

        <!-- Status filter removed as requested -->

        <!-- Date Range -->

      </div>

      <!-- Filter action buttons removed as requested -->
    </form>
  </div>

  <!-- Data Table Personal -->
  <div class="table-card mb-5" id="invoiceTable">
    <div class="p-6 border-bottom">
      <h5 class="fw-bold text-dark mb-0" id="invoice-title">
        Daftar Invoice Customer
        @php
          if (!empty($bulan)) {
            // Create a Carbon instance from the month number and format it
            echo ' - ' . \Carbon\Carbon::create()->month($bulan)->translatedFormat('F');
          }
        @endphp
      </h5>
      <small class="fw-semibold badge bg-danger bg-opacity-10 text-danger mt-3 mb-3">Estimasi Pendapatan Bulan
        {{ date('M') }} : Rp {{ number_format($totalEstimasi ?? 0, 0, ',', '.') }}</small>
    </div>

    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-3 p-4 border-bottom">
      <div class="d-flex flex-column flex-sm-row gap-2" id="tutorial-wa-container">
        <button class="btn btn-outline-warning btn-sm" id="btnKirimGlobal" data-bs-toggle="tooltip"
          data-bs-placement="bottom" title="Kirim Manual Invoice Global">
          <i class="bx bx-message"></i> Kirim WhatsApp
        </button>
        <button type="button" class="btn btn-outline-info btn-sm" id="btnBroadcastReminder" data-bs-toggle="tooltip"
          data-bs-placement="bottom" title="Kirim Broadcast Reminder Pembayaran">
          <i class="bx bx-bell me-1" aria-hidden="true"></i> Broadcast Reminder
        </button>
        <button type="button" class="btn btn-sm btn-primary" id="btn-tutorial-wa" data-bs-toggle="tooltip"
          data-bs-placement="bottom" title="Panduan Kirim Whatsapp">
          <i class="bx bx-help-circle me-1"></i> Panduan Kirim Whatsapp
        </button>
      </div>
      <div class="d-flex align-items-center gap-2">
        <div class="export-dropdown">
          <button class="btn btn-secondary btn-sm" type="button" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="bx bx-file me-1"></i>
            Export Excel
          </button>
          <ul class="dropdown-menu dropdown-menu-scrollable" style="max-height: 300px; overflow-y: auto;">
            <!-- Export Semua Data -->
            <li>
              <h6 class="dropdown-header">Export Semua Data</h6>
            </li>
            <li>
              <a class="dropdown-item" href="/unpaid">
                <i class="bx bx-download"></i>
                Semua Pelanggan
              </a>
            </li>

            <li>
              <hr class="dropdown-divider">
            </li>

            <!-- Export Berdasarkan Bulan -->
            <li>
              <h6 class="dropdown-header">Export Berdasarkan Bulan</h6>
            </li>
            @php
              $months = [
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
                '12' => 'Desember'
              ];
              $currentYear = date('Y');
            @endphp
            @foreach($months as $num => $name)
              <li>
                <a class="dropdown-item" href="{{ route('unpaid.bulan', ['month' => $num, 'year' => $currentYear]) }}">
                  <i class="bx bx-calendar"></i>
                  {{ $name }} {{ $currentYear }}
                </a>
              </li>
            @endforeach
          </ul>
        </div>
        <label class="form-label mb-0 text-muted small">Tampilkan:</label>
        <select id="entriesPerPage" class="form-select form-select-sm" style="width: auto;">
          <option value="10" selected>10</option>
          <option value="25">25</option>
          <option value="50">50</option>
          <option value="100">100</option>
          <option value="all">Semua</option>
        </select>
        <span class="text-muted small">Entri</span>
      </div>
    </div>

    <div class="table-responsive p-3">
      <div id="tableContainer">
        <table class="table table-hover">
          <thead>
            <tr class="text-center">
              <th>#</th>
              <th>No</th>
              <th>Customer</th>
              <th>Paket</th>
              <th>Tagihan</th>
              <th>Tagihan Tambahan</th>
              <th>Tunggakan</th>
              <th>Sisa Saldo</th>
              <th>Periode</th>
              <th>Status</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody id="tableBody" style="font-size: 14px;">
            @forelse($invoices ?? [] as $index => $invoice)
              <tr class="@if($invoice->customer->trashed()) bg-danger bg-opacity-10 @endif">
                <td>
                  <button class="btn btn-sm btn-link p-0 me-2 collapse-toggle" data-bs-toggle="collapse"
                    data-bs-target="#detail-{{ $invoice->id }}" aria-expanded="false" style="text-decoration: none;">
                    <i class="bx bx-plus-circle text-primary"></i>
                  </button>
                </td>
                <td class="fw-medium">
                  <span>+ {{ $invoices->firstItem() + $index }}</span>
                </td>
                <td>
                  <div>
                    <div class="fw-medium text-dark">
                      {{ $invoice->customer->nama_customer ?? 'N/A' }}
                    </div>
                    <small class="text-muted">{{ Str::limit($invoice->customer->alamat ?? '', 30) }}</small>
                  </div>
                </td>
                <td>
                  <span class="badge bg-info bg-opacity-10 text-primary">
                    {{ $invoice->paket->nama_paket ?? 'N/A' }}
                  </span>
                  @if($invoice->customer->trashed())
                    <span class="badge bg-label-danger mt-2">
                      Deaktivasi
                    </span>
                  @endif
                </td>
                <td>
                  <div class="d-flex align-items-center">
                    <i class="bx bx-money text-secondary me-2"></i>
                    <span class="fw-bold text-secondary">
                      Rp {{ number_format($invoice->tagihan, 0, ',', '.') }}
                    </span>
                  </div>
                </td>
                <td>
                  <div class="d-flex align-items-center">
                    <i class="bx bx-plus-circle text-warning me-2"></i>
                    <span class="fw-semibold text-warning">
                      Rp {{ number_format($invoice->tambahan, 0, ',', '.') }}
                    </span>
                  </div>
                </td>
                <td>
                  <div class="d-flex align-items-center">
                    <i class="bx bx-plus-circle text-warning me-2"></i>
                    <span class="fw-semibold text-warning">
                      Rp {{ number_format($invoice->tunggakan, 0, ',', '.') }}
                    </span>
                  </div>
                </td>
                <td>
                  <div class="d-flex align-items-center">
                    <i class="bx bx-wallet text-success me-2"></i>
                    <span class="fw-semibold text-dark">
                      Rp {{ number_format($invoice->saldo, 0, ',', '.') }}
                    </span>
                  </div>
                </td>
                <td style="font-size: 14px;">
                  <div class="d-flex align-items-center">
                    <i class="bx bx-calendar text-danger me-2"></i>
                    {{ \Carbon\Carbon::parse($invoice->jatuh_tempo)->locale('id')->translatedFormat('F') }}
                  </div>
                </td>
                <td>
                  @if ($invoice->status)
                    @if ($invoice->status->nama_status == 'Sudah Bayar')
                      <span class="status-badge bg-success bg-opacity-10 text-success">
                        <i class="bx bx-check-circle"></i>
                        {{ $invoice->status->nama_status }}
                      </span>
                    @elseif($invoice->status->nama_status == 'Belum Bayar')
                      <span class="status-badge bg-danger bg-opacity-10 text-danger">
                        <i class="bx bx-x-circle"></i>
                        {{ $invoice->status->nama_status }}
                      </span>
                    @elseif($invoice->status->nama_status == 'Menunggu')
                      <span class="status-badge bg-warning bg-opacity-10 text-warning">
                        <i class="bx bx-time-five"></i>
                        {{ $invoice->status->nama_status }}
                      </span>
                    @endif
                  @else
                    <span class="status-badge bg-secondary bg-opacity-10 text-secondary">N/A</span>
                  @endif
                </td>
                <td>
                  <div class="d-flex gap-2">
                    @if ($invoice->status && $invoice->status->nama_status == 'Belum Bayar')
                      <button
                        class="action-btn bg-success bg-opacity-10 text-success btn-sm
                                                                                                                                                                                                                                                                                                                                                                                                  @if($invoice->customer->trashed()) disabled @endif"
                        data-bs-target="#konfirmasiPembayaran{{ $invoice->id }}" data-bs-toggle="modal"
                        @if($invoice->customer->trashed()) disabled @endif>
                        <i class="bx bx-money"></i>
                      </button>
                      <a href="/riwayatPembayaran/{{ $invoice->customer_id }}"
                        class="action-btn btn-sm bg-secondary bg-opacity-10 text-secondary
                                                                                                                                                                                                                                                                                                                                                                                                  @if($invoice->customer->trashed()) disabled @endif"
                        data-bs-toggle="tooltip" data-bs-placement="bottom"
                        title="History Pembayaran {{ $invoice->customer->nama_customer ?? 'Not Found' }}">
                        <i class="bx bx-history"></i>
                      </a>
                    @endif

                    <a href="/kirim/invoice/{{ $invoice->id }}"
                      class="action-btn bg-warning bg-opacity-10 text-warning btn-sm
                                                                                                                                                                                                                                                                            @if($invoice->customer->trashed()) disabled @endif"
                      data-bs-toggle="tooltip" data-bs-placement="bottom" title="Kirim Invoice"
                      @if($invoice->customer->trashed()) onclick="return false;" @endif>
                      <i class="bx bx-message"></i>
                    </a>

                    <form action="{{ url('/tripay/sync-payment/' . $invoice->id) }}" method="POST" style="display:inline">
                      @csrf
                      <button type="submit"
                        class="action-btn bg-danger bg-opacity-10 text-danger btn-sm
                                                                                                                                                                                                                                                                                @if($invoice->customer->trashed()) disabled @endif"
                        data-bs-toggle="tooltip" data-bs-placement="bottom" title="Sync Payment"
                        @if($invoice->customer->trashed()) disabled @endif>
                        <i class="bx bx-cart"></i>
                      </button>
                    </form>
                  </div>
                </td>
              </tr>
              <!-- Collapsible Detail Row -->
              <tr class="collapse" id="detail-{{ $invoice->id }}">
                <td colspan="11" class="bg-light">
                  <div class="p-3">
                    <div class="row g-3">
                      <div class="col-md-6">
                        <small class="text-muted d-block">Link Pembayaran</small>
                        <div class="d-flex align-items-center gap-2">
                          <input type="text" class="form-control form-control-sm"
                            value="{{ url('/payment/invoice/' . encrypt($invoice->customer_id)) }}"
                            id="paymentLink{{ $invoice->id }}" readonly>
                          <button class="btn btn-sm btn-primary" onclick="copyToClipboard('paymentLink{{ $invoice->id }}')"
                            data-bs-toggle="tooltip" title="Copy Link">
                            <i class="bx bx-copy"></i>
                          </button>
                        </div>
                      </div>
                      @if($invoice->keterangan)
                        <div class="col-md-12">
                          <small class="text-muted d-block">Keterangan</small>
                          <strong>{{ $invoice->keterangan }}</strong>
                        </div>
                      @endif
                    </div>
                  </div>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="11" class="text-center py-5">
                  <div class="d-flex flex-column align-items-center">
                    <i class="bx bx-receipt text-muted" style="font-size: 3rem;"></i>
                    <h5 class="text-dark mt-3 mb-2">Tidak ada data</h5>
                    <p class="text-muted mb-0">Belum ada data invoice yang tersedia</p>
                  </div>
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

    <!-- Pagination -->
    <div class="p-4 border-top">
      <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-3">
        <div class="text-muted small">
          Menampilkan data {{ $invoices->firstItem() ?? 1 }} sampai
          {{ $invoices->lastItem() ?? ($invoices->count() ?? 0) }} dari
          {{ number_format($invoices->total() ?? $invoices->count() ?? 0, 0, ',', '.') }} data
        </div>
        <div>
          <nav aria-label="Page navigation">
            <ul class="pagination pagination-sm justify-content-center mb-0">
              @if ($invoices->onFirstPage())
                <li class="page-item disabled">
                  <span class="page-link">‹ Previous</span>
                </li>
              @else
                <li class="page-item">
                  <a class="page-link ajax-pagination" href="#" data-page="{{ $invoices->currentPage() - 1 }}">‹
                    Previous</a>
                </li>
              @endif

              @php
                $start = max(1, $invoices->currentPage() - 2);
                $end = min($invoices->lastPage(), $invoices->currentPage() + 2);
              @endphp

              @if ($start > 1)
                <li class="page-item">
                  <a class="page-link ajax-pagination" href="#" data-page="1">1</a>
                </li>
                @if ($start > 2)
                  <li class="page-item disabled"><span class="page-link">...</span></li>
                @endif
              @endif

              @for ($i = $start; $i <= $end; $i++)
                @if ($i == $invoices->currentPage())
                  <li class="page-item active">
                    <span class="page-link">{{ $i }}</span>
                  </li>
                @else
                  <li class="page-item">
                    <a class="page-link ajax-pagination" href="#" data-page="{{ $i }}">{{ $i }}</a>
                  </li>
                @endif
              @endfor

              @if ($end < $invoices->lastPage())
                @if ($end < $invoices->lastPage() - 1)
                  <li class="page-item disabled"><span class="page-link">...</span></li>
                @endif
                <li class="page-item">
                  <a class="page-link ajax-pagination" href="#"
                    data-page="{{ $invoices->lastPage() }}">{{ $invoices->lastPage() }}</a>
                </li>
              @endif

              @if ($invoices->hasMorePages())
                <li class="page-item">
                  <a class="page-link ajax-pagination" href="#" data-page="{{ $invoices->currentPage() + 1 }}">Next ›</a>
                </li>
              @else
                <li class="page-item disabled">
                  <span class="page-link">Next ›</span>
                </li>
              @endif
            </ul>
          </nav>
        </div>
      </div>
    </div>
  </div>
  </div>


  {{-- Modal Konfirmasi --}}
  {{-- Modal Konfirmasi --}}
  @foreach ($invoices as $invoice)
    <div class="modal fade" id="konfirmasiPembayaran{{ $invoice->id }}" tabindex="-1" style="display: none;"
      aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
          <div class="modal-header border-bottom">
            <h5 class="modal-title mb-6" id="modalCenterTitle">
              <i class="bx bx-wallet me-2 text-danger"></i>
              Konfirmasi Pembayaran <span class="text-danger fw-bold">{{$invoice->customer->nama_customer}}</span>
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <form action="/request/pembayaran/{{ $invoice->id }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="modal-body">
              <input type="text" name="invoice_id" value="{{ $invoice->id }}" hidden>

              <div class="row">
                <div class="col mb-4">
                  <label class="form-label">Tanggal Jatuh Tempo</label>
                  <input type="date" class="form-control"
                    value="{{ \Carbon\Carbon::parse($invoice->jatuh_tempo)->format('Y-m-d') }}" readonly>
                </div>
              </div>

              <!-- TAMBAHKAN FIELD TIPE PEMBAYARAN DI SINI -->
              <div class="row">
                <div class="col mb-4">
                  <label class="form-label">Tipe Pembayaran</label>
                  <select name="tipe_pembayaran" class="form-select" required>
                    <option value="">Pilih Tipe Pembayaran</option>
                    <option value="reguler">Pembayaran Reguler</option>
                    <option value="diskon">Pembayaran Diskon</option>
                  </select>
                </div>
              </div>

              <div class="row">
                <div class="col mb-4 col-lg-4">
                  <label class="form-label mb-2">Tagihan</label>
                  <div class="form-check">
                    <input type="checkbox" class="form-check-input pilihan" name="bayar[]" value="tagihan"
                      data-amount="{{ $invoice->tagihan ?? 0 }}" data-id="{{ $invoice->id }}">
                    <label class="form-check-label">
                      Rp {{ number_format($invoice->tagihan ?? 0, 0, ',', '.') }}
                    </label>
                  </div>
                </div>

                <div class="col mb-4 col-lg-4">
                  <label class="form-label mb-2">Biaya Tambahan</label>
                  <div class="form-check">
                    <input type="checkbox" class="form-check-input pilihan" name="bayar[]" value="tambahan"
                      data-amount="{{ $invoice->tambahan ?? 0 }}" data-id="{{ $invoice->id }}">
                    <label class="form-check-label">
                      Rp {{ number_format($invoice->tambahan ?? 0, 0, ',', '.') }}
                    </label>
                  </div>
                </div>

                <div class="col mb-4 col-lg-4">
                  <label class="form-label mb-2">Tunggakan</label>
                  <div class="form-check">
                    <input type="checkbox" class="form-check-input pilihan" name="bayar[]" value="tunggakan"
                      data-amount="{{ $invoice->tunggakan ?? 0 }}" data-id="{{ $invoice->id }}">
                    <label class="form-check-label">
                      Rp {{ number_format($invoice->tunggakan ?? 0, 0, ',', '.') }}
                    </label>
                  </div>
                </div>
                <div class="col mb-4 col-lg-4">
                  <label class="form-label mb-2">Sisa Saldo</label>
                  <div class="form-check">
                    <input type="checkbox" class="form-check-input pilihan" name="saldo" value="{{ $invoice->saldo }}"
                      data-amount="{{ $invoice->saldo ?? 0 }}" data-id="{{ $invoice->id }}" data-type="saldo">
                    <label class="form-check-label">
                      Rp {{ number_format($invoice->saldo ?? 0, 0, ',', '.') }}
                    </label>
                  </div>
                </div>
              </div>

              <div class="row">
                <div class="col-12 mb-4 col-lg-12">
                  <label class="form-label">Total</label>
                  <input type="text" id="total{{ $invoice->id }}" class="form-control" name="total" value="Rp 0" readonly>
                </div>
              </div>

              <div class="row g-2">
                <div class="col mb-4 col-lg-6">
                  <label class="form-label">Jumlah Bayar</label>
                  <input type="text" class="form-control" id="revenueAmount{{ $invoice->id }}" name="revenueAmount"
                    oninput="formatRupiah(this, {{ $invoice->id }})" placeholder="Masukkan jumlah bayar" required>
                  <input type="text" hidden id="raw{{ $invoice->id }}" name="jumlah_bayar">
                </div>
                <div class="col mb-4 col-lg-6">
                  <label class="form-label">Metode Pembayaran</label>
                  <select name="metode_id" class="form-select">
                    <option value="" selected disabled>Pilih Metode Pembayaran</option>
                    @foreach ($metode as $item)
                      <option value="{{ $item->nama_metode }}">{{$item->nama_metode}}</option>
                    @endforeach
                  </select>
                </div>
              </div>

              <div class="row">
                <div class="col mb-4 col-lg-12">
                  <label class="form-label">Bukti Pembayaran</label>
                  <input type="file" class="form-control" name="bukti_pembayaran">
                </div>
              </div>
              <div class="row">
                <div class="col mb-4 col-lg-12">
                  <label for="keteranganPembayaran" class="form-label">
                    Keterangan Pembayaran
                    <span class="text-muted">(Opsional)</span>
                  </label>
                  <textarea class="form-control" id="keteranganPembayaran" name="keterangan" rows="4"
                    placeholder="Masukkan keterangan pembayaran jika diperlukan"
                    aria-describedby="keteranganHelp"></textarea>
                  <div id="keteranganHelp" class="form-text">
                    Maksimal 500 karakter. Isi dengan informasi tambahan terkait pembayaran.
                  </div>
                </div>
              </div>
            </div>

            <div class="modal-footer gap-2">
              <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Close</button>
              <button type="submit" class="btn btn-outline-danger btn-sm" id="submitBtn{{ $invoice->id }}">
                <i class="bx bx-send me-1"></i>Confirm
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  @endforeach

  {{-- Modal Detail Invoice --}}
  @foreach ($invoices as $invoice)
    <div class="modal fade" id="detailInvoice{{ $invoice->id }}" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content shadow-sm">
          <div class="modal-header">
            <h5 class="modal-title d-flex align-items-center gap-2">
              <i class="bx bx-receipt text-primary fs-4"></i>
              <span>Detail Invoice - {{ $invoice->customer->nama_customer }}</span>
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
          </div>
          <hr>
          <div class="modal-body mb-3">
            <div class="row gy-3 gx-4">

              <div class="col-md-6">
                <label class="form-label fw-semibold text-muted">Customer</label>
                <div class="d-flex align-items-center gap-2 fs-6">
                  <i class="bx bx-user text-primary"></i>
                  <span class="text-dark" id="customerName">{{$invoice->customer->nama_customer}}</span>
                </div>
              </div>

              <div class="col-md-6">
                <label class="form-label fw-semibold text-muted">Paket</label>
                <div class="d-flex align-items-center gap-2 fs-6">
                  <i class="bx bx-package text-primary"></i>
                  <span class="text-dark" id="packageName">{{$invoice->paket->nama_paket}}</span>
                </div>
              </div>

              <div class="col-md-6">
                <label class="form-label fw-semibold text-muted">Tagihan</label>
                <div class="d-flex align-items-center gap-2 fs-6">
                  <i class="bx bx-money text-primary"></i>
                  <span class="text-dark" id="invoiceAmount">Rp {{ number_format($invoice->tagihan, 0, ',', '.') }}</span>
                </div>
              </div>

              <div class="col-md-6">
                <label class="form-label fw-semibold text-muted">Tagihan Tambahan</label>
                <div class="d-flex align-items-center gap-2 fs-6">
                  <i class="bx bx-plus-circle text-primary"></i>
                  <span class="text-dark" id="additionalAmount">Rp
                    {{ number_format($invoice->tambahan, 0, ',', '.') }}</span>
                </div>
              </div>

              <div class="col-md-6">
                <label class="form-label fw-semibold text-muted">Sisa Saldo</label>
                <div class="d-flex align-items-center gap-2 fs-6">
                  <i class="bx bx-wallet text-primary"></i>
                  <span class="text-dark" id="balanceAmount">Rp {{ number_format($invoice->saldo, 0, ',', '.') }}</span>
                </div>
              </div>

              <div class="col-md-6">
                <label class="form-label fw-semibold text-muted">Jatuh Tempo</label>
                <div class="d-flex align-items-center gap-2 fs-6">
                  <i class="bx bx-calendar text-primary"></i>
                  <span class="text-dark" id="dueDate">{{ date('d-m-Y', strtotime($invoice->jatuh_tempo)) }}</span>
                </div>
              </div>

              <div class="col-12">
                <label class="form-label fw-semibold text-muted">Status</label>
                <div class="d-flex align-items-center gap-2 fs-6">
                  <i class="bx bx-check-circle text-primary"></i>
                  <span class="text-dark" id="invoiceStatus">{{ $invoice->status->nama_status }}</span>
                </div>
              </div>

            </div>
          </div>
          <hr>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">
              <i class="bx bx-x me-1"></i> Tutup
            </button>
          </div>
        </div>
      </div>
    </div>
    <!-- Modal Custom Date Range -->
    <div class="modal fade" id="customDateModal" tabindex="-1" aria-labelledby="customDateModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <form action="{{ route('unpaid.range') }}" method="GET">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="customDateModalLabel">Export Invoice Belum Bayar</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <div class="mb-3">
                <label for="startDate" class="form-label">Tanggal Mulai</label>
                <input type="date" name="start_date" id="startDate" class="form-control" required>
              </div>
              <div class="mb-3">
                <label for="endDate" class="form-label">Tanggal Selesai</label>
                <input type="date" name="end_date" id="endDate" class="form-control" required>
              </div>
            </div>
            <div class="modal-footer gap-2">
              <button type="submit" class="btn btn-primary btn-sm">Export</button>
              <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
            </div>
          </div>
        </form>
      </div>
    </div>
  @endforeach

  <div id="ajaxModalsContainer"></div>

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


  {{-- Javascript --}}
  <script>
    function showLoadingOverlay(message) {
      // Loading animation disabled
    }
  </script>
  <script>
    let searchTimeout;
    let isLoading = false;

    // Initialize page
    document.addEventListener('DOMContentLoaded', function () {
      initializeSearch();
      initializeFilters();
      initializeEntriesPerPage();
      initializePendapatanFilter();
      initializeTooltips();

      // Load data otomatis dengan filter bulan default
      loadDataWithAjax(getCurrentPerPage(), 1);
    });

    // Initialize search functionality
    function initializeSearch() {
      const searchInput = document.getElementById('searchInput');

      if (searchInput) {
        searchInput.addEventListener('input', function () {
          clearTimeout(searchTimeout);
          searchTimeout = setTimeout(() => {
            // Reset ke page 1 saat search
            loadDataWithAjax(getCurrentPerPage(), 1);
          }, 800);
        });
      }
    }

    let tsAgen;

    // Initialize filter functionality
    function initializeFilters() {
      const bulanSelect = document.getElementById('bulan');
      const tahunSelect = document.getElementById('tahun');
      const agenSelect = document.getElementById('agen_id');

      if (bulanSelect) {
        bulanSelect.addEventListener('change', function () {
          // Reset ke page 1 saat filter berubah
          loadDataWithAjax(getCurrentPerPage(), 1);
        });
      }

      if (tahunSelect) {
        tahunSelect.addEventListener('change', function () {
          // Reset ke page 1 saat filter berubah
          loadDataWithAjax(getCurrentPerPage(), 1);
        });
      }

      if (agenSelect) {
        if (typeof TomSelect !== 'undefined') {
          tsAgen = new TomSelect('#agen_id', {
            create: false,
            allowEmptyOption: true,
            onChange: function (value) {
              // Reset ke page 1 saat filter berubah
              loadDataWithAjax(getCurrentPerPage(), 1);
            }
          });
        } else {
          agenSelect.addEventListener('change', function () {
            // Reset ke page 1 saat filter berubah
            loadDataWithAjax(getCurrentPerPage(), 1);
          });
        }
      }
    }

    // Initialize entries per page functionality
    function initializeEntriesPerPage() {
      const entriesSelect = document.getElementById('entriesPerPage');

      if (entriesSelect) {
        entriesSelect.addEventListener('change', function () {
          const selectedValue = this.value;
          loadDataWithAjax(selectedValue);
        });
      }
    }

    // Initialize pendapatan filter (jika ada)
    function initializePendapatanFilter() {
      const pendapatanElement = document.getElementById('pendapatan');

      if (pendapatanElement) {
        pendapatanElement.addEventListener('change', function () {
          const selectedValue = this.value;
          const invoiceTable = document.getElementById('invoiceTable');
          const revenueTable = document.getElementById('revenueTable');

          if (invoiceTable && revenueTable) {
            if (selectedValue === 'langganan') {
              invoiceTable.style.display = 'block';
              revenueTable.style.display = 'none';
            } else if (selectedValue === 'lain-lain') {
              invoiceTable.style.display = 'none';
              revenueTable.style.display = 'block';
            } else if (selectedValue === 'semua') {
              invoiceTable.style.display = 'block';
              revenueTable.style.display = 'block';
            } else {
              invoiceTable.style.display = 'none';
              revenueTable.style.display = 'none';
            }
          }
        });
      }
    }

    // Initialize Bootstrap tooltips
    function initializeTooltips() {
      const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
      if (typeof bootstrap !== 'undefined' && tooltipTriggerList.length > 0) {
        tooltipTriggerList.map(function (tooltipTriggerEl) {
          return new bootstrap.Tooltip(tooltipTriggerEl);
        });
      }
    }

    // Load data using AJAX with entries per page
    function loadDataWithAjax(perPage = 25, page = 1) {
      if (isLoading) return;

      showLoading();

      // Get current filter values
      const formData = new FormData(document.getElementById('filterForm'));
      const params = new URLSearchParams();

      // Add form data to params
      for (let [key, value] of formData.entries()) {
        if (value.trim() !== '') {
          params.append(key, value);
        }
      }

      // Add per_page and page parameters
      params.append('per_page', perPage);
      if (page > 1) {
        params.append('page', page);
      }

      // Make AJAX request
      fetch(`{{ route('pendapatan.ajax') }}?${params.toString()}`, {
        method: 'GET',
        headers: {
          'X-Requested-With': 'XMLHttpRequest',
          'Accept': 'application/json',
          'Content-Type': 'application/json',
        }
      })
        .then(response => {
          if (!response.ok) {
            return response.json().then(errorData => {
              throw new Error(errorData.message || `HTTP error! status: ${response.status}`);
            }).catch(() => {
              throw new Error(`HTTP error! status: ${response.status}`);
            });
          }
          return response.json();
        })
        .then(data => {
          if (data.success) {
            updateTableWithAjax(data.data.invoices, data.data.pagination);
            updateStatistics(data.data.statistics);
            updatePaginationWithAjax(data.data.pagination, perPage);

            // Update title with selected month and year
            const bulanSelect = document.getElementById('bulan');
            const tahunSelect = document.getElementById('tahun');
            const invoiceTitle = document.getElementById('invoice-title');
            if (bulanSelect && tahunSelect && invoiceTitle) {
              const selectedMonthOption = bulanSelect.options[bulanSelect.selectedIndex];
              const selectedYearOption = tahunSelect.options[tahunSelect.selectedIndex];
              const monthName = selectedMonthOption.text;
              const monthValue = selectedMonthOption.value;
              const yearName = selectedYearOption.text;
              const yearValue = selectedYearOption.value;

              let titleText = 'Daftar Invoice Customer';
              let titleParts = [];

              if (monthValue && monthValue !== '') {
                titleParts.push(monthName);
              }

              if (yearValue && yearValue !== '') {
                titleParts.push(yearName);
              }

              if (titleParts.length > 0) {
                titleText += ' - ' + titleParts.join(' ');
              }

              invoiceTitle.innerHTML = titleText;
            }

            // GENERATE MODAL DARI DATA AJAX
            generateModalsFromAjaxData(data.data.invoices);

            const totalVisible = perPage === 'all' ? data.data.invoices.length : Math.min(parseInt(perPage), data.data.invoices.length);
            showNotification(`Menampilkan ${totalVisible} entri`, 'success');
          } else {
            showNotification(data.message || 'Terjadi kesalahan', 'error');
          }
        })
        .catch(error => {
          console.error('AJAX Error:', error);
          showNotification('Terjadi kesalahan saat memuat data: ' + error.message, 'error');
        })
        .finally(() => {
          hideLoading();
        });
    }

    // GENERATE MODAL DARI DATA AJAX
    function generateModalsFromAjaxData(invoices) {
      const modalContainer = document.getElementById('ajaxModalsContainer');
      if (!modalContainer) return;

      // Hapus modal lama
      modalContainer.innerHTML = '';

      // Generate modal baru untuk setiap invoice
      invoices.forEach(invoice => {
        const modalHTML = createModalHTML(invoice);
        modalContainer.innerHTML += modalHTML;
      });

      // Re-initialize modal event listeners
      initializeModalEventListeners();
    }

    // CREATE MODAL HTML DARI DATA INVOICE
    function createModalHTML(invoice) {
      const jatuhTempo = invoice.jatuh_tempo ? new Date(invoice.jatuh_tempo).toISOString().split('T')[0] : '';

      return `
                                                                                                                      <div class="modal fade" id="konfirmasiPembayaran${invoice.id}" tabindex="-1" aria-hidden="true">
                                                                                                                          <div class="modal-dialog modal-dialog-centered" role="document">
                                                                                                                              <div class="modal-content">
                                                                                                                                  <div class="modal-header border-bottom">
                                                                                                                                      <h5 class="modal-title mb-6">
                                                                                                                                          <i class="bx bx-wallet me-2 text-danger"></i>
                                                                                                                                          Konfirmasi Pembayaran <span class="text-danger fw-bold">${invoice.customer?.nama_customer || 'N/A'}</span>
                                                                                                                                      </h5>
                                                                                                                                      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                                                                                                  </div>
                                                                                                                                  <form action="/request/pembayaran/${invoice.id}" method="POST" enctype="multipart/form-data">
                                                                                                                                      @csrf
                                                                                                                                      <div class="modal-body">
                                                                                                                                          <input type="hidden" name="invoice_id" value="${invoice.id}">

                                                                                                                                          <div class="row">
                                                                                                                                              <div class="col mb-4">
                                                                                                                                                  <label class="form-label">Tanggal Jatuh Tempo</label>
                                                                                                                                                  <input type="date" class="form-control" value="${jatuhTempo}" readonly>
                                                                                                                                              </div>
                                                                                                                                          </div>

                                                                                                                                          <div class="row">
                                                                                                                                              <div class="col mb-4">
                                                                                                                                                  <label class="form-label">Tipe Pembayaran</label>
                                                                                                                                                  <select name="tipe_pembayaran" class="form-select" required>
                                                                                                                                                      <option value="">Pilih Tipe Pembayaran</option>
                                                                                                                                                      <option value="reguler">Pembayaran Reguler</option>
                                                                                                                                                      <option value="diskon">Pembayaran Diskon</option>
                                                                                                                                                  </select>
                                                                                                                                              </div>
                                                                                                                                          </div>

                                                                                                                                          <div class="row">
                                                                                                                                              <div class="col mb-4 col-lg-4">
                                                                                                                                                  <label class="form-label mb-2">Tagihan</label>
                                                                                                                                                  <div class="form-check">
                                                                                                                                                      <input type="checkbox"
                                                                                                                                                             class="form-check-input pilihan"
                                                                                                                                                             name="bayar[]"
                                                                                                                                                             value="tagihan"
                                                                                                                                                             data-amount="${invoice.tagihan || 0}"
                                                                                                                                                             data-id="${invoice.id}">
                                                                                                                                                      <label class="form-check-label">
                                                                                                                                                          Rp ${formatNumber(invoice.tagihan || 0)}
                                                                                                                                                      </label>
                                                                                                                                                  </div>
                                                                                                                                              </div>

                                                                                                                                              <div class="col mb-4 col-lg-4">
                                                                                                                                                  <label class="form-label mb-2">Biaya Tambahan</label>
                                                                                                                                                  <div class="form-check">
                                                                                                                                                      <input type="checkbox"
                                                                                                                                                             class="form-check-input pilihan"
                                                                                                                                                             name="bayar[]"
                                                                                                                                                             value="tambahan"
                                                                                                                                                             data-amount="${invoice.tambahan || 0}"
                                                                                                                                                             data-id="${invoice.id}">
                                                                                                                                                      <label class="form-check-label">
                                                                                                                                                          Rp ${formatNumber(invoice.tambahan || 0)}
                                                                                                                                                      </label>
                                                                                                                                                  </div>
                                                                                                                                              </div>

                                                                                                                                              <div class="col mb-4 col-lg-4">
                                                                                                                                                  <label class="form-label mb-2">Tunggakan</label>
                                                                                                                                                  <div class="form-check">
                                                                                                                                                      <input type="checkbox"
                                                                                                                                                             class="form-check-input pilihan"
                                                                                                                                                             name="bayar[]"
                                                                                                                                                             value="tunggakan"
                                                                                                                                                             data-amount="${invoice.tunggakan || 0}"
                                                                                                                                                             data-id="${invoice.id}">
                                                                                                                                                      <label class="form-check-label">
                                                                                                                                                          Rp ${formatNumber(invoice.tunggakan || 0)}
                                                                                                                                                      </label>
                                                                                                                                                  </div>
                                                                                                                                              </div>
                                                                                                                                              <div class="col mb-4 col-lg-4">
                                                                                                                                                  <label class="form-label mb-2">Sisa Saldo</label>
                                                                                                                                                  <div class="form-check">
                                                                                                                                                      <input type="checkbox"
                                                                                                                                                          class="form-check-input pilihan"
                                                                                                                                                          name="saldo"
                                                                                                                                                          value="${invoice.saldo || 0}"
                                                                                                                                                          data-amount="${invoice.saldo || 0}"
                                                                                                                                                          data-id="${invoice.id}"
                                                                                                                                                          data-type="saldo">
                                                                                                                                                      <label class="form-check-label">
                                                                                                                                                          Rp ${formatNumber(invoice.saldo || 0)}
                                                                                                                                                      </label>
                                                                                                                                                  </div>
                                                                                                                                              </div>
                                                                                                                                          </div>

                                                                                                                                          <div class="row">
                                                                                                                                              <div class="col-12 mb-4 col-lg-12">
                                                                                                                                                  <label class="form-label">Total</label>
                                                                                                                                                  <input type="text" id="total${invoice.id}" class="form-control" name="total" value="Rp 0" readonly>
                                                                                                                                              </div>
                                                                                                                                          </div>

                                                                                                                                          <div class="row g-2">
                                                                                                                                              <div class="col mb-4 col-lg-6">
                                                                                                                                                  <label class="form-label">Jumlah Bayar</label>
                                                                                                                                                  <input type="text" class="form-control" id="revenueAmount${invoice.id}" name="revenueAmount" oninput="formatRupiah(this, ${invoice.id})" placeholder="Masukkan jumlah bayar" required>
                                                                                                                                                  <input type="hidden" id="raw${invoice.id}" name="jumlah_bayar">
                                                                                                                                              </div>
                                                                                                                                              <div class="col mb-4 col-lg-6">
                                                                                                                                                  <label class="form-label">Metode Pembayaran</label>
                                                                                                                                                  <select name="metode_id" class="form-select">
                                                                                                                                                      <option value="" selected disabled>Pilih Metode Pembayaran</option>
                                                                                                                                                      ${generateMetodeOptions()}
                                                                                                                                                  </select>
                                                                                                                                              </div>
                                                                                                                                          </div>

                                                                                                                                          <div class="row">
                                                                                                                                              <div class="col mb-4 col-lg-12">
                                                                                                                                                  <label class="form-label">Bukti Pembayaran</label>
                                                                                                                                                  <input type="file" class="form-control" name="bukti_pembayaran">
                                                                                                                                              </div>
                                                                                                                                          </div>
                                                                                                                                          <div class="row">
                                                                                                                                              <div class="col mb-4 col-lg-12">
                                                                                                                                                  <label for="keteranganPembayaran" class="form-label">
                                                                                                                                                      Keterangan Pembayaran
                                                                                                                                                      <span class="text-muted">(Opsional)</span>
                                                                                                                                                  </label>
                                                                                                                                                  <textarea
                                                                                                                                                      class="form-control"
                                                                                                                                                      id="keteranganPembayaran"
                                                                                                                                                      name="keterangan"
                                                                                                                                                      rows="4"
                                                                                                                                                      placeholder="Masukkan keterangan pembayaran jika diperlukan"
                                                                                                                                                      aria-describedby="keteranganHelp"
                                                                                                                                                  ></textarea>
                                                                                                                                                  <div id="keteranganHelp" class="form-text">
                                                                                                                                                      Maksimal 500 karakter. Isi dengan informasi tambahan terkait pembayaran.
                                                                                                                                                  </div>
                                                                                                                                              </div>
                                                                                                                                          </div>
                                                                                                                                      </div>

                                                                                                                                      <div class="modal-footer gap-2">
                                                                                                                                          <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Close</button>
                                                                                                                                          <button type="submit" class="btn btn-outline-danger btn-sm">
                                                                                                                                              <i class="bx bx-send me-1"></i>Confirm
                                                                                                                                          </button>
                                                                                                                                      </div>
                                                                                                                                  </form>
                                                                                                                              </div>
                                                                                                                          </div>
                                                                                                                      </div>
                                                                                                                      `;
    }

    // GENERATE METODE OPTIONS (gunakan data dari PHP yang sudah ada di page)
    function generateMetodeOptions() {
      // Anda bisa mengembalikan string kosong, atau jika perlu bisa ditambahkan logic
      // untuk generate options dari data yang sudah ada.
      let optionsHTML = '';
      @foreach ($metode as $item)
        optionsHTML += `<option value="{{ $item->nama_metode }}">{{ $item->nama_metode }}</option>`;
      @endforeach
                                                                                                                      return optionsHTML;
    }

    // INITIALIZE MODAL EVENT LISTENERS
    function initializeModalEventListeners() {
      // Re-initialize checkbox calculations untuk modal yang baru
      document.querySelectorAll(".pilihan").forEach(function (checkbox) {
        checkbox.addEventListener("change", function () {
          const invoiceId = this.getAttribute("data-id");
          recalcTotalModal(invoiceId);
        });
      });
    }

    // RECALC TOTAL UNTUK MODAL (VERSI UPDATE)
    function recalcTotalModal(invoiceId) {
      let total = 0;

      const checkedItems = document.querySelectorAll('.pilihan[data-id="' + invoiceId + '"]:checked:not([data-type="saldo"])');
      checkedItems.forEach(function (item) {
        const amount = parseInt(item.getAttribute("data-amount")) || 0;
        total += amount;
      });

      const saldoCb = document.querySelector('.pilihan[data-id="' + invoiceId + '"][data-type="saldo"]');
      if (saldoCb && saldoCb.checked) {
        const saldoAmount = parseInt(saldoCb.getAttribute("data-amount")) || parseInt(saldoCb.value) || 0;
        total = Math.max(total - saldoAmount, 0);
      }

      const totalInput = document.getElementById("total" + invoiceId);
      if (totalInput) totalInput.value = "Rp " + (total || 0).toLocaleString("id-ID");
    }

    // Di function updateTableWithAjax
    function updateTableWithAjax(invoices, pagination) {
      const tableBody = document.getElementById('tableBody');

      if (!tableBody) return;

      if (invoices.length === 0) {
        tableBody.innerHTML = `
                                                                                                                              <tr>
                                                                                                                                  <td colspan="11" class="text-center py-5">
                                                                                                                                      <div class="d-flex flex-column align-items-center">
                                                                                                                                          <i class="bx bx-receipt text-muted" style="font-size: 3rem;"></i>
                                                                                                                                          <h5 class="text-dark mt-3 mb-2">Tidak ada data</h5>
                                                                                                                                          <p class="text-muted mb-0">Belum ada data invoice yang tersedia</p>
                                                                                                                                      </div>
                                                                                                                                  </td>
                                                                                                                              </tr>
                                                                                                                          `;
        return;
      }

      let tableHTML = '';
      invoices.forEach((invoice, index) => {
        let rowNumber;
        if (pagination) {
          const startIndex = ((pagination.current_page - 1) * pagination.per_page) + 1;
          rowNumber = startIndex + index;
        } else {
          rowNumber = index + 1;
        }

        // PERBAIKAN: Safe access untuk nested properties
        const customer = invoice.customer || {};
        const customerName = customer.nama_customer || 'N/A';
        const customerAddress = customer.alamat || '';
        const isCustomerDeleted = customer.deleted_at !== null && customer.deleted_at !== undefined;

        const paket = invoice.paket || {};
        const packageName = paket.nama_paket || 'N/A';

        const status = invoice.status || {};

        tableHTML += `
                                                                                                                              <tr class="${isCustomerDeleted ? 'bg-danger bg-opacity-10' : ''}">
                                                                                                                                  <td>
                                                                                                                                    <button class="btn btn-sm btn-link p-0 me-2 collapse-toggle"
                                                                                                                                            data-bs-toggle="collapse"
                                                                                                                                            data-bs-target="#detail-${invoice.id}"
                                                                                                                                            aria-expanded="false"
                                                                                                                                            style="text-decoration: none;">
                                                                                                                                        <i class="bx bx-plus-circle text-primary"></i>
                                                                                                                                    </button>
                                                                                                                                  </td>
                                                                                                                                  <td class="fw-medium">
                                                                                                                                      <span>${rowNumber}</span>
                                                                                                                                  </td>
                                                                                                                                  <td>
                                                                                                                                      <div>
                                                                                                                                          <div class="fw-medium text-dark">${customerName}</div>
                                                                                                                                          <small class="text-muted">${customerAddress.substring(0, 30)}${customerAddress.length > 30 ? '...' : ''}</small>
                                                                                                                                      </div>
                                                                                                                                  </td>
                                                                                                                                  <td>
                                                                                                                                      <span class="badge bg-info bg-opacity-10 text-primary">
                                                                                                                                          ${packageName}
                                                                                                                                      </span>
                                                                                                                                      ${isCustomerDeleted ? '<span class="badge bg-label-danger mt-2">Deaktivasi</span>' : ''}
                                                                                                                                  </td>
                                                                                                                                  <td>
                                                                                                                                      <div class="d-flex align-items-center">
                                                                                                                                          <i class="bx bx-money text-secondary me-2"></i>
                                                                                                                                          <span class="fw-bold text-secondary">
                                                                                                                                              Rp ${formatNumber(invoice.tagihan || 0)}
                                                                                                                                          </span>
                                                                                                                                      </div>
                                                                                                                                  </td>
                                                                                                                                  <td>
                                                                                                                                      <div class="d-flex align-items-center">
                                                                                                                                          <i class="bx bx-plus-circle text-warning me-2"></i>
                                                                                                                                          <span class="fw-semibold text-warning">
                                                                                                                                              Rp ${formatNumber(invoice.tambahan || 0)}
                                                                                                                                          </span>
                                                                                                                                      </div>
                                                                                                                                  </td>
                                                                                                                                  <td>
                                                                                                                                      <div class="d-flex align-items-center">
                                                                                                                                          <i class="bx bx-plus-circle text-warning me-2"></i>
                                                                                                                                          <span class="fw-semibold text-warning">
                                                                                                                                              Rp ${formatNumber(invoice.tunggakan || 0)}
                                                                                                                                          </span>
                                                                                                                                      </div>
                                                                                                                                  </td>
                                                                                                                                  <td>
                                                                                                                                      <div class="d-flex align-items-center">
                                                                                                                                          <i class="bx bx-wallet text-success me-2"></i>
                                                                                                                                          <span class="fw-semibold text-dark">
                                                                                                                                              Rp ${formatNumber(invoice.saldo || 0)}
                                                                                                                                          </span>
                                                                                                                                      </div>
                                                                                                                                  </td>
                                                                                                                                  <td style="font-size: 14px;">
                                                                                                                                      <div class="d-flex align-items-center">
                                                                                                                                          <i class="bx bx-calendar text-danger me-2"></i>
                                                                                                                                          ${formatDate(invoice.jatuh_tempo)}
                                                                                                                                      </div>
                                                                                                                                  </td>
                                                                                                                                  <td>
                                                                                                                                      ${getStatusBadge(status)}
                                                                                                                                  </td>
                                                                                                                                  <td>
                                                                                                                                      <div class="d-flex gap-2">
                                                                                                                                          ${getActionButtons(invoice, customer)}
                                                                                                                                      </div>
                                                                                                                                  </td>
                                                                                                                              </tr>
                                                                                                                              <!-- Collapsible Detail Row -->
                                                                                                                            <tr class="collapse" id="detail-${invoice.id}">
                                                                                                                                <td colspan="11">
                                                                                                                                    <div class="p-3">
                                                                                                                                        <div class="row g-3">
                                                                                                                                          <div class="col-md-6">
                                                                                                                                              <small class="text-muted d-block">Link Pembayaran</small>
                                                                                                                                              <div class="d-flex align-items-center gap-2">
                                                                                                                                                  <input type="text" class="form-control form-control-sm"
                                                                                                                                                         value="${window.location.origin}/payment/invoice/${invoice.encrypted_customer_id || invoice.customer_id}"
                                                                                                                                                         id="paymentLink${invoice.id}"
                                                                                                                                                         readonly>
                                                                                                                                                  <button class="btn btn-sm btn-primary"
                                                                                                                                                          onclick="copyToClipboard('paymentLink${invoice.id}')"
                                                                                                                                                          data-bs-toggle="tooltip"
                                                                                                                                                          title="Copy Link">
                                                                                                                                                      <i class="bx bx-copy"></i>
                                                                                                                                                  </button>
                                                                                                                                              </div>
                                                                                                                                          </div>
                                                                                                                                            ${invoice.keterangan ? `
                                                                                                                                            <div class="col-md-12">
                                                                                                                                                <small class="text-muted d-block">Keterangan</small>
                                                                                                                                                <strong>${invoice.keterangan}</strong>
                                                                                                                                            </div>
                                                                                                                                            ` : ''}
                                                                                                                                        </div>
                                                                                                                                    </div>
                                                                                                                                </td>
                                                                                                                            </tr>
                                                                                                                        `;
      });

      tableBody.innerHTML = tableHTML;
      initializeTooltips();
    }

    // Update pagination with AJAX data
    function updatePaginationWithAjax(pagination, perPage) {
      const paginationContainer = document.querySelector('.p-4.border-top');

      if (!paginationContainer) return;

      if (perPage === 'all') {
        paginationContainer.style.display = 'block';
        const totalRecords = pagination ? pagination.total : 0;
        paginationContainer.innerHTML = `
                                                                                                                              <div class="d-flex justify-content-center">
                                                                                                                                  <div class="text-muted small">
                                                                                                                                      Menampilkan semua ${formatNumber(totalRecords)} data
                                                                                                                                  </div>
                                                                                                                              </div>
                                                                                                                          `;
        return;
      }

      if (!pagination) {
        paginationContainer.style.display = 'none';
        return;
      }

      paginationContainer.style.display = 'block';

      const fromRecord = pagination.from || 0;
      const toRecord = pagination.to || 0;
      const totalRecords = pagination.total || 0;

      let paginationHTML = `
                                                                                                                          <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-3">
                                                                                                                              <div class="text-muted small">
                                                                                                                                  Menampilkan data ${fromRecord} sampai ${toRecord} dari ${formatNumber(totalRecords)} data
                                                                                                                              </div>
                                                                                                                              <div>
                                                                                                                                  <nav aria-label="Page navigation">
                                                                                                                                      <ul class="pagination pagination-sm justify-content-center mb-0">
                                                                                                                      `;

      if (pagination.current_page > 1) {
        paginationHTML += `<li class="page-item">
                                                                                                                              <a class="page-link ajax-pagination" href="#" data-page="${pagination.current_page - 1}">‹ Previous</a>
                                                                                                                          </li>`;
      } else {
        paginationHTML += `<li class="page-item disabled">
                                                                                                                              <span class="page-link">‹ Previous</span>
                                                                                                                          </li>`;
      }

      const startPage = Math.max(1, pagination.current_page - 2);
      const endPage = Math.min(pagination.last_page, pagination.current_page + 2);

      if (startPage > 1) {
        paginationHTML += `<li class="page-item">
                                                                                                                              <a class="page-link ajax-pagination" href="#" data-page="1">1</a>
                                                                                                                          </li>`;
        if (startPage > 2) {
          paginationHTML += `<li class="page-item disabled"><span class="page-link">...</span></li>`;
        }
      }

      for (let i = startPage; i <= endPage; i++) {
        if (i === pagination.current_page) {
          paginationHTML += `<li class="page-item active">
                                                                                                                                  <span class="page-link">${i}</span>
                                                                                                                              </li>`;
        } else {
          paginationHTML += `<li class="page-item">
                                                                                                                                  <a class="page-link ajax-pagination" href="#" data-page="${i}">${i}</a>
                                                                                                                              </li>`;
        }
      }

      if (endPage < pagination.last_page) {
        if (endPage < pagination.last_page - 1) {
          paginationHTML += `<li class="page-item disabled"><span class="page-link">...</span></li>`;
        }
        paginationHTML += `<li class="page-item">
                                                                                                                              <a class="page-link ajax-pagination" href="#" data-page="${pagination.last_page}">${pagination.last_page}</a>
                                                                                                                          </li>`;
      }

      if (pagination.current_page < pagination.last_page) {
        paginationHTML += `<li class="page-item">
                                                                                                                              <a class="page-link ajax-pagination" href="#" data-page="${pagination.current_page + 1}">Next ›</a>
                                                                                                                          </li>`;
      } else {
        paginationHTML += `<li class="page-item disabled">
                                                                                                                              <span class="page-link">Next ›</span>
                                                                                                                          </li>`;
      }

      paginationHTML += `
                                                                                                                                      </ul>
                                                                                                                                  </nav>
                                                                                                                              </div>
                                                                                                                          </div>
                                                                                                                      `;

      paginationContainer.innerHTML = paginationHTML;

      const paginationLinks = paginationContainer.querySelectorAll('.ajax-pagination');
      paginationLinks.forEach(link => {
        link.addEventListener('click', function (e) {
          e.preventDefault();
          const page = this.getAttribute('data-page');
          loadDataWithAjax(getCurrentPerPage(), page);
        });
      });
    }

    // Get current per page value
    function getCurrentPerPage() {
      const entriesSelect = document.getElementById('entriesPerPage');
      return entriesSelect ? entriesSelect.value : 25;
    }

    // Update statistics cards
    function updateStatistics(stats) {
      const totalRevenueElement = document.getElementById('totalRevenueValue');
      if (totalRevenueElement) {
        totalRevenueElement.textContent = `Rp ${formatNumber(stats.totalRevenue || 0)}`;
      }

      const monthlyRevenueElement = document.getElementById('monthlyRevenueValue');
      if (monthlyRevenueElement) {
        monthlyRevenueElement.textContent = `Rp ${formatNumber(stats.monthlyRevenue || 0)}`;
      }

      const pendingRevenueElement = document.getElementById('pendingRevenueValue');
      if (pendingRevenueElement) {
        pendingRevenueElement.textContent = `Rp ${formatNumber(stats.pendingRevenue || 0)}`;
      }

      const totalInvoicesElement = document.getElementById('totalInvoicesValue');
      if (totalInvoicesElement) {
        totalInvoicesElement.textContent = formatNumber(stats.totalInvoices || 0);
      }
    }

    // Helper function to format numbers
    function formatNumber(number) {
      return new Intl.NumberFormat('id-ID').format(number);
    }

    // Helper function to format dates
    function formatDate(dateString) {
      if (!dateString) return '';
      const date = new Date(dateString);
      return date.toLocaleDateString('id-ID', {
        month: 'long',
      });
    }

    // Helper function to format date with time
    function formatDateTime(dateString) {
      if (!dateString) return 'N/A';
      const date = new Date(dateString);
      const day = String(date.getDate()).padStart(2, '0');
      const month = date.toLocaleDateString('id-ID', {
        month: 'short'
      });
      const year = date.getFullYear();
      const hours = String(date.getHours()).padStart(2, '0');
      const minutes = String(date.getMinutes()).padStart(2, '0');
      return `${day} ${month} ${year} ${hours}:${minutes}`;
    }

    // Helper function to get status badge
    function getStatusBadge(status) {
      if (!status) return '<span class="status-badge bg-secondary bg-opacity-10 text-secondary">N/A</span>';

      if (status.nama_status === 'Sudah Bayar') {
        return `
                                                                                                                              <span class="status-badge bg-success bg-opacity-10 text-success">
                                                                                                                                  <i class="bx bx-check-circle"></i>
                                                                                                                                  ${status.nama_status}
                                                                                                                              </span>
                                                                                                                          `;
      } else if (status.nama_status === 'Belum Bayar') {
        return `
                                                                                                                              <span class="status-badge bg-danger bg-opacity-10 text-danger">
                                                                                                                                  <i class="bx bx-x-circle"></i>
                                                                                                                                  ${status.nama_status}
                                                                                                                              </span>
                                                                                                                          `;
      } else if (status.nama_status === 'Menunggu') {
        return `
                                                                                                                              <span class="status-badge bg-warning bg-opacity-10 text-warning">
                                                                                                                                  <i class="bx bx-time-five"></i>
                                                                                                                                  ${status.nama_status}
                                                                                                                              </span>
                                                                                                                          `;
      }

      return `<span class="status-badge bg-secondary bg-opacity-10 text-secondary">${status.nama_status}</span>`;
    }

    // Helper function to get action buttons
    function getActionButtons(invoice) {
      let buttons = '';

      if (invoice.status && invoice.status.nama_status === 'Belum Bayar') {
        buttons += `
                                                                                                                              <button class="action-btn bg-success bg-opacity-10 text-success btn-sm
                                                                                                                                  ${invoice.customer?.trashed ? 'disabled' : ''}"
                                                                                                                                  data-bs-target="#konfirmasiPembayaran${invoice.id}"
                                                                                                                                  data-bs-toggle="modal"
                                                                                                                                  ${invoice.customer?.trashed ? 'disabled' : ''}>
                                                                                                                                  <i class="bx bx-money"></i>
                                                                                                                              </button>
                                                                                                                              <a href="/riwayatPembayaran/${invoice.customer_id}"
                                                                                                                                 class="action-btn btn-sm bg-secondary bg-opacity-10 text-secondary
                                                                                                                                 ${invoice.customer?.trashed ? 'disabled' : ''}"
                                                                                                                                 data-bs-toggle="tooltip"
                                                                                                                                 data-bs-placement="bottom"
                                                                                                                                 title="History Pembayaran">
                                                                                                                                  <i class="bx bx-history"></i>
                                                                                                                              </a>
                                                                                                                          `;
      }

      const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

      buttons += `
                                                                                                                          <a href="/kirim/invoice/${invoice.id}"
                                                                                                                             class="action-btn bg-warning bg-opacity-10 text-warning btn-sm
                                                                                                                             ${invoice.customer?.trashed ? 'disabled' : ''}"
                                                                                                                             data-bs-toggle="tooltip"
                                                                                                                             data-bs-placement="bottom"
                                                                                                                             title="Kirim Invoice"
                                                                                                                             ${invoice.customer?.trashed ? 'onclick="return false;"' : ''}>
                                                                                                                              <i class="bx bx-message"></i>
                                                                                                                          </a>
                                                                                                                          <form action="/tripay/sync-payment/${invoice.id}" method="POST" style="display:inline">
                                                                                                                              <input type="hidden" name="_token" value="${csrfToken}">
                                                                                                                              <button type="submit"
                                                                                                                                  class="action-btn bg-danger bg-opacity-10 text-danger btn-sm
                                                                                                                                  ${invoice.customer?.trashed ? 'disabled' : ''}"
                                                                                                                                  data-bs-toggle="tooltip"
                                                                                                                                  data-bs-placement="bottom"
                                                                                                                                  title="Sync Payment"
                                                                                                                                  ${invoice.customer?.trashed ? 'disabled' : ''}>
                                                                                                                                  <i class="bx bx-cart"></i>
                                                                                                                              </button>
                                                                                                                          </form>
                                                                                                                      `;

      return buttons;
    }

    // Loading handlers
    function showLoading() {
      isLoading = true;
    }

    function hideLoading() {
      isLoading = false;
    }

    // Show notification
    function showNotification(message, type = 'info') {
      const notification = document.createElement('div');
      notification.className = `position-fixed top-0 end-0 p-3`;
      notification.style.zIndex = '9999';
      notification.style.marginTop = '20px';
      notification.style.marginRight = '20px';

      const alertClass = type === 'error' ? 'alert-danger' :
        type === 'success' ? 'alert-success' : 'alert-primary';

      notification.innerHTML = `
                                                                                                                          <div class="alert ${alertClass} alert-dismissible fade show" role="alert">
                                                                                                                              <i class="bx ${type === 'error' ? 'bx-error' :
          type === 'success' ? 'bx-check' :
            'bx-info-circle'
        } me-2"></i>
                                                                                                                              ${message}
                                                                                                                              <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                                                                                                          </div>
                                                                                                                      `;

      document.body.appendChild(notification);

      setTimeout(() => {
        if (notification.parentElement) {
          notification.remove();
        }
      }, 5000);
    }

    // Handle pagination clicks
    document.addEventListener('click', function (e) {
      if (e.target.closest('.ajax-pagination')) {
        e.preventDefault();
        const link = e.target.closest('.ajax-pagination');
        const page = link.getAttribute('data-page');
        loadDataWithAjax(getCurrentPerPage(), page);
      }
    });

    // Format input as Rupiah currency
    function formatRupiah(el, id) {
      let angka = el.value.replace(/[^0-9]/g, '');
      let number = parseInt(angka, 10) || 0;

      el.value = number.toLocaleString('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0
      });

      const rawInput = document.getElementById('raw' + id);
      if (rawInput) {
        rawInput.value = number;
      }
    }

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
            } catch (parseErr) {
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
        } catch (e) {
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
        } catch (e) {
          // Abaikan jika sessionStorage tidak tersedia
        }
      }

      function clearCheckpoint(bulan, tahun) {
        try {
          sessionStorage.removeItem(getCheckpointKey(bulan, tahun));
        } catch (e) {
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
          title: 'Kirim Invoice Massal?',
          text: `Pesan tagihan akan dikirimkan via WhatsApp ke pelanggan yang berstatus 'Belum Bayar' pada bulan ${bulanText} ${tahunText}.`,
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#3085d6',
          cancelButtonColor: '#d33',
          confirmButtonText: 'Ya, Kirim Sekarang!',
          cancelButtonText: 'Batal',
          topLayer: true,
        }).then((result) => {
          if (result.isConfirmed) {
            confirmMassSend(bulan, tahun);
          }
        });
      });
    });
  </script>

  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script>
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
        // Gunakan aria-disabled agar tombol toolbar tetap focusable oleh keyboard/screen reader.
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

      // Light-dismiss klik di luar dialog (pointerdown + pointerup agar drag seleksi teks tidak menutup dialog).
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
  <script>
    // GANTI kode event listener SweetAlert yang lama dengan ini:

    // Event delegation untuk handle tombol konfirmasi
    document.addEventListener('click', function (e) {
      // Cek apakah yang diklik adalah tombol submit dalam modal konfirmasi
      if (e.target && (e.target.matches('button[type="submit"]') ||
        e.target.closest('button[type="submit"]'))) {

        const button = e.target.matches('button[type="submit"]') ? e.target : e.target.closest('button[type="submit"]');
        const form = button.closest('form');

        // Pastikan ini adalah form konfirmasi pembayaran
        if (form && form.action.includes('/request/pembayaran/')) {
          e.preventDefault();

          const modal = form.closest('.modal');
          const invoiceId = modal.id.replace('konfirmasiPembayaran', '');

          // Ambil data dari form
          const customerNameElement = modal.querySelector('.modal-title .fw-bold');
          const customerName = customerNameElement ? customerNameElement.textContent : 'Customer';

          const paymentPeriodEl = form.querySelector('input[type="date"]');
          const paymentPeriod = paymentPeriodEl ?
            new Date(paymentPeriodEl.value).toLocaleDateString('id-ID', { month: 'long', year: 'numeric' }) :
            'N/A';

          const paymentAmountInput = form.querySelector(`#raw${invoiceId}`);
          const paymentAmount = paymentAmountInput ? paymentAmountInput.value : '0';

          // Ambil Tipe Pembayaran
          const paymentTypeSelect = form.querySelector('select[name="tipe_pembayaran"]');
          const paymentType = paymentTypeSelect ? paymentTypeSelect.options[paymentTypeSelect.selectedIndex].text : 'N/A';

          // Ambil Paket Langganan dari baris tabel
          const packageName = button.closest('tr')?.querySelector('.badge.bg-opacity-10.text-primary')?.textContent.trim() || 'N/A';
          // Hitung komponen pembayaran
          let billAmount = 0;
          let additionalAmount = 0;
          let arrearsAmount = 0;
          let balanceUsed = 0;

          const tagihanCheckbox = form.querySelector('input[value="tagihan"]:checked');
          if (tagihanCheckbox) billAmount = parseFloat(tagihanCheckbox.dataset.amount) || 0;

          const tambahanCheckbox = form.querySelector('input[value="tambahan"]:checked');
          if (tambahanCheckbox) additionalAmount = parseFloat(tambahanCheckbox.dataset.amount) || 0;

          const tunggakanCheckbox = form.querySelector('input[value="tunggakan"]:checked');
          if (tunggakanCheckbox) arrearsAmount = parseFloat(tunggakanCheckbox.dataset.amount) || 0;

          const saldoCheckbox = form.querySelector('input[name="saldo"]:checked');
          if (saldoCheckbox) balanceUsed = parseFloat(saldoCheckbox.dataset.amount) || 0;

          // Fungsi format Rupiah
          const toRupiah = (num) => `Rp ${parseInt(num || 0).toLocaleString('id-ID')}`;

          // Konten konfirmasi
          const confirmationHtml = `
                                                                                                                                  <div class="text-start p-3">
                                                                                                                                      <p><strong>Nama Pelanggan:</strong> ${customerName}</p>
                                                                                                                                      <p><strong>Tipe Pembayaran:</strong> ${paymentType}</p>
                                                                                                                                      <p><strong>Periode Bayar:</strong> ${paymentPeriod}</p>
                                                                                                                                      <hr>
                                                                                                                                      <p><strong>Tagihan:</strong> ${toRupiah(billAmount)}</p>
                                                                                                                                      <p><strong>Tambahan:</strong> ${toRupiah(additionalAmount)}</p>
                                                                                                                                      <p><strong>Tunggakan:</strong> ${toRupiah(arrearsAmount)}</p>
                                                                                                                                      <p><strong>Saldo Digunakan:</strong> ${toRupiah(balanceUsed)}</p>
                                                                                                                                      <hr>
                                                                                                                                      <p class="fs-5 fw-bold"><strong>Jumlah Bayar:</strong> ${toRupiah(paymentAmount)}</p>
                                                                                                                                  </div>
                                                                                                                              `;

          // Tampilkan SweetAlert
          Swal.fire({
            title: 'Konfirmasi Pembayaran',
            html: confirmationHtml,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, Proses Pembayaran!',
            cancelButtonText: 'Batal',
            topLayer: true,
            customClass: {
              popup: 'sweetalert-custom'
            }
          }).then((result) => {
            if (result.isConfirmed) {
              showLoadingOverlay('Memproses pembayaran...');
              // Submit form setelah konfirmasi
              form.submit();
            }
          });
        }
      }
    });

    // Fungsi untuk menghitung ulang total pada modal
    function recalcTotal(invoiceId) {
      let total = 0;
      const modal = document.getElementById(`konfirmasiPembayaran${invoiceId}`);
      if (!modal) return;

      // 1. Jumlahkan semua item yang dipilih (kecuali saldo)
      modal.querySelectorAll('.pilihan:checked:not([data-type="saldo"])').forEach(item => {
        total += parseFloat(item.dataset.amount) || 0;
      });

      // 2. Kurangi dengan saldo jika dipilih
      const saldoCheckbox = modal.querySelector('.pilihan[data-type="saldo"]:checked');
      if (saldoCheckbox) {
        const saldoAmount = parseFloat(saldoCheckbox.dataset.amount) || 0;
        total = Math.max(0, total - saldoAmount);
      }

      // 3. Tampilkan total
      const totalInput = modal.querySelector(`#total${invoiceId}`);
      if (totalInput) {
        totalInput.value = `Rp ${total.toLocaleString('id-ID')}`;
      }
    }

    // Toggle icon for collapse (for both initial load and AJAX loaded rows)
    $(document).on('show.bs.collapse', '[id^="detail-"]', function () {
      const button = $(this).prev('tr').find('.collapse-toggle');
      button.find('i').removeClass('bx-plus-circle').addClass('bx-minus-circle');
    });

    $(document).on('hide.bs.collapse', '[id^="detail-"]', function () {
      const button = $(this).prev('tr').find('.collapse-toggle');
      button.find('i').removeClass('bx-minus-circle').addClass('bx-plus-circle');
    });

    // Function to copy payment link to clipboard
    function copyToClipboard(elementId) {
      const input = document.getElementById(elementId);
      if (!input) return;

      const textToCopy = input.value;

      function showSuccess() {
        const button = input.nextElementSibling;
        if (!button) return;
        const originalHTML = button.innerHTML;
        button.innerHTML = '<i class="bx bx-check"></i>';
        button.classList.remove('btn-primary');
        button.classList.add('btn-success');
        setTimeout(() => {
          button.innerHTML = originalHTML;
          button.classList.remove('btn-success');
          button.classList.add('btn-primary');
        }, 2000);
      }

      // Try modern Clipboard API first (requires HTTPS)
      if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(textToCopy).then(showSuccess).catch(() => {
          fallbackCopy(input, showSuccess);
        });
      } else {
        // Fallback for HTTP / non-secure context
        fallbackCopy(input, showSuccess);
      }
    }

    function fallbackCopy(input, onSuccess) {
      input.select();
      input.setSelectionRange(0, 99999);
      try {
        document.execCommand('copy');
        onSuccess();
      } catch (err) {
        alert('Gagal menyalin link');
      }
      // Clear selection immediately to prevent paste lag
      window.getSelection().removeAllRanges();
      input.blur();
    }
  </script>

  <script src="https://cdn.jsdelivr.net/npm/driver.js@1.0.1/dist/driver.js.iife.js"></script>
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      // driver.js tutorial logic for WhatsApp broadcast
      if (typeof window.driver !== 'undefined') {
        const driver = window.driver.js.driver;
        const driverObjWA = driver({
          showProgress: true,
          nextBtnText: 'Lanjut &rarr;',
          prevBtnText: '&larr; Kembali',
          doneBtnText: 'Selesai',
          steps: [
            { element: '#tutorial-wa-container', popover: { title: 'Fitur Kirim WhatsApp', description: 'Gunakan fitur ini untuk mengirimkan tagihan atau reminder pembayaran ke pelanggan yang berstatus "Belum Bayar" pada filter terpilih.', side: "bottom", align: 'start' } },
            { element: '#btnKirimGlobal', popover: { title: 'Kirim Invoice Global', description: 'Klik tombol ini untuk mengirim invoice massal satu per satu melalui Mekari Qontak (template payment_invoice). Jangan menutup halaman sebelum proses selesai.', side: "bottom", align: 'start' } },
            { element: '#btnBroadcastReminder', popover: { title: 'Broadcast Reminder Pembayaran', description: 'Klik tombol ini untuk mengirim pengingat pembayaran (template reminder_pembayaran) sesuai filter Bulan, Tahun, Agen, dan Pencarian aktif. Maksimal 1x per hari per pelanggan.', side: "bottom", align: 'start' } },
            { element: '#filterForm', popover: { title: 'Filter Data', description: 'Pesan WhatsApp akan dikirimkan kepada pelanggan pada filter Bulan, Tahun, Agen, dan Pencarian yang sedang Anda pilih di atas ini.', side: "bottom", align: 'start' } },
          ]
        });

        document.getElementById('btn-tutorial-wa').addEventListener('click', function () {
          driverObjWA.drive();
        });
      }
    });
  </script>
@endsection
