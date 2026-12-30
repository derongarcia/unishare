<?php

namespace App\Http\Controllers;

use App\Models\BorrowRequest;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class BorrowRequestController extends Controller
{
    //form request
    public function create(Item $item){
        $this->ensureCanRequest($item);

        if($this->hasPendingRequest($item)){
            return redirect()->route('borrowing.my')->with('error', 'Kamu masih punya request yang menunggu untuk barang ini.');
        }
        return view('user.borrowing.request', compact('item'));
    }

    //simpan request
    public function store(Request $request, Item $item){
        $this->ensureCanRequest($item);

        if($this->hasPendingRequest($item)){
            return redirect()->route('borrowing.my')->with('error', 'Kamu masih punya request yang menunggu untuk barang ini.');
        }

        $validated = $request->validate([
            'borrow_start' => 'required|date|after_or_equal:today',
            'borrow_end'   => 'required|date|after_or_equal:borrow_start',
        ]);
    
        $start = Carbon::parse($validated['borrow_start']);
        $end   = Carbon::parse($validated['borrow_end']);
        $days  = (int) $start->diffInDays($end) + 1;   // 5 s/d 7 = 3 hari

        if ($days > 30) {
            return back()->withErrors(['borrow_end' => 'Maksimal peminjaman 30 hari.'])->withInput();
        }

        $request->user()->borrowRequests()->create([
            'item_id'       => $item->id,
            'start_date'    => $start,
            'end_date'      => $end,
            'days'          => $days,
            'price_per_day' => $item->price_per_day,   // snapshot
            'deposit'       => $item->deposit,
            'total_price'   => $item->price_per_day * $days,
            'status'        => 'pending',
        ]);
        return redirect()->route('borrowing.my')->with('success', 'Request peminjaman berhasil terkirim');        
    }

    //request yang dikirim oleh peminjam
    public function mine()
    {
        $borrows = auth()->user()->borrowRequests()->with(['item.user', 'reviews'])->latest()->get();
        return view('user.borrowing.my-borrowings', compact('borrows'));
    }

    // Request yang masuk ke pemilik barang
    public function incoming()
    {
        $borrows = BorrowRequest::with(['item', 'borrower', 'reviews'])
            ->whereHas('item', fn ($query) => $query->where('user_id', auth()->id()))
            ->latest()
            ->get();

        return view('user.borrowing.incoming', compact('borrows'));
    }

    public function update(BorrowRequest $borrowRequest, string $action)
    {
        $borrowRequest->load('item');

        abort_unless($borrowRequest->canDo($action, auth()->user()), 403);

        // tidak terima 2 peminjaman pada 1 barang
        if ($action === 'accept' && $borrowRequest->item->isBooked()) {
            return back()->with('error', 'Barang ini sedang dipinjam orang lain.');
        }

        $newStatus = BorrowRequest::ACTIONS[$action]['to'];

        // status & catatan uang harus berhasil bersamaan, atau gagal bersamaan
        DB::transaction(function () use ($borrowRequest, $action, $newStatus) {
            $borrowRequest->update(['status' => $newStatus]);
            $this->recordTransactions($borrowRequest, $action);
        });

        return back()->with('success', 'Status berubah menjadi ' . ucfirst($newStatus) . '.');
    }

    private function recordTransactions(BorrowRequest $borrow, string $action):void{
        $itemName = $borrow->item->name;

        if($action === 'handover'){
            $rows = [
                ['user_id' => $borrow->borrower_id, 'type' => 'payment', 'direction' => 'out', 
                'amount' => $borrow->total_price, 'description' => "sewa {$itemName} ({$borrow->days} hari)"],
                ['user_id' => $borrow->item->user_id, 'type' => 'income', 'direction' => 'in', 
                'amount' => $borrow->total_price, 'description' => "Pendapatan sewa {$itemName}"],
            ];

            if ($borrow->deposit > 0){
                $rows[] = ['user_id' => $borrow->borrower_id, 'type' => 'deposit', 'direction' => 'out',
                'amount' => $borrow->deposit, 'description' => "Deposit {$itemName}"];
            }
            $borrow->transactions()->createMany($rows);
        }

        if ($action === 'complete' && $borrow->deposit > 0){
            $borrow->transactions()->create([
                'user_id' => $borrow->borrower_id, 'type' => 'refund', 'direction' => 'in',
                'amount' => $borrow->deposit, 'description' => "Pengembalian Deposit {$itemName}",
            ]);
        }
    }

    private function ensureCanRequest(Item $item): void
    {
        abort_if($item->user_id === auth()->id(), 403, 'Tidak bisa meminjam barang sendiri.');
        abort_if(! $item->is_available || $item->isBooked(), 403, 'Barang sedang tidak tersedia.');
    }

    private function hasPendingRequest(Item $item): bool
    {
        return $item->borrowRequests()
            ->where('borrower_id', auth()->id())
            ->where('status', 'pending')
            ->exists();
    }
}
