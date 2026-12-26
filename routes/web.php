<?php

use App\Http\Controllers\AdminBackupController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerDashboardController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\OrganizationController;
use App\Http\Controllers\PreferencesController;
use App\Livewire\AdminDashboard;
use App\Livewire\ContactPage;
use App\Livewire\DistributorPortal;
use App\Livewire\GiftCheckout;
use App\Livewire\GiftsCatalog;
use App\Livewire\HomePage;
use App\Livewire\OrganizationCampaignCreate;
use Illuminate\Support\Facades\Route;

// Public Bilingual Storefront & Individual Gifting
Route::get('/', HomePage::class)->name('home');
Route::get('/gifts', GiftsCatalog::class)->name('gifts.index');
Route::get('/gift', GiftCheckout::class)->name('gift.checkout');
Route::get('/orders/{orderNumber}/invoice', [InvoiceController::class, 'show'])
    ->name('orders.invoice')
    ->middleware('signed');
Route::get('/orders/{orderNumber}/invoice/download', [InvoiceController::class, 'download'])
    ->name('orders.invoice.download')
    ->middleware('signed');
Route::get('/contact', ContactPage::class)->name('contact');
Route::view('/for-organizations', 'services.organizations')->name('services.organizations');
Route::view('/for-distributors', 'services.distributors')->name('services.distributors');

// Locale (AR/EN) & Currency (USD/EUR/JOD/ILS) Preferences
Route::get('/locale/{locale}', [PreferencesController::class, 'setLocale'])->name('preferences.locale');
Route::post('/currency', [PreferencesController::class, 'setCurrency'])->name('preferences.currency');

// Authentication
Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->name('login.post')->middleware('guest');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register')->middleware('guest');
Route::post('/register', [AuthController::class, 'register'])->name('register.post')->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Customer / Buyer Optional Dashboard (Purchase Tracking & Beneficiaries History)
Route::middleware(['auth', 'role:customer,admin'])->group(function () {
    Route::get('/my-gifts', [CustomerDashboardController::class, 'index'])->name('customer.dashboard');
});

// Organization Portal (Bulk Orders, Bilingual Excel/CSV Imports, Closure Reports)
Route::middleware(['auth', 'role:organization,admin'])->prefix('organization')->name('organization.')->group(function () {
    Route::get('/', [OrganizationController::class, 'dashboard'])->name('dashboard');
    Route::get('/campaigns/create', OrganizationCampaignCreate::class)->name('campaigns.create');
    Route::get('/template', [OrganizationController::class, 'downloadTemplate'])->name('template');
    Route::post('/bulk', [OrganizationController::class, 'createBulkOrder'])->name('bulk');
    Route::post('/import', [OrganizationController::class, 'uploadImport'])->name('import');
    Route::post('/batches/{batch}/pay', [OrganizationController::class, 'payBatch'])->name('batches.pay');
    Route::get('/batches/{batch}/export', [OrganizationController::class, 'exportClosureCsv'])->name('batches.export');
    Route::post('/candidates', [OrganizationController::class, 'storeCandidate'])->name('candidates.store');
    Route::post('/candidates/{candidate}/status', [OrganizationController::class, 'updateCandidateStatus'])->name('candidates.status');
});

// Distributor Lightweight PWA Portal (Blind OTP Verification)
Route::middleware(['auth', 'role:distributor,admin'])->group(function () {
    Route::get('/distributor', DistributorPortal::class)->name('distributor.portal');
});

// Admin Control Panel (Dedicated Section Pages)
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin', AdminDashboard::class)->name('admin.dashboard');
    Route::get('/admin/backups/{filename}/download', [AdminBackupController::class, 'download'])
        ->where('filename', '[A-Za-z0-9_\-\.]+')
        ->name('admin.backups.download');
    Route::get('/admin/{section}', AdminDashboard::class)
        ->where('section', 'overview|catalog|baskets|pricing|beneficiaries|orders|sms-settings|contacts|backups')
        ->name('admin.section');
});
