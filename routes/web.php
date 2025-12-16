<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DonorController;
use App\Http\Controllers\BloodSearchController;
use App\Http\Controllers\AdminController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

// Authentication routes
Auth::routes();

Route::middleware('auth')->group(function () {
    // Donor routes
    Route::prefix('donor')->name('donor.')->group(function () {
        Route::get('/register', [DonorController::class, 'create'])->name('create');
        Route::post('/register', [DonorController::class, 'store'])->name('store');
        Route::get('/{donor}', [DonorController::class, 'show'])->name('show');
        Route::get('/{donor}/edit', [DonorController::class, 'edit'])->name('edit');
        Route::put('/{donor}', [DonorController::class, 'update'])->name('update');
    });

    // Blood search routes
    Route::prefix('blood')->name('blood.')->group(function () {
        Route::get('/search', [BloodSearchController::class, 'search'])->name('search');
        Route::get('/results', [BloodSearchController::class, 'results'])->name('results');
        Route::get('/api/search', [BloodSearchController::class, 'apiSearch'])->name('api-search');
        Route::get('/{donor}/contact', [BloodSearchController::class, 'getDonorContact'])->name('contact');
    });

    // Admin routes
    Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        
        // Donors management
        Route::prefix('donors')->name('donors.')->group(function () {
            Route::get('/', [AdminController::class, 'donors'])->name('index');
            Route::get('/{donor}', [AdminController::class, 'viewDonor'])->name('show');
            Route::put('/{donor}/status', [AdminController::class, 'updateDonorStatus'])->name('update-status');
            Route::put('/{donor}/eligibility', [AdminController::class, 'updateEligibility'])->name('update-eligibility');
            Route::post('/{donor}/record-donation', [AdminController::class, 'recordDonation'])->name('record-donation');
        });

        // Donations management
        Route::prefix('donations')->name('donations.')->group(function () {
            Route::get('/', [AdminController::class, 'donations'])->name('index');
        });

        // Reports
        Route::get('/reports', [AdminController::class, 'reports'])->name('reports');
    });
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
