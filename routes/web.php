<?php

use App\Http\Controllers\BillingController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\ProfileController;
use App\Models\Invoice;
use App\Models\MenuItem;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $todayBills = Invoice::whereDate('created_at', today())->count();
    $todayRevenue = Invoice::whereDate('created_at', today())->sum('total');
    $totalMenuItems = MenuItem::where('is_available', true)->count();
    $recentInvoices = Invoice::latest()->take(5)->get();

    return view('dashboard', compact('todayBills', 'todayRevenue', 'totalMenuItems', 'recentInvoices'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Menu Management
    Route::resource('menu', MenuController::class);

    // Billing / POS
    Route::get('/billing', [BillingController::class, 'create'])->name('billing.create');
    Route::post('/billing', [BillingController::class, 'store'])->name('billing.store');

    // Invoices / History
    Route::get('/invoices', [InvoiceController::class, 'index'])->name('invoices.index');
    Route::get('/invoices/{invoice}/print', [InvoiceController::class, 'print'])->name('invoices.print');
});

require __DIR__.'/auth.php';