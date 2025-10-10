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
        $products = Product::where('is_available', true)->get();
        return view('order.create', compact('user', 'products'));
    }

    public function store(Request $request)
    {
        // Log incoming request for debugging
        \Log::info('Order store request', [
            'payment_method' => $request->payment_method,
            'delivery_option' => $request->delivery_option
        ]);
        
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
            'delivery_option' => 'required|in:pickup,delivery',
            'customer_address' => 'required_if:delivery_option,delivery|string|nullable',
            'customer_lat' => 'required_if:delivery_option,delivery|numeric|nullable',
            'customer_lng' => 'required_if:delivery_option,delivery|numeric|nullable',
            'subtotal_amount' => 'required|numeric|min:0',
            'delivery_fee' => 'required|numeric|min:0',
            'total_amount' => 'required|numeric|min:0',
            'payment_method' => 'required|in:cod,bank_transfer,ewallet',
            'bank_type' => 'required_if:payment_method,bank_transfer|string|nullable',
            'ewallet_type' => 'required_if:payment_method,ewallet|string|nullable',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.price' => 'required|numeric|min:0',
            'items.*.name' => 'required|string',
        ]);

        // Set payment sub method based on main method and selection
        if ($request->payment_method === 'cod') {
            $paymentSubMethod = 'Cash on Delivery';
        } elseif ($request->payment_method === 'bank_transfer') {
            switch ($request->bank_type) {
                case 'bca':
                    $paymentSubMethod = 'Transfer BCA';
                    break;
                case 'bri':
                    $paymentSubMethod = 'Transfer BRI';
                    break;
                case 'bni':
                    $paymentSubMethod = 'Transfer BNI';
                    break;
                case 'mandiri':
                    $paymentSubMethod = 'Transfer Mandiri';
                    break;
                default:
                    $paymentSubMethod = 'Bank Transfer';
            }
        } elseif ($request->payment_method === 'ewallet') {
            switch ($request->ewallet_type) {
                case 'gopay':
                    $paymentSubMethod = 'GoPay';
                    break;
                case 'ovo':
                    $paymentSubMethod = 'OVO';
                    break;
                case 'dana':
                    $paymentSubMethod = 'DANA';
                    break;
                case 'shopeepay':
                    $paymentSubMethod = 'ShopeePay';
                    break;
                case 'qris':
                    $paymentSubMethod = 'QRIS';
                    break;
                default:
                    $paymentSubMethod = 'E-Wallet';
            }
        } else {
            $paymentSubMethod = 'Cash on Delivery';
        }
        
        // Set initial payment status based on method
        $initialPaymentStatus = $request->payment_method === 'cod' ? 'pending' : 'pending';

        // Validasi jarak jika delivery
        if ($request->delivery_option === 'delivery') {
            $warungLat = -6.9419;
            $warungLng = 107.7306;
            $customerLat = (float) $request->customer_lat;
            $customerLng = (float) $request->customer_lng;
            
            $distance = $this->calculateDistance($warungLat, $warungLng, $customerLat, $customerLng);
            
            if ($distance > 10) {
                return back()->withErrors([
                    'customer_address' => "Alamat terlalu jauh dari warung (" . number_format($distance, 2) . " km). Maksimal jarak pengiriman adalah 10 km."
                ])->withInput();
            }
        }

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

        // No payment proof needed for simplified version
        $paymentProofPath = null;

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
            'customer_address' => $request->delivery_option === 'delivery' ? $request->customer_address : 'Ambil di tempat',
            'customer_lat' => $request->delivery_option === 'delivery' ? $request->customer_lat : 0,
            'customer_lng' => $request->delivery_option === 'delivery' ? $request->customer_lng : 0,
            'delivery_option' => $request->delivery_option,
            'subtotal_amount' => $request->subtotal_amount,
            'delivery_fee' => $request->delivery_option === 'delivery' ? 15000 : 0,
            'total_amount' => $totalAmount,
            'payment_method' => $request->payment_method,
            'payment_sub_method' => $paymentSubMethod,
            'payment_proof' => $paymentProofPath,
            'payment_note' => null,
            'payment_status' => $initialPaymentStatus,
            'notes' => $request->notes,
        ]);

        \DB::transaction(function () use ($order, $orderItems) {
            foreach ($orderItems as $item) {
                $order->orderItems()->create($item);
                
                // Kurangi stok produk dengan lock untuk mencegah race condition
                $product = Product::where('id', $item['product_id'])->lockForUpdate()->first();
                if ($product && $product->stock >= $item['quantity']) {
                    $product->decrement('stock', $item['quantity']);
                    
                    // Set produk tidak tersedia jika stok habis
                    if ($product->stock <= 0) {
                        $product->update(['is_available' => false]);
                    }
                } else {
                    throw new \Exception("Stok {$item['product_name']} tidak mencukupi.");
                }
            }
        });

        // Log successful order creation
        \Log::info('Order created successfully', [
            'order_id' => $order->id,
            'order_number' => $order->order_number,
            'user_id' => $order->user_id,
            'total_amount' => $order->total_amount,
            'items_count' => count($orderItems)
        ]);
        
        // Clear cart after successful order
        session()->flash('cart_cleared', true);
        session()->flash('clear_cart_force', true);
        
        // Redirect based on payment method
        if ($request->payment_method === 'cod') {
            return redirect()->route('order.success', $order->id)
                ->with('success', 'Pesanan berhasil dibuat! Silakan bayar saat pesanan diterima.')
                ->with('cart_cleared', true);
        } else {
            // For non-COD payments, redirect to payment page
            return redirect()->route('order.payment', $order->id)
                ->with('success', 'Pesanan berhasil dibuat! Silakan lakukan pembayaran sesuai instruksi.')
                ->with('cart_cleared', true);
        }
    }

    public function payment(Order $order)
    {
        // COD orders should not access payment page
        if ($order->payment_method === 'cod') {
            return redirect()->route('order.success', $order->id)
                ->with('info', 'Pesanan COD tidak memerlukan pembayaran online.');
        }
        
        // Only allow access if payment is pending
        if ($order->payment_status === 'paid') {
            return redirect()->route('order.success', $order->id)
                ->with('info', 'Pembayaran sudah selesai.');
        }
        
        return view('order.payment', compact('order'));
    }

    public function success(Order $order)
    {
        return view('order.success', compact('order'));
    }
    
    public function uploadProof(Request $request, Order $order)
    {
        $request->validate([
            'payment_proof' => 'required|image|mimes:jpeg,png,jpg|max:2048'
        ]);
        
        // Delete old proof if exists
        if ($order->payment_proof && \Storage::disk('public')->exists($order->payment_proof)) {
            \Storage::disk('public')->delete($order->payment_proof);
        }
        
        // Store new proof
        $path = $request->file('payment_proof')->store('payment-proofs', 'public');
        
        // Update order
        $order->update([
            'payment_proof' => $path,
            'payment_status' => 'pending' // Reset to pending for admin review
        ]);
        
        return redirect()->route('order.payment', $order)
            ->with('success', 'Bukti pembayaran berhasil diupload! Admin akan memverifikasi dalam 1x24 jam.');
    }
    
    public function deleteProof(Order $order)
    {
        // Delete proof file if exists
        if ($order->payment_proof && \Storage::disk('public')->exists($order->payment_proof)) {
            \Storage::disk('public')->delete($order->payment_proof);
        }
        
        // Update order
        $order->update([
            'payment_proof' => null,
            'payment_status' => 'pending'
        ]);
        
        return redirect()->route('order.payment', $order)
            ->with('success', 'Bukti pembayaran berhasil dihapus.');
    }
    
    public function checkStatus(Order $order)
    {
        return response()->json([
            'payment_status' => $order->payment_status,
            'payment_status_label' => $order->payment_status_label
        ]);
    }

    private function calculateDistance($lat1, $lng1, $lat2, $lng2)
    {
        $earthRadius = 6371; // km
        
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);
        
        $a = sin($dLat/2) * sin($dLat/2) +
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
             sin($dLng/2) * sin($dLng/2);
        
        $c = 2 * atan2(sqrt($a), sqrt(1-$a));
        
        return $earthRadius * $c;
    }
}