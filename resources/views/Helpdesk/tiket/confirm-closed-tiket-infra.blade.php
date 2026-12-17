@extends('layouts.contentNavbarLayout')

@section('title', 'Tutup Tiket Infrastruktur')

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

  .ti-header-main { display: flex; align-items: flex-start; gap: 0.9rem; min-width: 0; }

  .ti-header-icon {
    width: 44px;
    height: 44px;
    border-radius: var(--ti-radius-md);
    background: var(--ti-success-bg);
    color: var(--ti-success-text);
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

  .ti-page-title {
    font-size: 1.3rem;
    font-weight: 800;
    letter-spacing: -0.02em;
    color: var(--ti-text-primary);
    margin: 0;
    line-height: 1.25;
  }

  .ti-page-subtitle { font-size: 0.84rem; color: var(--ti-text-muted); margin: 0.25rem 0 0; }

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

  .ti-btn--success { background: #047857; border-color: #047857; color: #ffffff; }
  .ti-btn--success:hover { background: #065f46; color: #ffffff; }
  .ti-btn--secondary { background: #ffffff; border-color: var(--ti-border-strong); color: var(--ti-text-secondary); }
  .ti-btn--secondary:hover { background: var(--ti-bg-subtle); color: var(--ti-text-primary); }
  .ti-btn--outline-accent { background: var(--ti-accent-soft); border-color: #c7d2fe; color: var(--ti-accent); min-height: 32px; padding: 0.32rem 0.72rem; font-size: 0.76rem; }
  .ti-btn--outline-accent:hover { background: #e0e7ff; }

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

  .ti-kv-list { display: flex; flex-direction: column; gap: 0.75rem; }

  .ti-kv-item {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 1rem;
    padding-bottom: 0.65rem;
    border-bottom: 1px solid #f1f5f9;
    font-size: 0.825rem;
  }

  .ti-kv-label { color: var(--ti-text-muted); font-weight: 500; }
  .ti-kv-val { color: var(--ti-text-primary); font-weight: 700; text-align: right; }

  .ti-badge {
    display: inline-flex;
    align-items: center;
    padding: 0.2rem 0.58rem;
    border-radius: 999px;
    font-size: 0.72rem;
    font-weight: 700;
    border: 1px solid transparent;
  }

  .ti-badge--info { background: var(--ti-info-bg); border-color: var(--ti-info-border); color: var(--ti-info-text); }
  .ti-badge--danger { background: var(--ti-danger-bg); border-color: var(--ti-danger-border); color: var(--ti-danger-text); }

  .ti-note-box {
    margin-top: 1rem;
    padding: 0.85rem 1rem;
    border-radius: 10px;
    background: var(--ti-bg-subtle);
    border: 1px solid var(--ti-border);
    font-size: 0.82rem;
    color: var(--ti-text-secondary);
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

  .ti-field { display: flex; flex-direction: column; gap: 0.35rem; min-width: 0; }
  .ti-field label { font-size: 0.78rem; font-weight: 600; color: var(--ti-text-secondary); margin: 0; }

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

  .ti-input, .ti-select { min-height: 40px; }

  .ti-input:focus, .ti-select:focus, .ti-textarea:focus {
    outline: none;
    border-color: var(--ti-accent);
    box-shadow: 0 0 0 3px rgba(67, 56, 202, 0.14);
  }

  .ti-logistik-panel {
    margin-top: 1.15rem;
    padding: 1.1rem;
    border-radius: 12px;
    background: var(--ti-bg-subtle);
    border: 1px solid var(--ti-border);
  }

  .ti-logistik-title {
    font-size: 0.86rem;
    font-weight: 700;
    color: var(--ti-text-primary);
    display: flex;
    align-items: center;
    gap: 0.4rem;
    margin-bottom: 0.25rem;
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
<div class="ti-page">
  <div class="ti-header-card">
    <div class="ti-header-main">
      <div class="ti-header-icon">
        <i class="bx bx-check-circle"></i>
      </div>
      <div>
        <ul class="ti-breadcrumb">
          <li><a href="/">Dashboard</a></li>
          <li class="ti-breadcrumb-sep">/</li>
          <li><a href="/tiket-closed?tab=infrastruktur">Tiket Infrastruktur</a></li>
          <li class="ti-breadcrumb-sep">/</li>
          <li>Tutup Tiket {{ $tiket->kode_tiket }}</li>
        </ul>
        <h4 class="ti-page-title">Penutupan Tiket {{ $tiket->kode_tiket }}</h4>
        <p class="ti-page-subtitle">{{ strtoupper($tiket->target_type) }}: {{ $tiket->target_name }} &middot; {{ $tiket->target_hierarchy }}</p>
      </div>
    </div>
    <div>
      <a href="/tiket-closed?tab=infrastruktur" class="ti-btn ti-btn--secondary">
        <i class="bx bx-arrow-back"></i>
        <span>Kembali</span>
      </a>
    </div>
  </div>

  <div class="ti-split-grid">
    {{-- Ringkasan Tiket --}}
    <div class="ti-surface-card">
      <div class="ti-card-head">
        <i class="bx bx-info-circle"></i>
        <span>Ringkasan Tiket</span>
      </div>
      <div class="ti-card-body">
        <div class="ti-kv-list">
          <div class="ti-kv-item">
            <span class="ti-kv-label">Kode Tiket</span>
            <span class="ti-kv-val">{{ $tiket->kode_tiket }}</span>
          </div>
          <div class="ti-kv-item">
            <span class="ti-kv-label">Perangkat</span>
            <span class="ti-kv-val">{{ strtoupper($tiket->target_type) }} &mdash; {{ $tiket->target_name }}</span>
          </div>
          <div class="ti-kv-item">
            <span class="ti-kv-label">Hirarki</span>
            <span class="ti-kv-val">{{ $tiket->target_hierarchy }}</span>
          </div>
          <div class="ti-kv-item">
            <span class="ti-kv-label">Kategori</span>
            <span class="ti-kv-val"><span class="ti-badge ti-badge--info">{{ $tiket->kategori_gangguan }}</span></span>
          </div>
          <div class="ti-kv-item">
            <span class="ti-kv-label">Prioritas</span>
            <span class="ti-kv-val"><span class="ti-badge ti-badge--danger text-uppercase">{{ $tiket->prioritas }}</span></span>
          </div>
          <div class="ti-kv-item">
            <span class="ti-kv-label">Dampak Pelanggan</span>
            <span class="ti-kv-val">{{ $tiket->affected_customers_count }} Pelanggan</span>
          </div>
          <div class="ti-kv-item">
            <span class="ti-kv-label">Redaman Awal</span>
            <span class="ti-kv-val">{{ $tiket->redaman_awal ? $tiket->redaman_awal . ' dBm' : '-' }}</span>
          </div>
          <div class="ti-kv-item" style="border-bottom: none; padding-bottom: 0;">
            <span class="ti-kv-label">Dibuka Oleh</span>
            <span class="ti-kv-val">{{ $tiket->openedBy->name ?? '-' }} ({{ $tiket->opened_at?->translatedFormat('d M Y H:i') ?? '-' }})</span>
          </div>
        </div>

        <div class="ti-note-box">
          <div class="fw-bold mb-1" style="font-size: 0.75rem; color: var(--ti-text-muted); text-transform: uppercase;">Keterangan Awal</div>
          <div>{{ $tiket->keterangan }}</div>
        </div>

        @if($tiket->foto_awal)
          <div class="mt-3">
            <div class="fw-bold mb-1" style="font-size: 0.75rem; color: var(--ti-text-muted); text-transform: uppercase;">Foto Kondisi Awal</div>
            <a href="{{ asset($tiket->foto_awal) }}" target="_blank">
              <img src="{{ asset($tiket->foto_awal) }}" alt="Foto Awal" class="img-fluid rounded border" style="max-height: 220px;">
            </a>
          </div>
        @endif
      </div>
    </div>

    {{-- Form Close Tiket --}}
    <div class="ti-surface-card">
      <div class="ti-card-head">
        <i class="bx bx-task"></i>
        <span>Form Penyelesaian Tiket</span>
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

        <form action="{{ route('tiket-infra.close', $tiket->id) }}" method="POST" enctype="multipart/form-data">
          @csrf

          <div class="ti-form-grid">
            <div class="ti-field ti-col-12">
              <label for="root_cause">Akar Masalah (Root Cause) <span class="text-danger">*</span></label>
              <textarea id="root_cause" name="root_cause" class="ti-textarea" rows="3" required placeholder="Contoh: Kabel feeder putus akibat tertimpa pohon / splitter loss...">{{ old('root_cause') }}</textarea>
            </div>

            <div class="ti-field ti-col-12">
              <label for="tindakan_perbaikan">Tindakan Perbaikan <span class="text-danger">*</span></label>
              <textarea id="tindakan_perbaikan" name="tindakan_perbaikan" class="ti-textarea" rows="3" required placeholder="Contoh: Splicing ulang core 4 dan penggantian pigtail...">{{ old('tindakan_perbaikan') }}</textarea>
            </div>

            <div class="ti-field ti-col-6">
              <label for="teknisi_id">Teknisi Pelaksana</label>
              <select id="teknisi_id" name="teknisi_id" class="ti-select">
                <option value="">-- Sesuai User Login --</option>
                @foreach($teknisiList as $tek)
                  <option value="{{ $tek->id }}" {{ (string) old('teknisi_id', $tiket->teknisi_id) === (string) $tek->id ? 'selected' : '' }}>{{ $tek->name }}</option>
                @endforeach
              </select>
            </div>

            @if(in_array($tiket->target_type, ['odp', 'odc'], true))
              <div class="ti-field ti-col-6">
                <label for="redaman_akhir">Redaman Akhir (dBm)</label>
                <input type="text" id="redaman_akhir" name="redaman_akhir" class="ti-input" value="{{ old('redaman_akhir') }}" placeholder="Contoh: -19.8">
                <div class="form-check mt-1">
                  <input class="form-check-input" type="checkbox" name="update_redaman_topologi" value="1" id="updateRedamanCheck" {{ old('update_redaman_topologi', '1') ? 'checked' : '' }}>
                  <label class="form-check-label small" for="updateRedamanCheck">
                    Perbarui nilai redaman pada data {{ strtoupper($tiket->target_type) }}
                  </label>
                </div>
              </div>
            @endif

            <div class="ti-field ti-col-12">
              <label for="fotoSelesaiInput">Foto Bukti Selesai <span class="text-danger">* (Wajib)</span></label>
              <input type="file" name="foto_selesai" id="fotoSelesaiInput" class="ti-input" accept="image/jpeg,image/png,image/jpg,image/webp" required>
              <small class="text-muted">Wajib unggah foto hasil perbaikan/redaman (Maks. 5 MB: JPG, PNG, WEBP)</small>
              <div id="fotoPreviewWrap" class="mt-2 d-none">
                <img id="fotoPreviewImg" src="#" alt="Preview Foto Selesai" class="img-fluid rounded border" style="max-height: 200px;">
              </div>
            </div>
          </div>

          <div class="ti-logistik-panel">
            <div class="ti-logistik-title">
              <i class="bx bx-package text-primary"></i>
              <span>Integrasi Logistik (Opsional)</span>
            </div>
            <small class="text-muted d-block mb-3">Isi bagian ini jika ada penggantian perangkat/splitter atau pemakaian material habis pakai dari stok logistik.</small>

            <div class="ti-form-grid">
              <div class="ti-field ti-col-6">
                <label for="old_modem_detail_id">Perangkat Lama Dilepas</label>
                <select id="old_modem_detail_id" name="old_modem_detail_id" class="ti-select">
                  <option value="">-- Tidak Ada Penggantian --</option>
                  @foreach($installedDevices ?? [] as $dev)
                    <option value="{{ $dev->id }}" {{ (string) old('old_modem_detail_id') === (string) $dev->id ? 'selected' : '' }}>
                      {{ $dev->perangkat->nama_perangkat ?? 'Perangkat' }} (SN: {{ $dev->serial_number ?? '-' }})
                    </option>
                  @endforeach
                </select>
              </div>

              <div class="ti-field ti-col-6">
                <label for="old_modem_status">Status Perangkat Lama</label>
                <select id="old_modem_status" name="old_modem_status" class="ti-select">
                  <option value="15" {{ old('old_modem_status', '15') == '15' ? 'selected' : '' }}>Rusak (Masuk Barang Rusak)</option>
                  <option value="4" {{ old('old_modem_status') == '4' ? 'selected' : '' }}>Maintenance / Perbaikan</option>
                  <option value="14" {{ old('old_modem_status') == '14' ? 'selected' : '' }}>Kembali Tersedia</option>
                </select>
              </div>

              <div class="ti-field ti-col-12">
                <label for="new_modem_detail_id">Perangkat Pengganti dari Stok Tersedia</label>
                <select id="new_modem_detail_id" name="new_modem_detail_id" class="ti-select">
                  <option value="">-- Tidak Ada Perangkat Pengganti --</option>
                  @foreach($availableDevices ?? [] as $avail)
                    <option value="{{ $avail->id }}" {{ (string) old('new_modem_detail_id') === (string) $avail->id ? 'selected' : '' }}>
                      {{ $avail->perangkat->nama_perangkat ?? 'Perangkat' }} | SN: {{ $avail->serial_number ?? '-' }} {{ $avail->rasio ? '| Rasio: ' . $avail->rasio : '' }}
                    </option>
                  @endforeach
                </select>
              </div>
            </div>

            <div class="mt-3">
              <div class="d-flex justify-content-between align-items-center mb-2">
                <label class="fw-semibold mb-0" style="font-size: 0.78rem; color: var(--ti-text-secondary);">Material Habis Pakai (Kabel, Pigtail, Closure, dll)</label>
                <button type="button" class="ti-btn ti-btn--outline-accent" id="addMaterialRowBtn">
                  <i class="bx bx-plus"></i> Tambah Material
                </button>
              </div>
              <div id="materialsContainer" class="d-flex flex-column gap-2"></div>
            </div>
          </div>

          <div class="ti-form-actions">
            <a href="/tiket-closed?tab=infrastruktur" class="ti-btn ti-btn--secondary">Batal</a>
            <button type="submit" class="ti-btn ti-btn--success">
              <i class="bx bx-check-circle"></i>
              <span>Tutup Tiket Infrastruktur</span>
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection

@section('page-script')
<script>
document.addEventListener('DOMContentLoaded', function() {
  const input = document.getElementById('fotoSelesaiInput');
  const wrap = document.getElementById('fotoPreviewWrap');
  const img = document.getElementById('fotoPreviewImg');

  if (input && wrap && img) {
    input.addEventListener('change', function() {
      const file = this.files && this.files[0];
      if (!file) {
        wrap.classList.add('d-none');
        return;
      }
      const reader = new FileReader();
      reader.onload = function(e) {
        img.src = e.target.result;
        wrap.classList.remove('d-none');
      };
      reader.readAsDataURL(file);
    });
  }

  const container = document.getElementById('materialsContainer');
  const addBtn = document.getElementById('addMaterialRowBtn');
  let matIdx = 0;
  const materialOptions = `@foreach($consumableMaterials ?? [] as $mat)<option value="{{ $mat->id }}">{{ $mat->nama_perangkat }} (Stok: {{ $mat->jumlah_stok }})</option>@endforeach`;

  if (addBtn && container) {
    addBtn.addEventListener('click', function() {
      const row = document.createElement('div');
      row.className = 'row g-2 align-items-center material-row';
      row.innerHTML =
        '<div class="col-7">' +
          '<select name="materials[' + matIdx + '][perangkat_id]" class="form-select form-select-sm">' +
            '<option value="">-- Pilih Material --</option>' +
            materialOptions +
          '</select>' +
        '</div>' +
        '<div class="col-3">' +
          '<input type="number" name="materials[' + matIdx + '][qty]" class="form-control form-control-sm" min="1" placeholder="Qty">' +
        '</div>' +
        '<div class="col-2 text-end">' +
          '<button type="button" class="btn btn-outline-danger btn-sm remove-material-row"><i class="bx bx-trash"></i></button>' +
        '</div>';
      container.appendChild(row);
      matIdx++;
    });

    container.addEventListener('click', function(e) {
      const btn = e.target.closest('.remove-material-row');
      if (btn) {
        btn.closest('.material-row').remove();
      }
    });
  }
});
</script>
@endsection
