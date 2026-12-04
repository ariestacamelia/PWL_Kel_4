@extends('layouts.app')
@section('title', 'Pesanan Online')
@section('content')
<h4 class="mb-3">Pesanan Online (Ambil Sendiri)</h4>
<div class="card"><div class="table-responsive"><table class="table align-middle mb-0">
    <thead><tr><th>Invoice</th><th>Pembeli</th><th>Buku</th><th class="text-end">Total</th><th>Bayar</th><th>Status Pesanan</th></tr></thead><tbody>
    @forelse($orders as $o)
        <tr>
            <td><a href="{{ route('nota.show', $o) }}">{{ $o->invoice_no }}</a><div class="small text-muted">{{ $o->created_at->format('d/m/Y H:i') }}</div></td>
            <td>{{ $o->buyer->name ?? '-' }}<div class="small text-muted">{{ $o->buyer->phone ?? '' }}</div></td>
            <td class="small">@foreach($o->items as $i){{ $i->qty }}× {{ $i->title }}<br>@endforeach</td>
            <td class="text-end">@rp($o->total)</td>
            <td>@include('partials.status-badge', ['trx' => $o])</td>
            
            <td>
                @if($o->order_status === 'menunggu_persetujuan' && $o->payment_status === 'pending')

                    <div class="d-flex gap-2">
                        <form method="POST"
                            action="{{ route('kasir.orders.update', $o) }}"
                            onsubmit="return confirm('Setujui pesanan ini?')">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="action" value="terima">
                            <button type="submit" class="btn btn-sm btn-success">
                                <i class="bi bi-check-circle"></i> Terima
                            </button>
                        </form>

                        <form method="POST"
                            action="{{ route('kasir.orders.update', $o) }}"
                            onsubmit="return confirm('Tolak pesanan ini?')">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="action" value="tolak">
                            <button type="submit" class="btn btn-sm btn-danger">
                                <i class="bi bi-x-circle"></i> Tolak
                            </button>
                        </form>
                    </div>

                    <small class="text-warning d-block mt-1">
                        Menunggu persetujuan kasir
                    </small>

                @elseif($o->payment_status === 'paid')

                    <form method="POST"
                        action="{{ route('kasir.orders.update', $o) }}"
                        class="d-flex gap-1">
                        @csrf
                        @method('PATCH')

                        <select name="order_status" class="form-select form-select-sm">
                            @foreach([
                                'diproses' => 'Diproses',
                                'siap_diambil' => 'Siap diambil',
                                'sudah_diambil' => 'Sudah di-pick up',
                                'selesai' => 'Selesai'
                            ] as $k => $v)
                                <option value="{{ $k }}" @selected($o->order_status === $k)>
                                    {{ $v }}
                                </option>
                            @endforeach
                        </select>

                        <button class="btn btn-sm btn-primary">OK</button>
                    </form>

                @else
                    <span class="text-muted small">
                        {{ \App\Models\Transaction::ORDER_STATUSES[$o->order_status] ?? $o->order_status }}
                    </span>
                @endif
            </td>

        </tr>
    @empty <tr><td colspan="6" class="text-center text-muted">Belum ada pesanan online.</td></tr> @endforelse
    </tbody></table></div></div>
<div class="mt-3">{{ $orders->links() }}</div>
@endsection