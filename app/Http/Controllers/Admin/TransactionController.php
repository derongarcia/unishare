<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'type' => 'nullable|in:' . implode(',', array_keys(Transaction::TYPES)),
        ]);

        $transactions = Transaction::with(['user', 'borrowRequest.item'])
            ->when($request->filled('type'), fn ($q) => $q->where('type', $request->type))
            ->when($request->filled('search'),
                fn ($q) => $q->whereHas('user', fn ($u) => $u->where('name', 'like', "%{$request->search}%")))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        // Ringkasan seluruh platform
        $summary = [
            'Total Nilai Sewa'  => Item::rupiah(Transaction::where('type', 'payment')->sum('amount')),
            'Deposit Ditahan'   => Item::rupiah(
                Transaction::where('type', 'deposit')->sum('amount') - Transaction::where('type', 'refund')->sum('amount')
            ),
            'Jumlah Transaksi'  => Transaction::count(),
        ];

        return view('admin.transactions.index', compact('transactions', 'summary'));
    }
}