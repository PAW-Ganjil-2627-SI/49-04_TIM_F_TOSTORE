<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class CustomerProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['category', 'brand', 'images'])
            ->where('status', 'active');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                    ->orWhere('sku', 'like', '%' . $search . '%');
            });
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        $products = $query->latest()
            ->paginate(12)
            ->withQueryString();

        $categories = Category::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('customer.products.index', compact(
            'products',
            'categories'
        ));
    }
    public function show($slug)
    {
        $product = Product::with([
            'category',
            'brand',
            'images',
            'variants'
        ])
            ->where('slug', $slug)
            ->where('status', 'active')
            ->firstOrFail();

        return view('customer.products.show', compact('product'));
    }
}
