
<div class="table-responsive">
<<<<<<< HEAD
<table class="table table-sm table-hover align-middle mb-0">
    <thead><tr><th>Invoice</th><th>Tanggal</th><th>Pelanggan</th><th class="text-end">Total</th><th>Status</th><th></th></tr></thead>
    <tbody>
    @forelse($rows as $t)
        <tr>
            <td>{{ $t->invoice_no }}</td>
            <td>{{ $t->created_at->format('d/m/Y H:i') }}</td>
            <td>{{ $t->buyer->name ?? $t->customer_name ?? '-' }}</td>
            <td class="text-end">@rp($t->total)</td>
            <td>@include('partials.status-badge', ['trx' => $t])</td>
            <td>
            <div class="d-flex gap-1">
                <a class="btn btn-outline-secondary btn-sm"
                href="{{ route('nota.show', $t) }}">
                    Nota
                </a>

                @if(request()->routeIs('kasir.history') && in_array($t->payment_status, ['failed', 'expired']))
                    <form method="POST"
                        action="{{ route('kasir.history.destroy', $t) }}"
                        onsubmit="return confirm('Yakin ingin menghapus transaksi ini?')">
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn btn-outline-danger btn-sm">
                            <i class="bi bi-trash"></i> Hapus
                        </button>
                    </form>
                @endif
            </div>
        </td>
        </tr>
    @empty
        <tr><td colspan="6" class="text-center text-muted">Belum ada transaksi.</td></tr>
    @endforelse
    </tbody>
</table></div>
=======
    <table class="table table-sm table-hover align-middle mb-0">
        <thead>
            <tr>
                <th>Invoice</th>
                <th>Tanggal</th>
                <th>Pelanggan</th>
                <th class="text-end">Total</th>
                <th>Status</th>
                <th class="text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($rows as $t)
                <tr>
                    <td>{{ $t->invoice_no }}</td>
                    <td>{{ $t->created_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $t->buyer->name ?? $t->customer_name ?? '-' }}</td>
                    <td class="text-end">@rp($t->total)</td>
                    <td>@include('partials.status-badge', ['trx' => $t])</td>
                    <td>
                        <div class="d-flex gap-1 justify-content-center">
                            <a class="btn btn-outline-secondary btn-sm"
                               href="{{ route('nota.show', $t) }}">
                                Nota
                            </a>

                            @if(request()->routeIs('kasir.history') && in_array($t->payment_status, ['failed', 'expired']))
                                <form method="POST"
                                      action="{{ route('kasir.history.destroy', $t) }}"
                                      onsubmit="return confirm('Yakin ingin menghapus transaksi ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-outline-danger btn-sm">
                                        Hapus
                                    </button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center text-muted">
                        Belum ada transaksi.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
>>>>>>> 7cd0e28fc7fefb64b3b817308d0bb1a4637ebac1
