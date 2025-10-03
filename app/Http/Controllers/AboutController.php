<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

/**
 * AboutController
 * 
 * Handles about page functionality including:
 * - Company history and story
 * - Vision and mission
 * - Team information
 * - Company values
 */
class AboutController extends Controller
{
    /**
     * Display the about page
     * 
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Company information data
        $companyInfo = [
            'founded_year' => 1995,
            'experience_years' => now()->year - 1995,
            'founder_name' => 'Pak Alif',
            'location' => 'Pasar Tradisional, Jakarta',
            'specialty' => 'Nasi Goreng Autentik'
        ];

        // Team members data
        $teamMembers = [
            [
                'name' => 'Pak Alif',
                'position' => 'Founder & Head Chef',
                'description' => 'Pendiri dan juru masak utama dengan pengalaman lebih dari 30 tahun di dunia kuliner nasi goreng.',
                'icon' => 'fas fa-user'
            ],
            [
                'name' => 'Bu Sari',
                'position' => 'Operations Manager',
                'description' => 'Mengelola operasional harian dan memastikan setiap pesanan disiapkan dengan standar kualitas terbaik.',
                'icon' => 'fas fa-user'
            ]
        ];

        // Company values
        $values = [
            [
                'title' => 'Kualitas Terbaik',
                'description' => 'Kami selalu menggunakan bahan-bahan segar dan berkualitas tinggi untuk setiap hidangan yang kami sajikan.',
                'icon' => 'fas fa-heart',
                'color' => 'teal'
            ],
            [
                'title' => 'Pelayanan Ramah',
                'description' => 'Setiap pelanggan adalah keluarga bagi kami. Kami berkomitmen memberikan pelayanan terbaik dengan senyuman.',
                'icon' => 'fas fa-handshake',
                'color' => 'cyan'
            ],
            [
                'title' => 'Inovasi Digital',
                'description' => 'Kami terus berinovasi dengan memanfaatkan teknologi digital untuk memberikan pengalaman terbaik bagi pelanggan.',
                'icon' => 'fas fa-laptop',
                'color' => 'teal'
            ]
        ];

        return view('about', compact('companyInfo', 'teamMembers', 'values'));
    }
}