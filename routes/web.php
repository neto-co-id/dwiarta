<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InvoicePdfController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\ServiceController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/portofolio', PortfolioController::class)->name('portfolio.index');
Route::get('/layanan', ServiceController::class)->name('services.index');
Route::get('/kontak', [ContactController::class, 'index'])->name('contact.index');
Route::post('/kontak', [ContactController::class, 'submit'])->name('contact.submit');

Route::middleware(['auth'])->group(function () {
    Route::get('/invoices/{invoice}/pdf', [InvoicePdfController::class, 'stream'])->name('invoices.pdf.stream');
    Route::get('/invoices/{invoice}/download', [InvoicePdfController::class, 'download'])->name('invoices.pdf.download');
});

Route::get('{slug}', [PageController::class, 'show'])
    ->where('slug', '[a-z0-9][a-z0-9\-/]*')
    ->name('page.show');
