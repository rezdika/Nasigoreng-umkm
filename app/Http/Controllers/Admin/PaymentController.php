<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::whereNotNull('payment_proof')->with('orderItems.product');
        
        // Search filter
        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('order_number', 'like', '%' . $request->search . '%')
                  ->orWhere('customer_name', 'like', '%' . $request->search . '%')
                  ->orWhere('customer_phone', 'like', '%' . $request->search . '%');
            });
        }
        
        // Payment status filter
        if ($request->payment_status) {
            $query->where('payment_status', $request->payment_status);
        }
        
        // Payment method filter
        if ($request->payment_method) {
            $query->where('payment_method', $request->payment_method);
        }
        
        // Date range filter
        if ($request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        $payments = $query->latest()->paginate(15)->withQueryString();
            
        return view('admin.payments.index', compact('payments'));
    }

    public function show(Order $order)
    {
        $order->load('orderItems.product');
        return view('admin.payments.show', compact('order'));
    }

    public function approve(Order $order)
    {
        $order->update(['payment_status' => 'paid']);
        return redirect()->back()->with('success', 'Pembayaran berhasil disetujui');
    }

    public function reject(Order $order)
    {
        $order->update(['payment_status' => 'failed']);
        return redirect()->back()->with('success', 'Pembayaran ditolak');
    }
}