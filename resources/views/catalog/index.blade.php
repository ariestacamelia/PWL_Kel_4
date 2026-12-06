@extends('layouts.app')
@section('title', 'Katalog Buku')
@section('content')
<section class="pp-hero">
    <div class="pp-hero-deco"></div>
    <div class="row align-items-center g-4 position-relative">
        <div class="col-md-6">
            <div class="pp-eyebrow">Temukan. Baca. Tumbuh.</div>
            <h1>Buku untuk setiap pikiran &amp; momen.</h1>
            <p class="lead mb-4">Bacaan favoritmu berikutnya hanya berjarak satu halaman. Jelajahi koleksi pilihan kami dan pesan dengan mudah.</p>
            <div class="d-flex flex-wrap gap-2">
                <a href="#koleksi" class="btn btn-pp-dark btn-pp-pill">Lihat Koleksi <i class="bi bi-arrow-right ms-1"></i></a>
                @if($bestSellers->isNotEmpty())<a href="#terlaris" class="btn btn-pp-ghost btn-pp-pill">Buku Terlaris</a>@endif
            </div>
            @if($totalBooks > 0)<div class="mt-4 small text-muted"><i class="bi bi-stars" style="color:var(--pp-gold-d)"></i> <span class="pp-count" data-to="{{ $totalBooks }}">{{ $totalBooks }}</span> judul buku tersedia</div>@endif
        </div>
        <div class="col-md-6">
            <div class="pp-hero-stack">
                @foreach($heroBooks as $hb)
                    <img src="{{ $hb->cover_url }}" alt="{{ $hb->title }}">
                @endforeach
                <div class="pp-hero-seal"><div>Koleksi<br>Pilihan<small>Toko Buku</small></div></div>
            </div>
        </div>
    </div>
</section>

<div class="pp-features">
    <div class="row g-3">
        <div class="col-6 col-lg-3"><div class="pp-feature"><i class="bi bi-shop"></i><div><strong>Ambil di Toko</strong><span>Pesan online, ambil sendiri</span></div></div></div>
        <div class="col-6 col-lg-3"><div class="pp-feature"><i class="bi bi-box-seam"></i><div><strong>Stok Terbarui</strong><span>Ketersediaan selalu akurat</span></div></div></div>
        <div class="col-6 col-lg-3"><div class="pp-feature"><i class="bi bi-journal-richtext"></i><div><strong>Koleksi Lengkap</strong><span>Beragam kategori pilihan</span></div></div></div>
    </div>
</div>

@if($categories->isNotEmpty())
<div class="pp-marquee mt-4" aria-hidden="true">
    <div class="pp-marquee-track">
        @for($i = 0; $i < 2; $i++)
            @foreach($categories as $c)<span>{{ $c->name }}</span><i class="bi bi-diamond-fill"></i>@endforeach
        @endfor
    </div>
</div>
@endif

@if($bestSellers->isNotEmpty())
<section id="terlaris" class="mt-5 pp-band">
    <div class="pp-eyebrow">30 hari terakhir</div>
    <h2 class="pp-section-title mb-3">Buku Terlaris</h2>
    <div class="row row-cols-2 row-cols-md-3 row-cols-lg-5 g-3 g-lg-4">
        @foreach($bestSellers as $b)
        <div class="col"><div class="pp-book">
            <div class="pp-cover-wrap">
                <a href="{{ route('catalog.show', $b) }}" class="pp-book-cover">
                    <span class="pp-rank">#{{ $loop->iteration }}</span>
                    <img src="{{ $b->cover_url }}" class="book-cover" alt="{{ $b->title }}">
                </a>
                @include('partials.wishlist-star', ['book' => $b])
            </div>
            <div class="pp-book-cat">{{ $b->category->name }}</div>
            <a href="{{ route('catalog.show', $b) }}" class="pp-book-title">{{ $b->title }}</a>
            <div class="pp-book-author">{{ $b->author }}</div>
            <div class="pp-book-foot">
                <div class="pp-book-price">@rp($b->sell_price)</div>
                <small class="text-muted">Terjual {{ $b->sold }}</small>
            </div>
        </div></div>
        @endforeach
    </div>
</section>
@endif

<section id="koleksi" class="mt-5" style="scroll-margin-top:5rem">
    <div class="pp-search mb-4">
        <form class="row g-2" method="GET" action="{{ route('catalog.index') }}#koleksi">
            <div class="col-md-6"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari judul, penulis, atau kode..."></div>
            <div class="col-md-4"><select name="category_id" class="form-select"><option value="">Semua kategori</option>
                @foreach($categories as $c)<option value="{{ $c->id }}" @selected(request('category_id') == $c->id)>{{ $c->name }}</option>@endforeach</select></div>
            <div class="col-auto"><button class="btn btn-primary px-4"><i class="bi bi-search"></i> Cari</button></div>
        </form>
    </div>
    <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-3 g-lg-4">
        @forelse($books as $b)
        <div class="col"><div class="pp-book">
            <div class="pp-cover-wrap">
                <a href="{{ route('catalog.show', $b) }}" class="pp-book-cover">
                    <span class="pp-no">No. {{ $books->firstItem() + $loop->index }}</span>
                    <img src="{{ $b->cover_url }}" class="book-cover" alt="{{ $b->title }}">
                    @if($b->stock <= 0)<span class="pp-book-flag">Habis</span>@endif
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
        </div></div>
        @empty
            @if($isSearching)<div class="col-12"><div class="alert alert-info">Buku tidak ditemukan.</div></div>@endif
        @endforelse
    </div>
    <div class="mt-4">{{ $books->links() }}</div>
</section>

@push('scripts')
@include('partials.wishlist-script')
<script>
    document.querySelectorAll('a[href^="#"]').forEach(function (link) {
        link.addEventListener('click', function (e) {
            var target = document.querySelector(link.getAttribute('href'));
            if (!target) return;
            e.preventDefault();
            target.scrollIntoView({ behavior: 'smooth' });
        });
    });

    if (window.location.hash) {
        history.replaceState(null, '', window.location.pathname + window.location.search);
    }
</script>
@endpush
@endsection