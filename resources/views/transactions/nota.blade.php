@extends('layouts.app')

@section('title', 'Nota ' . $trx->invoice_no)

@section('content')
<div class="row justify-content-center my-3">
    <div class="col-lg-6 col-md-8">
        <div class="card border shadow-sm rounded-3" id="nota">
            <div class="card-body p-4 p-sm-5">
                {{-- Header Toko --}}
                <div class="text-center pb-3 mb-3 border-bottom">
                    <h4 class="fw-bold mb-1" style="color: #162a4a;">TB. NUSANTARA ILMU</h4>
                    <div class="text-muted small text-uppercase">Nota Pembelian</div>
                </div>

                {{-- Metadata Transaksi (Rata Kiri & Sejajar) --}}
                <table class="table table-sm table-borderless w-auto small mb-3">
                    <tr>
                        <td class="text-muted py-1 pe-2 text-nowrap" style="min-width: 95px;">No. Nota</td>
                        <td class="text-muted py-1 pe-2">:</td>
                        <td class="py-1 text-break">{{ $trx->invoice_no }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted py-1 pe-2 text-nowrap">Waktu</td>
                        <td class="text-muted py-1 pe-2">:</td>
                        <td class="py-1 text-nowrap">{{ $trx->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                    @if($trx->cashier)
                        <tr>
                            <td class="text-muted py-1 pe-2 text-nowrap">Kasir</td>
                            <td class="text-muted py-1 pe-2">:</td>
                            <td class="py-1 text-break">{{ $trx->cashier->name }}</td>
                        </tr>
                    @endif
                    <tr>
                        <td class="text-muted py-1 pe-2 text-nowrap">Pelanggan</td>
                        <td class="text-muted py-1 pe-2">:</td>
                        <td class="py-1 text-break">{{ $trx->buyer->name ?? $trx->customer_name ?? 'Umum' }}</td>
                    </tr>
                </table>

                <hr class="nota-dashed my-3">

                {{-- Daftar Item (Qty + Judul di Kiri, Subtotal di Kanan) --}}
                @php
                    $totalQty = $trx->items->sum('qty');
                @endphp
                <div class="small">
                    @foreach($trx->items as $i)
                        <div class="d-flex justify-content-between align-items-baseline gap-3 py-1">
                            <div class="text-break">
                                <span class="me-2">{{ $i->qty }}</span>
                                <span>{{ $i->title }}</span>
                            </div>
                            <div class="text-nowrap">@rp($i->subtotal)</div>
                        </div>
                    @endforeach
                </div>

                <hr class="nota-dashed my-3">

                {{-- Ringkasan Subtotal & Total --}}
                <div class="small">
                    <div class="d-flex justify-content-between align-items-baseline py-1">
                        <span class="text-muted">Subtotal ({{ $totalQty }} Produk)</span>
                        <span class="text-nowrap">@rp($trx->total)</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-baseline py-1 fw-bold">
                        <span>Total</span>
                        <span class="text-nowrap">@rp($trx->total)</span>
                    </div>
                </div>

                <hr class="nota-dashed my-3">

                {{-- Metode Pembayaran & Status --}}
                <div class="small">
                    @if($trx->payment_method === 'cash')
                        <div class="d-flex justify-content-between align-items-baseline py-1">
                            <span class="text-muted">Metode</span>
                            <span>Tunai</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-baseline py-1">
                            <span class="text-muted">Bayar</span>
                            <span class="text-nowrap">@rp($trx->paid_amount)</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-baseline py-1 fw-semibold">
                            <span class="text-muted fw-normal">Kembalian</span>
                            <span class="text-nowrap">@rp($trx->change_amount)</span>
                        </div>
                    @else
                        @php
                            $detail = $trx->payment_detail ? trim($trx->payment_detail, " \t\n\r\0\x0B()") : null;
                        @endphp
                        <div class="d-flex justify-content-between align-items-baseline gap-3 py-1">
                            <span class="text-muted text-nowrap">Metode</span>
                            <span class="text-end">
                                Transfer{{ $detail ? ' (' . $detail . ')' : '' }}
                            </span>
                        </div>
                    @endif

                    <div class="d-flex justify-content-between align-items-center py-1">
                        <span class="text-muted">Status Pembayaran</span>
                        <span>@include('partials.status-badge', ['trx' => $trx])</span>
                    </div>

                    <div class="d-flex justify-content-between align-items-baseline gap-3 py-1">
                        <span class="text-muted text-nowrap">Status Pesanan</span>
                        <span class="text-end fst-italic text-muted">
                            {{ \App\Models\Transaction::ORDER_STATUSES[$trx->order_status] ?? $trx->order_status }}
                        </span>
                    </div>
                </div>

                {{-- Catatan & Penutup --}}
                @if($trx->note)
                    <hr class="nota-dashed my-3">
                    <p class="small text-muted mb-0">Catatan: {{ $trx->note }}</p>
                @endif

                <div class="text-center mt-4 pt-1">
                    <p class="small text-muted mb-0">Terima kasih telah berbelanja!</p>
                </div>
            </div>
        </div>

        {{-- Tombol Aksi --}}
        <div class="d-flex flex-wrap gap-2 mt-3 d-print-none">
            <button type="button" onclick="window.print()" class="btn btn-primary">
                <i class="bi bi-printer me-1"></i> Cetak Nota
            </button>

            @if($trx->payment_status === 'pending')
                <a href="{{ route('payment.show', $trx) }}" class="btn btn-warning">
                    Lanjutkan Pembayaran
                </a>
            @endif
<<<<<<< HEAD
            <tr><td colspan="3" class="text-end">Status pembayaran</td><td class="text-end">@include('partials.status-badge', ['trx' => $trx])</td></tr>
            <tr><td colspan="3" class="text-end">Status pesanan</td><td class="text-end">{{ \App\Models\Transaction::ORDER_STATUSES[$trx->order_status] ?? $trx->order_status }}</td></tr>
        </tfoot>
    </table>
    @if($trx->note)<p class="small text-muted">Catatan: {{ $trx->note }}</p>@endif
    <p class="text-center small text-muted mb-0">Terima kasih telah berbelanja!</p>
</div></div>
<div class="d-flex gap-2 mt-3 d-print-none">
    <button onclick="window.print()" class="btn btn-primary"><i class="bi bi-printer"></i> Cetak Nota</button>
    @if($trx->payment_status === 'pending')<a href="{{ route('payment.show', $trx) }}" class="btn btn-warning">Lanjutkan Pembayaran</a>@endif
    <a href="{{ auth()->user()->isPembeli() ? route('orders.history') : (auth()->user()->isAdmin() ? route('admin.reports.index') : route('kasir.pos')) }}" class="btn btn-light">Kembali</a>
=======

            @php
                $backRoute = auth()->user()->isPembeli()
                    ? route('pembeli.dashboard')
                    : (auth()->user()->isAdmin() ? route('admin.reports.index') : route('kasir.pos'));
            @endphp
            <a href="{{ $backRoute }}" class="btn btn-light border">
                Kembali
            </a>
        </div>
    </div>
>>>>>>> 7cd0e28fc7fefb64b3b817308d0bb1a4637ebac1
</div>
@endsection

@push('scripts')
<style>
    .nota-dashed {
        border: 0;
        border-top: 1px dashed #cbd5e1;
        opacity: 1;
    }

    @media print {
        nav, footer, .alert, .btn, .d-print-none {
            display: none !important;
        }
        body {
            background: #fff !important;
        }
        .col-lg-6, .col-md-8 {
            width: 100% !important;
            max-width: 100% !important;
            padding: 0 !important;
            margin: 0 !important;
        }
        #nota {
            border: none !important;
            box-shadow: none !important;
        }
    }
</style>
@endpush