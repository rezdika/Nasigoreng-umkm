<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    public function uploadProof(Request $request, Order $order)
    {
        // Validate that order belongs to current user or is accessible
        if (auth()->check() && $order->user_id !== auth()->id()) {
            abort(403, 'Unauthorized access to order.');
        }
        
        // Validate that payment is still pending
        if ($order->payment_status === 'paid') {
            return redirect()->route('order.success', $order->id)
                ->with('info', 'Pembayaran sudah dikonfirmasi sebelumnya.');
        }
        
        $request->validate([
            'payment_proof' => 'required|image|mimes:jpeg,png,jpg|max:2048'
        ], [
            'payment_proof.required' => 'Bukti pembayaran harus diupload.',
            'payment_proof.image' => 'File harus berupa gambar.',
            'payment_proof.mimes' => 'Format file harus JPG, PNG, atau JPEG.',
            'payment_proof.max' => 'Ukuran file maksimal 2MB.'
        ]);

        try {
            if ($request->hasFile('payment_proof')) {
                // Delete old payment proof if exists
                if ($order->payment_proof && Storage::disk('public')->exists($order->payment_proof)) {
                    Storage::disk('public')->delete($order->payment_proof);
                }
                
                $paymentProofPath = $request->file('payment_proof')->store('payment_proofs', 'public');
                
                $order->update([
                    'payment_proof' => $paymentProofPath,
                    'payment_status' => 'pending',
                    'payment_note' => 'Bukti pembayaran telah diupload, menunggu verifikasi admin.'
                ]);

                Log::info('Payment proof uploaded', [
                    'order_id' => $order->id,
                    'order_number' => $order->order_number,
                    'payment_method' => $order->payment_method,
                    'file_path' => $paymentProofPath
                ]);

                return redirect()->route('order.success', $order->id)
                    ->with('success', 'Bukti pembayaran berhasil diupload. Menunggu verifikasi admin.');
            }
        } catch (\Exception $e) {
            Log::error('Payment proof upload failed: ' . $e->getMessage(), [
                'order_id' => $order->id,
                'order_number' => $order->order_number
            ]);
            return back()->withErrors(['payment_proof' => 'Gagal mengupload bukti pembayaran. Silakan coba lagi.']);
        }

        return back()->withErrors(['payment_proof' => 'Gagal mengupload bukti pembayaran.']);
    }
    
    public function processPayment(Request $request, Order $order)
    {
        // Validate payment method specific requirements
        if ($order->payment_method === 'bank_transfer') {
            $request->validate([
                'bank_name' => 'required|string',
                'account_number' => 'required|string',
                'transfer_amount' => 'required|numeric|min:' . $order->total_amount
            ]);
            
            $order->update([
                'payment_details' => [
                    'bank_name' => $request->bank_name,
                    'account_number' => $request->account_number,
                    'transfer_amount' => $request->transfer_amount,
                    'transfer_date' => now()->toDateString()
                ],
                'payment_note' => "Transfer via {$request->bank_name} sebesar Rp " . number_format($request->transfer_amount, 0, ',', '.')
            ]);
        }
        
        return redirect()->route('order.payment', $order);
    }
    
    public function getPaymentInfo()
    {
        return response()->json([
            'bank_accounts' => [
                'bca' => [
                    'name' => 'BCA',
                    'account_number' => '1234567890',
                    'account_name' => 'Nasi Goreng Alif'
                ],
                'bri' => [
                    'name' => 'BRI', 
                    'account_number' => '0987654321',
                    'account_name' => 'Nasi Goreng Alif'
                ],
                'bni' => [
                    'name' => 'BNI',
                    'account_number' => '1122334455', 
                    'account_name' => 'Nasi Goreng Alif'
                ],
                'mandiri' => [
                    'name' => 'Mandiri',
                    'account_number' => '5566778899',
                    'account_name' => 'Nasi Goreng Alif'
                ]
            ],
            'ewallet' => [
                'qris_enabled' => true,
                'supported_wallets' => ['GoPay', 'OVO', 'DANA', 'ShopeePay']
            ],
            'instructions' => [
                'bank_transfer' => [
                    'Pilih salah satu rekening bank di atas',
                    'Transfer sesuai dengan total pembayaran',
                    'Simpan bukti transfer',
                    'Upload bukti transfer di halaman ini',
                    'Tunggu konfirmasi dari admin (maks 1x24 jam)'
                ],
                'ewallet' => [
                    'Buka aplikasi e-wallet Anda (GoPay, OVO, DANA, ShopeePay)',
                    'Pilih menu Scan QR atau QRIS',
                    'Scan QR Code di atas',
                    'Masukkan nominal sesuai total pembayaran',
                    'Konfirmasi pembayaran',
                    'Screenshot bukti pembayaran',
                    'Upload bukti pembayaran di halaman ini'
                ]
            ]
        ]);
    }
    
    public function checkPaymentStatus(Order $order)
    {
        return response()->json([
            'order_number' => $order->order_number,
            'payment_status' => $order->payment_status,
            'payment_status_label' => $order->payment_status_label,
            'order_status' => $order->status,
            'has_payment_proof' => !empty($order->payment_proof),
            'payment_method' => $order->payment_method,
            'payment_method_label' => $order->payment_method_label,
            'total_amount' => $order->total_amount,
            'created_at' => $order->created_at->format('d/m/Y H:i')
        ]);
    }
    
    public function simulatePayment(Request $request, Order $order)
    {
        // This is for development/testing purposes only
        if (app()->environment('local')) {
            $order->update([
                'payment_status' => 'paid',
                'payment_note' => 'Pembayaran simulasi untuk testing'
            ]);
            
            return redirect()->route('order.success', $order)
                ->with('success', 'Pembayaran berhasil (simulasi)');
        }
        
        abort(404);
    }
}