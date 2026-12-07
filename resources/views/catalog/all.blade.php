@extends('layouts.app')
@section('title', 'Katalog Buku')
@section('content')
@php $activeCat = request('category_id'); @endphp

<section class="pp-cat-hero">
    <nav aria-label="breadcrumb" class="pp-crumb"><a href="{{ route('catalog.index') }}">Beranda</a><i class="bi bi-chevron-right"></i><span>Katalog</span></nav>
    <div class="pp-eyebrow">Katalog</div>
    <h1 class="pp-cat-title">Seluruh Koleksi Buku</h1>
    <p class="pp-cat-sub">{{ $totalAll }} judul buku siap kamu jelajahi. Cari berdasarkan judul, penulis, atau kode, lalu saring sesuai kategori.</p>
</section>

<div class="pp-search mb-3">
    <form class="row g-2 align-items-center" method="GET" action="{{ route('catalog.all') }}">
        <div class="col-12 col-lg-4"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari judul, penulis, atau kode..."></div>
        <div class="col-6 col-lg-3"><select name="category_id" class="form-select"><option value="">Semua kategori</option>
            @foreach($categories as $c)<option value="{{ $c->id }}" @selected($activeCat == $c->id)>{{ $c->name }}</option>@endforeach</select></div>
        <div class="col-6 col-lg-3"><select name="sort" class="form-select" aria-label="Urutkan">
            <option value="terbaru" @selected($sort === 'terbaru')>Terbaru</option>
            <option value="judul" @selected($sort === 'judul')>Judul A-Z</option>
            <option value="judul_desc" @selected($sort === 'judul_desc')>Judul Z-A</option>
            <option value="termurah" @selected($sort === 'termurah')>Harga termurah</option>
            <option value="termahal" @selected($sort === 'termahal')>Harga termahal</option></select></div>
        <div class="col-12 col-lg-2 d-flex gap-2">
            <button class="btn btn-primary flex-grow-1"><i class="bi bi-search"></i> Cari</button>
            @if(request()->hasAny(['q', 'category_id', 'sort', 'tersedia']))<a href="{{ route('catalog.all') }}" class="btn btn-light" title="Reset filter" aria-label="Reset filter"><i class="bi bi-arrow-counterclockwise"></i></a>@endif
        </div>
        <div class="col-12"><div class="form-check mt-1">
            <input class="form-check-input" type="checkbox" name="tersedia" value="1" id="fTersedia" @checked(request()->boolean('tersedia')) onchange="this.form.submit()">
            <label class="form-check-label small" for="fTersedia">Hanya yang stoknya tersedia</label></div></div>
    </form>
</div>

<div class="pp-chips" role="list">
    @php $keep = array_filter(['q' => request('q'), 'sort' => request('sort'), 'tersedia' => request('tersedia')]); @endphp
    <a role="listitem" href="{{ route('catalog.all', $keep) }}" class="pp-chip {{ $activeCat ? '' : 'on' }}">Semua <small>{{ $totalAll }}</small></a>
    @foreach($categories as $c)
        <a role="listitem" href="{{ route('catalog.all', $keep + ['category_id' => $c->id]) }}" class="pp-chip {{ $activeCat == $c->id ? 'on' : '' }}">{{ $c->name }} <small>{{ $c->books_count }}</small></a>
    @endforeach
</div>

<div class="pp-result-info">
    @if($books->total())
        Menampilkan <strong>{{ $books->firstItem() }}-{{ $books->lastItem() }}</strong> dari <strong>{{ $books->total() }}</strong> buku
        @if(request('q')) untuk &ldquo;<strong>{{ request('q') }}</strong>&rdquo;@endif
    @else
        Tidak ada hasil
    @endif
</div>

<section id="daftar-buku">
    <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-3 g-lg-4">
        @forelse($books as $b)
            @include('partials.book-card', ['b' => $b, 'no' => $books->firstItem() + $loop->index])
        @empty
            <div class="col-12">
                <div class="pp-empty">
                    <i class="bi bi-journal-x"></i>
                    <h3>Buku tidak ditemukan</h3>
                    <p>Coba kata kunci lain atau hapus filter yang aktif.</p>
                    <a href="{{ route('catalog.all') }}" class="btn btn-primary btn-pp-pill">Tampilkan semua buku</a>
                </div>
            </div>
        @endforelse
    </div>
    <div class="mt-4 d-flex justify-content-center">{{ $books->links() }}</div>
</section>

@push('scripts')
@include('partials.wishlist-script')
@endpush
@endsection
