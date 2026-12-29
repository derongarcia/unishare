<?php

use App\Models\Item;
use App\Models\ItemCategory;
use App\Models\User;

function makeItem(User $user, array $override = []): Item
{
    $category = ItemCategory::firstOrCreate(['name' => 'Electronics']);

    return $user->items()->create(array_merge([
        'item_category_id' => $category->id,
        'name'             => 'Kamera',
        'condition'        => 'good',
        'price_per_day'    => 30000,
        'deposit'          => 100000,
        'is_available'     => true,
        'description'      => 'Kamera DSLR',
    ], $override));
}

test('user bisa menambah barang', function () {
    $user     = User::factory()->create();
    $category = ItemCategory::create(['name' => 'Books']);

    $this->actingAs($user)->post(route('borrowing.store'), [
        'name' => 'Buku Kalkulus', 'item_category_id' => $category->id, 'condition' => 'good',
        'price_per_day' => 0, 'deposit' => 0, 'description' => 'Buku semester 1', 'is_available' => 1,
    ])->assertRedirect(route('borrowing.index'));

    $this->assertDatabaseHas('items', ['user_id' => $user->id, 'name' => 'Buku Kalkulus']);
});

test('validasi barang', function () {
    $this->actingAs(User::factory()->create())
        ->post(route('borrowing.store'), ['price_per_day' => -5])
        ->assertSessionHasErrors(['name', 'item_category_id', 'condition', 'price_per_day', 'description']);
});

test('user lain tidak bisa edit atau hapus barang', function () {
    $item  = makeItem(User::factory()->create());
    $other = User::factory()->create();

    $this->actingAs($other)->get(route('borrowing.edit', $item))->assertForbidden();
    $this->actingAs($other)->delete(route('borrowing.destroy', $item))->assertForbidden();
    $this->assertDatabaseHas('items', ['id' => $item->id]);
});

test('filter kategori dan harga', function () {
    $owner = User::factory()->create();
    makeItem($owner, ['name' => 'Barang Murah', 'price_per_day' => 5000]);
    makeItem($owner, ['name' => 'Barang Mahal', 'price_per_day' => 90000]);

    $this->actingAs(User::factory()->create())
        ->get(route('borrowing.index', ['max_price' => 10000]))
        ->assertSee('Barang Murah')
        ->assertDontSee('Barang Mahal');
});

test('tidak bisa request barang sendiri', function () {
    $owner = User::factory()->create();
    $item  = makeItem($owner);

    $this->actingAs($owner)->get(route('borrowing.request', $item))->assertForbidden();
});