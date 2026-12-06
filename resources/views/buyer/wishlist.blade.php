@extends('layouts.app')
@section('title', 'Wishlist')
@section('content')
<div class="pp-eyebrow">Tersimpan</div>
<h2 class="pp-section-title mb-3">Wishlist Saya</h2>
@if($books->isEmpty())
    <div class="alert alert-info">Wishlist masih kosong. Klik bintang pada buku di <a href="{{ route('catalog.index') }}">katalog</a> untuk menyimpannya di sini.</div>
@else
<div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-3 g-lg-4">
    @foreach($books as $b)
    <div class="col" data-wishlist-card><div class="pp-book">
        <div class="pp-cover-wrap">
            <a href="{{ route('catalog.show', $b) }}" class="pp-book-cover">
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
            <small class="pp-stock {{ $b->stock > 0 ? 'text-success' : 'text-danger' }}">{{ $b->stock > 0 ? 'Stok: '.$b->stock : 'Stok habis' }}</small>
        </div>
    </div></div>
    @endforeach
</div>
@endif
@push('scripts')
@include('partials.wishlist-script')
@endpush
@endsection
