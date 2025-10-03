<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ingredient;
use Illuminate\Http\Request;

class IngredientController extends Controller
{
    public function index(Request $request)
    {
        $query = Ingredient::query();
        
        // Search filter
        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
            });
        }
        
        // Unit filter
        if ($request->unit) {
            $query->where('unit', $request->unit);
        }
        
        // Stock status filter
        if ($request->stock_status == 'low') {
            $query->where('stock_quantity', '<=', 10);
        } elseif ($request->stock_status == 'empty') {
            $query->where('stock_quantity', '<=', 0);
        } elseif ($request->stock_status == 'available') {
            $query->where('stock_quantity', '>', 10);
        }
        
        // Cost range filter
        if ($request->cost_min) {
            $query->where('cost_per_unit', '>=', $request->cost_min);
        }
        if ($request->cost_max) {
            $query->where('cost_per_unit', '<=', $request->cost_max);
        }
        
        $ingredients = $query->latest()->paginate(15)->withQueryString();
        return view('admin.ingredients.index', compact('ingredients'));
    }

    public function create()
    {
        return view('admin.ingredients.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'unit' => 'required|string|max:50',
            'cost_per_unit' => 'required|numeric|min:0',
            'stock_quantity' => 'required|numeric|min:0',
            'description' => 'nullable|string'
        ]);

        Ingredient::create($request->all());

        return redirect()->route('admin.ingredients.index')->with('success', 'Bahan berhasil ditambahkan');
    }

    public function edit(Ingredient $ingredient)
    {
        return view('admin.ingredients.edit', compact('ingredient'));
    }

    public function update(Request $request, Ingredient $ingredient)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'unit' => 'required|string|max:50',
            'cost_per_unit' => 'required|numeric|min:0',
            'stock_quantity' => 'required|numeric|min:0',
            'description' => 'nullable|string'
        ]);

        $ingredient->update($request->all());

        return redirect()->route('admin.ingredients.index')->with('success', 'Bahan berhasil diupdate');
    }

    public function destroy(Ingredient $ingredient)
    {
        $ingredient->delete();
        return redirect()->route('admin.ingredients.index')->with('success', 'Bahan berhasil dihapus');
    }
}