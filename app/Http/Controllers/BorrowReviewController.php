<?php

namespace App\Http\Controllers;

use App\Models\BorrowRequest;
use Illuminate\Http\Request;

class BorrowReviewController extends Controller
{
    public function store(Request $request, BorrowRequest $borrowRequest)
    {
        $user = $request->user();
        $borrowRequest->load('item');

        $ownerId    = $borrowRequest->item->user_id;
        $borrowerId = $borrowRequest->borrower_id;

        // hanya pemilik atau peminjam
        abort_unless(in_array($user->id, [$ownerId, $borrowerId]), 403);

        if ($borrowRequest->status !== 'completed') {
            return back()->with('error', 'Review hanya bisa diberikan setelah peminjaman selesai.');
        }

        if ($borrowRequest->reviews()->where('reviewer_id', $user->id)->exists()) {
            return back()->with('error', 'Kamu sudah memberi review untuk peminjaman ini.');
        }

        $validated = $request->validate([
            'rating'  => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        $borrowRequest->reviews()->create([
            'reviewer_id' => $user->id,
            'reviewee_id' => $user->id === $ownerId ? $borrowerId : $ownerId,   // yang dinilai = pihak lawan
            'rating'      => $validated['rating'],
            'comment'     => $validated['comment'] ?? null,
        ]);

        return back()->with('success', 'Terima kasih, review berhasil dikirim.');
    }
}