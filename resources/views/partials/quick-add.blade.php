{{-- Tombol tambah cepat ke keranjang. Variabel: $book --}}
@if($book->stock > 0 && (auth()->guest() || auth()->user()->isPembeli()))
<form method="POST" action="{{ route('cart.add', $book) }}" class="pp-quick">@csrf
    <input type="hidden" name="qty" value="1">
    <button type="submit" class="btn pp-quick-btn w-100"><i class="bi bi-cart-plus"></i> <span>Keranjang</span></button>
</form>
@endif