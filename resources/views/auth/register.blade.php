@extends('layouts.app')
@section('title', 'Daftar')
@section('content')
<div class="pp-auth2">
    <aside class="pp-auth2-side">
        <a href="{{ route('catalog.index') }}" class="pp-auth2-brand">
            <img src="{{ asset('logo.png') }}" alt="Logo">
            <span><b>TB. Nusantara Ilmu</b><small>Toko Buku</small></span>
        </a>
        <div>
            <div class="pp-auth2-eyebrow">Gabung bersama kami</div>
            <h2>Temukan buku yang <em>menumbuhkanmu</em>.</h2>
            <p>Daftar gratis dalam hitungan detik dan nikmati kemudahan berbelanja buku dari TB. Nusantara Ilmu.</p>
        </div>
        <ul class="pp-auth2-perks">
            <li><i class="bi bi-lightning-charge"></i> Pesan online, ambil langsung di toko</li>
            <li><i class="bi bi-star"></i> Wishlist untuk buku favoritmu</li>
            <li><i class="bi bi-credit-card"></i> Pembayaran praktis &amp; aman</li>
            <li><i class="bi bi-clock-history"></i> Riwayat pesanan tersimpan rapi</li>
        </ul>
    </aside>

    <section class="pp-auth2-main">
        <div class="pp-rise">
            <h1>Buat akun</h1>
            <div class="pp-auth2-sub">Cukup isi data singkat di bawah ini. Gratis, tanpa biaya.</div>
        </div>
        <form method="POST" action="{{ route('register') }}" class="pp-rise">@csrf
            <div class="pp-field">
                <label for="name">Nama lengkap</label>
                <div class="pp-input"><i class="bi bi-person pp-ic"></i>
                    <input id="name" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" placeholder="Nama kamu" required autofocus autocomplete="name"></div>
                @error('name')<div class="pp-err">{{ $message }}</div>@enderror
            </div>
            <div class="row g-3">
                <div class="col-md-6 pp-field mb-0">
                    <label for="email">Email</label>
                    <div class="pp-input"><i class="bi bi-envelope pp-ic"></i>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" placeholder="nama@email.com" required autocomplete="email"></div>
                    @error('email')<div class="pp-err">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6 pp-field mb-0">
                    <label for="phone">No. telepon <span class="text-muted text-lowercase fw-normal">(opsional)</span></label>
                    <div class="pp-input"><i class="bi bi-telephone pp-ic"></i>
                        <input id="phone" name="phone" value="{{ old('phone') }}" class="form-control @error('phone') is-invalid @enderror" placeholder="08xxxxxxxxxx" inputmode="tel" autocomplete="tel"></div>
                    @error('phone')<div class="pp-err">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="row g-3 mt-0">
                <div class="col-md-6 pp-field">
                    <label for="password">Password</label>
                    <div class="pp-input has-eye"><i class="bi bi-lock pp-ic"></i>
                        <input id="password" type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Minimal 6 karakter" required autocomplete="new-password">
                        <button type="button" class="pp-eye" data-eye aria-label="Tampilkan password"><i class="bi bi-eye"></i></button></div>
                    @error('password')<div class="pp-err">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6 pp-field">
                    <label for="password_confirmation">Konfirmasi password</label>
                    <div class="pp-input has-eye"><i class="bi bi-shield-lock pp-ic"></i>
                        <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password" required autocomplete="new-password">
                        <button type="button" class="pp-eye" data-eye aria-label="Tampilkan password"><i class="bi bi-eye"></i></button></div>
                </div>
            </div>
            <button class="pp-auth-btn mt-2">Daftar Sekarang <i class="bi bi-arrow-right"></i></button>
        </form>
        <p class="pp-auth2-alt pp-rise">Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a></p>
        <div class="pp-auth2-trust">
            <span><i class="bi bi-shield-check"></i>Data aman</span>
            <span><i class="bi bi-shop"></i>Ambil di toko</span>
            <span><i class="bi bi-book"></i>Koleksi lengkap</span>
        </div>
    </section>
</div>
@endsection
@push('scripts')
    @include('partials.auth-style')
@endpush
