<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with('orderItems.product');
        
        // Search filter
        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('order_number', 'like', '%' . $request->search . '%')
                  ->orWhere('customer_name', 'like', '%' . $request->search . '%')
                  ->orWhere('customer_phone', 'like', '%' . $request->search . '%');
            });
        }
        
        // Status filter
        if ($request->status) {
            $query->where('status', $request->status);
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
        
        $orders = $query->latest()->paginate(10)->withQueryString();
        
        // Mark all orders as viewed when admin visits the page
        Order::where('is_new', true)->update([
            'is_new' => false,
            'admin_viewed_at' => now()
        ]);
        
        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load('orderItems.product');
        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,preparing,ready,delivered,cancelled'
        ]);

        $order->update(['status' => $request->status]);

        return redirect()->back()->with('success', 'Status pesanan berhasil diupdate');
    }

    public function updatePaymentStatus(Request $request, Order $order)
    {
        $request->validate([
            'payment_status' => 'required|in:pending,paid,failed'
        ]);

        $order->update(['payment_status' => $request->payment_status]);

        return redirect()->back()->with('success', 'Status pembayaran berhasil diupdate');
    }

    public function cancel(Request $request, Order $order)
    {
        $request->validate([
            'cancellation_reason' => 'required|string|max:500'
        ]);

        \DB::transaction(function () use ($order, $request) {
            // Kembalikan stok produk
            foreach ($order->orderItems as $item) {
                $product = Product::where('id', $item->product_id)->lockForUpdate()->first();
                if ($product) {
                    $product->increment('stock', $item->quantity);
                    
                    // Set produk tersedia kembali jika stok > 0
                    if ($product->stock > 0) {
                        $product->update(['is_available' => true]);
                    }
                }
            }

            $order->update([
                'status' => 'cancelled',
                'cancellation_reason' => $request->cancellation_reason
            ]);
        });

        return redirect()->back()->with('success', 'Pesanan berhasil dibatalkan dan stok dikembalikan');
    }
}