<?php

namespace App\Providers;

use App\Models\Book;
use App\Models\Transaction;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Paginasi memakai tampilan Bootstrap 5 (bawaan Laravel memakai Tailwind sehingga panah SVG-nya membesar tanpa kontrol).
        Paginator::useBootstrapFive();

        // Saat online (production) paksa semua URL memakai HTTPS agar tidak diblokir browser HP sebagai mixed content.
        if (app()->environment('production')) {
            URL::forceScheme('https');
        }

        // Jumlah "interaksi yang belum selesai" untuk titik merah di navbar, sesuai role.
        View::composer('layouts.app', function ($view) {
            $u = Auth::user();
            $badges = ['produk' => 0, 'pesanan' => 0, 'dashboard' => 0];

            if ($u?->isAdmin()) {
                // Admin: buku yang stoknya menipis / habis
                $badges['produk'] = Book::where('stock', '<=', Book::LOW_STOCK)->count();
            } elseif ($u?->isKasir()) {
                // Kasir: pesanan online yang menunggu persetujuan, diproses, atau siap diambil
                $badges['pesanan'] = Transaction::where('channel', 'online')
                    ->whereIn('order_status', ['menunggu_persetujuan', 'diproses', 'siap_diambil'])->count();
            } elseif ($u?->isPembeli()) {
                // Pembeli: pesanan yang perlu dibayar atau sudah siap diambil
                $badges['dashboard'] = Transaction::where('user_id', $u->id)
                    ->whereIn('order_status', ['menunggu_pembayaran', 'siap_diambil'])->count();
            }

            $view->with('navBadges', $badges);
        });

        Blade::directive('rp', function ($expression) {
            return "<?php echo 'Rp ' . number_format((float) ($expression), 0, ',', '.'); ?>";
        });
    }
}