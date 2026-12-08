{{-- Gaya khusus halaman Masuk & Daftar (panel hijau tua). Dipanggil lewat @push('scripts') --}}
<style>
html { scroll-behavior:auto !important; } /* halaman Masuk/Daftar selalu mulai dari atas, tanpa animasi gulir */
.pp-auth2 { display:grid; grid-template-columns:1.05fr 1fr; max-width:1020px; margin:2.2rem auto 1rem; background:var(--pp-paper); border:1px solid var(--pp-line); border-radius:1.8rem; overflow:hidden; box-shadow:0 40px 70px -40px rgba(31,58,44,.55); }
.pp-auth2-side { position:relative; color:#f3ecdc; padding:2.6rem 2.4rem; display:flex; flex-direction:column; justify-content:space-between; gap:2rem; overflow:hidden;
    background:radial-gradient(120% 90% at 0% 0%, #2f5340 0%, transparent 60%), linear-gradient(160deg, var(--pp-forest-2), var(--pp-forest-3)); }
.pp-auth2-side::before { content:''; position:absolute; inset:0; opacity:.14; pointer-events:none;
    background-image:linear-gradient(45deg, transparent 46%, var(--pp-gold) 47%, var(--pp-gold) 53%, transparent 54%), linear-gradient(-45deg, transparent 46%, var(--pp-gold) 47%, var(--pp-gold) 53%, transparent 54%);
    background-size:46px 46px; }
.pp-auth2-side::after { content:''; position:absolute; width:300px; height:300px; right:-110px; bottom:-110px; border:1px solid rgba(184,147,90,.5); border-radius:50%; box-shadow:0 0 0 38px rgba(184,147,90,.07), 0 0 0 78px rgba(184,147,90,.05); pointer-events:none; }
.pp-auth2-side > * { position:relative; z-index:1; }
.pp-auth2-brand { display:flex; align-items:center; gap:.75rem; text-decoration:none; }
.pp-auth2-brand img { height:48px; width:auto; filter:brightness(0) invert(1); opacity:.95; }
.pp-auth2-brand b { font-family:var(--pp-serif); font-size:1.25rem; color:#fff; display:block; line-height:1.05; }
.pp-auth2-brand small { font-size:.6rem; letter-spacing:.22em; text-transform:uppercase; color:var(--pp-gold); }
.pp-auth2-eyebrow { font-size:.72rem; font-weight:700; letter-spacing:.2em; text-transform:uppercase; color:var(--pp-gold); display:flex; align-items:center; gap:.6rem; }
.pp-auth2-eyebrow::before { content:''; width:28px; height:1px; background:var(--pp-gold); }
.pp-auth2-side h2 { font-family:var(--pp-serif); color:#fff; font-size:2.1rem; line-height:1.18; margin:.7rem 0 .8rem; }
.pp-auth2-side h2 em { color:var(--pp-gold); font-style:italic; }
.pp-auth2-side p { color:#cfd8cb; font-size:.95rem; max-width:24rem; margin:0; }
.pp-auth2-perks { list-style:none; margin:0; padding:0; display:grid; gap:.75rem; }
.pp-auth2-perks li { display:flex; align-items:center; gap:.8rem; font-size:.92rem; color:#ece4d1; }
.pp-auth2-perks i { flex:none; width:36px; height:36px; display:grid; place-items:center; border-radius:50%; background:rgba(184,147,90,.18); border:1px solid rgba(184,147,90,.45); color:var(--pp-gold); font-size:1rem; }
.pp-auth2-main { padding:2.6rem 2.6rem 2.2rem; display:flex; flex-direction:column; justify-content:center; }
.pp-auth2-main h1 { font-size:2rem; margin:0 0 .3rem; }
.pp-auth2-sub { color:var(--pp-muted); margin-bottom:1.5rem; }
.pp-field { margin-bottom:1.05rem; }
.pp-field label { font-size:.78rem; font-weight:700; letter-spacing:.06em; text-transform:uppercase; color:var(--pp-forest); margin-bottom:.4rem; display:block; }
.pp-input { position:relative; }
.pp-input > i.pp-ic { position:absolute; left:1rem; top:50%; transform:translateY(-50%); color:var(--pp-gold-d); font-size:1.05rem; pointer-events:none; }
.pp-input .form-control { padding:.78rem 1rem .78rem 2.9rem; border-radius:.9rem; background:#fff; border:1.5px solid var(--pp-line); transition:border-color .2s, box-shadow .2s; }
.pp-input .form-control:focus { border-color:var(--pp-gold); box-shadow:0 0 0 4px rgba(184,147,90,.18); }
.pp-input .form-control.is-invalid { border-color:var(--pp-terra); background-image:none; }
.pp-eye { position:absolute; right:.55rem; top:50%; transform:translateY(-50%); border:0; background:none; color:var(--pp-muted); padding:.4rem .6rem; border-radius:.6rem; }
.pp-eye:hover { color:var(--pp-forest); background:var(--pp-sand); }
.pp-input.has-eye .form-control { padding-right:3rem; }
.pp-err { font-size:.8rem; color:var(--pp-terra); margin-top:.3rem; }
.pp-auth-btn { width:100%; border:0; border-radius:999px; padding:.9rem 1.2rem; font-weight:700; letter-spacing:.04em; color:#fff; display:flex; align-items:center; justify-content:center; gap:.6rem;
    background:linear-gradient(135deg, var(--pp-forest-2), var(--pp-forest)); box-shadow:0 14px 24px -14px rgba(31,58,44,.8); transition:transform .2s, box-shadow .2s; }
.pp-auth-btn:hover { transform:translateY(-2px); box-shadow:0 18px 28px -14px rgba(31,58,44,.9); color:#fff; }
.pp-auth-btn i { transition:transform .2s; } .pp-auth-btn:hover i { transform:translateX(4px); }
.pp-auth2-alt { text-align:center; margin:1.3rem 0 0; font-size:.92rem; color:var(--pp-muted); }
.pp-auth2-alt a { color:var(--pp-forest); font-weight:700; text-decoration:none; border-bottom:2px solid var(--pp-gold); }
.pp-auth2-alt a:hover { color:var(--pp-gold-d); }
.pp-auth2-row { display:flex; justify-content:space-between; align-items:center; margin-bottom:1.2rem; font-size:.9rem; }
.pp-auth2-trust { display:flex; flex-wrap:wrap; gap:.4rem 1.1rem; justify-content:center; margin-top:1.4rem; padding-top:1.1rem; border-top:1px dashed var(--pp-line); font-size:.78rem; color:var(--pp-muted); }
.pp-auth2-trust i { color:var(--pp-gold-d); margin-right:.3rem; }
.pp-auth2 .pp-rise { animation:ppRise .6s both; } .pp-auth2 .pp-rise:nth-child(2){animation-delay:.08s} .pp-auth2 .pp-rise:nth-child(3){animation-delay:.16s}
@keyframes ppRise { from { opacity:0; transform:translateY(14px); } to { opacity:1; transform:none; } }
@media (max-width: 991.98px) {
    .pp-auth2 { grid-template-columns:1fr; margin-top:1rem; }
    .pp-auth2-side { padding:1.6rem 1.5rem; gap:1rem; }
    .pp-auth2-side h2 { font-size:1.5rem; margin:.4rem 0 .3rem; }
    .pp-auth2-side p, .pp-auth2-perks, .pp-auth2-brand { display:none; }
    .pp-auth2-main { padding:1.8rem 1.4rem; }
}
@media (prefers-reduced-motion: reduce) { .pp-auth2 .pp-rise { animation:none; } }
</style>
<script>
(function () {
    try { if ('scrollRestoration' in history) history.scrollRestoration = 'manual'; } catch (e) {}
    function top() { window.scrollTo(0, 0); }
    top();
    window.addEventListener('pageshow', top);
    window.addEventListener('load', function () { top(); setTimeout(top, 0); setTimeout(top, 120); });
})();
document.addEventListener('click', function (e) {
    var b = e.target.closest('[data-eye]'); if (!b) return;
    var i = b.parentElement.querySelector('input'); var show = i.type === 'password';
    i.type = show ? 'text' : 'password';
    b.querySelector('i').className = show ? 'bi bi-eye-slash' : 'bi bi-eye';
});
</script>
