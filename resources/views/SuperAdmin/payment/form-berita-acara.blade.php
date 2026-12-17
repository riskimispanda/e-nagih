@extends('layouts.contentNavbarLayout')
@section('title', 'Form Berita Acara')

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
    min-height: 38px;
    padding: 0.5rem 1rem;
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

  .ba-surface-card {
    background: var(--ba-bg-card);
    border: 1px solid var(--ba-border);
    border-radius: var(--ba-radius-lg);
    box-shadow: var(--ba-shadow-sm);
    overflow: hidden;
  }

  .ba-section {
    padding: 1.35rem 1.5rem;
  }

  .ba-section + .ba-section {
    border-top: 1px solid var(--ba-border);
  }

  .ba-section--subtle {
    background: var(--ba-bg-subtle);
  }

  .ba-section-title {
    font-size: 0.92rem;
    font-weight: 700;
    color: var(--ba-text-primary);
    margin: 0 0 1rem;
    display: flex;
    align-items: center;
    gap: 0.45rem;
  }

  .ba-section-title i {
    color: var(--ba-accent);
    font-size: 1.1rem;
  }

  .ba-form-grid {
    display: grid;
    grid-template-columns: repeat(12, minmax(0, 1fr));
    gap: 1rem;
  }

  .ba-col-6 { grid-column: span 6; }
  .ba-col-4 { grid-column: span 4; }
  .ba-col-12 { grid-column: span 12; }

  @media (max-width: 767.98px) {
    .ba-col-6,
    .ba-col-4 {
      grid-column: span 12;
    }
  }

  .ba-field {
    display: flex;
    flex-direction: column;
    gap: 0.35rem;
    min-width: 0;
  }

  .ba-field label {
    font-size: 0.78rem;
    font-weight: 600;
    color: var(--ba-text-secondary);
    margin: 0;
  }

  .ba-required {
    color: #be123c;
  }

  .ba-input,
  .ba-select,
  .ba-textarea {
    width: 100%;
    padding: 0.5rem 0.75rem;
    border-radius: 9px;
    border: 1px solid var(--ba-border-strong);
    background: #ffffff;
    color: var(--ba-text-primary);
    font-size: 0.83rem;
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
  }

  .ba-input,
  .ba-select {
    min-height: 40px;
  }

  .ba-input[readonly] {
    background: #ffffff;
    color: var(--ba-text-primary);
    font-weight: 600;
    border-color: var(--ba-border);
  }

  .ba-input:focus,
  .ba-select:focus,
  .ba-textarea:focus {
    outline: none;
    border-color: var(--ba-accent);
    box-shadow: 0 0 0 3px rgba(67, 56, 202, 0.14);
  }

  .ba-section .ts-wrapper.single .ts-control {
    min-height: 40px;
    padding: 0.45rem 0.75rem;
    border-radius: 9px;
    border: 1px solid var(--ba-border-strong);
    background: #ffffff;
    font-size: 0.83rem;
    color: var(--ba-text-primary);
    box-shadow: none;
  }

  .ba-section .ts-wrapper.focus .ts-control {
    border-color: var(--ba-accent);
    box-shadow: 0 0 0 3px rgba(67, 56, 202, 0.14);
  }

  .ba-form-actions {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: flex-end;
    gap: 0.65rem;
    margin-top: 1.25rem;
    padding-top: 1.15rem;
    border-top: 1px solid var(--ba-border);
  }
</style>
@endsection

@section('content')
<div class="ba-page">
  {{-- Header Card --}}
  <div class="ba-header-card">
    <div class="ba-header-main">
      <div class="ba-header-icon">
        <i class="bx bx-edit-alt"></i>
      </div>
      <div>
        <ul class="ba-breadcrumb">
          <li><a href="/">Dashboard</a></li>
          <li class="ba-breadcrumb-sep">/</li>
          <li><a href="/berita-acara">Berita Acara</a></li>
          <li class="ba-breadcrumb-sep">/</li>
          <li><a href="/customer-berita-acara">Pilih Pelanggan</a></li>
          <li class="ba-breadcrumb-sep">/</li>
          <li>Form Pengajuan</li>
        </ul>
        <h4 class="ba-page-title">Form Pembuatan Berita Acara</h4>
        <p class="ba-page-subtitle">Lengkapi detail pengajuan aktivasi sementara untuk pelanggan terpilih.</p>
      </div>
    </div>
    <div>
      <a href="/customer-berita-acara" class="ba-btn ba-btn--secondary">
        <i class="bx bx-arrow-back"></i>
        <span>Kembali</span>
      </a>
    </div>
  </div>

  {{-- Form Card --}}
  <div class="ba-surface-card">
    <form action="/berita-acara-store/{{ $data->id }}" method="POST">
      @csrf

      <div class="ba-section ba-section--subtle">
        <h5 class="ba-section-title">
          <i class="bx bx-user"></i>
          <span>Informasi Pelanggan</span>
        </h5>
        <div class="ba-form-grid">
          <div class="ba-field ba-col-6">
            <label for="nama_pelanggan">Nama Pelanggan</label>
            <input type="text" id="nama_pelanggan" name="nama" class="ba-input" value="{{ $data->nama_customer ?? '-' }}" readonly>
          </div>
          <div class="ba-field ba-col-6">
            <label for="alamat_pelanggan">Alamat Pelanggan</label>
            <input type="text" id="alamat_pelanggan" name="alamat" class="ba-input" value="{{ $data->alamat ?? '-' }}" readonly>
          </div>
          <div class="ba-field ba-col-6">
            <label for="paket_pelanggan">Paket Langganan</label>
            <input type="text" id="paket_pelanggan" name="paket" class="ba-input" value="{{ $data->paket?->nama_paket ?? '-' }}" readonly>
          </div>
          <div class="ba-field ba-col-6">
            <label for="status_pelanggan">Status Langganan</label>
            <input type="text" id="status_pelanggan" name="status" class="ba-input" value="{{ $data->status?->nama_status ?? '-' }}" readonly>
          </div>
        </div>
      </div>

      <div class="ba-section">
        <h5 class="ba-section-title">
          <i class="bx bx-file"></i>
          <span>Detail Berita Acara</span>
        </h5>
        <div class="ba-form-grid">
          <div class="ba-field ba-col-4">
            <label for="tanggal_mulai">Tanggal Terbit Berita Acara <span class="ba-required">*</span></label>
            <input type="date" id="tanggal_mulai" name="tanggal_mulai" class="ba-input" value="{{ date('Y-m-d') }}" required>
          </div>

          <div class="ba-field ba-col-4">
            <label for="tanggal_selesai">Tanggal Selesai Berita Acara <span class="ba-required">*</span></label>
            <input type="date" id="tanggal_selesai" name="tanggal_selesai" class="ba-input" required>
          </div>

          <div class="ba-field ba-col-4">
            <label for="kate">Kategori Berita Acara <span class="ba-required">*</span></label>
            <select name="kategori" id="kate" class="ba-select" required>
              <option value="" selected disabled>Pilih Kategori</option>
              @foreach ($kategori as $item)
                <option value="{{ $item->id }}">{{ $item->nama_kategori }}</option>
              @endforeach
            </select>
          </div>

          <div class="ba-field ba-col-12">
            <label for="keterangan">Keterangan Berita Acara <span class="ba-required">*</span></label>
            <textarea id="keterangan" name="keterangan" class="ba-textarea" rows="5" placeholder="Tuliskan alasan dan detail pengajuan berita acara..." required></textarea>
          </div>
        </div>

        <div class="ba-form-actions">
          <a href="/customer-berita-acara" class="ba-btn ba-btn--secondary">Batal</a>
          <button type="submit" class="ba-btn ba-btn--primary">
            <i class="bx bx-save"></i>
            <span>Simpan Berita Acara</span>
          </button>
        </div>
      </div>
    </form>
  </div>
</div>
@endsection

@section('page-script')
<script>
  if (typeof TomSelect !== 'undefined') {
    new TomSelect('#kate', {
      create: false,
      sortField: {
        field: 'text',
        direction: 'asc'
      }
    });
  }
</script>
@endsection
