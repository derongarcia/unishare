<?php

use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;
use App\Http\Controllers\SkillController;
use App\Http\Controllers\ExchangeRequestController;
use App\Http\Controllers\SkillReviewController;

Route::get('/', function () {
    return view('auth.auth');
})->name('home');

Route::group([],function(){
    Route::view('dashboard', 'user.dashboard')->name('dashboard');

    // Skill Swap
    Route::middleware(['auth'])->group(function () {
        Route::get('/skills', [SkillController::class, 'index'])->name('skills.index');
        Route::post('/skills', [SkillController::class, 'store'])->name('skills.store');
        Route::view('/skills/exchange', 'user.skills.exchange')->name('skills.exchange');
        Route::view('skills/add', 'user.skills.add')->name('skills.add');
        Route::get('/skills/{skill}/edit', [SkillController::class, 'edit'])->name('skills.edit');
        Route::put('/skills/{skill}', [SkillController::class, 'update'])->name('skills.update');
        Route::delete('/skills/{skill}', [SkillController::class, 'destroy'])->name('skills.destroy');
    });

    Route::view('borrowing', 'user.borrowing.index')->name('borrowing.index');

    Route::get('/profile', function () {
        $user = auth()->user();

        $reviews = $user->receivedReviews()->with('reviewer')->latest()->get();
        $averageRating = $user->receivedReviews()->avg('rating');
        $totalReviews = $user->receivedReviews()->count();

        return view('user.profile.index', compact('user','reviews','averageRating','totalReviews'));
    })->middleware('auth')->name('profile');

    Route::view('transactions', 'user.transactions.index')->name('transactions.index');

    Route::get('transactions/{id}', function (int $id) {
        return view('user.transactions.show', ['id' => $id]);
    })->whereNumber('id')->name('transactions.show');
});


Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
    Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');
});

Route::middleware(['auth'])->group(function () {
    Route::post('/skills/{skill}/request', [ExchangeRequestController::class, 'store'])->name('skills.request');
    Route::get('/skills/requests', [ExchangeRequestController::class, 'index'])->name('skills.requests');
    Route::patch('/exchange-requests/{exchangeRequest}', [ExchangeRequestController::class, 'updateStatus'])->name('exchange-requests.update');
    Route::post('/exchange-requests/{exchangeRequest}/schedule', [ExchangeRequestController::class, 'schedule'])->name('exchange-requests.schedule');
    Route::get('/skills/sessions', [ExchangeRequestController::class, 'sessions'])->name('skills.sessions');
    Route::patch('/exchange-sessions/{session}/confirm', [ExchangeRequestController::class, 'confirmCompletion'])->name('exchange-sessions.confirm');    
    Route::post('/exchange-requests/{exchangeRequest}/reviews', [SkillReviewController::class, 'store'])->name('exchange-reviews.store');
});

require __DIR__.'/auth.php';
