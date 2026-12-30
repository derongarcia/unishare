<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BorrowRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $request->validate(['role' => 'nullable|in:user,admin']);

        $users = User::withCount(['skills', 'items', 'borrowRequests'])
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->where(function ($q) use ($request) {
                    $q->where('name', 'like', "%{$request->search}%")
                      ->orWhere('email', 'like', "%{$request->search}%");
                });
            })
            ->when($request->filled('role'), fn ($query) => $query->where('role', $request->role))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function show(User $user)
    {
        $user->load(['profile', 'skills', 'items.category']);

        $borrows = $user->borrowRequests()->with('item')->latest()->take(10)->get();
        $ratings = $user->receivedReviews->concat($user->receivedBorrowReviews);

        return view('admin.users.show', compact('user', 'borrows', 'ratings'));
    }

    public function destroy(User $user)
    {
        if ($user->isAdmin()) {
            return back()->with('error', 'Akun admin tidak bisa dihapus dari sini.');
        }

        // masih meminjam, atau barangnya sedang dipinjam orang
        $hasOngoing = BorrowRequest::whereIn('status', BorrowRequest::ONGOING)
            ->where(function ($q) use ($user) {
                $q->where('borrower_id', $user->id)
                  ->orWhereHas('item', fn ($i) => $i->where('user_id', $user->id));
            })
            ->exists();

        if ($hasOngoing) {
            return back()->with('error', 'User masih punya peminjaman yang berjalan.');
        }

        foreach ($user->items as $item) {
            if ($item->photo) {
                Storage::disk('public')->delete($item->photo);
            }
        }

        $user->delete();   // skills, items, profile, transactions ikut terhapus (cascadeOnDelete)

        return redirect()->route('admin.users.index')->with('success', "User {$user->name} berhasil dihapus.");
    }
}