<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Setting;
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
        return view('contact');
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

        try {
            // Save to database
            Contact::create($validated);
            
            return redirect()->route('contact')
                            ->with('success', 'Terima kasih! Pesan Anda telah terkirim. Kami akan segera menghubungi Anda.');
        } catch (\Exception $e) {
            return redirect()->route('contact')
                            ->with('error', 'Maaf, terjadi kesalahan. Silakan coba lagi atau hubungi kami langsung.')
                            ->withInput();
        }
    }

    /**
     * Get contact information as JSON (API endpoint)
     * 
     * @return \Illuminate\Http\JsonResponse
     */
    public function getContactInfo()
    {
        $contactInfo = [
            'phone' => Setting::get('contact_phone_primary', '0812-3456-7890'),
            'whatsapp' => Setting::get('contact_whatsapp', '6281234567890'),
            'email' => Setting::get('contact_email', 'info@nasigorengalif.com'),
            'address' => Setting::get('contact_address', 'Pasar Tradisional Blok A No. 15'),
            'hours' => Setting::get('contact_hours', '06:00 - 22:00 WIB')
        ];

        return response()->json($contactInfo);
    }
}