<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        return redirect()->route(match ($request->user()->role) {
            'admin' => 'admin.dashboard',
            'kasir' => 'kasir.dashboard',
            default => 'catalog.index',
        });
    }

    public function admin(Request $request)
    {
        $request->validate(['date' => 'nullable|date']);
        $end = $request->filled('date') ? Carbon::parse($request->date)->endOfDay() : now()->endOfDay();
        $chart = Transaction::salesSeries($end->copy()->subDays(13)->startOfDay(), $end);

        return view('dashboard.admin', [
            'totalBooks' => Book::count(),
            'totalCategories' => Category::count(),
            'totalStock' => Book::sum('stock'),
            'totalTransactions' => Transaction::paid()->count(),
            'revenue' => Transaction::paid()->sum('total'),
            'lowStock' => Book::where('stock', '<=', Book::LOW_STOCK)->orderBy('stock')->limit(8)->get(),
            'latest' => $request->filled('date')
                ? Transaction::whereDate('created_at', $request->date)->latest()->paginate(15)->withQueryString()
                : Transaction::latest()->limit(8)->get(),
            'chart' => $chart,
            'chartEnd' => $end,
        ]);
    }

    public function kasir(Request $request)
    {
        $me = $request->user()->id;
        $today = Transaction::paid()->where('cashier_id', $me)->whereDate('paid_at', today());

        return view('dashboard.kasir', [
            'todayCount' => (clone $today)->count(),
            'todayRevenue' => (clone $today)->sum('total'),
            'pendingOrders' => Transaction::paid()->where('channel', 'online')->whereIn('order_status', ['diproses', 'siap_diambil'])->count(),
            'latest' => $request->filled('date')
                ? Transaction::where('cashier_id', $me)->whereDate('created_at', $request->date)->latest()->paginate(15)->withQueryString()
                : Transaction::where('cashier_id', $me)->latest()->limit(8)->get(),
        ]);
    }

    public function pembeli(Request $request)
    {
        $me = $request->user();

        return view('dashboard.pembeli', [
            'orderCount' => $me->transactions()->count(),
            'unpaid' => $me->transactions()->where('payment_status', 'pending')->get(),
            'latest' => $me->transactions()->latest()->limit(5)->get(),
        ]);
    }
}