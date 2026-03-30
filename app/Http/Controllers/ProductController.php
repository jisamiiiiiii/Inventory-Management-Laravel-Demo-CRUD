<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the products with Search and Stats.
     */
    public function index(Request $request)
    {
        // 1. Get the search query from the URL (if any)
        $search = $request->input('search');

        // 2. Query the database: Filter if searching, otherwise get all
        // latest() ensures new items appear at the top
        $products = Product::when($search, function ($query) use ($search) {
            return $query->where('productname', 'like', "%{$search}%");
        })->latest()->get(); 

        // 3. Calculate Dashboard Statistics for the Professional UI
        $totalProducts = $products->count();
        $totalStock = $products->sum('quantity');
        $lowStockCount = $products->where('quantity', '<', 5)->count(); // Alerts for items with < 5 stock

        // 4. Return view with all data variables
        return view('products.index', compact(
            'products', 
            'totalProducts', 
            'totalStock', 
            'lowStockCount'
        ));
    }

    /**
     * Show the form for creating a new product.
     */
    public function create()
    {
        return view('products.create');
    }

    /**
     * Store a newly created product in storage.
     */
    public function store(Request $request)
    {
        // Professional validation: ensures data integrity
        $request->validate([
            'productname' => 'required|string|max:255',
            'price' => 'required|numeric|min:0.01', // Prevents zero or negative price
            'quantity' => 'required|integer|min:0', // Prevents negative stock
        ]);

        // Mass assignment using the $fillable defined in the Model
        Product::create($request->all());

        return redirect()->route('products.index')
                         ->with('success', 'New product has been added to the inventory.');
    }

    /**
     * Show the form for editing the specified product.
     */
    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    /**
     * Update the specified product in storage.
     */
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'productname' => 'required|string|max:255',
            'price' => 'required|numeric|min:0.01',
            'quantity' => 'required|integer|min:0',
        ]);

        $product->update($request->all());

        return redirect()->route('products.index')
                         ->with('success', 'Product information updated successfully.');
    }

    /**
     * Remove the specified product from storage.
     */
    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('products.index')
                         ->with('success', 'Product removed from system.');
    }
}