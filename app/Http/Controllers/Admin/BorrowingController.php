<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BorrowRequest;
use Illuminate\Http\Request;

class BorrowingController extends Controller
{
    public const STATUSES = ['pending', 'accepted', 'rejected', 'cancelled', 'active', 'returned', 'completed', 'overdue'];

    public function index(Request $request)
    {
        $request->validate(['status' => 'nullable|in:' . implode(',', self::STATUSES)]);

        $borrows = BorrowRequest::with(['item.user', 'borrower'])
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->where(function ($q) use ($request) {
                    $q->whereHas('item', fn ($i) => $i->where('name', 'like', "%{$request->search}%"))
                      ->orWhereHas('borrower', fn ($u) => $u->where('name', 'like', "%{$request->search}%"));
                });
            })
            ->when($request->status === 'overdue', function ($query) {
                $query->where('status', 'active')->whereDate('end_date', '<', today());
            })
            ->when($request->filled('status') && $request->status !== 'overdue',
                fn ($query) => $query->where('status', $request->status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.borrowings.index', compact('borrows'));
    }

    public function show(BorrowRequest $borrowRequest)
    {
        $borrowRequest->load(['item.user', 'item.category', 'borrower', 'transactions.user', 'reviews.reviewer']);

        return view('admin.borrowings.show', ['borrow' => $borrowRequest]);
    }
}