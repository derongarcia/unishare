<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BorrowRequest;
use App\Models\Item;
use App\Models\ItemCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ItemController extends Controller
{
    public function index(Request $request)
    {
        $request->validate(['category' => 'nullable|exists:item_categories,id']);

        $items = Item::with(['user', 'category'])
            ->withExists(['borrowRequests as is_booked' => fn ($q) => $q->whereIn('status', ['accepted', 'active'])])
            ->when($request->filled('search'), fn ($q) => $q->where('name', 'like', "%{$request->search}%"))
            ->when($request->filled('category'), fn ($q) => $q->where('item_category_id', $request->category))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $categories = ItemCategory::orderBy('name')->get();

        return view('admin.items.index', compact('items', 'categories'));
    }

    public function toggle(Item $item)
    {
        $item->update(['is_available' => ! $item->is_available]);

        return back()->with('success', $item->is_available ? 'Barang diaktifkan.' : 'Barang dinonaktifkan.');
    }

    public function destroy(Item $item)
    {
        if ($item->borrowRequests()->whereIn('status', BorrowRequest::ONGOING)->exists()) {
            return back()->with('error', 'Barang masih punya peminjaman yang berjalan.');
        }

        if ($item->photo) {
            Storage::disk('public')->delete($item->photo);
        }

        $item->delete();

        return back()->with('success', 'Barang berhasil dihapus.');
    }
}