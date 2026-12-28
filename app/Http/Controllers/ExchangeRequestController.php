<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Skill;
use App\Models\ExchangeRequest;
use App\Models\ExchangeSession;

class ExchangeRequestController extends Controller
{
    public function store(Request $request, Skill $skill){
        $user = $request->user();

        // gbs req skill sendiri
        if ($skill->user_id === $user->id) {
            return back()->with('error', 'You cannot request your own skill.');
        }

        if (!$skill->is_active) {
            return back()->with('error', 'This skill is no longer available.');
        }

        // gbs dupe request pending
        $existingRequest = ExchangeRequest::where('requester_id', $user->id)->where('skill_id', $skill->id)->where('status', 'pending')->exists();

        if ($existingRequest) {
            return back()->with('error', 'You already sent a request for this skill.');
        }

        $validated = $request->validate([
            'message' => 'nullable|string|max:1000',
        ]);

        ExchangeRequest::create([
            'requester_id' => $user->id,
            'skill_id' => $skill->id,
            'status' => 'pending',
            'message' => $validated['message'] ?? null,
        ]);

        return back()->with('success', 'Exchange request sent successfully!');
    }

    # untuk lihat req yg masuk
    public function index()
    {
        // Request yang diterima
        $incomingRequests = ExchangeRequest::with(['requester', 'skill'])
            ->whereHas('skill', fn ($query) => $query->where('user_id', auth()->id()))
            ->latest()
            ->get();

        // Request yang dikirim
        $myRequests = ExchangeRequest::with('skill.user')
            ->where('requester_id', auth()->id())
            ->latest()
            ->get();

        return view('user.skills.exchange', compact('incomingRequests', 'myRequests'));
    }

    # accept/reject
    public function updateStatus(Request $request, \App\Models\ExchangeRequest $exchangeRequest){
        abort_unless($exchangeRequest->skill->user_id === auth()->id(), 403);

        if ($exchangeRequest->status !== 'pending') {
            return back()->with('error', 'This request has already been processed.');
        }

        $validated = $request->validate([
            'status' => 'required|in:accepted,rejected',
        ]);

        $exchangeRequest->update([
            'status' => $validated['status'],
        ]);

        $message = $validated['status'] === 'accepted' ? 'Exchange request accepted successfully!' : 'Exchange request rejected.';

        return back()->with('success', $message);
    }

    public function schedule(Request $request, ExchangeRequest $exchangeRequest) {
        abort_unless($exchangeRequest->skill->user_id === auth()->id(), 403);

        if ($exchangeRequest->status !== 'accepted') {
            return back()->with('error', 'Only accepted requests can be scheduled.');
        }

        if ($exchangeRequest->session()->exists()) {
            return back()->with('error', 'A session has already been scheduled.');
        }

        $validated = $request->validate([
            'session_date' => 'required|date|after_or_equal:today',
            'session_time' => 'required',
            'meeting_method' => 'required|in:online,in_person',
            'meeting_details' => 'required|string|max:255',
        ]);

        ExchangeSession::create([
            'exchange_request_id' => $exchangeRequest->id,
            'session_date' => $validated['session_date'],
            'session_time' => $validated['session_time'],
            'meeting_method' => $validated['meeting_method'],
            'meeting_details' => $validated['meeting_details'],
        ]);

        return back()->with('success', 'Exchange session scheduled successfully!');
    }


    public function sessions() {
        $sessions = ExchangeSession::with(['exchangeRequest.requester', 'exchangeRequest.skill'])->whereHas('exchangeRequest', function ($query) {
                $query->where('requester_id', auth()->id())
                    ->orWhereHas('skill', function ($skillQuery) {
                        $skillQuery->where('user_id', auth()->id());
                    });
            })->latest()->get();

        return view('user.skills.sessions', compact('sessions'));
    }


    public function confirmCompletion(ExchangeSession $session) {
        $exchangeRequest = $session->exchangeRequest;
        $ownerId = $exchangeRequest->skill->user_id;
        $requesterId = $exchangeRequest->requester_id;
        $userId = auth()->id();

        abort_unless($userId === $ownerId || $userId === $requesterId, 403);

        if ($session->status === 'completed') {
            return back()->with('error', 'This session has already been completed.');
        }

        if ($userId === $ownerId) {
            $session->update(['owner_confirmed' => true]);
        } 
        
        else {
            $session->update(['requester_confirmed' => true]);
        }

        $session->refresh();

        if ($session->owner_confirmed && $session->requester_confirmed) {
            $session->update(['status' => 'completed']);
            $exchangeRequest->update(['status' => 'completed']);
        }

        return back()->with('success', 'Your confirmation has been recorded!');
    }    

    public function cancel(ExchangeRequest $exchangeRequest)
    {
        abort_unless($exchangeRequest->requester_id === auth()->id(), 403);

        if (! in_array($exchangeRequest->status, ['pending', 'accepted'])) {
            return back()->with('error', 'Request ini tidak bisa dibatalkan lagi.');
        }

        $exchangeRequest->update(['status' => 'cancelled']);

        return back()->with('success', 'Request berhasil dibatalkan.');
    }
}
