<?php

namespace App\Http\Controllers;

use App\Models\{Article, Destination, Order, User};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Jika admin
        if ($user->role === 'admin') {
            $ordersPerMonth = Order::selectRaw("
                DATE_FORMAT(booking_date, '%M') as month,
                COUNT(*) as total")
                ->whereYear('booking_date', now()->year)
                ->groupByRaw("DATE_FORMAT(booking_date, '%M')")
                ->orderByRaw("MIN(booking_date)")
                ->get();

            $totalUsers = User::count();
            $usersLastWeek = User::whereBetween('created_at', [now()->subWeek()->startOfWeek(), now()->subWeek()->endOfWeek()])->count();
            $changeUsers = $usersLastWeek > 0 ? number_format((($totalUsers - $usersLastWeek) / $usersLastWeek) * 100, 1) : 0;

            $totalOrders = Order::count();
            $ordersLastMonth = Order::whereMonth('created_at', now()->subMonth()->month)->count();
            $changeOrders = $ordersLastMonth > 0 ? number_format((($totalOrders - $ordersLastMonth) / $ordersLastMonth) * 100, 1) : 0;

            $totalDestinations = Destination::count();
            $destinations3MonthsAgo = Destination::whereBetween('created_at', [now()->subMonths(6), now()->subMonths(3)])->count();
            $changeDestinations = $destinations3MonthsAgo > 0 ? number_format((($totalDestinations - $destinations3MonthsAgo) / $destinations3MonthsAgo) * 100, 1) : 0;

            $totalArticles = Article::count();
            $articlesLastYear = Article::whereYear('created_at', now()->year - 1)->count();
            $changeArticles = $articlesLastYear > 0 ? number_format((($totalArticles - $articlesLastYear) / $articlesLastYear) * 100, 1) : 0;

            return view('components.pages.Dashboard', [
                'title' => 'Beranda',
                'totalUsers' => $totalUsers,
                'totalOrders' => $totalOrders,
                'totalDestinations' => $totalDestinations,
                'totalArticles' => $totalArticles,
                'changeUsers' => $changeUsers,
                'changeOrders' => $changeOrders,
                'changeDestinations' => $changeDestinations,
                'changeArticles' => $changeArticles,
                'months' => $ordersPerMonth->pluck('month'),
                'totals' => $ordersPerMonth->pluck('total'),
            ]);
        }

        // Jika user biasa
        $myOrders = $user->orders()->count(); // Pastikan relasi `orders()` ada di model User
        // $myFavorites = $user->favorites()->count() ?? 0; // Pastikan relasi favorites() juga ada

        // Contoh dummy perubahan
        $changeMyOrders = 8; // Silakan ganti hitungan aktual jika mau

        return view('components.pages.Dashboard', [
            'title' => 'Dashboard Pengguna',
            'myOrders' => $myOrders,
            'changeMyOrders' => $changeMyOrders,
            // 'myFavorites' => $myFavorites,
        ]);
    }
}
