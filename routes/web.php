<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\LoginController; 
use App\Http\Controllers\DonorFormController;
use App\Http\Controllers\RecipientFormController;
use App\Http\Controllers\AdminDashboardController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AdminViewController;
use App\Http\Controllers\AdminDonorViewController;
use App\Http\Controllers\PasswordController;





// ==========================================
// 1. PUBLIC PAGES
// ==========================================

Route::get('/', function () {
    return view('homepage');
});

Route::get('/mission', function () {
    return view('mission');
});

Route::get('/faq', function () {
    return view('faq');
});

Route::get('/register', function () {
    return view('register'); 
});

// ✅ Handle form submit (POST)
Route::post('/register', [RegisterController::class, 'store'])->name('register.store');


Route::get('/success', function () {
    return view('success');
});

// Informational Pages
Route::get('/alert-match', function () { return view('alert-match'); });
Route::get('/medical-review', function () { return view('medical-review'); });
Route::get('/consent-docs', function () { return view('consent-docs'); });
Route::get('/coming-soon', function () { return view('coming-soon'); });


// ==========================================
// 2. LOGIN FLOW (New Structure)
// ==========================================

// A. Main Selection Page (The buttons page)
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

// B. Donor Login
Route::get('/donor-login', function () {
    return view('auth.donor-login');
})->name('login.donor');

// ✅ Donor Login POST uses controller (role-checked)
Route::post('/donor-login', [LoginController::class, 'donorLogin'])
    ->name('login.donor.post');

// C. Recipient Login
Route::get('/recipient-login', function () {
    return view('auth.recipient-login');
})->name('login.recipient');

// ✅ Recipient Login POST uses controller (role-checked)
Route::post('/recipient-login', [LoginController::class, 'recipientLogin'])
    ->name('login.recipient.post');


// ==========================================
// 3. DASHBOARDS
// ==========================================

// Route for Donor Dashboard
Route::get('/donor/dashboard', function () {
    return view('dashboard.donor');
})->name('donor.dashboard');

Route::get('/donor/form', function () {
    return view('dashboard.donor-form');
})->name('donor.form');

Route::get('/donor/submitted', function () {
    return view('dashboard.d-after-submitting');
})->name('donor.submitted');

Route::get('/recipient/dashboard', function () {
    return view('dashboard.recipient'); 
})->name('recipient.dashboard');

Route::get('/recipient/form', function () {
    return view('dashboard.recipient-form');
})->name('recipient.form');

// Recipient Submitted (Success Page)
Route::get('/recipient/submitted', function () {
    return view('dashboard.r-after-submitting');
})->name('recipient.submitted');

Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect()->route('login');
})->name('logout');



// ==========================================
// 4. ADMIN ROUTES
// ==========================================

// 1. Admin Login Page
Route::get('/admin/login', function () {
    return view('auth.admin-login');
})->name('admin.login');

// ✅ Admin Login POST uses controller (role-checked)
Route::post('/admin/login', [LoginController::class, 'adminLogin'])
    ->name('admin.login.post');

// 2. Admin Dashboard Route
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])
    ->name('admin.dashboard')
    ->middleware(['auth', 'role:admin']);


Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/admin/donors', [AdminViewController::class, 'donors'])
        ->name('admin.donors');

    // ✅ reject donation row (soft delete) by organdonated_id
    Route::delete('/admin/donations/{organdonated_id}/reject', [AdminViewController::class, 'rejectDonation'])
    ->name('admin.donations.reject')
    ->middleware(['auth', 'role:admin']);


    Route::get('/admin/recipients', [AdminViewController::class, 'recipients'])
    ->name('admin.recipients');

Route::post('/admin/recipients/{receiver_id}/complete', [AdminViewController::class, 'completeRecipient'])
    ->name('admin.recipients.complete')
    ->middleware(['auth', 'role:admin']);


});

Route::post('/donor/form', [DonorFormController::class, 'store'])->name('donor.form.store');

Route::get('/recipient/form', function () {
    return view('dashboard.recipient-form');
})->name('recipient.form');

Route::post('/recipient/form', [RecipientFormController::class, 'store'])
    ->name('recipient.form.store');


Route::middleware('guest')->group(function () {
    Route::get('/forgot-password', [PasswordController::class, 'showForgot'])->name('password.request');
    Route::post('/forgot-password', [PasswordController::class, 'sendResetLink'])->name('password.email');

    Route::get('/reset-password/{token}', [PasswordController::class, 'showReset'])->name('password.reset');
    Route::post('/reset-password', [PasswordController::class, 'reset'])->name('password.update');

    Route::get('/email-sent', [PasswordController::class, 'emailSent'])->name('password.sent');
});





