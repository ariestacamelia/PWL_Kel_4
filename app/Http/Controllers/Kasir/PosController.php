<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Transaction;
use App\Services\CartService;
use App\Services\CheckoutService;
use App\Services\MidtransService;
use Illuminate\Http\Request;
use RuntimeException;

class PosController extends Controller
{
    private function cart(): CartService { return new CartService('kasir'); }

    public function index(Request $request)
    {
        $cart = $this->cart();

        return view('kasir.pos', [
            'books' => Book::search($request->q)->where('stock', '>', 0)->orderBy('title')->limit(12)->get(),
            'items' => $cart->items(),
            'total' => $cart->total(),
        ]);
    }

    public function add(Request $request)
    {
        $data = $request->validate(['book_id' => 'required|exists:books,id', 'qty' => 'required|integer|min:1']);
        $book = Book::findOrFail($data['book_id']);
        $want = $this->cart()->qty($book->id) + $data['qty'];

        if ($want > $book->stock) {
            return back()->with('error', "Stok \"{$book->title}\" hanya {$book->stock}.");
        }
        $this->cart()->add($book->id, $data['qty']);

        return back()->with('success', "\"{$book->title}\" ditambahkan.");
    }

    public function update(Request $request, Book $book)
    {
        $qty = (int) $request->validate(['qty' => 'required|integer|min:0'])['qty'];
        if ($qty > $book->stock) {
            return back()->with('error', "Stok \"{$book->title}\" hanya {$book->stock}.");
        }
        $this->cart()->set($book->id, $qty);

        return back();
    }

    public function remove(Book $book)
    {
        $this->cart()->remove($book->id);

        return back();
    }

    
    public function checkout(
        Request $request,
        CheckoutService $service,
        MidtransService $midtrans
    ) {
        $cart = $this->cart();
        $total = $cart->total();

        $data = $request->validate([
            'payment_method' => 'required|in:cash,midtrans',
            'customer_name' => 'nullable|string|max:100',
            'paid_amount' => 'required_if:payment_method,cash|nullable|integer|min:0',
            'payment_bank' => 'required_if:payment_method,midtrans|nullable|in:bca,bni,bri,permata,mandiri',
        ]);

        $isCash = $data['payment_method'] === 'cash';

        if ($isCash && (int) $data['paid_amount'] < $total) {
            return back()->withInput()->with(
                'error',
                'Uang pembayaran kurang dari total belanja.'
            );
        }

        try {
            $trx = $service->create($cart->raw(), [
                'cashier_id' => $request->user()->id,
                'channel' => 'kasir',
                'customer_name' => $data['customer_name'] ?? null,
                'payment_method' => $data['payment_method'],
                'payment_status' => $isCash ? 'paid' : 'pending',
                'order_status' => $isCash ? 'selesai' : 'menunggu_pembayaran',
                'paid_amount' => $isCash ? (int) $data['paid_amount'] : 0,
                'paid_at' => $isCash ? now() : null,
            ]);

            if (! $isCash) {
                $midtrans->createVirtualAccount(
                    $trx->load('items'),
                    $data['payment_bank']
                );
            }

        } catch (RuntimeException $e) {
            if (isset($trx) && $trx->payment_status === 'pending') {
                $trx->markFailed('failed');
            }

            return back()->withInput()->with('error', $e->getMessage());
        }

        $cart->clear();

        if ($isCash) {
            return redirect()
                ->route('nota.show', $trx)
                ->with('success', 'Transaksi tunai berhasil disimpan dan langsung lunas.');
        }

        return redirect()
            ->route('kasir.pos.va', $trx)
            ->with('success', 'Virtual Account berhasil dibuat.');
    }


    public function virtualAccount(Request $request, Transaction $transaction)
    {
        // Pastikan transaksi milik kasir yang sedang login
        // dan merupakan transaksi offline.
        abort_unless(
            $transaction->cashier_id === $request->user()->id
            && $transaction->channel === 'kasir',
            404
        );

        $transaction->load('items');

        return view('kasir.virtual-account', [
            'transaction' => $transaction,
        ]);
    }

    
    public function checkVirtualAccount(
        Request $request,
        Transaction $transaction,
        MidtransService $midtrans
    ) {
        abort_unless(
            $transaction->cashier_id === $request->user()->id
            && $transaction->channel === 'kasir',
            404
        );

        if ($transaction->payment_status !== 'pending') {
            return redirect()
                ->route('kasir.pos.va', $transaction)
                ->with(
                    'success',
                    'Status transaksi: '.strtoupper($transaction->payment_status)
                );
        }

        if (! $midtrans->isConfigured()) {
            return back()->with('error', 'Midtrans belum dikonfigurasi.');
        }

        try {
            $data = $midtrans->status($transaction->invoice_no);

            if (! empty($data['transaction_status'])) {
                $midtrans->apply($transaction->fresh(['items']), $data);
            }

            $fresh = $transaction->fresh();

            return redirect()
                ->route('kasir.pos.va', $fresh)
                ->with(
                    $fresh->payment_status === 'paid' ? 'success' : 'error',
                    $fresh->payment_status === 'paid'
                        ? 'Pembayaran berhasil dikonfirmasi. Transaksi sudah lunas.'
                        : 'Pembayaran belum diterima. Status: '.strtoupper($fresh->payment_status)
                );
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function history(Request $request)
    {
        $transactions = Transaction::where('cashier_id', $request->user()->id)
            ->when($request->date, fn ($q, $d) => $q->whereDate('created_at', $d))
            ->latest()->paginate(15)->withQueryString();

        return view('kasir.history', compact('transactions'));
    }

    public function destroyTransaction(Request $request, Transaction $transaction)
    {
        // Pastikan transaksi milik kasir yang sedang login.
        abort_unless(
            $transaction->cashier_id === $request->user()->id
            && $transaction->channel === 'kasir',
            404
        );

        // Transaksi yang sudah lunas atau masih menunggu pembayaran
        // tidak boleh dihapus agar riwayat penjualan dan pembayaran aman.
        abort_unless(
            in_array($transaction->payment_status, ['failed', 'expired']),
            403,
            'Hanya transaksi gagal atau kedaluwarsa yang dapat dihapus.'
        );

        $transaction->delete();

        return back()->with('success', 'Transaksi berhasil dihapus.');
    }

    /** Pesanan online (pembeli) yang perlu disiapkan / diambil. */
    public function orders()
    {
        $orders = Transaction::with(['buyer', 'items'])->where('channel', 'online')
            ->latest()->paginate(15);

        return view('kasir.orders', compact('orders'));
    }

    
    public function updateOrder(Request $request, Transaction $transaction)
    {
        // Pastikan transaksi merupakan pesanan online.
        abort_unless($transaction->channel === 'online', 404);

        // Catat kasir yang menangani pesanan agar muncul di riwayat dashboard kasir tersebut.
        if (! $transaction->cashier_id) {
            $transaction->update(['cashier_id' => $request->user()->id]);
        }

        // Proses persetujuan atau penolakan pesanan.
        if ($request->has('action')) {
            $data = $request->validate([
                'action' => 'required|in:terima,tolak',
            ]);

            abort_unless(
                $transaction->payment_status === 'pending'
                && $transaction->order_status === 'menunggu_persetujuan',
                403,
                'Pesanan sudah diproses.'
            );

            if ($data['action'] === 'terima') {
                $transaction->update([
                    'order_status' => 'menunggu_pembayaran',
                ]);

                return back()->with(
                    'success',
                    'Pesanan berhasil disetujui. Pembeli sekarang dapat melakukan pembayaran.'
                );
            }

            // Tolak pesanan dan kembalikan stok buku.
            $transaction->markFailed('failed');

            return back()->with(
                'success',
                'Pesanan ditolak dan stok buku telah dikembalikan.'
            );
        }

        // Perubahan status pesanan setelah pembayaran lunas.
        abort_unless($transaction->payment_status === 'paid', 404);

        $data = $request->validate([
            'order_status' => 'required|in:diproses,siap_diambil,sudah_diambil,selesai',
        ]);

        $transaction->update($data);

        return back()->with('success', 'Status pesanan diperbarui.');
    }

}