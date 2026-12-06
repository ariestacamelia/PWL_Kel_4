<script>
document.addEventListener('click', function (e) {
    var btn = e.target.closest('button.pp-wish');
    if (!btn || btn.disabled) return;
    e.preventDefault();
    var on = !btn.classList.contains('is-on');
    btn.classList.toggle('is-on', on);          // respons instan
    btn.setAttribute('aria-pressed', on);
    btn.disabled = true;
    fetch(btn.dataset.url, {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'Accept': 'application/json' }
    }).then(function (r) {
        if (!r.ok) throw new Error();
        return r.json();
    }).then(function (d) {
        btn.classList.toggle('is-on', d.wished);
        btn.setAttribute('aria-pressed', d.wished);
        var card = btn.closest('[data-wishlist-card]');
        if (card && !d.wished) {                 // di halaman wishlist: kartu hilang saat bintang dimatikan
            card.remove();
            if (!document.querySelector('[data-wishlist-card]')) location.reload();
        }
    }).catch(function () {
        btn.classList.toggle('is-on', !on);      // gagal: kembalikan
        btn.setAttribute('aria-pressed', !on);
    }).finally(function () { btn.disabled = false; });
});
</script>
