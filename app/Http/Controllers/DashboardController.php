<?php

namespace App\Http\Controllers;

use App\Models\ExchangeRequest;
use App\Models\Skill;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        
        // Skill exchange aktif
        $activeExchanges = ExchangeRequest::where('status', 'accepted')
            ->where(function ($q) use ($user) {
                $q->where('requester_id', $user->id)
                  ->orWhereHas('skill', fn ($s) => $s->where('user_id', $user->id));
            })
            ->count();

        // Pinjaman yang sedang berjalan (sudah diterima / sedang dipakai)
        $ongoingBorrows = $user->borrowRequests()
            ->with('item')
            ->whereIn('status', ['accepted', 'active'])
            ->orderBy('end_date')
            ->get();

        $borrowedCount = $ongoingBorrows->where('status', 'active')->count();

        // Biaya sewa bulan ini (sama dengan "Pengeluaran" di halaman Transactions)
        $monthSpending = $user->transactions()
            ->where('type', 'payment')
            ->where('created_at', '>=', now()->startOfMonth())
            ->sum('amount');

        $recommendedSkills = Skill::with('user')
            ->where('is_active', true)
            ->where('user_id', '!=', $user->id)
            ->latest()
            ->take(3)
            ->get();

        // Aktivitas terbaru
        $borrowActivities = $user->borrowRequests()->with('item')->latest('updated_at')->take(5)->get()
            ->map(fn ($b) => [
                'title'  => 'Peminjaman ' . $b->status,
                'detail' => $b->item->name,
                'time'   => $b->updated_at,
                'color'  => 'bg-warning',
            ]);

        $exchangeActivities = $user->exchangeRequests()->with('skill')->latest('updated_at')->take(5)->get()
            ->map(fn ($e) => [
                'title'  => 'Skill exchange ' . $e->status,
                'detail' => $e->skill->skill_name,
                'time'   => $e->updated_at,
                'color'  => 'bg-primary',
            ]);

        $transactionActivities = $user->transactions()->latest()->take(5)->get()
            ->map(fn ($t) => [
                'title'  => $t->typeLabel(),
                'detail' => $t->amountLabel(),
                'time'   => $t->created_at,
                'color'  => 'bg-success',
            ]);

        $activities = $borrowActivities
            ->concat($exchangeActivities)
            ->concat($transactionActivities)
            ->sortByDesc('time')
            ->take(5);

        return view('user.dashboard', compact(
            'activeExchanges', 'ongoingBorrows', 'borrowedCount', 'monthSpending',
            'recommendedSkills', 'activities'
        ));
    }
}