@extends('layouts.app')
@section('title', 'Katalog Buku')
@section('content')
@php
    $cfgStore = config('store');
    $nowStore = now($cfgStore['timezone']);
    $storeOpen = false;
    foreach ($cfgStore['hours'] as $h) {
        if ($h['open'] && in_array($nowStore->dayOfWeek, $h['days'], true) && $nowStore->format('H:i') >= $h['open'] && $nowStore->format('H:i') < $h['close']) { $storeOpen = true; }
    }
    $bestIds = $bestSellers->pluck('id')->all();
    $newIds = $heroBooks->pluck('id')->all();
@endphp
<section class="pp-hero">
    <div class="pp-hero-deco"></div>
    <span class="pp-float-ico i1" aria-hidden="true"><i class="bi bi-stars"></i></span>
    <span class="pp-float-ico i2" aria-hidden="true"><i class="bi bi-book"></i></span>
    <span class="pp-float-ico i3" aria-hidden="true"><i class="bi bi-feather"></i></span>
    <div class="pp-spot" aria-hidden="true"></div>
    <span class="pp-shape s1" aria-hidden="true"></span>
    <span class="pp-shape s2" aria-hidden="true"></span>
    <div class="row align-items-center g-4 position-relative">
        <div class="col-md-6">
            <div class="pp-eyebrow">Temukan. Baca. Tumbuh.</div>
            <h1>Buku untuk setiap pikiran &amp; momen.</h1>
            <p class="lead mb-4">Bacaan favoritmu berikutnya hanya berjarak satu halaman. Jelajahi koleksi pilihan kami dan pesan dengan mudah.</p>
            <div class="d-flex flex-wrap align-items-center gap-2 pp-hero-actions">
                <a href="#koleksi" class="btn btn-pp-dark btn-pp-pill">Lihat Koleksi <i class="bi bi-arrow-right ms-1"></i></a>
                @if($bestSellers->isNotEmpty())<a href="#terlaris" class="btn btn-pp-ghost btn-pp-pill">Buku Terlaris</a>@endif
                <div class="pp-hero-seal"><div>Koleksi<br>Pilihan<small>Toko Buku</small></div></div>
            </div>
            @if($totalBooks > 0)<div class="mt-4 small text-muted"><i class="bi bi-stars" style="color:var(--pp-gold-d)"></i> <span class="pp-count" data-to="{{ $totalBooks }}">{{ $totalBooks }}</span> judul buku tersedia</div>@endif
            <div class="pp-open-pill {{ $storeOpen ? 'on' : '' }} mt-3"><span class="pp-open-dot"></span>{{ $storeOpen ? 'Toko sedang buka' : 'Toko sedang tutup' }}<small>{{ $storeOpen ? 'Senin - Sabtu, 08.00 - 17.00 WIB' : 'Pesan online tetap bisa, ambil saat buka' }}</small></div>
        </div>
        <div class="col-md-6">
            <div class="pp-hero-stack">
                @foreach($heroBooks as $hb)
                    <a href="{{ route('catalog.show', $hb) }}" class="pp-hero-book" title="{{ $hb->title }}" aria-label="Lihat detail {{ $hb->title }}"><img src="{{ $hb->cover_url }}" alt="{{ $hb->title }}"></a>
                @endforeach
            </div>
        </div>
    </div>
</section>

<div class="pp-features">
    <div class="row g-3">
        <div class="col-12 col-md-4"><div class="pp-feature"><i class="bi bi-shop"></i><div><strong>Ambil di Toko</strong><span>Pesan online, ambil sendiri</span></div></div></div>
        <div class="col-12 col-md-4"><div class="pp-feature"><i class="bi bi-box-seam"></i><div><strong>Stok Terbarui</strong><span>Ketersediaan selalu akurat</span></div></div></div>
        <div class="col-12 col-md-4"><div class="pp-feature"><i class="bi bi-journal-richtext"></i><div><strong>Koleksi Lengkap</strong><span>Beragam kategori pilihan</span></div></div></div>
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
            @include('partials.quick-add', ['book' => $b])
        </div></div>
        @endforeach
    </div>
</section>
@endif

<section id="recentSection" class="mt-5" hidden>
    <div class="d-flex justify-content-between align-items-end flex-wrap gap-2 mb-3">
        <div><div class="pp-eyebrow">Lanjutkan</div><h2 class="pp-section-title mb-0">Terakhir Kamu Lihat</h2></div>
        <button type="button" class="btn btn-sm btn-link text-muted text-decoration-none" id="recentClear"><i class="bi bi-x-circle"></i> Hapus riwayat</button>
    </div>
    <div class="pp-recent" id="recentList"></div>
</section>

<section class="pp-steps mt-5">
    <div class="text-center mb-4"><div class="pp-eyebrow">Mudah &amp; Aman</div><h2 class="pp-section-title d-inline-block">Cara Belanja</h2></div>
    <div class="row g-3 g-lg-4 pp-steps-row">
        <div class="col-md-4"><div class="pp-step"><span class="pp-step-no">1</span><span class="pp-step-ico"><i class="bi bi-search-heart"></i></span><h3>Pilih Buku</h3><p>Cari judul, penulis, atau kode, lalu masukkan buku favoritmu ke keranjang.</p></div></div>
        <div class="col-md-4"><div class="pp-step"><span class="pp-step-no">2</span><span class="pp-step-ico"><i class="bi bi-credit-card-2-front"></i></span><h3>Bayar Online</h3><p>Selesaikan pesanan dan pembayaran dari rumah, kapan saja kamu mau.</p></div></div>
        <div class="col-md-4"><div class="pp-step"><span class="pp-step-no">3</span><span class="pp-step-ico"><i class="bi bi-shop"></i></span><h3>Ambil di Toko</h3><p>Datang ke toko, tunjukkan nota pesananmu, dan bawa pulang bukunya.</p></div></div>
    </div>
</section>

<section class="pp-quote mt-5" aria-label="Kutipan">
    <i class="bi bi-quote pp-quote-mark" aria-hidden="true"></i>
    <div class="pp-eyebrow">Jeda Sejenak</div>
    <div class="pp-quote-stage" id="ppQuoteStage" aria-live="polite">
        <p class="pp-quote-text" id="ppQuoteText">Buku adalah jendela dunia.</p>
        <span class="pp-quote-src" id="ppQuoteSrc">Pepatah</span>
    </div>
    <div class="pp-quote-dots" id="ppQuoteDots"></div>
</section>

<section class="pp-cta mt-5">
    <i class="bi bi-book-half pp-cta-ico" aria-hidden="true"></i>
    <div>
        <div class="pp-eyebrow">Butuh bantuan?</div>
        <h2>Belum menemukan buku yang kamu cari?</h2>
        <p>Tanyakan stok atau judul lain langsung ke tim kami, kami bantu carikan.</p>
    </div>
    <button type="button" class="btn btn-pp-gold btn-pp-pill" data-chat-toggle><i class="bi bi-chat-dots-fill me-2"></i>Hubungi Kami</button>
</section>

<div class="pp-divider" aria-hidden="true"><i class="bi bi-diamond-fill"></i><i class="bi bi-book-half"></i><i class="bi bi-diamond-fill"></i></div>

<section id="koleksi" class="mt-5" style="scroll-margin-top:5rem">
    <div class="text-center mb-4">
        <div class="pp-eyebrow">Katalog</div>
        <h2 class="pp-section-title d-inline-block">Semua Koleksi</h2>
    </div>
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
        @empty
            @if($isSearching)<div class="col-12"><div class="alert alert-info">Buku tidak ditemukan.</div></div>@endif
        @endforelse
    </div>
    <div class="mt-4">{{ $books->links() }}</div>
</section>

@push('scripts')
@include('partials.wishlist-script')
<script>
    // Kutipan berganti otomatis (berhenti saat disorot kursor)
    (function () {
        var data = [
            ['Buku adalah jendela dunia.', 'Pepatah'],
            ['Sedikit demi sedikit, lama-lama menjadi bukit. Halaman demi halaman, lama-lama menjadi pintar.', 'Pepatah'],
            ['Tak kenal maka tak sayang, tak baca maka tak paham.', 'Plesetan pepatah'],
            ['Satu buku baru bisa jadi awal cerita barumu.', 'Kata kami'],
            ['Temukan. Baca. Tumbuh.', 'Semboyan toko']
        ];
        var stage = document.getElementById('ppQuoteStage'), text = document.getElementById('ppQuoteText'),
            src = document.getElementById('ppQuoteSrc'), dots = document.getElementById('ppQuoteDots');
        if (!stage) return;
        var i = 0, timer = null, reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        data.forEach(function (_, n) {
            var b = document.createElement('button'); b.type = 'button'; b.setAttribute('aria-label', 'Kutipan ' + (n + 1));
            b.addEventListener('click', function () { show(n); restart(); }); dots.appendChild(b);
        });
        function paint() { Array.prototype.forEach.call(dots.children, function (d, n) { d.classList.toggle('on', n === i); }); }
        function show(n) {
            stage.classList.add('is-out');
            setTimeout(function () { i = n; text.textContent = data[i][0]; src.textContent = data[i][1]; paint(); stage.classList.remove('is-out'); }, reduce ? 0 : 420);
        }
        function restart() { clearInterval(timer); if (!reduce) timer = setInterval(function () { show((i + 1) % data.length); }, 6500); }
        stage.parentElement.addEventListener('mouseenter', function () { clearInterval(timer); });
        stage.parentElement.addEventListener('mouseleave', restart);
        text.textContent = data[0][0]; src.textContent = data[0][1]; paint(); restart();
    })();

    // Daftar buku yang terakhir dilihat (disimpan di browser pengunjung)
    (function () {
        var sec = document.getElementById('recentSection'), list = document.getElementById('recentList'), clr = document.getElementById('recentClear');
        if (!sec) return;
        var items = [];
        try { items = JSON.parse(localStorage.getItem('pp_recent') || '[]'); } catch (e) {}
        if (!Array.isArray(items)) items = [];
        function okUrl(u) { try { var p = new URL(u, location.href); return (p.protocol === 'http:' || p.protocol === 'https:') ? p.href : null; } catch (e) { return null; } }
        items = items.filter(function (x) { return x && x.title && okUrl(x.url) && okUrl(x.cover); }).slice(0, 8);
        if (!items.length) return;
        items.forEach(function (x) {
            var a = document.createElement('a'); a.className = 'pp-recent-item'; a.href = okUrl(x.url);
            var img = document.createElement('img'); img.src = okUrl(x.cover); img.alt = ''; img.loading = 'lazy';
            var box = document.createElement('div');
            var ti = document.createElement('span'); ti.className = 'pp-recent-title'; ti.textContent = x.title;
            var pr = document.createElement('span'); pr.className = 'pp-recent-price'; pr.textContent = 'Rp ' + Number(x.price || 0).toLocaleString('id-ID');
            box.appendChild(ti); box.appendChild(pr); a.appendChild(img); a.appendChild(box); list.appendChild(a);
        });
        sec.hidden = false;
        clr.addEventListener('click', function () { try { localStorage.removeItem('pp_recent'); } catch (e) {} sec.hidden = true; });
    })();

    // Tombol keranjang cepat: beri umpan balik saat diklik
    document.addEventListener('submit', function (e) {
        var b = e.target.querySelector && e.target.querySelector('.pp-quick-btn');
        if (!b || b.dataset.busy) return;
        b.dataset.busy = '1';
        b.innerHTML = '<span class="spinner-border spinner-border-sm" aria-hidden="true"></span> <span>Menambah...</span>';
        b.classList.add('is-busy');
    });

    // Cahaya mengikuti kursor di hero
    (function () {
        var hero = document.querySelector('.pp-hero'); if (!hero) return;
        var raf = null;
        hero.addEventListener('mousemove', function (e) {
            if (raf) return;
            raf = requestAnimationFrame(function () {
                var r = hero.getBoundingClientRect();
                hero.style.setProperty('--mx', (e.clientX - r.left) + 'px');
                hero.style.setProperty('--my', (e.clientY - r.top) + 'px');
                raf = null;
            });
        });
    })();
</script>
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