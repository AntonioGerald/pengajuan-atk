<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\AtkRequestController;
use App\Http\Controllers\Admin\AtkItemController;
use App\Http\Controllers\Admin\AtkRequestAdminController;
use App\Http\Controllers\Admin\TeamController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\VerifyEmailController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Ketua\AtkRequestReviewController;
use App\Http\Controllers\Operator\AtkRequestProcessController;
use App\Http\Controllers\StockMovementController;
use App\Models\Item;

Route::get('/', [WelcomeController::class, 'index'])->name('welcome');

// Autentikasi admin
Route::get('/login', [AuthenticatedSessionController::class, 'create'])
    ->middleware('guest')
    ->name('login');

Route::post('/login', [AuthenticatedSessionController::class, 'store'])
    ->middleware('guest');

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

// Dashboard admin sederhana (nanti bisa dikembangkan)
Route::get('/dashboard', function () {
    $items = Item::query()
        ->orderBy('nama')
        ->get();

    return view('dashboard', compact('items'));
})->middleware('auth')->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::put('/password', [PasswordController::class, 'update'])->name('password.update');

    Route::get('/verify-email', EmailVerificationPromptController::class)->name('verification.notice');
    Route::post('/email/verification-notification', [EmailVerificationNotificationController::class, 'store'])->name('verification.send');
    Route::get('/verify-email/{id}/{hash}', VerifyEmailController::class)
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');
});

// Requester: pengajuan ATK
Route::middleware(['auth', 'role:user,ketua,kepala'])->group(function () {
    Route::get('/atk-requests', [AtkRequestController::class, 'index'])->name('atk-requests.index');
    Route::get('/atk-requests/create', [AtkRequestController::class, 'create'])->name('atk-requests.create');
    Route::post('/atk-requests', [AtkRequestController::class, 'store'])->name('atk-requests.store');
    Route::get('/atk-requests/{atkRequest}', [AtkRequestController::class, 'show'])->name('atk-requests.show');

    Route::get('/atk-requests/{atkRequest}/edit', [AtkRequestController::class, 'edit'])->name('atk-requests.edit');
    Route::put('/atk-requests/{atkRequest}', [AtkRequestController::class, 'update'])->name('atk-requests.update');
    Route::delete('/atk-requests/{atkRequest}', [AtkRequestController::class, 'destroy'])->name('atk-requests.destroy');
    Route::post('/atk-requests/{atkRequest}/submit', [AtkRequestController::class, 'submit'])->name('atk-requests.submit');
});

// Ketua: approval / rejection
Route::middleware(['auth', 'role:ketua'])->prefix('ketua')->name('ketua.')->group(function () {
    Route::get('atk-requests', [AtkRequestReviewController::class, 'index'])->name('atk-requests.index');
    Route::get('atk-requests/{atkRequest}', [AtkRequestReviewController::class, 'show'])->name('atk-requests.show');
    Route::post('atk-requests/{atkRequest}/approve', [AtkRequestReviewController::class, 'approve'])->name('atk-requests.approve');
    Route::post('atk-requests/{atkRequest}/reject', [AtkRequestReviewController::class, 'reject'])->name('atk-requests.reject');
});

// Operator: processing + stok movements
Route::middleware(['auth', 'role:operator'])->prefix('operator')->name('operator.')->group(function () {
    Route::get('atk-requests', [AtkRequestProcessController::class, 'index'])->name('atk-requests.index');
    Route::get('atk-requests/export/excel', [AtkRequestProcessController::class, 'exportExcel'])->name('atk-requests.export.excel');
    Route::get('atk-requests/export/pdf', [AtkRequestProcessController::class, 'exportPdf'])->name('atk-requests.export.pdf');
    Route::get('atk-requests/{atkRequest}', [AtkRequestProcessController::class, 'show'])->name('atk-requests.show');
    Route::post('atk-requests/{atkRequest}/process', [AtkRequestProcessController::class, 'process'])->name('atk-requests.process');
    Route::post('atk-requests/{atkRequest}/reject', [AtkRequestProcessController::class, 'reject'])->name('atk-requests.reject');
});

// Admin: master data items
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('atk-items', AtkItemController::class)->except(['show']);

    Route::get('atk-requests', [AtkRequestAdminController::class, 'index'])->name('atk-requests.index');
    Route::get('atk-requests/export/excel', [AtkRequestAdminController::class, 'exportExcel'])->name('atk-requests.export.excel');
    Route::get('atk-requests/export/pdf', [AtkRequestAdminController::class, 'exportPdf'])->name('atk-requests.export.pdf');
    Route::get('atk-requests/export/sql', [AtkRequestAdminController::class, 'exportSql'])->name('atk-requests.export.sql');
    Route::get('atk-requests/{atkRequest}', [AtkRequestAdminController::class, 'show'])->name('atk-requests.show');
    Route::delete('atk-requests/{atkRequest}', [AtkRequestAdminController::class, 'destroy'])->name('atk-requests.destroy');

    Route::resource('users', UserController::class);
    Route::resource('teams', TeamController::class);
});

// Stok: mutasi (admin + operator)
Route::middleware(['auth', 'role:admin,operator'])->prefix('stok')->name('stok.')->group(function () {
    Route::get('/', [StockMovementController::class, 'index'])->name('index');
    Route::get('mutasi/create', [StockMovementController::class, 'createBulk'])->name('mutasi.create');
    Route::post('mutasi', [StockMovementController::class, 'store'])->name('mutasi.store');
    Route::post('mutasi-bulk', [StockMovementController::class, 'storeBulk'])->name('mutasi.bulk');
});

// Stok exports: admin + operator (Excel/PDF)
Route::middleware(['auth', 'role:admin,operator'])->prefix('stok')->name('stok.')->group(function () {
    Route::get('export/excel', [StockMovementController::class, 'exportExcel'])->name('export.excel');
    Route::get('export/pdf', [StockMovementController::class, 'exportPdf'])->name('export.pdf');
});

// Stok exports: admin only (SQL)
Route::middleware(['auth', 'role:admin'])->prefix('stok')->name('stok.')->group(function () {
    Route::get('export/sql', [StockMovementController::class, 'exportSql'])->name('export.sql');
});
