<?php

use App\Models\ItemCategory;
use App\Models\User;

function makeDashboardBorrow(User $owner, User $borrower, string $status): void
{
    $category = ItemCategory::firstOrCreate(['name' => 'Camera']);

    $item = $owner->items()->create([
        'item_category_id' => $category->id, 'name' => 'Kamera Dashboard', 'condition' => 'good',
        'price_per_day' => 30000, 'deposit' => 0, 'is_available' => true, 'description' => 'DSLR',
    ]);

    $borrower->borrowRequests()->create([
        'item_id' => $item->id, 'start_date' => today(), 'end_date' => today()->addDay(), 'days' => 2,
        'price_per_day' => 30000, 'deposit' => 0, 'total_price' => 60000, 'status' => $status,
    ]);
}

test('dashboard user menampilkan pinjaman yang sedang berjalan', function () {
    $borrower = User::factory()->create();
    makeDashboardBorrow(User::factory()->create(), $borrower, 'active');

    $this->actingAs($borrower)->get(route('dashboard'))
        ->assertOk()
        ->assertViewHas('borrowedCount', 1)
        ->assertSee('Kamera Dashboard')
        ->assertSee('Kembalikan besok');
});

test('dashboard user tidak menampilkan pinjaman orang lain', function () {
    makeDashboardBorrow(User::factory()->create(), User::factory()->create(), 'active');

    $this->actingAs(User::factory()->create())->get(route('dashboard'))
        ->assertOk()
        ->assertViewHas('borrowedCount', 0)
        ->assertDontSee('Kamera Dashboard');
});

test('admin dashboard menampilkan statistik', function () {
    $admin = User::factory()->create();
    $admin->role = 'admin';   // role tidak ada di $fillable, jadi diisi manual
    $admin->save();

    makeDashboardBorrow(User::factory()->create(), User::factory()->create(), 'pending');

    $this->actingAs($admin)->get(route('admin.dashboard'))
        ->assertOk()
        ->assertSee('Request Pending')
        ->assertSee('Kamera Dashboard');
});

test('user biasa tidak bisa membuka admin dashboard', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('admin.dashboard'))
        ->assertForbidden();
});