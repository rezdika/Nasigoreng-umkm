<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Order;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $query = User::withCount('orders')->with('orders');
        
        // Search filter
        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%')
                  ->orWhere('phone', 'like', '%' . $request->search . '%');
            });
        }
        
        // Order count filter
        if ($request->order_filter == 'active') {
            $query->has('orders');
        } elseif ($request->order_filter == 'inactive') {
            $query->doesntHave('orders');
        } elseif ($request->order_filter == 'repeat') {
            $query->withCount('orders')->having('orders_count', '>', 1);
        }
        
        // Date range filter
        if ($request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        $customers = $query->latest()->paginate(15)->withQueryString();
            
        return view('admin.customers.index', compact('customers'));
    }

    public function show(User $customer)
    {
        $customer->load(['orders.orderItems.product']);
        $stats = [
            'total_orders' => $customer->orders->count(),
            'total_spent' => $customer->orders->sum('total_amount'),
            'avg_order' => $customer->orders->avg('total_amount'),
            'last_order' => $customer->orders->sortByDesc('created_at')->first()?->created_at
        ];
        
        return view('admin.customers.show', compact('customer', 'stats'));
    }
}