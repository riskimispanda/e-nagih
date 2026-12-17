@php
  $bundleTotal = (float) ($liveTotal ?? 0);
  $formattedTotal = 'Rp ' . number_format($bundleTotal, 0, ',', '.');
  $unpaidCount = $unpaidInvoices->count();
  $paidCount = $paidInvoices->count();
  $allPaid = $unpaidCount === 0;
  $hasPartialPaid = !$allPaid && $paidCount > 0;
  $invoiceCode = $bundle->merchant_ref ?: ('BND-' . $bundle->id);

  $groupLabels = [
    'E-Wallet' => 'QRIS & E-Wallet',
    'Virtual Account' => 'Virtual Account Bank',
    'Convenience Store' => 'Gerai Retail',
  ];
  $groupOrder = ['E-Wallet', 'Virtual Account', 'Convenience Store'];
  $groupedChannels = [];
  $channelCount = 0;
  foreach (($channels ?? []) as $channel) {
    $rawGroup = $channel['group'] ?? 'Metode Lainnya';
    $groupedChannels[$rawGroup][] = $channel;
    $channelCount++;
  }
  uksort($groupedChannels, function ($a, $b) use ($groupOrder) {
    $posA = array_search($a, $groupOrder, true);
    $posB = array_search($b, $groupOrder, true);
    $rankA = $posA === false ? 99 : $posA;
    $rankB = $posB === false ? 99 : $posB;
    return $rankA <=> $rankB;
  });

  $oldMethod = old('payment_method', '');
  $encryptedCustomerId = encrypt($bundle->customer_id);
  $singleQuery = ['mode' => 'single'];
  if (request()->filled('invoice_id')) {
    $singleQuery['invoice_id'] = (int) request()->query('invoice_id');
  }
  $backToSingleUrl = route('payment.show', $encryptedCustomerId) . '?' . http_build_query($singleQuery);
@endphp
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tagihan Gabungan ({{ $invoiceCode }}) | Niscala Network Media</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    :root {
      --bg-canvas: #F5F5F9;
      --bg-card: #FFFFFF;
      --bg-subtle: #F8FAFC;
      --bg-slate-100: #F1F5F9;

      --slate-900: #0F172A;
      --slate-800: #1E293B;
      --slate-700: #334155;
      --slate-600: #475569;
      --slate-500: #64748B;
      --slate-200: #E2E8F0;
      --slate-100: #F1F5F9;
      --border-control: #768396;

      --indigo-600: #4F46E5;
      --indigo-700: #4338CA;
      --indigo-50: #EEF2FF;
      --indigo-200: #C7D2FE;

      --emerald-700: #047857;
      --emerald-600: #059669;
      --emerald-50: #ECFDF5;
      --emerald-200: #A7F3D0;

      --amber-700: #B45309;
      --amber-50: #FFFBEB;
      --amber-200: #FDE68A;

      --rose-700: #BE123C;
      --rose-50: #FFF1F2;
      --rose-200: #FECDD3;

      --radius-card: 12px;
      --radius-tile: 10px;
      --radius-tile-sm: 8px;
      --radius-control: 8px;
      --shadow-card: 0 2px 6px rgba(15, 23, 42, 0.04);
      --shadow-card-hover: 0 6px 14px rgba(15, 23, 42, 0.06);
      --focus-ring: 0 0 0 3px rgba(79, 70, 229, 0.32);
    }

    *,
    *::before,
    *::after {
      box-sizing: border-box;
    }

    body {
      margin: 0;
      min-height: 100vh;
      font-family: 'Public Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
      background: var(--bg-canvas);
      color: var(--slate-800);
      font-size: 14px;
      line-height: 1.5;
      -webkit-font-smoothing: antialiased;
    }

    .tabular-nums {
      font-variant-numeric: tabular-nums;
    }

    .dash-wrapper {
      max-width: 1120px;
      margin: 0 auto;
      padding: 20px 16px 36px;
      display: flex;
      flex-direction: column;
      gap: 20px;
    }

    .page-header {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 14px;
    }

    .header-brand-row {
      display: flex;
      align-items: center;
      gap: 12px;
      min-width: 0;
    }

    .brand-logo-wrap {
      width: 44px;
      height: 44px;
      border-radius: 10px;
      background: var(--bg-card);
      border: 1px solid var(--slate-200);
      box-shadow: var(--shadow-card);
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 6px;
      flex-shrink: 0;
    }

    .brand-logo-wrap img {
      width: 100%;
      height: 100%;
      object-fit: contain;
    }

    .page-title {
      margin: 0;
      font-size: 1.375rem;
      font-weight: 700;
      color: var(--slate-800);
      letter-spacing: -0.015em;
      line-height: 1.25;
      display: flex;
      align-items: center;
      flex-wrap: wrap;
      gap: 8px;
    }

    .page-subtitle {
      margin: 3px 0 0;
      color: var(--slate-600);
      font-size: 0.875rem;
    }

    .status-pill {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 4px 10px;
      border-radius: 999px;
      font-size: 0.75rem;
      font-weight: 700;
    }

    .status-pill--bundle {
      background: var(--indigo-50);
      color: var(--indigo-700);
      border: 1px solid var(--indigo-200);
    }

    .status-pill--paid {
      background: var(--emerald-50);
      color: var(--emerald-700);
      border: 1px solid var(--emerald-200);
    }

    .dash-card {
      background: var(--bg-card);
      border: 1px solid var(--slate-200);
      border-radius: var(--radius-card);
      box-shadow: var(--shadow-card);
    }

    .dash-card--overflow {
      overflow: hidden;
    }

    .kpi-grid {
      display: grid;
      grid-template-columns: repeat(4, minmax(0, 1fr));
      gap: 16px;
    }

    .kpi-card {
      background: var(--bg-card);
      border: 1px solid var(--slate-200);
      border-radius: var(--radius-card);
      box-shadow: var(--shadow-card);
      padding: 18px 20px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      gap: 12px;
    }

    .kpi-label {
      font-size: 0.75rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.04em;
      color: var(--slate-600);
    }

    .kpi-value {
      font-size: 1.375rem;
      font-weight: 800;
      color: var(--slate-900);
      letter-spacing: -0.02em;
      line-height: 1.2;
    }

    .kpi-sub {
      margin-top: 4px;
      font-size: 0.75rem;
      color: var(--slate-600);
      font-weight: 500;
    }

    .content-grid {
      display: grid;
      grid-template-columns: minmax(0, 7fr) minmax(0, 5fr);
      gap: 20px;
      align-items: start;
    }

    .card-section-header {
      padding: 16px 20px;
      border-bottom: 1px solid var(--slate-200);
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
      flex-wrap: wrap;
    }

    .card-section-title {
      margin: 0;
      font-size: 0.9375rem;
      font-weight: 700;
      color: var(--slate-800);
    }

    .card-section-subtitle {
      margin: 2px 0 0;
      font-size: 0.75rem;
      color: var(--slate-600);
    }

    .table-wrap {
      overflow-x: auto;
    }

    .inv-table {
      width: 100%;
      border-collapse: collapse;
    }

    .inv-table thead th {
      background: var(--bg-subtle);
      color: var(--slate-600);
      font-size: 0.6875rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.05em;
      padding: 11px 20px;
      text-align: left;
      border-bottom: 1px solid var(--slate-200);
    }

    .inv-table thead th.col-num,
    .inv-table tbody td.col-num,
    .inv-table tfoot td.col-num {
      text-align: right;
    }

    .inv-table tbody td {
      padding: 14px 20px;
      border-bottom: 1px solid var(--slate-100);
      vertical-align: top;
    }

    .inv-table tfoot td {
      padding: 13px 20px;
      background: var(--bg-subtle);
      border-top: 1px solid var(--slate-200);
    }

    .grand-label {
      font-weight: 700;
      color: var(--slate-800);
    }

    .grand-amount {
      font-size: 1.125rem;
      font-weight: 800;
      color: var(--indigo-700);
    }

    .alert-banner {
      display: flex;
      align-items: flex-start;
      gap: 10px;
      padding: 12px 15px;
      border-radius: var(--radius-card);
      font-size: 0.84rem;
      font-weight: 500;
      border: 1px solid transparent;
    }

    .alert-banner--error {
      background: var(--rose-50);
      border-color: var(--rose-200);
      color: var(--rose-700);
    }

    .alert-banner--info {
      background: var(--indigo-50);
      border-color: var(--indigo-200);
      color: var(--indigo-700);
    }

    .alert-banner--warn {
      background: var(--amber-50);
      border-color: var(--amber-200);
      color: var(--amber-700);
    }

    .checkout-body {
      padding: 18px 20px 20px;
    }

    .channel-fieldset {
      border: 0;
      margin: 0;
      padding: 0;
    }

    .channel-group + .channel-group {
      margin-top: 16px;
    }

    .channel-group-title {
      font-size: 0.6875rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.05em;
      color: var(--slate-600);
      margin: 0 0 8px;
    }

    .channel-list {
      display: flex;
      flex-direction: column;
      gap: 8px;
    }

    .channel-option {
      position: relative;
    }

    .channel-radio {
      position: absolute;
      opacity: 0;
      width: 1px;
      height: 1px;
    }

    .channel-label {
      display: flex;
      align-items: center;
      gap: 12px;
      min-height: 54px;
      padding: 10px 12px;
      border-radius: var(--radius-control);
      border: 1px solid var(--border-control);
      background: var(--bg-card);
      cursor: pointer;
    }

    .channel-label:hover {
      border-color: var(--indigo-600);
      background: var(--bg-subtle);
    }

    .channel-radio:checked + .channel-label {
      border-color: var(--indigo-600);
      background: var(--indigo-50);
      box-shadow: inset 0 0 0 1px var(--indigo-600);
    }

    .channel-icon-box {
      width: 48px;
      height: 32px;
      border-radius: var(--radius-tile-sm);
      border: 1px solid var(--slate-200);
      background: #FFFFFF;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 3px 4px;
      flex-shrink: 0;
    }

    .channel-icon-box img {
      max-width: 100%;
      max-height: 100%;
      object-fit: contain;
    }

    .channel-info {
      flex: 1;
      min-width: 0;
    }

    .channel-name {
      display: block;
      font-size: 0.875rem;
      font-weight: 700;
      color: var(--slate-800);
    }

    .channel-fee {
      display: block;
      font-size: 0.75rem;
      color: var(--slate-600);
    }

    .btn-action {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      min-height: 44px;
      padding: 10px 16px;
      border-radius: var(--radius-control);
      font-size: 0.875rem;
      font-weight: 700;
      text-decoration: none;
      border: 1px solid transparent;
      cursor: pointer;
    }

    .btn-action--full {
      width: 100%;
    }

    .btn-action--primary {
      background: var(--indigo-600);
      color: #FFFFFF;
    }

    .btn-action--primary:hover {
      background: var(--indigo-700);
    }

    .btn-action--neutral {
      background: var(--bg-card);
      color: var(--slate-800);
      border-color: var(--border-control);
    }

    .btn-action--success {
      background: var(--emerald-600);
      color: #FFFFFF;
    }

    .active-tx-card {
      background: #EEF2FF;
      border: 1px solid #C7D2FE;
      border-radius: 10px;
      padding: 14px 16px;
      margin-bottom: 16px;
    }

    .active-tx-head {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 8px;
      margin-bottom: 8px;
      flex-wrap: wrap;
    }

    .active-tx-title {
      font-size: 0.875rem;
      font-weight: 700;
      color: #3730A3;
      margin: 0;
    }

    .active-tx-badge {
      font-size: 0.75rem;
      font-weight: 700;
      color: #3730A3;
      background: #FFFFFF;
      border: 1px solid #C7D2FE;
      border-radius: 999px;
      padding: 2px 10px;
    }

    .active-tx-meta {
      font-size: 0.8125rem;
      color: #312E81;
      margin-bottom: 12px;
      display: flex;
      flex-direction: column;
      gap: 4px;
    }

    .active-tx-code-row {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 8px;
      background: #FFFFFF;
      border: 1px dashed #A5B4FC;
      border-radius: 8px;
      padding: 8px 10px;
      margin-bottom: 12px;
    }

    .active-tx-code {
      font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
      font-size: 0.9375rem;
      font-weight: 700;
      color: #0F172A;
    }

    .active-tx-copy-btn {
      font-size: 0.75rem;
      font-weight: 700;
      color: #3730A3;
      background: #EEF2FF;
      border: 1px solid #C7D2FE;
      border-radius: 6px;
      padding: 4px 10px;
      cursor: pointer;
    }

    .active-tx-divider {
      font-size: 0.75rem;
      color: var(--slate-600);
      margin: 0 0 12px;
    }

    .paid-summary-box {
      background: var(--emerald-50);
      border: 1px solid var(--emerald-200);
      border-radius: var(--radius-tile);
      padding: 14px 16px;
      color: var(--emerald-700);
    }

    .form-feedback {
      margin-top: 10px;
      padding: 9px 12px;
      border-radius: var(--radius-control);
      background: var(--rose-50);
      border: 1px solid var(--rose-200);
      color: var(--rose-700);
      font-size: 0.8125rem;
      font-weight: 600;
    }

    @media (max-width: 960px) {
      .kpi-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
      }
      .content-grid {
        grid-template-columns: 1fr;
      }
    }

    @media (max-width: 520px) {
      .kpi-grid {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>

<body>
  <div class="dash-wrapper">
    <header class="page-header">
      <div class="header-brand-row">
        <div class="brand-logo-wrap">
          <img src="/assets/logo-nbilling-header.png" alt="Logo NBilling Niscala">
        </div>
        <div>
          <h1 class="page-title">
            <span>Pembayaran Gabungan</span>
            <span class="status-pill {{ $allPaid ? 'status-pill--paid' : 'status-pill--bundle' }}">
              {{ $allPaid ? 'Semua Lunas' : $unpaidCount . ' Tagihan Aktif' }}
            </span>
          </h1>
          <p class="page-subtitle">
            Pelanggan: <strong>{{ $customer->nama_customer ?? 'Pelanggan' }}</strong>
            &middot; Kode Ref: <strong class="tabular-nums">{{ $invoiceCode }}</strong>
          </p>
        </div>
      </div>

      <a href="{{ $backToSingleUrl }}" class="btn-action btn-action--neutral">
        <span>Bayar 1 Tagihan Saja</span>
      </a>
    </header>

    @if (session('error') || session('info') || session('success') || $errors->any())
      <div style="display: flex; flex-direction: column; gap: 10px;">
        @if (session('error'))
          <div class="alert-banner alert-banner--error" role="alert">{{ session('error') }}</div>
        @endif
        @if ($errors->any())
          <div class="alert-banner alert-banner--error" role="alert">{{ $errors->first() }}</div>
        @endif
        @if (session('info'))
          <div class="alert-banner alert-banner--info" role="status">{{ session('info') }}</div>
        @endif
        @if (session('success'))
          <div class="alert-banner alert-banner--info" role="status">{{ session('success') }}</div>
        @endif
      </div>
    @endif

    @if ($hasPartialPaid)
      <div id="bundle-partial-notice" class="alert-banner alert-banner--warn" role="status">
        <div>
          <strong>Sebagian tagihan sudah dibayar terpisah.</strong>
          <div>
            {{ $paidCount }} tagihan dalam tautan ini sudah berstatus lunas sehingga otomatis dikeluarkan. Nominal di bawah hanya menagih <strong>{{ $unpaidCount }} tagihan yang masih belum dibayar</strong>.
          </div>
        </div>
      </div>
    @endif

    <section class="kpi-grid" aria-label="Ringkasan tagihan gabungan">
      <div class="kpi-card">
        <span class="kpi-label">Total Tagihan Gabungan</span>
        <div>
          <div class="kpi-value tabular-nums">{{ $formattedTotal }}</div>
          <div class="kpi-sub">{{ $allPaid ? 'Seluruh periode telah dilunasi' : $unpaidCount . ' periode belum dibayar' }}</div>
        </div>
      </div>
      <div class="kpi-card">
        <span class="kpi-label">Pelanggan</span>
        <div>
          <div class="kpi-value" style="font-size: 1.05rem;">{{ $customer->nama_customer ?? '-' }}</div>
          <div class="kpi-sub">{{ $customer->no_hp ?? '-' }}</div>
        </div>
      </div>
      <div class="kpi-card">
        <span class="kpi-label">Jumlah Periode</span>
        <div>
          <div class="kpi-value tabular-nums">{{ $unpaidCount + $paidCount }} Periode</div>
          <div class="kpi-sub">{{ $paidCount }} lunas &middot; {{ $unpaidCount }} belum bayar</div>
        </div>
      </div>
      <div class="kpi-card">
        <span class="kpi-label">Referensi Bundle</span>
        <div>
          <div class="kpi-value tabular-nums" style="font-size: 1.05rem;">{{ $invoiceCode }}</div>
          <div class="kpi-sub">Pembayaran 1x transaksi</div>
        </div>
      </div>
    </section>

    <div class="content-grid">
      <article class="dash-card dash-card--overflow">
        <div class="card-section-header">
          <div>
            <h2 class="card-section-title">Rincian Tagihan yang Digabungkan</h2>
            <p class="card-section-subtitle">Semua komponen (diskon, biaya tambahan, tunggakan, dan saldo) sudah diperhitungkan per periode.</p>
          </div>
        </div>
        <div class="table-wrap">
          <table class="inv-table">
            <thead>
              <tr>
                <th>Periode &amp; Paket</th>
                <th>Penyesuaian</th>
                <th class="col-num">Subtotal</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($unpaidInvoices as $inv)
                @php
                  $periode = $inv->jatuh_tempo
                    ? \Carbon\Carbon::parse($inv->jatuh_tempo)->locale('id')->isoFormat('MMMM YYYY')
                    : ('#' . $inv->id);
                  $diskonNom = (float) ($inv->diskon_nominal ?? 0);
                  $diskonPct = rtrim(rtrim(number_format((float) ($inv->diskon_persen ?? 0), 2, '.', ''), '0'), '.');
                @endphp
                <tr>
                  <td>
                    <div style="font-weight: 700; color: var(--slate-900);">{{ $periode }}</div>
                    <div style="font-size: 0.78rem; color: var(--slate-600);">
                      Invoice #{{ $inv->id }} &middot; {{ $inv->paket->nama_paket ?? '-' }}
                    </div>
                  </td>
                  <td style="font-size: 0.78rem; color: var(--slate-600);">
                    <div>Pokok: Rp {{ number_format((float) ($inv->tagihan ?? 0), 0, ',', '.') }}</div>
                    @if ($diskonNom > 0)
                      <div style="color: var(--emerald-700);">Diskon ({{ $diskonPct }}%): - Rp {{ number_format($diskonNom, 0, ',', '.') }}</div>
                    @endif
                    @if ((float) ($inv->tambahan ?? 0) > 0)
                      <div>Tambahan: + Rp {{ number_format((float) $inv->tambahan, 0, ',', '.') }}</div>
                    @endif
                    @if ((float) ($inv->tunggakan ?? 0) > 0)
                      <div style="color: var(--rose-700);">Tunggakan: + Rp {{ number_format((float) $inv->tunggakan, 0, ',', '.') }}</div>
                    @endif
                    @if ((float) ($inv->saldo ?? 0) > 0)
                      <div style="color: var(--emerald-700);">Saldo: - Rp {{ number_format((float) $inv->saldo, 0, ',', '.') }}</div>
                    @endif
                  </td>
                  <td class="col-num tabular-nums" style="font-weight: 700; color: var(--slate-900);">
                    Rp {{ number_format((float) $inv->net_tagihan, 0, ',', '.') }}
                  </td>
                </tr>
              @empty
                @foreach ($paidInvoices as $paidInv)
                  @php
                    $periode = $paidInv->jatuh_tempo
                      ? \Carbon\Carbon::parse($paidInv->jatuh_tempo)->locale('id')->isoFormat('MMMM YYYY')
                      : ('#' . $paidInv->id);
                  @endphp
                  <tr>
                    <td>
                      <div style="font-weight: 700; color: var(--slate-900);">{{ $periode }}</div>
                      <div style="font-size: 0.78rem; color: var(--slate-600);">Invoice #{{ $paidInv->id }}</div>
                    </td>
                    <td>
                      <span class="status-pill status-pill--paid">Lunas</span>
                    </td>
                    <td class="col-num">
                      <a href="/print-kwitansi/{{ encrypt($paidInv->id) }}" target="_blank" rel="noopener noreferrer" class="btn-action btn-action--neutral" style="min-height: 34px; padding: 5px 10px; font-size: 0.78rem;">
                        Cetak Kwitansi
                      </a>
                    </td>
                  </tr>
                @endforeach
              @endforelse
            </tbody>
            <tfoot>
              <tr>
                <td colspan="2"><span class="grand-label">{{ $allPaid ? 'Status Pembayaran' : 'Total yang Harus Dibayar' }}</span></td>
                <td class="col-num"><span class="grand-amount tabular-nums">{{ $allPaid ? 'Lunas' : $formattedTotal }}</span></td>
              </tr>
            </tfoot>
          </table>
        </div>
      </article>

      <aside class="dash-card dash-card--overflow">
        @if (!$allPaid)
          <div class="card-section-header">
            <div>
              <h2 class="card-section-title">Pilih Metode Pembayaran</h2>
              <p class="card-section-subtitle">1 kali transfer untuk melunasi {{ $unpaidCount }} periode</p>
            </div>
          </div>
          <div class="checkout-body">
            @if (!empty($tripayPaidPendingSync))
              <div id="tripay-paid-pending-banner" class="paid-summary-box" role="status">
                <strong>Pembayaran Anda sudah diterima oleh Tripay.</strong>
                <div style="margin-top: 4px;">
                  Sistem sedang menyelesaikan pencatatan otomatis ke NBilling. Anda tidak perlu melakukan transfer ulang.
                </div>
              </div>
            @elseif (empty($groupedChannels))
              <div class="alert-banner alert-banner--error" role="alert">
                <div>
                  <strong>Metode pembayaran tidak dapat dimuat.</strong>
                  @if (!empty($channels_error))
                    <div>{{ $channels_error }}</div>
                  @endif
                </div>
              </div>
            @else
              @if (!empty($activeTransaction) && !empty($activeTransaction['checkout_url']) && str_starts_with($activeTransaction['checkout_url'], 'https://'))
                <div id="active-tx-banner" class="active-tx-card" role="region" aria-label="Transaksi pembayaran aktif">
                  <div class="active-tx-head">
                    <h3 class="active-tx-title">Transaksi Pembayaran Masih Aktif</h3>
                    <span class="active-tx-badge">{{ $activeTransaction['payment_name'] }}</span>
                  </div>
                  <div class="active-tx-meta">
                    <div>Anda sudah memiliki kode pembayaran gabungan aktif untuk tagihan ini. Lanjutkan pada transaksi yang sama agar tidak terbentuk nomor VA ganda.</div>
                    @if (!empty($activeTransaction['expired_at_label']))
                      <div class="tabular-nums">Berlaku hingga: <strong>{{ $activeTransaction['expired_at_label'] }}</strong></div>
                    @endif
                  </div>
                  @if (!empty($activeTransaction['pay_code']))
                    <div class="active-tx-code-row">
                      <span class="active-tx-code tabular-nums" id="active-pay-code">{{ $activeTransaction['pay_code'] }}</span>
                      <button type="button" class="active-tx-copy-btn" id="copy-active-pay-code">Salin VA</button>
                    </div>
                  @endif
                  <a href="{{ $activeTransaction['checkout_url'] }}" class="btn-action btn-action--primary btn-action--full">
                    Lanjutkan Pembayaran ({{ $activeTransaction['payment_name'] }})
                  </a>
                </div>
                <p class="active-tx-divider">Atau pilih metode lain di bawah jika ingin mengganti metode pembayaran:</p>
              @endif

              <form action="{{ route('tripay.payment.bundle', $bundle->token) }}" method="POST" id="bundle-payment-form" novalidate>
                @csrf
                <fieldset class="channel-fieldset">
                  <legend style="position: absolute; width: 1px; height: 1px; overflow: hidden;">Pilih metode pembayaran</legend>
                  @foreach ($groupedChannels as $groupKey => $groupItems)
                    <div class="channel-group">
                      <div class="channel-group-title">{{ $groupLabels[$groupKey] ?? $groupKey }}</div>
                      <div class="channel-list">
                        @foreach ($groupItems as $channel)
                          @php
                            $channelCode = $channel['code'];
                            $radioId = 'bundle-channel-' . preg_replace('/[^a-zA-Z0-9_-]/', '', $channelCode);
                          @endphp
                          <div class="channel-option">
                            <input type="radio" id="{{ $radioId }}" name="payment_method" value="{{ $channelCode }}" class="channel-radio" {{ $oldMethod === $channelCode ? 'checked' : '' }} required>
                            <label for="{{ $radioId }}" class="channel-label">
                              <span class="channel-icon-box">
                                <img src="{{ $channel['icon_url'] ?? '' }}" alt="{{ $channel['name'] }}" loading="lazy">
                              </span>
                              <span class="channel-info">
                                <span class="channel-name">{{ $channel['name'] }}</span>
                                <span class="channel-fee">Pembayaran instan 1x transaksi</span>
                              </span>
                            </label>
                          </div>
                        @endforeach
                      </div>
                    </div>
                  @endforeach
                </fieldset>

                <div id="bundle-error-msg" class="form-feedback" role="alert" hidden>
                  Pilih salah satu metode pembayaran terlebih dahulu sebelum melanjutkan.
                </div>

                <div style="margin-top: 16px;">
                  <button type="submit" class="btn-action btn-action--primary btn-action--full" id="bundle-pay-button">
                    <span id="bundle-pay-label" class="tabular-nums">Bayar Gabungan {{ $formattedTotal }}</span>
                  </button>
                </div>
              </form>
            @endif
          </div>
        @else
          <div class="card-section-header">
            <div>
              <h2 class="card-section-title">Semua Tagihan Lunas</h2>
              <p class="card-section-subtitle">Seluruh tagihan pada tautan ini telah tercatat lunas.</p>
            </div>
          </div>
          <div class="checkout-body">
            <div class="paid-summary-box">
              <strong>Terima kasih atas pembayaran Anda.</strong>
              <div style="margin-top: 4px;">
                Anda dapat mengunduh kwitansi resmi untuk masing-masing periode melalui daftar di samping.
              </div>
            </div>
          </div>
        @endif
      </aside>
    </div>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const form = document.getElementById('bundle-payment-form');
      const payButton = document.getElementById('bundle-pay-button');
      const payLabel = document.getElementById('bundle-pay-label');
      const errorMsg = document.getElementById('bundle-error-msg');
      const radios = Array.from(document.querySelectorAll('input[name="payment_method"]'));
      const defaultLabel = payLabel ? payLabel.textContent : '';
      let isSubmitting = false;

      function resetPayBtn() {
        isSubmitting = false;
        if (payButton) payButton.disabled = false;
        if (payLabel && defaultLabel) payLabel.textContent = defaultLabel;
      }

      if (form && payButton) {
        form.addEventListener('submit', function (event) {
          if (isSubmitting) {
            event.preventDefault();
            return;
          }
          const checked = radios.find((r) => r.checked);
          if (!checked) {
            event.preventDefault();
            if (errorMsg) errorMsg.hidden = false;
            return;
          }
          if (errorMsg) errorMsg.hidden = true;
          isSubmitting = true;
          payButton.disabled = true;
          if (payLabel) payLabel.textContent = 'Memproses pembayaran...';
        });
      }

      window.addEventListener('pageshow', function (event) {
        if (event.persisted) {
          window.location.reload();
          return;
        }
        resetPayBtn();
      });

      const copyBtn = document.getElementById('copy-active-pay-code');
      const codeEl = document.getElementById('active-pay-code');
      if (copyBtn && codeEl) {
        copyBtn.addEventListener('click', function () {
          const text = codeEl.textContent ? codeEl.textContent.trim() : '';
          if (!text || !navigator.clipboard) return;
          navigator.clipboard.writeText(text).then(function () {
            copyBtn.textContent = 'Tersalin';
            window.setTimeout(function () {
              copyBtn.textContent = 'Salin VA';
            }, 2000);
          });
        });
      }
    });
  </script>
</body>

</html>
