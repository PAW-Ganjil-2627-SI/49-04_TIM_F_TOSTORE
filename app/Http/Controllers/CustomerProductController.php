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

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $cart = session()->get('cart', []);

        if (!isset($cart[$id])) {
            return redirect()
                ->route('customer.cart.index')
                ->with('error', 'Produk tidak ditemukan di keranjang.');
        }

        $product = Product::where('id', $id)
            ->where('status', 'active')
            ->first();

        if (!$product) {
            unset($cart[$id]);
        } else {
            $cart[$id]['quantity'] = $validated['quantity'];
        }

        session()->put('cart', $cart);

        return redirect()
            ->route('customer.cart.index')
            ->with('success', 'Jumlah produk berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        return redirect()
            ->route('customer.cart.index')
            ->with('success', 'Produk berhasil dihapus dari keranjang.');
    }
}
