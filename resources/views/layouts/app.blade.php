<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') | TB. Nusantara Ilmu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    <style>
        
        :root {
            --pp-forest:#1f3a2c; --pp-forest-2:#2d4d3b; --pp-forest-3:#16291f;
            --pp-cream:#faf6ee; --pp-paper:#fffdf8; --pp-sand:#f1e8d8; --pp-line:#e8dfcd;
            --pp-gold:#b8935a; --pp-gold-d:#9c7a45; --pp-terra:#b4532f;
            --pp-ink:#2a2620; --pp-muted:#7a7266;
            --pp-serif:'Playfair Display', Georgia, 'Times New Roman', serif;

            --bs-body-font-family:'DM Sans', system-ui, -apple-system, 'Segoe UI', sans-serif;
            --bs-body-bg:var(--pp-cream); --bs-body-color:var(--pp-ink);
            --bs-body-bg-rgb:250,246,238; --bs-body-color-rgb:42,38,32;
            --bs-secondary-color:var(--pp-muted); --bs-border-color:var(--pp-line);
            --bs-link-color:var(--pp-forest); --bs-link-color-rgb:31,58,44;
            --bs-link-hover-color:var(--pp-gold-d); --bs-link-hover-color-rgb:156,122,69;
            --bs-primary:#1f3a2c; --bs-primary-rgb:31,58,44;
            --bs-success:#3f6b4f; --bs-success-rgb:63,107,79;
            --bs-warning:#c9a15d; --bs-warning-rgb:201,161,93;
            --bs-danger:#b4532f; --bs-danger-rgb:180,83,47;
            --bs-info:#4f7a8a; --bs-info-rgb:79,122,138;
            --bs-border-radius:.75rem; --bs-border-radius-sm:.5rem; --bs-border-radius-lg:1rem;
        }
        body { background:var(--pp-cream); color:var(--pp-ink); -webkit-font-smoothing:antialiased; }
        h1,h2,h3,h4,h5,.pp-serif { font-family:var(--pp-serif); font-weight:600; letter-spacing:-.01em; color:var(--pp-forest); }
        h6 { font-weight:700; color:var(--pp-forest); }
        a { text-underline-offset:3px; }
        .text-muted { color:var(--pp-muted) !important; }
        .text-primary { color:var(--pp-forest) !important; }
        .bg-primary { background-color:var(--pp-forest) !important; }
        main.container { padding-top:1.75rem; }

        .pp-topbar { background:var(--pp-forest-3); color:#e9e0cc; font-size:.78rem; letter-spacing:.03em; }
        .pp-topbar .container { display:flex; justify-content:space-between; gap:1rem; padding-top:.45rem; padding-bottom:.45rem; }
        .pp-topbar i { color:var(--pp-gold); margin-right:.35rem; }
        .pp-nav { background:rgba(255,253,248,.92); backdrop-filter:blur(8px); border-bottom:1px solid var(--pp-line); padding:.7rem 0; position:sticky; top:0; z-index:1030; }
        .pp-brand { display:flex; align-items:center; gap:.65rem; text-decoration:none !important; }
        .pp-brand-mark { width:38px; height:38px; border-radius:10px; background:var(--pp-forest); color:var(--pp-gold); display:grid; place-items:center; font-size:1.2rem; }
        .pp-brand-name { font-family:var(--pp-serif); font-weight:700; font-size:1.2rem; color:var(--pp-forest); line-height:1.05; display:block; }
        .pp-brand-sub { font-size:.6rem; letter-spacing:.22em; color:var(--pp-gold-d); text-transform:uppercase; display:block; margin-top:2px; }
        .pp-nav .nav-link { font-size:.82rem; font-weight:600; letter-spacing:.06em; text-transform:uppercase; color:var(--pp-ink); padding:.5rem .85rem !important; position:relative; }
        .pp-nav .nav-link::after { content:''; position:absolute; left:.85rem; right:.85rem; bottom:.15rem; height:2px; background:var(--pp-gold); transform:scaleX(0); transform-origin:left; transition:transform .25s; }
        .pp-nav .nav-link:hover, .pp-nav .nav-link:focus { color:var(--pp-forest); }
        .pp-nav .nav-link:hover::after { transform:scaleX(1); }
        .pp-nav .dropdown-toggle::after { display:none; }
        .pp-nav .navbar-toggler { border:1px solid var(--pp-line); padding:.35rem .6rem; }
        @media (min-width:992px) { .pp-nav .container { position:relative; } .pp-nav .pp-nav-center { position:absolute; left:50%; top:50%; transform:translate(-50%,-50%); margin:0 !important; } .pp-nav .navbar-collapse { justify-content:flex-end; } }
        .pp-nav .navbar-toggler:focus { box-shadow:0 0 0 .2rem rgba(31,58,44,.15); }
        .pp-nav .badge.bg-warning { background:var(--pp-forest) !important; color:#fff !important; border-radius:999px; font-size:.68rem; }
        .pp-nav .badge.bg-light { background:var(--pp-sand) !important; color:var(--pp-forest) !important; border-radius:999px; font-weight:600; }
        .pp-nav .btn-warning { background:var(--pp-forest); border-color:var(--pp-forest); color:#fff; border-radius:999px; padding:.4rem 1.1rem; font-weight:600; letter-spacing:.03em; }
        .pp-nav .btn-warning:hover { background:var(--pp-forest-2); border-color:var(--pp-forest-2); }
        .dropdown-menu { border:1px solid var(--pp-line); border-radius:.9rem; box-shadow:0 12px 30px rgba(42,38,32,.12); padding:.4rem; }
        .dropdown-item { border-radius:.55rem; font-size:.9rem; }
        .dropdown-item:hover { background:var(--pp-sand); }
        @media (max-width:991.98px) { .pp-topbar .d-none-sm-only { display:none; } .pp-nav .nav-link::after { display:none; } }

        .card { border:1px solid var(--pp-line); border-radius:1rem; background:var(--pp-paper); box-shadow:0 2px 10px rgba(42,38,32,.04); }
        .card.bg-primary { background:linear-gradient(135deg,var(--pp-forest),var(--pp-forest-2)) !important; border-color:transparent; }
        .card.bg-primary .btn-warning { background:var(--pp-gold); border-color:var(--pp-gold); color:#fff; border-radius:999px; }
        .bg-white { background:var(--pp-paper) !important; }
        .rounded.shadow-sm.bg-white { border:1px solid var(--pp-line); }
        .book-cover { aspect-ratio:3/4; object-fit:cover; width:100%; }
        .stat-icon { font-size:1.9rem; opacity:.85; }
        .table { --bs-table-bg:transparent; --bs-table-hover-bg:rgba(184,147,90,.07); --bs-table-border-color:var(--pp-line); }
        .table thead th { background:var(--pp-sand); color:var(--pp-forest); font-size:.72rem; text-transform:uppercase; letter-spacing:.08em; font-weight:700; border-bottom:0; padding-top:.8rem; padding-bottom:.8rem; white-space:nowrap; }
        .card > .table-responsive > .table thead th:first-child, .card > .table-responsive { border-top-left-radius:1rem; border-top-right-radius:1rem; }
        .card > .table-responsive { overflow-x:auto; }
        .table tfoot th { border-top:2px solid var(--pp-line); }
        .form-control, .form-select { border-radius:.7rem; border-color:var(--pp-line); background-color:#fff; padding-top:.55rem; padding-bottom:.55rem; }
        .form-control-sm, .form-select-sm { padding-top:.3rem; padding-bottom:.3rem; border-radius:.55rem; }
        .form-control:focus, .form-select:focus { border-color:var(--pp-gold); box-shadow:0 0 0 .22rem rgba(184,147,90,.2); }
        .form-label { font-weight:600; font-size:.85rem; color:var(--pp-forest); }
        .form-check-input:checked { background-color:var(--pp-forest); border-color:var(--pp-forest); }
        .form-check-input:focus { border-color:var(--pp-gold); box-shadow:0 0 0 .22rem rgba(184,147,90,.2); }
        .list-group-item { background:transparent; border-color:var(--pp-line); }

        .btn { border-radius:.7rem; font-weight:600; letter-spacing:.01em; transition:all .2s; }
        .btn-primary { --bs-btn-bg:var(--pp-forest); --bs-btn-border-color:var(--pp-forest); --bs-btn-hover-bg:var(--pp-forest-2); --bs-btn-hover-border-color:var(--pp-forest-2); --bs-btn-active-bg:var(--pp-forest-3); --bs-btn-active-border-color:var(--pp-forest-3); --bs-btn-disabled-bg:var(--pp-forest); --bs-btn-disabled-border-color:var(--pp-forest); --bs-btn-focus-shadow-rgb:31,58,44; }
        .btn-outline-primary { --bs-btn-color:var(--pp-forest); --bs-btn-border-color:var(--pp-forest); --bs-btn-hover-bg:var(--pp-forest); --bs-btn-hover-border-color:var(--pp-forest); --bs-btn-active-bg:var(--pp-forest); --bs-btn-active-border-color:var(--pp-forest); --bs-btn-focus-shadow-rgb:31,58,44; }
        .btn-success { --bs-btn-bg:var(--pp-gold-d); --bs-btn-border-color:var(--pp-gold-d); --bs-btn-hover-bg:#876838; --bs-btn-hover-border-color:#876838; --bs-btn-active-bg:#7a5d32; --bs-btn-active-border-color:#7a5d32; --bs-btn-focus-shadow-rgb:156,122,69; }
        .btn-warning { --bs-btn-bg:var(--pp-gold); --bs-btn-border-color:var(--pp-gold); --bs-btn-color:#fff; --bs-btn-hover-bg:var(--pp-gold-d); --bs-btn-hover-border-color:var(--pp-gold-d); --bs-btn-hover-color:#fff; --bs-btn-active-bg:var(--pp-gold-d); --bs-btn-active-border-color:var(--pp-gold-d); --bs-btn-active-color:#fff; }
        .btn-danger { --bs-btn-bg:var(--pp-terra); --bs-btn-border-color:var(--pp-terra); --bs-btn-hover-bg:#9a4426; --bs-btn-hover-border-color:#9a4426; --bs-btn-active-bg:#8a3c21; --bs-btn-active-border-color:#8a3c21; }
        .btn-outline-danger { --bs-btn-color:var(--pp-terra); --bs-btn-border-color:var(--pp-terra); --bs-btn-hover-bg:var(--pp-terra); --bs-btn-hover-border-color:var(--pp-terra); --bs-btn-active-bg:var(--pp-terra); --bs-btn-active-border-color:var(--pp-terra); }
        .btn-light { --bs-btn-bg:var(--pp-sand); --bs-btn-border-color:var(--pp-sand); --bs-btn-hover-bg:#e8dcc5; --bs-btn-hover-border-color:#e8dcc5; --bs-btn-color:var(--pp-forest); }
        .btn-outline-secondary { --bs-btn-color:var(--pp-ink); --bs-btn-border-color:#cfc4ae; --bs-btn-hover-bg:var(--pp-sand); --bs-btn-hover-border-color:#cfc4ae; --bs-btn-hover-color:var(--pp-forest); --bs-btn-active-bg:var(--pp-sand); --bs-btn-active-color:var(--pp-forest); --bs-btn-active-border-color:#cfc4ae; }
        .btn-check:checked + .btn-outline-primary { color:#fff; }
        .btn-pp-pill { border-radius:999px; padding:.7rem 1.6rem; }

        .badge { font-weight:600; letter-spacing:.03em; border-radius:999px; padding:.4em .75em; }
        .badge.bg-light { background:var(--pp-sand) !important; color:var(--pp-forest) !important; }
        .alert { border:0; border-radius:.9rem; border-left:4px solid; }
        .alert-success { background:#e8f1ea; color:#2c4d38; border-color:#3f6b4f; }
        .alert-danger { background:#f8e7df; color:#7a3419; border-color:var(--pp-terra); }
        .alert-info { background:#e6eff2; color:#2f5663; border-color:#4f7a8a; }
        .alert-warning { background:#f7eedb; color:#7a5d27; border-color:var(--pp-gold); }
        .page-link { color:var(--pp-forest); border-color:var(--pp-line); }
        .page-item.active .page-link { background:var(--pp-forest); border-color:var(--pp-forest); color:#fff; }
        .page-link:hover { background:var(--pp-sand); color:var(--pp-forest); }
        .pagination { gap:.25rem; flex-wrap:wrap; } .page-item .page-link { border-radius:.6rem !important; }

        .pp-eyebrow { font-size:.72rem; font-weight:700; letter-spacing:.2em; text-transform:uppercase; color:var(--pp-gold-d); }
        .pp-section-title { font-size:1.75rem; margin:.15rem 0 0; }
        .pp-hero { position:relative; overflow:hidden; border-radius:1.5rem; padding:3.5rem 3rem 5.2rem;
            background:radial-gradient(900px 400px at 85% 20%, rgba(184,147,90,.28), transparent 60%), linear-gradient(120deg,#fbf3e3 0%, #f3e6cc 55%, #ead9b7 100%);
            border:1px solid var(--pp-line); }
        .pp-hero h1 { font-size:clamp(2.1rem,4.6vw,3.5rem); line-height:1.08; margin:.7rem 0 1rem; }
        .pp-hero p.lead { font-size:1.05rem; color:#5d5548; max-width:30rem; }
        .pp-hero .btn-pp-dark { background:var(--pp-forest); color:#fff; border:1px solid var(--pp-forest); }
        .pp-hero .btn-pp-dark:hover { background:var(--pp-forest-2); }
        .pp-hero .btn-pp-ghost { background:rgba(255,253,248,.7); color:var(--pp-forest); border:1px solid var(--pp-forest); }
        .pp-hero .btn-pp-ghost:hover { background:var(--pp-forest); color:#fff; }
        .pp-hero-stack { position:relative; height:340px; }
        .pp-hero-stack img { position:absolute; width:46%; aspect-ratio:3/4; object-fit:cover; border-radius:.45rem; box-shadow:0 22px 40px -12px rgba(31,58,44,.45), 0 4px 10px rgba(0,0,0,.12); background:#fff; }
        .pp-hero-stack img:nth-child(1) { left:2%; top:14%; transform:rotate(-7deg); }
        .pp-hero-stack img:nth-child(2) { left:27%; top:0; transform:rotate(1deg); z-index:2; width:50%; }
        .pp-hero-stack img:nth-child(3) { right:0; top:20%; transform:rotate(8deg); }
        .pp-hero-seal { position:absolute; right:3%; bottom:-4%; z-index:3; width:104px; height:104px; border-radius:50%; background:var(--pp-forest); color:#f3e6cc; display:grid; place-items:center; text-align:center; font-family:var(--pp-serif); font-size:.95rem; line-height:1.15; padding:.5rem; box-shadow:0 10px 24px rgba(31,58,44,.35); }
        .pp-hero-seal small { display:block; font-family:var(--bs-body-font-family); letter-spacing:.12em; font-size:.55rem; text-transform:uppercase; color:var(--pp-gold); margin-top:.15rem; }
        .pp-hero-deco { position:absolute; inset:auto auto -60px -60px; width:220px; height:220px; border-radius:50%; border:1px solid rgba(184,147,90,.35); }
        .pp-features { margin-top:-1.6rem; position:relative; z-index:5; background:var(--pp-paper); border:1px solid var(--pp-line); border-radius:1.1rem; box-shadow:0 14px 34px -14px rgba(42,38,32,.18); padding:1.1rem 1.4rem; }
        .pp-feature { display:flex; align-items:center; gap:.8rem; }
        .pp-feature i { font-size:1.5rem; color:var(--pp-gold-d); }
        .pp-feature strong { display:block; font-size:.78rem; text-transform:uppercase; letter-spacing:.07em; color:var(--pp-forest); }
        .pp-feature span { font-size:.78rem; color:var(--pp-muted); }
        .pp-cats { display:grid; grid-template-columns:repeat(auto-fit,minmax(125px,1fr)); gap:.9rem; }
        .pp-cat { display:flex; flex-direction:column; align-items:center; gap:.55rem; text-align:center; padding:1.15rem .6rem; border-radius:1.1rem; background:var(--pp-paper); border:1px solid var(--pp-line); text-decoration:none !important; color:var(--pp-forest); font-weight:600; font-size:.9rem; transition:all .25s; }
        .pp-cat i { width:52px; height:52px; border-radius:50%; display:grid; place-items:center; background:var(--pp-sand); color:var(--pp-gold-d); font-size:1.3rem; transition:all .25s; }
        .pp-cat:hover, .pp-cat.active { background:var(--pp-forest); color:#fff; border-color:var(--pp-forest); transform:translateY(-3px); box-shadow:0 14px 24px -14px rgba(31,58,44,.6); }
        .pp-cat:hover i, .pp-cat.active i { background:rgba(255,255,255,.12); color:#e8c98f; }
        .pp-search { background:var(--pp-paper); border:1px solid var(--pp-line); border-radius:1.1rem; padding:.9rem; box-shadow:0 2px 10px rgba(42,38,32,.04); }
        .pp-search .form-control, .pp-search .form-select { background-color:var(--pp-cream); }
        .pp-book { position:relative; height:100%; display:flex; flex-direction:column; background:var(--pp-paper); border:1px solid var(--pp-line); border-radius:1.1rem; padding:.8rem; transition:transform .25s, box-shadow .25s; }
        .pp-book:hover { transform:translateY(-5px); box-shadow:0 22px 34px -20px rgba(31,58,44,.4); }
        .pp-book-cover { position:relative; display:block; border-radius:.7rem; overflow:hidden; background:var(--pp-sand); box-shadow:0 10px 18px -10px rgba(42,38,32,.45); }
        .pp-book-cover img { transition:transform .5s; display:block; }
        .pp-book:hover .pp-book-cover img { transform:scale(1.04); }
        .pp-book-flag { position:absolute; top:.55rem; left:.55rem; background:var(--pp-terra); color:#fff; font-size:.65rem; font-weight:700; letter-spacing:.1em; text-transform:uppercase; padding:.25rem .6rem; border-radius:999px; }
        .pp-book-cat { font-size:.66rem; font-weight:700; letter-spacing:.14em; text-transform:uppercase; color:var(--pp-gold-d); margin-top:.85rem; }
        .pp-book-title { font-family:var(--pp-serif); font-weight:600; font-size:1.02rem; line-height:1.3; color:var(--pp-forest); text-decoration:none; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden; margin:.2rem 0 .1rem; }
        .pp-book-title:hover { color:var(--pp-gold-d); }
        .pp-book-author { font-size:.82rem; color:var(--pp-muted); }
        .pp-book-foot { margin-top:auto; padding-top:.7rem; display:flex; justify-content:space-between; align-items:flex-end; gap:.5rem; border-top:1px dashed var(--pp-line); }
        .pp-book-price { font-family:var(--pp-serif); font-weight:700; font-size:1.08rem; color:var(--pp-forest); }
        .pp-stock { font-size:.72rem; font-weight:600; }
        .pp-stock::before { content:''; display:inline-block; width:7px; height:7px; border-radius:50%; background:currentColor; margin-right:.35rem; }
        .pp-detail-cover { border-radius:.9rem; box-shadow:0 26px 40px -18px rgba(31,58,44,.5); }
        .pp-detail-title { font-size:2.1rem; line-height:1.15; }
        .pp-detail-price { font-family:var(--pp-serif); font-size:2rem; font-weight:700; color:var(--pp-forest); }
        .pp-meta td:first-child { padding-right:1.75rem; }
        .pp-meta td { padding:.4rem 0; border-color:var(--pp-line); font-size:.92rem; }
        .pp-auth .card { border-radius:1.4rem; box-shadow:0 24px 50px -28px rgba(31,58,44,.45); }
        .pp-auth h4 { font-size:1.6rem; }

        .pp-footer { background:var(--pp-forest); color:#d8d2c0; margin-top:3rem; padding:3rem 0 0; }
        .pp-footer h6 { color:#fff; text-transform:uppercase; letter-spacing:.14em; font-size:.74rem; margin-bottom:1rem; }
        .pp-footer a { color:#d8d2c0; text-decoration:none; font-size:.9rem; }
        .pp-footer a:hover { color:var(--pp-gold); }
        .pp-footer ul { list-style:none; padding:0; margin:0; } .pp-footer li { margin-bottom:.5rem; }
        .pp-footer .pp-brand-name { color:#fff; } .pp-footer .pp-brand-mark { background:rgba(255,255,255,.08); }
        .pp-footer-bottom { border-top:1px solid rgba(255,255,255,.12); margin-top:2.2rem; padding:1.1rem 0; font-size:.8rem; color:#a9b3a6; }

        @media (max-width:767.98px) {
            .pp-hero { padding:2.2rem 1.4rem 3.2rem; border-radius:1.2rem; }
            .pp-hero-stack { height:260px; margin-top:1.8rem; }
            .pp-hero-seal { width:84px; height:84px; font-size:.8rem; }
            .pp-features { margin-top:-1rem; }
        }

        .pp-banner { border-radius:1.1rem; overflow:hidden; border:1px solid var(--pp-line); background:var(--pp-sand); }
        .pp-banner img { width:100%; aspect-ratio:3/1; object-fit:cover; display:block; }
        .pp-banner-empty { aspect-ratio:3/1; min-height:150px; display:grid; place-items:center; text-align:center; color:#e9e0cc; padding:1rem;
            background:linear-gradient(135deg,var(--pp-forest),var(--pp-forest-2)); position:relative; }
        .pp-banner-empty::before { content:''; position:absolute; inset:12px; border:1.5px dashed rgba(184,147,90,.7); border-radius:.8rem; }
        .pp-banner-empty strong { font-family:var(--pp-serif); font-size:1.5rem; color:#fff; display:block; }
        .pp-banner-empty small { color:var(--pp-gold); letter-spacing:.08em; }

        .pp-no { position:absolute; top:.5rem; right:.5rem; background:var(--pp-forest); color:#fff; font-weight:700; font-size:.72rem; border-radius:999px; padding:.15rem .6rem; z-index:2; }
        .pp-notif { display:inline-flex; align-items:center; justify-content:center; min-width:1.05rem; height:1.05rem; padding:0 .25rem; margin-left:.3rem; vertical-align:super;
                    border-radius:999px; background:#d92d20; color:#fff; font-size:.62rem; font-weight:700; line-height:1; letter-spacing:0; box-shadow:0 0 0 2px #fff; animation:pp-ping 2s infinite; }
        @keyframes pp-ping { 0% { box-shadow:0 0 0 2px #fff, 0 0 0 2px rgba(217,45,32,.6); } 70%,100% { box-shadow:0 0 0 2px #fff, 0 0 0 8px rgba(217,45,32,0); } }
        .pp-cover-wrap { position:relative; }
        .pp-wish { position:absolute; right:.5rem; bottom:.5rem; z-index:3; width:2.1rem; height:2.1rem; display:flex; align-items:center; justify-content:center;
                   border:0; border-radius:50%; background:rgba(255,255,255,.92); color:#b9b3a6; font-size:1.05rem; line-height:1; cursor:pointer; text-decoration:none;
                   box-shadow:0 2px 8px rgba(0,0,0,.25); transition:transform .15s, color .15s, background .15s; }
        .pp-wish:hover { transform:scale(1.15); color:#e6b422; }
        .pp-wish:active { transform:scale(.9); }
        .pp-wish.is-on { color:#f5b301; background:#fff; }
        .pp-wish.is-on i { animation:pp-pop .3s; }
        @keyframes pp-pop { 50% { transform:scale(1.5) rotate(15deg); } }
        .pp-rank { position:absolute; top:.5rem; left:.5rem; background:var(--pp-gold-d); color:#fff; font-weight:700; font-size:.75rem; border-radius:999px; padding:.15rem .6rem; z-index:2; }

        .pp-chat { position:fixed; right:1.1rem; bottom:1.1rem; z-index:1040; display:flex; flex-direction:column; align-items:flex-end; gap:.7rem; }
        .pp-chat-fab { position:relative; border:0; background:var(--pp-forest); color:#fff; border-radius:999px; padding:.75rem 1.2rem; font-weight:600; box-shadow:0 10px 24px -8px rgba(31,58,44,.6); display:flex; align-items:center; gap:.5rem;
            animation:ppFabIn .6s cubic-bezier(.22,1,.36,1) .4s both;
            transition:transform .35s cubic-bezier(.22,1,.36,1), box-shadow .35s ease, background-color .25s ease; }
        .pp-chat-fab::after { content:""; position:absolute; inset:0; border-radius:inherit; box-shadow:0 0 0 0 rgba(176,141,72,.55); animation:ppFabPulse 2.8s ease-out 1.2s infinite; pointer-events:none; }
        .pp-chat.is-open .pp-chat-fab::after { animation:none; }
        .pp-chat-fab:hover { background:var(--pp-forest-2); transform:translateY(-3px); box-shadow:0 16px 30px -10px rgba(31,58,44,.7); }
        .pp-chat-fab:active { transform:translateY(-1px) scale(.97); }
        .pp-chat-fab i { color:var(--pp-gold); font-size:1.15rem; display:inline-block; transition:transform .45s cubic-bezier(.34,1.56,.64,1); }
        .pp-chat-fab:hover i { transform:rotate(-12deg) scale(1.15); }
        .pp-chat.is-open .pp-chat-fab i { transform:rotate(360deg) scale(1.05); }
        .pp-chat-panel { width:min(340px, calc(100vw - 2.2rem)); background:var(--pp-paper); border:1px solid var(--pp-line); border-radius:1rem; overflow:hidden; box-shadow:0 18px 40px -12px rgba(42,38,32,.35);
            transform-origin:bottom right; opacity:0; transform:translateY(16px) scale(.92); visibility:hidden; pointer-events:none;
            transition:opacity .28s ease, transform .4s cubic-bezier(.22,1,.36,1), visibility 0s linear .4s; }
        .pp-chat-panel.is-open { opacity:1; transform:none; visibility:visible; pointer-events:auto; transition:opacity .28s ease, transform .45s cubic-bezier(.34,1.3,.64,1), visibility 0s; }
        .pp-chat-panel[hidden] { display:none; }
        .pp-chat-panel .pp-chat-body > * { opacity:0; transform:translateY(10px); transition:opacity .35s ease, transform .45s cubic-bezier(.22,1,.36,1); }
        .pp-chat-panel.is-open .pp-chat-body > * { opacity:1; transform:none; }
        .pp-chat-panel.is-open .pp-chat-body > :nth-child(1) { transition-delay:.12s; }
        .pp-chat-panel.is-open .pp-chat-body > :nth-child(2) { transition-delay:.2s; }
        .pp-chat-panel.is-open .pp-chat-body > :nth-child(3) { transition-delay:.28s; }
        .pp-chat-panel.is-open .pp-chat-body > :nth-child(4) { transition-delay:.36s; }
        @keyframes ppFabIn { from { opacity:0; transform:translateY(20px) scale(.9); } to { opacity:1; transform:none; } }
        @keyframes ppFabPulse { 0% { box-shadow:0 0 0 0 rgba(176,141,72,.5); } 70%,100% { box-shadow:0 0 0 16px rgba(176,141,72,0); } }
        @media (prefers-reduced-motion: reduce) {
            .pp-chat-fab, .pp-chat-fab::after, .pp-chat-fab i, .pp-chat-panel, .pp-chat-panel .pp-chat-body > * { animation:none !important; transition-duration:.01ms !important; transition-delay:0s !important; }
        }
        .pp-chat-head { background:var(--pp-forest); color:#fff; padding:.9rem 1rem; display:flex; justify-content:space-between; align-items:flex-start; }
        .pp-chat-head strong { font-family:var(--pp-serif); font-size:1.1rem; display:block; }
        .pp-chat-head small { color:#cfd8cb; }
        .pp-dot { display:inline-block; width:8px; height:8px; border-radius:50%; background:#c0b9a8; margin-right:.4rem; }
        .pp-dot.on { background:#4ade80; }
        .pp-chat-body { padding:1rem; }
        .pp-bubble { background:var(--pp-sand); border-radius:.2rem 1rem 1rem 1rem; padding:.7rem .9rem; font-size:.9rem; margin-bottom:.9rem; }
        .pp-chat-hours { border:1px solid var(--pp-line); border-radius:.7rem; padding:.7rem .85rem; font-size:.82rem; margin-bottom:.8rem; }
        .pp-chat-title { font-weight:700; color:var(--pp-forest); margin-bottom:.3rem; }
        .pp-chat-btn { background:#25d366; color:#fff; font-weight:700; border-radius:999px; padding:.6rem 1rem; }
        .pp-chat-btn:hover { background:#1eb757; color:#fff; }
        @media (max-width:575px) { .pp-chat-fab span { display:none; } .pp-chat-fab { padding:.85rem; } }
    
/* ===== Animasi ===== */
@keyframes pp-rise { from { opacity:0; translate:0 22px; } to { opacity:1; translate:0 0; } }
@keyframes pp-fade { from { opacity:0; } to { opacity:1; } }
@keyframes pp-pop-in { from { opacity:0; translate:0 26px; scale:.9; } to { opacity:1; translate:0 0; scale:1; } }
@keyframes pp-float { 0%,100% { translate:0 0; } 50% { translate:0 -8px; } }
@keyframes pp-spin-slow { to { rotate:360deg; } }
/* perpindahan halaman */
main.container { animation:pp-rise .5s cubic-bezier(.2,.7,.2,1) both; }
body { transition:opacity .18s ease; }
body.pp-leaving { opacity:0; }
/* hero katalog */
.pp-hero .pp-eyebrow, .pp-hero h1, .pp-hero p.lead, .pp-hero .d-flex, .pp-hero .small.text-muted { animation:pp-rise .7s cubic-bezier(.2,.7,.2,1) both; }
.pp-hero .pp-eyebrow { animation-delay:.05s; } .pp-hero h1 { animation-delay:.15s; } .pp-hero p.lead { animation-delay:.25s; }
.pp-hero .d-flex { animation-delay:.35s; } .pp-hero .small.text-muted { animation-delay:.45s; }
.pp-hero-stack img { animation:pp-pop-in .8s cubic-bezier(.2,.7,.2,1) both; transition:transform .4s cubic-bezier(.2,.8,.2,1), box-shadow .4s, filter .4s; }
.pp-hero-stack img:nth-child(1) { animation-delay:.3s; } .pp-hero-stack img:nth-child(2) { animation-delay:.45s; } .pp-hero-stack img:nth-child(3) { animation-delay:.6s; }
/* buku yang ditunjuk mouse maju ke depan, yang lain sedikit mundur */
.pp-hero-stack img { cursor:pointer; }
.pp-hero-stack img:nth-child(n):hover { transform:rotate(0deg) translateY(-18px) scale(1.12); z-index:5;
    box-shadow:0 34px 56px -12px rgba(31,58,44,.55), 0 8px 16px rgba(0,0,0,.18); }
.pp-hero-stack:has(img:hover) img:not(:hover) { filter:brightness(.82) saturate(.9); }
.pp-hero-seal { animation:pp-float 4s ease-in-out infinite; }
.pp-hero-deco { animation:pp-spin-slow 40s linear infinite; }
/* muncul saat di-scroll (hanya aktif jika JS jalan) */
.js .pp-reveal { opacity:0; translate:0 26px; transition:opacity .6s ease, translate .6s cubic-bezier(.2,.7,.2,1); transition-delay:var(--d,0ms); }
.js .pp-reveal.is-in { opacity:1; translate:0 0; }
/* kartu buku */
.pp-book { will-change:transform; }
.pp-book:hover { transform:translateY(-8px) scale(1.015); }
.pp-book:active { transform:translateY(-3px) scale(.99); }
.pp-book-cover::after { content:''; position:absolute; inset:0; background:linear-gradient(115deg, transparent 35%, rgba(255,255,255,.35) 50%, transparent 65%); transform:translateX(-120%); transition:transform .7s; pointer-events:none; }
.pp-book:hover .pp-book-cover::after { transform:translateX(120%); }
.pp-book-title { transition:color .2s; } .pp-book:hover .pp-book-title { color:var(--pp-gold-d); }
/* navbar & tombol */
.pp-nav-center .nav-link { position:relative; }
.pp-nav-center .nav-link::after { content:''; position:absolute; left:.5rem; right:.5rem; bottom:.2rem; height:2px; background:var(--pp-gold); transform:scaleX(0); transform-origin:left; transition:transform .25s; }
.pp-nav-center .nav-link:hover::after { transform:scaleX(1); }
.btn { transition:transform .15s, box-shadow .2s, background-color .2s, color .2s, border-color .2s; }
.btn:hover { transform:translateY(-2px); } .btn:active { transform:translateY(0) scale(.97); }
.pp-feature { transition:transform .25s; } .pp-feature:hover { transform:translateX(4px); } .pp-feature i { transition:transform .3s; } .pp-feature:hover i { transform:scale(1.2) rotate(-6deg); }
@media (prefers-reduced-motion: reduce) {
    *, *::before, *::after { animation:none !important; transition:none !important; }
    .js .pp-reveal { opacity:1; translate:none; }
}

        /* ===== Desain Katalog ===== */
        html { scroll-behavior:smooth; }
        /* hero: pola titik halus + gelembung warna yang melayang */
        .pp-hero::before { content:''; position:absolute; inset:0; background-image:radial-gradient(rgba(156,122,69,.16) 1px, transparent 1.2px); background-size:22px 22px; mask-image:linear-gradient(120deg, #000 0%, transparent 65%); -webkit-mask-image:linear-gradient(120deg, #000 0%, transparent 65%); pointer-events:none; }
        .pp-hero::after { content:''; position:absolute; width:320px; height:320px; right:-90px; top:-110px; border-radius:50%; background:radial-gradient(circle, rgba(184,147,90,.32), transparent 68%); animation:pp-drift 9s ease-in-out infinite alternate; pointer-events:none; }
        @keyframes pp-drift { to { translate:-50px 40px; scale:1.18; } }
        .pp-hero .pp-eyebrow::before { content:''; display:inline-block; width:34px; height:1px; background:var(--pp-gold-d); vertical-align:middle; margin-right:.7rem; }
        .pp-hero h1 { background:linear-gradient(100deg, var(--pp-forest) 55%, var(--pp-gold-d)); -webkit-background-clip:text; background-clip:text; -webkit-text-fill-color:transparent; }
        /* judul seksi: ornamen garis emas */
        .pp-section-title { position:relative; padding-bottom:.7rem; }
        .pp-section-title::after { content:''; position:absolute; left:0; bottom:0; width:56px; height:3px; border-radius:3px; background:linear-gradient(90deg, var(--pp-gold-d), var(--pp-gold)); transition:width .5s cubic-bezier(.2,.8,.2,1); }
        section:hover > .pp-section-title::after, .pp-section-title:hover::after { width:110px; }
        /* pita kategori berjalan */
        .pp-marquee { overflow:hidden; border-block:1px solid var(--pp-line); background:linear-gradient(90deg, var(--pp-sand), var(--pp-paper) 20%, var(--pp-paper) 80%, var(--pp-sand)); padding:.7rem 0; mask-image:linear-gradient(90deg, transparent, #000 8%, #000 92%, transparent); -webkit-mask-image:linear-gradient(90deg, transparent, #000 8%, #000 92%, transparent); }
        .pp-marquee-track { display:flex; align-items:center; gap:1.6rem; width:max-content; animation:pp-marquee 38s linear infinite; font-family:var(--pp-serif); font-style:italic; font-size:1.05rem; color:var(--pp-forest); white-space:nowrap; }
        .pp-marquee:hover .pp-marquee-track { animation-play-state:paused; }
        .pp-marquee i { color:var(--pp-gold); font-size:.5rem; }
        @keyframes pp-marquee { to { transform:translateX(-50%); } }
        /* kartu kategori */
        .pp-cat { position:relative; overflow:hidden; transition:transform .3s cubic-bezier(.2,.8,.2,1), box-shadow .3s, background .3s, color .3s; }
        .pp-cat i { transition:transform .4s cubic-bezier(.2,.8,.2,1), background .3s, color .3s; }
        .pp-cat:hover i { transform:rotate(-8deg) scale(1.12); }
        .pp-cat::after { content:''; position:absolute; inset:auto 0 0 0; height:3px; background:var(--pp-gold); transform:scaleX(0); transition:transform .35s; }
        .pp-cat:hover::after, .pp-cat.active::after { transform:scaleX(1); }
        /* buku terlaris: pita latar */
        .pp-band { position:relative; padding:2rem 1.6rem 1.8rem; border-radius:1.5rem; background:linear-gradient(135deg, #f6ecd6, #efe0bd 60%, #e8d6ae); border:1px solid #e3d3ae; overflow:hidden; }
        .pp-band::before { content:'\201C'; position:absolute; right:1.4rem; top:-1.2rem; font-family:var(--pp-serif); font-size:11rem; line-height:1; color:rgba(156,122,69,.14); pointer-events:none; }
        .pp-band .pp-book { background:#fffdf8; }
        .pp-rank { background:linear-gradient(135deg, #c9a465, var(--pp-gold-d)); box-shadow:0 4px 10px rgba(156,122,69,.45); }
        /* sampul seperti buku: punggung buku & kilau tepi */
        .pp-book-cover::before { content:''; position:absolute; left:0; top:0; bottom:0; width:9px; z-index:2; pointer-events:none; background:linear-gradient(90deg, rgba(0,0,0,.28), rgba(255,255,255,.18) 40%, transparent); }
        .pp-book { overflow:visible; }
        .pp-book-price { position:relative; }
        .pp-book-price::after { content:''; position:absolute; left:0; right:0; bottom:-2px; height:2px; background:var(--pp-gold); transform:scaleX(0); transform-origin:left; transition:transform .35s; }
        .pp-book:hover .pp-book-price::after { transform:scaleX(1); }
        .pp-stock-low { color:var(--pp-terra); }
        .pp-stock-low::before { animation:pp-blink 1.4s ease-in-out infinite; }
        @keyframes pp-blink { 50% { opacity:.25; scale:1.5; } }
        /* pencarian: sorotan saat fokus */
        .pp-search { transition:box-shadow .3s, border-color .3s; }
        .pp-search:focus-within { border-color:var(--pp-gold); box-shadow:0 0 0 4px rgba(184,147,90,.18), 0 10px 26px -14px rgba(31,58,44,.3); }
        @media (prefers-reduced-motion: reduce) { html { scroll-behavior:auto; } }
    </style>
</head>
<body>
@php($u = auth()->user())
<nav class="navbar navbar-expand-lg navbar-light pp-nav">
    <div class="container">
        <a class="navbar-brand pp-brand m-0" href="{{ route('catalog.index') }}">
            <span class="pp-brand-mark"><i class="bi bi-book-half"></i></span>
            <span><span class="pp-brand-name">TB. Nusantara Ilmu</span><span class="pp-brand-sub">Toko Buku</span></span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav pp-nav-center mt-3 mt-lg-0">
                @if($u?->isAdmin())
                    <li class="nav-item"><a class="nav-link" href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('admin.books.index') }}">Produk @include('partials.nav-badge', ['n' => $navBadges['produk']])</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('admin.categories.index') }}">Kategori</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('admin.users.index') }}">User</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('admin.reports.index') }}">Laporan</a></li>
                @endif
                @if($u?->isKasir())
                    <li class="nav-item"><a class="nav-link" href="{{ route('kasir.pos') }}">Transaksi</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('kasir.orders') }}">Pesanan Online @include('partials.nav-badge', ['n' => $navBadges['pesanan']])</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('kasir.dashboard') }}">Dashboard</a></li>
                @endif
                @if($u?->isPembeli())
                    <li class="nav-item"><a class="nav-link" href="{{ route('catalog.index') }}">Katalog</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('pembeli.dashboard') }}">Dashboard @include('partials.nav-badge', ['n' => $navBadges['dashboard']])</a></li>
                @endif
                @guest
                    <li class="nav-item"><a class="nav-link" href="{{ route('catalog.index') }}">Katalog</a></li>
                @endguest
            </ul>
            <ul class="navbar-nav align-items-lg-center mb-2 mb-lg-0">
                @if($u?->isPembeli())
                    <li class="nav-item"><a class="nav-link" href="{{ route('cart.index') }}">
                        <i class="bi bi-cart3"></i> Keranjang
                        <span class="badge bg-warning text-dark">{{ (new \App\Services\CartService('pembeli'))->count() }}</span></a></li>
                @endif
                @auth
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown"><i class="bi bi-person-circle"></i> {{ $u->name }}
                            <span class="badge bg-light text-primary">{{ ucfirst($u->role) }}</span></a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ route('profile.edit') }}">Profil Saya</a></li>
                            @if($u->isPembeli())
                                <li><a class="dropdown-item" href="{{ route('wishlist.index') }}">Wishlist</a></li>
                            @endif
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">@csrf
                                    <button class="dropdown-item text-danger">Keluar</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @else
                    <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Masuk</a></li>
                    <li class="nav-item"><a class="btn btn-warning btn-sm ms-lg-2 mt-2 mt-lg-0" href="{{ route('register') }}">Daftar</a></li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

<main class="container pb-5">
    @include('partials.flash')
    @yield('content')
</main>

<footer class="pp-footer">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-5">
                <a class="pp-brand mb-3" href="{{ route('catalog.index') }}">
                    <span class="pp-brand-mark"><i class="bi bi-book-half"></i></span>
                    <span><span class="pp-brand-name">TB. Nusantara Ilmu</span><span class="pp-brand-sub">Toko Buku</span></span>
                </a>
                <p class="small mt-3 mb-0" style="max-width:24rem;color:#b9c2b6">Kami percaya buku punya kekuatan untuk mengubah hidup. Temukan bacaan favoritmu, dari cerita yang menghangatkan sampai ilmu yang membuka wawasan.</p>
            </div>
            <div class="col-6 col-lg-3 offset-lg-1">
                <h6>Jelajahi</h6>
                <ul>
                    <li><a href="{{ route('catalog.index') }}">Katalog Buku</a></li>
                    <li><a href="https://maps.app.goo.gl/aS5Vuux5ib92JKfQ7?g_st=ic" target="_blank" rel="noopener">Lokasi Kami</a></li>
                    @guest
                        <li><a href="{{ route('login') }}">Masuk</a></li>
                        <li><a href="{{ route('register') }}">Daftar</a></li>
                        <li><a href="#" data-chat-toggle>Hubungi Kami</a></li>
                    @else
                        <li><a href="{{ $u->isPembeli() ? route('pembeli.dashboard') : route('dashboard') }}">Dashboard</a></li>
                        @if(! $u->isStaff())<li><a href="#" data-chat-toggle>Hubungi Kami</a></li>@endif
                        <li><a href="{{ route('profile.edit') }}">Profil Saya</a></li>
                    @endguest
                </ul>
            </div>
            <div class="col-6 col-lg-3">
                <h6>Layanan</h6>
                <ul>
                    <li><span class="small"><i class="bi bi-shop me-2" style="color:var(--pp-gold)"></i>Ambil pesanan di toko</span></li>
                    <li><span class="small"><i class="bi bi-credit-card me-2" style="color:var(--pp-gold)"></i>Pembayaran aman</span></li>
                    <li><span class="small"><i class="bi bi-book me-2" style="color:var(--pp-gold)"></i>Koleksi buku lengkap</span></li>
                </ul>
            </div>
        </div>
        <div class="pp-footer-bottom d-flex flex-wrap justify-content-between gap-2">
            <span>&copy; {{ date('Y') }} TB. Nusantara Ilmu</span>
        </div>
    </div>
</footer>

@if(! $u?->isStaff())@include('partials.contact')@endif
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
(function () {
    var root = document.documentElement;
    root.classList.add('js');

    // Muncul bertahap saat di-scroll
    var targets = Array.prototype.slice.call(document.querySelectorAll('.pp-features .col-6, .pp-section-title, .pp-eyebrow, .pp-search, .pagination'));
    // kartu buku: yang dianimasikan kolom pembungkusnya, supaya efek hover kartu tidak terganggu
    document.querySelectorAll('.pp-book').forEach(function (b) { if (b.parentElement) targets.push(b.parentElement); });
    targets.forEach(function (el) {
        if (el.closest('.pp-hero')) return;
        el.classList.add('pp-reveal');
        var siblings = el.parentElement ? Array.prototype.indexOf.call(el.parentElement.children, el) : 0;
        el.style.setProperty('--d', Math.min(siblings % 4, 3) * 80 + 'ms');
    });
    if ('IntersectionObserver' in window) {
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (e) { if (e.isIntersecting) { e.target.classList.add('is-in'); io.unobserve(e.target); } });
        }, { threshold: .08, rootMargin: '0px 0px -30px 0px' });
        document.querySelectorAll('.pp-reveal').forEach(function (el) { io.observe(el); });
    } else {
        document.querySelectorAll('.pp-reveal').forEach(function (el) { el.classList.add('is-in'); });
    }

    // Transisi keluar halaman saat klik link internal
    document.addEventListener('click', function (e) {
        var a = e.target.closest('a[href]');
        if (!a || e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
        if (a.target && a.target !== '_self') return;
        if (a.hasAttribute('download') || a.hasAttribute('data-bs-toggle') || a.hasAttribute('data-chat-toggle')) return;
        var url;
        try { url = new URL(a.href, location.href); } catch (_) { return; }
        if (url.origin !== location.origin || !/^https?:$/.test(url.protocol)) return;
        if (url.pathname === location.pathname && url.search === location.search) return; // anchor / halaman sama
        e.preventDefault();
        document.body.classList.add('pp-leaving');
        setTimeout(function () { location.href = a.href; }, 170);
    });
    window.addEventListener('pageshow', function () { document.body.classList.remove('pp-leaving'); });

    // Angka naik perlahan (hitung mundur ke angka sebenarnya)
    document.querySelectorAll('.pp-count').forEach(function (el) {
        var to = parseInt(el.dataset.to, 10) || 0;
        if (to < 2 || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
        var start = null, dur = 1200;
        el.textContent = '0';
        function tick(t) {
            if (start === null) start = t;
            var p = Math.min((t - start) / dur, 1);
            el.textContent = Math.round(to * (1 - Math.pow(1 - p, 3)));
            if (p < 1) requestAnimationFrame(tick);
        }
        setTimeout(function () { requestAnimationFrame(tick); }, 500);
    });
})();</script>
@stack('scripts')
</body>
</html>