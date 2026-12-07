{{-- Kartu buku. Variabel: $b, $no, $bestIds, $newIds, $wishedIds --}}
        <div class="col"><div class="pp-book {{ $b->stock <= 0 ? 'pp-book-soldout' : '' }}">
            <div class="pp-cover-wrap">
                <a href="{{ route('catalog.show', $b) }}" class="pp-book-cover">
                    <span class="pp-no">No. {{ $no }}</span>
                    <img src="{{ $b->cover_url }}" class="book-cover" alt="{{ $b->title }}">
                    @if($b->stock <= 0)<span class="pp-book-flag">Habis</span>@endif
                    <span class="pp-tags">
                        @if(in_array($b->id, $bestIds))<span class="pp-tag pp-tag-hot"><i class="bi bi-fire"></i> Terlaris</span>@endif
                        @if(in_array($b->id, $newIds))<span class="pp-tag pp-tag-new"><i class="bi bi-stars"></i> Baru</span>@endif
                    </span>
                </a>
                @include('partials.wishlist-star', ['book' => $b])
            </div>
            <div class="pp-book-cat">{{ $b->category->name }}</div>
            <a href="{{ route('catalog.show', $b) }}" class="pp-book-title">{{ $b->title }}</a>
            <div class="pp-book-author">{{ $b->author }}</div>
            <div class="pp-book-foot">
                <div class="pp-book-price">@rp($b->sell_price)</div>
                <small class="pp-stock {{ $b->stock <= 0 ? 'text-danger' : ($b->stock <= 5 ? 'pp-stock-low' : 'text-success') }}">{{ $b->stock > 0 ? ($b->stock <= 5 ? 'Tinggal '.$b->stock : 'Stok: '.$b->stock) : 'Stok habis' }}</small>
            </div>
            @include('partials.quick-add', ['book' => $b])
        </div></div>
