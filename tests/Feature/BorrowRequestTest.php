<?php

use App\Models\BorrowRequest;
use App\Models\Item;
use App\Models\ItemCategory;
use App\Models\User;

function makeBorrowItem(User $owner): Item
{
    $category = ItemCategory::firstOrCreate(['name' => 'Camera']);

    return $owner->items()->create([
        'item_category_id' => $category->id, 'name' => 'Kamera', 'condition' => 'good',
        'price_per_day' => 30000, 'deposit' => 100000, 'is_available' => true, 'description' => 'DSLR',
    ]);
}

function sendRequest($test, User $borrower, Item $item): BorrowRequest
{
    $test->actingAs($borrower)->post(route('borrowing.submit', $item), [
        'borrow_start' => now()->toDateString(),
        'borrow_end'   => now()->addDays(2)->toDateString(),
    ]);

    return BorrowRequest::latest('id')->first();
}

test('request tersimpan dengan harga dan total yang benar', function () {
    $item   = makeBorrowItem(User::factory()->create());
    $borrow = sendRequest($this, User::factory()->create(), $item);

    expect($borrow->status)->toBe('pending')
        ->and($borrow->days)->toBe(3)
        ->and($borrow->total_price)->toBe(90000)
        ->and($borrow->totalWithDeposit())->toBe(190000);
});

test('alur lengkap sampai completed', function () {
    $owner    = User::factory()->create();
    $borrower = User::factory()->create();
    $borrow   = sendRequest($this, $borrower, makeBorrowItem($owner));

    foreach ([[$owner, 'accept', 'accepted'], [$owner, 'handover', 'active'],
              [$borrower, 'return', 'returned'], [$owner, 'complete', 'completed']] as [$user, $action, $status]) {
        $this->actingAs($user)->patch(route('borrow-requests.update', [$borrow, $action]));
        expect($borrow->fresh()->status)->toBe($status);
    }
});

test('peminjam tidak bisa menerima request sendiri', function () {
    $borrower = User::factory()->create();
    $borrow   = sendRequest($this, $borrower, makeBorrowItem(User::factory()->create()));

    $this->actingAs($borrower)->patch(route('borrow-requests.update', [$borrow, 'accept']))->assertForbidden();
});

test('aksi dari status yang salah ditolak', function () {
    $owner  = User::factory()->create();
    $borrow = sendRequest($this, User::factory()->create(), makeBorrowItem($owner));

    // belum accepted, jadi tidak bisa langsung complete
    $this->actingAs($owner)->patch(route('borrow-requests.update', [$borrow, 'complete']))->assertForbidden();
});

test('barang yang sudah diterima jadi booked dan tidak bisa di-request lagi', function () {
    $owner = User::factory()->create();
    $item  = makeBorrowItem($owner);
    $borrow = sendRequest($this, User::factory()->create(), $item);
    $this->actingAs($owner)->patch(route('borrow-requests.update', [$borrow, 'accept']));

    $this->actingAs(User::factory()->create())->get(route('borrowing.request', $item))->assertForbidden();
});