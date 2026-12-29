<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\ItemCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BorrowingController extends Controller
{
    // ===== Browse + search/filter =====
    public function index(Request $request)
    {
        $query = Item::with(['user', 'category'])
            ->where('user_id', '!=', auth()->id())   // barang orang lain saja
            ->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('item_category_id', $request->category);
        }

        if ($request->availability === 'available') {
            $query->where('is_available', true);
        } elseif ($request->availability === 'unavailable') {
            $query->where('is_available', false);
        }

        if ($request->filled('max_price')) {
            $query->where('price_per_day', '<=', (int) $request->max_price);
        }

        $items      = $query->paginate(9)->withQueryString();
        $categories = ItemCategory::orderBy('name')->get();
        $myItems    = auth()->user()->items()->with('category')->latest()->get();

        $activeBorrowings = collect(session('borrowing_requests', []))
            ->where('user_id', auth()->id())
            ->whereIn('status', ['Pending', 'Accepted'])
            ->count();

        return view('user.borrowing.index', compact('items', 'categories', 'myItems', 'activeBorrowings'));
    }

    // ===== Tambah barang =====
    public function create()
    {
        $categories = ItemCategory::orderBy('name')->get();

        return view('user.borrowing.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());
        $validated['is_available'] = $request->boolean('is_available');

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('items', 'public');
        }

        $request->user()->items()->create($validated);

        return redirect()->route('borrowing.index')->with('success', 'Barang berhasil ditambahkan.');
    }

    // ===== Detail =====
    public function show(Item $item)
    {
        $item->load(['user.profile', 'category']);
        $isOwner = $item->user_id === auth()->id();

        return view('user.borrowing.show', compact('item', 'isOwner'));
    }

    // ===== Edit / hapus (hanya pemilik) =====
    public function edit(Item $item)
    {
        abort_unless($item->user_id === auth()->id(), 403);
        $categories = ItemCategory::orderBy('name')->get();

        return view('user.borrowing.edit', compact('item', 'categories'));
    }

    public function update(Request $request, Item $item)
    {
        abort_unless($item->user_id === auth()->id(), 403);

        $validated = $request->validate($this->rules());
        $validated['is_available'] = $request->boolean('is_available');

        if ($request->hasFile('photo')) {
            if ($item->photo) {
                Storage::disk('public')->delete($item->photo);
            }
            $validated['photo'] = $request->file('photo')->store('items', 'public');
        }

        $item->update($validated);

        return redirect()->route('borrowing.show', $item)->with('success', 'Barang berhasil diperbarui.');
    }

    public function destroy(Item $item)
    {
        abort_unless($item->user_id === auth()->id(), 403);

        if ($item->photo) {
            Storage::disk('public')->delete($item->photo);
        }
        $item->delete();

        return redirect()->route('borrowing.index')->with('success', 'Barang berhasil dihapus.');
    }

    // ===== Request peminjaman =====
    public function request(Item $item)
    {
        abort_if($item->user_id === auth()->id() || ! $item->is_available, 403);

        return view('user.borrowing.request', compact('item'));
    }

    public function storeRequest(Request $request, Item $item)
    {
        abort_if($item->user_id === auth()->id() || ! $item->is_available, 403);

        $validated = $request->validate([
            'borrow_start' => 'required|date|after_or_equal:today',
            'borrow_end'   => 'required|date|after_or_equal:borrow_start',
        ]);

        $days  = now()->parse($validated['borrow_start'])->diffInDays($validated['borrow_end']) + 1;
        $total = ($item->price_per_day * $days) + $item->deposit;

        $requests   = session('borrowing_requests', []);
        $requests[] = [
            'user_id'        => auth()->id(),
            'item_id'        => $item->id,
            'item'           => $item->name,
            'status'         => 'Pending',
            'requested_at'   => now()->format('M d, Y'),
            'borrow_period'  => $validated['borrow_start'] . ' - ' . $validated['borrow_end'],
            'item_price'     => $item->priceLabel(),
            'deposit'        => $item->depositLabel(),
            'total_estimate' => Item::rupiah($total),
        ];
        session()->put('borrowing_requests', $requests);

        return redirect()->route('borrowing.my')->with('success', 'Request peminjaman berhasil dikirim!');
    }

    public function myBorrowings()
    {
        $myRequests = collect(session('borrowing_requests', []))
            ->where('user_id', auth()->id())
            ->reverse()
            ->values();

        return view('user.borrowing.my-borrowings', compact('myRequests'));
    }

    // Aturan validasi dipakai bersama oleh store() dan update()
    private function rules(): array
    {
        return [
            'name'             => ['required', 'string', 'max:100'],
            'item_category_id' => ['required', 'exists:item_categories,id'],
            'condition'        => ['required', 'in:new,good,fair'],
            'price_per_day'    => ['required', 'integer', 'min:0', 'max:10000000'],
            'deposit'          => ['required', 'integer', 'min:0', 'max:100000000'],
            'description'      => ['required', 'string', 'max:1000'],
            'rules'            => ['nullable', 'string', 'max:500'],
            'photo'            => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }
}