
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\EkspedisiController;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Ekspedisi;

Route::get('/', function () {
    $products = Product::with(['category', 'brand', 'images' => function ($query) {
        $query->orderByDesc('is_primary');
    }])
        ->where('status', 'active')
        ->latest()
        ->take(8)
        ->get();

    $categories = Category::where('is_active', true)
        ->orderBy('name')
        ->get();

    return view('customer.dashboard', compact('products', 'categories'));
})->name('customer.dashboard');

Route::prefix('admin')->group(function () {
    Route::get('/', function () {
        return view('admin.dashboard', [
            'productCount' => Product::count(),
            'categoryCount' => Category::count(),
            'brandCount' => Brand::count(),
            'activeProducts' => Product::where('status', 'active')->count(),
            'latestProducts' => Product::with(['category', 'brand'])
                ->latest()
                ->take(5)
                ->get(),
        ]);
    })->name('dashboard');

    Route::resource('categories', CategoryController::class);
    Route::resource('brands', BrandController::class);
    Route::resource('products', ProductController::class);
    Route::resource('ekspedisi', EkspedisiController::class);
});

Route::get('/customer/checkout', function () {
    $ekspedisis = Ekspedisi::orderBy('tarif', 'asc')->get();

    return view('customer.checkout.index', compact('ekspedisis'));
})->name('customer.checkout');

Route::post('/customer/pembayaran', function () {
    $validated = request()->validate([
        'ekspedisi_id' => 'required|exists:ekspedisis,id',
    ]);

    $ekspedisi = Ekspedisi::findOrFail($validated['ekspedisi_id']);

    $subtotal = 300000;
    $ongkir = $ekspedisi->tarif;
    $total = $subtotal + $ongkir;

    session([
        'checkout' => [
            'subtotal' => $subtotal,
            'ongkir' => $ongkir,
            'total' => $total,
            'namaEkspedisi' => $ekspedisi->nama_ekspedisi . ' - ' . $ekspedisi->layanan,
        ],
    ]);

    return view('customer.checkout.pembayaran', [
        'subtotal' => $subtotal,
        'ongkir' => $ongkir,
        'total' => $total,
        'namaEkspedisi' => $ekspedisi->nama_ekspedisi . ' - ' . $ekspedisi->layanan,
    ]);
})->name('customer.pembayaran');

Route::post('/customer/konfirmasi', function () {
    $validated = request()->validate([
        'metode_pembayaran' => 'required|in:Transfer Bank,E-Wallet,COD',
    ]);

    $checkout = session('checkout');

    if (!$checkout) {
        return redirect()->route('customer.checkout');
    }

    return view('customer.checkout.konfirmasi', [
        'checkout' => $checkout,
        'metodePembayaran' => $validated['metode_pembayaran'],
    ]);
})->name('customer.konfirmasi');
