{{-- Tombol hapus invoice khusus admin. Variabel: $t (Transaction) --}}
@if(auth()->user()?->isAdmin())
@php
    $warn = match ($t->payment_status) {
        'paid'    => "Invoice {$t->invoice_no} sudah LUNAS.\nMenghapusnya akan mengurangi pendapatan di laporan dan TIDAK mengembalikan stok.\n\nTetap hapus?",
        'pending' => "Invoice {$t->invoice_no} masih menunggu pembayaran.\nStok buku akan dikembalikan, lalu invoice dihapus.\n\nLanjutkan?",
        default   => "Hapus invoice {$t->invoice_no} dari riwayat?",
    };
@endphp
<form method="POST" action="{{ route('admin.reports.destroy', $t) }}" class="d-inline" onsubmit="return confirm(@js($warn))">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn btn-outline-danger btn-sm" title="Hapus invoice {{ $t->invoice_no }}"><i class="bi bi-trash"></i> Hapus</button>
</form>
@endif
