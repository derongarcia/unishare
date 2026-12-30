<?php

use App\Models\BorrowRequest;
use App\Models\BorrowReview;
use App\Models\ItemCategory;
use App\Models\User;

function makeBorrowForReview(User $owner, User $borrower, string $status = 'completed'): BorrowRequest
{
    $category = ItemCategory::firstOrCreate(['name' => 'Camera']);

    $item = $owner->items()->create([
        'item_category_id' => $category->id, 'name' => 'Kamera', 'condition' => 'good',
        'price_per_day' => 30000, 'deposit' => 100000, 'is_available' => true, 'description' => 'DSLR',
    ]);

    return $borrower->borrowRequests()->create([
        'item_id' => $item->id, 'start_date' => now(), 'end_date' => now()->addDays(2), 'days' => 3,
        'price_per_day' => 30000, 'deposit' => 100000, 'total_price' => 90000, 'status' => $status,
    ]);
}

test('peminjam bisa review pemilik setelah selesai', function () {
    $owner = User::factory()->create();
    $borrower = User::factory()->create();
    $borrow = makeBorrowForReview($owner, $borrower);

    $this->actingAs($borrower)
        ->post(route('borrow-reviews.store', $borrow), ['rating' => 5, 'comment' => 'Barang mulus'])
        ->assertRedirect();

    $this->assertDatabaseHas('borrow_reviews', [
        'borrow_request_id' => $borrow->id, 'reviewer_id' => $borrower->id,
        'reviewee_id' => $owner->id, 'rating' => 5,
    ]);
});

test('pemilik bisa review peminjam', function () {
    $owner = User::factory()->create();
    $borrower = User::factory()->create();
    $borrow = makeBorrowForReview($owner, $borrower);

    $this->actingAs($owner)->post(route('borrow-reviews.store', $borrow), ['rating' => 4]);

    $this->assertDatabaseHas('borrow_reviews', ['reviewer_id' => $owner->id, 'reviewee_id' => $borrower->id]);
});

test('tidak bisa review dua kali', function () {
    $borrower = User::factory()->create();
    $borrow = makeBorrowForReview(User::factory()->create(), $borrower);

    $this->actingAs($borrower)->post(route('borrow-reviews.store', $borrow), ['rating' => 5]);
    $this->actingAs($borrower)->post(route('borrow-reviews.store', $borrow), ['rating' => 1]);

    expect(BorrowReview::count())->toBe(1);
});

test('tidak bisa review sebelum completed', function () {
    $borrower = User::factory()->create();
    $borrow = makeBorrowForReview(User::factory()->create(), $borrower, 'active');

    $this->actingAs($borrower)->post(route('borrow-reviews.store', $borrow), ['rating' => 5]);

    expect(BorrowReview::count())->toBe(0);
});

test('orang luar tidak bisa review', function () {
    $borrow = makeBorrowForReview(User::factory()->create(), User::factory()->create());

    $this->actingAs(User::factory()->create())
        ->post(route('borrow-reviews.store', $borrow), ['rating' => 5])
        ->assertForbidden();
});

test('rating harus 1 sampai 5', function () {
    $borrower = User::factory()->create();
    $borrow = makeBorrowForReview(User::factory()->create(), $borrower);

    $this->actingAs($borrower)
        ->post(route('borrow-reviews.store', $borrow), ['rating' => 6])
        ->assertSessionHasErrors('rating');
});

test('review peminjaman muncul di profil dan detail barang', function () {
    $owner = User::factory()->create();
    $borrower = User::factory()->create();
    $borrow = makeBorrowForReview($owner, $borrower);

    $this->actingAs($borrower)->post(route('borrow-reviews.store', $borrow), ['rating' => 5, 'comment' => 'Pemilik ramah']);

    $this->actingAs($borrower)->get(route('users.show', $owner))->assertSee('Pemilik ramah');
    $this->actingAs($borrower)->get(route('borrowing.show', $borrow->item))->assertSee('Pemilik ramah');
});