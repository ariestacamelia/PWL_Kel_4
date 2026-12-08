@extends('layouts.app')
@section('title', 'Pesanan Offline')
@section('content')
<h4 class="mb-3"><i class="bi bi-cash-register"></i> Pesanan Offline</h4>
<div class="row g-3">
    <div class="col-lg-7">
        <div class="card"><div class="card-body">
            <form method="GET" class="input-group mb-3">
                <input name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari judul / kode buku..." autofocus>
                <button class="btn btn-outline-primary"><i class="bi bi-search"></i> Cari</button>
            </form>
                        <div class="table-responsive pos-books">
                <table class="table table-sm table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th style="width:90px">Kode</th>
                            <th>Judul</th>
                            <th class="text-end" style="width:130px">Harga</th>
                            <th class="text-center" style="width:70px">Stok</th>
                            <th style="width:150px"></th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse($books as $b)
                        <tr>
                            <td class="text-nowrap text-muted small">{{ $b->code }}</td>
                            <td class="book-title">{{ $b->title }}</td>
                            <td class="text-end text-nowrap">@rp($b->sell_price)</td>
                            <td class="text-center">{{ $b->stock }}</td>
                            <td>
                                <form method="POST" action="{{ route('kasir.pos.add') }}" class="d-flex gap-1 justify-content-end">
                                    @csrf
                                    <input type="hidden" name="book_id" value="{{ $b->id }}">
                                    <input type="number" name="qty" value="1" min="1" max="{{ $b->stock }}"
                                           class="form-control form-control-sm text-center" style="width:64px">
                                    <button class="btn btn-sm btn-primary px-2" title="Tambah"><i class="bi bi-plus-lg"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">Buku tidak ditemukan / stok habis.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <style>
    .pos-books { max-height: 70vh; overflow-y: auto; }
    .pos-books thead th { position: sticky; top: 0; z-index: 1; }
    .pos-books .table { table-layout: fixed; width: 100%; }
    .pos-books td { padding-top: .6rem; padding-bottom: .6rem; }
    .pos-books .book-title {
        line-height: 1.35;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        word-break: break-word;
    }
</style>
    </div>
    <div class="col-lg-5">
        <div class="card"><div class="card-body">
            <h6>Keranjang Transaksi</h6>
            <table class="table table-sm align-middle">
                @forelse($items as $i)
                    <tr>
                        <td>{{ $i['book']->title }}<div class="small text-muted">@rp($i['book']->sell_price)</div></td>
                        <td style="width:90px"><form method="POST" action="{{ route('kasir.pos.update', $i['book']) }}">@csrf @method('PUT')
                            <input type="number" name="qty" value="{{ $i['qty'] }}" min="0" max="{{ $i['book']->stock }}" class="form-control form-control-sm" onchange="this.form.submit()"></form></td>
                        <td class="text-end">@rp($i['subtotal'])</td>
                        <td><form method="POST" action="{{ route('kasir.pos.remove', $i['book']) }}">@csrf @method('DELETE')<button class="btn btn-sm text-danger"><i class="bi bi-x-lg"></i></button></form></td>
                    </tr>
                @empty <tr><td class="text-center text-muted">Keranjang kosong.</td></tr> @endforelse
            </table>
            <div class="d-flex justify-content-between fs-5 fw-bold border-top pt-2 mb-3"><span>Total</span><span id="total" data-total="{{ $total }}">@rp($total)</span></div>

            @if($items->count())
            <form method="POST" action="{{ route('kasir.pos.checkout') }}">@csrf
                <div class="mb-2"><label class="form-label small">Nama pelanggan (opsional)</label><input name="customer_name" class="form-control form-control-sm" value="{{ old('customer_name') }}"></div>
                <div class="mb-2"><label class="form-label small d-block">Metode pembayaran</label>
                    <div class="btn-group w-100">
                        <input type="radio" class="btn-check" name="payment_method" id="m_cash" value="cash" checked><label class="btn btn-outline-primary btn-sm" for="m_cash">Tunai</label>
                        <input type="radio" class="btn-check" name="payment_method" id="m_gw" value="midtrans"><label class="btn btn-outline-primary btn-sm" for="m_gw">Transfer</label>
                    </div></div>
                
                <div id="cashBox">
                    <div class="mb-2">
                        <label class="form-label small">Uang diterima (Rp)</label>
                        <input type="number" min="0" name="paid_amount" id="paid" class="form-control" value="{{ old('paid_amount') }}">
                    </div>

                    <div class="d-flex justify-content-between mb-3">
                        <span>Kembalian</span>
                        <strong id="change">Rp 0</strong>
                    </div>
                </div>

                <div id="transferBox" style="display:none">
                    <div class="mb-2">
                        <label class="form-label small">Pilih Bank Transfer</label>
                        <select name="payment_bank" id="payment_bank" class="form-select">
                            <option value="">-- Pilih Bank --</option>
                            <option value="bca">BCA Virtual Account</option>
                            <option value="bni">BNI Virtual Account</option>
                            <option value="bri">BRI Virtual Account</option>
                            <option value="permata">Permata Virtual Account</option>
                            <option value="mandiri">Mandiri Bill Payment</option>
                        </select>
                    </div>

                <small class="text-muted">
                    Nomor Virtual Account akan dibuat otomatis oleh Midtrans.
                </small>
            </div>

                <button class="btn btn-success w-100"><i class="bi bi-check2-circle"></i> Simpan Transaksi</button>
            </form>
            @endif
        </div></div>
    </div>
</div>
@endsection
@push('scripts')
<script>
const total = Number(document.getElementById('total').dataset.total);

const paid = document.getElementById('paid');
const change = document.getElementById('change');
const cashBox = document.getElementById('cashBox');
const transferBox = document.getElementById('transferBox');
const bankSelect = document.getElementById('payment_bank');

const fmt = n => 'Rp ' + n.toLocaleString('id-ID');

function calc() {
    if (!paid) return;

    const c = Number(paid.value || 0) - total;

    change.textContent = c >= 0
        ? fmt(c)
        : 'Kurang ' + fmt(-c);

    change.className = c >= 0
        ? 'text-success'
        : 'text-danger';
}

paid?.addEventListener('input', calc);

function updatePaymentFields() {
    const cash = document.getElementById('m_cash').checked;

    cashBox.style.display = cash ? '' : 'none';
    transferBox.style.display = cash ? 'none' : '';

    paid.required = cash;
    bankSelect.required = !cash;
}

document.querySelectorAll('input[name=payment_method]')
    .forEach(r => r.addEventListener('change', updatePaymentFields));

updatePaymentFields();

</script>
@endpush
