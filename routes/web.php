
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CustomerProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\EkspedisiController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AlamatPengirimanController;
use App\Http\Controllers\CartController;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Ekspedisi;

// Halaman utama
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

// Login dan Registrasi
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Fitur akun pembeli
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Profil
    Route::get('/profil', [ProfileController::class, 'index'])->name('profil.index');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profil.update');
    Route::put('/profil/password', [ProfileController::class, 'updatePassword'])->name('profil.password');

    // Alamat pengiriman
    Route::get('/alamat', [AlamatPengirimanController::class, 'index'])->name('alamat.index');
    Route::post('/alamat', [AlamatPengirimanController::class, 'store'])->name('alamat.store');
    Route::put('/alamat/{id}', [AlamatPengirimanController::class, 'update'])->name('alamat.update');
    Route::delete('/alamat/{id}', [AlamatPengirimanController::class, 'destroy'])->name('alamat.destroy');
    Route::put('/alamat/{id}/default', [AlamatPengirimanController::class, 'setDefault'])->name('alamat.default');
});

// Admin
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
Route::get('/produk', [CustomerProductController::class, 'index'])
    ->name('customer.products.index');
Route::get('/produk/{slug}', [CustomerProductController::class, 'show'])
    ->name('customer.products.show');
Route::get('/keranjang', [CartController::class, 'index'])
    ->name('customer.cart.index');

Route::post('/keranjang', [CartController::class, 'store'])
    ->name('customer.cart.store');