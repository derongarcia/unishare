<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'type' => 'nullable|in:' . implode(',', array_keys(Transaction::TYPES)),
        ]);

        $user = $request->user();

        // Ringkasan: ambil semua lalu hitung pakai Collection
        $all = $user->transactions()->get();

        $income      = $all->where('type', 'income')->sum('amount');
        $spending    = $all->where('type', 'payment')->sum('amount');
        $depositHeld = $all->where('type', 'deposit')->sum('amount') - $all->where('type', 'refund')->sum('amount');
        $balance     = $all->where('direction', 'in')->sum('amount') - $all->where('direction', 'out')->sum('amount');

        $thisMonth = $all->where('created_at', '>=', now()->startOfMonth());
        $monthIn   = $thisMonth->where('direction', 'in')->sum('amount');
        $monthOut  = $thisMonth->where('direction', 'out')->sum('amount');

        // history: query + filter + pagination
        $transactions = $user->transactions()
            ->with('borrowRequest.item')
            ->when($request->filled('type'), fn ($query) => $query->where('type', $request->type))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('user.transactions.index', compact(
            'transactions', 'income', 'spending', 'depositHeld', 'balance', 'monthIn', 'monthOut'
        ));
    }

    public function show(Transaction $transaction)
    {
        abort_unless($transaction->user_id === auth()->id(), 403);

        $transaction->load('borrowRequest.item.user', 'borrowRequest.borrower');

        return view('user.transactions.show', compact('transaction'));
    }
}