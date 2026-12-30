<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BorrowRequest;
use App\Models\Item;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        [$from, $to] = $this->dateRange($request);

        $borrows  = BorrowRequest::with('item.category')->whereBetween('created_at', [$from, $to])->get();
        $payments = Transaction::with('borrowRequest.item.user')
            ->where('type', 'payment')
            ->whereBetween('created_at', [$from, $to])
            ->get();

        $summary = [
            'User Baru'          => User::where('role', 'user')->whereBetween('created_at', [$from, $to])->count(),
            'Barang Baru'        => Item::whereBetween('created_at', [$from, $to])->count(),
            'Request Peminjaman' => $borrows->count(),
            'Peminjaman Selesai' => $borrows->where('status', 'completed')->count(),
            'Nilai Sewa'         => Item::rupiah($payments->sum('amount')),
        ];

        $statusCounts = $borrows->countBy('status');

        $topCategories = $borrows->countBy(fn ($b) => $b->item->category->name)->sortDesc()->take(5);

        $topItems = $payments
            ->groupBy(fn ($t) => $t->borrowRequest?->item?->name ?? '(barang dihapus)')
            ->map(fn ($group) => ['count' => $group->count(), 'total' => $group->sum('amount')])
            ->sortByDesc('total')
            ->take(5);

        $topOwners = $payments
            ->groupBy(fn ($t) => $t->borrowRequest?->item?->user?->name ?? '(user dihapus)')
            ->map(fn ($group) => $group->sum('amount'))
            ->sortDesc()
            ->take(5);

        return view('admin.reports.index', compact(
            'from', 'to', 'summary', 'statusCounts', 'topCategories', 'topItems', 'topOwners'
        ));
    }

    public function export(Request $request)
    {
        [$from, $to] = $this->dateRange($request);

        $transactions = Transaction::with(['user', 'borrowRequest.item'])
            ->whereBetween('created_at', [$from, $to])
            ->oldest()
            ->get();

        $filename = 'laporan-transaksi-' . $from->format('Ymd') . '-' . $to->format('Ymd') . '.csv';

        return response()->streamDownload(function () use ($transactions) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['ID', 'Tanggal', 'User', 'Jenis', 'Arah', 'Jumlah', 'Barang', 'Keterangan']);

            foreach ($transactions as $t) {
                fputcsv($file, [
                    $t->id,
                    $t->created_at->format('Y-m-d H:i'),
                    $t->user->name,
                    $t->typeLabel(),
                    $t->direction,
                    $t->amount,
                    $t->borrowRequest?->item?->name ?? '-',
                    $t->description,
                ]);
            }

            fclose($file);
        }, $filename, ['Content-Type' => 'text/csv']);
    }

    private function dateRange(Request $request): array
    {
        $request->validate([
            'from' => 'nullable|date',
            'to'   => 'nullable|date|after_or_equal:from',
        ]);

        $from = $request->filled('from') ? Carbon::parse($request->from)->startOfDay() : now()->startOfMonth();
        $to   = $request->filled('to') ? Carbon::parse($request->to)->endOfDay() : now()->endOfDay();

        return [$from, $to];
    }
}