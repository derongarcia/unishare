<?php

use App\Models\BorrowRequest;
use App\Models\ItemCategory;
use App\Models\Transaction;
use App\Models\User;

function makeAcceptedBorrow(User $owner, User $borrower): BorrowRequest
{
    $category = ItemCategory::firstOrCreate(['name' => 'Camera']);

    $item = $owner->items()->create([
        'item_category_id' => $category->id, 'name' => 'Kamera', 'condition' => 'good',
        'price_per_day' => 30000, 'deposit' => 100000, 'is_available' => true, 'description' => 'DSLR',
    ]);

    return $borrower->borrowRequests()->create([
        'item_id' => $item->id, 'start_date' => now(), 'end_date' => now()->addDays(2), 'days' => 3,
        'price_per_day' => 30000, 'deposit' => 100000, 'total_price' => 90000, 'status' => 'accepted',
    ]);
}

test('handover mencatat sewa, deposit, dan pendapatan', function () {
    $owner = User::factory()->create();
    $borrower = User::factory()->create();
    $borrow = makeAcceptedBorrow($owner, $borrower);

    $this->actingAs($owner)->patch(route('borrow-requests.update', [$borrow, 'handover']));

    expect($borrower->transactions()->where('type', 'payment')->sum('amount'))->toBe(90000)
        ->and($borrower->transactions()->where('type', 'deposit')->sum('amount'))->toBe(100000)
        ->and($owner->transactions()->where('type', 'income')->sum('amount'))->toBe(90000);
});

test('complete mengembalikan deposit ke peminjam', function () {
    $owner = User::factory()->create();
    $borrower = User::factory()->create();
    $borrow = makeAcceptedBorrow($owner, $borrower);

    $this->actingAs($owner)->patch(route('borrow-requests.update', [$borrow, 'handover']));
    $this->actingAs($borrower)->patch(route('borrow-requests.update', [$borrow, 'return']));
    $this->actingAs($owner)->patch(route('borrow-requests.update', [$borrow, 'complete']));

    expect($borrower->transactions()->where('type', 'refund')->sum('amount'))->toBe(100000)
        ->and(Transaction::count())->toBe(4);
});

test('halaman transaksi menampilkan riwayat milik sendiri', function () {
    $owner = User::factory()->create();
    $borrow = makeAcceptedBorrow($owner, User::factory()->create());
    $this->actingAs($owner)->patch(route('borrow-requests.update', [$borrow, 'handover']));

    $this->actingAs($owner)->get(route('transactions.index'))
        ->assertOk()
        ->assertSee('Pendapatan sewa Kamera');
});

test('tidak bisa melihat transaksi orang lain', function () {
    $owner = User::factory()->create();
    $borrow = makeAcceptedBorrow($owner, User::factory()->create());
    $this->actingAs($owner)->patch(route('borrow-requests.update', [$borrow, 'handover']));

    $trx = $owner->transactions()->first();

    $this->actingAs(User::factory()->create())
        ->get(route('transactions.show', $trx))
        ->assertForbidden();
});

test('filter type yang tidak valid ditolak', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('transactions.index', ['type' => 'hack']))
        ->assertSessionHasErrors('type');
});