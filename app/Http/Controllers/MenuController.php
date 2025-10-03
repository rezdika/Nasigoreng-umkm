<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

/**
 * MenuController
 * 
 * Handles all menu-related functionality including:
 * - Display menu with categories and products
 * - Filter products by category
 * - Search products
 */
class MenuController extends Controller
{
    /**
     * Display the menu page with all categories and products
     * 
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Get active categories with their products (including out of stock)
        $categories = Category::where('is_active', true)
            ->with(['products' => function($query) {
                $query->orderBy('name');
            }])
            ->orderBy('name')
            ->get();
            
        // Get all products for JavaScript (including unavailable ones for cart validation)
        $products = Product::all();
            
        return view('menu', compact('categories', 'products'));
    }

    /**
     * Filter products by category (AJAX endpoint)
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function filter(Request $request)
    {
        $categoryId = $request->get('category_id');
        
        if ($categoryId === 'all') {
            $products = Product::where('is_available', true)->get();
        } else {
            $products = Product::where('category_id', $categoryId)
                              ->where('is_available', true)
                              ->get();
        }
        
        return response()->json([
            'products' => $products,
            'count' => $products->count()
        ]);
    }

    /**
     * Search products by name (AJAX endpoint)
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function search(Request $request)
    {
        $searchTerm = $request->get('search');
        
        $products = Product::where('is_available', true)
                          ->where('name', 'LIKE', '%' . $searchTerm . '%')
                          ->get();
        
        return response()->json([
            'products' => $products,
            'count' => $products->count()
        ]);
    }
}