<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index()
    {
        $period = request('period', 'month');
        
        $salesData = $this->getSalesData($period);
        $topProducts = $this->getTopProducts($period);
        $paymentMethods = $this->getPaymentMethodStats($period);
        $profitAnalysis = $this->getProfitAnalysis($period);
        
        return view('admin.reports.index', compact('salesData', 'topProducts', 'paymentMethods', 'profitAnalysis', 'period'));
    }

    private function getSalesData($period)
    {
        $query = Order::where('payment_status', 'paid')
                      ->where('status', '!=', 'cancelled');
        
        switch($period) {
            case 'week':
                $query->where('created_at', '>=', Carbon::now()->subWeek());
                break;
            case 'month':
                $query->where('created_at', '>=', Carbon::now()->subMonth());
                break;
            case 'year':
                $query->where('created_at', '>=', Carbon::now()->subYear());
                break;
        }
        
        return [
            'total_revenue' => $query->sum('total_amount'),
            'total_orders' => $query->count(),
            'avg_order_value' => $query->avg('total_amount'),
            'daily_sales' => $query->selectRaw('DATE(created_at) as date, SUM(total_amount) as revenue, COUNT(*) as orders')
                                  ->groupBy('date')
                                  ->orderBy('date')
                                  ->get()
        ];
    }

    private function getTopProducts($period)
    {
        $query = Order::where('payment_status', 'paid')
                      ->where('status', '!=', 'cancelled');
        
        switch($period) {
            case 'week':
                $query->where('orders.created_at', '>=', Carbon::now()->subWeek());
                break;
            case 'month':
                $query->where('orders.created_at', '>=', Carbon::now()->subMonth());
                break;
            case 'year':
                $query->where('orders.created_at', '>=', Carbon::now()->subYear());
                break;
        }
        
        return $query->join('order_items', 'orders.id', '=', 'order_items.order_id')
                     ->join('products', 'order_items.product_id', '=', 'products.id')
                     ->selectRaw('products.name, SUM(order_items.quantity) as total_sold, SUM(order_items.quantity * order_items.price) as revenue')
                     ->groupBy('products.id', 'products.name')
                     ->orderBy('total_sold', 'desc')
                     ->limit(10)
                     ->get();
    }

    private function getPaymentMethodStats($period)
    {
        $query = Order::where('payment_status', 'paid')
                      ->where('status', '!=', 'cancelled');
        
        switch($period) {
            case 'week':
                $query->where('orders.created_at', '>=', Carbon::now()->subWeek());
                break;
            case 'month':
                $query->where('orders.created_at', '>=', Carbon::now()->subMonth());
                break;
            case 'year':
                $query->where('orders.created_at', '>=', Carbon::now()->subYear());
                break;
        }
        
        return $query->selectRaw('payment_method, payment_sub_method, COUNT(*) as count, SUM(total_amount) as revenue')
                     ->groupBy('payment_method', 'payment_sub_method')
                     ->orderBy('count', 'desc')
                     ->get();
    }

    private function getProfitAnalysis($period)
    {
        $query = Order::where('payment_status', 'paid')
                      ->where('status', '!=', 'cancelled');
        
        switch($period) {
            case 'week':
                $query->where('orders.created_at', '>=', Carbon::now()->subWeek());
                break;
            case 'month':
                $query->where('orders.created_at', '>=', Carbon::now()->subMonth());
                break;
            case 'year':
                $query->where('orders.created_at', '>=', Carbon::now()->subYear());
                break;
        }
        
        $profitData = $query->join('order_items', 'orders.id', '=', 'order_items.order_id')
                           ->join('products', 'order_items.product_id', '=', 'products.id')
                           ->selectRaw('products.name, 
                                      SUM(order_items.quantity) as total_sold,
                                      SUM(order_items.quantity * order_items.price) as total_revenue,
                                      SUM(order_items.quantity * products.cost_price) as total_cost,
                                      SUM(order_items.quantity * (order_items.price - products.cost_price)) as total_profit')
                           ->groupBy('products.id', 'products.name')
                           ->orderBy('total_profit', 'desc')
                           ->get();
        
        return [
            'products' => $profitData,
            'total_revenue' => $profitData->sum('total_revenue'),
            'total_cost' => $profitData->sum('total_cost'),
            'total_profit' => $profitData->sum('total_profit'),
            'profit_margin' => $profitData->sum('total_revenue') > 0 ? 
                              ($profitData->sum('total_profit') / $profitData->sum('total_revenue')) * 100 : 0
        ];
    }
}