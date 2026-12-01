<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\AlamatPengiriman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'metode_pembayaran' => 'required|in:Transfer Bank,E-Wallet,COD',
        ]);

        $user = $request->user();
        $cart = session()->get('cart', []);
        $checkout = session()->get('checkout');

        if (empty($cart) || !$checkout) {
            return redirect()
                ->route('customer.cart.index')
                ->with('error', 'Data checkout tidak ditemukan.');
        }

        $alamat = AlamatPengiriman::where('user_id', $user->id)
            ->orderByDesc('is_default')
            ->latest()
            ->first();

        if (!$alamat) {
            return redirect()
                ->route('alamat.index')
                ->with('error', 'Tambahkan alamat pengiriman terlebih dahulu.');
        }

        $productIds = array_keys($cart);

        $products = Product::whereIn('id', $productIds)
            ->where('status', 'active')
            ->get();

        if ($products->count() !== count($cart)) {
            return redirect()
                ->route('customer.cart.index')
                ->with('error', 'Ada produk yang sudah tidak tersedia.');
        }

        $metode = $validated['metode_pembayaran'];

        if ($metode === 'COD') {
            $statusPembayaran = 'belum_dibayar';
            $statusPesanan = 'siap_diantar';
        } else {
            $statusPembayaran = 'menunggu_pembayaran';
            $statusPesanan = 'menunggu_pembayaran';
        }

        $subtotal = 0;

        foreach ($products as $product) {
            $quantity = $cart[$product->id]['quantity'] ?? 1;
            $subtotal += $product->price * $quantity;
        }

        $ongkir = $checkout['ongkir'];
        $diskon = 0;

        if ($subtotal > 100000) {
            $diskon = max(
                $subtotal * 0.20,
                20000
            );
        }

        $total = $subtotal - $diskon + $ongkir;

        $order = DB::transaction(function () use (
            $user,
            $alamat,
            $products,
            $cart,
            $metode,
            $statusPembayaran,
            $statusPesanan,
            $subtotal,
            $diskon,
            $ongkir,
            $total,
            $checkout
        ) {
            $order = Order::create([
                'user_id' => $user->id,
                'alamat_pengiriman_id' => $alamat->id,
                'nomor_pesanan' => 'TS-' . now()->format('YmdHis') . Str::upper(Str::random(4)),
                'nama_penerima' => $alamat->nama_penerima,
                'telepon_penerima' => $alamat->telepon_penerima,
                'alamat_lengkap' => $alamat->alamat_lengkap . ', ' .
                    $alamat->kota . ', ' .
                    $alamat->provinsi . ', ' .
                    $alamat->kode_pos,
                'metode_pembayaran' => $metode,
                'status_pembayaran' => $statusPembayaran,
                'status_pesanan' => $statusPesanan,
                'subtotal' => $subtotal,
                'diskon' => $diskon,
                'ongkir' => $ongkir,
                'total' => $total,
                'nama_ekspedisi' => $checkout['namaEkspedisi'],
            ]);

            foreach ($products as $product) {
                $quantity = $cart[$product->id]['quantity'] ?? 1;

                $order->items()->create([
                    'product_id' => $product->id,
                    'nama_produk' => $product->name,
                    'harga' => $product->price,
                    'jumlah' => $quantity,
                    'subtotal' => $product->price * $quantity,
                ]);
            }

            return $order;
        });

        session()->forget('cart');
        session()->forget('checkout');

        if ($metode === 'COD') {
            return redirect()->route('customer.pesanan.cod', $order->id);
        }

        return redirect()->route('customer.pesanan.menunggu', $order->id);
    }

    public function waiting($id)
    {
        $order = Order::with('items')
            ->where('user_id', request()->user()->id)
            ->findOrFail($id);

        if ($order->metode_pembayaran === 'COD') {
            return redirect()->route('customer.pesanan.cod', $order->id);
        }

        if ($order->status_pembayaran === 'berhasil_dibayar') {
            return view('customer.checkout.konfirmasi', [
                'order' => $order,
            ]);
        }

        $batasPembayaran = $order->created_at->copy()->addMinutes(10);

        if (
            $order->status_pembayaran === 'menunggu_pembayaran'
            && now()->greaterThanOrEqualTo($batasPembayaran)
        ) {
            $order->update([
                'status_pembayaran' => 'kedaluwarsa',
                'status_pesanan' => 'kedaluwarsa',
            ]);
        }

        $sisaDetik = max(
            0,
            now()->diffInSeconds($batasPembayaran, false)
        );

        return view('customer.orders.waiting', compact(
            'order',
            'batasPembayaran',
            'sisaDetik'
        ));
    }

    public function cod($id)
    {
        $order = Order::with('items')
            ->where('user_id', request()->user()->id)
            ->findOrFail($id);

        if ($order->metode_pembayaran !== 'COD') {
            return redirect()->route('customer.pesanan.menunggu', $order->id);
        }

        return view('customer.orders.cod', compact('order'));
    }


    public function simulatePayment($id)
    {
        $order = Order::where('user_id', request()->user()->id)
            ->findOrFail($id);

        if ($order->metode_pembayaran === 'COD') {
            return back()->with('error', 'Pembayaran COD tidak menggunakan simulasi ini.');
        }

        if ($order->status_pembayaran !== 'menunggu_pembayaran') {
            return back()->with('error', 'Pesanan ini tidak dapat disimulasikan.');
        }

        $batasPembayaran = $order->created_at->copy()->addMinutes(10);

        if (now()->greaterThanOrEqualTo($batasPembayaran)) {
            $order->update([
                'status_pembayaran' => 'kedaluwarsa',
                'status_pesanan' => 'kedaluwarsa',
            ]);

            return redirect()->route('customer.pesanan.menunggu', $order->id);
        }

        $order->update([
            'status_pembayaran' => 'berhasil_dibayar',
            'status_pesanan' => 'diproses',
        ]);

        return redirect()->route('customer.pesanan.menunggu', $order->id);
    }
}
