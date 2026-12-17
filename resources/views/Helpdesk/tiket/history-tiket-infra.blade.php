@extends('layouts.contentNavbarLayout')

@section('title', 'History Tiket Infrastruktur')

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
    --ti-shadow-sm: 0 1px 2px rgba(15, 23, 42, 0.04), 0 1px 3px rgba(15, 23, 42, 0.03);
  }

  .ti-page { display: flex; flex-direction: column; gap: 1.25rem; color: var(--ti-text-primary); }
  .ti-tabular { font-variant-numeric: tabular-nums; }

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

  .ti-header-main { display: flex; align-items: flex-start; gap: 0.9rem; min-width: 0; }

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

  .ti-breadcrumb a { color: var(--ti-text-muted); text-decoration: none; font-weight: 500; }
  .ti-breadcrumb a:hover { color: var(--ti-accent); }
  .ti-breadcrumb-sep { color: #94a3b8; }

  .ti-page-title { font-size: 1.3rem; font-weight: 800; letter-spacing: -0.02em; color: var(--ti-text-primary); margin: 0; }
  .ti-page-subtitle { font-size: 0.84rem; color: var(--ti-text-muted); margin: 0.25rem 0 0; }
  .ti-header-actions { display: flex; flex-wrap: wrap; gap: 0.55rem; }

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
    text-decoration: none;
    border: 1px solid transparent;
    white-space: nowrap;
  }

  .ti-btn--danger { background: #dc2626; border-color: #dc2626; color: #ffffff; }
  .ti-btn--danger:hover { background: #b91c1c; color: #ffffff; }
  .ti-btn--secondary { background: #ffffff; border-color: var(--ti-border-strong); color: var(--ti-text-secondary); }
  .ti-btn--secondary:hover { background: var(--ti-bg-subtle); color: var(--ti-text-primary); }

  .ti-surface-card {
    background: var(--ti-bg-card);
    border: 1px solid var(--ti-border);
    border-radius: var(--ti-radius-lg);
    box-shadow: var(--ti-shadow-sm);
    overflow: hidden;
  }

  .ti-table-header {
    padding: 1rem 1.35rem;
    border-bottom: 1px solid var(--ti-border);
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 0.75rem;
  }

  .ti-table-title { font-size: 0.98rem; font-weight: 700; color: var(--ti-text-primary); margin: 0; }

  .ti-chip {
    display: inline-flex;
    align-items: center;
    padding: 0.24rem 0.68rem;
    border-radius: 999px;
    background: var(--ti-accent-soft);
    border: 1px solid #c7d2fe;
    color: var(--ti-accent);
    font-size: 0.74rem;
    font-weight: 700;
  }

  .ti-table-wrapper { overflow: auto; max-inline-size: 100%; }

  .ti-table { width: 100%; border-collapse: separate; border-spacing: 0; margin: 0; font-size: 0.825rem; }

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

  .ti-table tbody tr td {
    padding: 0.85rem 1rem;
    border-bottom: 1px solid #f1f5f9;
    vertical-align: middle;
    background: #ffffff;
  }

  .ti-table tbody tr:hover td { background: #f8fafc; }

  .ti-badge {
    display: inline-flex;
    align-items: center;
    padding: 0.22rem 0.6rem;
    border-radius: 999px;
    font-size: 0.72rem;
    font-weight: 700;
    border: 1px solid transparent;
    text-decoration: none;
  }

  .ti-badge--success { background: var(--ti-success-bg); border-color: var(--ti-success-border); color: var(--ti-success-text); }
  .ti-badge--warn { background: var(--ti-warn-bg); border-color: var(--ti-warn-border); color: var(--ti-warn-text); }
  .ti-badge--danger { background: var(--ti-danger-bg); border-color: var(--ti-danger-border); color: var(--ti-danger-text); }
  .ti-badge--info { background: var(--ti-info-bg); border-color: var(--ti-info-border); color: var(--ti-info-text); }
  .ti-badge--neutral { background: #f1f5f9; border-color: var(--ti-border); color: var(--ti-text-secondary); }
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
@endphp

<div class="ti-page">
  <div class="ti-header-card">
    <div class="ti-header-main">
      <div class="ti-header-icon">
        <i class="bx bx-history"></i>
      </div>
      <div>
        <ul class="ti-breadcrumb">
          <li><a href="/">Dashboard</a></li>
          <li class="ti-breadcrumb-sep">/</li>
          <li><a href="/tiket-open?tab={{ $type }}">Tiket Open ({{ $typeLabel }})</a></li>
          <li class="ti-breadcrumb-sep">/</li>
          <li>History</li>
        </ul>
        <h4 class="ti-page-title">History Tiket {{ $typeLabel }} &mdash; {{ $targetName }}</h4>
        <p class="ti-page-subtitle">Riwayat seluruh tiket gangguan, perbaikan, dan pemakaian material perangkat ini.</p>
      </div>
    </div>
    <div class="ti-header-actions">
      <a href="/tiket-open?tab={{ $type }}" class="ti-btn ti-btn--secondary">
        <i class="bx bx-arrow-back"></i>
        <span>Kembali</span>
      </a>
      <a href="/open-tiket-infra/{{ $type }}/{{ $target->id }}" class="ti-btn ti-btn--danger">
        <i class="bx bx-lock-open-alt"></i>
        <span>Buka Tiket</span>
      </a>
    </div>
  </div>

  <div class="ti-surface-card">
    <div class="ti-table-header">
      <h5 class="ti-table-title">Riwayat Tiket</h5>
      <span class="ti-chip ti-tabular">{{ method_exists($tickets, 'total') ? $tickets->total() : $tickets->count() }} Tiket</span>
    </div>

    <div class="ti-table-wrapper">
      <table class="ti-table">
        <thead>
          <tr>
            <th>Kode Tiket</th>
            <th>Kategori &amp; Prioritas</th>
            <th>Keterangan / Root Cause</th>
            <th>Durasi (MTTR)</th>
            <th>Status</th>
            <th>Foto</th>
            <th>Waktu</th>
          </tr>
        </thead>
        <tbody>
          @forelse($tickets as $item)
            <tr>
              <td class="fw-bold ti-tabular" style="color: var(--ti-accent);">{{ $item->kode_tiket }}</td>
              <td>
                <div class="fw-semibold">{{ $item->kategori_gangguan }}</div>
                <span class="ti-badge ti-badge--neutral text-uppercase mt-1">{{ $item->prioritas }}</span>
              </td>
              <td style="max-width: 340px;">
                <div class="small"><strong>Keluhan:</strong> {{ $item->keterangan }}</div>
                @if($item->root_cause)
                  <div class="small text-muted mt-1"><strong>Root Cause:</strong> {{ $item->root_cause }}</div>
                @endif
                @if($item->tindakan_perbaikan)
                  <div class="small text-muted"><strong>Tindakan:</strong> {{ $item->tindakan_perbaikan }}</div>
                @endif
                @if(!empty($item->material_digunakan))
                  <div class="mt-1 d-flex flex-wrap gap-1">
                    @foreach($item->material_digunakan as $mat)
                      <span class="ti-badge ti-badge--info">{{ $mat['nama_perangkat'] ?? '-' }} ({{ $mat['qty'] ?? 0 }})</span>
                    @endforeach
                  </div>
                @endif
                @if($item->alasan_batal)
                  <div class="small text-danger mt-1"><strong>Batal:</strong> {{ $item->alasan_batal }}</div>
                @endif
              </td>
              <td class="ti-tabular">{{ $item->duration_label }}</td>
              <td>
                @if($item->status === 'closed')
                  <span class="ti-badge ti-badge--success">Closed</span>
                @elseif($item->status === 'cancelled')
                  <span class="ti-badge ti-badge--danger">Dibatalkan</span>
                @else
                  <span class="ti-badge ti-badge--warn">Open</span>
                @endif
              </td>
              <td>
                <div class="d-flex flex-column gap-1">
                  @if($item->foto_awal)
                    <a href="{{ asset($item->foto_awal) }}" target="_blank" class="ti-badge ti-badge--info">Foto Awal</a>
                  @endif
                  @if($item->foto_selesai)
                    <a href="{{ asset($item->foto_selesai) }}" target="_blank" class="ti-badge ti-badge--success">Foto Selesai</a>
                  @endif
                </div>
              </td>
              <td class="small ti-tabular">
                <div>Buka: {{ $item->opened_at?->translatedFormat('d M Y H:i') ?? '-' }}</div>
                @if($item->closed_at)
                  <div style="color: var(--ti-success-text);">Tutup: {{ $item->closed_at->translatedFormat('d M Y H:i') }}</div>
                @endif
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="7" class="text-center text-muted py-5">Belum ada riwayat tiket untuk perangkat ini.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    @if($tickets->hasPages())
      <div class="p-3 border-top">
        {{ $tickets->links('pagination::bootstrap-5') }}
      </div>
    @endif
  </div>
</div>
@endsection
