<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AuditReportController;
use App\Http\Controllers\Admin\FinanceController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Client\ClientDashboardController;
use App\Http\Controllers\Client\ClientProfileController;
use App\Http\Controllers\Frontend\ContactController;
use App\Models\Client;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

Route::get('/dashboard', function () {
    return view('dashboard');
});

Route::get('/services', function () {
    return view('services');
});

Route::get('/portfolio', function () {
    $projects = Client::latest()->get();
    $total = $projects->count();
    $completed = $projects->where('status', 'completed')->count();
    $inProgress = $projects->where('status', 'active')->count();
    $pending = $projects->where('status', '!=', 'completed')->where('status', '!=', 'active')->count();

    return view('portfolio', compact('projects', 'total', 'completed', 'inProgress', 'pending'));
})->name('portfolio');

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::get('/logout', [LoginController::class, 'logout']);

// Forgot password routes
Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('/reset-password/{token}', [ForgotPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [ForgotPasswordController::class, 'reset'])->name('password.update');

Route::get('/admin/login', [LoginController::class, 'showAdminLoginForm'])->name('admin.login');
Route::post('/admin/login', [LoginController::class, 'adminLogin'])->name('admin.login.post');

Route::get('/client/dashboard', [ClientDashboardController::class, 'index'])->name('client.dashboard');

Route::get('/client/profile', [ClientProfileController::class, 'edit'])->name('client.profile.edit');
Route::put('/client/profile', [ClientProfileController::class, 'update'])->name('client.profile.update');
Route::put('/client/profile/password', [ClientProfileController::class, 'changePassword'])->name('client.profile.password');

Route::get('/admin', [AdminController::class, 'index'])->middleware('auth');

Route::get('/admin/client-detail', [AdminController::class, 'clientDetail'])->name('admin.client-detail.index')->middleware('auth');
Route::get('/admin/client-detail/{id}', [AdminController::class, 'clientDetail'])->name('admin.client-detail')->middleware('auth');
Route::post('/admin/client-detail/{id}/generate-credentials', [AdminController::class, 'generateClientCredentials'])->name('admin.client-detail.generate-credentials')->middleware('auth');
Route::post('/admin/client-detail/{id}/add-target', [AdminController::class, 'addTarget'])->name('admin.client-detail.add-target')->middleware('auth');
Route::post('/admin/client-detail/{id}/targets/{targetId}/update', [AdminController::class, 'updateTarget'])->name('admin.client-detail.update-target')->middleware('auth');
Route::post('/admin/client-detail/{id}/complete', [AdminController::class, 'completeClient'])->name('admin.client-detail.complete')->middleware('auth');

Route::get('/admin/contact-requests', [AdminController::class, 'contactRequests'])->name('admin.contact-requests')->middleware('auth');
Route::post('/admin/contact-requests/{id}/update-status', [AdminController::class, 'updateStatus'])->name('admin.contact-requests.update')->middleware('auth');

Route::get('/report-preview', function () {
    return view('reports.audit-template');
});

Route::get('/admin/clients/{clientId}/targets/{targetId}/reports/create', [AuditReportController::class, 'create'])->name('admin.reports.create')->middleware('auth');
Route::post('/admin/clients/{clientId}/targets/{targetId}/reports', [AuditReportController::class, 'store'])->name('admin.reports.store')->middleware('auth');
Route::get('/admin/reports/{id}', [AuditReportController::class, 'show'])->name('admin.reports.show')->middleware('auth');
Route::get('/admin/reports/{id}/pdf', [AuditReportController::class, 'downloadPdf'])->name('admin.reports.pdf')->middleware('auth');
Route::post('/admin/reports/{id}/evidence', [AuditReportController::class, 'uploadEvidence'])->name('admin.reports.upload-evidence')->middleware('auth');
Route::get('/client/reports/{id}', [AuditReportController::class, 'clientShow'])->name('client.reports.show');
Route::get('/client/reports/{id}/pdf', [AuditReportController::class, 'downloadPdf'])->name('client.reports.pdf');

Route::get('/admin/client-detail/{id}/finance', [FinanceController::class, 'index'])->name('admin.finance.index')->middleware('auth');
Route::get('/admin/client-detail/{id}/finance/create', [FinanceController::class, 'create'])->name('admin.finance.create')->middleware('auth');
Route::post('/admin/client-detail/{id}/finance', [FinanceController::class, 'store'])->name('admin.finance.store')->middleware('auth');
Route::get('/admin/client-detail/{id}/finance/{recordId}/edit', [FinanceController::class, 'edit'])->name('admin.finance.edit')->middleware('auth');
Route::put('/admin/client-detail/{id}/finance/{recordId}', [FinanceController::class, 'update'])->name('admin.finance.update')->middleware('auth');
Route::delete('/admin/client-detail/{id}/finance/{recordId}', [FinanceController::class, 'destroy'])->name('admin.finance.destroy')->middleware('auth');
