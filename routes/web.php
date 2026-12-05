<?php

use App\Http\Controllers\DesignerController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SellerController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes (DECOR — Modul Seller & Designer)
|--------------------------------------------------------------------------
*/

Route::get('/', fn () => redirect()->route('login'))->name('homepage');

Route::get('/choose-role', function () {
    return view('role-selection');
})->name('role.selection');

// Public Invoice & Design Download Routes
Route::get('/invoice/{id}/download', [SellerController::class, 'downloadPdfInvoice'])->name('invoice.download');
Route::get('/invoice/{id}/view', [SellerController::class, 'printInvoice'])->name('invoice.view');
Route::get('/consultation/invoice/{id}', [DesignerController::class, 'downloadInvoice'])->name('consultation.invoice.public');
Route::get('/consultation/quote/{id}/download-designs', [DesignerController::class, 'downloadDesignImages'])->name('consultation.download-designs.public');

// Registrasi dinamis berdasarkan role (Seller & Designer)
Route::get('/register/{role}', function ($role) {
    session(['selected_role' => $role]);

    if ($role === 'seller') {
        return view('seller.register.index');
    }

    return view('designer.register.index');
})->name('register.role');

/*
|--------------------------------------------------------------------------
| Authenticated Common Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        return match (auth()->user()?->role) {
            'seller' => redirect()->route('seller.dashboard'),
            'designer' => redirect()->route('designer.dashboard'),
            default => redirect()->route('login'),
        };
    })->name('dashboard');

    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| AREA SELLER (Penjual & Mitra Workshop)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:seller'])->prefix('seller')->name('seller.')->group(function () {
    Route::get('/dashboard', [SellerController::class, 'dashboard'])->name('dashboard');

    // Manajemen Produk (CRUD)
    Route::get('/products', [SellerController::class, 'productIndex'])->name('products.index');
    Route::get('/products/create', [SellerController::class, 'createProduct'])->name('products.create');
    Route::post('/products/store', [SellerController::class, 'storeProduct'])->name('products.store');
    Route::get('/products/{id}/edit', [SellerController::class, 'editProduct'])->name('products.edit');
    Route::put('/products/{id}/update', [SellerController::class, 'updateProduct'])->name('products.update');
    Route::delete('/products/{id}/delete', [SellerController::class, 'deleteProduct'])->name('products.delete');

    // Manajemen Pesanan
    Route::get('/orders', [SellerController::class, 'orderIndex'])->name('orders');
    Route::get('/orders-list', [SellerController::class, 'orderIndex'])->name('orders.index');
    Route::patch('/orders/{id}/status', [SellerController::class, 'updateOrderStatus'])->name('orders.update-status');
    Route::post('/orders/{id}/validate-payment', [SellerController::class, 'validatePayment'])->name('orders.validate-payment');
    Route::get('/orders/{id}/show', [SellerController::class, 'showOrder'])->name('orders.show');
    Route::get('/orders/{id}/invoice', [SellerController::class, 'printInvoice'])->name('orders.invoice');
    Route::get('/orders/{id}/label', [SellerController::class, 'printLabel'])->name('orders.label');

    // Komplain & Retur
    Route::get('/complaints', [SellerController::class, 'complaintIndex'])->name('complaint.index');
    Route::get('/complaints/{id}/detail', [SellerController::class, 'complaintDetail'])->name('complaint.detail');
    Route::post('/complaints/{id}/approve', [SellerController::class, 'approveReturn'])->name('returns.approve');
    Route::post('/complaints/{id}/reject', [SellerController::class, 'rejectReturn'])->name('returns.reject');

    // Pusat Bantuan, Laporan, Ulasan, Chat, Pengaturan
    Route::get('/support', [SellerController::class, 'support'])->name('support');
    Route::post('/support/submit', [SellerController::class, 'submitSupport'])->name('support.submit');
    Route::get('/support/chat', [SellerController::class, 'supportChat'])->name('support.chat');
    Route::get('/reports', [SellerController::class, 'reportIndex'])->name('reports');
    Route::get('/reports/download', [SellerController::class, 'downloadReport'])->name('reports.download');
    Route::get('/reviews', [SellerController::class, 'reviewIndex'])->name('reviews');
    Route::post('/reviews/{id}/reply', [SellerController::class, 'replyReview'])->name('reviews.reply');
    Route::get('/chats/{userId?}', [SellerController::class, 'chatIndex'])->name('chats');
    Route::post('/chats/send', [SellerController::class, 'sendChatMessage'])->name('chats.send');
    Route::get('/settings', [SellerController::class, 'settings'])->name('settings');
    Route::post('/settings/update', [SellerController::class, 'updateSettings'])->name('settings.update');
    Route::get('/settings/bank', fn () => view('seller.Settings.bank'))->name('settings.bank');

    // Manajemen Voucher
    Route::get('/vouchers', [SellerController::class, 'voucherIndex'])->name('vouchers.index');
    Route::get('/vouchers/create', [SellerController::class, 'createVoucher'])->name('vouchers.create');
    Route::post('/vouchers/store', [SellerController::class, 'storeVoucher'])->name('vouchers.store');
    Route::get('/vouchers/{id}/edit', [SellerController::class, 'editVoucher'])->name('vouchers.edit');
    Route::put('/vouchers/{id}/update', [SellerController::class, 'updateVoucher'])->name('vouchers.update');
    Route::delete('/vouchers/{id}/delete', [SellerController::class, 'deleteVoucher'])->name('vouchers.delete');
});

/*
|--------------------------------------------------------------------------
| AREA DESIGNER (Desainer Interior)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:designer'])->prefix('designer')->name('designer.')->group(function () {
    Route::get('/register', function () {
        session(['selected_role' => 'designer']);
        return view('designer.register.index');
    })->name('register');

    Route::get('/dashboard', [DesignerController::class, 'dashboard'])->name('dashboard');

    // Manajemen Portofolio (CRUD & 360°)
    Route::get('/portfolio', [DesignerController::class, 'portfolioIndex'])->name('portfolio.index');
    Route::get('/portfolio/create', [DesignerController::class, 'portfolioCreate'])->name('portfolio.create');
    Route::post('/portfolio/store', [DesignerController::class, 'portfolioStore'])->name('portfolio.store');
    Route::get('/portfolio/{id}/edit', [DesignerController::class, 'portfolioEdit'])->name('portfolio.edit');
    Route::put('/portfolio/{id}/update', [DesignerController::class, 'portfolioUpdate'])->name('portfolio.update');
    Route::delete('/portfolio/{id}/destroy', [DesignerController::class, 'portfolioDestroy'])->name('portfolio.destroy');
    Route::post('/portfolio/{id}/update-area', [DesignerController::class, 'portfolioUpdateArea'])->name('portfolio.update-area');

    // Sistem Konsultasi & Penawaran RAB
    Route::get('/consultations', [DesignerController::class, 'consultationIndex'])->name('consultations.index');
    Route::get('/consultations/{id}', [DesignerController::class, 'consultationShow'])->name('consultations.show');
    Route::post('/consultations/{id}/quote', [DesignerController::class, 'sendQuote'])->name('consultations.send-quote');
    Route::post('/consultations/{id}/messages', [DesignerController::class, 'sendConsultationMessage'])->name('consultations.messages.send');
    Route::post('/consultations/{id}/attachments', [DesignerController::class, 'uploadConsultationAttachment'])->name('consultations.attachments.upload');
    Route::patch('/consultations/{id}/status', [DesignerController::class, 'updateConsultationStatus'])->name('consultations.update-status');
    Route::post('/consultations/{id}/validate-payment', [DesignerController::class, 'validatePayment'])->name('consultations.validate-payment');
    Route::get('/consultations/rab-template/download', [DesignerController::class, 'downloadRabTemplate'])->name('consultations.download-rab-template');
    Route::get('/consultations/{id}/invoice', [DesignerController::class, 'downloadInvoice'])->name('invoice.download');

    // Chat, Ulasan, Laporan, Pengaturan, Pusat Bantuan
    Route::get('/chats/{userId?}', [DesignerController::class, 'chatIndex'])->name('chats');
    Route::post('/chats/send', [DesignerController::class, 'sendChatMessage'])->name('chats.send');
    Route::get('/reviews', [DesignerController::class, 'reviews'])->name('reviews');
    Route::post('/reviews/{reviewId}/reply', [DesignerController::class, 'replyReview'])->name('reviews.reply');

    Route::prefix('reports')->group(function () {
        Route::get('/', [DesignerController::class, 'reportIndex'])->name('reports');
        Route::get('/export', [DesignerController::class, 'reportExport'])->name('report.export');
    });

    Route::get('/settings', [DesignerController::class, 'settings'])->name('settings');
    Route::post('/settings/update', [DesignerController::class, 'updateSettings'])->name('settings.update');
    Route::get('/settings/bank', [DesignerController::class, 'settingsBank'])->name('settings.bank');
    Route::post('/settings/bank/update', [DesignerController::class, 'updateBankSettings'])->name('settings.bank.update');

    Route::get('/support', fn () => view('designer.Support.support'))->name('support');
    Route::post('/support/submit', [DesignerController::class, 'submitSupport'])->name('support.submit');
    Route::get('/support/chat', [DesignerController::class, 'supportChat'])->name('support.chat');
    Route::post('/support/chat/send', [DesignerController::class, 'sendSupportChat'])->name('support.chat.send');
});

require __DIR__ . '/auth.php';
require __DIR__ . '/b2b.php';
