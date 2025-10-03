<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

/**
 * ContactController
 * 
 * Handles contact page functionality including:
 * - Display contact information
 * - Handle contact form submissions
 * - Store contact messages
 */
class ContactController extends Controller
{
    /**
     * Display the contact page
     * 
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Contact information data
        $contactInfo = [
            'address' => [
                'street' => 'Pasar Tradisional Blok A No. 15',
                'city' => 'Jakarta Pusat',
                'postal_code' => '10110',
                'full' => 'Pasar Tradisional Blok A No. 15, Jakarta Pusat 10110'
            ],
            'phone' => [
                'primary' => '0812-3456-7890',
                'whatsapp' => '6281234567890',
                'formatted' => '+62 812-3456-7890'
            ],
            'email' => [
                'primary' => 'info@nasigorengalif.com',
                'orders' => 'order@nasigorengalif.com'
            ],
            'hours' => [
                'weekdays' => '06:00 - 22:00 WIB',
                'weekend' => '06:00 - 22:00 WIB',
                'note' => 'Buka setiap hari'
            ],
            'social_media' => [
                'instagram' => '@nasigorengalif',
                'facebook' => 'Nasi Goreng Alif',
                'tiktok' => '@nasigorengalif'
            ]
        ];

        // Google Maps coordinates
        $mapData = [
            'latitude' => -6.1944491,
            'longitude' => 106.8341861,
            'zoom' => 15,
            'marker_title' => 'Nasi Goreng Alif'
        ];

        return view('contact', compact('contactInfo', 'mapData'));
    }

    /**
     * Handle contact form submission
     * 
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        // Validate form data
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:1000'
        ]);

        // Here you can:
        // 1. Save to database
        // 2. Send email notification
        // 3. Send auto-reply to customer
        
        // For now, we'll just redirect with success message
        return redirect()->route('contact')
                        ->with('success', 'Terima kasih! Pesan Anda telah terkirim. Kami akan segera menghubungi Anda.');
    }

    /**
     * Get contact information as JSON (API endpoint)
     * 
     * @return \Illuminate\Http\JsonResponse
     */
    public function getContactInfo()
    {
        $contactInfo = [
            'phone' => '0812-3456-7890',
            'whatsapp' => '6281234567890',
            'email' => 'info@nasigorengalif.com',
            'address' => 'Pasar Tradisional Blok A No. 15, Jakarta Pusat',
            'hours' => '06:00 - 22:00 WIB'
        ];

        return response()->json($contactInfo);
    }
}