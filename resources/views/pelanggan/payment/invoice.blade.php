@php
  $hasInvoice = $invoice !== null;
  $isPaid = $hasInvoice && ((int) ($invoice->status_id ?? $invoice->status?->id ?? 0) === 8);
  $tagihan = $hasInvoice ? (float) ($invoice->tagihan ?? 0) : 0;
  $diskonPersen = $hasInvoice ? (float) ($invoice->diskon_persen ?? 0) : 0;
  $diskonNominal = $hasInvoice ? (float) ($invoice->diskon_nominal ?? 0) : 0;
  $diskonPersenLabel = rtrim(rtrim(number_format($diskonPersen, 2, '.', ''), '0'), '.');
  $tambahan = $hasInvoice ? (float) ($invoice->tambahan ?? 0) : 0;
  $tunggakan = $hasInvoice ? (float) ($invoice->tunggakan ?? 0) : 0;
  $saldo = $hasInvoice ? (float) ($invoice->saldo ?? 0) : 0;
  $totalAmount = max($tagihan - $diskonNominal + $tambahan + $tunggakan - $saldo, 0);
  $formattedTotal = 'Rp ' . number_format($totalAmount, 0, ',', '.');

  $invoiceCode = $hasInvoice ? ($invoice->merchant_ref ?: ('INV-' . $invoice->id)) : '-';
  $periodeLabel = $hasInvoice && $invoice->jatuh_tempo
    ? \Carbon\Carbon::parse($invoice->jatuh_tempo)->locale('id')->isoFormat('MMMM YYYY')
    : '-';
  $dueDateCarbon = $hasInvoice && $invoice->jatuh_tempo
    ? \Carbon\Carbon::parse($invoice->jatuh_tempo)
    : null;
  $dueDateLabel = $dueDateCarbon ? $dueDateCarbon->locale('id')->isoFormat('D MMMM YYYY') : '-';
  $dueDateShort = $dueDateCarbon ? $dueDateCarbon->locale('id')->isoFormat('D MMM YYYY') : '-';
  $isOverdue = $hasInvoice && !$isPaid && $dueDateCarbon && $dueDateCarbon->copy()->endOfDay()->isPast();
  $issueDateLabel = $hasInvoice
    ? \Carbon\Carbon::parse($invoice->created_at ?? now())->locale('id')->isoFormat('D MMM YYYY')
    : \Carbon\Carbon::now()->locale('id')->isoFormat('D MMM YYYY');

  $statusLabel = $hasInvoice
    ? ($isPaid ? 'Lunas' : ($invoice->status->nama_status ?? 'Belum Bayar'))
    : 'Tidak Ada Tagihan';

  // Kelompokkan metode pembayaran Tripay berdasarkan kategori agar mudah dipindai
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

  // Siapkan riwayat tagihan & daftar tahun yang benar-benar ada
  $historyInvoices = ($invoiceAll ?? collect())->sortByDesc('jatuh_tempo')->values();
  $availableYears = $historyInvoices
    ->filter(fn ($inv) => !empty($inv->jatuh_tempo))
    ->map(fn ($inv) => \Carbon\Carbon::parse($inv->jatuh_tempo)->year)
    ->unique()
    ->sortDesc()
    ->values();
  $currentYear = \Carbon\Carbon::now()->year;
  $defaultFilterYear = $availableYears->contains($currentYear)
    ? (string) $currentYear
    : ($availableYears->isNotEmpty() ? (string) $availableYears->first() : 'all');

  $oldMethod = old('payment_method', '');
  $encryptedCustomerId = $hasInvoice ? encrypt($invoice->customer_id) : null;
  $encryptedInvoiceId = $hasInvoice ? encrypt($invoice->id) : null;
@endphp
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $hasInvoice ? 'Tagihan ' . $periodeLabel . ' (' . $invoiceCode . ') | Niscala Network Media' : 'Tagihan Layanan | Niscala Network Media' }}</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    :root {
      /* Palette & Surface Tokens diselaraskan dengan dashboard-logistik-enhanced */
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

      --blue-700: #1D4ED8;
      --blue-50: #EFF6FF;
      --blue-200: #BFDBFE;

      --emerald-700: #047857;
      --emerald-50: #ECFDF5;
      --emerald-200: #A7F3D0;

      --rose-700: #BE123C;
      --rose-50: #FFF1F2;
      --rose-200: #FECDD3;

      --amber-700: #B45309;
      --amber-50: #FFFBEB;
      --amber-200: #FDE68A;

      --radius-card: 16px;      /* rounded-2xl */
      --radius-control: 12px;   /* rounded-xl */
      --radius-tile: 12px;      /* rounded-xl */
      --radius-tile-sm: 8px;    /* rounded-lg */
      --radius-badge: 6px;      /* rounded-md */

      --shadow-card: 0 1px 2px 0 rgba(15, 23, 42, 0.05);
      --shadow-card-hover: 0 10px 15px -3px rgba(15, 23, 42, 0.05), 0 4px 6px -4px rgba(15, 23, 42, 0.025);
      --shadow-dialog: 0 20px 50px rgba(15, 23, 42, 0.2);
      --focus-ring: 3px solid #4F46E5;
    }

    *,
    *::before,
    *::after {
      box-sizing: border-box;
    }

    html {
      font-size: 16px;
      scroll-behavior: smooth;
    }

    body {
      margin: 0;
      min-height: 100dvh;
      display: flex;
      flex-direction: column;
      background-color: var(--bg-canvas);
      color: var(--slate-700);
      font-family: 'Public Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
      line-height: 1.5;
      -webkit-font-smoothing: antialiased;
    }

    /* Base pointer cursor layer (R-39) */
    a[href],
    button,
    summary,
    select,
    label[for],
    label:has(> input[type="checkbox"], > input[type="radio"]),
    [role="button"],
    [role="link"],
    [role="tab"],
    [role="menuitem"],
    [role="option"],
    [role="switch"],
    input[type="checkbox"],
    input[type="radio"],
    input[type="submit"],
    input[type="button"],
    input[type="reset"] {
      cursor: pointer;
    }

    :disabled,
    [aria-disabled="true"] {
      cursor: not-allowed;
    }

    [hidden] {
      display: none !important;
    }

    :where(a[href], button, select, input, [tabindex]:not([tabindex="-1"])):focus-visible {
      outline: var(--focus-ring);
      outline-offset: 2px;
    }

    .visually-hidden:where(:not(:focus-within, :active)) {
      position: absolute !important;
      clip-path: inset(50%) !important;
      overflow: hidden !important;
      width: 1px !important;
      height: 1px !important;
      margin: -1px !important;
      padding: 0 !important;
      border: 0 !important;
      white-space: nowrap !important;
    }

    .skip-link {
      position: absolute;
      top: -48px;
      left: 16px;
      z-index: 1000;
      background: var(--indigo-600);
      color: #FFFFFF;
      padding: 10px 16px;
      border-radius: var(--radius-control);
      font-weight: 600;
      font-size: 0.875rem;
      text-decoration: none;
    }

    .skip-link:focus {
      top: 12px;
    }

    .tabular-nums {
      font-variant-numeric: tabular-nums;
    }

    /* Page Shell (space-y-6 ala dashboard-logistik-enhanced) */
    .page-shell {
      flex: 1;
      width: 100%;
      max-width: 1120px;
      margin: 0 auto;
      padding: 16px 16px 32px;
      display: flex;
      flex-direction: column;
      gap: 20px;
    }

    /* Base Card (bg-white rounded-2xl border border-slate-200 shadow-sm) */
    .dash-card {
      background: var(--bg-card);
      border: 1px solid var(--slate-200);
      border-radius: var(--radius-card);
      box-shadow: var(--shadow-card);
    }

    .dash-card--overflow {
      overflow: hidden;
    }

    /* Top Header Action Card */
    .top-header-card {
      padding: 18px 20px;
      display: flex;
      flex-direction: column;
      gap: 16px;
    }

    .header-left {
      display: flex;
      flex-direction: column;
      gap: 6px;
      min-width: 0;
    }

    .header-brand-row {
      display: flex;
      align-items: center;
      flex-wrap: wrap;
      gap: 10px;
      margin-bottom: 2px;
    }

    .brand-logo {
      display: block;
      width: 107px;
      height: 36px;
      flex-shrink: 0;
    }

    .header-title {
      margin: 0;
      font-size: clamp(1.25rem, 2.2vw, 1.5rem);
      font-weight: 800;
      color: var(--slate-800);
      letter-spacing: -0.025em;
      line-height: 1.25;
    }

    .header-subtitle {
      margin: 0;
      font-size: 0.8125rem;
      color: var(--slate-600);
      line-height: 1.45;
    }

    .header-actions {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 10px;
    }

    /* Action Buttons (rounded-xl style dari dashboard-logistik-enhanced) */
    .btn-action {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 7px;
      min-height: 44px;
      padding: 0 14px;
      border-radius: var(--radius-control);
      font: inherit;
      font-size: 0.8125rem;
      font-weight: 600;
      text-decoration: none;
      white-space: nowrap;
      transition: background-color 180ms ease, border-color 180ms ease, color 180ms ease;
    }

    .btn-action--neutral {
      border: 1px solid var(--border-control);
      background: var(--bg-card);
      color: var(--slate-700);
    }

    .btn-action--neutral:hover {
      background: var(--bg-subtle);
      border-color: var(--slate-700);
      color: var(--slate-900);
    }

    .btn-action--neutral:active {
      background: var(--bg-slate-100);
    }

    .btn-action--soft-blue {
      border: 1px solid var(--blue-200);
      background: var(--blue-50);
      color: var(--blue-700);
    }

    .btn-action--soft-blue:hover {
      background: #DBEAFE;
      border-color: #93C5FD;
    }

    .btn-action--primary {
      border: 1px solid transparent;
      background: var(--indigo-600);
      color: #FFFFFF;
      font-weight: 700;
    }

    .btn-action--primary:hover {
      background: var(--indigo-700);
    }

    .btn-action--primary:active {
      background: #3730A3;
    }

    .btn-action--primary:disabled {
      background: var(--slate-600);
      color: #FFFFFF;
    }

    .btn-action--full {
      width: 100%;
      min-height: 48px;
      font-size: 0.875rem;
    }

    .btn-mobile-jump {
      display: inline-flex;
    }

    /* Status & Meta Badges (rounded-md tinted ala dashboard-logistik-enhanced) */
    .status-badge {
      display: inline-flex;
      align-items: center;
      gap: 5px;
      padding: 4px 10px;
      border-radius: var(--radius-badge);
      font-size: 0.75rem;
      font-weight: 700;
      border: 1px solid transparent;
      white-space: nowrap;
    }

    .status-badge--paid {
      background: var(--emerald-50);
      color: var(--emerald-700);
      border-color: var(--emerald-200);
    }

    .status-badge--unpaid {
      background: var(--rose-50);
      color: var(--rose-700);
      border-color: var(--rose-200);
    }

    .meta-pill {
      display: inline-flex;
      align-items: center;
      padding: 4px 10px;
      border-radius: 9999px;
      background: var(--bg-subtle);
      border: 1px solid var(--slate-200);
      color: var(--slate-600);
      font-size: 0.75rem;
      font-weight: 600;
      white-space: nowrap;
    }

    /* Icon Tiles (w-8 h-8 rounded-xl & w-7 h-7 rounded-lg) */
    .icon-tile {
      width: 32px;
      height: 32px;
      border-radius: var(--radius-tile);
      display: inline-flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
    }

    .icon-tile--sm {
      width: 28px;
      height: 28px;
      border-radius: var(--radius-tile-sm);
    }

    .icon-tile--indigo {
      background: var(--indigo-50);
      color: var(--indigo-700);
    }

    .icon-tile--emerald {
      background: var(--emerald-50);
      color: var(--emerald-700);
    }

    .icon-tile--blue {
      background: var(--blue-50);
      color: var(--blue-700);
    }

    .icon-tile--rose {
      background: var(--rose-50);
      color: var(--rose-700);
    }

    .icon-tile--amber {
      background: var(--amber-50);
      color: var(--amber-700);
    }

    .icon-tile--slate {
      background: var(--bg-slate-100);
      color: var(--slate-700);
    }

    /* Alert Banners */
    .alert-stack {
      display: flex;
      flex-direction: column;
      gap: 10px;
    }

    .alert-banner {
      display: flex;
      align-items: flex-start;
      gap: 10px;
      padding: 12px 16px;
      border-radius: var(--radius-control);
      border: 1px solid transparent;
      font-size: 0.875rem;
      font-weight: 500;
    }

    .alert-banner svg {
      flex-shrink: 0;
      margin-top: 2px;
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

    .alert-banner--success {
      background: var(--emerald-50);
      border-color: var(--emerald-200);
      color: var(--emerald-700);
    }

    /* 4 KPI Summary Cards Row (matching dashboard-logistik-enhanced KPI cards) */
    .kpi-grid {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 12px;
    }

    .kpi-card {
      background: var(--bg-card);
      border: 1px solid var(--slate-200);
      border-radius: var(--radius-card);
      box-shadow: var(--shadow-card);
      padding: 16px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      gap: 10px;
      min-width: 0;
    }

    .kpi-card-top {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 8px;
    }

    .kpi-label {
      font-size: 0.6875rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.05em;
      color: var(--slate-600);
    }

    .kpi-label--emerald { color: var(--emerald-700); }
    .kpi-label--rose { color: var(--rose-700); }
    .kpi-label--amber { color: var(--amber-700); }
    .kpi-label--blue { color: var(--blue-700); }

    .kpi-value {
      font-size: clamp(1rem, 2.2vw, 1.25rem);
      font-weight: 800;
      color: var(--slate-800);
      letter-spacing: -0.02em;
      line-height: 1.2;
      word-break: break-word;
    }

    .kpi-sub {
      font-size: 0.75rem;
      font-weight: 500;
      color: var(--slate-600);
      margin-top: 3px;
    }

    .kpi-sub--emerald { color: var(--emerald-700); }
    .kpi-sub--rose { color: var(--rose-700); }
    .kpi-sub--amber { color: var(--amber-700); }
    .kpi-sub--blue { color: var(--blue-700); }

    /* Main Content 12-Col Grid (matching dashboard-logistik-enhanced) */
    .content-grid {
      display: grid;
      grid-template-columns: minmax(0, 1fr);
      gap: 20px;
      align-items: start;
    }

    /* Card Section Header */
    .card-section-header {
      padding: 16px 20px;
      border-bottom: 1px solid var(--slate-100);
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
      flex-wrap: wrap;
    }

    .card-header-id {
      display: flex;
      align-items: center;
      gap: 10px;
      min-width: 0;
    }

    .card-section-title {
      margin: 0;
      font-size: 0.9375rem;
      font-weight: 700;
      color: var(--slate-800);
      line-height: 1.25;
    }

    .card-section-subtitle {
      margin: 2px 0 0;
      font-size: 0.75rem;
      color: var(--slate-600);
    }

    /* Parties Info Strip */
    .parties-strip {
      padding: 16px 20px;
      background: var(--bg-subtle);
      border-bottom: 1px solid var(--slate-100);
      display: grid;
      grid-template-columns: minmax(0, 1fr);
      gap: 16px;
    }

    .party-label {
      margin: 0 0 6px;
      font-size: 0.6875rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.05em;
      color: var(--slate-600);
    }

    .party-name {
      margin: 0 0 3px;
      font-size: 0.9375rem;
      font-weight: 700;
      color: var(--slate-800);
    }

    .party-line {
      margin: 0;
      font-size: 0.8125rem;
      color: var(--slate-600);
      word-break: break-word;
    }

    .party-line + .party-line {
      margin-top: 2px;
    }

    /* Invoice Ledger Table (matching inventoryTable styling) */
    .table-wrap {
      overflow-x: auto;
    }

    .dash-table {
      width: 100%;
      border-collapse: collapse;
      text-align: left;
    }

    .dash-table thead tr {
      background: var(--bg-subtle);
      border-bottom: 1px solid var(--slate-200);
    }

    .dash-table thead th {
      padding: 12px 20px;
      font-size: 0.6875rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.05em;
      color: var(--slate-600);
      white-space: nowrap;
    }

    .dash-table thead th.col-num,
    .dash-table tbody td.col-num,
    .dash-table tfoot td.col-num {
      text-align: right;
      white-space: nowrap;
    }

    .dash-table tbody td {
      padding: 14px 20px;
      border-bottom: 1px solid var(--slate-100);
      font-size: 0.8125rem;
      color: var(--slate-700);
      vertical-align: middle;
    }

    .dash-table tbody tr:hover td {
      background: var(--bg-subtle);
    }

    .item-cell {
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .item-title {
      font-weight: 700;
      color: var(--slate-800);
      font-size: 0.875rem;
    }

    .item-sub {
      font-size: 0.75rem;
      color: var(--slate-600);
      margin-top: 1px;
    }

    .dash-table tfoot tr.summary-row td {
      padding: 9px 20px;
      background: var(--bg-card);
      font-size: 0.8125rem;
      color: var(--slate-600);
      border-bottom: 1px solid var(--slate-100);
    }

    .dash-table tfoot tr.summary-row--credit td.col-num {
      color: var(--emerald-700);
      font-weight: 700;
    }

    .dash-table tfoot tr.summary-row--arrears td.col-num {
      color: var(--rose-700);
      font-weight: 700;
    }

    .dash-table tfoot tr.grand-total-row {
      background: var(--bg-subtle);
      border-top: 2px solid var(--slate-200);
    }

    .dash-table tfoot tr.grand-total-row td {
      padding: 14px 20px;
      font-weight: 800;
      color: var(--slate-900);
    }

    .grand-label {
      font-size: 0.75rem;
      text-transform: uppercase;
      letter-spacing: 0.05em;
      color: var(--slate-600);
    }

    .grand-amount {
      font-size: 1.125rem;
      font-weight: 800;
      color: var(--indigo-700);
    }

    /* Card Footer Note Bar (matching inventoryPagination bar) */
    .card-note-bar {
      padding: 13px 20px;
      background: var(--bg-subtle);
      border-top: 1px solid var(--slate-200);
      display: flex;
      align-items: flex-start;
      gap: 9px;
      font-size: 0.8125rem;
      color: var(--slate-600);
    }

    .card-note-bar svg {
      flex-shrink: 0;
      margin-top: 2px;
      color: var(--amber-700);
    }

    /* Checkout Panel (Right Column) */
    .checkout-column {
      scroll-margin-top: 20px;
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

    .channel-label {
      display: flex;
      align-items: center;
      gap: 12px;
      min-height: 54px;
      padding: 10px 12px;
      border-radius: var(--radius-control);
      border: 1px solid var(--border-control);
      background: var(--bg-card);
      transition: border-color 180ms ease, background-color 180ms ease, box-shadow 180ms ease;
    }

    .channel-label:hover {
      border-color: var(--indigo-600);
      background: var(--bg-subtle);
    }

    .channel-radio:focus-visible + .channel-label {
      outline: var(--focus-ring);
      outline-offset: 2px;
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
      width: auto;
      height: auto;
      object-fit: contain;
      display: block;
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
      line-height: 1.3;
    }

    .channel-fee {
      display: block;
      font-size: 0.75rem;
      color: var(--slate-600);
      margin-top: 1px;
    }

    .channel-indicator {
      width: 20px;
      height: 20px;
      border-radius: 50%;
      border: 2px solid var(--slate-500);
      display: inline-flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
      background: #FFFFFF;
      color: transparent;
      transition: border-color 180ms ease, background-color 180ms ease;
    }

    .channel-radio:checked + .channel-label .channel-indicator {
      border-color: var(--indigo-600);
      background: var(--indigo-600);
      color: #FFFFFF;
    }

    .form-feedback {
      margin-top: 14px;
      padding: 10px 12px;
      border-radius: var(--radius-control);
      border: 1px solid var(--rose-200);
      background: var(--rose-50);
      color: var(--rose-700);
      font-size: 0.8125rem;
      font-weight: 600;
    }

    .selected-method-note {
      margin: 14px 0 12px;
      font-size: 0.8125rem;
      color: var(--slate-600);
      min-height: 1.25rem;
    }

    .selected-method-note strong {
      color: var(--slate-800);
    }

    .checkout-footnote {
      margin: 12px 0 0;
      font-size: 0.75rem;
      color: var(--slate-600);
    }

    /* Active Unpaid Transaction Banner (Reuse / Anti-Duplicate) */
    .active-tx-card {
      margin-bottom: 16px;
      padding: 14px 16px;
      border-radius: var(--radius-control);
      background: #EEF2FF;
      border: 1px solid #C7D2FE;
      color: var(--slate-800);
      display: flex;
      flex-direction: column;
      gap: 10px;
    }

    .active-tx-head {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 8px;
      flex-wrap: wrap;
    }

    .active-tx-title {
      font-size: 0.84rem;
      font-weight: 800;
      color: #3730A3;
      margin: 0;
    }

    .active-tx-badge {
      display: inline-flex;
      align-items: center;
      padding: 2px 8px;
      border-radius: 999px;
      background: #FFFFFF;
      border: 1px solid #C7D2FE;
      color: #3730A3;
      font-size: 0.72rem;
      font-weight: 700;
    }

    .active-tx-meta {
      font-size: 0.8rem;
      color: var(--slate-700);
      line-height: 1.45;
      display: flex;
      flex-direction: column;
      gap: 4px;
    }

    .active-tx-code-row {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 8px;
      padding: 8px 10px;
      border-radius: 8px;
      background: #FFFFFF;
      border: 1px solid #C7D2FE;
    }

    .active-tx-code {
      font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
      font-size: 0.88rem;
      font-weight: 800;
      color: var(--slate-900);
      letter-spacing: 0.03em;
    }

    .active-tx-copy-btn {
      padding: 4px 10px;
      border-radius: 6px;
      border: 1px solid #C7D2FE;
      background: #EEF2FF;
      color: #3730A3;
      font-size: 0.74rem;
      font-weight: 700;
      cursor: pointer;
    }

    .active-tx-copy-btn:hover {
      background: #E0E7FF;
    }

    .active-tx-divider {
      margin: 0 0 14px;
      font-size: 0.76rem;
      color: var(--slate-600);
      text-align: center;
    }

    /* Paid State Panel */
    .paid-body {
      padding: 20px;
      display: flex;
      flex-direction: column;
      gap: 14px;
    }

    .paid-summary-box {
      padding: 14px 16px;
      border-radius: var(--radius-control);
      background: var(--emerald-50);
      border: 1px solid var(--emerald-200);
      color: var(--emerald-700);
      font-size: 0.875rem;
    }

    .paid-actions {
      display: flex;
      flex-direction: column;
      gap: 10px;
    }

    /* Empty State Card */
    .empty-card {
      padding: 36px 24px;
      max-width: 580px;
      margin: 12px auto;
      text-align: center;
    }

    .empty-card h2 {
      margin: 12px 0 8px;
      font-size: 1.25rem;
      font-weight: 800;
      color: var(--slate-800);
    }

    .empty-card p {
      margin: 0;
      font-size: 0.875rem;
      color: var(--slate-600);
    }

    /* Native Modal Dialog (styled ala dashboard-logistik-enhanced card) */
    dialog.history-dialog {
      width: min(940px, calc(100vw - 24px));
      max-height: min(86dvh, 760px);
      margin: auto;
      padding: 0;
      border: 1px solid var(--slate-200);
      border-radius: var(--radius-card);
      background: var(--bg-card);
      color: var(--slate-700);
      box-shadow: var(--shadow-dialog);
    }

    dialog.history-dialog[open] {
      display: flex;
      flex-direction: column;
    }

    dialog.history-dialog:modal {
      overscroll-behavior: contain;
    }

    dialog.history-dialog::backdrop {
      background: rgba(15, 23, 42, 0.55);
      overflow: hidden;
      overscroll-behavior: contain;
    }

    .dialog-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
      padding: 16px 20px;
      border-bottom: 1px solid var(--slate-100);
    }

    .dialog-title {
      margin: 0;
      font-size: 1rem;
      font-weight: 800;
      color: var(--slate-800);
    }

    .dialog-close-btn {
      min-width: 44px;
      min-height: 44px;
      padding: 0;
      border-radius: var(--radius-control);
      border: 1px solid var(--border-control);
      background: var(--bg-card);
      color: var(--slate-700);
      display: inline-flex;
      align-items: center;
      justify-content: center;
    }

    .dialog-close-btn:hover {
      background: var(--bg-subtle);
      border-color: var(--slate-700);
    }

    .dialog-body {
      padding: 16px 20px;
      overflow-y: auto;
      flex: 1;
    }

    .history-toolbar {
      display: flex;
      flex-wrap: wrap;
      align-items: flex-end;
      justify-content: space-between;
      gap: 12px 16px;
      margin-bottom: 16px;
    }

    .filter-field {
      display: flex;
      flex-direction: column;
      gap: 5px;
      min-width: 180px;
    }

    .filter-field label {
      font-size: 0.75rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.04em;
      color: var(--slate-600);
    }

    .filter-select {
      font: inherit;
      font-size: max(1rem, 0.875rem);
      font-weight: 600;
      min-height: 44px;
      padding: 8px 12px;
      border-radius: var(--radius-control);
      border: 1px solid var(--border-control);
      background: var(--bg-card);
      color: var(--slate-700);
    }

    .history-summary-line {
      margin: 0;
      font-size: 0.8125rem;
      font-weight: 600;
      color: var(--slate-600);
    }

    .history-table-wrap {
      overflow-x: auto;
      border: 1px solid var(--slate-200);
      border-radius: var(--radius-control);
    }

    .history-table {
      width: 100%;
      border-collapse: collapse;
      font-size: 0.8125rem;
      text-align: left;
    }

    .history-table thead tr {
      background: var(--bg-subtle);
      border-bottom: 1px solid var(--slate-200);
    }

    .history-table thead th {
      padding: 11px 12px;
      font-size: 0.6875rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.05em;
      color: var(--slate-600);
      white-space: nowrap;
    }

    .history-table thead th.col-num,
    .history-table tbody td.col-num {
      text-align: right;
      white-space: nowrap;
    }

    .history-table tbody td {
      padding: 12px;
      border-bottom: 1px solid var(--slate-100);
      vertical-align: middle;
      color: var(--slate-700);
    }

    .history-table tbody tr:last-child td {
      border-bottom: 0;
    }

    .history-table tbody tr.is-current-invoice td {
      background: var(--indigo-50);
    }

    .history-action-link {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      min-height: 36px;
      padding: 6px 12px;
      border-radius: var(--radius-tile-sm);
      font-size: 0.75rem;
      font-weight: 700;
      text-decoration: none;
      white-space: nowrap;
      border: 1px solid var(--border-control);
      color: var(--slate-700);
      background: var(--bg-card);
    }

    .history-action-link:hover {
      background: var(--bg-subtle);
    }

    .history-action-link--pay {
      border-color: transparent;
      background: var(--indigo-600);
      color: #FFFFFF;
    }

    .history-action-link--pay:hover {
      background: var(--indigo-700);
      color: #FFFFFF;
    }

    .current-tag {
      display: inline-block;
      margin-left: 6px;
      padding: 2px 7px;
      border-radius: var(--radius-badge);
      background: var(--indigo-50);
      color: var(--indigo-700);
      font-size: 0.6875rem;
      font-weight: 700;
      border: 1px solid var(--indigo-200);
    }

    .history-empty {
      padding: 36px 16px;
      text-align: center;
      color: var(--slate-600);
      font-size: 0.875rem;
    }

    .dialog-footer {
      padding: 12px 20px;
      border-top: 1px solid var(--slate-200);
      background: var(--bg-subtle);
      display: flex;
      justify-content: flex-end;
    }

    /* Official Company Footer Card */
    .site-footer {
      width: 100%;
      max-width: 1120px;
      margin: 0 auto 24px;
      padding: 0 16px;
    }

    .footer-card {
      padding: 14px 20px;
      display: flex;
      flex-direction: column;
      gap: 6px;
      font-size: 0.8125rem;
      color: var(--slate-600);
    }

    .footer-company {
      font-weight: 700;
      color: var(--slate-800);
    }

    .footer-link {
      color: var(--indigo-700);
      text-decoration: underline;
      text-underline-offset: 2px;
      font-weight: 600;
    }

    .footer-link:hover {
      color: var(--indigo-600);
    }

    /* Tablet State (640px - 959px) */
    @media (min-width: 640px) {
      .page-shell {
        padding: 22px 24px 28px;
        gap: 20px;
      }

      .site-footer {
        padding: 0 24px;
      }

      .top-header-card {
        padding: 22px 24px;
      }

      .parties-strip {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 24px;
      }

      .kpi-grid {
        gap: 16px;
      }

      .footer-card {
        flex-direction: row;
        align-items: center;
        justify-content: space-between;
      }
    }

    /* Medium+ Header Row */
    @media (min-width: 768px) {
      .top-header-card {
        flex-direction: row;
        align-items: center;
        justify-content: space-between;
      }
    }

    /* Desktop State (>= 960px, 12-column grid ala dashboard-logistik-enhanced) */
    @media (min-width: 960px) {
      .btn-mobile-jump {
        display: none;
      }

      .kpi-grid {
        grid-template-columns: repeat(4, minmax(0, 1fr));
      }

      .content-grid {
        grid-template-columns: repeat(12, minmax(0, 1fr));
        gap: 20px;
      }

      .invoice-column {
        grid-column: span 7 / span 7;
      }

      .checkout-column {
        grid-column: span 5 / span 5;
        position: sticky;
        top: 20px;
      }
    }

    /* Mobile Card Reflow for History Dialog Table (< 640px) */
    @media (max-width: 639px) {
      .history-table-wrap {
        border: 0;
      }

      .history-table thead {
        position: absolute;
        clip-path: inset(50%);
        overflow: hidden;
        width: 1px;
        height: 1px;
      }

      .history-table,
      .history-table tbody,
      .history-table tr,
      .history-table td {
        display: block;
        width: 100%;
      }

      .history-table tr {
        border: 1px solid var(--slate-200);
        border-radius: var(--radius-control);
        padding: 12px 14px;
        margin-bottom: 10px;
        background: var(--bg-card);
      }

      .history-table tbody td {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 6px 0;
        border-bottom: 1px dashed var(--slate-200);
        text-align: right;
      }

      .history-table tbody td:last-child {
        border-bottom: 0;
        padding-top: 10px;
      }

      .history-table tbody td::before {
        content: attr(data-label);
        font-size: 0.75rem;
        font-weight: 700;
        color: var(--slate-600);
        text-align: left;
      }

      .history-action-link {
        min-height: 44px;
        width: 100%;
      }
    }

    @media (prefers-reduced-motion: reduce) {
      html {
        scroll-behavior: auto;
      }

      *,
      *::before,
      *::after {
        transition-duration: 0.01ms !important;
        animation-duration: 0.01ms !important;
      }
    }

    /* Print Layout */
    @media print {
      body {
        background: #FFFFFF;
        color: #000000;
      }

      .no-print {
        display: none !important;
      }

      .page-shell {
        max-width: none;
        padding: 0;
      }

      .dash-card,
      .kpi-card {
        box-shadow: none;
        border-color: #CBD5E1;
      }

      .content-grid {
        display: block;
      }
    }
  </style>
</head>

<body>
  <a href="#main-content" class="skip-link no-print">Lewati ke isi tagihan</a>

  <div class="page-shell">
    <!-- TOP HEADER / ACTION BAR CARD (ala dashboard-logistik-enhanced) -->
    <header class="dash-card top-header-card">
      <div class="header-left">
        <div class="header-brand-row">
          <img
            src="/assets/logo-nbilling-header.png"
            alt="nbilling Niscala Network Media"
            width="107"
            height="36"
            fetchpriority="high"
            decoding="async"
            class="brand-logo"
          >
          @if ($hasInvoice)
            <span class="status-badge {{ $isPaid ? 'status-badge--paid' : 'status-badge--unpaid' }}">
              @if ($isPaid)
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <polyline points="20 6 9 17 4 12" />
                </svg>
              @else
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <circle cx="12" cy="12" r="10" />
                  <line x1="12" y1="8" x2="12" y2="12" />
                  <line x1="12" y1="16" x2="12.01" y2="16" />
                </svg>
              @endif
              <span>{{ $statusLabel }}</span>
            </span>
          @endif
        </div>

        <h1 class="header-title">
          {{ $hasInvoice ? 'Tagihan Internet ' . $periodeLabel : 'Tagihan Layanan Internet' }}
        </h1>
        <p class="header-subtitle">
          @if ($hasInvoice)
            Niscala Network Media &middot; Nomor <span class="tabular-nums">{{ $invoiceCode }}</span> &middot; ID Pelanggan <span class="tabular-nums">#{{ $invoice->customer_id }}</span>
          @else
            Portal tagihan resmi Niscala Network Media
          @endif
        </p>
      </div>

      <div class="header-actions no-print">
        @if ($hasInvoice && !$isPaid)
          <a href="#payment-section" class="btn-action btn-action--primary btn-mobile-jump">
            <span>Pilih Metode Bayar</span>
          </a>
        @endif

        @if ($hasInvoice && $isPaid)
          <a
            href="/print-kwitansi/{{ $encryptedInvoiceId }}"
            target="_blank"
            rel="noopener noreferrer"
            class="btn-action btn-action--soft-blue"
          >
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <polyline points="6 9 6 2 18 2 18 9" />
              <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2" />
              <rect x="6" y="14" width="12" height="8" />
            </svg>
            <span>Cetak Kwitansi</span>
          </a>
        @endif

        @if ($historyInvoices->isNotEmpty())
          <button
            type="button"
            class="btn-action btn-action--neutral"
            id="openHistoryBtn"
            aria-haspopup="dialog"
            aria-controls="invoiceHistoryDialog"
          >
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M3 12a9 9 0 1 0 3-6.7L3 8" />
              <path d="M3 3v5h5" />
              <path d="M12 7v5l3 2" />
            </svg>
            <span>Riwayat Tagihan</span>
          </button>
        @endif
      </div>
    </header>

    <main id="main-content" tabindex="-1" style="display: flex; flex-direction: column; gap: 20px;">
      @if (session('error') || session('info') || session('success') || $errors->any())
        <div class="alert-stack no-print">
          @if (session('error'))
            <div class="alert-banner alert-banner--error" role="alert">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="12" cy="12" r="10" />
                <line x1="12" y1="8" x2="12" y2="12" />
                <line x1="12" y1="16" x2="12.01" y2="16" />
              </svg>
              <div>{{ session('error') }}</div>
            </div>
          @endif

          @if ($errors->any())
            <div class="alert-banner alert-banner--error" role="alert">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="12" cy="12" r="10" />
                <line x1="12" y1="8" x2="12" y2="12" />
                <line x1="12" y1="16" x2="12.01" y2="16" />
              </svg>
              <div>{{ $errors->first() }}</div>
            </div>
          @endif

          @if (session('info'))
            <div class="alert-banner alert-banner--info" role="status">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="12" cy="12" r="10" />
                <line x1="12" y1="16" x2="12" y2="12" />
                <line x1="12" y1="8" x2="12.01" y2="8" />
              </svg>
              <div>{{ session('info') }}</div>
            </div>
          @endif

          @if (session('success'))
            <div class="alert-banner alert-banner--success" role="status">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                <polyline points="22 4 12 14.01 9 11.01" />
              </svg>
              <div>{{ session('success') }}</div>
            </div>
          @endif
        </div>
      @endif

      @if (!$hasInvoice)
        <section class="dash-card empty-card" aria-labelledby="empty-invoice-title">
          <div class="icon-tile icon-tile--slate" style="width: 44px; height: 44px; margin: 0 auto;">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
              <polyline points="14 2 14 8 20 8" />
              <line x1="9" y1="15" x2="15" y2="15" />
            </svg>
          </div>
          <h2 id="empty-invoice-title">Tagihan Tidak Ditemukan</h2>
          <p>
            Belum ada tagihan yang tercatat untuk tautan ini. Hubungi Niscala Network Media melalui
            <a href="mailto:info@niscalanetwork.com" class="footer-link">info@niscalanetwork.com</a>
            jika memerlukan bantuan.
          </p>
        </section>
      @else
        <!-- 4 KPI SUMMARY CARDS (ala dashboard-logistik-enhanced) -->
        <section class="kpi-grid" aria-label="Ringkasan tagihan">
          <div class="kpi-card">
            <div class="kpi-card-top">
              <span class="kpi-label">Total Tagihan</span>
              <span class="icon-tile icon-tile--indigo" aria-hidden="true">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <rect x="2" y="5" width="20" height="14" rx="2" />
                  <line x1="2" y1="10" x2="22" y2="10" />
                </svg>
              </span>
            </div>
            <div>
              <div class="kpi-value tabular-nums">{{ $formattedTotal }}</div>
              <div class="kpi-sub">Periode {{ $periodeLabel }}</div>
            </div>
          </div>

          <div class="kpi-card">
            <div class="kpi-card-top">
              <span class="kpi-label {{ $isPaid ? 'kpi-label--emerald' : 'kpi-label--rose' }}">Status</span>
              <span class="icon-tile {{ $isPaid ? 'icon-tile--emerald' : 'icon-tile--rose' }}" aria-hidden="true">
                @if ($isPaid)
                  <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                    <polyline points="22 4 12 14.01 9 11.01" />
                  </svg>
                @else
                  <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10" />
                    <line x1="12" y1="8" x2="12" y2="12" />
                    <line x1="12" y1="16" x2="12.01" y2="16" />
                  </svg>
                @endif
              </span>
            </div>
            <div>
              <div class="kpi-value">{{ $statusLabel }}</div>
              <div class="kpi-sub {{ $isPaid ? 'kpi-sub--emerald' : 'kpi-sub--rose' }}">
                {{ $isPaid ? 'Pembayaran terverifikasi' : 'Menunggu pembayaran' }}
              </div>
            </div>
          </div>

          <div class="kpi-card">
            <div class="kpi-card-top">
              <span class="kpi-label {{ $isOverdue ? 'kpi-label--rose' : ($isPaid ? '' : 'kpi-label--amber') }}">Jatuh Tempo</span>
              <span class="icon-tile {{ $isOverdue ? 'icon-tile--rose' : ($isPaid ? 'icon-tile--slate' : 'icon-tile--amber') }}" aria-hidden="true">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <rect x="3" y="4" width="18" height="18" rx="2" ry="2" />
                  <line x1="16" y1="2" x2="16" y2="6" />
                  <line x1="8" y1="2" x2="8" y2="6" />
                  <line x1="3" y1="10" x2="21" y2="10" />
                </svg>
              </span>
            </div>
            <div>
              <div class="kpi-value tabular-nums">{{ $dueDateShort }}</div>
              <div class="kpi-sub {{ $isOverdue ? 'kpi-sub--rose' : ($isPaid ? '' : 'kpi-sub--amber') }}">
                {{ $isOverdue ? 'Melewati batas bayar' : ($isPaid ? 'Sudah dilunasi' : 'Bayar sebelum tanggal ini') }}
              </div>
            </div>
          </div>

          <div class="kpi-card">
            <div class="kpi-card-top">
              <span class="kpi-label kpi-label--blue">Paket Layanan</span>
              <span class="icon-tile icon-tile--blue" aria-hidden="true">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M5 12.55a11 11 0 0 1 14.08 0" />
                  <path d="M1.42 9a16 16 0 0 1 21.16 0" />
                  <path d="M8.53 16.11a6 6 0 0 1 6.95 0" />
                  <line x1="12" y1="20" x2="12.01" y2="20" />
                </svg>
              </span>
            </div>
            <div>
              <div class="kpi-value">{{ $invoice->paket->nama_paket ?? 'Layanan Internet' }}</div>
              <div class="kpi-sub kpi-sub--blue tabular-nums">Terbit {{ $issueDateLabel }}</div>
            </div>
          </div>
        </section>

        <!-- MAIN 12-COLUMN WORKSPACE -->
        <div class="content-grid">
          <!-- Kolom Kiri (7/12): Kartu Rincian Tagihan -->
          <article class="dash-card dash-card--overflow invoice-column" aria-labelledby="breakdown-heading">
            <div class="card-section-header">
              <div class="card-header-id">
                <span class="icon-tile icon-tile--slate" aria-hidden="true">
                  <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                    <polyline points="14 2 14 8 20 8" />
                    <line x1="16" y1="13" x2="8" y2="13" />
                    <line x1="16" y1="17" x2="8" y2="17" />
                  </svg>
                </span>
                <div>
                  <h2 id="breakdown-heading" class="card-section-title">Rincian Tagihan</h2>
                  <p class="card-section-subtitle">Informasi pelanggan dan komponen biaya periode {{ $periodeLabel }}</p>
                </div>
              </div>
              <span class="meta-pill tabular-nums">{{ $invoiceCode }}</span>
            </div>

            <div class="parties-strip">
              <div>
                <h3 class="party-label">Tagihan Kepada</h3>
                <p class="party-name">{{ $invoice->customer->nama_customer ?? '-' }}</p>
                @if (!empty($invoice->customer?->alamat))
                  <p class="party-line">{{ $invoice->customer->alamat }}</p>
                @endif
                @if (!empty($invoice->customer?->no_hp))
                  <p class="party-line tabular-nums">No. HP: {{ $invoice->customer->no_hp }}</p>
                @endif
                @if (!empty($invoice->customer?->email))
                  <p class="party-line">Email: {{ $invoice->customer->email }}</p>
                @endif
              </div>

              <div>
                <h3 class="party-label">Penyedia Layanan</h3>
                <p class="party-name">Niscala Network Media</p>
                <p class="party-line">Temanggung, Jetis, Saptosari</p>
                <p class="party-line">Gunungkidul, DI Yogyakarta</p>
                <p class="party-line">Email: info@niscalanetwork.com</p>
              </div>
            </div>

            <div class="table-wrap">
              <table class="dash-table">
                <caption class="visually-hidden">Rincian item tagihan periode {{ $periodeLabel }}</caption>
                <thead>
                  <tr>
                    <th scope="col">Item Layanan</th>
                    <th scope="col" class="col-num">Jumlah</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td>
                      <div class="item-cell">
                        <span class="icon-tile icon-tile--sm icon-tile--indigo" aria-hidden="true">
                          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 12.55a11 11 0 0 1 14.08 0" />
                            <path d="M8.53 16.11a6 6 0 0 1 6.95 0" />
                            <line x1="12" y1="20" x2="12.01" y2="20" />
                          </svg>
                        </span>
                        <div>
                          <div class="item-title">{{ $invoice->paket->nama_paket ?? 'Layanan Internet' }}</div>
                          <div class="item-sub">Langganan internet periode {{ $periodeLabel }}</div>
                        </div>
                      </div>
                    </td>
                    <td class="col-num tabular-nums" style="font-weight: 700; color: var(--slate-800);">
                      Rp {{ number_format($tagihan, 0, ',', '.') }}
                    </td>
                  </tr>

                  @if ($tambahan > 0)
                    <tr>
                      <td>
                        <div class="item-cell">
                          <span class="icon-tile icon-tile--sm icon-tile--slate" aria-hidden="true">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                              <line x1="12" y1="5" x2="12" y2="19" />
                              <line x1="5" y1="12" x2="19" y2="12" />
                            </svg>
                          </span>
                          <div>
                            <div class="item-title">Biaya Tambahan</div>
                            <div class="item-sub">Penyesuaian perangkat atau instalasi</div>
                          </div>
                        </div>
                      </td>
                      <td class="col-num tabular-nums" style="font-weight: 700; color: var(--slate-800);">
                        Rp {{ number_format($tambahan, 0, ',', '.') }}
                      </td>
                    </tr>
                  @endif

                  @if ($tunggakan > 0)
                    <tr>
                      <td>
                        <div class="item-cell">
                          <span class="icon-tile icon-tile--sm icon-tile--rose" aria-hidden="true">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                              <circle cx="12" cy="12" r="10" />
                              <line x1="12" y1="8" x2="12" y2="12" />
                              <line x1="12" y1="16" x2="12.01" y2="16" />
                            </svg>
                          </span>
                          <div>
                            <div class="item-title">Tunggakan Sebelumnya</div>
                            <div class="item-sub">Sisa tagihan periode sebelumnya</div>
                          </div>
                        </div>
                      </td>
                      <td class="col-num tabular-nums" style="font-weight: 700; color: var(--rose-700);">
                        Rp {{ number_format($tunggakan, 0, ',', '.') }}
                      </td>
                    </tr>
                  @endif
                </tbody>
                <tfoot>
                  <tr class="summary-row">
                    <td>Subtotal Layanan</td>
                    <td class="col-num tabular-nums" style="font-weight: 600; color: var(--slate-800);">
                      Rp {{ number_format($tagihan, 0, ',', '.') }}
                    </td>
                  </tr>

                  @if ($diskonNominal > 0)
                    <tr class="summary-row summary-row--credit">
                      <td>Diskon Pelanggan ({{ $diskonPersenLabel }}%)</td>
                      <td class="col-num tabular-nums">- Rp {{ number_format($diskonNominal, 0, ',', '.') }}</td>
                    </tr>
                  @endif

                  @if ($tambahan > 0)
                    <tr class="summary-row">
                      <td>Biaya Tambahan</td>
                      <td class="col-num tabular-nums" style="font-weight: 600; color: var(--slate-800);">
                        + Rp {{ number_format($tambahan, 0, ',', '.') }}
                      </td>
                    </tr>
                  @endif

                  @if ($tunggakan > 0)
                    <tr class="summary-row summary-row--arrears">
                      <td>Tunggakan</td>
                      <td class="col-num tabular-nums">+ Rp {{ number_format($tunggakan, 0, ',', '.') }}</td>
                    </tr>
                  @endif

                  @if ($saldo > 0)
                    <tr class="summary-row summary-row--credit">
                      <td>Potongan Sisa Saldo</td>
                      <td class="col-num tabular-nums">- Rp {{ number_format($saldo, 0, ',', '.') }}</td>
                    </tr>
                  @endif

                  <tr class="grand-total-row">
                    <td><span class="grand-label">Total Dibayar</span></td>
                    <td class="col-num"><span class="grand-amount tabular-nums">{{ $formattedTotal }}</span></td>
                  </tr>
                </tfoot>
              </table>
            </div>

            <div class="card-note-bar">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="12" cy="12" r="10" />
                <line x1="12" y1="8" x2="12" y2="12" />
                <line x1="12" y1="16" x2="12.01" y2="16" />
              </svg>
              <div>
                @if ($isPaid)
                  Tagihan ini telah dilunasi dan tercatat di sistem NBilling. Simpan kwitansi sebagai bukti pembayaran sah.
                @else
                  Selesaikan pembayaran sebelum <strong>{{ $dueDateLabel }}</strong> agar koneksi internet tetap aktif tanpa isolir otomatis.
                @endif
              </div>
            </div>
          </article>

          <!-- Kolom Kanan (5/12): Panel Pembayaran atau Status Lunas -->
          <aside id="payment-section" class="dash-card dash-card--overflow checkout-column no-print" aria-labelledby="checkout-heading">
            @if (!$isPaid)
              <div class="card-section-header">
                <div class="card-header-id">
                  <span class="icon-tile icon-tile--indigo" aria-hidden="true">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                      <rect x="1" y="4" width="22" height="16" rx="2" ry="2" />
                      <line x1="1" y1="10" x2="23" y2="10" />
                    </svg>
                  </span>
                  <div>
                    <h2 id="checkout-heading" class="card-section-title">Pilih Metode Pembayaran</h2>
                    <p class="card-section-subtitle">Konfirmasi otomatis setelah transaksi selesai</p>
                  </div>
                </div>
                @if ($channelCount > 0)
                  <span class="meta-pill tabular-nums">{{ $channelCount }} Metode</span>
                @endif
              </div>

              <div class="checkout-body">
                @if (!empty($tripayPaidPendingSync))
                  <div id="tripay-paid-pending-banner" class="paid-summary-box" role="status">
                    <strong>Pembayaran Anda sudah diterima oleh Tripay.</strong>
                    <div style="margin-top: 4px;">
                      Sistem sedang menyelesaikan pencatatan otomatis ke NBilling. Anda tidak perlu melakukan transfer ulang.
                    </div>
                  </div>
                  <div style="margin-top: 14px;">
                    <button type="button" class="btn-action btn-action--neutral btn-action--full" id="reloadChannelsBtn">
                      Muat Ulang Status Pembayaran
                    </button>
                  </div>
                @elseif (empty($groupedChannels))
                  <div class="alert-banner alert-banner--error" role="alert">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                      <circle cx="12" cy="12" r="10" />
                      <line x1="12" y1="8" x2="12" y2="12" />
                      <line x1="12" y1="16" x2="12.01" y2="16" />
                    </svg>
                    <div>
                      <strong>Metode pembayaran tidak dapat dimuat.</strong>
                      <div>Terjadi gangguan koneksi ke penyedia pembayaran. Silakan muat ulang halaman atau coba beberapa saat lagi.</div>
                      @if (!empty($channels_error))
                        <div style="margin-top: 4px;">Detail: {{ $channels_error }}</div>
                      @endif
                    </div>
                  </div>
                  <div style="margin-top: 14px;">
                    <button type="button" class="btn-action btn-action--neutral btn-action--full" id="reloadChannelsBtn">
                      Muat Ulang Halaman
                    </button>
                  </div>
                @else
                  @if (isset($unpaidInvoices) && $unpaidInvoices->count() > 1)
                    @php
                      $combinedUnpaidTotal = (float) $unpaidInvoices->sum(fn ($uInv) => $uInv->net_tagihan);
                    @endphp
                    <div id="multi-invoice-bundle-banner" class="active-tx-card" style="background: #F8FAFC; border-color: #CBD5E1;" role="region" aria-label="Gabung semua tagihan belum bayar">
                      <div class="active-tx-head">
                        <h3 class="active-tx-title" style="color: #1E293B;">Terdapat {{ $unpaidInvoices->count() }} Tagihan Belum Bayar</h3>
                        <span class="active-tx-badge tabular-nums">Rp {{ number_format($combinedUnpaidTotal, 0, ',', '.') }}</span>
                      </div>
                      <div class="active-tx-meta" style="color: #334155;">
                        <div>Ingin membayar semua tagihan yang belum lunas sekaligus dalam 1 transaksi?</div>
                      </div>
                      <form method="POST" action="{{ route('payment.bundle.create-customer', $encryptedCustomerId) }}">
                        @csrf
                        <button type="submit" class="btn-action btn-action--neutral btn-action--full" id="btn-bayar-sekaligus">
                          Bayar Sekaligus ({{ $unpaidInvoices->count() }} Tagihan)
                        </button>
                      </form>
                    </div>
                  @endif

                  @if (!empty($activeTransaction) && !empty($activeTransaction['checkout_url']) && str_starts_with($activeTransaction['checkout_url'], 'https://'))
                    <div id="active-tx-banner" class="active-tx-card" role="region" aria-label="Transaksi pembayaran aktif">
                      <div class="active-tx-head">
                        <h3 class="active-tx-title">Transaksi Pembayaran Masih Aktif</h3>
                        <span class="active-tx-badge">{{ $activeTransaction['payment_name'] }}</span>
                      </div>
                      <div class="active-tx-meta">
                        <div>
                          Anda sudah memiliki kode pembayaran aktif untuk tagihan ini. Lanjutkan pembayaran pada transaksi yang sama agar tidak terbentuk nomor VA ganda.
                        </div>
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

                  <form
                    action="{{ route('tripay.payment', $encryptedCustomerId) }}?invoice_id={{ $invoice->id }}"
                    method="POST"
                    id="payment-form"
                    aria-labelledby="checkout-heading"
                    novalidate
                  >
                    @csrf
                    <fieldset class="channel-fieldset" id="payment-method-fieldset" aria-describedby="payment-error-msg">
                      <legend class="visually-hidden">Daftar metode pembayaran yang tersedia</legend>

                      @foreach ($groupedChannels as $groupKey => $groupItems)
                        <div class="channel-group">
                          <div class="channel-group-title">{{ $groupLabels[$groupKey] ?? $groupKey }}</div>
                          <div class="channel-list">
                            @foreach ($groupItems as $channel)
                              @php
                                $code = $channel['code'];
                                $inputId = 'channel-' . preg_replace('/[^a-zA-Z0-9_-]/', '', $code);
                                $feeFlat = (float) ($channel['fee_customer']['flat'] ?? 0);
                                $feePercent = (float) ($channel['fee_customer']['percent'] ?? 0);
                                $feeParts = [];
                                if ($feeFlat > 0) {
                                  $feeParts[] = 'Rp ' . number_format($feeFlat, 0, ',', '.');
                                }
                                if ($feePercent > 0) {
                                  $feeParts[] = rtrim(rtrim(number_format($feePercent, 2, ',', '.'), '0'), ',') . '%';
                                }
                                $feeDisplay = !empty($feeParts) ? 'Biaya layanan ' . implode(' + ', $feeParts) : null;
                              @endphp
                              <div class="channel-option">
                                <input
                                  type="radio"
                                  class="channel-radio visually-hidden"
                                  name="payment_method"
                                  id="{{ $inputId }}"
                                  value="{{ $code }}"
                                  data-channel-name="{{ $channel['name'] }}"
                                  {{ $oldMethod === $code ? 'checked' : '' }}
                                  required
                                >
                                <label for="{{ $inputId }}" class="channel-label">
                                  <span class="channel-icon-box">
                                    <img
                                      src="{{ $channel['icon_url'] }}"
                                      alt=""
                                      width="40"
                                      height="24"
                                      loading="lazy"
                                      decoding="async"
                                    >
                                  </span>
                                  <span class="channel-info">
                                    <span class="channel-name">{{ $channel['name'] }}</span>
                                    @if ($feeDisplay)
                                      <span class="channel-fee tabular-nums">{{ $feeDisplay }}</span>
                                    @endif
                                  </span>
                                  <span class="channel-indicator" aria-hidden="true">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                      <polyline points="20 6 9 17 4 12" />
                                    </svg>
                                  </span>
                                </label>
                              </div>
                            @endforeach
                          </div>
                        </div>
                      @endforeach
                    </fieldset>

                    <div id="payment-error-msg" class="form-feedback" role="alert" hidden>
                      Pilih salah satu metode pembayaran terlebih dahulu sebelum melanjutkan.
                    </div>

                    <p id="selected-method-note" class="selected-method-note" aria-live="polite"></p>

                    <button type="submit" class="btn-action btn-action--primary btn-action--full" id="pay-button">
                      <span id="pay-button-label" class="tabular-nums">Bayar {{ $formattedTotal }}</span>
                    </button>

                    <p class="checkout-footnote">
                      Setelah menekan tombol bayar, Anda akan diarahkan ke halaman instruksi pembayaran resmi.
                    </p>
                  </form>
                @endif
              </div>
            @else
              <div class="card-section-header">
                <div class="card-header-id">
                  <span class="icon-tile icon-tile--emerald" aria-hidden="true">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                      <polyline points="20 6 9 17 4 12" />
                    </svg>
                  </span>
                  <div>
                    <h2 id="checkout-heading" class="card-section-title">Pembayaran Lunas</h2>
                    <p class="card-section-subtitle">Tagihan periode {{ $periodeLabel }} sudah terselesaikan</p>
                  </div>
                </div>
              </div>

              <div class="paid-body">
                <div class="paid-summary-box">
                  Pembayaran sebesar <strong class="tabular-nums">{{ $formattedTotal }}</strong> telah diterima dan tercatat di sistem NBilling.
                </div>

                <div class="paid-actions">
                  <a
                    href="/print-kwitansi/{{ $encryptedInvoiceId }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="btn-action btn-action--primary btn-action--full"
                  >
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                      <polyline points="6 9 6 2 18 2 18 9" />
                      <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2" />
                      <rect x="6" y="14" width="12" height="8" />
                    </svg>
                    <span>Cetak Kwitansi Resmi</span>
                  </a>

                  <button type="button" class="btn-action btn-action--neutral btn-action--full" id="print-page-btn">
                    Cetak Ringkasan Halaman
                  </button>
                </div>
              </div>
            @endif
          </aside>
        </div>
      @endif
    </main>
  </div>

  @if ($historyInvoices->isNotEmpty())
    <dialog
      id="invoiceHistoryDialog"
      class="history-dialog no-print"
      closedby="any"
      aria-labelledby="historyDialogTitle"
    >
      <div class="dialog-header">
        <div class="card-header-id">
          <span class="icon-tile icon-tile--indigo" aria-hidden="true">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M3 12a9 9 0 1 0 3-6.7L3 8" />
              <path d="M3 3v5h5" />
              <path d="M12 7v5l3 2" />
            </svg>
          </span>
          <h1 id="historyDialogTitle" class="dialog-title">Riwayat Tagihan</h1>
        </div>
        <button type="button" class="dialog-close-btn" id="closeHistoryHeaderBtn" aria-label="Tutup dialog riwayat tagihan">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <line x1="18" y1="6" x2="6" y2="18" />
            <line x1="6" y1="6" x2="18" y2="18" />
          </svg>
        </button>
      </div>

      <div class="dialog-body">
        <div class="history-toolbar">
          <div class="filter-field">
            <label for="yearFilter">Filter Tahun</label>
            <select id="yearFilter" class="filter-select">
              <option value="all" {{ $defaultFilterYear === 'all' ? 'selected' : '' }}>Semua Tahun</option>
              @foreach ($availableYears as $year)
                <option value="{{ $year }}" {{ (string) $year === $defaultFilterYear ? 'selected' : '' }}>{{ $year }}</option>
              @endforeach
            </select>
          </div>
          <p id="historySummaryText" class="history-summary-line tabular-nums" aria-live="polite"></p>
        </div>

        <div id="historyTableContainer" class="history-table-wrap">
          <table class="history-table" id="invoiceHistoryTable">
            <caption class="visually-hidden">Daftar riwayat tagihan pelanggan</caption>
            <thead>
              <tr>
                <th scope="col">Periode</th>
                <th scope="col">Paket</th>
                <th scope="col" class="col-num">Total</th>
                <th scope="col">Status</th>
                <th scope="col">Aksi</th>
              </tr>
            </thead>
            <tbody id="invoiceHistoryBody">
              @foreach ($historyInvoices as $inv)
                @php
                  $invYear = $inv->jatuh_tempo ? \Carbon\Carbon::parse($inv->jatuh_tempo)->year : '';
                  $invPeriode = $inv->jatuh_tempo
                    ? \Carbon\Carbon::parse($inv->jatuh_tempo)->locale('id')->isoFormat('MMMM YYYY')
                    : '-';
                  $invTotal = max(
                    (float) ($inv->tagihan ?? 0)
                    + (float) ($inv->tambahan ?? 0)
                    + (float) ($inv->tunggakan ?? 0)
                    - (float) ($inv->saldo ?? 0),
                    0
                  );
                  $invPaid = (int) ($inv->status_id ?? $inv->status?->id ?? 0) === 8;
                  $isCurrent = $hasInvoice && $inv->id === $invoice->id;
                @endphp
                <tr
                  data-year="{{ $invYear }}"
                  data-unpaid="{{ $invPaid ? '0' : '1' }}"
                  data-total="{{ (int) $invTotal }}"
                  class="{{ $isCurrent ? 'is-current-invoice' : '' }}"
                >
                  <td data-label="Periode">
                    <span>
                      <strong style="color: var(--slate-800);">{{ $invPeriode }}</strong>
                      @if ($isCurrent)
                        <span class="current-tag">Aktif</span>
                      @endif
                    </span>
                  </td>
                  <td data-label="Paket">{{ $inv->paket->nama_paket ?? '-' }}</td>
                  <td data-label="Total" class="col-num tabular-nums">
                    <strong style="color: var(--slate-800);">Rp {{ number_format($invTotal, 0, ',', '.') }}</strong>
                  </td>
                  <td data-label="Status">
                    <span class="status-badge {{ $invPaid ? 'status-badge--paid' : 'status-badge--unpaid' }}">
                      {{ $invPaid ? 'Lunas' : 'Belum Bayar' }}
                    </span>
                  </td>
                  <td data-label="Aksi">
                    @if ($invPaid)
                      <a
                        href="/print-kwitansi/{{ encrypt($inv->id) }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="history-action-link"
                      >
                        Kwitansi <span class="visually-hidden">periode {{ $invPeriode }}</span>
                      </a>
                    @elseif ($isCurrent)
                      <button type="button" class="history-action-link history-action-link--pay js-close-and-pay">
                        Bayar Tagihan Ini
                      </button>
                    @else
                      <a
                        href="{{ route('payment.show', encrypt($inv->customer_id)) }}?invoice_id={{ $inv->id }}"
                        class="history-action-link history-action-link--pay"
                      >
                        Bayar <span class="visually-hidden">tagihan periode {{ $invPeriode }}</span>
                      </a>
                    @endif
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>

        <div id="historyEmptyState" class="history-empty" hidden>
          Tidak ada tagihan pada tahun yang dipilih. Pilih "Semua Tahun" untuk melihat seluruh riwayat.
        </div>
      </div>

      <div class="dialog-footer">
        <form method="dialog">
          <button type="submit" class="btn-action btn-action--neutral">Tutup</button>
        </form>
      </div>
    </dialog>
  @endif

  <footer class="site-footer no-print">
    <div class="dash-card footer-card">
      <div>
        <span class="footer-company">Niscala Network Media</span>
        <span> &middot; Temanggung, Jetis, Saptosari, Gunungkidul, DI Yogyakarta</span>
      </div>
      <div>
        Bantuan tagihan:
        <a href="mailto:info@niscalanetwork.com" class="footer-link">info@niscalanetwork.com</a>
      </div>
    </div>
  </footer>

  <script>
    document.addEventListener('DOMContentLoaded', function () {
      // 1. Interaksi pemilihan metode pembayaran & validasi form
      const paymentForm = document.getElementById('payment-form');
      const payButton = document.getElementById('pay-button');
      const payButtonLabel = document.getElementById('pay-button-label');
      const selectedMethodNote = document.getElementById('selected-method-note');
      const paymentErrorMsg = document.getElementById('payment-error-msg');
      const radioInputs = Array.from(document.querySelectorAll('input[name="payment_method"]'));

      function updateSelectedMethodSummary() {
        if (!selectedMethodNote) return;
        const checked = radioInputs.find(function (input) {
          return input.checked;
        });

        if (checked) {
          const channelName = checked.dataset.channelName || checked.value;
          selectedMethodNote.textContent = '';
          selectedMethodNote.append('Metode dipilih: ');
          const strong = document.createElement('strong');
          strong.textContent = channelName;
          selectedMethodNote.append(strong);
          if (paymentErrorMsg) {
            paymentErrorMsg.hidden = true;
          }
          radioInputs.forEach(function (input) {
            input.removeAttribute('aria-invalid');
          });
        } else {
          selectedMethodNote.textContent = 'Belum ada metode pembayaran yang dipilih.';
        }
      }

      radioInputs.forEach(function (input) {
        input.addEventListener('change', updateSelectedMethodSummary);
      });
      updateSelectedMethodSummary();

      let isSubmittingPayment = false;
      const defaultPayLabel = payButtonLabel ? payButtonLabel.textContent : '';

      if (paymentForm) {
        paymentForm.addEventListener('submit', function (event) {
          if (isSubmittingPayment) {
            event.preventDefault();
            return;
          }

          const checked = radioInputs.find(function (input) {
            return input.checked;
          });

          if (!checked) {
            event.preventDefault();
            if (paymentErrorMsg) {
              paymentErrorMsg.hidden = false;
            }
            if (radioInputs.length > 0) {
              radioInputs[0].setAttribute('aria-invalid', 'true');
              radioInputs[0].focus();
            }
            return;
          }

          isSubmittingPayment = true;
          if (payButton) {
            payButton.disabled = true;
            payButton.setAttribute('aria-busy', 'true');
            if (payButtonLabel) {
              payButtonLabel.textContent = 'Menghubungkan ke Tripay...';
            }
          }
        });
      }

      // Reset tombol dan muat ulang status terbaru bila pengguna kembali dari halaman Tripay (bfcache)
      window.addEventListener('pageshow', function (event) {
        if (event.persisted) {
          isSubmittingPayment = false;
          if (payButton) {
            payButton.disabled = false;
            payButton.removeAttribute('aria-busy');
            if (payButtonLabel && defaultPayLabel) {
              payButtonLabel.textContent = defaultPayLabel;
            }
          }
          window.location.reload();
        }
      });

      const copyActiveCodeBtn = document.getElementById('copy-active-pay-code');
      const activeCodeEl = document.getElementById('active-pay-code');
      if (copyActiveCodeBtn && activeCodeEl) {
        copyActiveCodeBtn.addEventListener('click', function () {
          const text = activeCodeEl.textContent ? activeCodeEl.textContent.trim() : '';
          if (!text) return;
          if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(text).then(function () {
              copyActiveCodeBtn.textContent = 'Tersalin';
              window.setTimeout(function () {
                copyActiveCodeBtn.textContent = 'Salin VA';
              }, 2000);
            });
          }
        });
      }

      // 2. Tombol muat ulang saat channel Tripay gagal dimuat
      const reloadChannelsBtn = document.getElementById('reloadChannelsBtn');
      if (reloadChannelsBtn) {
        reloadChannelsBtn.addEventListener('click', function () {
          window.location.reload();
        });
      }

      // 3. Tombol cetak halaman pada status lunas
      const printPageBtn = document.getElementById('print-page-btn');
      if (printPageBtn) {
        printPageBtn.addEventListener('click', function () {
          window.print();
        });
      }

      // 4. Native <dialog> Riwayat Tagihan + Filter Tahun + Fallback Light-Dismiss
      const historyDialog = document.getElementById('invoiceHistoryDialog');
      const openHistoryBtn = document.getElementById('openHistoryBtn');
      const closeHistoryHeaderBtn = document.getElementById('closeHistoryHeaderBtn');
      const yearFilter = document.getElementById('yearFilter');
      const historyTableContainer = document.getElementById('historyTableContainer');
      const historyEmptyState = document.getElementById('historyEmptyState');
      const historySummaryText = document.getElementById('historySummaryText');

      function applyYearFilter() {
        if (!yearFilter) return;
        const selectedYear = yearFilter.value;
        const rows = Array.from(document.querySelectorAll('#invoiceHistoryBody tr'));
        let visibleCount = 0;
        let unpaidCount = 0;
        let unpaidSum = 0;

        rows.forEach(function (row) {
          const rowYear = row.getAttribute('data-year') || '';
          const isMatch = selectedYear === 'all' || rowYear === selectedYear;
          row.hidden = !isMatch;
          if (isMatch) {
            visibleCount++;
            if (row.getAttribute('data-unpaid') === '1') {
              unpaidCount++;
              unpaidSum += parseInt(row.getAttribute('data-total') || '0', 10) || 0;
            }
          }
        });

        if (historyEmptyState && historyTableContainer) {
          historyEmptyState.hidden = visibleCount > 0;
          historyTableContainer.hidden = visibleCount === 0;
        }

        if (historySummaryText) {
          if (visibleCount === 0) {
            historySummaryText.textContent = '0 tagihan ditampilkan';
          } else if (unpaidCount > 0) {
            historySummaryText.textContent =
              visibleCount + ' tagihan (' + unpaidCount + ' belum bayar: Rp ' + unpaidSum.toLocaleString('id-ID') + ')';
          } else {
            historySummaryText.textContent = visibleCount + ' tagihan (semua lunas)';
          }
        }
      }

      if (yearFilter) {
        yearFilter.addEventListener('change', applyYearFilter);
        applyYearFilter();
      }

      if (historyDialog && openHistoryBtn) {
        openHistoryBtn.addEventListener('click', function () {
          applyYearFilter();
          historyDialog.showModal();
        });
      }

      if (historyDialog && closeHistoryHeaderBtn) {
        closeHistoryHeaderBtn.addEventListener('click', function () {
          historyDialog.close();
        });
      }

      if (historyDialog) {
        historyDialog.addEventListener('close', function () {
          historyDialog.returnValue = '';
        });
      }

      document.querySelectorAll('.js-close-and-pay').forEach(function (btn) {
        btn.addEventListener('click', function () {
          if (historyDialog) {
            historyDialog.close();
          }
          const paymentSection = document.getElementById('payment-section');
          if (paymentSection) {
            paymentSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
          }
          if (radioInputs.length > 0) {
            radioInputs[0].focus();
          }
        });
      });

      // Fallback light-dismiss untuk browser yang belum mendukung atribut closedby="any" (Safari)
      if (historyDialog && !('closedBy' in HTMLDialogElement.prototype)) {
        const isOutsideDialog = function (event, dialogEl) {
          const rect = dialogEl.getBoundingClientRect();
          return (
            event.clientX < rect.left ||
            event.clientX > rect.right ||
            event.clientY < rect.top ||
            event.clientY > rect.bottom
          );
        };
        let pressedOutside = false;
        historyDialog.addEventListener('pointerdown', function (event) {
          pressedOutside = isOutsideDialog(event, historyDialog);
        });
        historyDialog.addEventListener('pointerup', function (event) {
          if (pressedOutside && isOutsideDialog(event, historyDialog)) {
            historyDialog.close();
          }
        });
      }
    });
  </script>
</body>

</html>
