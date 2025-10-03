<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PaymentController extends Controller
{
    public function uploadProof(Request $request, Order $order)
    {
        $request->validate([
            'payment_proof' => 'required|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        if ($request->hasFile('payment_proof')) {
            $file = $request->file('payment_proof');
            $filename = 'payment_proof_' . $order->order_number . '_' . time() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('payment_proofs', $filename, 'public');
            
            $order->update([
                'payment_proof' => $path,
                'payment_status' => 'paid'
            ]);
        }

        return redirect()->route('order.success', $order->id)->with('success', 'Bukti pembayaran berhasil diupload! Pesanan Anda sedang diverifikasi.');
    }

    public function getPaymentInfo()
    {
        return response()->json([
            'banks' => [
                'BCA' => [
                    'name' => 'Bank BCA',
                    'account_number' => '1234567890',
                    'account_name' => 'Nasi Goreng Alif'
                ],
                'BRI' => [
                    'name' => 'Bank BRI',
                    'account_number' => '0987654321',
                    'account_name' => 'Nasi Goreng Alif'
                ],
                'BNI' => [
                    'name' => 'Bank BNI',
                    'account_number' => '1122334455',
                    'account_name' => 'Nasi Goreng Alif'
                ],
                'Mandiri' => [
                    'name' => 'Bank Mandiri',
                    'account_number' => '5566778899',
                    'account_name' => 'Nasi Goreng Alif'
                ]
            ],
            'ewallets' => [
                'GoPay' => [
                    'name' => 'GoPay',
                    'qris_image' => asset('images/qris-gopay.jpg')
                ],
                'OVO' => [
                    'name' => 'OVO',
                    'qris_image' => asset('images/qris-ovo.jpg')
                ],
                'DANA' => [
                    'name' => 'DANA',
                    'qris_image' => asset('images/qris-dana.jpg')
                ],
                'ShopeePay' => [
                    'name' => 'ShopeePay',
                    'qris_image' => asset('images/qris-shopeepay.jpg')
                ]
            ]
        ]);
    }
}