<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ExchangeRequest;
use App\Models\SkillReview;

class SkillReviewController extends Controller
{
    public function store(Request $request, ExchangeRequest $exchangeRequest) {
        $user = $request->user();

        if ($exchangeRequest->status !== 'completed') {
            return back()->with('error', 'You can only review completed exchanges.');
        }

        $ownerId = $exchangeRequest->skill->user_id;
        $requesterId = $exchangeRequest->requester_id;

        if ($user->id !== $ownerId && $user->id !== $requesterId) {
            abort(403);
        }

        $revieweeId = $user->id === $ownerId ? $requesterId : $ownerId;
        $alreadyReviewed = SkillReview::where('exchange_request_id', $exchangeRequest->id)->where('reviewer_id', $user->id)->exists();

        if ($alreadyReviewed) {
            return back()->with('error', 'You have already reviewed this exchange.');
        }

        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        SkillReview::create([
            'exchange_request_id' => $exchangeRequest->id,
            'reviewer_id' => $user->id,
            'reviewee_id' => $revieweeId,
            'rating' => $validated['rating'],
            'comment' => $validated['comment'] ?? null,
        ]);

        return back()->with('success', 'Your review has been submitted successfully!');
    }
}