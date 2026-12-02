<?php

namespace App\Http\Controllers;

use App\Models\Analytic;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category', $request->input('category'));
        }

        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->input('min_price'));
        }

        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->input('max_price'));
        }

        if ($request->anyFilled(['search', 'category', 'min_price', 'max_price'])) {
            Analytic::track('catalog_filtered', null, $request->only(['search', 'category', 'min_price', 'max_price']));
        }

        $products = $query->latest()->get();
        $categories = Product::select('category')->distinct()->pluck('category');

        return view('products.index', compact('products', 'categories'));
    }

    public function show(Product $product)
    {
        // Paso 1 del embudo del producto: Visualización
        Analytic::track('product_viewed', $product->id, [
            'price' => $product->price,
            'category' => $product->category,
        ]);

        return view('products.show', compact('product'));
    }
}