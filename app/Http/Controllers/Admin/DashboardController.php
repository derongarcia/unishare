<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BorrowRequest;
use App\Models\Item;
use App\Models\Skill;
use App\Models\Transaction;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            ['label' => 'Total Users',        'value' => User::where('role', 'user')->count()],
            ['label' => 'Skills Aktif',       'value' => Skill::where('is_active', true)->count()],
            ['label' => 'Items',              'value' => Item::count()],
            ['label' => 'Peminjaman Aktif',   'value' => BorrowRequest::where('status', 'active')->count()],
            ['label' => 'Request Pending',    'value' => BorrowRequest::where('status', 'pending')->count()],
            ['label' => 'Terlambat',          'value' => BorrowRequest::where('status', 'active')->whereDate('end_date', '<', today())->count()],
            ['label' => 'Total Nilai Sewa',   'value' => Item::rupiah(Transaction::where('type', 'payment')->sum('amount'))],
            ['label' => 'Transaksi Bulan Ini', 'value' => Transaction::where('created_at', '>=', now()->startOfMonth())->count()],
        ];

        $latestUsers = User::where('role', 'user')->latest()->take(5)->get();

        $latestBorrows = BorrowRequest::with(['item', 'borrower'])->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'latestUsers', 'latestBorrows'));
    }
}