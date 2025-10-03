<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $settings = [
            'store_name' => 'Nasi Goreng Alif',
            'store_phone' => '08123456789',
            'store_address' => 'Jl. Contoh No. 123, Jakarta',
            'delivery_fee' => 5000,
            'min_order' => 15000,
            'operating_hours' => '08:00 - 22:00',
            'bank_accounts' => [
                'BCA' => '1234567890',
                'BRI' => '0987654321',
                'BNI' => '1122334455',
                'Mandiri' => '5566778899'
            ]
        ];
        
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        // In real app, save to database or config file
        return redirect()->back()->with('success', 'Pengaturan berhasil diupdate');
    }
}