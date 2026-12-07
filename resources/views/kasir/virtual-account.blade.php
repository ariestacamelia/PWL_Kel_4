@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="card shadow-sm">
        <div class="card-header">
            <h4 class="mb-0">Pembayaran Transfer Offline</h4>
        </div>

        <div class="card-body">
            <p class="mb-1">Nomor Invoice</p>
            <h5>{{ $transaction->invoice_no }}</h5>

            <hr>

            <p class="mb-1">Nama Pelanggan</p>
            <h5>{{ $transaction->customer_name ?: 'Pelanggan Offline' }}</h5>

            <p class="mb-1 mt-3">Bank Tujuan</p>
            <h5>{{ strtoupper($transaction->payment_bank) }}</h5>

            <p class="mb-1 mt-3">Total Pembayaran</p>
            <h3>Rp {{ number_format($transaction->total, 0, ',', '.') }}</h3>

            @if($transaction->payment_bank === 'mandiri')
                <p class="mb-1 mt-3">Biller Code</p>
                <h4>{{ $transaction->biller_code ?: '-' }}</h4>

                <p class="mb-1 mt-3">Bill Key</p>
                <h4>{{ $transaction->bill_key ?: '-' }}</h4>
            @else
                <p class="mb-1 mt-3">Nomor Virtual Account</p>
                <h3>{{ $transaction->va_number ?: 'Nomor VA belum tersedia' }}</h3>
            @endif

            <hr>

            
<hr>

        <div class="alert alert-info">
            <strong>Instruksi untuk kasir:</strong>
            Berikan nomor Virtual Account atau Biller Code dan Bill Key
            kepada pelanggan agar pelanggan dapat menyelesaikan pembayaran
            melalui simulator pembayaran Midtrans.
        </div>

        @if($transaction->payment_status === 'pending')
            <form action="{{ route('kasir.pos.va.check', $transaction) }}" method="POST">
                @csrf

                <button type="submit" class="btn btn-primary">
                    Cek Status Pembayaran
                </button>
            </form>
        @elseif($transaction->payment_status === 'paid')
            <div class="alert alert-success">
                <strong>Pembayaran berhasil!</strong> Transaksi sudah lunas.
            </div>
        @else
            <div class="alert alert-warning">
                Status pembayaran: {{ strtoupper($transaction->payment_status) }}
            </div>
        @endif

        <a href="{{ route('kasir.pos') }}" class="btn btn-secondary mt-3">
            Kembali ke Kasir
        </a>

        </div>
    </div>
</div>
@endsection
