<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\SkillController as AdminSkillController;
use App\Http\Controllers\Admin\ItemController as AdminItemController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\BorrowingController as AdminBorrowingController;
use App\Http\Controllers\Admin\TransactionController as AdminTransactionController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\BorrowReviewController;
use App\Http\Controllers\BorrowingController;
use App\Http\Controllers\BorrowRequestController;
use App\Http\Controllers\ExchangeRequestController;
use App\Http\Controllers\SkillController;
use App\Http\Controllers\SkillReviewController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

Route::redirect('/', '/login')->name('home');

Route::middleware(['auth'])->group(function () {
Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
    // ===== Skill Swap =====
    Route::get('skills', [SkillController::class, 'index'])->name('skills.index');
    Route::post('skills', [SkillController::class, 'store'])->name('skills.store');
    Route::view('skills/add', 'user.skills.add')->name('skills.add');
    Route::redirect('skills/exchange', 'skills/requests')->name('skills.exchange');
    Route::get('skills/requests', [ExchangeRequestController::class, 'index'])->name('skills.requests');
    Route::get('skills/sessions', [ExchangeRequestController::class, 'sessions'])->name('skills.sessions');
    Route::get('skills/{skill}', [SkillController::class, 'show'])->name('skills.show');
    Route::get('skills/{skill}/edit', [SkillController::class, 'edit'])->name('skills.edit');
    Route::put('skills/{skill}', [SkillController::class, 'update'])->name('skills.update');
    Route::delete('skills/{skill}', [SkillController::class, 'destroy'])->name('skills.destroy');
    Route::post('skills/{skill}/request', [ExchangeRequestController::class, 'store'])->name('skills.request');

    Route::patch('exchange-requests/{exchangeRequest}', [ExchangeRequestController::class, 'updateStatus'])->name('exchange-requests.update');
    Route::patch('exchange-requests/{exchangeRequest}/cancel', [ExchangeRequestController::class, 'cancel'])->name('exchange-requests.cancel');
    Route::post('exchange-requests/{exchangeRequest}/schedule', [ExchangeRequestController::class, 'schedule'])->name('exchange-requests.schedule');
    Route::post('exchange-requests/{exchangeRequest}/reviews', [SkillReviewController::class, 'store'])->name('exchange-reviews.store');
    Route::patch('exchange-sessions/{session}/confirm', [ExchangeRequestController::class, 'confirmCompletion'])->name('exchange-sessions.confirm');

// ===== Borrowing =====
    Route::get('borrowing', [BorrowingController::class, 'index'])->name('borrowing.index');
    Route::get('borrowing/create', [BorrowingController::class, 'create'])->name('borrowing.create');
    Route::post('borrowing', [BorrowingController::class, 'store'])->name('borrowing.store');
    Route::get('borrowing/my', [BorrowRequestController::class, 'mine'])->name('borrowing.my');
    Route::get('borrowing/incoming', [BorrowRequestController::class, 'incoming'])->name('borrowing.incoming');
    Route::get('borrowing/{item}', [BorrowingController::class, 'show'])->name('borrowing.show');
    Route::get('borrowing/{item}/edit', [BorrowingController::class, 'edit'])->name('borrowing.edit');
    Route::put('borrowing/{item}', [BorrowingController::class, 'update'])->name('borrowing.update');
    Route::delete('borrowing/{item}', [BorrowingController::class, 'destroy'])->name('borrowing.destroy');
    Route::get('borrowing/{item}/request', [BorrowRequestController::class, 'create'])->name('borrowing.request');
    Route::post('borrowing/{item}/request', [BorrowRequestController::class, 'store'])->name('borrowing.submit');
    Route::patch('borrow-requests/{borrowRequest}/{action}', [BorrowRequestController::class, 'update'])->whereIn('action', array_keys(\App\Models\BorrowRequest::ACTIONS))->name('borrow-requests.update');
    Route::post('borrow-requests/{borrowRequest}/reviews', [BorrowReviewController::class, 'store'])->name('borrow-reviews.store');

    //===== Profile =====
    Route::get('profile', [ProfileController::class, 'show'])->name('profile');
    Route::get('profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::get('users/{user}', [ProfileController::class, 'show'])->name('users.show');

    Route::redirect('settings', 'profile/edit');

    Route::get('transactions', [TransactionController::class, 'index'])->name('transactions.index');
    Route::get('transactions/{transaction}', [TransactionController::class, 'show'])->name('transactions.show');

    Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
    Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');
});


// ==== Admin ====
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::get('users', [AdminUserController::class, 'index'])->name('users.index');
    Route::get('users/{user}', [AdminUserController::class, 'show'])->name('users.show');
    Route::delete('users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');

    Route::get('skills', [AdminSkillController::class, 'index'])->name('skills.index');
    Route::patch('skills/{skill}/toggle', [AdminSkillController::class, 'toggle'])->name('skills.toggle');
    Route::delete('skills/{skill}', [AdminSkillController::class, 'destroy'])->name('skills.destroy');

    Route::get('items', [AdminItemController::class, 'index'])->name('items.index');
    Route::patch('items/{item}/toggle', [AdminItemController::class, 'toggle'])->name('items.toggle');
    Route::delete('items/{item}', [AdminItemController::class, 'destroy'])->name('items.destroy');

    Route::resource('categories', AdminCategoryController::class)->except(['create', 'show']);

    Route::get('borrowings', [AdminBorrowingController::class, 'index'])->name('borrowings.index');
    Route::get('borrowings/{borrowRequest}', [AdminBorrowingController::class, 'show'])->name('borrowings.show');

    Route::get('transactions', [AdminTransactionController::class, 'index'])->name('transactions.index');

    Route::get('reports', [AdminReportController::class, 'index'])->name('reports.index');
    Route::get('reports/export', [AdminReportController::class, 'export'])->name('reports.export');
    });

require __DIR__.'/auth.php';