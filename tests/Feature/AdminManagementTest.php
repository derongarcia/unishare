<?php

use App\Models\Item;
use App\Models\ItemCategory;
use App\Models\User;

function makeAdminUser(): User
{
    $admin = User::factory()->create();
    $admin->role = 'admin';
    $admin->save();

    return $admin;
}

function makeAdminItem(User $owner): Item
{
    $category = ItemCategory::firstOrCreate(['name' => 'Camera']);

    return $owner->items()->create([
        'item_category_id' => $category->id, 'name' => 'Kamera Admin', 'condition' => 'good',
        'price_per_day' => 30000, 'deposit' => 0, 'is_available' => true, 'description' => 'DSLR',
    ]);
}

test('user biasa tidak bisa membuka halaman admin', function () {
    $user = User::factory()->create();

    foreach (['admin.users.index', 'admin.skills.index', 'admin.items.index', 'admin.categories.index'] as $route) {
        $this->actingAs($user)->get(route($route))->assertForbidden();
    }
});

test('admin bisa mencari user', function () {
    User::factory()->create(['name' => 'Budi Santoso']);
    User::factory()->create(['name' => 'Citra Lestari']);

    $this->actingAs(makeAdminUser())
        ->get(route('admin.users.index', ['search' => 'Budi']))
        ->assertOk()
        ->assertSee('Budi Santoso')
        ->assertDontSee('Citra Lestari');
});

test('admin bisa menghapus user biasa', function () {
    $user = User::factory()->create();

    $this->actingAs(makeAdminUser())->delete(route('admin.users.destroy', $user));

    $this->assertDatabaseMissing('users', ['id' => $user->id]);
});

test('admin tidak bisa menghapus admin', function () {
    $admin = makeAdminUser();

    $this->actingAs($admin)->delete(route('admin.users.destroy', $admin));

    $this->assertDatabaseHas('users', ['id' => $admin->id]);
});

test('admin bisa menyembunyikan skill', function () {
    $skill = User::factory()->create()->skills()->create([
        'skill_name' => 'Python', 'category' => 'Programming', 'experience_level' => 'beginner',
    ]);

    $this->actingAs(makeAdminUser())->patch(route('admin.skills.toggle', $skill));

    expect($skill->fresh()->is_active)->toBeFalse();
});

test('barang dengan peminjaman berjalan tidak bisa dihapus', function () {
    $item = makeAdminItem(User::factory()->create());
    User::factory()->create()->borrowRequests()->create([
        'item_id' => $item->id, 'start_date' => today(), 'end_date' => today()->addDay(), 'days' => 2,
        'price_per_day' => 30000, 'deposit' => 0, 'total_price' => 60000, 'status' => 'active',
    ]);

    $this->actingAs(makeAdminUser())->delete(route('admin.items.destroy', $item));

    $this->assertDatabaseHas('items', ['id' => $item->id]);
});

test('admin bisa menambah kategori dan nama harus unik', function () {
    $admin = makeAdminUser();

    $this->actingAs($admin)->post(route('admin.categories.store'), ['name' => 'Laptop']);
    $this->assertDatabaseHas('item_categories', ['name' => 'Laptop']);

    $this->actingAs($admin)
        ->post(route('admin.categories.store'), ['name' => 'Laptop'])
        ->assertSessionHasErrors('name');
});

test('kategori yang dipakai barang tidak bisa dihapus', function () {
    $item = makeAdminItem(User::factory()->create());

    $this->actingAs(makeAdminUser())->delete(route('admin.categories.destroy', $item->category));

    $this->assertDatabaseHas('item_categories', ['id' => $item->item_category_id]);
});