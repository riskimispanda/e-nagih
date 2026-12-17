@extends('layouts.contentNavbarLayout')

@section('title', 'Tiket Open')

@section('page-style')
<style>
  :root {
    --ti-bg-card: #ffffff;
    --ti-bg-subtle: #f8fafc;
    --ti-border: #e2e8f0;
    --ti-border-strong: #cbd5e1;
    --ti-text-primary: #0f172a;
    --ti-text-secondary: #334155;
    --ti-text-muted: #475569;
    --ti-accent: #4338ca;
    --ti-accent-hover: #3730a3;
    --ti-accent-soft: #eef2ff;
    --ti-success-bg: #ecfdf5;
    --ti-success-border: #a7f3d0;
    --ti-success-text: #047857;
    --ti-warn-bg: #fffbeb;
    --ti-warn-border: #fde68a;
    --ti-warn-text: #92400e;
    --ti-danger-bg: #fff1f2;
    --ti-danger-border: #fecdd3;
    --ti-danger-text: #be123c;
    --ti-info-bg: #eff6ff;
    --ti-info-border: #bfdbfe;
    --ti-info-text: #1d4ed8;
    --ti-radius-lg: 16px;
    --ti-radius-md: 12px;
    --ti-radius-sm: 8px;
    --ti-shadow-sm: 0 1px 2px rgba(15, 23, 42, 0.04), 0 1px 3px rgba(15, 23, 42, 0.03);
  }

  .ti-page {
    display: flex;
    flex-direction: column;
    gap: 1.25rem;
    color: var(--ti-text-primary);
  }

  .ti-tabular {
    font-variant-numeric: tabular-nums;
  }

  /* Header Card */
  .ti-header-card {
    background: var(--ti-bg-card);
    border: 1px solid var(--ti-border);
    border-radius: var(--ti-radius-lg);
    padding: 1.25rem 1.5rem;
    box-shadow: var(--ti-shadow-sm);
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
  }

  .ti-header-main {
    display: flex;
    align-items: flex-start;
    gap: 0.9rem;
    min-width: 0;
  }

  .ti-header-icon {
    width: 44px;
    height: 44px;
    border-radius: var(--ti-radius-md);
    background: var(--ti-accent-soft);
    color: var(--ti-accent);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 1.35rem;
    flex-shrink: 0;
  }

  .ti-breadcrumb {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 0.35rem;
    list-style: none;
    margin: 0 0 0.25rem;
    padding: 0;
    font-size: 0.74rem;
    color: var(--ti-text-muted);
  }

  .ti-breadcrumb a {
    color: var(--ti-text-muted);
    text-decoration: none;
    font-weight: 500;
  }

  .ti-breadcrumb a:hover {
    color: var(--ti-accent);
  }

  .ti-breadcrumb-sep {
    color: #94a3b8;
  }

  .ti-page-title {
    font-size: 1.3rem;
    font-weight: 800;
    letter-spacing: -0.02em;
    color: var(--ti-text-primary);
    margin: 0;
    line-height: 1.25;
  }

  .ti-page-subtitle {
    font-size: 0.84rem;
    color: var(--ti-text-muted);
    margin: 0.25rem 0 0;
    line-height: 1.45;
  }

  .ti-header-actions {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 0.55rem;
  }

  /* Buttons */
  .ti-btn {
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

  .ti-btn:focus-visible {
    outline: 3px solid var(--ti-accent);
    outline-offset: 2px;
  }

  .ti-btn--primary {
    background: var(--ti-accent);
    border-color: var(--ti-accent);
    color: #ffffff;
  }

  .ti-btn--primary:hover {
    background: var(--ti-accent-hover);
    border-color: var(--ti-accent-hover);
    color: #ffffff;
  }

  .ti-btn--danger {
    background: var(--ti-danger-bg);
    border-color: var(--ti-danger-border);
    color: var(--ti-danger-text);
  }

  .ti-btn--danger:hover {
    background: #ffe4e6;
    color: var(--ti-danger-text);
  }

  .ti-btn--secondary {
    background: #ffffff;
    border-color: var(--ti-border-strong);
    color: var(--ti-text-secondary);
  }

  .ti-btn--secondary:hover {
    background: var(--ti-bg-subtle);
    color: var(--ti-text-primary);
  }

  /* Tabs Bar */
  .ti-tabs-card {
    background: var(--ti-bg-card);
    border: 1px solid var(--ti-border);
    border-radius: var(--ti-radius-lg);
    padding: 0.45rem;
    box-shadow: var(--ti-shadow-sm);
    display: inline-flex;
    flex-wrap: wrap;
    gap: 0.35rem;
    align-self: flex-start;
  }

  .ti-tab {
    display: inline-flex;
    align-items: center;
    gap: 0.45rem;
    padding: 0.5rem 0.95rem;
    border-radius: 11px;
    font-size: 0.8125rem;
    font-weight: 600;
    color: var(--ti-text-muted);
    text-decoration: none;
    transition: background-color 0.15s ease, color 0.15s ease;
  }

  .ti-tab:hover {
    background: var(--ti-bg-subtle);
    color: var(--ti-text-primary);
  }

  .ti-tab.is-active {
    background: var(--ti-accent);
    color: #ffffff;
  }

  /* KPI Grid */
  .ti-kpi-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 1rem;
  }

  @media (max-width: 767.98px) {
    .ti-kpi-grid {
      grid-template-columns: 1fr;
    }
  }

  .ti-kpi-card {
    background: var(--ti-bg-card);
    border: 1px solid var(--ti-border);
    border-radius: var(--ti-radius-lg);
    padding: 1.05rem 1.25rem;
    box-shadow: var(--ti-shadow-sm);
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    gap: 0.65rem;
    min-height: 112px;
  }

  .ti-kpi-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 0.5rem;
  }

  .ti-kpi-label {
    font-size: 0.72rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: var(--ti-text-muted);
  }

  .ti-kpi-icon {
    width: 34px;
    height: 34px;
    border-radius: 10px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 1.1rem;
    flex-shrink: 0;
  }

  .ti-kpi-icon--indigo { background: var(--ti-accent-soft); color: var(--ti-accent); }
  .ti-kpi-icon--rose { background: var(--ti-danger-bg); color: var(--ti-danger-text); }
  .ti-kpi-icon--emerald { background: var(--ti-success-bg); color: var(--ti-success-text); }

  .ti-kpi-value {
    font-size: 1.45rem;
    font-weight: 800;
    letter-spacing: -0.02em;
    color: var(--ti-text-primary);
    line-height: 1.2;
    margin: 0;
  }

  .ti-kpi-meta {
    font-size: 0.75rem;
    color: var(--ti-text-muted);
    margin-top: 0.15rem;
  }

  /* Main Surface Card */
  .ti-surface-card {
    background: var(--ti-bg-card);
    border: 1px solid var(--ti-border);
    border-radius: var(--ti-radius-lg);
    box-shadow: var(--ti-shadow-sm);
    overflow: hidden;
  }

  .ti-filter-section {
    padding: 1.1rem 1.35rem;
    border-bottom: 1px solid var(--ti-border);
    background: var(--ti-bg-subtle);
  }

  .ti-filter-grid {
    display: grid;
    grid-template-columns: repeat(12, minmax(0, 1fr));
    gap: 0.75rem;
    align-items: end;
  }

  .ti-field {
    display: flex;
    flex-direction: column;
    gap: 0.3rem;
    min-width: 0;
  }

  .ti-field label {
    font-size: 0.75rem;
    font-weight: 600;
    color: var(--ti-text-secondary);
    margin: 0;
  }

  .ti-col-search { grid-column: span 8; }
  .ti-col-entries { grid-column: span 3; }
  .ti-col-reset { grid-column: span 1; }

  @media (max-width: 991.98px) {
    .ti-col-search { grid-column: span 12; }
    .ti-col-entries { grid-column: span 9; }
    .ti-col-reset { grid-column: span 3; }
  }

  @media (max-width: 639.98px) {
    .ti-col-entries,
    .ti-col-reset { grid-column: span 12; }
    .ti-col-reset .ti-btn { width: 100%; }
  }

  .ti-input,
  .ti-select {
    width: 100%;
    min-height: 38px;
    padding: 0.42rem 0.7rem;
    border-radius: 9px;
    border: 1px solid var(--ti-border-strong);
    background: #ffffff;
    color: var(--ti-text-primary);
    font-size: 0.8125rem;
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
  }

  .ti-input:focus,
  .ti-select:focus {
    outline: none;
    border-color: var(--ti-accent);
    box-shadow: 0 0 0 3px rgba(67, 56, 202, 0.14);
  }

  .ti-search-wrap { position: relative; }

  .ti-search-icon {
    position: absolute;
    inset-inline-start: 0.75rem;
    inset-block-start: 50%;
    transform: translateY(-50%);
    color: var(--ti-text-muted);
    font-size: 1rem;
    pointer-events: none;
  }

  .ti-input--with-icon { padding-inline-start: 2.2rem; }

  .ti-table-header {
    padding: 1rem 1.35rem;
    border-bottom: 1px solid var(--ti-border);
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 0.75rem;
    background: #ffffff;
  }

  .ti-table-title-group {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 0.6rem;
  }

  .ti-table-title {
    font-size: 0.98rem;
    font-weight: 700;
    color: var(--ti-text-primary);
    margin: 0;
  }

  .ti-chip {
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    padding: 0.24rem 0.68rem;
    border-radius: 999px;
    background: var(--ti-accent-soft);
    border: 1px solid #c7d2fe;
    color: var(--ti-accent);
    font-size: 0.74rem;
    font-weight: 700;
  }

  .ti-table-wrapper {
    overflow: auto;
    max-inline-size: 100%;
  }

  .ti-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    margin: 0;
    font-size: 0.825rem;
  }

  .ti-table thead th {
    background: var(--ti-bg-subtle);
    color: var(--ti-text-muted);
    font-size: 0.7rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    padding: 0.82rem 1rem;
    border-bottom: 1px solid var(--ti-border);
    white-space: nowrap;
    text-align: left;
  }

  .ti-table thead th.ti-align-center { text-align: center; }

  .ti-table tbody tr td {
    padding: 0.85rem 1rem;
    border-bottom: 1px solid #f1f5f9;
    vertical-align: middle;
    background: #ffffff;
    color: var(--ti-text-primary);
  }

  .ti-table tbody tr:hover td { background: #f8fafc; }

  .ti-cell-center { text-align: center; }

  .ti-row-title {
    font-weight: 700;
    color: var(--ti-text-primary);
    font-size: 0.84rem;
    line-height: 1.3;
  }

  .ti-subtext {
    font-size: 0.74rem;
    color: var(--ti-text-muted);
    margin-top: 0.18rem;
    line-height: 1.35;
  }

  .ti-paket-pill {
    display: inline-flex;
    align-items: center;
    gap: 0.3rem;
    padding: 0.24rem 0.62rem;
    border-radius: 8px;
    background: var(--ti-accent-soft);
    border: 1px solid #c7d2fe;
    color: var(--ti-accent);
    font-size: 0.74rem;
    font-weight: 600;
    white-space: nowrap;
  }

  .ti-badge {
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

  .ti-badge--success { background: var(--ti-success-bg); border-color: var(--ti-success-border); color: var(--ti-success-text); }
  .ti-badge--danger { background: var(--ti-danger-bg); border-color: var(--ti-danger-border); color: var(--ti-danger-text); }
  .ti-badge--warn { background: var(--ti-warn-bg); border-color: var(--ti-warn-border); color: var(--ti-warn-text); }
  .ti-badge--info { background: var(--ti-info-bg); border-color: var(--ti-info-border); color: var(--ti-info-text); }
  .ti-badge--neutral { background: #f1f5f9; border-color: var(--ti-border); color: var(--ti-text-secondary); }

  .ti-action-group {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.35rem;
  }

  .ti-icon-btn {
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

  .ti-icon-btn:disabled {
    opacity: 0.45;
    cursor: not-allowed;
  }

  .ti-icon-btn--open { background: var(--ti-danger-bg); border-color: var(--ti-danger-border); color: var(--ti-danger-text); }
  .ti-icon-btn--open:hover:not(:disabled) { background: #ffe4e6; color: var(--ti-danger-text); }

  .ti-icon-btn--view { background: var(--ti-info-bg); border-color: var(--ti-info-border); color: var(--ti-info-text); }
  .ti-icon-btn--view:hover { background: #dbeafe; color: var(--ti-info-text); }

  .ti-icon-btn--map { background: var(--ti-bg-subtle); border-color: var(--ti-border-strong); color: var(--ti-accent); }
  .ti-icon-btn--map:hover { background: var(--ti-accent-soft); border-color: #c7d2fe; color: var(--ti-accent); }

  .ti-icon-btn--locked { background: #f1f5f9; border-color: var(--ti-border); color: #94a3b8; }

  .ti-empty-state {
    padding: 2.5rem 1rem;
    text-align: center;
    color: var(--ti-text-muted);
  }

  .ti-empty-state i {
    font-size: 2.2rem;
    color: #94a3b8;
    margin-bottom: 0.45rem;
    display: block;
  }

  .ti-table-footer {
    padding: 0.9rem 1.35rem;
    border-top: 1px solid var(--ti-border);
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 0.75rem;
    background: #ffffff;
    font-size: 0.78rem;
    color: var(--ti-text-muted);
  }
</style>
@endsection

@section('content')
<div class="ti-page">
  {{-- Header Card --}}
  <div class="ti-header-card">
    <div class="ti-header-main">
      <div class="ti-header-icon">
        <i class="bx bx-wrench"></i>
      </div>
      <div>
        <ul class="ti-breadcrumb">
          <li><a href="/">Dashboard</a></li>
          <li class="ti-breadcrumb-sep">/</li>
          <li>Tiket Open</li>
        </ul>
        <h4 class="ti-page-title">Tiket Open</h4>
        <p class="ti-page-subtitle">Buka dan pantau tiket gangguan untuk Pelanggan maupun perangkat infrastruktur (ODP, ODC, OLT).</p>
      </div>
    </div>
    <div class="ti-header-actions">
      @if(!empty($canAccessInfra))
        <a href="/tiket-closed?tab={{ $activeTab === 'pelanggan' ? 'pelanggan' : 'infrastruktur' }}" class="ti-btn ti-btn--secondary">
          <i class="bx bx-list-check"></i>
          <span>Tiket Dalam Proses / Close</span>
        </a>
      @endif
      <a href="/tiket-barang" class="ti-btn ti-btn--danger">
        <i class="bx bx-package"></i>
        <span>Tiket Barang Keluar</span>
      </a>
    </div>
  </div>

  @if(!empty($canAccessInfra))
    <div class="ti-tabs-card" role="tablist" aria-label="Kategori target tiket">
      @php
        $tabs = [
          'pelanggan' => ['label' => 'Pelanggan', 'icon' => 'bx-user'],
          'odp' => ['label' => 'ODP', 'icon' => 'bx-git-branch'],
          'odc' => ['label' => 'ODC', 'icon' => 'bx-hdd'],
          'olt' => ['label' => 'OLT', 'icon' => 'bx-server'],
        ];
      @endphp
      @foreach($tabs as $tabKey => $tabMeta)
        <a href="{{ url('/tiket-open') }}?tab={{ $tabKey }}" class="ti-tab {{ $activeTab === $tabKey ? 'is-active' : '' }}">
          <i class="bx {{ $tabMeta['icon'] }}"></i>
          <span>{{ $tabMeta['label'] }}</span>
        </a>
      @endforeach
    </div>
  @endif

  @if($activeTab === 'pelanggan')
    {{-- KPI Pelanggan --}}
    <div class="ti-kpi-grid">
      <div class="ti-kpi-card">
        <div class="ti-kpi-top">
          <span class="ti-kpi-label">Total Data Pelanggan</span>
          <span class="ti-kpi-icon ti-kpi-icon--indigo"><i class="bx bxs-user"></i></span>
        </div>
        <div>
          <h4 class="ti-kpi-value ti-tabular">{{ number_format(method_exists($customer, 'total') ? $customer->total() : $customer->count(), 0, ',', '.') }}</h4>
          <div class="ti-kpi-meta">Pelanggan aktif, maintenance, &amp; blokir</div>
        </div>
      </div>

      <div class="ti-kpi-card">
        <div class="ti-kpi-top">
          <span class="ti-kpi-label">Tiket Aktif (Open)</span>
          <span class="ti-kpi-icon ti-kpi-icon--rose"><i class="bx bxs-wrench"></i></span>
        </div>
        <div>
          <h4 class="ti-kpi-value ti-tabular">{{ number_format($tiketOpenAktif, 0, ',', '.') }}</h4>
          <div class="ti-kpi-meta">Sedang dalam penanganan teknisi</div>
        </div>
      </div>

      <div class="ti-kpi-card">
        <div class="ti-kpi-top">
          <span class="ti-kpi-label">Tiket Closed</span>
          <span class="ti-kpi-icon ti-kpi-icon--emerald"><i class="bx bxs-check-circle"></i></span>
        </div>
        <div>
          <h4 class="ti-kpi-value ti-tabular">{{ number_format($tiketClosed, 0, ',', '.') }}</h4>
          <div class="ti-kpi-meta">Total tiket pelanggan selesai</div>
        </div>
      </div>
    </div>

    {{-- Surface Table Pelanggan --}}
    <div class="ti-surface-card">
      <div class="ti-filter-section">
        <div class="ti-filter-grid">
          <div class="ti-field ti-col-search">
            <label for="searchInput">Cari Pelanggan</label>
            <form id="searchForm" method="GET" action="{{ url()->current() }}">
              <input type="hidden" name="tab" value="{{ $activeTab }}">
              <div class="ti-search-wrap">
                <i class="bx bx-search ti-search-icon"></i>
                <input type="text" class="ti-input ti-input--with-icon" name="search" id="searchInput" value="{{ $search }}" placeholder="Cari nama, alamat, no HP, atau usersecret...">
              </div>
            </form>
          </div>

          <div class="ti-field ti-col-entries">
            <label for="perPageSelect">Tampilkan Entri</label>
            <form id="perPageForm" method="GET" action="{{ url()->current() }}">
              <input type="hidden" name="tab" value="{{ $activeTab }}">
              <input type="hidden" name="search" value="{{ $search }}">
              <select name="per_page" id="perPageSelect" class="ti-select" onchange="this.form.submit()">
                <option value="10" {{ $perPage == 10 ? 'selected' : '' }}>10 entri</option>
                <option value="20" {{ $perPage == 20 ? 'selected' : '' }}>20 entri</option>
                <option value="50" {{ $perPage == 50 ? 'selected' : '' }}>50 entri</option>
                <option value="100" {{ $perPage == 100 ? 'selected' : '' }}>100 entri</option>
                <option value="all" {{ $perPage == 'all' ? 'selected' : '' }}>Semua</option>
              </select>
            </form>
          </div>

          <div class="ti-field ti-col-reset">
            <a href="{{ url()->current() }}?tab={{ $activeTab }}" class="ti-btn ti-btn--secondary" title="Reset Filter">
              <i class="bx bx-refresh"></i>
            </a>
          </div>
        </div>
      </div>

      <div class="ti-table-header">
        <div class="ti-table-title-group">
          <h5 class="ti-table-title">Daftar Pelanggan</h5>
          <span class="ti-chip ti-tabular">{{ method_exists($customer, 'total') ? $customer->total() : $customer->count() }} Data</span>
        </div>
      </div>

      <div class="ti-table-wrapper modern-table-container">
        <table class="ti-table">
          <thead>
            <tr>
              <th class="ti-align-center" style="width: 56px;">No</th>
              <th>Pelanggan</th>
              <th>Paket</th>
              <th>No HP</th>
              <th class="ti-align-center">Lokasi</th>
              <th class="ti-align-center">Status</th>
              <th class="ti-align-center" style="width: 110px;">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @php
              $startNumber = method_exists($customer, 'currentPage')
                ? (($customer->currentPage() - 1) * $customer->perPage() + 1)
                : 1;
            @endphp
            @forelse ($customer as $item)
              @php
                $gps = $item->gps;
                $isLink = \Illuminate\Support\Str::startsWith($gps, ['http://', 'https://']);
                $url = $isLink ? $gps : 'https://www.google.com/maps?q=' . urlencode($gps);
              @endphp
              <tr>
                <td class="ti-cell-center ti-tabular">{{ $startNumber++ }}</td>
                <td>
                  <div class="ti-row-title">{{ $item->nama_customer }}</div>
                  <div class="ti-subtext">{{ \Illuminate\Support\Str::limit($item->alamat ?? '-', 40) }}</div>
                </td>
                <td>
                  <span class="ti-paket-pill">
                    <i class="bx bx-package"></i>
                    <span>{{ $item->paket->nama_paket ?? '-' }}</span>
                  </span>
                </td>
                <td class="ti-tabular">{{ $item->no_hp ?? '-' }}</td>
                <td class="ti-cell-center">
                  @if($gps)
                    <a href="{{ $url }}" target="_blank" class="ti-icon-btn ti-icon-btn--map" data-bs-toggle="tooltip" title="Buka di Google Maps">
                      <i class="bx bx-map"></i>
                    </a>
                  @else
                    <span class="ti-subtext">-</span>
                  @endif
                </td>
                <td class="ti-cell-center">
                  @if (($item->status->nama_status ?? '') == 'Maintenance')
                    <span class="ti-badge ti-badge--danger"><i class="bx bx-wrench"></i> Maintenance</span>
                  @else
                    <span class="ti-badge ti-badge--success"><i class="bx bx-check"></i> Aktif</span>
                  @endif
                </td>
                <td class="ti-cell-center">
                  <div class="ti-action-group">
                    @if(($item->status->nama_status ?? '') != 'Maintenance')
                      <a href="/open-tiket/{{ $item->id }}" class="ti-icon-btn ti-icon-btn--open" data-bs-toggle="tooltip" title="Buka Tiket">
                        <i class="bx bx-lock-open-alt"></i>
                      </a>
                    @else
                      <button type="button" class="ti-icon-btn ti-icon-btn--locked" disabled data-bs-toggle="tooltip" title="Sedang Diproses">
                        <i class="bx bx-lock"></i>
                      </button>
                    @endif
                    <a href="/history-tiket/{{ $item->id }}" class="ti-icon-btn ti-icon-btn--view" data-bs-toggle="tooltip" title="Lihat History Tiket">
                      <i class="bx bx-show"></i>
                    </a>
                  </div>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="7" class="ti-empty-state">
                  <i class="bx bx-inbox"></i>
                  <div class="fw-semibold">Tidak ada data pelanggan</div>
                  <div class="small">Tidak ada data yang cocok dengan pencarian Anda.</div>
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      @if($customer instanceof \Illuminate\Pagination\LengthAwarePaginator && $customer->hasPages())
        <div class="ti-table-footer">
          <div class="ti-tabular">
            Menampilkan <strong>{{ $customer->firstItem() ?? 0 }} - {{ $customer->lastItem() ?? 0 }}</strong>
            dari <strong>{{ $customer->total() }}</strong> data
          </div>
          <div>
            {{ $customer->appends(['tab' => $activeTab, 'search' => $search, 'per_page' => $perPage])->onEachSide(1)->links('pagination::simple-bootstrap-5') }}
          </div>
        </div>
      @endif
    </div>
  @else
    {{-- KPI Infrastruktur --}}
    <div class="ti-kpi-grid">
      <div class="ti-kpi-card">
        <div class="ti-kpi-top">
          <span class="ti-kpi-label">Total {{ strtoupper($activeTab) }}</span>
          <span class="ti-kpi-icon ti-kpi-icon--indigo"><i class="bx bx-network-chart"></i></span>
        </div>
        <div>
          <h4 class="ti-kpi-value ti-tabular">{{ number_format(method_exists($infraItems, 'total') ? $infraItems->total() : $infraItems->count(), 0, ',', '.') }}</h4>
          <div class="ti-kpi-meta">Perangkat {{ strtoupper($activeTab) }} terdaftar</div>
        </div>
      </div>

      <div class="ti-kpi-card">
        <div class="ti-kpi-top">
          <span class="ti-kpi-label">Tiket Infra Open</span>
          <span class="ti-kpi-icon ti-kpi-icon--rose"><i class="bx bxs-wrench"></i></span>
        </div>
        <div>
          <h4 class="ti-kpi-value ti-tabular">{{ number_format($infraOpenCount, 0, ',', '.') }}</h4>
          <div class="ti-kpi-meta">Menunggu / sedang ditangani</div>
        </div>
      </div>

      <div class="ti-kpi-card">
        <div class="ti-kpi-top">
          <span class="ti-kpi-label">Tiket Infra Closed</span>
          <span class="ti-kpi-icon ti-kpi-icon--emerald"><i class="bx bxs-check-circle"></i></span>
        </div>
        <div>
          <h4 class="ti-kpi-value ti-tabular">{{ number_format($infraClosedCount, 0, ',', '.') }}</h4>
          <div class="ti-kpi-meta">Total tiket infrastruktur selesai</div>
        </div>
      </div>
    </div>

    {{-- Surface Table Infrastruktur --}}
    <div class="ti-surface-card">
      <div class="ti-filter-section">
        <div class="ti-filter-grid">
          <div class="ti-field ti-col-search">
            <label for="searchInput">Cari {{ strtoupper($activeTab) }}</label>
            <form id="searchForm" method="GET" action="{{ url()->current() }}">
              <input type="hidden" name="tab" value="{{ $activeTab }}">
              <div class="ti-search-wrap">
                <i class="bx bx-search ti-search-icon"></i>
                <input type="text" class="ti-input ti-input--with-icon" name="search" id="searchInput" value="{{ $search }}" placeholder="Cari nama {{ strtoupper($activeTab) }} atau perangkat induk...">
              </div>
            </form>
          </div>

          <div class="ti-field ti-col-entries">
            <label for="perPageSelect">Tampilkan Entri</label>
            <form id="perPageForm" method="GET" action="{{ url()->current() }}">
              <input type="hidden" name="tab" value="{{ $activeTab }}">
              <input type="hidden" name="search" value="{{ $search }}">
              <select name="per_page" id="perPageSelect" class="ti-select" onchange="this.form.submit()">
                <option value="10" {{ $perPage == 10 ? 'selected' : '' }}>10 entri</option>
                <option value="20" {{ $perPage == 20 ? 'selected' : '' }}>20 entri</option>
                <option value="50" {{ $perPage == 50 ? 'selected' : '' }}>50 entri</option>
                <option value="100" {{ $perPage == 100 ? 'selected' : '' }}>100 entri</option>
                <option value="all" {{ $perPage == 'all' ? 'selected' : '' }}>Semua</option>
              </select>
            </form>
          </div>

          <div class="ti-field ti-col-reset">
            <a href="{{ url()->current() }}?tab={{ $activeTab }}" class="ti-btn ti-btn--secondary" title="Reset Filter">
              <i class="bx bx-refresh"></i>
            </a>
          </div>
        </div>
      </div>

      <div class="ti-table-header">
        <div class="ti-table-title-group">
          <h5 class="ti-table-title">Daftar {{ strtoupper($activeTab) }}</h5>
          <span class="ti-chip ti-tabular">{{ method_exists($infraItems, 'total') ? $infraItems->total() : $infraItems->count() }} Data</span>
        </div>
      </div>

      <div class="ti-table-wrapper modern-table-container">
        <table class="ti-table">
          <thead>
            <tr>
              <th class="ti-align-center" style="width: 56px;">No</th>
              <th>Nama {{ strtoupper($activeTab) }}</th>
              <th>Hirarki / Induk</th>
              <th class="ti-align-center">Kapasitas / Redaman</th>
              <th class="ti-align-center">Lokasi</th>
              <th class="ti-align-center">Status</th>
              <th class="ti-align-center" style="width: 110px;">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @php
              $startInfra = method_exists($infraItems, 'currentPage')
                ? (($infraItems->currentPage() - 1) * $infraItems->perPage() + 1)
                : 1;
            @endphp
            @forelse ($infraItems as $item)
              @php
                $isBusy = in_array($item->id, $activeInfraTargetIds, true);
                $itemGps = $item->gps ?? null;
                $gpsUrl = $itemGps
                  ? (\Illuminate\Support\Str::startsWith($itemGps, ['http://', 'https://']) ? $itemGps : 'https://www.google.com/maps?q=' . urlencode($itemGps))
                  : null;
              @endphp
              <tr>
                <td class="ti-cell-center ti-tabular">{{ $startInfra++ }}</td>
                <td>
                  @if($activeTab === 'odp')
                    <div class="ti-row-title">{{ $item->nama_odp }}</div>
                    <div class="ti-subtext">Rasio {{ $item->rasio ?? '-' }} &middot; Port {{ $item->port_out ?? '-' }}</div>
                  @elseif($activeTab === 'odc')
                    <div class="ti-row-title">{{ $item->nama_odc }}</div>
                    <div class="ti-subtext">PON {{ $item->pon_port ?? '-' }} &middot; Rasio {{ $item->rasio ?? '-' }}</div>
                  @else
                    <div class="ti-row-title">{{ $item->nama_lokasi }}</div>
                    <div class="ti-subtext">{{ $item->jumlah_pon ?? 8 }} Port PON</div>
                  @endif
                </td>
                <td>
                  @if($activeTab === 'odp')
                    <div class="ti-row-title" style="font-size: 0.8rem;">ODC: {{ $item->odc->nama_odc ?? '-' }}</div>
                    <div class="ti-subtext">OLT: {{ $item->odc->olt->nama_lokasi ?? '-' }}</div>
                  @elseif($activeTab === 'odc')
                    <div class="ti-row-title" style="font-size: 0.8rem;">OLT: {{ $item->olt->nama_lokasi ?? '-' }}</div>
                    <div class="ti-subtext">Server: {{ $item->olt->server->lokasi_server ?? '-' }}</div>
                  @else
                    <div class="ti-row-title" style="font-size: 0.8rem;">Server: {{ $item->server->lokasi_server ?? '-' }}</div>
                    <div class="ti-subtext">{{ $item->odc_count ?? 0 }} ODC terhubung</div>
                  @endif
                </td>
                <td class="ti-cell-center">
                  @if($activeTab === 'odp')
                    <span class="ti-paket-pill ti-tabular">{{ $item->active_customers_count ?? 0 }} Pelanggan</span>
                    @if($item->redaman)
                      <div class="ti-subtext ti-tabular">{{ $item->redaman }} dBm</div>
                    @endif
                  @elseif($activeTab === 'odc')
                    <span class="ti-paket-pill ti-tabular">{{ $item->odp_count ?? 0 }} ODP</span>
                    @if($item->redaman)
                      <div class="ti-subtext ti-tabular">{{ $item->redaman }} dBm</div>
                    @endif
                  @else
                    <span class="ti-paket-pill ti-tabular">{{ $item->odc_count ?? 0 }} ODC</span>
                  @endif
                </td>
                <td class="ti-cell-center">
                  @if($gpsUrl)
                    <a href="{{ $gpsUrl }}" target="_blank" class="ti-icon-btn ti-icon-btn--map" data-bs-toggle="tooltip" title="Buka di Google Maps">
                      <i class="bx bx-map"></i>
                    </a>
                  @else
                    <span class="ti-subtext">-</span>
                  @endif
                </td>
                <td class="ti-cell-center">
                  @if($isBusy)
                    <span class="ti-badge ti-badge--danger"><i class="bx bx-wrench"></i> Dalam Penanganan</span>
                  @else
                    <span class="ti-badge ti-badge--success"><i class="bx bx-check"></i> Normal</span>
                  @endif
                </td>
                <td class="ti-cell-center">
                  <div class="ti-action-group">
                    @if(!$isBusy)
                      <a href="/open-tiket-infra/{{ $activeTab }}/{{ $item->id }}" class="ti-icon-btn ti-icon-btn--open" data-bs-toggle="tooltip" title="Buka Tiket {{ strtoupper($activeTab) }}">
                        <i class="bx bx-lock-open-alt"></i>
                      </a>
                    @else
                      <button type="button" class="ti-icon-btn ti-icon-btn--locked" disabled data-bs-toggle="tooltip" title="Tiket masih aktif">
                        <i class="bx bx-lock"></i>
                      </button>
                    @endif
                    <a href="/history-tiket-infra/{{ $activeTab }}/{{ $item->id }}" class="ti-icon-btn ti-icon-btn--view" data-bs-toggle="tooltip" title="History Tiket {{ strtoupper($activeTab) }}">
                      <i class="bx bx-show"></i>
                    </a>
                  </div>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="7" class="ti-empty-state">
                  <i class="bx bx-inbox"></i>
                  <div class="fw-semibold">Tidak ada data {{ strtoupper($activeTab) }}</div>
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      @if($infraItems instanceof \Illuminate\Pagination\LengthAwarePaginator && $infraItems->hasPages())
        <div class="ti-table-footer">
          <div class="ti-tabular">
            Menampilkan <strong>{{ $infraItems->firstItem() ?? 0 }} - {{ $infraItems->lastItem() ?? 0 }}</strong>
            dari <strong>{{ $infraItems->total() }}</strong> data
          </div>
          <div>
            {{ $infraItems->appends(['tab' => $activeTab, 'search' => $search, 'per_page' => $perPage])->onEachSide(1)->links('pagination::simple-bootstrap-5') }}
          </div>
        </div>
      @endif
    </div>
  @endif
</div>
@endsection

@section('page-script')
<script>
  document.addEventListener('DOMContentLoaded', function() {
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function(tooltipTriggerEl) {
      return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    const searchInput = document.getElementById('searchInput');
    const searchForm = document.getElementById('searchForm');

    function debounce(func, wait) {
      let timeout;
      return function(...args) {
        clearTimeout(timeout);
        timeout = setTimeout(() => func.apply(this, args), wait);
      };
    }

    if (searchInput && searchForm) {
      searchInput.addEventListener('input', debounce(function() {
        searchForm.submit();
      }, 500));
    }
  });
</script>
@endsection
