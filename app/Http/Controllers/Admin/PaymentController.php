<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with(['user', 'orderItems'])
            ->whereIn('payment_method', ['bank_transfer', 'ewallet'])
            ->orderBy('created_at', 'desc');

        // Filter by payment status
        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        // Filter by payment method
        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        // Search by order number or customer name
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhere('customer_name', 'like', "%{$search}%")
                  ->orWhere('customer_phone', 'like', "%{$search}%");
            });
        }

        $orders = $query->paginate(20);

        return view('admin.payments.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load(['user', 'orderItems']);
        
        return view('admin.payments.show', compact('order'));
    }

    public function approve(Request $request, Order $order)
    {
        $request->validate([
            'admin_note' => 'nullable|string|max:500'
        ]);

        $order->update([
            'payment_status' => 'paid',
            'payment_note' => $request->admin_note ?: 'Pembayaran telah diverifikasi dan disetujui oleh admin.',
            'status' => $order->status === 'pending' ? 'confirmed' : $order->status
        ]);

        return redirect()->route('admin.payments.index')
            ->with('success', "Pembayaran pesanan #{$order->order_number} telah disetujui.");
    }

    public function reject(Request $request, Order $order)
    {
        $request->validate([
            'rejection_reason' => 'required|string|max:500'
        ]);

        $order->update([
            'payment_status' => 'failed',
            'payment_note' => $request->rejection_reason,
            'status' => 'cancelled',
            'cancellation_reason' => 'Pembayaran ditolak: ' . $request->rejection_reason
        ]);

        // Restore product stock
        foreach ($order->orderItems as $item) {
            $product = \App\Models\Product::find($item->product_id);
            if ($product) {
                $product->increment('stock', $item->quantity);
                if ($product->stock > 0) {
                    $product->update(['is_available' => true]);
                }
            }
        }

        return redirect()->route('admin.payments.index')
            ->with('success', "Pembayaran pesanan #{$order->order_number} telah ditolak dan stok dikembalikan.");
    }
}