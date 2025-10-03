<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

/**
 * HomeController
 * 
 * Handles homepage functionality including:
 * - Display featured products
 * - Show categories overview
 * - Homepage statistics
 * - Hero section content
 */
class HomeController extends Controller
{
    /**
     * Display the homepage
     * 
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Get active categories with limited products for preview
        $categories = Category::where('is_active', true)
            ->with(['products' => function($query) {
                $query->where('is_available', true)
                      ->take(3); // Only show 3 products per category on homepage
            }])
            ->take(3) // Only show 3 categories on homepage
            ->get();
        
        // Get featured/popular products for popular menu section
        $featuredProducts = Product::where('is_available', true)
            ->orderBy('created_at', 'desc')
            ->take(6)
            ->get();
        
        // Homepage statistics
        $stats = [
            'total_products' => Product::where('is_available', true)->count(),
            'total_categories' => Category::where('is_active', true)->count(),
            'years_experience' => now()->year - 1995,
            'happy_customers' => '1000+' // This could be from orders table
        ];
        
        return view('home', compact('categories', 'featuredProducts', 'stats'));
    }
}