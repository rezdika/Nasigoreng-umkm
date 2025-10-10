<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class SettingController extends Controller
{
    public function index()
    {
        /** @var Collection $contactSettings */
        $contactSettings = Setting::where('group', 'contact')->get()->keyBy('key');
        /** @var Collection $socialSettings */
        $socialSettings = Setting::where('group', 'social')->get()->keyBy('key');
        
        return view('admin.settings.index', compact('contactSettings', 'socialSettings'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'contact_address' => 'required|string|max:255',
            'contact_city' => 'required|string|max:255', 
            'contact_postal' => 'required|string|max:255',
            'contact_phone_primary' => 'required|string|max:20',
            'contact_phone_secondary' => 'nullable|string|max:20',
            'contact_whatsapp' => 'required|string|max:20',
            'contact_email' => 'required|email|max:255',
            'contact_hours' => 'required|string|max:100',
            'maps_url' => 'required|url',
            'maps_embed' => 'required|url',
            'social_facebook' => 'nullable|string|max:255',
            'social_instagram' => 'nullable|string|max:255',
            'social_youtube' => 'nullable|string|max:255',
            'social_twitter' => 'nullable|string|max:255',
        ]);

        foreach ($validated as $key => $value) {
            $group = str_starts_with($key, 'social_') ? 'social' : 'contact';
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value, 'group' => $group]
            );
        }

        return redirect()->back()->with('success', 'Pengaturan berhasil diupdate!');
    }
}