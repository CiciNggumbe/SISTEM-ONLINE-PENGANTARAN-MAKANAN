<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\SessionController;
use App\Http\Controllers\DriverController;
use App\Http\Controllers\SellerController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\CustomerController;

Route::get('/', function () {
    return view('welcome');
});


// ======================================
// CUSTOMER LOGIN + REGISTER
// ======================================
Route::get('/login', [SessionController::class, 'showLoginForm'])->name('login');
Route::post('/login', [SessionController::class, 'login']);
Route::post('/logout', [SessionController::class, 'logout'])->name('logout');

Route::get('/register', [RegisterController::class, 'showForm'])->name('register.form');
Route::post('/register', [RegisterController::class, 'store'])->name('register.store');


// ======================================
// CUSTOMER DASHBOARD & MENU
// ======================================
Route::get('/customer/dashboard', [CustomerController::class, 'dashboard'])
    ->name('customer.DashboardCustomer');
    // HALAMAN PROFIL CUSTOMER
// Tampilkan profil customer
Route::get('/customer/profile', [CustomerController::class, 'profile'])->name('customer.profile');
Route::get('/customer/edit-profile', [CustomerController::class, 'editProfile'])->name('customer.edit_profile');
Route::put('/customer/profile/update', [CustomerController::class, 'updateProfile'])->name('customer.profile.update');

Route::get('/customer/menu/{id}', [CustomerController::class, 'detailMenu'])
    ->name('customer.detailMenu');

Route::post('/customer/pesan-menu/{id_menu}', [CustomerController::class, 'pesanMenu'])
    ->name('customer.pesanMenu');

Route::get('/customer/orders', [CustomerController::class, 'listOrder'])
    ->name('customer.listOrder');

// tampilan dari dashboard list_order akan masuk ke dashboard pesanan
Route::get('/customer/pesanan', [CustomerController::class, 'listOrder'])
    ->name('customer.pesanan');
  Route::get('pesanan-baru', [SellerController::class, 'pesananBaru'])->name('seller.pesanan.baru');
    
   // Status Pesanan
// Halaman Status Pesanan Customer
Route::get('/customer/status-pesanan', [CustomerController::class, 'statusPesanan'])
    ->name('customer.statusPesanan');


// Tandai Pesanan Selesai
Route::post('/seller/pesanan-selesai/{id}', [SellerController::class, 'tandaiSelesai'])->name('seller.pesanan.selesai');

Route::get('/customer/order/{id_order}', [CustomerController::class, 'detailOrder'])
    ->name('customer.detailOrder');

Route::delete('/customer/order/delete/{id_order}', [CustomerController::class, 'deleteOrder'])
    ->name('customer.deleteOrder');



// HALAMAN PEMBAYARAN
Route::get('/customer/pembayaran', [CustomerController::class, 'pembayaran'])
    ->name('customer.pembayaran');





// Halaman checkout
Route::get('/customer/checkout', [CustomerController::class, 'showCheckout'])->name('customer.showCheckout');
Route::post('/customer/checkout', [CustomerController::class, 'checkout'])->name('customer.checkout');

// Halaman pembayaran single order
// PAYMENT SINGLE
// HALAMAN BAYAR 1 ORDER
Route::get('/customer/payment/{id_order}', [PaymentController::class, 'show'])
    ->name('customer.payment_single');

Route::get('/customer/payment/upload/{id_detailorder}', [PaymentController::class, 'showUpload'])
    ->name('customer.payment.showUpload');

Route::post('/customer/payment/upload/{id_detailorder}', [PaymentController::class, 'processUpload'])
    ->name('customer.payment.processUpload');

    // Halaman status pesanan setelah upload bukti transfer
Route::get('/customer/order-status/{id_detailorder}', [PaymentController::class, 'orderStatus'])
    ->name('customer.orderStatus');

// Jika ingin proses banyak order sekaligus dari checkout:
Route::post('/payment-multiple', [PaymentController::class, 'processMultiple'])->name('customer.payment.processMultiple');
Route::post(
    '/customer/payment/process/{id_detailorder}',
    [PaymentController::class, 'processSingle']
)->name('customer.payment.processSingle');

// Seller Pesanan
// SELLER
// PESANAN SELLER
// Halaman pesanan baru seller
Route::get('/seller/pesanan-baru', [SellerController::class, 'pesananBaru'])
    ->name('seller.pesanan.baru');

// Action untuk konfirmasi pesanan
Route::post('/seller/pesanan/konfirmasi/{id_detailorder}', [SellerController::class, 'konfirmasiPesanan'])
    ->name('seller.pesanan.konfirmasi');


Route::get('/seller/pesanan-selesai', [SellerController::class, 'pesananSelesai'])
    ->name('seller.pesanan.selesai');

// Route untuk Status Pesanan Seller
Route::get('/seller/status-pesanan', [SellerController::class, 'statusPesanan'])
    ->name('seller.status.pesanan');

// ======================================
// SELLER LOGIN & REGISTER
// ======================================
Route::get('/loginSeller', [SessionController::class, 'showLoginSeller'])->name('loginSeller');
Route::post('/loginSeller', [SessionController::class, 'loginSeller'])->name('loginSeller.post');
Route::post('/logoutSeller', [SessionController::class, 'logoutSeller'])->name('logoutSeller');

Route::get('/registerSeller', [SellerController::class, 'showRegisterSeller'])->name('registerSeller');
Route::post('/registerSeller', [SellerController::class, 'registerSeller'])->name('registerSellerPost');


// ======================================
// SELLER DASHBOARD, PROFILE, MENU CRUD
// ======================================
Route::get('/Dashboard-Seller', [SellerController::class, 'dashboard'])->name('seller.dashboard');

Route::get('/seller/profile', [SellerController::class, 'profile'])->name('seller.profile');
Route::get('/seller/profile/edit', [SellerController::class, 'editProfile'])->name('seller.profile.edit');
Route::put('/seller/profile/update', [SellerController::class, 'updateProfile'])->name('seller.profile.update');

// Menu CRUD
Route::get('/seller/menu', [SellerController::class, 'menuList'])->name('sellerMenu');
Route::get('/seller/menu/add', [SellerController::class, 'addMenu'])->name('addMenu');
Route::post('/seller/menu/store', [SellerController::class, 'storeMenu'])->name('storeMenu');
Route::get('/seller/menu/{id}/edit', [SellerController::class, 'editMenu'])->name('editMenu');
Route::put('/seller/menu/update/{id}', [SellerController::class, 'updateMenu'])->name('seller.updateMenu');
Route::get('/seller/menu/{id}/delete', [SellerController::class, 'deleteMenu'])->name('seller.deleteMenu');

Route::get('/seller/pesanan-diproses/{id_detailorder}', [SellerController::class, 'showPesananDiproses'])
    ->name('seller.pesanan.diproses');
    // Update pesanan menjadi selesai

Route::get('/seller/pesanan-selesai', [SellerController::class, 'pesananSelesaiView'])
    ->name('seller.pesanan.selesai.view');

Route::post('/seller/pesanan-selesai/{id}', [SellerController::class, 'pesananSelesai'])
    ->name('seller.pesanan.selesai');
    // routes/web.php

Route::get('/seller/pesanan-selesai', [SellerController::class, 'pesananSelesaiView'])
     ->name('seller.pesanan.selesai.view');



Route::middleware(['web'])->group(function() {
    // Menampilkan halaman payment setting
    Route::get('/seller/payment-setting', [SellerController::class, 'paymentSetting'])
        ->name('seller.payment.setting');

    // Menyimpan payment setting
    Route::post('/seller/payment-setting', [SellerController::class, 'savePaymentSetting'])
        ->name('seller.save.payment.setting');
});


// ======================================
// DRIVER LOGIN & REGISTER
// ======================================
Route::get('/loginDriver', [SessionController::class, 'showLoginDriver'])->name('loginDriver');
Route::post('/loginDriver', [SessionController::class, 'loginDriver']);

Route::get('/logoutDriver', [DriverController::class, 'logout'])->name('logoutDriver');

Route::get('/registerDriver', [DriverController::class, 'showRegisterDriver'])->name('registerDriver');
Route::post('/registerDriver', [DriverController::class, 'registerDriver'])->name('registerDriverPost');


// DRIVER DASHBOARD
Route::get('/dashboard-driver', function () {
    return view('dashboardDriver');
})->name('DashboardDriver');

Route::get('/Home', function () {
    return view('Home');
});
