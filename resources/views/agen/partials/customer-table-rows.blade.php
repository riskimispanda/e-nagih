@php
    $rowNumber = ($invoices->currentPage() - 1) * $invoices->perPage() + 1;
    $is_ajax = $is_ajax ?? false;
@endphp
@forelse ($invoices as $invoice)
    @php
        $customer = $invoice->customer;
        $isTrashed = $customer && $customer->trashed();
        $isPaid = $invoice->status && $invoice->status->nama_status == 'Sudah Bayar';
        $tagihan = (float) ($invoice->tagihan ?? 0);
        $diskonPersen = (float) ($invoice->diskon_persen ?? 0);
        $diskonNominal = (float) ($invoice->diskon_nominal ?? 0);
        $diskonPersenLabel = rtrim(rtrim(number_format($diskonPersen, 2, '.', ''), '0'), '.');
        $customerDiskonPersen = (float) ($customer->diskon_persen ?? 0);
        $tagihanSetelahDiskon = $invoice->tagihan_setelah_diskon;
        $tambahan = (float) ($invoice->tambahan ?? 0);
        $tunggakan = (float) ($invoice->tunggakan ?? 0);
        $saldo = (float) ($invoice->saldo ?? 0);
        $totalNet = $invoice->net_tagihan;

        try {
            $jatuhTempo = $invoice->jatuh_tempo ? \Carbon\Carbon::parse($invoice->jatuh_tempo) : null;
            $isOverdue = $jatuhTempo && $jatuhTempo->isPast() && !$isPaid;
        } catch (\Exception $e) {
            $jatuhTempo = null;
            $isOverdue = false;
        }
    @endphp
    <tr class="dp-main-row customer-row {{ $isTrashed ? 'dp-row-trashed customer-deleted' : '' }}"
        data-id="{{ $customer->id ?? '-' }}"
        data-tagihan="{{ $isPaid ? '0' : $tagihanSetelahDiskon }}"
        data-customer-id="{{ $customer->id ?? '-' }}" data-invoice-id="{{ $invoice->id }}"
        data-tagihan-tambahan="{{ $tambahan }}"
        data-status-tagihan="{{ $invoice->status->nama_status ?? 'N/A' }}"
        data-jatuh-tempo="{{ $invoice->jatuh_tempo ?? '' }}"
        data-bulan-tempo="{{ $jatuhTempo ? $jatuhTempo->format('F') : '' }}"
        data-customer-deleted="{{ $isTrashed ? 'true' : 'false' }}">

        <td class="dp-cell-center dp-tabular text-muted fw-semibold">{{ $rowNumber++ }}</td>

        {{-- Nama & Alamat --}}
        <th scope="row" class="text-start">
            <div class="min-w-0">
                <div class="d-flex flex-wrap align-items-center gap-1">
                    <span class="dp-cust-name customer-name">{{ $customer->nama_customer ?? 'Tidak Diketahui' }}</span>
                    @if ($isTrashed)
                        <span class="dp-badge dp-badge--danger">Deaktivasi</span>
                    @endif
                </div>
                <div class="dp-subtext customer-address">{{ Str::limit($customer->alamat ?? '-', 48) }}</div>
            </div>
        </th>

        {{-- Nomor HP --}}
        <td class="dp-tabular nomor-hp">{{ $customer->no_hp ?? '-' }}</td>

        {{-- Paket & Status Layanan --}}
        <td>
            <div class="d-flex flex-wrap align-items-center gap-1">
                @if($customer && $customer->paket)
                    <span class="dp-paket-pill">{{ $customer->paket->nama_paket }}</span>
                @else
                    <span class="dp-badge dp-badge--neutral">-</span>
                @endif
                @if($customer && $customer->status_id == 3)
                    <span class="dp-badge dp-badge--success">Aktif</span>
                @elseif($customer && $customer->status_id == 9)
                    <span class="dp-badge dp-badge--danger">Non Aktif</span>
                @endif
            </div>
        </td>

        {{-- Tagihan & Penyesuaian --}}
        <td class="dp-tabular text-end">
            <div class="dp-total-net">Rp {{ number_format($totalNet, 0, ',', '.') }}</div>
            @if ($diskonNominal > 0 || $tambahan > 0 || $tunggakan > 0 || $saldo > 0 || $customerDiskonPersen > 0)
                <div class="dp-adj-list justify-content-end">
                    @if ($diskonNominal > 0)
                        <span class="dp-adj-pill dp-adj-pill--discount" title="Tagihan pokok Rp {{ number_format($tagihan, 0, ',', '.') }}">
                            -Diskon {{ $diskonPersenLabel }}% (Rp {{ number_format($diskonNominal, 0, ',', '.') }})
                        </span>
                    @endif
                    @if ($customerDiskonPersen > 0)
                        <span class="dp-adj-pill dp-adj-pill--recurring" title="Diskon default pelanggan aktif untuk invoice bulan berikutnya">
                            Berulang {{ rtrim(rtrim(number_format($customerDiskonPersen, 2, '.', ''), '0'), '.') }}%
                        </span>
                    @endif
                    @if ($tambahan > 0)
                        <span class="dp-adj-pill dp-adj-pill--add">+Tambahan Rp {{ number_format($tambahan, 0, ',', '.') }}</span>
                    @endif
                    @if ($tunggakan > 0)
                        <span class="dp-adj-pill dp-adj-pill--arrears">+Tunggakan Rp {{ number_format($tunggakan, 0, ',', '.') }}</span>
                    @endif
                    @if ($saldo > 0)
                        <span class="dp-adj-pill dp-adj-pill--saldo">-Saldo Rp {{ number_format($saldo, 0, ',', '.') }}</span>
                    @endif
                </div>
            @else
                <div class="dp-subtext">Tanpa penyesuaian</div>
            @endif
        </td>

        {{-- Status Pembayaran --}}
        <td class="dp-cell-center">
            @if ($invoice->status)
                <span class="dp-badge {{ $isPaid ? 'dp-badge--success' : 'dp-badge--danger' }}">
                    {{ $invoice->status->nama_status }}
                </span>
            @else
                <span class="dp-badge dp-badge--neutral">N/A</span>
            @endif
        </td>

        {{-- Jatuh Tempo --}}
        <td class="dp-cell-center dp-tabular">
            @if($jatuhTempo)
                <span class="dp-badge {{ $isOverdue ? 'dp-badge--danger' : 'dp-badge--info' }}">
                    {{ $jatuhTempo->format('d M Y') }}
                    @if($isOverdue)
                        &middot; Terlambat
                    @endif
                </span>
            @else
                <span class="dp-badge dp-badge--neutral">N/A</span>
            @endif
        </td>

        {{-- Tanggal Pembayaran Terakhir --}}
        <td class="dp-cell-center dp-tabular">
            @if($invoice->pembayaran()->exists())
                <span class="dp-badge dp-badge--success">
                    {{ $invoice->pembayaran()->latest()->first()->created_at->format('d M Y H:i') }}
                </span>
            @else
                <span class="dp-subtext">-</span>
            @endif
        </td>

        {{-- Aksi --}}
        <td class="dp-cell-center">
            <div class="dp-action-group">
                @if($invoice->status && !$isPaid && !$isTrashed)
                    <button type="button" class="dp-icon-btn dp-icon-btn--pay"
                        data-bs-target="#konfirmasiPembayaran{{ $invoice->id }}" data-bs-toggle="modal"
                        data-bs-placement="bottom" title="Konfirmasi Pembayaran"
                        aria-label="Konfirmasi pembayaran {{ $customer->nama_customer ?? '' }}">
                        <i class="bx bx-money" aria-hidden="true"></i>
                    </button>
                @else
                    <button type="button" class="dp-icon-btn dp-icon-btn--pay disabled" disabled
                        title="{{ $isTrashed ? 'Pelanggan sudah dihapus' : 'Sudah Dibayar' }}"
                        aria-label="{{ $isTrashed ? 'Pelanggan sudah dihapus' : 'Sudah Dibayar' }}">
                        <i class="bx {{ $isTrashed ? 'bx-block' : 'bx-check' }}" aria-hidden="true"></i>
                    </button>
                @endif

                <a href="/riwayatPembayaran/{{ $invoice->customer_id }}" class="dp-icon-btn dp-icon-btn--history"
                    data-bs-toggle="tooltip" data-bs-placement="bottom"
                    title="Histori pembayaran {{ $customer->nama_customer ?? '' }}"
                    aria-label="Histori pembayaran {{ $customer->nama_customer ?? '' }}">
                    <i class="bx bx-history" aria-hidden="true"></i>
                </a>
            </div>
        </td>

        {{-- Status Customer --}}
        <td class="dp-cell-center">
            <span class="dp-badge {{ $isTrashed ? 'dp-badge--danger' : 'dp-badge--success' }}">
                {{ $isTrashed ? 'Deaktivasi' : 'Aktif' }}
            </span>
        </td>

        {{-- Keterangan --}}
        <td class="text-start">
            <span class="dp-subtext">{{ $invoice->pembayaran->first()->keterangan ?? '-' }}</span>
        </td>
    </tr>

    {{-- Modal Konfirmasi Pembayaran --}}
    @if(!$is_ajax)
        @include('agen.partials.payment-modal', ['invoices' => collect([$invoice])])
    @endif
@empty
    <tr>
        <td colspan="11">
            <div class="dp-empty-box">
                <div class="dp-empty-icon"><i class="bx bx-receipt" aria-hidden="true"></i></div>
                <div class="fw-bold mb-1">Tidak ada data tagihan</div>
                <div class="dp-subtext">Tidak ditemukan data invoice yang sesuai dengan filter yang dipilih.</div>
            </div>
        </td>
    </tr>
@endforelse
