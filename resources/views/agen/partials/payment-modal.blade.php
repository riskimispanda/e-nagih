@foreach($invoices as $invoice)
    @if($invoice->status && $invoice->status->nama_status != 'Sudah Bayar' && $invoice->customer && !$invoice->customer->trashed())
    @php
        $mTagihan = (float) ($invoice->tagihan ?? 0);
        $mDiskonPersen = (float) ($invoice->diskon_persen ?? 0);
        $mDiskonNominal = (float) ($invoice->diskon_nominal ?? 0);
        $mTagihanNet = $invoice->tagihan_setelah_diskon;
        $mDiskonPersenLabel = rtrim(rtrim(number_format($mDiskonPersen, 2, '.', ''), '0'), '.');
        $mTambahan = (float) ($invoice->tambahan ?? 0);
        $mTunggakan = (float) ($invoice->tunggakan ?? 0);
        $mSaldo = (float) ($invoice->saldo ?? 0);
    @endphp
    <div class="modal fade" id="konfirmasiPembayaran{{ $invoice->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered dp-modal-dialog" role="document">
            <div class="modal-content dp-modal-content">
                <div class="dp-modal-header">
                    <div class="dp-modal-title-wrap">
                        <span class="dp-modal-icon" aria-hidden="true"><i class="bx bx-wallet-alt"></i></span>
                        <div class="min-w-0">
                            <h5 class="modal-title dp-modal-title">Konfirmasi Pembayaran</h5>
                            <p class="dp-modal-subtitle">
                                <span class="dp-modal-customer fw-bold">{{ $invoice->customer->nama_customer }}</span>
                                <span class="dp-badge dp-badge--neutral dp-mono">#{{ $invoice->id }}</span>
                                @if (!empty($invoice->customer->paket?->nama_paket))
                                    <span>{{ $invoice->customer->paket->nama_paket }}</span>
                                @endif
                            </p>
                        </div>
                    </div>
                    <button type="button" class="dp-modal-close" data-bs-dismiss="modal" aria-label="Tutup dialog">
                        <i class="bx bx-x" aria-hidden="true"></i>
                    </button>
                </div>

                <form action="{{ route('request-pembayaran-agen', $invoice->id) }}" method="POST" enctype="multipart/form-data"
                    id="paymentForm{{ $invoice->id }}" class="dp-modal-form">
                    @csrf
                    <div class="dp-modal-body">
                        <input type="hidden" name="invoice_id" value="{{ $invoice->id }}">

                        <div class="dp-modal-grid">
                            <div>
                                <label class="dp-modal-label">Tanggal Jatuh Tempo</label>
                                <input type="date" class="dp-input dp-input--readonly dp-tabular"
                                    value="{{ $invoice->jatuh_tempo ? \Carbon\Carbon::parse($invoice->jatuh_tempo)->format('Y-m-d') : '' }}"
                                    readonly>
                            </div>
                            <div>
                                <label class="dp-modal-label">Harga Paket Normal</label>
                                <input type="text" class="dp-input dp-input--readonly dp-tabular"
                                    value="Rp {{ number_format($invoice->customer->paket->harga ?? 0, 0, ',', '.') }}"
                                    readonly>
                            </div>
                        </div>

                        <div>
                            <div class="dp-check-head">
                                <span class="dp-modal-label mb-0">Komponen Tagihan</span>
                                <span class="dp-modal-hint mt-0">Centang komponen yang dibayarkan</span>
                            </div>
                            <div class="dp-check-grid">
                                <label class="dp-check-tile {{ $mTagihanNet <= 0 ? 'dp-check-tile--zero' : '' }}">
                                    <input type="checkbox" class="form-check-input pilihan mt-1" name="bayar[]" value="tagihan"
                                        data-amount="{{ $mTagihanNet }}" data-id="{{ $invoice->id }}">
                                    <span>
                                        <span class="dp-check-tile-label">
                                            Tagihan Pokok{{ $mDiskonNominal > 0 ? ' (Diskon ' . $mDiskonPersenLabel . '%)' : '' }}
                                        </span>
                                        <span class="dp-check-tile-val dp-tabular">Rp {{ number_format($mTagihanNet, 0, ',', '.') }}</span>
                                        @if ($mDiskonNominal > 0)
                                            <span class="dp-modal-hint mt-0 dp-tabular">Normal Rp {{ number_format($mTagihan, 0, ',', '.') }} (-Rp {{ number_format($mDiskonNominal, 0, ',', '.') }})</span>
                                        @endif
                                    </span>
                                </label>

                                <label class="dp-check-tile {{ $mTambahan <= 0 ? 'dp-check-tile--zero' : '' }}">
                                    <input type="checkbox" class="form-check-input pilihan mt-1" name="bayar[]" value="tambahan"
                                        data-amount="{{ $mTambahan }}" data-id="{{ $invoice->id }}">
                                    <span>
                                        <span class="dp-check-tile-label">Biaya Tambahan</span>
                                        <span class="dp-check-tile-val dp-tabular">Rp {{ number_format($mTambahan, 0, ',', '.') }}</span>
                                    </span>
                                </label>

                                <label class="dp-check-tile {{ $mTunggakan <= 0 ? 'dp-check-tile--zero' : '' }}">
                                    <input type="checkbox" class="form-check-input pilihan mt-1" name="bayar[]" value="tunggakan"
                                        data-amount="{{ $mTunggakan }}" data-id="{{ $invoice->id }}">
                                    <span>
                                        <span class="dp-check-tile-label">Tunggakan</span>
                                        <span class="dp-check-tile-val dp-tabular">Rp {{ number_format($mTunggakan, 0, ',', '.') }}</span>
                                    </span>
                                </label>

                                <label class="dp-check-tile {{ $mSaldo <= 0 ? 'dp-check-tile--zero' : '' }}">
                                    <input type="checkbox" class="form-check-input pilihan mt-1" name="saldo" value="{{ $mSaldo }}"
                                        data-amount="{{ $mSaldo }}" data-id="{{ $invoice->id }}" data-type="saldo">
                                    <span>
                                        <span class="dp-check-tile-label">Potong Sisa Saldo</span>
                                        <span class="dp-check-tile-val dp-tabular">Rp {{ number_format($mSaldo, 0, ',', '.') }}</span>
                                    </span>
                                </label>
                            </div>
                        </div>

                        <div class="dp-modal-total-box">
                            <div>
                                <span class="dp-modal-total-label">Total yang Harus Dibayar</span>
                                <span class="dp-modal-total-sub">Otomatis mengikuti komponen yang dicentang</span>
                            </div>
                            <div class="dp-modal-total-right">
                                <input type="text" id="total{{ $invoice->id }}" class="dp-modal-total-input dp-tabular"
                                    name="total" value="Rp 0" readonly aria-label="Total tagihan terpilih">
                            </div>
                        </div>

                        <div class="dp-modal-grid">
                            <div>
                                <label class="dp-modal-label">Jumlah Bayar <span class="text-danger">*</span></label>
                                <input type="text" class="dp-input dp-tabular" id="revenueAmount{{ $invoice->id }}"
                                    name="revenueAmount" oninput="formatRupiah(this, {{ $invoice->id }})"
                                    placeholder="Masukkan jumlah bayar" required>
                                <input type="hidden" id="raw{{ $invoice->id }}" name="jumlah_bayar" value="0">
                            </div>

                            <div>
                                <label class="dp-modal-label">Metode Pembayaran <span class="text-danger">*</span></label>
                                <select name="metode_id" class="dp-select" required>
                                    <option value="" selected disabled>Pilih Metode Pembayaran</option>
                                    <option value="Cash">Cash</option>
                                    <option value="Transfer Bank">Transfer</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="dp-modal-label">Bukti Pembayaran</label>
                            <input type="file" class="dp-input" name="bukti_pembayaran" accept="image/*">
                            <div class="dp-modal-hint">Upload foto bukti pembayaran (opsional, maks 2 MB)</div>
                        </div>
                    </div>

                    <div class="dp-modal-footer">
                        <button type="button" class="dp-btn dp-btn--secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="dp-btn dp-btn--primary" id="submitBtn{{ $invoice->id }}">
                            <i class="bx bx-send" aria-hidden="true"></i>
                            <span>Kirim Request</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif
@endforeach
