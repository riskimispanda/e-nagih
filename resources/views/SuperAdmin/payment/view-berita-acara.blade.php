@extends('layouts.contentNavbarLayout')
@section('title', 'Pilih Pelanggan - Buat Berita Acara')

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
    --ba-danger-bg: #fff1f2;
    --ba-danger-border: #fecdd3;
    --ba-danger-text: #be123c;
    --ba-radius-lg: 16px;
    --ba-radius-md: 12px;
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

  .ba-btn {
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

  .ba-btn--sm {
    min-height: 32px;
    padding: 0.32rem 0.72rem;
    font-size: 0.76rem;
    border-radius: 8px;
  }

  .ba-btn:disabled {
    opacity: 0.5;
    cursor: not-allowed;
  }

  .ba-kpi-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 1rem;
  }

  @media (max-width: 767.98px) {
    .ba-kpi-grid {
      grid-template-columns: 1fr;
    }
  }

  .ba-kpi-card {
    background: var(--ba-bg-card);
    border: 1px solid var(--ba-border);
    border-radius: var(--ba-radius-lg);
    padding: 1rem 1.2rem;
    box-shadow: var(--ba-shadow-sm);
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 0.75rem;
  }

  .ba-kpi-label {
    font-size: 0.72rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: var(--ba-text-muted);
    margin-bottom: 0.25rem;
  }

  .ba-kpi-value {
    font-size: 1.38rem;
    font-weight: 800;
    letter-spacing: -0.02em;
    color: var(--ba-text-primary);
    margin: 0;
    line-height: 1.2;
  }

  .ba-kpi-icon {
    width: 38px;
    height: 38px;
    border-radius: 10px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 1.15rem;
    flex-shrink: 0;
  }

  .ba-kpi-icon--indigo {
    background: var(--ba-accent-soft);
    color: var(--ba-accent);
  }

  .ba-kpi-icon--emerald {
    background: var(--ba-success-bg);
    color: var(--ba-success-text);
  }

  .ba-kpi-icon--rose {
    background: var(--ba-danger-bg);
    color: var(--ba-danger-text);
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

  .ba-col-search { grid-column: span 5; }
  .ba-col-status { grid-column: span 3; }
  .ba-col-entries { grid-column: span 3; }
  .ba-col-reset { grid-column: span 1; }

  @media (max-width: 991.98px) {
    .ba-col-search { grid-column: span 12; }
    .ba-col-status { grid-column: span 5; }
    .ba-col-entries { grid-column: span 5; }
    .ba-col-reset { grid-column: span 2; }
  }

  @media (max-width: 639.98px) {
    .ba-col-status,
    .ba-col-entries,
    .ba-col-reset {
      grid-column: span 12;
    }
    .ba-col-reset .ba-btn {
      width: 100%;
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

  .ba-table-toolbar {
    padding: 0.85rem 1.35rem;
    border-bottom: 1px solid var(--ba-border);
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 0.5rem;
    font-size: 0.78rem;
    color: var(--ba-text-muted);
    background: #ffffff;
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

  .ba-badge--danger {
    background: var(--ba-danger-bg);
    border-color: var(--ba-danger-border);
    color: var(--ba-danger-text);
  }

  .ba-badge--neutral {
    background: #f1f5f9;
    border-color: var(--ba-border);
    color: var(--ba-text-secondary);
  }

  .ba-table-footer {
    padding: 0.9rem 1.35rem;
    border-top: 1px solid var(--ba-border);
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 0.75rem;
    background: #ffffff;
    font-size: 0.78rem;
    color: var(--ba-text-muted);
  }
</style>
@endsection

@section('content')
@php
  $totalCount = $data->count();
  $activeCount = $data->where('status_id', 3)->count();
  $blockedCount = $data->where('status_id', 9)->count();
@endphp

<div class="ba-page">
  {{-- Header Card --}}
  <div class="ba-header-card">
    <div class="ba-header-main">
      <div class="ba-header-icon">
        <i class="bx bx-user-check"></i>
      </div>
      <div>
        <ul class="ba-breadcrumb">
          <li><a href="/">Dashboard</a></li>
          <li class="ba-breadcrumb-sep">/</li>
          <li><a href="/berita-acara">Berita Acara</a></li>
          <li class="ba-breadcrumb-sep">/</li>
          <li>Pilih Pelanggan</li>
        </ul>
        <h4 class="ba-page-title">Buat Berita Acara</h4>
        <p class="ba-page-subtitle">Pilih pelanggan berstatus Aktif atau Blokir untuk membuat pengajuan Berita Acara.</p>
      </div>
    </div>
    <div class="ba-header-actions">
      <a href="/berita-acara" class="ba-btn ba-btn--secondary">
        <i class="bx bx-arrow-back"></i>
        <span>Kembali</span>
      </a>
    </div>
  </div>

  {{-- KPI Strip --}}
  <div class="ba-kpi-grid">
    <div class="ba-kpi-card">
      <div>
        <div class="ba-kpi-label">Total Pelanggan</div>
        <h4 class="ba-kpi-value ba-tabular">{{ number_format($totalCount, 0, ',', '.') }}</h4>
      </div>
      <span class="ba-kpi-icon ba-kpi-icon--indigo">
        <i class="bx bx-group"></i>
      </span>
    </div>

    <div class="ba-kpi-card">
      <div>
        <div class="ba-kpi-label">Pelanggan Aktif</div>
        <h4 class="ba-kpi-value ba-tabular">{{ number_format($activeCount, 0, ',', '.') }}</h4>
      </div>
      <span class="ba-kpi-icon ba-kpi-icon--emerald">
        <i class="bx bx-check-circle"></i>
      </span>
    </div>

    <div class="ba-kpi-card">
      <div>
        <div class="ba-kpi-label">Pelanggan Blokir</div>
        <h4 class="ba-kpi-value ba-tabular">{{ number_format($blockedCount, 0, ',', '.') }}</h4>
      </div>
      <span class="ba-kpi-icon ba-kpi-icon--rose">
        <i class="bx bx-block"></i>
      </span>
    </div>
  </div>

  {{-- Main Surface Card --}}
  <div class="ba-surface-card">
    <div class="ba-filter-section">
      <div class="ba-filter-grid">
        <div class="ba-field ba-col-search">
          <label for="searchInput">Cari Pelanggan</label>
          <div class="ba-search-wrap">
            <i class="bx bx-search-alt ba-search-icon"></i>
            <input type="text" class="ba-input ba-input--with-icon" id="searchInput" placeholder="Cari nama pelanggan, alamat, atau paket...">
          </div>
        </div>

        <div class="ba-field ba-col-status">
          <label for="statusFilter">Filter Status</label>
          <select id="statusFilter" class="ba-select">
            <option value="">Semua Status</option>
            <option value="3">AKTIF</option>
            <option value="9">BLOKIR</option>
          </select>
        </div>

        <div class="ba-field ba-col-entries">
          <label for="entriesPerPage">Tampilkan Entri</label>
          <select class="ba-select" id="entriesPerPage">
            <option value="10" selected>10 entri</option>
            <option value="25">25 entri</option>
            <option value="50">50 entri</option>
            <option value="100">100 entri</option>
            <option value="all">Semua</option>
          </select>
        </div>

        <div class="ba-field ba-col-reset">
          <button class="ba-btn ba-btn--secondary" type="button" id="refreshBtn" title="Reset Filter">
            <i class="bx bx-refresh"></i>
          </button>
        </div>
      </div>
    </div>

    <div class="ba-table-toolbar">
      <div id="tableInfo" class="ba-tabular">
        Menampilkan 0 sampai 0 dari 0 entri
      </div>
      <div id="filteredInfo" style="display: none;">
        (difilter dari <span id="totalEntries" class="ba-tabular">0</span> total entri)
      </div>
    </div>

    <div class="ba-table-wrapper">
      <table class="ba-table" id="beritaAcaraTable">
        <thead>
          <tr>
            <th class="ba-align-center" style="width: 56px;">No</th>
            <th>Pelanggan</th>
            <th>Paket</th>
            <th class="ba-align-center">Status</th>
            <th class="ba-align-center" style="width: 130px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @php $no = 1; @endphp
          @forelse ($data as $item)
            <tr
              data-search="{{ strtolower(($item->nama_customer ?? '') . ' ' . ($item->alamat ?? '') . ' ' . ($item->paket?->nama_paket ?? '')) }}"
              data-status="{{ $item->status_id ?? '' }}"
            >
              <td class="ba-cell-center ba-tabular row-number">{{ $no++ }}</td>
              <td>
                <div class="ba-cust-name">{{ $item->nama_customer ?? '-' }}</div>
                <div class="ba-subtext">
                  <i class="bx bx-map-pin"></i>
                  <span>{{ \Illuminate\Support\Str::limit($item->alamat ?? '-', 40) }}</span>
                </div>
              </td>
              <td>
                <span class="ba-paket-pill">
                  {{ $item->paket?->nama_paket ?? '-' }}
                </span>
              </td>
              <td class="ba-cell-center">
                @if($item->status_id == 3)
                  <span class="ba-badge ba-badge--success">AKTIF</span>
                @elseif($item->status_id == 9)
                  <span class="ba-badge ba-badge--danger">BLOKIR</span>
                @else
                  <span class="ba-badge ba-badge--neutral">-</span>
                @endif
              </td>
              <td class="ba-cell-center">
                @if($item->status_id == 16 || $item->status_id == 17)
                  <button type="button" class="ba-btn ba-btn--secondary ba-btn--sm" disabled>
                    <i class="bx bx-clipboard"></i>
                    <span>Buat BA</span>
                  </button>
                @else
                  <a href="/buat-berita-acara/{{ $item->id }}" class="ba-btn ba-btn--primary ba-btn--sm" data-bs-toggle="tooltip" data-bs-placement="top" title="Buat BA {{ $item->nama_customer }}">
                    <i class="bx bx-clipboard"></i>
                    <span>Buat BA</span>
                  </a>
                @endif
              </td>
            </tr>
          @empty
            <tr id="noDataRow">
              <td colspan="5" class="ba-cell-center text-muted py-4">Tidak ada data pelanggan</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="ba-table-footer">
      <div id="paginationInfo" class="ba-tabular">
        Halaman 1 dari 1
      </div>
      <nav aria-label="Table pagination">
        <ul class="pagination pagination-sm mb-0" id="pagination"></ul>
      </nav>
    </div>
  </div>
</div>
@endsection

@section('page-script')
<script>
$(document).ready(function() {
  let currentPage = 1;
  let entriesPerPage = 10;
  let allRows = [];
  let filteredRows = [];
  let isFiltered = false;

  function init() {
    allRows = $('#beritaAcaraTable tbody tr:not(#noDataRow)').toArray();
    filteredRows = [...allRows];
    $('#totalEntries').text(allRows.length);
    displayPage();
    updatePagination();
    updateTableInfo();
  }

  function applyAllFilters() {
    const searchTerm = String($('#searchInput').val() || '').toLowerCase().trim();
    const statusFilter = String($('#statusFilter').val() || '');

    if (searchTerm === '' && statusFilter === '') {
      filteredRows = [...allRows];
      isFiltered = false;
    } else {
      filteredRows = allRows.filter(function(row) {
        const $row = $(row);
        const searchData = String($row.data('search') || '');
        const rowStatus = String($row.data('status') || '');
        const matchSearch = searchTerm === '' || searchData.includes(searchTerm);
        const matchStatus = statusFilter === '' || rowStatus === statusFilter;
        return matchSearch && matchStatus;
      });
      isFiltered = true;
    }

    currentPage = 1;
    displayPage();
    updatePagination();
    updateTableInfo();
  }

  function displayPage() {
    const startIndex = (currentPage - 1) * entriesPerPage;
    const endIndex = entriesPerPage === 'all' ? filteredRows.length : startIndex + entriesPerPage;

    $('#beritaAcaraTable tbody tr').hide();

    if (filteredRows.length === 0) {
      if ($('#noDataRow').length === 0) {
        $('#beritaAcaraTable tbody').append('<tr id="noDataRow"><td colspan="5" class="ba-cell-center text-muted py-4">Tidak ada data yang ditemukan</td></tr>');
      }
      $('#noDataRow').show();
    } else {
      $('#noDataRow').hide();
      for (let i = startIndex; i < endIndex && i < filteredRows.length; i++) {
        $(filteredRows[i]).show();
        $(filteredRows[i]).find('.row-number').text(i + 1);
      }
    }
  }

  function updatePagination() {
    const totalPages = entriesPerPage === 'all' ? 1 : Math.ceil(filteredRows.length / entriesPerPage);
    const pagination = $('#pagination');
    pagination.empty();

    if (totalPages <= 1) {
      return;
    }

    const prevDisabled = currentPage === 1 ? 'disabled' : '';
    pagination.append(
      '<li class="page-item ' + prevDisabled + '">' +
        '<a class="page-link" href="#" data-page="' + (currentPage - 1) + '">' +
          '<i class="bx bx-chevron-left"></i>' +
        '</a>' +
      '</li>'
    );

    let startPage = Math.max(1, currentPage - 2);
    let endPage = Math.min(totalPages, currentPage + 2);

    if (endPage - startPage < 4) {
      if (startPage === 1) {
        endPage = Math.min(totalPages, startPage + 4);
      } else {
        startPage = Math.max(1, endPage - 4);
      }
    }

    if (startPage > 1) {
      pagination.append('<li class="page-item"><a class="page-link" href="#" data-page="1">1</a></li>');
      if (startPage > 2) {
        pagination.append('<li class="page-item disabled"><span class="page-link">...</span></li>');
      }
    }

    for (let i = startPage; i <= endPage; i++) {
      const active = i === currentPage ? 'active' : '';
      pagination.append(
        '<li class="page-item ' + active + '">' +
          '<a class="page-link" href="#" data-page="' + i + '">' + i + '</a>' +
        '</li>'
      );
    }

    if (endPage < totalPages) {
      if (endPage < totalPages - 1) {
        pagination.append('<li class="page-item disabled"><span class="page-link">...</span></li>');
      }
      pagination.append('<li class="page-item"><a class="page-link" href="#" data-page="' + totalPages + '">' + totalPages + '</a></li>');
    }

    const nextDisabled = currentPage === totalPages ? 'disabled' : '';
    pagination.append(
      '<li class="page-item ' + nextDisabled + '">' +
        '<a class="page-link" href="#" data-page="' + (currentPage + 1) + '">' +
          '<i class="bx bx-chevron-right"></i>' +
        '</a>' +
      '</li>'
    );
  }

  function updateTableInfo() {
    const totalFiltered = filteredRows.length;
    const totalAll = allRows.length;

    if (entriesPerPage === 'all') {
      const start = totalFiltered === 0 ? 0 : 1;
      $('#tableInfo').text('Menampilkan ' + start + ' sampai ' + totalFiltered + ' dari ' + totalFiltered + ' entri');
      $('#paginationInfo').text('Halaman 1 dari 1');
    } else {
      const startIndex = totalFiltered === 0 ? 0 : (currentPage - 1) * entriesPerPage + 1;
      const endIndex = Math.min(currentPage * entriesPerPage, totalFiltered);
      const totalPages = Math.max(1, Math.ceil(totalFiltered / entriesPerPage));

      $('#tableInfo').text('Menampilkan ' + startIndex + ' sampai ' + endIndex + ' dari ' + totalFiltered + ' entri');
      $('#paginationInfo').text('Halaman ' + currentPage + ' dari ' + totalPages);
    }

    if (isFiltered && totalFiltered !== totalAll) {
      $('#filteredInfo').show();
    } else {
      $('#filteredInfo').hide();
    }
  }

  $('#searchInput').on('input keyup', applyAllFilters);
  $('#statusFilter').on('change', applyAllFilters);

  $('#entriesPerPage').on('change', function() {
    entriesPerPage = $(this).val() === 'all' ? 'all' : parseInt($(this).val(), 10);
    currentPage = 1;
    displayPage();
    updatePagination();
    updateTableInfo();
  });

  $(document).on('click', '#pagination .page-link', function(e) {
    e.preventDefault();
    const page = parseInt($(this).data('page'), 10);
    if (page && page !== currentPage) {
      currentPage = page;
      displayPage();
      updatePagination();
      updateTableInfo();
      $('html, body').animate({
        scrollTop: $('#beritaAcaraTable').offset().top - 100
      }, 250);
    }
  });

  $('#refreshBtn').on('click', function() {
    $('#searchInput').val('');
    $('#statusFilter').val('');
    $('#entriesPerPage').val('10');
    entriesPerPage = 10;
    currentPage = 1;
    filteredRows = [...allRows];
    isFiltered = false;
    displayPage();
    updatePagination();
    updateTableInfo();
  });

  $('[data-bs-toggle="tooltip"]').tooltip();
  init();
});
</script>
@endsection
