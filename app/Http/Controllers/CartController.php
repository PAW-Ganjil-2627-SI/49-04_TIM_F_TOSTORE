<?php

namespace App\Http\Controllers;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);

        $productIds = array_keys($cart);

        $products = Product::whereIn('id', $productIds)
            ->where('status', 'active')
            ->get();

        return view('customer.cart.index', compact('cart', 'products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'nullable|integer|min:1',
        ]);

        $product = Product::where('id', $validated['product_id'])
            ->where('status', 'active')
            ->firstOrFail();

        $cart = session()->get('cart', []);
        $quantity = $validated['quantity'] ?? 1;

        if (isset($cart[$product->id])) {
            $cart[$product->id]['quantity'] += $quantity;
        } else {
            $cart[$product->id] = [
                'quantity' => $quantity,
            ];
        }

        session()->put('cart', $cart);

        return redirect()
            ->route('customer.cart.index')
            ->with('success', 'Produk berhasil ditambahkan ke keranjang.');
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
