@extends('layouts.contentNavbarLayout')
@section('title', 'Berita Acara')

@section('page-style')
<style>
  :root {
    --ba-bg-card: #ffffff;
    --ba-bg-subtle: #f8fafc;
    --ba-border: #e2e8f0;
    --ba-border-strong: #cbd5e1;
    --ba-text-primary: #0f172a;
    --ba-text-secondary: #334155;
    --ba-text-muted: #475569;
    --ba-accent: #4338ca;
    --ba-accent-hover: #3730a3;
    --ba-accent-soft: #eef2ff;
    --ba-success-bg: #ecfdf5;
    --ba-success-border: #a7f3d0;
    --ba-success-text: #047857;
    --ba-warn-bg: #fffbeb;
    --ba-warn-border: #fde68a;
    --ba-warn-text: #92400e;
    --ba-danger-bg: #fff1f2;
    --ba-danger-border: #fecdd3;
    --ba-danger-text: #be123c;
    --ba-info-bg: #eff6ff;
    --ba-info-border: #bfdbfe;
    --ba-info-text: #1d4ed8;
    --ba-radius-lg: 16px;
    --ba-radius-md: 12px;
    --ba-radius-sm: 8px;
    --ba-shadow-sm: 0 1px 2px rgba(15, 23, 42, 0.04), 0 1px 3px rgba(15, 23, 42, 0.03);
  }

  .ba-page {
    display: flex;
    flex-direction: column;
    gap: 1.25rem;
    color: var(--ba-text-primary);
  }

  .ba-tabular {
    font-variant-numeric: tabular-nums;
  }

  .ba-header-card {
    background: var(--ba-bg-card);
    border: 1px solid var(--ba-border);
    border-radius: var(--ba-radius-lg);
    padding: 1.25rem 1.5rem;
    box-shadow: var(--ba-shadow-sm);
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
  }

  .ba-header-main {
    display: flex;
    align-items: flex-start;
    gap: 0.9rem;
    min-width: 0;
  }

  .ba-header-icon {
    width: 44px;
    height: 44px;
    border-radius: var(--ba-radius-md);
    background: var(--ba-accent-soft);
    color: var(--ba-accent);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 1.35rem;
    flex-shrink: 0;
  }

  .ba-breadcrumb {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 0.35rem;
    list-style: none;
    margin: 0 0 0.25rem;
    padding: 0;
    font-size: 0.74rem;
    color: var(--ba-text-muted);
  }

  .ba-breadcrumb a {
    color: var(--ba-text-muted);
    text-decoration: none;
    font-weight: 500;
  }

  .ba-breadcrumb a:hover {
    color: var(--ba-accent);
  }

  .ba-breadcrumb-sep {
    color: #94a3b8;
  }

  .ba-page-title {
    font-size: 1.3rem;
    font-weight: 800;
    letter-spacing: -0.02em;
    color: var(--ba-text-primary);
    margin: 0;
    line-height: 1.25;
  }

  .ba-page-subtitle {
    font-size: 0.84rem;
    color: var(--ba-text-muted);
    margin: 0.25rem 0 0;
    line-height: 1.45;
  }

  .ba-header-actions {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 0.55rem;
  }

  .ba-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.4rem;
    min-height: 36px;
    padding: 0.45rem 0.95rem;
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

  .ba-btn:focus-visible {
    outline: 3px solid var(--ba-accent);
    outline-offset: 2px;
  }

  .ba-btn--primary {
    background: var(--ba-accent);
    border-color: var(--ba-accent);
    color: #ffffff;
  }

  .ba-btn--primary:hover {
    background: var(--ba-accent-hover);
    border-color: var(--ba-accent-hover);
    color: #ffffff;
  }

  .ba-btn--secondary {
    background: #ffffff;
    border-color: var(--ba-border-strong);
    color: var(--ba-text-secondary);
  }

  .ba-btn--secondary:hover {
    background: var(--ba-bg-subtle);
    color: var(--ba-text-primary);
  }

  .ba-kpi-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 1rem;
  }

  @media (max-width: 639.98px) {
    .ba-kpi-grid {
      grid-template-columns: 1fr;
    }
  }

  .ba-kpi-card {
    background: var(--ba-bg-card);
    border: 1px solid var(--ba-border);
    border-radius: var(--ba-radius-lg);
    padding: 1.05rem 1.25rem;
    box-shadow: var(--ba-shadow-sm);
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    gap: 0.65rem;
    min-height: 112px;
  }

  .ba-kpi-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 0.5rem;
  }

  .ba-kpi-label {
    font-size: 0.72rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: var(--ba-text-muted);
  }

  .ba-kpi-icon {
    width: 34px;
    height: 34px;
    border-radius: 10px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 1.1rem;
    flex-shrink: 0;
  }

  .ba-kpi-icon--amber {
    background: var(--ba-warn-bg);
    color: var(--ba-warn-text);
  }

  .ba-kpi-icon--indigo {
    background: var(--ba-accent-soft);
    color: var(--ba-accent);
  }

  .ba-kpi-value {
    font-size: 1.45rem;
    font-weight: 800;
    letter-spacing: -0.02em;
    color: var(--ba-text-primary);
    line-height: 1.2;
    margin: 0;
  }

  .ba-kpi-meta {
    font-size: 0.75rem;
    color: var(--ba-text-muted);
    margin-top: 0.15rem;
  }

  .ba-surface-card {
    background: var(--ba-bg-card);
    border: 1px solid var(--ba-border);
    border-radius: var(--ba-radius-lg);
    box-shadow: var(--ba-shadow-sm);
    overflow: hidden;
  }

  .ba-filter-section {
    padding: 1.1rem 1.35rem;
    border-bottom: 1px solid var(--ba-border);
    background: var(--ba-bg-subtle);
  }

  .ba-filter-grid {
    display: grid;
    grid-template-columns: repeat(12, minmax(0, 1fr));
    gap: 0.75rem;
    align-items: end;
  }

  .ba-field {
    display: flex;
    flex-direction: column;
    gap: 0.3rem;
    min-width: 0;
  }

  .ba-field label {
    font-size: 0.75rem;
    font-weight: 600;
    color: var(--ba-text-secondary);
    margin: 0;
  }

  .ba-col-search { grid-column: span 4; }
  .ba-col-koneksi { grid-column: span 2; }
  .ba-col-tagihan { grid-column: span 2; }
  .ba-col-status-ba { grid-column: span 2; }
  .ba-col-per-page { grid-column: span 2; }
  .ba-col-date { grid-column: span 3; }
  .ba-col-actions {
    grid-column: span 6;
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 0.5rem;
  }

  @media (max-width: 991.98px) {
    .ba-col-search { grid-column: span 12; }
    .ba-col-koneksi { grid-column: span 6; }
    .ba-col-tagihan { grid-column: span 6; }
    .ba-col-status-ba { grid-column: span 6; }
    .ba-col-per-page { grid-column: span 6; }
    .ba-col-date { grid-column: span 6; }
    .ba-col-actions {
      grid-column: span 12;
      justify-content: flex-start;
    }
  }

  @media (max-width: 639.98px) {
    .ba-col-koneksi,
    .ba-col-tagihan,
    .ba-col-status-ba,
    .ba-col-per-page,
    .ba-col-date,
    .ba-col-actions {
      grid-column: span 12;
    }
    .ba-col-actions .ba-btn {
      flex: 1 1 auto;
    }
  }

  .ba-input,
  .ba-select {
    width: 100%;
    min-height: 38px;
    padding: 0.42rem 0.7rem;
    border-radius: 9px;
    border: 1px solid var(--ba-border-strong);
    background: #ffffff;
    color: var(--ba-text-primary);
    font-size: 0.8125rem;
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
  }

  .ba-input:focus,
  .ba-select:focus {
    outline: none;
    border-color: var(--ba-accent);
    box-shadow: 0 0 0 3px rgba(67, 56, 202, 0.14);
  }

  .ba-search-wrap {
    position: relative;
  }

  .ba-search-icon {
    position: absolute;
    inset-inline-start: 0.75rem;
    inset-block-start: 50%;
    transform: translateY(-50%);
    color: var(--ba-text-muted);
    font-size: 1rem;
    pointer-events: none;
  }

  .ba-input--with-icon {
    padding-inline-start: 2.2rem;
  }

  .ba-table-header {
    padding: 1rem 1.35rem;
    border-bottom: 1px solid var(--ba-border);
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 0.75rem;
    background: #ffffff;
  }

  .ba-table-title-group {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 0.6rem;
  }

  .ba-table-title {
    font-size: 0.98rem;
    font-weight: 700;
    color: var(--ba-text-primary);
    margin: 0;
  }

  .ba-chip {
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    padding: 0.24rem 0.68rem;
    border-radius: 999px;
    background: var(--ba-accent-soft);
    border: 1px solid #c7d2fe;
    color: var(--ba-accent);
    font-size: 0.74rem;
    font-weight: 700;
  }

  .ba-table-wrapper {
    overflow: auto;
    max-inline-size: 100%;
  }

  .ba-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    margin: 0;
    font-size: 0.825rem;
  }

  .ba-table thead th {
    background: var(--ba-bg-subtle);
    color: var(--ba-text-muted);
    font-size: 0.7rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    padding: 0.82rem 1rem;
    border-bottom: 1px solid var(--ba-border);
    white-space: nowrap;
    text-align: left;
  }

  .ba-table thead th.ba-align-center {
    text-align: center;
  }

  .ba-table tbody tr td {
    padding: 0.85rem 1rem;
    border-bottom: 1px solid #f1f5f9;
    vertical-align: middle;
    background: #ffffff;
    color: var(--ba-text-primary);
  }

  .ba-table tbody tr:hover td {
    background: #f8fafc;
  }

  .ba-cell-center {
    text-align: center;
  }

  .ba-cust-name {
    font-weight: 700;
    color: var(--ba-text-primary);
    font-size: 0.84rem;
    line-height: 1.3;
  }

  .ba-subtext {
    font-size: 0.74rem;
    color: var(--ba-text-muted);
    margin-top: 0.18rem;
    display: inline-flex;
    align-items: center;
    gap: 0.25rem;
  }

  .ba-paket-pill {
    display: inline-flex;
    align-items: center;
    padding: 0.24rem 0.62rem;
    border-radius: 8px;
    background: var(--ba-accent-soft);
    border: 1px solid #c7d2fe;
    color: var(--ba-accent);
    font-size: 0.74rem;
    font-weight: 600;
    white-space: nowrap;
  }

  .ba-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.3rem;
    padding: 0.24rem 0.62rem;
    border-radius: 999px;
    font-size: 0.72rem;
    font-weight: 700;
    line-height: 1.2;
    white-space: nowrap;
    border: 1px solid transparent;
  }

  .ba-badge--success {
    background: var(--ba-success-bg);
    border-color: var(--ba-success-border);
    color: var(--ba-success-text);
  }

  .ba-badge--warn {
    background: var(--ba-warn-bg);
    border-color: var(--ba-warn-border);
    color: var(--ba-warn-text);
  }

  .ba-badge--danger {
    background: var(--ba-danger-bg);
    border-color: var(--ba-danger-border);
    color: var(--ba-danger-text);
  }

  .ba-badge--info {
    background: var(--ba-info-bg);
    border-color: var(--ba-info-border);
    color: var(--ba-info-text);
  }

  .ba-badge--neutral {
    background: #f1f5f9;
    border-color: var(--ba-border);
    color: var(--ba-text-secondary);
  }

  .ba-action-group {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.4rem;
  }

  .ba-icon-btn {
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

  .ba-icon-btn--info {
    background: var(--ba-info-bg);
    border-color: var(--ba-info-border);
    color: var(--ba-info-text);
  }

  .ba-icon-btn--info:hover {
    background: #dbeafe;
    color: var(--ba-info-text);
  }

  .ba-icon-btn--danger {
    background: var(--ba-danger-bg);
    border-color: var(--ba-danger-border);
    color: var(--ba-danger-text);
  }

  .ba-icon-btn--danger:hover {
    background: #ffe4e6;
    color: var(--ba-danger-text);
  }

  .ba-empty-state {
    padding: 2.5rem 1rem;
    text-align: center;
    color: var(--ba-text-muted);
  }

  .ba-empty-state i {
    font-size: 2rem;
    color: #94a3b8;
    margin-bottom: 0.45rem;
    display: block;
  }

  .ba-pagination-bar {
    padding: 0.9rem 1.35rem;
    border-top: 1px solid var(--ba-border);
    background: var(--ba-bg-subtle);
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 0.75rem;
    font-size: 0.8rem;
    color: var(--ba-text-muted);
  }

  .ba-pagination-bar nav {
    margin: 0;
  }

  .ba-pagination-bar .pagination {
    margin-bottom: 0;
    gap: 0.25rem;
  }

  .ba-pagination-bar .page-link {
    border-radius: 8px;
    border-color: var(--ba-border-strong);
    color: var(--ba-text-secondary);
    font-size: 0.78rem;
    font-weight: 600;
    padding: 0.36rem 0.68rem;
  }

  .ba-pagination-bar .page-item.active .page-link {
    background: var(--ba-accent);
    border-color: var(--ba-accent);
    color: #ffffff;
  }

  .ba-pagination-bar .page-link:hover {
    background: var(--ba-accent-soft);
    color: var(--ba-accent);
    border-color: #c7d2fe;
  }
</style>
@endsection

@section('content')
@php
  $isPaginated = $data instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator;
  $totalMatching = $isPaginated ? $data->total() : $data->count();
  $startNumber = $isPaginated ? ($data->firstItem() ?? 1) : 1;
  $filters = $filters ?? [
    'search' => request('search', ''),
    'koneksi' => request('koneksi', ''),
    'tagihan' => request('tagihan', ''),
    'statusBa' => request('status_ba', ''),
    'tanggalDari' => request('tanggal_dari', ''),
    'tanggalSampai' => request('tanggal_sampai', ''),
    'perPage' => (int) request('per_page', 15),
  ];
  $hasActiveFilters = $hasActiveFilters ?? false;
@endphp
<div class="ba-page">
  {{-- Header Card --}}
  <div class="ba-header-card">
    <div class="ba-header-main">
      <div class="ba-header-icon">
        <i class="bx bx-clipboard"></i>
      </div>
      <div>
        <ul class="ba-breadcrumb">
          <li><a href="/">Dashboard</a></li>
          <li class="ba-breadcrumb-sep">/</li>
          <li>Berita Acara</li>
        </ul>
        <h4 class="ba-page-title">Data Berita Acara</h4>
        <p class="ba-page-subtitle">Kelola pengajuan aktivasi sementara dan status masa berlaku berita acara pelanggan.</p>
      </div>
    </div>
    <div class="ba-header-actions">
      <a href="/customer-berita-acara" class="ba-btn ba-btn--primary" data-bs-toggle="tooltip" data-bs-placement="top" title="Buat Berita Acara Baru">
        <i class="bx bx-plus-circle"></i>
        <span>Buat BA</span>
      </a>
    </div>
  </div>

  {{-- KPI Summary Cards --}}
  <div class="ba-kpi-grid">
    <div class="ba-kpi-card">
      <div class="ba-kpi-top">
        <span class="ba-kpi-label">Pelanggan Aktif &amp; Blokir</span>
        <span class="ba-kpi-icon ba-kpi-icon--amber">
          <i class="bx bx-user"></i>
        </span>
      </div>
      <div>
        <h4 class="ba-kpi-value ba-tabular">{{ number_format($countCustomer, 0, ',', '.') }}</h4>
        <div class="ba-kpi-meta">Pelanggan yang dapat diajukan Berita Acara</div>
      </div>
    </div>

    <div class="ba-kpi-card">
      <div class="ba-kpi-top">
        <span class="ba-kpi-label">Total Berita Acara</span>
        <span class="ba-kpi-icon ba-kpi-icon--indigo">
          <i class="bx bx-file"></i>
        </span>
      </div>
      <div>
        <h4 class="ba-kpi-value ba-tabular">{{ number_format($countBerita, 0, ',', '.') }}</h4>
        <div class="ba-kpi-meta">Riwayat pengajuan Berita Acara tercatat</div>
      </div>
    </div>
  </div>

  {{-- Main Surface Card --}}
  <div class="ba-surface-card">
    <form method="GET" action="{{ route('berita-acara') }}" id="baFilterForm" class="ba-filter-section">
      <div class="ba-filter-grid">
        <div class="ba-field ba-col-search">
          <label for="searchInput">Cari Pelanggan / Alamat / Paket</label>
          <div class="ba-search-wrap">
            <i class="bx bx-search-alt ba-search-icon"></i>
            <input
              type="text"
              class="ba-input ba-input--with-icon"
              id="searchInput"
              name="search"
              value="{{ $filters['search'] }}"
              placeholder="Ketik nama pelanggan, alamat, atau paket..."
            >
          </div>
        </div>

        <div class="ba-field ba-col-koneksi">
          <label for="filterKoneksi">Status Koneksi</label>
          <select id="filterKoneksi" name="koneksi" class="ba-select">
            <option value="">Semua Status</option>
            <option value="3" @selected((string) $filters['koneksi'] === '3')>AKTIF</option>
            <option value="9" @selected((string) $filters['koneksi'] === '9')>BLOKIR</option>
          </select>
        </div>

        <div class="ba-field ba-col-tagihan">
          <label for="filterTagihan">Status Tagihan</label>
          <select id="filterTagihan" name="tagihan" class="ba-select">
            <option value="">Semua Tagihan</option>
            <option value="7" @selected((string) $filters['tagihan'] === '7')>Belum Bayar</option>
            <option value="8" @selected((string) $filters['tagihan'] === '8')>Sudah Bayar</option>
          </select>
        </div>

        <div class="ba-field ba-col-status-ba">
          <label for="filterStatusBa">Status BA</label>
          <select id="filterStatusBa" name="status_ba" class="ba-select">
            <option value="">Semua BA</option>
            <option value="aktif" @selected((string) $filters['statusBa'] === 'aktif')>Aktif</option>
            <option value="expired" @selected((string) $filters['statusBa'] === 'expired')>Expired</option>
          </select>
        </div>

        <div class="ba-field ba-col-per-page">
          <label for="filterPerPage">Per Halaman</label>
          <select id="filterPerPage" name="per_page" class="ba-select">
            @foreach ([15, 25, 50, 100] as $size)
              <option value="{{ $size }}" @selected((int) $filters['perPage'] === $size)>{{ $size }} data</option>
            @endforeach
          </select>
        </div>

        <div class="ba-field ba-col-date">
          <label for="filterTanggalDari">Tanggal Mulai Dari</label>
          <input
            type="date"
            id="filterTanggalDari"
            name="tanggal_dari"
            class="ba-input"
            value="{{ $filters['tanggalDari'] }}"
          >
        </div>

        <div class="ba-field ba-col-date">
          <label for="filterTanggalSampai">Tanggal Mulai Sampai</label>
          <input
            type="date"
            id="filterTanggalSampai"
            name="tanggal_sampai"
            class="ba-input"
            value="{{ $filters['tanggalSampai'] }}"
          >
        </div>

        <div class="ba-col-actions">
          <button class="ba-btn ba-btn--primary" type="submit">
            <i class="bx bx-filter-alt"></i>
            <span>Filter</span>
          </button>
          <a href="{{ route('berita-acara') }}" class="ba-btn ba-btn--secondary" id="refreshBtn" title="Reset Filter">
            <i class="bx bx-refresh"></i>
            <span>Reset</span>
          </a>
        </div>
      </div>
    </form>

    <div class="ba-table-header">
      <div class="ba-table-title-group">
        <h5 class="ba-table-title">Daftar Berita Acara</h5>
        <span class="ba-chip ba-tabular" id="visibleCountChip">{{ number_format($totalMatching, 0, ',', '.') }} data</span>
      </div>
    </div>

    <div class="ba-table-wrapper">
      <table class="ba-table" id="beritaAcaraTable">
        <thead>
          <tr>
            <th class="ba-align-center" style="width: 56px;">No</th>
            <th>Pelanggan</th>
            <th>Paket</th>
            <th class="ba-align-center">Status Koneksi</th>
            <th class="ba-align-center">Status Tagihan</th>
            <th class="ba-align-center">Tanggal Mulai</th>
            <th class="ba-align-center">Tanggal Selesai</th>
            <th class="ba-align-center" style="width: 110px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($data as $item)
            @if($item->customer)
              <tr class="ba-data-row">
                <td class="ba-cell-center ba-tabular row-number">{{ $startNumber + $loop->index }}</td>
                <td>
                  <div class="ba-cust-name">{{ $item->customer->nama_customer ?? '-' }}</div>
                  <div class="ba-subtext">
                    <i class="bx bx-map-pin"></i>
                    <span>{{ \Illuminate\Support\Str::limit($item->customer->alamat ?? '-', 36) }}</span>
                  </div>
                </td>
                <td>
                  <span class="ba-paket-pill">
                    {{ $item->customer->paket?->nama_paket ?? '-' }}
                  </span>
                </td>
                <td class="ba-cell-center">
                  @if($item->customer->status_id == 3)
                    <span class="ba-badge ba-badge--success">AKTIF</span>
                  @elseif($item->customer->status_id == 9)
                    <span class="ba-badge ba-badge--danger">BLOKIR</span>
                  @else
                    <span class="ba-badge ba-badge--neutral">-</span>
                  @endif
                </td>
                <td class="ba-cell-center">
                  @if($item->invoice && $item->invoice->status_id == 7)
                    <span class="ba-badge ba-badge--danger">Belum Bayar</span>
                  @elseif($item->invoice && $item->invoice->status_id == 8)
                    <span class="ba-badge ba-badge--success">Sudah Bayar</span>
                  @else
                    <span class="ba-badge ba-badge--neutral">-</span>
                  @endif
                </td>
                <td class="ba-cell-center ba-tabular">
                  <span class="ba-badge ba-badge--info">{{ $item->tanggal_ba?->format('d-M-Y H:i:s') ?? '-' }}</span>
                </td>
                <td class="ba-cell-center ba-tabular">
                  <span class="ba-badge ba-badge--warn">{{ $item->tanggal_selesai_ba?->format('d-M-Y H:i:s') ?? '-' }}</span>
                </td>
                <td class="ba-cell-center">
                  <div class="ba-action-group">
                    <a href="/preview/berita-acara/{{ $item->customer->id }}" class="ba-icon-btn ba-icon-btn--info" data-bs-toggle="tooltip" title="Lihat Berita Acara">
                      <i class="bx bx-info-circle"></i>
                    </a>
                    <a href="/hapus-berita-acara/{{ $item->id }}" class="ba-icon-btn ba-icon-btn--danger" data-bs-toggle="tooltip" title="Hapus Berita Acara">
                      <i class="bx bx-trash"></i>
                    </a>
                  </div>
                </td>
              </tr>
            @endif
          @empty
            <tr id="emptyServerRow">
              <td colspan="8" class="ba-empty-state">
                <i class="bx bx-user-x"></i>
                <div class="fw-semibold">Tidak ada data Berita Acara</div>
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    @if ($isPaginated && $totalMatching > 0)
      <div class="ba-pagination-bar">
        <div class="ba-tabular">
          Menampilkan <strong>{{ number_format($data->firstItem(), 0, ',', '.') }}</strong>–<strong>{{ number_format($data->lastItem(), 0, ',', '.') }}</strong> dari <strong>{{ number_format($data->total(), 0, ',', '.') }}</strong> data
        </div>
        <div>
          {{ $data->onEachSide(1)->links('pagination::bootstrap-5') }}
        </div>
      </div>
    @endif
  </div>
</div>
@endsection

@section('page-script')
<script>
  $(document).ready(function() {
    $('#filterKoneksi, #filterTagihan, #filterStatusBa, #filterPerPage').on('change', function() {
      $('#baFilterForm').trigger('submit');
    });

    $('[data-bs-toggle="tooltip"]').tooltip();
  });
</script>
@endsection
