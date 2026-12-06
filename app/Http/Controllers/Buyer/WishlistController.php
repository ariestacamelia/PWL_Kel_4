<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function index(Request $request)
    {
        $books = $request->user()->wishlistBooks()->with('category')
            ->orderByPivot('created_at', 'desc')->get();

        return view('buyer.wishlist', ['books' => $books, 'wishedIds' => $books->pluck('id')->all()]);
    }

    /** Tambah/hapus buku dari wishlist (dipanggil lewat fetch dari bintang di katalog). */
    public function toggle(Request $request, Book $book)
    {
        $result = $request->user()->wishlistBooks()->toggle([$book->id]);
        $wished = count($result['attached']) > 0;

        if ($request->expectsJson()) {
            return response()->json(['wished' => $wished]);
        }

        return back()->with('success', $wished ? 'Ditambahkan ke wishlist.' : 'Dihapus dari wishlist.');
    }
}
