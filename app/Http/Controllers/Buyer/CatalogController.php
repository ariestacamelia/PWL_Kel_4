<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class CatalogController extends Controller
{
    /** Beranda: hero, buku terlaris, dan cuplikan koleksi terbaru. */
    public function index(Request $request)
    {
        // Tautan lama (pencarian / halaman ke-n) dialihkan ke halaman Katalog.
        if (filled($request->q) || filled($request->category_id) || filled($request->page)) {
            return redirect()->route('catalog.all', array_filter($request->only('q', 'category_id', 'page')));
        }

        return view('catalog.index', [
            'books' => Book::with('category')->orderByRaw('CASE WHEN stock > 0 THEN 0 ELSE 1 END')->latest()->orderBy('title')->limit(8)->get(),
            'isSearching' => false,
            'categories' => Category::orderBy('name')->get(),
            'bestSellers' => $this->bestSellers(),
            'heroBooks' => Book::latest()->limit(3)->get(),
            'totalBooks' => Book::count(),
            'banners' => $this->banners(),
            'wishedIds' => $this->wishedIds(),
        ]);
    }

    /** Katalog: seluruh data buku dengan pencarian, filter kategori, urutan, dan paginasi. */
    public function all(Request $request)
    {
        $sort = in_array($request->sort, ['terbaru', 'judul', 'judul_desc', 'termurah', 'termahal'], true) ? $request->sort : 'terbaru';

        $books = Book::with('category')->search($request->q)
            ->when($request->category_id, fn ($q, $c) => $q->where('category_id', $c))
            ->when($request->boolean('tersedia'), fn ($q) => $q->where('stock', '>', 0))
            ->orderByRaw('CASE WHEN stock > 0 THEN 0 ELSE 1 END') // stok habis selalu paling bawah
            ->when(true, fn ($q) => match ($sort) {
                'judul' => $q->orderBy('title'),
                'judul_desc' => $q->orderByDesc('title'),
                'termurah' => $q->orderBy('sell_price')->orderBy('title'),
                'termahal' => $q->orderByDesc('sell_price')->orderBy('title'),
                default => $q->latest()->orderBy('title'),
            })
            ->paginate(12)->withQueryString();

        return view('catalog.all', [
            'books' => $books,
            'sort' => $sort,
            'categories' => Category::withCount('books')->orderBy('name')->get(),
            'totalAll' => Book::count(),
            'bestIds' => $this->bestSellers()->pluck('id')->all(),
            'newIds' => Book::latest()->limit(3)->pluck('id')->all(),
            'wishedIds' => $this->wishedIds(),
        ]);
    }

    private function wishedIds(): array
    {
        return auth()->user()?->isPembeli() ? auth()->user()->wishlistBooks()->pluck('books.id')->all() : [];
    }

    public function show(Book $book)
    {
        $related = Book::where('category_id', $book->category_id)->whereKeyNot($book->id)->limit(4)->get();

        return view('catalog.show', ['book' => $book->load('category'), 'related' => $related]);
    }

    /** Menyajikan gambar sampul dari storage/app/public/covers tanpa memerlukan symlink. */
    public function cover(string $filename)
    {
        $path = 'covers/'.basename($filename);
        abort_unless(Storage::disk('public')->exists($path), 404);

        return response()->file(Storage::disk('public')->path($path), ['Cache-Control' => 'public, max-age=86400']);
    }

    /** Buku terlaris 30 hari terakhir (hanya transaksi lunas). */
    private function bestSellers()
    {
        // Agregasi dipisah dari pengambilan data buku agar kompatibel dengan ONLY_FULL_GROUP_BY (MySQL/MariaDB).
        $sold = DB::table('transaction_items as ti')
            ->join('transactions as t', 't.id', '=', 'ti.transaction_id')
            ->where('t.payment_status', 'paid')
            ->where('t.paid_at', '>=', now()->subDays(30))
            ->whereNotNull('ti.book_id')
            ->groupBy('ti.book_id')
            ->orderByRaw('SUM(ti.qty) desc')
            ->limit(5)
            ->selectRaw('ti.book_id, SUM(ti.qty) as sold')
            ->pluck('sold', 'book_id');

        if ($sold->isEmpty()) {
            return collect();
        }

        return Book::with('category')->whereIn('id', $sold->keys())->get()
            ->each(fn ($b) => $b->sold = (int) $sold[$b->id])
            ->sortByDesc('sold')->values();
    }

    /** Gambar banner promosi: cukup taruh file di public/banner. */
    private function banners(): array
    {
        $files = glob(public_path('banner/*.{jpg,jpeg,png,webp,gif}'), GLOB_BRACE) ?: [];
        sort($files);

        return array_map(fn ($f) => asset('banner/'.basename($f)), $files);
    }
}
