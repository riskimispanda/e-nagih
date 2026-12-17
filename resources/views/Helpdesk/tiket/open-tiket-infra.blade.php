@extends('layouts.contentNavbarLayout')

@section('title', 'Form Open Tiket Infrastruktur')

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
    --ti-danger-bg: #fff1f2;
    --ti-danger-border: #fecdd3;
    --ti-danger-text: #be123c;
    --ti-warn-bg: #fffbeb;
    --ti-warn-border: #fde68a;
    --ti-warn-text: #92400e;
    --ti-radius-lg: 16px;
    --ti-radius-md: 12px;
    --ti-shadow-sm: 0 1px 2px rgba(15, 23, 42, 0.04), 0 1px 3px rgba(15, 23, 42, 0.03);
  }

  .ti-page {
    display: flex;
    flex-direction: column;
    gap: 1.25rem;
    color: var(--ti-text-primary);
  }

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

  .ti-breadcrumb a:hover { color: var(--ti-accent); }
  .ti-breadcrumb-sep { color: #94a3b8; }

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

  .ti-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.4rem;
    min-height: 38px;
    padding: 0.5rem 1rem;
    border-radius: 10px;
    font-size: 0.8125rem;
    font-weight: 600;
    text-decoration: none;
    cursor: pointer;
    border: 1px solid transparent;
    white-space: nowrap;
    transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
  }

  .ti-btn--primary { background: var(--ti-accent); border-color: var(--ti-accent); color: #ffffff; }
  .ti-btn--primary:hover { background: var(--ti-accent-hover); color: #ffffff; }
  .ti-btn--danger { background: #dc2626; border-color: #dc2626; color: #ffffff; }
  .ti-btn--danger:hover { background: #b91c1c; color: #ffffff; }
  .ti-btn--secondary { background: #ffffff; border-color: var(--ti-border-strong); color: var(--ti-text-secondary); }
  .ti-btn--secondary:hover { background: var(--ti-bg-subtle); color: var(--ti-text-primary); }

  .ti-split-grid {
    display: grid;
    grid-template-columns: 5fr 7fr;
    gap: 1.25rem;
    align-items: start;
  }

  @media (max-width: 991.98px) {
    .ti-split-grid { grid-template-columns: 1fr; }
  }

  .ti-surface-card {
    background: var(--ti-bg-card);
    border: 1px solid var(--ti-border);
    border-radius: var(--ti-radius-lg);
    box-shadow: var(--ti-shadow-sm);
    overflow: hidden;
  }

  .ti-card-head {
    padding: 1rem 1.35rem;
    border-bottom: 1px solid var(--ti-border);
    background: var(--ti-bg-subtle);
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.92rem;
    font-weight: 700;
    color: var(--ti-text-primary);
  }

  .ti-card-head i { color: var(--ti-accent); font-size: 1.1rem; }

  .ti-card-body { padding: 1.35rem; }

  .ti-kv-list {
    display: flex;
    flex-direction: column;
    gap: 0.8rem;
  }

  .ti-kv-item {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 1rem;
    padding-bottom: 0.7rem;
    border-bottom: 1px solid #f1f5f9;
    font-size: 0.825rem;
  }

  .ti-kv-label { color: var(--ti-text-muted); font-weight: 500; }
  .ti-kv-val { color: var(--ti-text-primary); font-weight: 700; text-align: right; }

  .ti-impact-banner {
    margin-top: 1rem;
    padding: 0.9rem 1rem;
    border-radius: 12px;
    background: var(--ti-warn-bg);
    border: 1px solid var(--ti-warn-border);
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 0.75rem;
  }

  .ti-impact-count {
    padding: 0.3rem 0.7rem;
    border-radius: 999px;
    background: var(--ti-danger-bg);
    border: 1px solid var(--ti-danger-border);
    color: var(--ti-danger-text);
    font-size: 0.78rem;
    font-weight: 800;
    white-space: nowrap;
  }

  .ti-form-grid {
    display: grid;
    grid-template-columns: repeat(12, minmax(0, 1fr));
    gap: 1rem;
  }

  .ti-col-6 { grid-column: span 6; }
  .ti-col-12 { grid-column: span 12; }

  @media (max-width: 639.98px) {
    .ti-col-6 { grid-column: span 12; }
  }

  .ti-field {
    display: flex;
    flex-direction: column;
    gap: 0.35rem;
    min-width: 0;
  }

  .ti-field label {
    font-size: 0.78rem;
    font-weight: 600;
    color: var(--ti-text-secondary);
    margin: 0;
  }

  .ti-input,
  .ti-select,
  .ti-textarea {
    width: 100%;
    padding: 0.5rem 0.75rem;
    border-radius: 9px;
    border: 1px solid var(--ti-border-strong);
    background: #ffffff;
    color: var(--ti-text-primary);
    font-size: 0.83rem;
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
  }

  .ti-input,
  .ti-select { min-height: 40px; }

  .ti-input:focus,
  .ti-select:focus,
  .ti-textarea:focus {
    outline: none;
    border-color: var(--ti-accent);
    box-shadow: 0 0 0 3px rgba(67, 56, 202, 0.14);
  }

  .ti-form-actions {
    display: flex;
    flex-wrap: wrap;
    justify-content: flex-end;
    gap: 0.65rem;
    margin-top: 1.25rem;
    padding-top: 1.15rem;
    border-top: 1px solid var(--ti-border);
  }
</style>
@endsection

@section('content')
@php
  $typeLabel = strtoupper($type);
  $targetName = match ($type) {
    'olt' => $target->nama_lokasi ?? ('OLT #' . $target->id),
    'odc' => $target->nama_odc ?? ('ODC #' . $target->id),
    'odp' => $target->nama_odp ?? ('ODP #' . $target->id),
    default => '-',
  };
  $gps = $target->gps ?? null;
  $gpsUrl = $gps
    ? (\Illuminate\Support\Str::startsWith($gps, ['http://', 'https://']) ? $gps : 'https://www.google.com/maps?q=' . urlencode($gps))
    : null;
@endphp

<div class="ti-page">
  <div class="ti-header-card">
    <div class="ti-header-main">
      <div class="ti-header-icon">
        <i class="bx bx-lock-open-alt"></i>
      </div>
      <div>
        <ul class="ti-breadcrumb">
          <li><a href="/">Dashboard</a></li>
          <li class="ti-breadcrumb-sep">/</li>
          <li><a href="/tiket-open?tab={{ $type }}">Tiket Open ({{ $typeLabel }})</a></li>
          <li class="ti-breadcrumb-sep">/</li>
          <li>Form Open Tiket</li>
        </ul>
        <h4 class="ti-page-title">Form Open Tiket {{ $typeLabel }} &mdash; {{ $targetName }}</h4>
        <p class="ti-page-subtitle">Formulir pembukaan tiket gangguan atau maintenance perangkat infrastruktur.</p>
      </div>
    </div>
    <div>
      <a href="/tiket-open?tab={{ $type }}" class="ti-btn ti-btn--secondary">
        <i class="bx bx-arrow-back"></i>
        <span>Kembali</span>
      </a>
    </div>
  </div>

  <div class="ti-split-grid">
    {{-- Info Perangkat --}}
    <div class="ti-surface-card">
      <div class="ti-card-head">
        <i class="bx bx-network-chart"></i>
        <span>Informasi Perangkat ({{ $typeLabel }})</span>
      </div>
      <div class="ti-card-body">
        <div class="ti-kv-list">
          <div class="ti-kv-item">
            <span class="ti-kv-label">Nama {{ $typeLabel }}</span>
            <span class="ti-kv-val">{{ $targetName }}</span>
          </div>

          @if($type === 'odp')
            <div class="ti-kv-item">
              <span class="ti-kv-label">ODC Induk</span>
              <span class="ti-kv-val">{{ $target->odc->nama_odc ?? '-' }}</span>
            </div>
            <div class="ti-kv-item">
              <span class="ti-kv-label">OLT &amp; Server</span>
              <span class="ti-kv-val">{{ ($target->odc->olt->nama_lokasi ?? '-') . ' (' . ($target->odc->olt->server->lokasi_server ?? '-') . ')' }}</span>
            </div>
            <div class="ti-kv-item">
              <span class="ti-kv-label">Rasio / Port Out</span>
              <span class="ti-kv-val">{{ ($target->rasio ?? '-') . ' / ' . ($target->port_out ?? '-') }}</span>
            </div>
            <div class="ti-kv-item">
              <span class="ti-kv-label">Redaman Tercatat</span>
              <span class="ti-kv-val">{{ $target->redaman ? $target->redaman . ' dBm' : '-' }}</span>
            </div>
          @elseif($type === 'odc')
            <div class="ti-kv-item">
              <span class="ti-kv-label">OLT Induk</span>
              <span class="ti-kv-val">{{ $target->olt->nama_lokasi ?? '-' }}</span>
            </div>
            <div class="ti-kv-item">
              <span class="ti-kv-label">Server</span>
              <span class="ti-kv-val">{{ $target->olt->server->lokasi_server ?? '-' }}</span>
            </div>
            <div class="ti-kv-item">
              <span class="ti-kv-label">Port PON</span>
              <span class="ti-kv-val">{{ $target->pon_port ?? '-' }}</span>
            </div>
            <div class="ti-kv-item">
              <span class="ti-kv-label">Redaman Tercatat</span>
              <span class="ti-kv-val">{{ $target->redaman ? $target->redaman . ' dBm' : '-' }}</span>
            </div>
          @else
            <div class="ti-kv-item">
              <span class="ti-kv-label">Server</span>
              <span class="ti-kv-val">{{ $target->server->lokasi_server ?? '-' }}</span>
            </div>
            <div class="ti-kv-item">
              <span class="ti-kv-label">Jumlah Port PON</span>
              <span class="ti-kv-val">{{ $target->jumlah_pon ?? 8 }} Port</span>
            </div>
          @endif
        </div>

        <div class="ti-impact-banner">
          <div>
            <div class="fw-bold" style="color: var(--ti-warn-text); font-size: 0.84rem;">Estimasi Pelanggan Terdampak</div>
            <div style="font-size: 0.75rem; color: var(--ti-text-muted);">Pelanggan aktif / blokir di bawah {{ $typeLabel }} ini</div>
          </div>
          <span class="ti-impact-count">{{ $affectedCustomers }} Pelanggan</span>
        </div>

        @if($gpsUrl)
          <a href="{{ $gpsUrl }}" target="_blank" class="ti-btn ti-btn--secondary w-100 mt-3">
            <i class="bx bx-map"></i>
            <span>Lihat Lokasi di Google Maps</span>
          </a>
        @endif
      </div>
    </div>

    {{-- Form Open Tiket --}}
    <div class="ti-surface-card">
      <div class="ti-card-head">
        <i class="bx bx-edit-alt"></i>
        <span>Detail Tiket Infrastruktur</span>
      </div>
      <div class="ti-card-body">
        @if($errors->any())
          <div class="alert alert-danger mb-3">
            <ul class="mb-0 ps-3">
              @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <form action="{{ route('tiket-infra.store') }}" method="POST" enctype="multipart/form-data">
          @csrf
          <input type="hidden" name="target_type" value="{{ $type }}">
          <input type="hidden" name="target_id" value="{{ $target->id }}">

          <div class="ti-form-grid">
            <div class="ti-field ti-col-6">
              <label for="kategori_gangguan">Kategori Gangguan <span class="text-danger">*</span></label>
              <select id="kategori_gangguan" name="kategori_gangguan" class="ti-select" required>
                <option value="" disabled selected>Pilih Kategori</option>
                @foreach($kategoriList as $kat)
                  <option value="{{ $kat }}" {{ old('kategori_gangguan') === $kat ? 'selected' : '' }}>{{ $kat }}</option>
                @endforeach
              </select>
            </div>

            <div class="ti-field ti-col-6">
              <label for="prioritas">Prioritas <span class="text-danger">*</span></label>
              <select id="prioritas" name="prioritas" class="ti-select" required>
                @foreach($prioritasList as $key => $label)
                  <option value="{{ $key }}" {{ old('prioritas', $defaultPrioritas) === $key ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
              </select>
            </div>

            @if(in_array($type, ['odp', 'odc'], true))
              <div class="ti-field ti-col-12">
                <label for="redaman_awal">Redaman Awal (dBm)</label>
                <input type="text" id="redaman_awal" name="redaman_awal" class="ti-input" value="{{ old('redaman_awal', $target->redaman ?? '') }}" placeholder="Contoh: -22.5">
              </div>
            @endif

            <div class="ti-field ti-col-12">
              <label for="keterangan">Keterangan Gangguan <span class="text-danger">*</span></label>
              <textarea id="keterangan" name="keterangan" class="ti-textarea" rows="4" required placeholder="Jelaskan kondisi gangguan pada {{ $typeLabel }}...">{{ old('keterangan') }}</textarea>
            </div>

            <div class="ti-field ti-col-12">
              <label for="foto_awal">Foto Kondisi Awal (Opsional)</label>
              <input type="file" id="foto_awal" name="foto_awal" class="ti-input" accept="image/jpeg,image/png,image/jpg,image/webp">
              <small class="text-muted">Maksimal 5 MB (JPG, PNG, WEBP)</small>
            </div>
          </div>

          <div class="ti-form-actions">
            <a href="/tiket-open?tab={{ $type }}" class="ti-btn ti-btn--secondary">Batal</a>
            <button type="submit" class="ti-btn ti-btn--danger">
              <i class="bx bx-lock-open-alt"></i>
              <span>Buka Tiket {{ $typeLabel }}</span>
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
