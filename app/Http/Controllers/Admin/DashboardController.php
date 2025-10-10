<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Category;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_orders' => Order::count(),
            'pending_orders' => Order::where('status', 'pending')->count(),
            'total_products' => Product::count(),
            'total_categories' => Category::count(),
            'today_orders' => Order::whereDate('created_at', today())->count(),
            'today_revenue' => Order::whereDate('created_at', today())
                                   ->where('payment_status', 'paid')
                                   ->whereNotIn('status', ['cancelled'])
                                   ->sum('total_amount'),
        ];

        $recentOrders = Order::with('orderItems.product')
            ->latest()
            ->take(5)
            ->get();

        // Weekly Revenue (Last 7 days)
        $weeklyRevenue = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $revenue = Order::whereDate('created_at', $date)
                           ->where('payment_status', 'paid')
                           ->where('status', '!=', 'cancelled')
                           ->sum('total_amount');
            $weeklyRevenue[] = [
                'date' => $date->format('M d'),
                'revenue' => $revenue
            ];
        }

        // Monthly Revenue (Last 12 months)
        $monthlyRevenue = [];
        for ($i = 11; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $revenue = Order::whereYear('created_at', $date->year)
                           ->whereMonth('created_at', $date->month)
                           ->where('payment_status', 'paid')
                           ->where('status', '!=', 'cancelled')
                           ->sum('total_amount');
            $monthlyRevenue[] = [
                'month' => $date->format('M Y'),
                'revenue' => $revenue
            ];
        }

        // Yearly Revenue (Last 5 years)
        $yearlyRevenue = [];
        for ($i = 4; $i >= 0; $i--) {
            $year = Carbon::now()->subYears($i)->year;
            $revenue = Order::whereYear('created_at', $year)
                           ->where('payment_status', 'paid')
                           ->where('status', '!=', 'cancelled')
                           ->sum('total_amount');
            $yearlyRevenue[] = [
                'year' => $year,
                'revenue' => $revenue
            ];
        }

        return view('admin.dashboard', compact('stats', 'recentOrders', 'weeklyRevenue', 'monthlyRevenue', 'yearlyRevenue'));
    }
}