<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function create()
    {
        $user = auth()->user();
        return view('order.create', compact('user'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
            'customer_address' => 'required|string',
            'total_amount' => 'required|numeric|min:0',
            'payment_method' => 'required|in:cod,bank_transfer,ewallet',
            'payment_sub_method' => 'required|string',
            'payment_details' => 'nullable|array',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.price' => 'required|numeric|min:0',
            'items.*.name' => 'required|string',
        ]);

        // Validasi stok sebelum membuat order
        foreach ($request->items as $item) {
            $product = Product::find($item['product_id']);
            if (!$product) {
                return back()->withErrors([
                    'items' => "Produk {$item['name']} tidak ditemukan."
                ])->withInput();
            }
            
            if (!$product->is_available) {
                return back()->withErrors([
                    'items' => "Produk {$item['name']} sedang tidak tersedia."
                ])->withInput();
            }
            
            if ($product->stock < (int)$item['quantity']) {
                return back()->withErrors([
                    'items' => "Stok {$item['name']} tidak mencukupi. Stok tersedia: {$product->stock}, diminta: {$item['quantity']}"
                ])->withInput();
            }
        }

        $totalAmount = $request->total_amount;
        $orderItems = [];

        foreach ($request->items as $item) {
            $orderItems[] = [
                'product_id' => $item['product_id'],
                'product_name' => $item['name'],
                'quantity' => $item['quantity'],
                'price' => $item['price'],
            ];
        }

        $order = Order::create([
            'order_number' => Order::generateOrderNumber(),
            'user_id' => auth()->id(),
            'customer_name' => $request->customer_name,
            'customer_phone' => $request->customer_phone,
            'customer_address' => $request->customer_address,
            'total_amount' => $totalAmount,
            'payment_method' => $request->payment_method,
            'payment_sub_method' => $request->payment_sub_method,
            'payment_details' => $request->payment_details,
            'payment_status' => $request->payment_method === 'cod' ? 'pending' : 'pending',
            'notes' => $request->notes,
        ]);

        foreach ($orderItems as $item) {
            $order->orderItems()->create($item);
            
            // Kurangi stok produk
            $product = Product::find($item['product_id']);
            $product->decrement('stock', $item['quantity']);
        }

        // Redirect based on payment method
        if ($request->payment_method === 'cod') {
            return redirect()->route('order.success', $order->id);
        } else {
            return redirect()->route('order.payment', $order->id);
        }
    }

    public function payment(Order $order)
    {
        // Only allow access if payment is pending
        if ($order->payment_status !== 'pending' || $order->payment_method === 'cod') {
            return redirect()->route('order.success', $order->id);
        }
        
        return view('order.payment', compact('order'));
    }

    public function success(Order $order)
    {
        return view('order.success', compact('order'));
    }
}