<?php

use App\Models\BorrowRequest;
use App\Models\ItemCategory;
use App\Models\User;

function makeMonitorAdmin(): User
{
    $admin = User::factory()->create();
    $admin->role = 'admin';
    $admin->save();

    return $admin;
}

function makeMonitorBorrow(string $itemName, string $status, $endDate): BorrowRequest
{
    $category = ItemCategory::firstOrCreate(['name' => 'Camera']);

    $item = User::factory()->create()->items()->create([
        'item_category_id' => $category->id, 'name' => $itemName, 'condition' => 'good',
        'price_per_day' => 30000, 'deposit' => 0, 'is_available' => true, 'description' => 'x',
    ]);

    return User::factory()->create()->borrowRequests()->create([
        'item_id' => $item->id, 'start_date' => today()->subDays(5), 'end_date' => $endDate, 'days' => 3,
        'price_per_day' => 30000, 'deposit' => 0, 'total_price' => 90000, 'status' => $status,
    ]);
}

test('user biasa tidak bisa membuka monitoring admin', function () {
    $user = User::factory()->create();

    foreach (['admin.borrowings.index', 'admin.transactions.index', 'admin.reports.index', 'admin.reports.export'] as $route) {
        $this->actingAs($user)->get(route($route))->assertForbidden();
    }
});

test('filter terlambat hanya menampilkan peminjaman yang lewat tanggal', function () {
    makeMonitorBorrow('Kamera Telat', 'active', today()->subDay());
    makeMonitorBorrow('Kamera Aman', 'active', today()->addDay());

    $this->actingAs(makeMonitorAdmin())
        ->get(route('admin.borrowings.index', ['status' => 'overdue']))
        ->assertOk()
        ->assertSee('Kamera Telat')
        ->assertDontSee('Kamera Aman');
});

test('detail peminjaman menampilkan transaksinya', function () {
    $borrow = makeMonitorBorrow('Kamera Detail', 'active', today()->addDay());
    $borrow->transactions()->create([
        'user_id' => $borrow->borrower_id, 'type' => 'payment', 'direction' => 'out',
        'amount' => 90000, 'description' => 'Sewa Kamera Detail',
    ]);

    $this->actingAs(makeMonitorAdmin())
        ->get(route('admin.borrowings.show', $borrow))
        ->assertOk()
        ->assertSee('Bayar Sewa');
});

test('report menolak rentang tanggal terbalik', function () {
    $this->actingAs(makeMonitorAdmin())
        ->get(route('admin.reports.index', ['from' => '2026-12-31', 'to' => '2026-12-01']))
        ->assertSessionHasErrors('to');
});

test('export menghasilkan file csv berisi transaksi', function () {
    $borrow = makeMonitorBorrow('Kamera Export', 'active', today()->addDay());
    $borrow->transactions()->create([
        'user_id' => $borrow->borrower_id, 'type' => 'payment', 'direction' => 'out',
        'amount' => 90000, 'description' => 'Sewa Kamera Export',
    ]);

    $response = $this->actingAs(makeMonitorAdmin())->get(route('admin.reports.export'));

    $response->assertOk()->assertDownload();
    expect($response->streamedContent())->toContain('Sewa Kamera Export');
});