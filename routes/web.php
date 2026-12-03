<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminETicketController;
use App\Http\Controllers\Admin\AdminOrderController;
use App\Http\Controllers\Admin\AdminPaymentController;
use App\Http\Controllers\Admin\AdminSchoolApplicationController;
use App\Http\Controllers\Admin\FacilitySlideController;
use App\Http\Controllers\Admin\SchoolPackageController;
use App\Http\Controllers\Admin\TicketController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Customer\CustomerETicketController;
use App\Http\Controllers\Customer\OrderController;
use App\Http\Controllers\Customer\SchoolApplicationController;
use App\Http\Controllers\Customer\SchoolPackageCatalogController;
use App\Http\Controllers\Customer\TicketCatalogController;
use App\Http\Controllers\PaymentController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - The Nice Park Rumpin Ticketing
|--------------------------------------------------------------------------
*/

// ========================================================
// 1. Halaman Publik (Bisa diakses siapapun: Guest & Login)
// ========================================================
Route::get('/', function () {
    $featuredTickets = \App\Models\Ticket::where('stock', '>', 0)->latest()->limit(2)->get();
    $featuredPackages = \App\Models\SchoolPackage::latest()->limit(2)->get();
    $facilitySlides = \App\Models\FacilitySlide::active()->get();

    return view('welcome', compact('featuredTickets', 'featuredPackages', 'facilitySlides'));
})->name('home');

// Katalog & Detail Tiket Umum (Publik)
Route::get('/tickets', [TicketCatalogController::class, 'index'])->name('tickets.index');
Route::get('/tickets/{ticket}', [TicketCatalogController::class, 'show'])->name('tickets.show');

// Katalog & Detail Paket Sekolah (Publik)
Route::get('/school-packages', [SchoolPackageCatalogController::class, 'index'])->name('school-packages.index');
Route::get('/school-packages/{schoolPackage}', [SchoolPackageCatalogController::class, 'show'])->name('school-packages.show');


// Webhook Notifikasi Midtrans (Publik - server-to-server)
Route::post('/payment/notification', [PaymentController::class, 'notification'])->name('payment.notification');


// ========================================================
// 2. Autentikasi Pengguna (Hanya Guest / Belum Login)
// ========================================================
Route::middleware('guest')->group(function () {
    // Registrasi Pengunjung
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])->name('register.store');

    // Masuk (Login)
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
});

// Logout (Harus sudah login)
Route::post('/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');


// ========================================================
// 3. Hak Akses Khusus Pelanggan (Role: customer)
// ========================================================
Route::middleware(['auth', 'role:customer'])->prefix('customer')->name('customer.')->group(function () {
    // Pesanan tiket umum milik sendiri
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/create', [OrderController::class, 'create'])->name('orders.create');
    Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{order}/snap-token', [PaymentController::class, 'getSnapTokenOrder'])->name('orders.snap-token');
    Route::post('/orders/{order}/sync-payment', [PaymentController::class, 'syncOrderPayment'])->name('orders.sync-payment');

    // Pengajuan paket sekolah milik sendiri
    Route::resource('school-applications', SchoolApplicationController::class)->only(['index', 'create', 'store', 'show']);
    Route::post('/school-applications/{schoolApplication}/snap-token', [PaymentController::class, 'getSnapTokenSchoolApplication'])->name('school-applications.snap-token');
    Route::post('/school-applications/{schoolApplication}/sync-payment', [PaymentController::class, 'syncSchoolApplicationPayment'])->name('school-applications.sync-payment');

    // E-Ticket milik sendiri (Customer)
    Route::get('/e-tickets', [CustomerETicketController::class, 'index'])->name('e-tickets.index');
    Route::get('/e-tickets/{eTicket}', [CustomerETicketController::class, 'show'])->name('e-tickets.show');
    Route::get('/e-tickets/{eTicket}/print', [CustomerETicketController::class, 'print'])->name('e-tickets.print');
});


// ========================================================
// 4. Hak Akses Khusus Administrator (Role: admin)
// ========================================================
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {

    // 1. Dashboard Ringkasan Statistik & Transaksi Terbaru
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // 2. Kelola Tiket (CRUD)
    Route::resource('tickets', TicketController::class)->except(['show']);

    // 3. Kelola Paket Sekolah (CRUD)
    Route::resource('school-packages', SchoolPackageController::class)->except(['show']);

    // 3b. Kelola Slide Fasilitas Beranda (CRUD)
    Route::resource('facility-slides', FacilitySlideController::class)->except(['show']);

    // 4. Pengajuan Sekolah (Review, Approve, Reject)
    Route::get('/school-applications', [AdminSchoolApplicationController::class, 'index'])->name('school-applications.index');
    Route::get('/school-applications/{schoolApplication}', [AdminSchoolApplicationController::class, 'show'])->name('school-applications.show');
    Route::patch('/school-applications/{schoolApplication}/approve', [AdminSchoolApplicationController::class, 'approve'])->name('school-applications.approve');
    Route::patch('/school-applications/{schoolApplication}/reject', [AdminSchoolApplicationController::class, 'reject'])->name('school-applications.reject');

    // 5. Data Semua Pesanan Pelanggan
    Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');

    // 6. Data Pembayaran
    Route::get('/payments', [AdminPaymentController::class, 'index'])->name('payments.index');

    // 7. Data E-Ticket Terbit & Check-in Validasi / Scan QR
    Route::get('/e-tickets', [AdminETicketController::class, 'index'])->name('e-tickets.index');
    Route::get('/e-tickets/scan', [AdminETicketController::class, 'scan'])->name('e-tickets.scan');
    Route::post('/e-tickets/scan/lookup', [AdminETicketController::class, 'lookup'])->name('e-tickets.scan.lookup');
    Route::post('/e-tickets/scan/checkin', [AdminETicketController::class, 'checkin'])->name('e-tickets.scan.checkin');
    Route::patch('/e-tickets/{eTicket}/status', [AdminETicketController::class, 'updateStatus'])->name('e-tickets.update-status');
});
