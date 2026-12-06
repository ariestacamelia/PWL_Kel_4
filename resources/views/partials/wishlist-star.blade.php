{{-- Bintang wishlist. Variabel: $book, $wishedIds (array id buku) --}}
@auth
    @if(auth()->user()->isPembeli())
        <button type="button" class="pp-wish {{ in_array($book->id, $wishedIds ?? []) ? 'is-on' : '' }}"
                data-url="{{ route('wishlist.toggle', $book) }}"
                title="Wishlist" aria-label="Tambah ke wishlist" aria-pressed="{{ in_array($book->id, $wishedIds ?? []) ? 'true' : 'false' }}">
            <i class="bi bi-star-fill"></i>
        </button>
    @endif
@else
    <a href="{{ route('login') }}" class="pp-wish" title="Masuk untuk memakai wishlist" aria-label="Masuk untuk memakai wishlist"><i class="bi bi-star-fill"></i></a>
@endauth
