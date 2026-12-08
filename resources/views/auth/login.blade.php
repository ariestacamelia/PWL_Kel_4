@extends('layouts.app')
@section('title', 'Masuk')
@section('content')
<div class="pp-auth2">
    <aside class="pp-auth2-side">
        <a href="{{ route('catalog.index') }}" class="pp-auth2-brand">
            <img src="{{ asset('logo.png') }}" alt="Logo">
            <span><b>TB. Nusantara Ilmu</b><small>Toko Buku</small></span>
        </a>
        <div>
            <div class="pp-auth2-eyebrow">Selamat datang kembali</div>
            <h2>Lanjutkan petualangan <em>membacamu</em>.</h2>
            <p>Masuk untuk melihat keranjang, wishlist, dan riwayat pesananmu dalam satu tempat.</p>
        </div>
        <ul class="pp-auth2-perks">
            <li><i class="bi bi-cart3"></i> Keranjang &amp; checkout lebih cepat</li>
            <li><i class="bi bi-star"></i> Simpan buku incaran di wishlist</li>
            <li><i class="bi bi-receipt"></i> Pantau status pesanan kapan saja</li>
        </ul>
    </aside>

    <section class="pp-auth2-main">
        <div class="pp-rise">
            <h1>Masuk</h1>
            <div class="pp-auth2-sub">Senang bertemu lagi! Masukkan akunmu untuk melanjutkan.</div>
        </div>
        <form method="POST" action="{{ route('login') }}" class="pp-rise">@csrf
            <div class="pp-field">
                <label for="email">Email</label>
                <div class="pp-input"><i class="bi bi-envelope pp-ic"></i>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" placeholder="nama@email.com" required autofocus autocomplete="email"></div>
                @error('email')<div class="pp-err">{{ $message }}</div>@enderror
            </div>
            <div class="pp-field">
                <label for="password">Password</label>
                <div class="pp-input has-eye"><i class="bi bi-lock pp-ic"></i>
                    <input id="password" type="password" name="password" class="form-control" placeholder="Masukkan password" required autocomplete="current-password">
                    <button type="button" class="pp-eye" data-eye aria-label="Tampilkan password"><i class="bi bi-eye"></i></button></div>
            </div>
            <div class="pp-auth2-row">
                <div class="form-check m-0"><input type="checkbox" name="remember" id="remember" class="form-check-input">
                    <label for="remember" class="form-check-label">Ingat saya</label></div>
            </div>
            <button class="pp-auth-btn">Masuk <i class="bi bi-arrow-right"></i></button>
        </form>
        <p class="pp-auth2-alt pp-rise">Belum punya akun? <a href="{{ route('register') }}">Daftar gratis</a></p>
        <div class="pp-auth2-trust">
            <span><i class="bi bi-shield-check"></i>Pembayaran aman</span>
            <span><i class="bi bi-shop"></i>Ambil di toko</span>
            <span><i class="bi bi-book"></i>Koleksi lengkap</span>
        </div>
    </section>
</div>
@endsection
@push('scripts')
    @include('partials.auth-style')
@endpush
